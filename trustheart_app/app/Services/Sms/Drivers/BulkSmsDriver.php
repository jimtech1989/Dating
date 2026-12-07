<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class BulkSmsDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::withBasicAuth(
            (string) ($this->config['username'] ?? ''),
            (string) ($this->config['password'] ?? '')
        )->asJson()->post((string) ($this->config['base_url'] ?? 'https://api.bulksms.com/v1/messages'), [
            'to' => $to,
            'body' => $message,
            'from' => $options['sender_id'] ?? config('sms.sender_id'),
        ]);

        return $response->successful()
            ? new SmsResult(ok: true, messageId: (string) ($response->json('id') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->body());
    }
}
