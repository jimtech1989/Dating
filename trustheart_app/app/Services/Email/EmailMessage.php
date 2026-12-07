<?php

namespace App\Services\Email;

final class EmailMessage
{
    /** @param  array<string, mixed>  $headers */
    public function __construct(
        public readonly string $to,
        public readonly string $subject,
        public readonly string $html,
        public readonly string $text = '',
        public readonly ?string $from = null,
        public readonly ?string $fromName = null,
        public readonly array $headers = [],
        public readonly ?string $template = null,
        public readonly ?string $purpose = null,
        public readonly ?int $userId = null,
        public readonly ?int $campaignId = null,
        public readonly ?string $unsubscribeUrl = null,
    ) {}
}
