<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class StabilityProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        // Stability's image-to-text / moderation style endpoints.
        $response = Http::withToken((string) ($this->config['key'] ?? ''))
            ->timeout(60)
            ->asMultipart()
            ->post(rtrim((string) $this->config['base_url'], '/').'/image/analyze', [
                ['name' => 'image', 'contents' => $payload['image'] ?? '', 'filename' => 'image.jpg'],
                ['name' => 'output_format', 'contents' => 'json'],
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => 'Stability error '.$response->status()];
        }

        return [
            'ok' => true,
            'nsfw' => (float) data_get($response->json(), 'nudity.sexual_activity', 0),
            'raw' => $response->json(),
        ];
    }
}
