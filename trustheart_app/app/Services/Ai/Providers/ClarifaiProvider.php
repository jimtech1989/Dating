<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class ClarifaiProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $appId = $payload['app_id'] ?? 'main';
        $modelId = $payload['model_id'] ?? 'general-image-recognition';

        $response = Http::withHeaders(['Authorization' => 'Key '.($this->config['key'] ?? '')])
            ->asJson()
            ->timeout(60)
            ->post("https://api.clarifai.com/v2/users/{$appId}/apps/main/models/{$modelId}/outputs", [
                'inputs' => [[
                    'data' => [
                        'image' => [
                            'base64' => $payload['image_base64'] ?? '',
                            'url' => $payload['image_url'] ?? null,
                        ],
                    ],
                ]],
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => 'Clarifai error '.$response->status()];
        }

        return [
            'ok' => true,
            'concepts' => data_get($response->json(), 'outputs.0.data.concepts', []),
            'raw' => $response->json(),
        ];
    }
}
