<?php

namespace App\Services\Referral;

use App\Models\AuditLog;
use App\Models\Referral;
use App\Services\Wallet\WalletService;
use Illuminate\Support\Str;

/**
 * Referral programme (F-WC11): unique codes, join attribution and
 * fraud-resistant reward issuance via the wallet ledger.
 */
class ReferralService
{
    public function __construct(private WalletService $wallet)
    {
    }

    /** Issue (or return) the member's referral code. */
    public function codeFor(mixed $user): string
    {
        $existing = Referral::query()
            ->where('referrer_id', $user->id)
            ->whereNull('referred_id')
            ->first();

        return $existing?->code ?? Referral::query()->create([
            'referrer_id' => $user->id,
            'code' => strtoupper(Str::random(8)),
            'status' => 'issued',
        ])->code;
    }

    /**
     * Attribute a new signup to a referral code and pay both sides.
     * Guards: self-referral and one-referral-per-referred.
     */
    public function attributeJoin(string $code, mixed $newUser, int $rewardCredits = 100): Referral
    {
        $referral = Referral::query()->where('code', strtoupper($code))->firstOrFail();

        abort_if($referral->referrer_id === $newUser->id, 422, 'Self-referral is not allowed.');
        abort_if(
            Referral::query()->where('referred_id', $newUser->id)->exists(),
            422,
            'Account already attributed to a referral.'
        );

        $referral->update(['referred_id' => $newUser->id, 'status' => 'joined']);

        // Reward both sides through the append-only ledger (idempotent refs).
        $this->wallet->apply($referral->referrer, $rewardCredits, 'referral_reward', 'REF-OUT-'.$referral->id, 'Referral reward');
        $this->wallet->apply($newUser, (int) ($rewardCredits / 2), 'referral_bonus', 'REF-IN-'.$referral->id, 'Referral welcome bonus');

        $referral->update(['status' => 'rewarded', 'reward_credits' => $rewardCredits, 'rewarded_at' => now()]);

        AuditLog::record('referral.rewarded', $referral->referrer, $referral, [
            'meta' => ['referred' => $newUser->id, 'credits' => $rewardCredits],
        ]);

        return $referral;
    }
}
