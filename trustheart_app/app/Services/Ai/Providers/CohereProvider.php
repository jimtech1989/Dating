<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class CohereProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $response = Http::withToken((string) ($this->config['key'] ?? ''))
            ->timeout((int) config('ai.timeout_seconds', 30))
            ->post(($this->config['base_url'] ?? 'https://api.cohere.com/v2').'/chat', [
                'model' => $payload['model'] ?? 'command-r7b-12-2024',
                'messages' => [
                    ['role' => 'user', 'content' => $payload['prompt'] ?? ''],
                ],
                'temperature' => (float) ($payload['temperature'] ?? 0.3),
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => $response->json('message', 'Cohere error '.$response->status())];
        }

        return $this->text(
            (string) data_get($response->json(), 'message.content.0.text', ''),
            (int) data_get($response->json(), 'usage.tokens.input_tokens', 0),
            (int) data_get($response->json(), 'usage.tokens.output_tokens', 0),
        );
    }
}
