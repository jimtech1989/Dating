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
 * PayPal Checkout (Orders v2) + subscriptions + webhook verification.
 */
class PaypalGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'paypal';
    }

    public function label(): string
    {
        return config('payments.gateways.paypal.label', 'PayPal');
    }

    public function isConfigured(): bool
    {
        return filled(config('payments.gateways.paypal.client_id'))
            && filled(config('payments.gateways.paypal.secret'));
    }

    protected function apiBase(): string
    {
        return config('payments.gateways.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    protected function accessToken(): string
    {
        return Cache::remember('paypal.access_token', 3300, function (): string {
            $response = Http::withBasicAuth(
                config('payments.gateways.paypal.client_id'),
                config('payments.gateways.paypal.secret')
            )->asForm()->post($this->apiBase().'/v1/oauth2/token', ['grant_type' => 'client_credentials']);

            if ($response->failed()) {
                throw new GatewayException('PayPal OAuth failed.', $this->key(), $response->json() ?? []);
            }

            return $response->json('access_token');
        });
    }

    public function charge(Purchase $purchase, array $options = []): ChargeResult
    {
        if (! $this->isConfigured()) {
            throw new GatewayException('PayPal is not configured.', $this->key());
        }

        $response = Http::withToken($this->accessToken())
            ->asJson()
            ->withHeaders(['Prefer' => 'return=representation', 'PayPal-Request-Id' => $purchase->idempotency_key])
            ->post($this->apiBase().'/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => 'purchase-'.$purchase->id,
                    'description' => 'LoveConnect — '.($purchase->package?->name ?? 'package'),
                    'custom_id' => (string) $purchase->id,
                    'amount' => [
                        'currency_code' => $purchase->currency,
                        'value' => number_format((float) $purchase->amount_charged, 2, '.', ''),
                    ],
                ]],
                'application_context' => [
                    'return_url' => route('payments.return', ['gateway' => $this->key()]),
                    'cancel_url' => route('payments.cancel'),
                    'brand_name' => 'LoveConnect',
                    'user_action' => 'PAY_NOW',
                ],
            ]);

        $body = $response->json() ?? [];

        if ($response->failed()) {
            return new ChargeResult(ok: false, status: TransactionStatus::Failed, message: $body['message'] ?? 'PayPal order failed.', raw: $body);
        }

        $approve = collect($body['links'] ?? [])->firstWhere('rel', 'approve')['href'] ?? null;

        Transaction::query()->create([
            'purchase_id' => $purchase->id,
            'user_id' => $purchase->user_id,
            'gateway' => $this->key(),
            'gateway_reference' => $body['id'] ?? '',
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
            gatewayReference: $body['id'] ?? '',
            redirectUrl: $approve,
            raw: $body,
        );
    }

    public function handleWebhook(Request $request): WebhookResult
    {
        $body = $request->all();

        // Verify webhook signature via PayPal's verify-webhook-signature endpoint.
        $verify = Http::withToken($this->accessToken())
            ->asJson()
            ->post($this->apiBase().'/v1/notifications/verify-webhook-signature', [
                'auth_algo' => $request->header('PAYPAL-AUTH-ALGO'),
                'cert_url' => $request->header('PAYPAL-CERT-URL'),
                'transmission_id' => $request->header('PAYPAL-TRANSMISSION-ID'),
                'transmission_sig' => $request->header('PAYPAL-TRANSMISSION-SIG'),
                'transmission_time' => $request->header('PAYPAL-TRANSMISSION-TIME'),
                'webhook_id' => config('payments.gateways.paypal.webhook_id'),
                'webhook_event' => $body,
            ]);

        if ($verify->json('verification_status') !== 'SUCCESS') {
            throw new GatewayException('PayPal webhook signature invalid.', $this->key());
        }

        $type = (string) ($body['event_type'] ?? 'unknown');
        $resource = $body['resource'] ?? [];

        $status = match (true) {
            str_contains($type, 'CHECKOUT.ORDER.APPROVED'), str_contains($type, 'PAYMENT.CAPTURE.COMPLETED') => TransactionStatus::Completed,
            str_contains($type, 'PAYMENT.CAPTURE.DENIED'), str_contains($type, 'PAYMENT.CAPTURE.REFUNDED') => str_contains($type, 'REFUNDED') ? TransactionStatus::Refunded : TransactionStatus::Failed,
            default => TransactionStatus::Processing,
        };

        return new WebhookResult(
            ok: true,
            eventId: (string) ($body['id'] ?? uniqid('paypal_', false)),
            type: $type,
            gatewayReference: $resource['custom_id'] ?? $resource['id'] ?? null,
            status: $status,
            amount: isset($resource['amount']['value']) ? (float) $resource['amount']['value'] : null,
            currency: $resource['amount']['currency_code'] ?? null,
            raw: $body,
        );
    }

    public function refund(Transaction $transaction, ?float $amount = null): array
    {
        $response = Http::withToken($this->accessToken())->asJson()->post(
            $this->apiBase().'/v2/payments/captures/'.$transaction->gateway_reference.'/refund',
            $amount !== null ? ['amount' => ['value' => number_format($amount, 2, '.', ''), 'currency_code' => $transaction->currency]] : []
        );

        if ($response->failed()) {
            throw new GatewayException('PayPal refund failed.', $this->key(), $response->json() ?? []);
        }

        return $response->json();
    }

    public function testConnection(): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message' => 'PayPal client id/secret missing.'];
        }

        try {
            $this->accessToken();

            return ['ok' => true, 'message' => 'PayPal OAuth OK ('.config('payments.gateways.paypal.mode').').'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }
}
