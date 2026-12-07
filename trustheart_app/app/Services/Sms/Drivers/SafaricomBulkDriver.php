<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class SafaricomBulkDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.($options['access_token'] ?? ''),
            'apiKey' => (string) ($this->config['key'] ?? ''),
        ])->asJson()->post(rtrim((string) ($this->config['base_url'] ?? 'https://api.safaricom.co.ke'), '/').'/ipcom/v1/bulkSms/send', [
            'from' => $options['sender_id'] ?? $this->config['shortcode'] ?? config('sms.sender_id'),
            'to' => [ltrim($to, '+')],
            'text' => $message,
            'count' => 1,
        ]);

        return $response->successful()
            ? new SmsResult(ok: true, messageId: (string) ($response->json('messageId') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->body());
    }
}
