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
use Illuminate\Support\Facades\Http;

/**
 * SnapCashPay — hosted redirect checkout + signed webhook.
 */
class SnapCashPayGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'snapcashpay';
    }

    public function label(): string
    {
        return config('payments.gateways.snapcashpay.label', 'SnapCashPay');
    }

    public function isConfigured(): bool
    {
        return filled(config('payments.gateways.snapcashpay.merchant_id'))
            && filled(config('payments.gateways.snapcashpay.secret'));
    }

    protected function apiBase(): string
    {
        return config('payments.gateways.snapcashpay.mode') === 'live'
            ? 'https://api.snapcashpay.com/v1'
            : 'https://sandbox.snapcashpay.com/v1';
    }

    public function charge(Purchase $purchase, array $options = []): ChargeResult
    {
        if (! $this->isConfigured()) {
            throw new GatewayException('SnapCashPay is not configured.', $this->key());
        }

        $reference = $purchase->idempotency_key ?: 'lc-'.$purchase->id;

        $response = Http::asJson()->withHeaders([
            'X-Merchant-Id' => config('payments.gateways.snapcashpay.merchant_id'),
            'X-Signature' => hash_hmac(
                'sha256',
                $reference.'|'.$purchase->amount_charged.'|'.$purchase->currency,
                (string) config('payments.gateways.snapcashpay.secret')
            ),
        ])->post($this->apiBase().'/checkout', [
            'reference' => $reference,
            'amount' => (float) $purchase->amount_charged,
            'currency' => $purchase->currency,
            'description' => 'LoveConnect — '.($purchase->package?->name ?? 'package'),
            'customer_email' => $purchase->user?->email,
            'return_url' => route('payments.return', ['gateway' => $this->key()]),
            'cancel_url' => route('payments.cancel'),
            'webhook_url' => route('webhooks.snapcashpay'),
        ]);

        $body = $response->json() ?? [];

        if ($response->failed() || blank($body['checkout_url'] ?? null)) {
            return new ChargeResult(ok: false, status: TransactionStatus::Failed, message: $body['message'] ?? 'SnapCashPay checkout failed.', raw: $body);
        }

        Transaction::query()->create([
            'purchase_id' => $purchase->id,
            'user_id' => $purchase->user_id,
            'gateway' => $this->key(),
            'gateway_reference' => $reference,
            'status' => TransactionStatus::Pending,
            'amount' => $purchase->amount_charged,
            'currency' => $purchase->currency,
            'canonical_amount_kes' => $purchase->amount_kes,
            'fx_rate' => $purchase->fx_rate,
            'idempotency_key' => $reference,
            'gateway_response' => $body,
        ]);

        return new ChargeResult(
            ok: true,
            status: TransactionStatus::Pending,
            gatewayReference: $reference,
            redirectUrl: $body['checkout_url'],
            raw: $body,
        );
    }

    public function handleWebhook(Request $request): WebhookResult
    {
        $body = $request->all();

        $signature = (string) $request->header('X-SnapCash-Signature', '');
        $expected = hash_hmac('sha256', json_encode($body, JSON_THROW_ON_ERROR), (string) config('payments.gateways.snapcashpay.secret'));

        if (! hash_equals($expected, $signature)) {
            throw new GatewayException('Invalid SnapCashPay webhook signature.', $this->key());
        }

        return new WebhookResult(
            ok: true,
            eventId: (string) ($body['event_id'] ?? uniqid('snap_', false)),
            type: (string) ($body['event'] ?? 'payment'),
            gatewayReference: $body['reference'] ?? null,
            status: match (strtolower((string) ($body['status'] ?? ''))) {
                'success', 'completed', 'paid' => TransactionStatus::Completed,
                'failed' => TransactionStatus::Failed,
                'cancelled' => TransactionStatus::Cancelled,
                'refunded' => TransactionStatus::Refunded,
                default => TransactionStatus::Processing,
            },
            amount: isset($body['amount']) ? (float) $body['amount'] : null,
            currency: $body['currency'] ?? null,
            raw: $body,
        );
    }

    public function refund(Transaction $transaction, ?float $amount = null): array
    {
        $response = Http::asJson()
            ->withHeaders(['X-Merchant-Id' => config('payments.gateways.snapcashpay.merchant_id')])
            ->post($this->apiBase().'/refunds', [
                'reference' => $transaction->gateway_reference,
                'amount' => $amount ?? (float) $transaction->amount,
            ]);

        return $response->json() ?? ['error' => $response->body()];
    }

    public function testConnection(): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message' => 'SnapCashPay merchant id/secret missing.'];
        }

        $response = Http::withHeaders(['X-Merchant-Id' => config('payments.gateways.snapcashpay.merchant_id')])
            ->get($this->apiBase().'/health');

        return $response->successful()
            ? ['ok' => true, 'message' => 'SnapCashPay reachable.']
            : ['ok' => false, 'message' => 'SnapCashPay health check failed.'];
    }
}
