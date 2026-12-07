<?php

namespace App\Services\Ai\Contracts;

interface AiProvider
{
    /** Stable provider id, e.g. "openai". */
    public function id(): string;

    public function label(): string;

    /** @return list<string> */
    public function capabilities(): array;

    /** True when the API key/credentials are present. */
    public function isConfigured(): bool;

    /**
     * Run a capability: translate, moderate, face-verify, caption, recommend,
     * fraud-score, chatbot, summarize, voice_transcribe, voice_synth,
     * nsfw_check, deepfake_check.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>  normalised result
     */
    public function run(string $capability, array $payload): array;

    /** Admin "test connection" probe. @return array{ok: bool, message: string} */
    public function testConnection(): array;
}
