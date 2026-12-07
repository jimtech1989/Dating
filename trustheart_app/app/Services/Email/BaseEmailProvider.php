<?php

namespace App\Services\Email;

use App\Models\EmailLog;
use App\Services\Email\Contracts\EmailProvider;
use Illuminate\Support\Facades\Log;

abstract class BaseEmailProvider implements EmailProvider
{
    public function __construct(
        protected string $id,
        protected array $config = [],
    ) {}

    public function key(): string
    {
        return $this->id;
    }

    public function label(): string
    {
        return (string) ($this->config['label'] ?? ucfirst($this->id));
    }

    public function isConfigured(): bool
    {
        return filled($this->config['key'] ?? null)
            || filled($this->config['username'] ?? null)
            || filled($this->config['domain'] ?? null);
    }

    public function send(EmailMessage $message): EmailResult
    {
        if (! $this->isConfigured()) {
            return $this->log($message, new EmailResult(ok: false, error: $this->label().' not configured.'));
        }

        try {
            $result = $this->deliver($message);
        } catch (\Throwable $e) {
            Log::warning("Email provider {$this->id} failed", ['error' => $e->getMessage()]);
            $result = new EmailResult(ok: false, error: $e->getMessage());
        }

        return $this->log($message, $result);
    }

    abstract protected function deliver(EmailMessage $message): EmailResult;

    public function testConnection(): array
    {
        return $this->isConfigured()
            ? ['ok' => true, 'message' => $this->label().' credentials present.']
            : ['ok' => false, 'message' => $this->label().' credentials missing.'];
    }

    protected function log(EmailMessage $message, EmailResult $result): EmailResult
    {
        EmailLog::query()->create([
            'user_id' => $message->userId,
            'provider' => $this->id,
            'to' => $message->to,
            'from' => $message->from ?? config('mail.from.address'),
            'subject' => $message->subject,
            'template' => $message->template,
            'purpose' => $message->purpose,
            'status' => $result->ok ? 'sent' : 'failed',
            'provider_message_id' => $result->messageId,
            'error' => $result->error,
            'campaign_id' => $message->campaignId,
        ]);

        return $result;
    }
}
