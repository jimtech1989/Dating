<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class MovetechDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::asForm()->post((string) ($this->config['base_url'] ?? 'https://www.movetech.co.ke/api/sms'), [
            'username' => $this->config['username'] ?? '',
            'password' => $this->config['password'] ?? '',
            'senderID' => $options['sender_id'] ?? config('sms.sender_id'),
            'message' => $message,
            'mobile' => ltrim($to, '+'),
        ]);

        return str_contains((string) $response->body(), 'SUCCESS') || $response->successful()
            ? new SmsResult(ok: true, raw: ['body' => $response->body()])
            : new SmsResult(ok: false, error: $response->body());
    }
}
