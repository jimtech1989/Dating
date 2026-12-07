<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class PostmarkProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://api.postmarkapp.com/email', [
            'From' => ($message->fromName ?? config('mail.from.name')).' <'.($message->from ?? config('mail.from.address')).'>',
            'To' => $message->to,
            'Subject' => $message->subject,
            'HtmlBody' => $message->html,
            'MessageStream' => 'outbound',
        ], ['X-Postmark-Server-Token' => (string) ($this->config['key'] ?? ''), 'Accept' => 'application/json']);

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) ($response->json('MessageID') ?? ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->json('Message', $response->body()));
    }
}
