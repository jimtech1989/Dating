<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;
use Illuminate\Support\Facades\Http;

class SesProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $region = $this->config['region'] ?? 'us-east-1';

        // SES v2 SendEmail
        $response = Http::withHeaders([
            'Authorization' => 'AWS4-HMAC-SHA256 Credential='.($this->config['key'] ?? ''),
        ])->asJson()->post("https://email.{$region}.amazonaws.com/v2/email/outbound-emails", [
            'FromEmailAddress' => $message->from ?? config('mail.from.address'),
            'Destination' => ['ToAddresses' => [$message->to]],
            'Content' => [
                'Simple' => [
                    'Subject' => ['Data' => $message->subject],
                    'Body' => ['Html' => ['Data' => $message->html]],
                ],
            ],
        ]);

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) ($response->json('MessageId') ?? ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->body());
    }
}
