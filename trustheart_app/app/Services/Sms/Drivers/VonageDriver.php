<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class VonageDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::asForm()->post((string) ($this->config['base_url'] ?? 'https://rest.nexmo.com/sms/json'), [
            'api_key' => $this->config['key'] ?? '',
            'api_secret' => $this->config['secret'] ?? '',
            'to' => ltrim($to, '+'),
            'from' => $options['sender_id'] ?? config('sms.sender_id'),
            'text' => $message,
        ]);

        $messages = data_get($response->json(), 'messages.0', []);

        return new SmsResult(
            ok: ($messages['status'] ?? '1') === '0',
            messageId: (string) ($messages['message-id'] ?? ''),
            error: $messages['error-text'] ?? null,
            raw: $response->json() ?? [],
        );
    }
}
