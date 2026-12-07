<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class DeepgramProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        if ($capability === 'voice_synth') {
            $response = Http::withToken((string) ($this->config['key'] ?? ''))
                ->asJson()
                ->timeout(60)
                ->post('https://api.deepgram.com/v1/speak', [
                    'text' => $payload['text'] ?? '',
                ]);

            return $response->successful()
                ? ['ok' => true, 'audio' => $response->body(), 'raw' => []]
                : ['ok' => false, 'error' => 'Deepgram TTS error '.$response->status()];
        }

        // voice_transcribe
        $response = Http::withToken((string) ($this->config['key'] ?? ''))
            ->withBody($payload['audio'] ?? '', 'audio/mpeg')
            ->timeout(120)
            ->post('https://api.deepgram.com/v1/listen', [
                'model' => 'nova-2',
                'smart_format' => 'true',
            ]);

        if ($response->failed()) {
            return ['ok' => false, 'error' => 'Deepgram STT error '.$response->status()];
        }

        return [
            'ok' => true,
            'text' => (string) data_get($response->json(), 'results.channels.0.alternatives.0.transcript', ''),
            'raw' => $response->json(),
        ];
    }
}
