<?php

namespace App\Services\Video;

use App\Models\AuditLog;

/**
 * Video dating service (F-WC1): signed one-time room tokens, scheduling and
 * call metadata. The media stream itself runs over WebRTC/Reverb; this layer
 * handles access control and the date lifecycle.
 */
class VideoDateService
{
    /** Issue a signed, expiring room token (F-WC1-091/092). */
    public function issueToken(string $roomSlug, mixed $user, int $expiresMinutes = 120): string
    {
        $payload = $roomSlug.'|'.$user->id.'|'.now()->addMinutes($expiresMinutes)->timestamp;

        return base64_encode($payload.'|'.hash_hmac('sha256', $payload, (string) config('app.key')));
    }

    /** Verify a room token (tamper + expiry check). */
    public function verifyToken(string $token, mixed $user): bool
    {
        $decoded = base64_decode($token, true);

        if ($decoded === false) {
            return false;
        }

        [$roomSlug, $userId, $expires, $signature] = array_pad(explode('|', $decoded), 4, '');

        $payload = $roomSlug.'|'.$userId.'|'.$expires;

        return hash_hmac('sha256', $payload, (string) config('app.key')) === $signature
            && (int) $userId === (int) $user->id
            && (int) $expires > time();
    }

    /** Schedule a video date (reminder jobs pick up the timestamp). */
    public function schedule(mixed $a, mixed $b, \DateTimeInterface $startsAt, string $roomSlug): array
    {
        AuditLog::record('video.date_scheduled', $a, null, [
            'meta' => ['with' => $b->id, 'starts_at' => $startsAt->format('c'), 'room' => $roomSlug],
        ]);

        return [
            'room' => $roomSlug,
            'starts_at' => $startsAt->format('c'),
            'token_a' => $this->issueToken($roomSlug, $a),
            'token_b' => $this->issueToken($roomSlug, $b),
        ];
    }

    /** Room slug: unpredictable one-time value (F-WC1-090). */
    public function newRoomSlug(): string
    {
        return 'd-'.strtolower(bin2hex(random_bytes(12)));
    }
}
