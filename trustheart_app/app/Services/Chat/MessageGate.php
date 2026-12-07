<?php

namespace App\Services\Chat;

use App\Models\Conversation;
use App\Models\User;
use App\Services\Ai\AiManager;
use App\Services\Billing\CreditLedgerService;
use App\Services\Fraud\ScamPhraseFilter;

/**
 * Enforces pay-to-chat rules before a message is accepted:
 *  - block/mute checks, verified-only inboxes,
 *  - free daily quota vs paid credits / unlocked passes,
 *  - deterministic scam-phrase warnings (rules engine PRIMARY — F-CORE-007),
 *  - optional AI second-opinion confidence (F-CORE-019) that can only ADD
 *    signal, never suppress a rule-based warning, and never blocks sending.
 */
class MessageGate
{
    public function __construct(
        protected CreditLedgerService $credits,
        protected ScamPhraseFilter $scamFilter,
        protected SpamHeuristics $spamHeuristics,
        protected AiManager $ai,
    ) {}

    /**
     * @return array{allowed: bool, reason: ?string, warning: ?string, consumes_credit: bool, flags: array<string, mixed>}
     */
    public function check(User $sender, Conversation $conversation, string $body): array
    {
        $recipient = $conversation->otherParticipant($sender->id);

        if ($recipient === null) {
            return $this->deny('Conversation has no recipient.');
        }

        // Blocks both ways.
        $blocked = $sender->blocks()->where('blocked_id', $recipient->id)->exists()
            || $recipient->blocks()->where('blocked_id', $sender->id)->exists();

        if ($blocked) {
            return $this->deny('You cannot message this member.');
        }

        // Verified-only inbox.
        if ($recipient->profile?->verified_only_inbox && ! $sender->isFaceVerified()) {
            return $this->deny('This member only accepts messages from verified profiles.');
        }

        // --- Deterministic rules first (F-CORE-019 / F-SAFE2-013) ----------
        $inspection = $this->scamFilter->inspect($body);
        $spam = $this->spamHeuristics->analyse($sender->id, $body, $conversation->id);

        $warning = null;

        if ($inspection['flagged']) {
            $warning = $inspection['external_link'] && $inspection['matches'] === []
                ? 'Links are not allowed in first messages — sharing external links can expose you to scams.'
                : '⚠️ This message contains phrases commonly used by scammers ('
                    .implode(', ', array_slice($inspection['categories'], 0, 3))
                    .'). Never send money to anyone you have not met. Send anyway?';
        }

        if ($spam['spammy'] && $warning === null) {
            $warning = '⚠️ You are sending messages very quickly — please slow down.';
        }

        // --- Optional AI second opinion (non-blocking) ---------------------
        $aiConfidence = null;
        if ($inspection['flagged'] && $this->ai->isEnabled()) {
            $ai = $this->ai->call('moderate', ['text' => $body, 'user_id' => $sender->id]);
            $aiConfidence = ($ai['ok'] ?? false) ? ($ai['flagged'] ?? null) : null;
        }

        // Pay gate: unlocked conversation, credits, or free quota.
        $consumesCredit = false;

        if ($conversation->isUnlocked()) {
            return [
                'allowed' => true, 'reason' => null, 'warning' => $warning,
                'consumes_credit' => false,
                'flags' => $this->flags($inspection, $spam, $aiConfidence),
            ];
        }

        if ($sender->creditBalance() > 0) {
            $consumesCredit = true;
        } elseif ($sender->dailyMessagesUsed() >= $sender->dailyMessageQuota()) {
            $denied = $this->deny('Daily free messages used up. Buy a chat pack to keep the conversation going.');
            $denied['warning'] = $warning;

            return $denied;
        }

        return [
            'allowed' => true,
            'reason' => null,
            'warning' => $warning,
            'consumes_credit' => $consumesCredit,
            'flags' => $this->flags($inspection, $spam, $aiConfidence),
        ];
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

    /** @return array{allowed: bool, reason: string, warning: ?string, consumes_credit: bool, flags: array<string, mixed>} */
    protected function deny(string $reason): array
    {
        return ['allowed' => false, 'reason' => $reason, 'warning' => null, 'consumes_credit' => false, 'flags' => []];
    }

    /**
     * @param  array<string, mixed>  $inspection
     * @param  array<string, mixed>  $spam
     * @return array<string, mixed>
     */
    protected function flags(array $inspection, array $spam, mixed $aiConfidence): array
    {
        return [
            'rules' => [
                'categories' => $inspection['categories'],
                'score' => $inspection['score'],
                'external_link' => $inspection['external_link'],
            ],
            'spam_heuristics' => $spam['reasons'],
            'ai_second_opinion' => $aiConfidence, // null when AI off/unavailable
        ];
    }
}
