<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class MessageBirdDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::withHeaders(['Access-Key' => (string) ($this->config['key'] ?? '')])
            ->asForm()
            ->post((string) ($this->config['base_url'] ?? 'https://rest.messagebird.com/messages'), [
                'originator' => $options['sender_id'] ?? config('sms.sender_id'),
                'recipients' => ltrim($to, '+'),
                'body' => $message,
            ]);

        return $response->successful()
            ? new SmsResult(ok: true, messageId: (string) ($response->json('id') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->json('errors.0.description', $response->body()));
    }
}
