<?php

namespace App\Services\Payment\Exceptions;

use RuntimeException;

class GatewayException extends RuntimeException
{
    /** @param  array<string, mixed>  $context */
    public function __construct(
        string $message,
        public readonly string $gateway = 'unknown',
        public readonly array $context = [],
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}
