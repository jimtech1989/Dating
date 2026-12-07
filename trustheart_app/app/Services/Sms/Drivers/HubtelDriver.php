<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class HubtelDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::withBasicAuth(
            (string) ($this->config['client_id'] ?? ''),
            (string) ($this->config['client_secret'] ?? '')
        )->asJson()->post((string) ($this->config['base_url'] ?? 'https://sms.hubtel.com/v1/messages/send'), [
            'From' => $options['sender_id'] ?? config('sms.sender_id'),
            'To' => $to,
            'Content' => $message,
        ]);

        return $response->successful()
            ? new SmsResult(ok: true, messageId: (string) ($response->json('MessageId') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->body());
    }
}
