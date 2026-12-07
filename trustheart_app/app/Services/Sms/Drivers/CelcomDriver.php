<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class CelcomDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::asForm()->post((string) ($this->config['base_url'] ?? 'https://sms.celcomafrica.com/api/services/sendsms'), [
            'username' => $this->config['username'] ?? '',
            'password' => $this->config['password'] ?? '',
            'senderid' => $options['sender_id'] ?? config('sms.sender_id'),
            'mobile' => ltrim($to, '+'),
            'response' => 'json',
            'message' => $message,
        ]);

        return data_get($response->json(), 'results.status') === 'success' || str_contains((string) $response->body(), 'Success')
            ? new SmsResult(ok: true, raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->body());
    }
}
