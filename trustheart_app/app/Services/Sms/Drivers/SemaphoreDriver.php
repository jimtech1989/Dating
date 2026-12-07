<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class SemaphoreDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::asForm()->post((string) ($this->config['base_url'] ?? 'https://api.semaphore.co/api/v4/messages'), [
            'apikey' => $this->config['key'] ?? '',
            'number' => ltrim($to, '+'),
            'message' => $message,
            'sendername' => $options['sender_id'] ?? config('sms.sender_id'),
        ]);

        return $response->successful()
            ? new SmsResult(ok: true, messageId: (string) ($response->json('0.message_id') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->body());
    }
}
