<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class OpenAiProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        return match ($capability) {
            'moderate' => $this->moderate($payload),
            default => $this->chat($capability, $payload),
        };
    }

    /** @param  array<string, mixed>  $payload */
    protected function chat(string $capability, array $payload): array
    {
        $response = Http::withToken((string) ($this->config['key'] ?? ''))
            ->timeout((int) config('ai.timeout_seconds', 30))
            ->retry((int) config('ai.retry_times', 2), 500)
            ->post(($this->config['base_url'] ?? 'https://api.openai.com/v1').'/chat/completions', [
                'model' => $payload['model'] ?? 'gpt-4o-mini',
                'messages' => array_values(array_filter([
                    ['role' => 'system', 'content' => $payload['system'] ?? $this->defaultSystem($capability)],
                    ['role' => 'user', 'content' => $payload['prompt'] ?? ''],
                ])),
                'temperature' => (float) ($payload['temperature'] ?? 0.3),
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => $response->json('error.message', 'OpenAI error '.$response->status())];
        }

        $json = $response->json();

        return $this->text(
            (string) data_get($json, 'choices.0.message.content', ''),
            (int) data_get($json, 'usage.prompt_tokens', 0),
            (int) data_get($json, 'usage.completion_tokens', 0),
        );
    }

    /** @param  array<string, mixed>  $payload */
    protected function moderate(array $payload): array
    {
        $response = Http::withToken((string) ($this->config['key'] ?? ''))
            ->post(($this->config['base_url'] ?? 'https://api.openai.com/v1').'/moderations', [
                'input' => $payload['text'] ?? $payload['prompt'] ?? '',
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => 'OpenAI moderation failed.'];
        }

        $results = $response->json('results.0', []);

        return [
            'ok' => true,
            'flagged' => (bool) ($results['flagged'] ?? false),
            'categories' => $results['categories'] ?? [],
        ];
    }

    protected function defaultSystem(string $capability): string
    {
        return match ($capability) {
            'translate' => 'You are a professional EN/SW translator. Translate faithfully, keep tone.',
            'moderate' => 'You are a dating-safety content moderator. Flag scams, solicitation and explicit content.',
            'fraud_score' => 'You are a fraud analyst. Return JSON: {"score":0-100,"reasons":[]}.',
            'recommend' => 'You are a dating matchmaker. Recommend compatible profiles from the provided data.',
            'summarize' => 'Summarise concisely.',
            default => 'You are LoveConnect, a friendly dating assistant for African and diaspora singles.',
        };
    }
}
