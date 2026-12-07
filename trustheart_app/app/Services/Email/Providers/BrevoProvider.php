<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class BrevoProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://api.brevo.com/v3/smtp/email', [
            'sender' => ['email' => $message->from ?? config('mail.from.address'), 'name' => $message->fromName ?? config('mail.from.name')],
            'to' => [['email' => $message->to]],
            'subject' => $message->subject,
            'htmlContent' => $message->html,
        ], $this->authorized(['Accept' => 'application/json']));

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) ($response->json('messageId') ?? ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->json('message', $response->body()));
    }
}
