<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\BaseSmsDriver;
use App\Services\Sms\SmsResult;
use Illuminate\Support\Facades\Http;

class TwilioDriver extends BaseSmsDriver
{
    protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult
    {
        $sid = (string) ($this->config['sid'] ?? '');
        $response = Http::withBasicAuth($sid, (string) ($this->config['token'] ?? ''))
            ->asForm()
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'To' => $to,
                'From' => $options['sender_id'] ?? $this->config['from'] ?? '',
                'Body' => $message,
            ]);

        if ($response->failed()) {
            return new SmsResult(ok: false, error: $response->json('message', $response->body()));
        }

        return new SmsResult(
            ok: true,
            messageId: (string) ($response->json('sid') ?? ''),
            raw: $response->json() ?? [],
        );
    }
}
