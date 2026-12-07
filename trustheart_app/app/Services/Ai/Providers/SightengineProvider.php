<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class SightengineProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        // models: nudity, weapon, recreational_drug, scam, face-anti-spoofing
        $models = $capability === 'deepfake_check'
            ? 'face-anti-spoofing,deepfake'
            : 'nudity,scam,face-anti-spoofing';

        $response = Http::asMultipart()->timeout(60)->post(
            rtrim((string) ($this->config['base_url'] ?? 'https://api.sightengine.com/1.0'), '/').'/check.json',
            [
                ['name' => 'models', 'contents' => $models],
                ['name' => 'api_user', 'contents' => (string) ($this->config['api_user'] ?? env('SIGHTENGINE_API_USER', ''))],
                ['name' => 'api_secret', 'contents' => (string) ($this->config['key'] ?? '')],
                ['name' => 'media', 'contents' => $payload['image'] ?? '', 'filename' => 'image.jpg'],
            ]
        );

        if ($response->failed()) {
            return ['ok' => false, 'error' => 'Sightengine error '.$response->status()];
        }

        $json = $response->json();

        return [
            'ok' => true,
            'nsfw' => (float) data_get($json, 'nudity.sexual_activity', 0),
            'spoof' => (float) data_get($json, 'face.anti_spoofing.score', 0),
            'raw' => $json,
        ];
    }
}
