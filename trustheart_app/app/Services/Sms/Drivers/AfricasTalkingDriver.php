<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class AfricasTalkingDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::withHeaders([
            'apiKey' => (string) ($this->config['key'] ?? ''),
            'Accept' => 'application/json',
        ])->asForm()->post((string) ($this->config['base_url'] ?? 'https://api.africastalking.com/version1/messaging'), [
            'username' => $this->config['username'] ?? 'sandbox',
            'to' => $to,
            'message' => $message,
            'from' => $options['sender_id'] ?? null,
        ]);

        if ($response->failed()) {
            return new SmsResult(ok: false, error: $response->body());
        }

        $recipients = data_get($response->json(), 'SMSMessageData.Recipients.0', []);

        return new SmsResult(
            ok: ($recipients['statusCode'] ?? 0) == 100 || $response->successful(),
            messageId: (string) ($recipients['messageId'] ?? ''),
            raw: $response->json() ?? [],
        );
    }
}
