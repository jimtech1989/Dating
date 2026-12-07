<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class TextLocalDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::asForm()->post((string) ($this->config['base_url'] ?? 'https://api.textlocal.com/send/'), [
            'apikey' => $this->config['key'] ?? '',
            'numbers' => ltrim($to, '+'),
            'message' => $message,
            'sender' => $options['sender_id'] ?? config('sms.sender_id'),
        ]);

        return ($response->json('status') ?? '') === 'success'
            ? new SmsResult(ok: true, messageId: (string) ($response->json('batch_id') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->json('errors.0.message', $response->body()));
    }
}
