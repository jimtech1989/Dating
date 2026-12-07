<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class AnthropicProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $response = Http::withHeaders([
            'x-api-key' => (string) ($this->config['key'] ?? ''),
            'anthropic-version' => '2023-06-01',
        ])
            ->timeout((int) config('ai.timeout_seconds', 30))
            ->retry((int) config('ai.retry_times', 2), 500)
            ->post(($this->config['base_url'] ?? 'https://api.anthropic.com/v1').'/messages', [
                'model' => $payload['model'] ?? 'claude-3-5-haiku-latest',
                'max_tokens' => (int) ($payload['max_tokens'] ?? 1024),
                'system' => $payload['system'] ?? 'You are LoveConnect, a friendly dating assistant.',
                'messages' => [
                    ['role' => 'user', 'content' => $payload['prompt'] ?? ''],
                ],
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => $response->json('error.message', 'Anthropic error '.$response->status())];
        }

        $json = $response->json();

        return $this->text(
            (string) data_get($json, 'content.0.text', ''),
            (int) data_get($json, 'usage.input_tokens', 0),
            (int) data_get($json, 'usage.output_tokens', 0),
        );
    }
}
