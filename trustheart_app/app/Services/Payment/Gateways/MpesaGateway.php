<?php

namespace App\Services\Payment\Gateways;

use App\Enums\TransactionStatus;
use App\Models\Purchase;
use App\Models\Transaction;
use App\Services\Payment\Contracts\PaymentGateway;
use App\Services\Payment\DTO\ChargeResult;
use App\Services\Payment\DTO\WebhookResult;
use App\Services\Payment\Exceptions\GatewayException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * M-Pesa Daraja — STK Push (Lipa Na M-Pesa Online), C2B validation/confirmation,
 * B2C payouts and transaction status query.
 */
class MpesaGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'mpesa';
    }

    public function label(): string
    {
        return config('payments.gateways.mpesa.label', 'M-Pesa');
    }

    public function isConfigured(): bool
    {
        return filled(config('payments.gateways.mpesa.consumer_key'))
            && filled(config('payments.gateways.mpesa.passkey'));
    }

    protected function apiBase(): string
    {
        return config('payments.gateways.mpesa.env') === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    /** Cached OAuth access token (Daraja). */
    protected function accessToken(): string
    {
        return Cache::remember('mpesa.access_token', 3300, function (): string {
            $credentials = base64_encode(
                config('payments.gateways.mpesa.consumer_key').':'.config('payments.gateways.mpesa.consumer_secret')
            );

            $response = Http::withHeaders(['Authorization' => 'Basic '.$credentials])
                ->get($this->apiBase().'/oauth/v1/generate?grant_type=client_credentials');

            if ($response->failed() || blank($response->json('access_token'))) {
                throw new GatewayException('M-Pesa OAuth failed: '.$response->body(), $this->key());
            }

            return $response->json('access_token');
        });
    }

    public function charge(Purchase $purchase, array $options = []): ChargeResult
    {
        if (! $this->isConfigured()) {
            throw new GatewayException('M-Pesa Daraja is not configured.', $this->key());
        }

        $phone = $this->normalizePhone((string) ($options['phone'] ?? $purchase->user?->phone ?? ''));

        if ($phone === '') {
            throw new GatewayException('A Kenyan phone number is required for M-Pesa STK Push.', $this->key());
        }

        $timestamp = date('YmdHis');
        $shortcode = (string) config('payments.gateways.mpesa.shortcode');
        $password = base64_encode($shortcode.config('payments.gateways.mpesa.passkey').$timestamp);

        $response = Http::withToken($this->accessToken())
            ->post($this->apiBase().'/mpesa/stkpush/v1/processrequest', [
                'BusinessShortCode' => $shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => (int) round($purchase->amount_charged),
                'PartyA' => $phone,
                'PartyB' => $shortcode,
                'PhoneNumber' => $phone,
                'CallBackURL' => config('payments.gateways.mpesa.callback_url')
                    ?: route('webhooks.mpesa.callback'),
                'AccountReference' => 'LoveConnect-'.$purchase->id,
                'TransactionDesc' => 'LoveConnect '.$purchase->package?->name,
            ]);

        $body = $response->json() ?? [];

        if ($response->failed() || ($body['ResponseCode'] ?? '1') !== '0') {
            return new ChargeResult(
                ok: false,
                status: TransactionStatus::Failed,
                message: $body['errorMessage'] ?? $body['ResponseDescription'] ?? 'M-Pesa STK Push failed.',
                raw: $body,
            );
        }

        Transaction::query()->create([
            'purchase_id' => $purchase->id,
            'user_id' => $purchase->user_id,
            'gateway' => $this->key(),
            'gateway_reference' => $body['CheckoutRequestID'] ?? '',
            'status' => TransactionStatus::Pending,
            'amount' => $purchase->amount_charged,
            'currency' => 'KES',
            'canonical_amount_kes' => $purchase->amount_kes,
            'fx_rate' => $purchase->fx_rate,
            'idempotency_key' => $purchase->idempotency_key,
            'gateway_response' => $body,
        ]);

        return new ChargeResult(
            ok: true,
            status: TransactionStatus::Pending,
            gatewayReference: $body['CheckoutRequestID'] ?? '',
            message: $body['CustomerMessage'] ?? 'STK Push sent — check your phone.',
            raw: $body,
        );
    }

    public function handleWebhook(Request $request): WebhookResult
    {
        $body = $request->all();

        // C2B confirmation/validation or STK callback — validate the expected shape.
        $callback = $body['Body']['stkCallback'] ?? $body;

        $checkoutRequestId = $callback['CheckoutRequestID'] ?? $body['CheckoutRequestID'] ?? null;
        $resultCode = (int) ($callback['ResultCode'] ?? $body['ResultCode'] ?? -1);

        $status = $resultCode === 0 ? TransactionStatus::Completed : TransactionStatus::Failed;

        $amount = null;
        $items = $callback['CallbackMetadata']['Item'] ?? [];
        foreach ($items as $item) {
            if (($item['Name'] ?? '') === 'Amount') {
                $amount = (float) $item['Value'];
            }
        }

        return new WebhookResult(
            ok: true,
            eventId: (string) ($checkoutRequestId ?: uniqid('mpesa_', false)),
            type: $body['TransactionType'] ?? 'stk_callback',
            gatewayReference: $checkoutRequestId,
            status: $status,
            amount: $amount,
            currency: 'KES',
            raw: $body,
            message: $callback['ResultDesc'] ?? null,
        );
    }

    /** B2C payout (e.g. referral cash-outs). */
    public function sendPayout(string $phone, float $amount, string $remarks = 'LoveConnect payout'): array
    {
        $response = Http::withToken($this->accessToken())
            ->post($this->apiBase().'/mpesa/b2c/v3/paymentrequest', [
                'InitiatorName' => 'loveconnect',
                'SecurityCredential' => (string) config('payments.gateways.mpesa.security_credential', ''),
                'CommandID' => 'BusinessPayment',
                'Amount' => (int) round($amount),
                'PartyA' => config('payments.gateways.mpesa.shortcode'),
                'PartyB' => $this->normalizePhone($phone),
                'Remarks' => $remarks,
                'QueueTimeOutURL' => route('webhooks.mpesa.callback'),
                'ResultURL' => route('webhooks.mpesa.callback'),
                'Occasion' => 'LoveConnect',
            ]);

        return $response->json() ?? ['error' => $response->body()];
    }

    /** Transaction status query (for reconciliation). */
    public function queryStatus(string $checkoutRequestId): array
    {
        $timestamp = date('YmdHis');
        $shortcode = (string) config('payments.gateways.mpesa.shortcode');

        $response = Http::withToken($this->accessToken())
            ->post($this->apiBase().'/mpesa/stkpushquery/v1/query', [
                'BusinessShortCode' => $shortcode,
                'Password' => base64_encode($shortcode.config('payments.gateways.mpesa.passkey').$timestamp),
                'Timestamp' => $timestamp,
                'CheckoutRequestID' => $checkoutRequestId,
            ]);

        return $response->json() ?? [];
    }

    public function refund(Transaction $transaction, ?float $amount = null): array
    {
        // M-Pesa has no direct refund API — refunds are issued as B2C payments.
        $phone = $transaction->user?->phone;

        if (blank($phone)) {
            throw new GatewayException('User phone missing for M-Pesa refund.', $this->key());
        }

        return $this->sendPayout((string) $phone, $amount ?? (float) $transaction->amount, 'LoveConnect refund');
    }

    public function testConnection(): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message' => 'M-Pesa consumer key/secret or passkey missing.'];
        }

        try {
            $this->accessToken();

            return ['ok' => true, 'message' => 'Daraja OAuth OK ('.config('payments.gateways.mpesa.env').').'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    protected function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/\D+/', '', $phone) ?? '';

        return match (true) {
            str_starts_with($phone, '254') => $phone,
            str_starts_with($phone, '0') => '254'.substr($phone, 1),
            str_starts_with($phone, '7') || str_starts_with($phone, '1') => '254'.$phone,
            default => $phone,
        };
    }
}
