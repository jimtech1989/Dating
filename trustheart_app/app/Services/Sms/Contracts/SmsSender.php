<?php

namespace App\Services\Sms\Contracts;

use App\Services\Sms\SmsResult;

interface SmsSender
{
    /** Stable provider id, e.g. "africastalking". */
    public function key(): string;

    public function label(): string;

    public function isConfigured(): bool;

    /**
     * Send one SMS. $to must be E.164 ("+254712345678").
     *
     * @param  array<string, mixed>  $options  (sender id, template vars…)
     */
    public function send(string $to, string $message, string $purpose = 'transactional', array $options = []): SmsResult;

    /** Admin "test connection" probe. @return array{ok: bool, message: string} */
    public function testConnection(): array;
}
