<?php

namespace App\Services\Translation;

use App\Models\Message;
use App\Services\Ai\AiManager;

/**
 * Opt-in message translation (F-CORE-020 / F-CHAT2-018).
 *
 * The original message is ALWAYS stored and displayed; translation is an
 * assistive extra. When AI is unavailable/disabled the service simply returns
 * null and the UI keeps showing the original — never a blocking failure.
 */
class TranslationService
{
    public function __construct(protected AiManager $ai) {}

    /**
     * Translate a stored message for display. Stores the translation on the
     * message (translated_body / translated_locale) and returns it, or null
     * when translation is unavailable (deterministic fallback: original text).
     */
    public function translate(Message $message, string $targetLocale): ?string
    {
        if (blank($message->body)) {
            return null;
        }

        if ($message->translated_body !== null && $message->translated_locale === $targetLocale) {
            return $message->translated_body;
        }

        $result = $this->ai->call('translate', [
            'prompt' => "Translate to {$targetLocale}: ".$message->body,
            'system' => 'Translate faithfully, keep tone. Reply with the translation only.',
            'user_id' => $message->sender_id,
        ]);

        if (! ($result['ok'] ?? false) || blank($result['text'] ?? null)) {
            return null; // caller shows the original message
        }

        $message->forceFill([
            'translated_body' => $result['text'],
            'translated_locale' => $targetLocale,
        ])->save();

        return $message->translated_body;
    }
}
