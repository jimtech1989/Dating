<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

/**
 * Face++ — face detection, compare and liveness/anti-spoof signals used by the
 * live head-motion verification pipeline.
 */
class FacePlusPlusProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $base = rtrim((string) ($this->config['base_url'] ?? 'https://api-us.faceplusplus.com/facepp/v3'), '/');

        if (($payload['action'] ?? '') === 'compare') {
            $response = Http::asMultipart()->timeout(60)->post($base.'/compare', [
                ['name' => 'api_key', 'contents' => (string) ($this->config['key'] ?? '')],
                ['name' => 'api_secret', 'contents' => (string) ($this->config['secret'] ?? '')],
                ['name' => 'image_base64_1', 'contents' => $payload['image1'] ?? ''],
                ['name' => 'image_base64_2', 'contents' => $payload['image2'] ?? ''],
            ]);

            if ($response->failed()) {
                return ['ok' => false, 'error' => 'Face++ compare error: '.(string) $response->json('error_message', $response->status())];
            }

            return [
                'ok' => true,
                'confidence' => (float) data_get($response->json(), 'confidence', 0),
                'threshold' => data_get($response->json(), 'thresholds.1e-3'),
                'raw' => $response->json(),
            ];
        }

        // Default: face detect with liveness attributes.
        $response = Http::asMultipart()->timeout(60)->post($base.'/detect', [
            ['name' => 'api_key', 'contents' => (string) ($this->config['key'] ?? '')],
            ['name' => 'api_secret', 'contents' => (string) ($this->config['secret'] ?? '')],
            ['name' => 'image_base64', 'contents' => $payload['image'] ?? ''],
            ['name' => 'return_attributes', 'contents' => 'facequality,faceshape,blur,eyestatus,age,spoofing'],
        ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => 'Face++ detect error: '.(string) $response->json('error_message', $response->status())];
        }

        return [
            'ok' => true,
            'faces' => data_get($response->json(), 'faces', []),
            'spoof' => data_get($response->json(), 'faces.0.attributes.spoofing.result', 'none'),
            'raw' => $response->json(),
        ];
    }
}
