<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class InfobipDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $base = rtrim((string) ($this->config['base_url'] ?? 'https://api.infobip.com'), '/');

        $response = Http::withHeaders(['Authorization' => 'App '.($this->config['key'] ?? '')])
            ->asJson()
            ->post($base.'/sms/2/text/advanced', [
                'messages' => [[
                    'from' => $options['sender_id'] ?? config('sms.sender_id'),
                    'destinations' => [['to' => ltrim($to, '+')]],
                    'text' => $message,
                ]],
            ]);

        if ($response->failed()) {
            return new SmsResult(ok: false, error: $response->body());
        }

        $result = data_get($response->json(), 'messages.0', []);

        return new SmsResult(
            ok: ($result['status']['groupId'] ?? 0) == 1,
            messageId: (string) ($result['messageId'] ?? ''),
            raw: $response->json() ?? [],
        );
    }
}
