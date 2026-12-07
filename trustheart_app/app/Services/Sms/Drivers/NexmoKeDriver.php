<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class NexmoKeDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::asForm()->post((string) ($this->config['base_url'] ?? 'https://ke.nexmo.com/sms/json'), [
            'api_key' => $this->config['key'] ?? '',
            'api_secret' => $this->config['secret'] ?? '',
            'from' => $options['sender_id'] ?? config('sms.sender_id'),
            'to' => ltrim($to, '+'),
            'text' => $message,
        ]);

        $status = data_get($response->json(), 'messages.0.status', '1');

        return new SmsResult(
            ok: (string) $status === '0',
            messageId: (string) data_get($response->json(), 'messages.0.message-id', ''),
            error: data_get($response->json(), 'messages.0.error-text'),
            raw: $response->json() ?? [],
        );
    }
}
