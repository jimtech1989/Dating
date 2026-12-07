<?php

namespace App\Services\Fraud;

/**
 * Deterministic scam-phrase and external-link detection for messages and bios.
 * (The ML layer runs on top via AiManager::call('moderate').)
 */
class ScamPhraseFilter
{
    /** @return array{flagged: bool, matches: list<string>, external_link: bool} */
    public function scan(?string $text): array
    {
        if (blank($text)) {
            return ['flagged' => false, 'matches' => [], 'external_link' => false];
        }

        $lower = mb_strtolower($text);
        $matches = [];

        foreach ((array) config('trustheart.safety.scam_phrases', []) as $phrase) {
            if (str_contains($lower, mb_strtolower($phrase))) {
                $matches[] = $phrase;
            }
        }

        $externalLink = (bool) preg_match(
            (string) config('trustheart.safety.external_link_pattern', '/https?:\/\//i'),
            $text
        );

        return [
            'flagged' => $matches !== [] || $externalLink,
            'matches' => $matches,
            'external_link' => $externalLink,
        ];
    }
}
