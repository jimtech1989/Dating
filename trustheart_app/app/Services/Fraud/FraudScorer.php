<?php

namespace App\Services\Fraud;

use App\Models\User;
use App\Services\Ai\AiManager;

/**
 * Risk scoring combining device/IP consistency, verification state, scam
 * signals and behavioural velocity. Feeds the admin fraud console.
 */
class FraudScorer
{
    public function __construct(
        protected ScamPhraseFilter $scamFilter,
        protected AiManager $ai,
    ) {}

    /** @return array{score: int, level: string, factors: array<string, mixed>} */
    public function score(User $user): array
    {
        $factors = [];
        $score = 0;

        // Verification weight.
        if (! $user->hasVerified(\App\Enums\VerificationType::Email)) {
            $score += 15;
            $factors['email_unverified'] = true;
        }
        if (! $user->hasVerified(\App\Enums\VerificationType::Phone)) {
            $score += 15;
            $factors['phone_unverified'] = true;
        }
        if (! $user->isFaceVerified()) {
            $score += 25;
            $factors['face_unverified'] = true;
        }

        // Multiple accounts on one device fingerprint.
        $fingerprints = $user->loginHistory()->pluck('device_fingerprint')->filter()->unique();
        foreach ($fingerprints as $fp) {
            $others = \App\Models\LoginHistory::query()
                ->where('device_fingerprint', $fp)
                ->where('user_id', '!=', $user->id)
                ->distinct('user_id')
                ->count('user_id');

            if ($others > 0) {
                $score += 20;
                $factors['shared_device'] = $others;
                break;
            }
        }

        // Message scam-phrase density.
        $recentMessages = \App\Models\Message::query()
            ->where('sender_id', $user->id)
            ->where('created_at', '>=', now()->subDay())
            ->get(['body']);

        $flagged = 0;
        foreach ($recentMessages as $message) {
            if ($this->scamFilter->scan($message->body)['flagged']) {
                $flagged++;
            }
        }

        if ($flagged > 0) {
            $score += min(30, $flagged * 10);
            $factors['scam_phrases'] = $flagged;
        }

        // AI-assisted profile fraud scoring — SECONDARY signal only
        // (F-CORE-022): the deterministic score above is the primary score;
        // AI can add at most +25 and is skipped entirely when the kill switch
        // is off or the provider layer is degraded (best-effort, non-blocking).
        try {
            if ($this->ai->isEnabled()) {
                $ai = $this->ai->call('fraud_score', [
                    'prompt' => 'Profile bio: '.mb_substr((string) $user->profile?->bio, 0, 500),
                    'user_id' => $user->id,
                ]);
                if (($ai['ok'] ?? false) && isset($ai['text'])) {
                    $decoded = json_decode((string) $ai['text'], true);
                    if (is_array($decoded) && isset($decoded['score'])) {
                        $score += min(25, (int) round($decoded['score'] / 4));
                        $factors['ai_score'] = $decoded['score'];
                    }
                }
            }
        } catch (\Throwable) {
            // AI layer is optional.
        }

        $score = min(100, $score);

        $user->forceFill(['fraud_score' => $score])->save();

        return [
            'score' => $score,
            'level' => match (true) {
                $score >= 70 => 'high',
                $score >= 40 => 'medium',
                default => 'low',
            },
            'factors' => $factors,
        ];
    }
}
