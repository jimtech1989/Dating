<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use Illuminate\Support\Facades\Http;

class AssemblyAiProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $upload = Http::withToken((string) ($this->config['key'] ?? ''))
            ->withBody($payload['audio'] ?? '', 'application/octet-stream')
            ->timeout(120)
            ->post('https://api.assemblyai.com/v2/upload');

        if ($upload->failed()) {
            return ['ok' => false, 'error' => 'AssemblyAI upload error.'];
        }

        $transcript = Http::withToken((string) ($this->config['key'] ?? ''))
            ->asJson()
            ->post('https://api.assemblyai.com/v2/transcript', [
                'audio_url' => $upload->json('upload_url'),
            ]);

        return $transcript->successful()
            ? ['ok' => true, 'text' => '', 'raw' => $transcript->json(), 'poll_id' => $transcript->json('id')]
            : ['ok' => false, 'error' => 'AssemblyAI transcript error.'];
    }
}
