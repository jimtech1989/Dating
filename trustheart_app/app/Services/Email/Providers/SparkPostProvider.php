<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class SparkPostProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://api.sparkpost.com/api/v1/transmissions', [
            'content' => [
                'from' => ($message->fromName ?? config('mail.from.name')).' <'.($message->from ?? config('mail.from.address')).'>',
                'subject' => $message->subject,
                'html' => $message->html,
            ],
            'recipients' => [['address' => $message->to]],
        ], $this->authorized(['Accept' => 'application/json']));

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) ($response->json('results.id') ?? ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->json('errors.0.message', $response->body()));
    }
}
