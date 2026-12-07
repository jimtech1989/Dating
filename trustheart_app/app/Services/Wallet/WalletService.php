<?php

namespace App\Services\Wallet;

use App\Models\AuditLog;
use App\Models\Wallet;
use App\Models\WalletEntry;
use Illuminate\Support\Facades\DB;

/**
 * Wallet service (F-WC10): append-only, idempotent credit ledger with
 * double-spend protection. Every mutation is audited.
 */
class WalletService
{
    /** Get-or-create the member wallet. */
    public function for(mixed $user): Wallet
    {
        return Wallet::query()->firstOrCreate(['user_id' => $user->id], [
            'currency' => 'KES',
            'balance_credits' => 0,
        ]);
    }

    /**
     * Apply a signed credit/debit. Idempotent per $reference (F-WC10-008).
     * Positive amount = credit, negative = debit. Never throws on repeat.
     */
    public function apply(mixed $user, int $amount, string $type, string $reference, string $description = ''): ?WalletEntry
    {
        return DB::transaction(function () use ($user, $amount, $type, $reference, $description) {
            $wallet = $this->for($user)->lockForUpdate();

            if (WalletEntry::query()->where('reference', $reference)->exists()) {
                return null; // idempotent replay
            }

            if ($amount < 0 && $wallet->balance_credits + $amount < 0) {
                abort(422, 'Insufficient credits.');
            }

            $entry = WalletEntry::query()->create([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'type' => $type,
                'reference' => $reference,
                'description' => $description,
            ]);

            $wallet->increment('balance_credits', $amount);

            AuditLog::record('wallet.entry', $user, $wallet, [
                'meta' => ['amount' => $amount, 'type' => $type, 'reference' => $reference],
            ]);

            return $entry;
        });
    }

    /** Transfer credits between verified members (F-WC10-011), both sides ledgered. */
    public function transfer(mixed $from, mixed $to, int $amount, string $memo = ''): void
    {
        abort_if($amount <= 0, 422, 'Transfer amount must be positive.');
        abort_if($from->id === $to->id, 422, 'Cannot transfer to self.');

        $ref = 'TXF-'.$from->id.'-'.$to->id.'-'.time().'-'.$amount;

        DB::transaction(function () use ($from, $to, $amount, $memo, $ref) {
            $this->apply($from, -$amount, 'transfer_out', $ref, 'Transfer to member: '.$memo);
            $this->apply($to, $amount, 'transfer_in', $ref.':in', 'Transfer from member: '.$memo);
        });
    }
}
