<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class PostalProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $base = rtrim((string) ($this->config['base_url'] ?? ''), '/');

        $response = $this->api('post', $base.'/api/v1/send/message', [
            'to' => [$message->to],
            'from' => $message->from ?? config('mail.from.address'),
            'subject' => $message->subject,
            'html_body' => $message->html,
        ], ['X-Server-API-Key' => (string) ($this->config['key'] ?? ''), 'Accept' => 'application/json']);

        return ($response->json('status') ?? '') === 'success'
            ? new EmailResult(ok: true, messageId: (string) data_get($response->json(), 'data.message_id', ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->body());
    }
}
