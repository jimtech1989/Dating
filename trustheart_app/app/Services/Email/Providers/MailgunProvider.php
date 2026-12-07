<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;
use Illuminate\Support\Facades\Http;

class MailgunProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $domain = $this->config['domain'] ?? '';

        $response = Http::withBasicAuth('api', (string) ($this->config['key'] ?? ''))
            ->asForm()
            ->post("https://api.mailgun.net/v3/{$domain}/messages", [
                'from' => ($message->fromName ?? config('mail.from.name')).' <'.($message->from ?? config('mail.from.address')).'>',
                'to' => $message->to,
                'subject' => $message->subject,
                'html' => $message->html,
                'text' => $message->text ?: strip_tags($message->html),
            ]);

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) ($response->json('id') ?? ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->json('message', $response->body()));
    }
}
