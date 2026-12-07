<?php

namespace App\Services\Sms;

use App\Models\SmsLog;
use App\Services\Sms\Contracts\SmsSender;
use Illuminate\Support\Facades\Log;

abstract class BaseSmsDriver implements SmsSender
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
            || filled($this->config['sid'] ?? null)
            || filled($this->config['username'] ?? null)
            || filled($this->config['client_id'] ?? null);
    }

    public function send(string $to, string $message, string $purpose = 'transactional', array $options = []): SmsResult
    {
        if (! $this->isConfigured()) {
            return $this->log($to, $message, $purpose, new SmsResult(ok: false, error: $this->label().' not configured.'));
        }

        try {
            $result = $this->deliver($to, $message, $purpose, $options);
        } catch (\Throwable $e) {
            Log::warning("SMS driver {$this->id} failed", ['error' => $e->getMessage()]);
            $result = new SmsResult(ok: false, error: $e->getMessage());
        }

        return $this->log($to, $message, $purpose, $result, $options);
    }

    abstract protected function deliver(string $to, string $message, string $purpose, array $options): SmsResult;

    public function testConnection(): array
    {
        return $this->isConfigured()
            ? ['ok' => true, 'message' => $this->label().' credentials present.']
            : ['ok' => false, 'message' => $this->label().' credentials missing.'];
    }

    protected function log(string $to, string $message, string $purpose, SmsResult $result, array $options = []): SmsResult
    {
        SmsLog::query()->create([
            'user_id' => $options['user_id'] ?? null,
            'provider' => $this->id,
            'to' => $to,
            'from' => $options['sender_id'] ?? config('sms.sender_id'),
            'body' => $message,
            'purpose' => $purpose,
            'status' => $result->ok ? 'sent' : 'failed',
            'provider_message_id' => $result->messageId,
            'cost' => $result->cost,
            'currency' => 'USD',
            'segments' => $result->segments,
            'error' => $result->error,
            'campaign_id' => $options['campaign_id'] ?? null,
        ]);

        return $result;
    }
}
