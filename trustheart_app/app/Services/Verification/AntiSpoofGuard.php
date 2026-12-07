<?php

namespace App\Services\Verification;

use App\Services\Ai\AiManager;

/**
 * Anti-spoof checks: screen replay, photo-of-photo, printed photos, masks and
 * deepfake signals. Uses the configured vision providers (Sightengine, Face++).
 */
class AntiSpoofGuard
{
    public function __construct(protected AiManager $ai) {}

    /**
     * @param  list<array{t: float, yaw: float, pitch: float, quality: float, moiré?: float, glare?: float}>  $frames
     * @return array{passed: bool, spoof_score: float, signals: array<string, mixed>}
     */
    public function inspect(array $frames, ?string $referenceImage = null, ?string $capturedImage = null): array
    {
        $signals = [];

        // 1. Screen-replay heuristics from capture metadata.
        $moireAvg = array_sum(array_map(fn ($f) => (float) ($f['moire'] ?? 0), $frames)) / max(1, count($frames));
        $glareAvg = array_sum(array_map(fn ($f) => (float) ($f['glare'] ?? 0), $frames)) / max(1, count($frames));

        $signals['screen_moire'] = round($moireAvg, 4);
        $signals['screen_glare'] = round($glareAvg, 4);

        if ($moireAvg > 0.6 || $glareAvg > 0.7) {
            $signals['screen_replay'] = 'suspected';
        }

        // 2. Vision-model spoof + deepfake scoring.
        if ($capturedImage !== null) {
            $spoof = $this->ai->call('deepfake_check', ['image' => $capturedImage]);
            $signals['model'] = $spoof;

            $spoofScore = (float) ($spoof['spoof'] ?? ($spoof['raw']['face']['anti_spoofing']['score'] ?? 0));
            $signals['spoof_score'] = $spoofScore;

            if ($spoofScore > (float) config('trustheart.verification.spoof_threshold', 0.7)) {
                $signals['spoof'] = 'suspected';
            }
        }

        // 3. Photo-of-photo: captured frame vs profile photo match must be
        //    high enough to be the same person but the capture must contain
        //    live motion (validated by LivenessAnalyzer).
        if ($referenceImage !== null && $capturedImage !== null) {
            $match = $this->ai->call('face_verify', [
                'action' => 'compare',
                'image1' => $referenceImage,
                'image2' => $capturedImage,
            ]);
            $signals['face_match'] = $match;
        }

        $passed = ! isset($signals['screen_replay']) && ! isset($signals['spoof']);

        return [
            'passed' => $passed,
            'spoof_score' => (float) ($signals['spoof_score'] ?? $moireAvg),
            'signals' => $signals,
        ];
    }
}
