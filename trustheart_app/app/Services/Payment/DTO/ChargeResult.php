<?php

namespace App\Services\Payment\DTO;

use App\Enums\TransactionStatus;

/**
 * Normalised result of starting a charge on any gateway.
 */
final class ChargeResult
{
    /** @param  array<string, mixed>  $raw */
    public function __construct(
        public readonly bool $ok,
        public readonly TransactionStatus $status,
        public readonly string $gatewayReference = '',
        public readonly ?string $redirectUrl = null,
        public readonly ?string $clientSecret = null,
        public readonly ?string $message = null,
        public readonly array $raw = [],
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'ok' => $this->ok,
            'status' => $this->status->value,
            'gateway_reference' => $this->gatewayReference,
            'redirect_url' => $this->redirectUrl,
            'client_secret' => $this->clientSecret,
            'message' => $this->message,
        ];
    }
}
