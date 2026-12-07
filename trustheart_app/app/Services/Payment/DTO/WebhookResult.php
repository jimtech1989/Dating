<?php

namespace App\Services\Payment\DTO;

use App\Enums\TransactionStatus;

/**
 * Normalised webhook event after signature verification.
 */
final class WebhookResult
{
    /** @param  array<string, mixed>  $raw */
    public function __construct(
        public readonly bool $ok,
        public readonly string $eventId,
        public readonly string $type,
        public readonly ?string $gatewayReference,
        public readonly TransactionStatus $status,
        public readonly ?float $amount = null,
        public readonly ?string $currency = null,
        public readonly array $raw = [],
        public readonly ?string $message = null,
    ) {}
}
