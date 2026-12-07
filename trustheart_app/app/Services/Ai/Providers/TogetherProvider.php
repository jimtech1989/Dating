<?php

namespace App\Services\Ai\Providers;

class TogetherProvider extends OpenAiCompatibleProvider
{
    protected function defaultModel(): string
    {
        return 'meta-llama/Meta-Llama-3.1-8B-Instruct-Turbo';
    }
}
