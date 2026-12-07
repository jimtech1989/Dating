<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class ElevenLabsProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $voiceId = $payload['voice_id'] ?? '21m00Tcm4TlvDq8ikWAM';

        $response = Http::withHeaders(['xi-api-key' => (string) ($this->config['key'] ?? '')])
            ->asJson()
            ->timeout(90)
            ->post("https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}", [
                'text' => $payload['text'] ?? '',
                'model_id' => 'eleven_multilingual_v2',
                'voice_settings' => ['stability' => 0.5, 'similarity_boost' => 0.75],
            ]);

        return $response->successful()
            ? ['ok' => true, 'audio' => $response->body(), 'raw' => []]
            : ['ok' => false, 'error' => 'ElevenLabs error '.$response->status()];
    }
}
