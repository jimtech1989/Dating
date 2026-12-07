<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class SinchDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $servicePlanId = (string) ($this->config['service_plan_id'] ?? '');
        $response = Http::withBasicAuth(
            (string) ($this->config['key'] ?? ''),
            (string) ($this->config['secret'] ?? '')
        )->asJson()->post("https://sms.sinch.com/v1/{$servicePlanId}/batch", [
            'from' => $options['sender_id'] ?? config('sms.sender_id'),
            'to' => [ltrim($to, '+')],
            'body' => $message,
        ]);

        return $response->successful()
            ? new SmsResult(ok: true, messageId: (string) ($response->json('id') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->body());
    }
}
