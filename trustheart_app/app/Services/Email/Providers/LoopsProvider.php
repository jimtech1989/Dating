<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class LoopsProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $response = $this->api('post', 'https://app.loops.so/api/v1/transactional', [
            'transactionalId' => $this->config['transactional_id'] ?? '',
            'email' => $message->to,
            'addToAudience' => false,
        ], $this->authorized(['Accept' => 'application/json']));

        return ($response->json('success') ?? false) === true
            ? new EmailResult(ok: true, messageId: (string) ($response->json('id') ?? ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->body());
    }
}
