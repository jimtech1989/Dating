<?php

namespace App\Services\Ai\Providers;

class GroqProvider extends OpenAiCompatibleProvider
{
    protected function defaultModel(): string
    {
        return 'llama-3.3-70b-versatile';
    }
}
