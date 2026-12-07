<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class GeminiProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $url = ($this->config['base_url'] ?? 'https://generativelanguage.googleapis.com/v1beta')
            .'/models/'.($payload['model'] ?? 'gemini-1.5-flash').':generateContent';

        $response = Http::withHeaders(['x-goog-api-key' => (string) ($this->config['key'] ?? '')])
            ->timeout((int) config('ai.timeout_seconds', 30))
            ->retry((int) config('ai.retry_times', 2), 500)
            ->post($url, [
                'system_instruction' => ['parts' => [['text' => $payload['system'] ?? 'You are LoveConnect, a friendly dating assistant.']]],
                'contents' => [[
                    'role' => 'user',
                    'parts' => [['text' => $payload['prompt'] ?? '']],
                ]],
                'generationConfig' => ['temperature' => (float) ($payload['temperature'] ?? 0.3)],
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => $response->json('error.message', 'Gemini error '.$response->status())];
        }

        $json = $response->json();

        return $this->text(
            (string) data_get($json, 'candidates.0.content.parts.0.text', ''),
            (int) data_get($json, 'usageMetadata.promptTokenCount', 0),
            (int) data_get($json, 'usageMetadata.candidatesTokenCount', 0),
        );
    }
}
