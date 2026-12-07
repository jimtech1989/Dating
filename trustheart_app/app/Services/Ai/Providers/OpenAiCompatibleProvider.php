<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

/**
 * Base for OpenAI-compatible chat APIs (Groq, Together, Fireworks, Mistral…).
 * Subclasses only need to sit in config/ai.php with their own base_url + key.
 */
abstract class OpenAiCompatibleProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $base = rtrim((string) ($this->config['base_url'] ?? ''), '/');

        $response = Http::withToken((string) ($this->config['key'] ?? ''))
            ->timeout((int) config('ai.timeout_seconds', 30))
            ->retry((int) config('ai.retry_times', 2), 500)
            ->post($base.'/chat/completions', [
                'model' => $payload['model'] ?? $this->defaultModel(),
                'messages' => [
                    ['role' => 'system', 'content' => $payload['system'] ?? 'You are LoveConnect, a friendly dating assistant.'],
                    ['role' => 'user', 'content' => $payload['prompt'] ?? ''],
                ],
                'temperature' => (float) ($payload['temperature'] ?? 0.3),
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => $response->json('error.message', static::class.' error '.$response->status())];
        }

        $json = $response->json();

        return $this->text(
            (string) data_get($json, 'choices.0.message.content', ''),
            (int) data_get($json, 'usage.prompt_tokens', 0),
            (int) data_get($json, 'usage.completion_tokens', 0),
        );
    }

    protected function defaultModel(): string
    {
        return 'llama-3.1-8b-instant';
    }
}
