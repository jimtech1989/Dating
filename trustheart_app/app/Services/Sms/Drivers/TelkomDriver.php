<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class TelkomDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::withHeaders(['apikey' => (string) ($this->config['key'] ?? '')])
            ->asJson()
            ->post(rtrim((string) ($this->config['base_url'] ?? 'https://sms.telkom.co.ke/api'), '/').'/send', [
                'from' => $options['sender_id'] ?? config('sms.sender_id'),
                'to' => ltrim($to, '+'),
                'text' => $message,
            ]);

        return $response->successful()
            ? new SmsResult(ok: true, messageId: (string) ($response->json('message_id') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->body());
    }
}
