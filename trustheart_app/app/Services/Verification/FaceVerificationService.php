<?php

namespace App\Services\Verification;

use App\Enums\VerificationStatus;
use App\Enums\VerificationType;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\Verification;
use App\Models\VerificationAttempt;
use App\Services\Ai\AiManager;

/**
 * Orchestrates the live head-motion verification flow end-to-end:
 * challenge generation → frame analysis → anti-spoof → face match → verdict,
 * with attempt limits, manual-review fallback and a full audit trail.
 */
class FaceVerificationService
{
    public function __construct(
        protected LivenessAnalyzer $liveness,
        protected AntiSpoofGuard $antiSpoof,
        protected AiManager $ai,
    ) {}

    /** Randomised challenge order for one attempt. */
    public function generateChallenge(): array
    {
        $directions = config('trustheart.verification.challenge_directions', ['left', 'right', 'up', 'down']);
        shuffle($directions);

        return $directions;
    }

    /**
     * Process one capture attempt.
     *
     * @param  list<array{t: float, yaw: float, pitch: float, quality: float}>  $frames
     * @param  list<string>  $challenge
     * @return array{status: string, reason: ?string, verification: ?Verification}
     */
    public function processAttempt(User $user, array $frames, array $challenge, ?string $profilePhotoBase64 = null, ?string $captureBase64 = null): array
    {
        // Attempt rate limit.
        $today = $user->verificationAttempts()->whereDate('created_at', today())->count();
        if ($today >= config('trustheart.verification.max_attempts_per_day', 5)) {
            return ['status' => 'rate_limited', 'reason' => 'Too many verification attempts today. Try again tomorrow.', 'verification' => null];
        }

        $liveness = $this->liveness->analyse($frames, $challenge);
        $spoof = $this->antiSpoof->inspect($frames, $profilePhotoBase64, $captureBase64);

        $attempt = VerificationAttempt::query()->create([
            'user_id' => $user->id,
            'challenge_sequence' => $challenge,
            'completed_directions' => $liveness['completed'],
            'frames_path' => null,
            'liveness_score' => $liveness['score'],
            'spoof_signals' => $spoof['signals'],
            'motion_trajectory_ok' => $liveness['passed'],
            'result' => ($liveness['passed'] && $spoof['passed']) ? 'passed' : 'failed',
            'failure_reason' => implode(' ', $liveness['reasons']) ?: null,
            'ip_address' => request()?->ip(),
            'user_agent' => substr((string) request()?->userAgent(), 0, 500),
        ]);

        AuditLog::record('verification.attempt', $user, $attempt, [
            'meta' => ['liveness' => $liveness['score'], 'spoof' => $spoof['spoof_score']],
        ]);

        if (! $liveness['passed'] || ! $spoof['passed']) {
            return [
                'status' => 'failed',
                'reason' => implode(' ', $liveness['reasons']) ?: 'Spoofing signals detected.',
                'verification' => null,
            ];
        }

        // Face match against profile photos. DECISION RULE IS LOCAL
        // (F-CORE-018): AI supplies a score when available; when the AI layer
        // is disabled/unavailable the attempt goes to the manual review queue
        // (F-VER2-017) — it is NEVER silently auto-approved.
        $matchScore = null;

        if ($profilePhotoBase64 !== null && $captureBase64 !== null) {
            $match = $this->ai->call('face_verify', [
                'action' => 'compare',
                'image1' => $profilePhotoBase64,
                'image2' => $captureBase64,
                'user_id' => $user->id,
            ]);

            if (($match['ok'] ?? false)) {
                $raw = (float) ($match['confidence'] ?? data_get($match, 'raw.confidence', 0));
                $matchScore = $raw > 1.0 ? $raw / 100 : $raw; // normalise 0–100 → 0–1
            }
        }

        $threshold = (float) config('trustheart.verification.face_match_threshold', 0.80);
        $matchOk = $matchScore !== null && $matchScore >= $threshold;

        if ($matchScore !== null && ! $matchOk) {
            return ['status' => 'failed', 'reason' => 'Face did not match your profile photos.', 'verification' => null];
        }

        // Duplicate-face detection across accounts (deterministic hash check).
        $faceHash = hash('sha256', (string) $captureBase64);
        $duplicate = Verification::query()
            ->where('face_hash', $faceHash)
            ->where('user_id', '!=', $user->id)
            ->where('status', VerificationStatus::Approved)
            ->exists();

        // Manual review when: no AI score available, borderline score, or a
        // duplicate face was found.
        $needsReview = ! $matchOk || $duplicate;

        $verification = Verification::query()->updateOrCreate(
            ['user_id' => $user->id, 'type' => VerificationType::Face],
            [
                'status' => $needsReview ? VerificationStatus::InReview : VerificationStatus::Approved,
                'provider' => 'liveness-pipeline',
                'confidence' => $matchScore !== null ? round($matchScore, 4) : null,
                'liveness_score' => $liveness['score'],
                'spoof_score' => $spoof['spoof_score'],
                'face_hash' => $faceHash,
                'meta' => ['challenge' => $challenge, 'duplicate_face' => $duplicate, 'ai_match_available' => $matchScore !== null],
                'reviewed_at' => $needsReview ? null : now(),
                'expires_at' => now()->addMonths(config('trustheart.verification.reverify_every_months', 12)),
            ]
        );

        AuditLog::record('verification.'.$verification->status->value, $user, $verification);

        return [
            'status' => $needsReview ? 'in_review' : 'approved',
            'reason' => match (true) {
                $duplicate => 'A similar face exists on another account — queued for manual review.',
                $matchScore === null => 'Automated face match unavailable — queued for manual review (your liveness passed ✓).',
                default => null,
            },
            'verification' => $verification,
        ];
    }
}
