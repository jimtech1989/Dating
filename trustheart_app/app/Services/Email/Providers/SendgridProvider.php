<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class SendgridProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://api.sendgrid.com/v3/mail/send', [
            'personalizations' => [['to' => [['email' => $message->to]]]],
            'from' => ['email' => $message->from ?? config('mail.from.address'), 'name' => $message->fromName ?? config('mail.from.name')],
            'subject' => $message->subject,
            'content' => [
                ['type' => 'text/html', 'value' => $message->html],
            ],
        ], $this->authorized(['Accept' => 'application/json']));

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) $response->header('X-Message-Id'), raw: [])
            : new EmailResult(ok: false, error: $response->body());
    }
}
