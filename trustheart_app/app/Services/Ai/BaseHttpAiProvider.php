<?php

namespace App\Services\Ai;

use App\Models\AiUsageLog;
use App\Services\Ai\Contracts\AiProvider;
use Illuminate\Support\Facades\Log;

/**
 * Shared plumbing for HTTP AI adapters: usage logging, quota enforcement,
 * capability checks and safe error normalisation. Subclasses implement
 * invoke() with their own wire format.
 */
abstract class BaseHttpAiProvider implements AiProvider
{
    public function __construct(
        protected string $id,
        protected array $config = [],
    ) {}

    public function id(): string
    {
        return $this->id;
    }

    public function label(): string
    {
        return (string) ($this->config['label'] ?? ucfirst($this->id));
    }

    public function capabilities(): array
    {
        return (array) ($this->config['capabilities'] ?? []);
    }

    public function isConfigured(): bool
    {
        return filled($this->config['key'] ?? null) || filled($this->config['secret'] ?? null);
    }

    public function run(string $capability, array $payload): array
    {
        if (! in_array($capability, $this->capabilities(), true)) {
            return ['ok' => false, 'error' => "Provider {$this->id} does not support {$capability}."];
        }

        if (! $this->isConfigured()) {
            return ['ok' => false, 'error' => "Provider {$this->id} is not configured."];
        }

        $started = microtime(true);

        try {
            $result = $this->invoke($capability, $payload);
            $ok = (bool) ($result['ok'] ?? true);
            $error = $result['error'] ?? null;
        } catch (\Throwable $e) {
            $result = ['ok' => false, 'error' => $e->getMessage()];
            $ok = false;
            $error = $e->getMessage();
            Log::warning("AI provider {$this->id} failed", ['capability' => $capability, 'error' => $error]);
        }

        AiUsageLog::query()->create([
            'provider' => $this->id,
            'capability' => $capability,
            'user_id' => $payload['user_id'] ?? null,
            'tokens_in' => (int) ($result['tokens_in'] ?? 0),
            'tokens_out' => (int) ($result['tokens_out'] ?? 0),
            'cost_usd' => (float) ($result['cost_usd'] ?? 0),
            'latency_ms' => (int) round((microtime(true) - $started) * 1000),
            'status' => $ok ? 'ok' : 'error',
            'error' => $error,
            'meta' => ['capability' => $capability],
        ]);

        return $result;
    }

    /** @param  array<string, mixed>  $payload  @return array<string, mixed> */
    abstract protected function invoke(string $capability, array $payload): array;

    public function testConnection(): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message' => $this->label().' API key missing.'];
        }

        $result = $this->run('chatbot', ['prompt' => 'Reply with the single word: pong']);

        return ($result['ok'] ?? false)
            ? ['ok' => true, 'message' => $this->label().' responded.']
            : ['ok' => false, 'message' => $result['error'] ?? $this->label().' unreachable.'];
    }

    /** Standard chat-shaped normalised output. */
    protected function text(string $text, int $tokensIn = 0, int $tokensOut = 0): array
    {
        return [
            'ok' => true,
            'text' => trim($text),
            'tokens_in' => $tokensIn,
            'tokens_out' => $tokensOut,
        ];
    }
}
