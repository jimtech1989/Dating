<?php

namespace App\Services\Gifting;

use App\Models\AuditLog;
use App\Models\Gift;
use App\Models\GiftSend;
use App\Services\Wallet\WalletService;

/**
 * Gifting service (F-WC9): wallet-funded gift sends with idempotent
 * references, transparent pricing and decline-and-refund support.
 */
class GiftingService
{
    public function __construct(private WalletService $wallet)
    {
    }

    /** Purchase + deliver a gift. Idempotent per $reference (F-WC9-051). */
    public function send(Gift $gift, mixed $sender, mixed $recipient, string $message = '', ?string $reference = null): GiftSend
    {
        abort_if(! $gift->active, 422, 'Gift unavailable.');
        abort_if($sender->id === $recipient->id, 422, 'Cannot gift yourself.');

        $reference ??= 'GIFT-'.$gift->id.'-'.$sender->id.'-'.time();

        $existing = GiftSend::query()->where('reference', $reference)->first();
        if ($existing !== null) {
            return $existing; // idempotent replay
        }

        // Debit the sender's wallet first (append-only ledger).
        $this->wallet->apply($sender, -$gift->price_credits, 'gift_purchase', $reference, 'Gift: '.$gift->name);

        return GiftSend::query()->create([
            'gift_id' => $gift->id,
            'sender_id' => $sender->id,
            'recipient_id' => $recipient->id,
            'message' => $message,
            'status' => 'delivered',
            'reference' => $reference,
        ]);
    }

    /** Recipient declines → refund the sender (F-WC9-010). */
    public function decline(GiftSend $send, mixed $recipient): void
    {
        abort_if($send->recipient_id !== $recipient->id, 403, 'Not your gift.');
        abort_if($send->status !== 'delivered', 422, 'Gift already settled.');

        $send->update(['status' => 'declined']);

        $this->wallet->apply(
            $send->sender,
            $send->gift->price_credits,
            'gift_refund',
            $send->reference.':refund',
            'Gift declined — refund'
        );

        AuditLog::record('gift.declined', $recipient, $send);
    }
}
