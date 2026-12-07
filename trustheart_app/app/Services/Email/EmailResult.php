<?php

namespace App\Services\Email;

final class EmailResult
{
    /** @param  array<string, mixed>  $raw */
    public function __construct(
        public readonly bool $ok,
        public readonly ?string $messageId = null,
        public readonly ?string $error = null,
        public readonly array $raw = [],
    ) {}
}
