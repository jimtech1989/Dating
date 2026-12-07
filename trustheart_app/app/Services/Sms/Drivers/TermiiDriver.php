<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class TermiiDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::asJson()->post((string) ($this->config['base_url'] ?? 'https://termii.com/api/sms/send'), [
            'to' => $to,
            'from' => $options['sender_id'] ?? config('sms.sender_id'),
            'sms' => $message,
            'type' => 'plain',
            'channel' => 'generic',
            'api_key' => $this->config['key'] ?? '',
        ]);

        return ($response->json('message') ?? '') === 'ok'
            ? new SmsResult(ok: true, messageId: (string) ($response->json('message_id') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->json('message', $response->body()));
    }
}
