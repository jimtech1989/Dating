<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;
use Illuminate\Support\Facades\Http;

class MailjetProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = Http::withBasicAuth(
            (string) ($this->config['key'] ?? ''),
            (string) ($this->config['secret'] ?? '')
        )->asJson()->post('https://api.mailjet.com/v3.1/send', [
            'Messages' => [[
                'From' => ['Email' => $message->from ?? config('mail.from.address'), 'Name' => $message->fromName ?? config('mail.from.name')],
                'To' => [['Email' => $message->to]],
                'Subject' => $message->subject,
                'HTMLPart' => $message->html,
            ]],
        ]);

        return data_get($response->json(), 'Messages.0.Status') === 'success'
            ? new EmailResult(ok: true, messageId: (string) data_get($response->json(), 'Messages.0.To.0.MessageID', ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->body());
    }
}
