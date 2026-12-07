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
 * Paystack — cards, bank transfer, USSD, subscriptions. Webhooks verified with
 * the HMAC-SHA512 signature of the raw body using the secret key.
 */
class PaystackGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'paystack';
    }

    public function label(): string
    {
        return config('payments.gateways.paystack.label', 'Paystack');
    }

    public function isConfigured(): bool
    {
        return filled(config('payments.gateways.paystack.secret_key'));
    }

    protected function http()
    {
        return Http::withToken((string) config('payments.gateways.paystack.secret_key'))
            ->timeout(30)->retry(2, 500);
    }

    protected function apiBase(): string
    {
        return 'https://api.paystack.co';
    }

    public function charge(Purchase $purchase, array $options = []): ChargeResult
    {
        if (! $this->isConfigured()) {
            throw new GatewayException('Paystack is not configured.', $this->key());
        }

        $response = $this->http()->post($this->apiBase().'/transaction/initialize', [
            'email' => $purchase->user?->email,
            'amount' => (int) round($purchase->amount_charged * 100), // kobo/cents
            'currency' => $purchase->currency,
            'reference' => $purchase->idempotency_key ?: 'lc-'.$purchase->id.'-'.uniqid(),
            'callback_url' => route('payments.return', ['gateway' => $this->key()]),
            'metadata' => [
                'purchase_id' => $purchase->id,
                'user_id' => $purchase->user_id,
                'package' => $purchase->package?->slug,
            ],
            'channels' => $options['channels'] ?? ['card', 'bank', 'ussd', 'mobile_money'],
        ]);

        $body = $response->json() ?? [];

        if ($response->failed() || ($body['status'] ?? false) !== true) {
            return new ChargeResult(ok: false, status: TransactionStatus::Failed, message: $body['message'] ?? 'Paystack init failed.', raw: $body);
        }

        $data = $body['data'] ?? [];

        Transaction::query()->create([
            'purchase_id' => $purchase->id,
            'user_id' => $purchase->user_id,
            'gateway' => $this->key(),
            'gateway_reference' => $data['reference'] ?? '',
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
            gatewayReference: $data['reference'] ?? '',
            redirectUrl: $data['authorization_url'] ?? null,
            raw: $body,
        );
    }

    public function handleWebhook(Request $request): WebhookResult
    {
        $payload = $request->getContent();
        $signature = (string) $request->header('x-paystack-signature', '');

        $expected = hash_hmac('sha512', $payload, (string) config('payments.gateways.paystack.secret_key'));

        if (! hash_equals($expected, $signature)) {
            throw new GatewayException('Invalid Paystack webhook signature.', $this->key());
        }

        $event = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        $data = $event['data'] ?? [];
        $type = (string) ($event['event'] ?? 'unknown');

        return new WebhookResult(
            ok: true,
            eventId: (string) ($data['reference'] ?? uniqid('paystack_', false)),
            type: $type,
            gatewayReference: $data['reference'] ?? null,
            status: match (true) {
                str_contains($type, 'success') => TransactionStatus::Completed,
                str_contains($type, 'failed') => TransactionStatus::Failed,
                str_contains($type, 'refund') => TransactionStatus::Refunded,
                default => TransactionStatus::Processing,
            },
            amount: isset($data['amount']) ? $data['amount'] / 100 : null,
            currency: $data['currency'] ?? null,
            raw: $event,
        );
    }

    public function refund(Transaction $transaction, ?float $amount = null): array
    {
        $response = $this->http()->post($this->apiBase().'/refund', array_filter([
            'transaction' => $transaction->gateway_reference,
            'amount' => $amount !== null ? (int) round($amount * 100) : null,
        ]));

        return $response->json() ?? ['error' => $response->body()];
    }

    public function testConnection(): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message' => 'Paystack secret key missing.'];
        }

        $response = $this->http()->get($this->apiBase().'/bank');

        return $response->successful()
            ? ['ok' => true, 'message' => 'Paystack API reachable.']
            : ['ok' => false, 'message' => $response->json('message', 'Paystack API error.')];
    }
}
