<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class ReplicateProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $response = Http::withToken((string) ($this->config['key'] ?? ''))
            ->withHeaders(['Prefer' => 'wait'])
            ->timeout(90)
            ->post('https://api.replicate.com/v1/models/'.($payload['model'] ?? 'meta/meta-llama-3-8b-instruct').'/predictions', [
                'input' => [
                    'prompt' => $payload['prompt'] ?? $payload['text'] ?? '',
                ],
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => $response->json('detail', 'Replicate error '.$response->status())];
        }

        $json = $response->json();

        return [
            'ok' => true,
            'text' => is_array($json['output'] ?? null) ? implode(' ', $json['output']) : (string) ($json['output'] ?? ''),
            'raw' => $json,
        ];
    }
}
