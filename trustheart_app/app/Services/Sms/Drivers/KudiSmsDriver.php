<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class KudiSmsDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::asForm()->post((string) ($this->config['base_url'] ?? 'https://kudisms.com/api/sms'), [
            'token' => $this->config['key'] ?? '',
            'sender_id' => $options['sender_id'] ?? config('sms.sender_id'),
            'message' => $message,
            'phone' => ltrim($to, '+'),
        ]);

        return ($response->json('status') ?? '') === 'success'
            ? new SmsResult(ok: true, messageId: (string) ($response->json('data.id') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->json('message', $response->body()));
    }
}
