<?php

namespace App\Services\Fraud;

use App\Services\Safety\SafetyRulesEngine;

/**
 * Deterministic scam-phrase and external-link detection for messages and bios.
 *
 * Thin wrapper over SafetyRulesEngine (kept for back-compatibility with the
 * F-SAFE call sites and tests). Purely rule-based — works with AI disabled.
 * The optional AI "second opinion" lives in MessageGate, never here.
 */
class ScamPhraseFilter
{
    public function __construct(protected SafetyRulesEngine $engine) {}

    /** @return array{flagged: bool, matches: list<string>, external_link: bool} */
    public function scan(?string $text): array
    {
        $result = $this->engine->scan($text);

        return [
            'flagged' => $result['flagged'] || $result['external_link'],
            'matches' => $result['matches'],
            'external_link' => $result['external_link'],
        ];
    }

    /** Full rule-engine result including category scores (F-SAFE2-004). */
    public function inspect(?string $text): array
    {
        return $this->engine->scan($text);
    }
}
