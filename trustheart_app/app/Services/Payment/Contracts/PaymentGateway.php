<?php

namespace App\Services\Payment\Contracts;

use App\Models\Purchase;
use App\Models\Transaction;
use App\Services\Payment\DTO\ChargeResult;
use App\Services\Payment\DTO\WebhookResult;
use Illuminate\Http\Request;

interface PaymentGateway
{
    /** Stable config key, e.g. "stripe". */
    public function key(): string;

    public function label(): string;

    /** True when required credentials are present. */
    public function isConfigured(): bool;

    /**
     * Start a charge for a purchase. Returns a redirect URL, client secret,
     * or STK-push status depending on the gateway.
     *
     * @param  array<string, mixed>  $options
     */
    public function charge(Purchase $purchase, array $options = []): ChargeResult;

    /**
     * Verify the webhook signature and normalise the event.
     * MUST throw GatewayException when the signature is invalid.
     */
    public function handleWebhook(Request $request): WebhookResult;

    /** @return array<string, mixed> */
    public function refund(Transaction $transaction, ?float $amount = null): array;

    /** Admin "test connection" probe. @return array{ok: bool, message: string} */
    public function testConnection(): array;
}
