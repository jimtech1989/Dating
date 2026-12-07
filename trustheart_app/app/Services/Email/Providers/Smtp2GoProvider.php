<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class Smtp2GoProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://api.smtp2go.com/v3/email/send', [
            'sender' => $message->from ?? config('mail.from.address'),
            'to' => [$message->to],
            'subject' => $message->subject,
            'html_body' => $message->html,
        ], ['X-Smtp2go-Api-Key' => (string) ($this->config['key'] ?? ''), 'Accept' => 'application/json']);

        return ($response->json('data.succeeded') ?? 0) > 0
            ? new EmailResult(ok: true, messageId: (string) data_get($response->json(), 'data.request_id', ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->body());
    }
}
