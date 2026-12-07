<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class ClickatellDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $response = Http::withToken((string) ($this->config['key'] ?? ''))
            ->asJson()
            ->post((string) ($this->config['base_url'] ?? 'https://platform.clickatell.com/messages'), [
                'to' => [$to],
                'content' => $message,
            ]);

        return $response->successful()
            ? new SmsResult(ok: true, messageId: (string) data_get($response->json(), 'messages.0.messageId', ''), raw: $response->json() ?? [])
            : new SmsResult(ok: false, error: $response->body());
    }
}
