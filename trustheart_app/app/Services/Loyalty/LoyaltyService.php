<?php

namespace App\Services\Loyalty;

use App\Models\LoyaltyLedger;

/**
 * Loyalty service (F-WC12): append-only points ledger with tier thresholds,
 * expiry tracking and idempotent earning — honest actions only.
 */
class LoyaltyService
{
    public const TIERS = [
        'platinum' => 50000,
        'gold' => 20000,
        'silver' => 5000,
        'bronze' => 0,
    ];

    /** Award points idempotently (F-WC12-048). */
    public function award(mixed $user, int $points, string $type, string $reference, ?\DateTimeInterface $expiresAt = null): ?LoyaltyLedger
    {
        if (LoyaltyLedger::query()->where('reference', $reference)->exists()) {
            return null;
        }

        return LoyaltyLedger::query()->create([
            'user_id' => $user->id,
            'points' => $points,
            'type' => $type,
            'reference' => $reference,
            'expires_at' => $expiresAt ?? now()->addYear(),
        ]);
    }

    /** Current points balance (sum of non-expired ledger). */
    public function balance(mixed $user): int
    {
        return (int) LoyaltyLedger::query()
            ->where('user_id', $user->id)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->sum('points');
    }

    /** Tier from lifetime balance (transparent thresholds — F-WC12-022). */
    public function tier(mixed $user): string
    {
        $balance = $this->balance($user);

        foreach (self::TIERS as $tier => $threshold) {
            if ($balance >= $threshold) {
                return $tier;
            }
        }

        return 'bronze';
    }

    /** Redeem points for a reward (debits ledger, idempotent ref). */
    public function redeem(mixed $user, int $points, string $reward, string $reference): bool
    {
        abort_if($points <= 0, 422, 'Points must be positive.');
        abort_if($this->balance($user) < $points, 422, 'Insufficient points.');

        $this->award($user, -$points, 'redemption', $reference, now()->addYear());

        return true;
    }
}
