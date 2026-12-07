<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class ArkeselDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::withHeaders(['api-key' => (string) ($this->config['key'] ?? '')])
            ->asJson()
            ->post((string) ($this->config['base_url'] ?? 'https://sms.arkesel.com/api').'/sms/send', [
                'recipient' => [ltrim($to, '+')],
                'sender' => $options['sender_id'] ?? config('sms.sender_id'),
                'message' => $message,
            ]);

        return $response->successful()
            ? new SmsResult(ok: true, messageId: (string) ($response->json('id') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->body());
    }
}
