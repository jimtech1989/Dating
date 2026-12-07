<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class PepipostProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://api.pepipost.com/v5/sendEmail', [
            'from' => ['email' => $message->from ?? config('mail.from.address'), 'name' => $message->fromName ?? config('mail.from.name')],
            'subject' => $message->subject,
            'content' => [['type' => 'html', 'value' => $message->html]],
            'personalizations' => [['to' => [['email' => $message->to]]]],
        ], ['api_key' => (string) ($this->config['key'] ?? '')]);

        return ($response->json('status') ?? '') === 'success'
            ? new EmailResult(ok: true, messageId: (string) ($response->json('message_id') ?? ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->body());
    }
}
