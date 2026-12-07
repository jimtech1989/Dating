<?php

namespace App\Services\Billing;

use App\Models\CreditLedger;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Double-entry-style credit ledger for chat credits, coins and referral
 * credits. Every balance change is a row; balance is derived.
 */
class CreditLedgerService
{
    public function add(User $user, int $delta, string $reason, mixed $reference = null, array $meta = []): CreditLedger
    {
        return DB::transaction(function () use ($user, $delta, $reason, $reference, $meta) {
            $balance = $user->creditBalance() + $delta;

            return CreditLedger::query()->create([
                'user_id' => $user->id,
                'delta' => $delta,
                'balance_after' => max(0, $balance),
                'reason' => $reason,
                'reference_type' => $reference !== null ? $reference::class : null,
                'reference_id' => $reference?->getKey(),
                'meta' => $meta,
            ]);
        });
    }

    /**
     * Consume credits for a chat message. Returns false when balance is
     * insufficient (caller decides whether to fall back to free quota).
     */
    public function consume(User $user, int $amount, string $reason, mixed $reference = null): bool
    {
        if ($user->creditBalance() < $amount) {
            return false;
        }

        $this->add($user, -$amount, $reason, $reference);

        return true;
    }

    public function transfer(User $from, User $to, int $amount, string $reason): bool
    {
        return DB::transaction(function () use ($from, $to, $amount, $reason) {
            if ($from->creditBalance() < $amount) {
                return false;
            }

            $this->consume($from, $amount, $reason.':out', $to);
            $this->add($to, $amount, $reason.':in', $from);

            return true;
        });
    }
}
