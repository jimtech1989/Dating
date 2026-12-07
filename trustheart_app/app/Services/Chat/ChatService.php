<?php

namespace App\Services\Chat;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\Fraud\ScamPhraseFilter;
use Illuminate\Support\Facades\DB;

class ChatService
{
    public function __construct(
        protected MessageGate $gate,
        protected ScamPhraseFilter $scamFilter,
    ) {}

    /**
     * Send a message through the pay gate + moderation pipeline.
     *
     * @return array{message: ?Message, error: ?string, warning: ?string}
     */
    public function send(User $sender, Conversation $conversation, string $body, string $type = Message::TYPE_TEXT, ?string $attachmentPath = null): array
    {
        $decision = $this->gate->check($sender, $conversation, $body);

        if (! $decision['allowed']) {
            return ['message' => null, 'error' => $decision['reason'], 'warning' => $decision['warning']];
        }

        $message = DB::transaction(function () use ($sender, $conversation, $body, $type, $attachmentPath, $decision) {
            $message = Message::query()->create([
                'conversation_id' => $conversation->id,
                'sender_id' => $sender->id,
                'type' => $type,
                'body' => $body,
                'attachment_path' => $attachmentPath,
                'sent_at' => now(),
                'scam_flagged' => (bool) $decision['warning'],
                'moderation_flags' => $decision['flags'] ?? $this->scamFilter->scan($body),
                'credits_used' => $decision['consumes_credit'] ? 1 : 0,
            ]);

            $conversation->update([
                'last_message_id' => $message->id,
                'last_message_at' => now(),
            ]);

            $this->gate->settle($sender, $conversation, $decision['consumes_credit']);

            return $message;
        });

        MessageSent::dispatch($message);

        return ['message' => $message, 'error' => null, 'warning' => $decision['warning']];
    }

    /** @return array{conversation: Conversation, created: bool} */
    public function startConversation(User $a, User $b): array
    {
        $existing = Conversation::query()
            ->where('type', Conversation::TYPE_DIRECT)
            ->where(function ($q) use ($a, $b) {
                $q->where(function ($inner) use ($a, $b) {
                    $inner->where('initiator_id', $a->id)->where('recipient_id', $b->id);
                })->orWhere(function ($inner) use ($a, $b) {
                    $inner->where('initiator_id', $b->id)->where('recipient_id', $a->id);
                });
            })->first();

        if ($existing !== null) {
            return ['conversation' => $existing, 'created' => false];
        }

        $conversation = Conversation::query()->create([
            'type' => Conversation::TYPE_DIRECT,
            'initiator_id' => $a->id,
            'recipient_id' => $b->id,
        ]);

        $conversation->participants()->attach([$a->id, $b->id]);

        return ['conversation' => $conversation, 'created' => true];
    }
}
