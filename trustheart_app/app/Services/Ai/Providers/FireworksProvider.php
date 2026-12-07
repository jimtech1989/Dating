<?php

namespace App\Services\Ai\Providers;

class FireworksProvider extends OpenAiCompatibleProvider
{
    protected function defaultModel(): string
    {
        return 'accounts/fireworks/models/llama-v3p1-8b-instruct';
    }
}
