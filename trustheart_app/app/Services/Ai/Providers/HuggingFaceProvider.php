<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class HuggingFaceProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $model = $payload['model'] ?? 'facebook/bart-large-mnli';

        $response = Http::withToken((string) ($this->config['key'] ?? ''))
            ->timeout(60)
            ->post(rtrim((string) $this->config['base_url'], '/')."/models/{$model}", [
                'inputs' => $payload['prompt'] ?? $payload['text'] ?? '',
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => $response->json('error', 'Hugging Face error '.$response->status())];
        }

        $json = $response->json();

        return [
            'ok' => true,
            'text' => is_string($json) ? $json : json_encode($json),
            'raw' => $json,
        ];
    }
}
