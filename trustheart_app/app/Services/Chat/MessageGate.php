<?php

namespace App\Services\Chat;

use App\Models\Conversation;
use App\Models\User;
use App\Services\Billing\CreditLedgerService;
use App\Services\Fraud\ScamPhraseFilter;

/**
 * Enforces pay-to-chat rules before a message is accepted:
 *  - block/mute checks, verified-only inboxes,
 *  - free daily quota vs paid credits / unlocked passes,
 *  - scam-phrase inline warnings and external-payment auto-flagging.
 */
class MessageGate
{
    public function __construct(
        protected CreditLedgerService $credits,
        protected ScamPhraseFilter $scamFilter,
    ) {}

    /**
     * @return array{allowed: bool, reason: ?string, warning: ?string, consumes_credit: bool}
     */
    public function check(User $sender, Conversation $conversation, string $body): array
    {
        $recipient = $conversation->otherParticipant($sender->id);

        if ($recipient === null) {
            return ['allowed' => false, 'reason' => 'Conversation has no recipient.', 'warning' => null, 'consumes_credit' => false];
        }

        // Blocks both ways.
        $blocked = $sender->blocks()->where('blocked_id', $recipient->id)->exists()
            || $recipient->blocks()->where('blocked_id', $sender->id)->exists();

        if ($blocked) {
            return ['allowed' => false, 'reason' => 'You cannot message this member.', 'warning' => null, 'consumes_credit' => false];
        }

        // Verified-only inbox.
        if ($recipient->profile?->verified_only_inbox && ! $sender->isFaceVerified()) {
            return ['allowed' => false, 'reason' => 'This member only accepts messages from verified profiles.', 'warning' => null, 'consumes_credit' => false];
        }

        // Scam-phrase inline warning (send allowed but flagged).
        $scan = $this->scamFilter->scan($body);
        $warning = null;

        if ($scan['flagged']) {
            $warning = $scan['external_link'] && $scan['matches'] === []
                ? 'Links are not allowed in first messages — sharing external links can expose you to scams.'
                : '⚠️ This message contains phrases commonly used by scammers. Never send money to anyone you have not met. Send anyway?';
        }

        // Pay gate: unlocked conversation, credits, or free quota.
        $consumesCredit = false;

        if ($conversation->isUnlocked()) {
            return ['allowed' => true, 'reason' => null, 'warning' => $warning, 'consumes_credit' => false];
        }

        if ($sender->creditBalance() > 0) {
            $consumesCredit = true;
        } elseif ($sender->dailyMessagesUsed() >= $sender->dailyMessageQuota()) {
            return [
                'allowed' => false,
                'reason' => 'Daily free messages used up. Buy a chat pack to keep the conversation going.',
                'warning' => $warning,
                'consumes_credit' => false,
            ];
        }

        return ['allowed' => true, 'reason' => null, 'warning' => $warning, 'consumes_credit' => $consumesCredit];
    }

    /** Charge for the message after it is sent. */
    public function settle(User $sender, Conversation $conversation, bool $consumesCredit): void
    {
        if ($consumesCredit) {
            $this->credits->consume(
                $sender,
                (int) config('trustheart.chat.credits_per_message', 1),
                'chat:message',
                $conversation
            );
        }
    }
}
