<?php

namespace App\Services\Payment\Gateways;

use App\Enums\TransactionStatus;
use App\Models\Purchase;
use App\Models\Transaction;
use App\Services\Payment\Contracts\PaymentGateway;
use App\Services\Payment\DTO\ChargeResult;
use App\Services\Payment\DTO\WebhookResult;
use App\Services\Payment\Exceptions\GatewayException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Stripe — cards, SCA/3DS, Apple/Google Pay (via PaymentIntents), subscriptions.
 * All requests carry an Idempotency-Key derived from the purchase.
 */
class StripeGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'stripe';
    }

    public function label(): string
    {
        return config('payments.gateways.stripe.label', 'Stripe');
    }

    public function isConfigured(): bool
    {
        return filled(config('payments.gateways.stripe.secret'));
    }

    protected function http(): PendingRequest
    {
        return Http::withToken((string) config('payments.gateways.stripe.secret'))
            ->asForm()
            ->timeout(30)
            ->retry(2, 500);
    }

    protected function apiBase(): string
    {
        return config('payments.gateways.stripe.api_base', 'https://api.stripe.com/v1');
    }

    public function charge(Purchase $purchase, array $options = []): ChargeResult
    {
        if (! $this->isConfigured()) {
            throw new GatewayException('Stripe is not configured.', $this->key());
        }

        $idempotency = $purchase->idempotency_key ?: ('purchase-'.$purchase->id);

        $response = $this->http()
            ->withHeaders(['Idempotency-Key' => $idempotency])
            ->post($this->apiBase().'/payment_intents', [
                'amount' => (int) round($purchase->amount_charged * 100), // minor units
                'currency' => strtolower($purchase->currency),
                'description' => 'LoveConnect — '.$purchase->package?->name,
                'receipt_email' => $purchase->user?->email,
                'confirm' => false,
                'automatic_payment_methods[enabled]' => 'true',
                'metadata[purchase_id]' => (string) $purchase->id,
                'metadata[user_id]' => (string) $purchase->user_id,
            ]);

        if ($response->failed()) {
            return new ChargeResult(
                ok: false,
                status: TransactionStatus::Failed,
                message: $response->json('error.message', 'Stripe charge failed.'),
                raw: $response->json() ?? [],
            );
        }

        $intent = $response->json();

        Transaction::query()->create([
            'purchase_id' => $purchase->id,
            'user_id' => $purchase->user_id,
            'gateway' => $this->key(),
            'gateway_reference' => $intent['id'],
            'status' => TransactionStatus::Pending,
            'amount' => $purchase->amount_charged,
            'currency' => $purchase->currency,
            'canonical_amount_kes' => $purchase->amount_kes,
            'fx_rate' => $purchase->fx_rate,
            'idempotency_key' => $idempotency,
            'gateway_response' => $intent,
        ]);

        return new ChargeResult(
            ok: true,
            status: TransactionStatus::Pending,
            gatewayReference: $intent['id'],
            clientSecret: $intent['client_secret'] ?? null,
            raw: $intent,
        );
    }

    public function handleWebhook(Request $request): WebhookResult
    {
        $payload = $request->getContent();
        $sigHeader = (string) $request->header('Stripe-Signature', '');
        $secret = (string) config('payments.gateways.stripe.webhook_secret');

        $this->verifySignature($payload, $sigHeader, $secret);

        $event = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);

        $type = $event['type'] ?? 'unknown';
        $intent = $event['data']['object'] ?? [];

        $status = match ($type) {
            'payment_intent.succeeded', 'invoice.paid', 'charge.refunded' => TransactionStatus::Completed,
            'payment_intent.payment_failed', 'invoice.payment_failed' => TransactionStatus::Failed,
            'charge.dispute.created' => TransactionStatus::Disputed,
            default => TransactionStatus::Processing,
        };

        if ($type === 'charge.refunded') {
            $status = TransactionStatus::Refunded;
        }

        return new WebhookResult(
            ok: true,
            eventId: (string) ($event['id'] ?? uniqid('stripe_', false)),
            type: $type,
            gatewayReference: $intent['id'] ?? null,
            status: $status,
            amount: isset($intent['amount']) ? $intent['amount'] / 100 : null,
            currency: strtoupper($intent['currency'] ?? 'USD'),
            raw: $event,
        );
    }

    /**
     * Verify `t=...,v1=...` HMAC-SHA256 signature scheme.
     */
    protected function verifySignature(string $payload, string $sigHeader, string $secret): void
    {
        if ($secret === '' || $sigHeader === '') {
            throw new GatewayException('Missing Stripe webhook secret or signature.', $this->key());
        }

        $parts = [];
        foreach (explode(',', $sigHeader) as $piece) {
            [$k, $v] = array_pad(explode('=', trim($piece), 2), 2, '');
            $parts[$k] = $v;
        }

        $timestamp = $parts['t'] ?? '';
        $signature = $parts['v1'] ?? '';

        if ($timestamp === '' || $signature === '') {
            throw new GatewayException('Malformed Stripe signature header.', $this->key());
        }

        if (abs(time() - (int) $timestamp) > 300) {
            throw new GatewayException('Stripe webhook timestamp outside tolerance.', $this->key());
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);

        if (! hash_equals($expected, $signature)) {
            throw new GatewayException('Invalid Stripe webhook signature.', $this->key());
        }
    }

    public function refund(Transaction $transaction, ?float $amount = null): array
    {
        $response = $this->http()->post($this->apiBase().'/refunds', array_filter([
            'payment_intent' => $transaction->gateway_reference,
            'amount' => $amount !== null ? (int) round($amount * 100) : null,
        ]));

        if ($response->failed()) {
            throw new GatewayException($response->json('error.message', 'Stripe refund failed.'), $this->key());
        }

        return $response->json();
    }

    public function testConnection(): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message' => 'Stripe secret key missing.'];
        }

        $response = $this->http()->get($this->apiBase().'/balance');

        return $response->successful()
            ? ['ok' => true, 'message' => 'Stripe API reachable.']
            : ['ok' => false, 'message' => $response->json('error.message', 'Stripe API error.')];
    }
}
