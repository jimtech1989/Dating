<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class ResendProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://api.resend.com/emails', [
            'from' => ($message->fromName ?? config('mail.from.name')).' <'.($message->from ?? config('mail.from.address')).'>',
            'to' => [$message->to],
            'subject' => $message->subject,
            'html' => $message->html,
        ], $this->authorized());

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) ($response->json('id') ?? ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->json('message', $response->body()));
    }
}
