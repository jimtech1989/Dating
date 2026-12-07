<?php

namespace App\Services\Email\Contracts;

use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

interface EmailProvider
{
    /** Stable provider id, e.g. "smtp". */
    public function key(): string;

    public function label(): string;

    public function isConfigured(): bool;

    public function send(EmailMessage $message): EmailResult;

    /** Admin "test connection" probe. @return array{ok: bool, message: string} */
    public function testConnection(): array;
}
