<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        return [
            'conversation_id' => Conversation::factory(),
            'sender_id' => User::factory(),
            'type' => Message::TYPE_TEXT,
            'body' => 'Hi — I really liked your profile. How has your week been?',
            'sent_at' => now(),
            'delivered_at' => now(),
            'read_at' => now(),
            'credits_used' => 0,
        ];
    }

    /** Unread message (notification/marker tests). */
    public function unread(): static
    {
        return $this->state(fn () => ['read_at' => null, 'delivered_at' => now()]);
    }

    /** Moderation-flagged message (F-CHAT5 retention + moderation tests). */
    public function flagged(): static
    {
        return $this->state(fn () => [
            'moderation_flags' => ['rules' => ['categories' => ['scam'], 'score' => 80, 'external_link' => true], 'spam_heuristics' => ['suspicious_link'], 'ai_second_opinion' => null],
            'scam_flagged' => true,
        ]);
    }

    /** Pay-to-chat message that consumed credits. */
    public function paid(): static
    {
        return $this->state(fn () => ['credits_used' => 1]);
    }
}
