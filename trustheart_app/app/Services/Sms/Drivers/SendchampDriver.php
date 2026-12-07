<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class SendchampDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::withHeaders(['Authorization' => 'Bearer '.($this->config['key'] ?? '')])
            ->asJson()
            ->post((string) ($this->config['base_url'] ?? 'https://api.sendchamp.com/v1').'/sms/send', [
                'to' => [$to],
                'message' => $message,
                'sender_name' => $options['sender_id'] ?? config('sms.sender_id'),
                'route' => 'dnd',
            ]);

        return ($response->json('status') ?? '') === 'success'
            ? new SmsResult(ok: true, messageId: (string) ($response->json('data.batch_id') ?? ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->json('message', $response->body()));
    }
}
