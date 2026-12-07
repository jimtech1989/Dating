<?php

namespace App\Services\Auth;

use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Account lockout with progressive delays (F-AUTH2-009/010) and
 * enumeration-safe behaviour (F-AUTH2-016). Deterministic counters on the
 * user row — visible to admins, reset on successful login.
 */
class AccountLockoutService
{
    /** @return array<int, int> attempts => lock minutes */
    public const DELAYS = [
        5 => 5,
        8 => 15,
        12 => 60,
        15 => 240,
    ];

    public function isLocked(?User $user): bool
    {
        return $user !== null
            && $user->locked_until !== null
            && $user->locked_until->isFuture();
    }

    public function recordFailure(Request $request, ?User $user): void
    {
        LoginHistory::query()->create([
            'user_id' => $user?->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'successful' => false,
            'failure_reason' => 'invalid_credentials',
            'logged_in_at' => now(),
        ]);

        if ($user === null) {
            return;
        }

        $failures = ((int) $user->failed_login_count) + 1;
        $lockMinutes = 0;

        foreach (self::DELAYS as $threshold => $minutes) {
            if ($failures >= $threshold) {
                $lockMinutes = $minutes;
            }
        }

        $user->forceFill([
            'failed_login_count' => $failures,
            'locked_until' => $lockMinutes > 0 ? now()->addMinutes($lockMinutes) : $user->locked_until,
        ])->save();
    }

    public function recordSuccess(User $user, Request $request): void
    {
        $user->forceFill(['failed_login_count' => 0, 'locked_until' => null])->save();

        LoginHistory::query()->create([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'successful' => true,
            'logged_in_at' => now(),
        ]);
    }

    /** F-AUTH2-004: login from a new country triggers step-up (2FA/challenge). */
    public function isNewCountry(User $user, Request $request, ?string $country): bool
    {
        if ($country === null) {
            return false;
        }

        $known = LoginHistory::query()
            ->where('user_id', $user->id)
            ->whereNotNull('country')
            ->distinct()
            ->pluck('country');

        return $known->isNotEmpty() && ! $known->contains($country);
    }
}
