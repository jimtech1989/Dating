<?php

namespace App\Services\Ai\Providers;

class MistralProvider extends OpenAiCompatibleProvider
{
    protected function defaultModel(): string
    {
        return 'mistral-small-latest';
    }
}
