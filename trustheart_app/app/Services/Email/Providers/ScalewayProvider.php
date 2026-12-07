<?php

namespace App\Services\Email\Providers;

use App\Services\Email\ApiEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;

class ScalewayProvider extends ApiEmailProvider
{
    protected function deliver(EmailMessage $message): EmailResult
    {
        $region = $this->config['region'] ?? 'fr-par';
        $projectId = $this->config['project_id'] ?? '';

        $response = $this->api('post', "https://api.scaleway.com/transactional-email/v1alpha1/regions/{$region}/emails", [
            'from' => ['email' => $message->from ?? config('mail.from.address'), 'name' => $message->fromName ?? config('mail.from.name')],
            'to' => [['email' => $message->to]],
            'subject' => $message->subject,
            'html' => $message->html,
            'project_id' => $projectId,
        ], ['X-Auth-Token' => (string) ($this->config['key'] ?? ''), 'Accept' => 'application/json']);

        return $response->successful()
            ? new EmailResult(ok: true, messageId: (string) ($response->json('id') ?? ''), raw: $response->json() ?? [])
            : new EmailResult(ok: false, error: $response->body());
    }
}
