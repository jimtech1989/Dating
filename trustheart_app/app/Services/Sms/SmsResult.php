<?php

namespace App\Services\Sms;

final class SmsResult
{
    /** @param  array<string, mixed>  $raw */
    public function __construct(
        public readonly bool $ok,
        public readonly ?string $messageId = null,
        public readonly ?string $error = null,
        public readonly int $segments = 1,
        public readonly float $cost = 0.0,
        public readonly array $raw = [],
    ) {}
}
