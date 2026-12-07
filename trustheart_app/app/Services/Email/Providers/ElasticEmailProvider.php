<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class ElasticEmailProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://api.elasticemail.com/v4/emails', [
            'Recipients' => [['Email' => $message->to]],
            'Content' => [
                'From' => $message->from ?? config('mail.from.address'),
                'Subject' => $message->subject,
                'Body' => [['ContentType' => 'HTML', 'Content' => $message->html]],
            ],
        ], $this->authorized(['Accept' => 'application/json']));

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) ($response->json('messageid') ?? ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->body());
    }
}
