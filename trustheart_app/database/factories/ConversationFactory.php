<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Conversation>
 */
class ConversationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => Conversation::TYPE_DIRECT,
            'initiator_id' => User::factory(),
            'recipient_id' => User::factory(),
            'last_message_at' => now(),
        ];
    }
}
