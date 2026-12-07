<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class MailerSendProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://api.mailersend.com/v1/email', [
            'from' => ['email' => $message->from ?? config('mail.from.address'), 'name' => $message->fromName ?? config('mail.from.name')],
            'to' => [['email' => $message->to]],
            'subject' => $message->subject,
            'html' => $message->html,
        ], $this->authorized(['Accept' => 'application/json']));

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) $response->header('X-Message-Id'), raw: [])
            : new EmailResult(ok: false, error: $response->body());
    }
}
