<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class AzureOpenAiProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $endpoint = rtrim((string) ($this->config['base_url'] ?? 'https://openai.azure.com'), '/');
        $deployment = $payload['deployment'] ?? 'gpt-4o-mini';
        $apiVersion = $payload['api_version'] ?? '2024-06-01';

        $response = Http::withHeaders(['api-key' => (string) ($this->config['key'] ?? '')])
            ->timeout((int) config('ai.timeout_seconds', 30))
            ->post("{$endpoint}/openai/deployments/{$deployment}/chat/completions?api-version={$apiVersion}", [
                'messages' => [
                    ['role' => 'system', 'content' => $payload['system'] ?? 'You are LoveConnect, a friendly dating assistant.'],
                    ['role' => 'user', 'content' => $payload['prompt'] ?? ''],
                ],
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => $response->json('error.message', 'Azure OpenAI error '.$response->status())];
        }

        $json = $response->json();

        return $this->text(
            (string) data_get($json, 'choices.0.message.content', ''),
            (int) data_get($json, 'usage.prompt_tokens', 0),
            (int) data_get($json, 'usage.completion_tokens', 0),
        );
    }
}
