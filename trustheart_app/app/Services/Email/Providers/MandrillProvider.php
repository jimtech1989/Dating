<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class MandrillProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://mandrillapp.com/api/1.0/messages/send', [
            'key' => $this->config['key'] ?? '',
            'message' => [
                'from_email' => $message->from ?? config('mail.from.address'),
                'from_name' => $message->fromName ?? config('mail.from.name'),
                'to' => [['email' => $message->to, 'type' => 'to']],
                'subject' => $message->subject,
                'html' => $message->html,
            ],
        ]);

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) data_get($response->json(), '0._id', ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->json('message', $response->body()));
    }
}
