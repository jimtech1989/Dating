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
 * Pesapal — hosted checkout (v3 API) + IPN notification handling.
 */
class PesapalGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'pesapal';
    }

    public function label(): string
    {
        return config('payments.gateways.pesapal.label', 'Pesapal');
    }

    public function isConfigured(): bool
    {
        return filled(config('payments.gateways.pesapal.consumer_key'))
            && filled(config('payments.gateways.pesapal.consumer_secret'));
    }

    protected function apiBase(): string
    {
        return config('payments.gateways.pesapal.env') === 'production'
            ? 'https://pay.pesapal.com/v3/api'
            : 'https://cybqa.pesapal.com/pesapalv3/api';
    }

    protected function token(): string
    {
        return Cache::remember('pesapal.token', 3300, function (): string {
            $response = Http::asJson()->post($this->apiBase().'/Auth/RequestToken', [
                'consumer_key' => config('payments.gateways.pesapal.consumer_key'),
                'consumer_secret' => config('payments.gateways.pesapal.consumer_secret'),
            ]);

            if ($response->failed() || blank($response->json('token'))) {
                throw new GatewayException('Pesapal auth failed.', $this->key(), $response->json() ?? []);
            }

            return $response->json('token');
        });
    }

    public function charge(Purchase $purchase, array $options = []): ChargeResult
    {
        if (! $this->isConfigured()) {
            throw new GatewayException('Pesapal is not configured.', $this->key());
        }

        $response = Http::withToken($this->token())->asJson()
            ->post($this->apiBase().'/Transactions/SubmitOrderRequest', [
                'id' => $purchase->idempotency_key ?: 'purchase-'.$purchase->id,
                'currency' => $purchase->currency,
                'amount' => (float) $purchase->amount_charged,
                'description' => 'LoveConnect — '.($purchase->package?->name ?? 'package'),
                'callback_url' => route('payments.return', ['gateway' => $this->key()]),
                'notification_id' => (string) ($options['ipn_id'] ?? config('payments.gateways.pesapal.ipn_id', '')),
                'billing_address' => [
                    'email_address' => $purchase->user?->email,
                    'phone_number' => $purchase->user?->phone,
                    'country_code' => 'KE',
                ],
            ]);

        $body = $response->json() ?? [];

        if ($response->failed() || blank($body['order_tracking_id'] ?? null)) {
            return new ChargeResult(ok: false, status: TransactionStatus::Failed, message: $body['error']['message'] ?? 'Pesapal order failed.', raw: $body);
        }

        Transaction::query()->create([
            'purchase_id' => $purchase->id,
            'user_id' => $purchase->user_id,
            'gateway' => $this->key(),
            'gateway_reference' => $body['order_tracking_id'],
            'status' => TransactionStatus::Pending,
            'amount' => $purchase->amount_charged,
            'currency' => $purchase->currency,
            'canonical_amount_kes' => $purchase->amount_kes,
            'fx_rate' => $purchase->fx_rate,
            'idempotency_key' => $purchase->idempotency_key,
            'gateway_response' => $body,
        ]);

        return new ChargeResult(
            ok: true,
            status: TransactionStatus::Pending,
            gatewayReference: $body['order_tracking_id'],
            redirectUrl: $body['redirect_url'] ?? null,
            raw: $body,
        );
    }

    public function handleWebhook(Request $request): WebhookResult
    {
        $trackingId = (string) $request->input('OrderTrackingId', '');
        $status = (string) $request->input('OrderMerchantReference', '');

        // IPN: re-query the transaction status server-side (never trust the redirect).
        $response = Http::withToken($this->token())->asJson()
            ->get($this->apiBase().'/Transactions/GetTransactionStatus', ['orderTrackingId' => $trackingId]);

        $body = $response->json() ?? [];
        $paymentStatus = strtoupper((string) ($body['payment_status'] ?? ''));

        return new WebhookResult(
            ok: true,
            eventId: 'pesapal-'.($trackingId ?: uniqid('', false)),
            type: 'pesapal.ipn',
            gatewayReference: $trackingId !== '' ? $trackingId : $status,
            status: match ($paymentStatus) {
                'COMPLETED', 'PAID' => TransactionStatus::Completed,
                'FAILED', 'REVERSED' => TransactionStatus::Failed,
                'CANCELLED' => TransactionStatus::Cancelled,
                default => TransactionStatus::Processing,
            },
            amount: isset($body['amount']) ? (float) $body['amount'] : null,
            currency: $body['currency'] ?? null,
            raw: array_merge($request->all(), ['status_response' => $body]),
        );
    }

    public function refund(Transaction $transaction, ?float $amount = null): array
    {
        $response = Http::withToken($this->token())->asJson()
            ->post($this->apiBase().'/Transactions/RefundOrderRequest', [
                'order_tracking_id' => $transaction->gateway_reference,
                'amount' => $amount ?? (float) $transaction->amount,
            ]);

        return $response->json() ?? ['error' => $response->body()];
    }

    public function testConnection(): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message' => 'Pesapal consumer key/secret missing.'];
        }

        try {
            $this->token();

            return ['ok' => true, 'message' => 'Pesapal token OK ('.config('payments.gateways.pesapal.env').').'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }
}
