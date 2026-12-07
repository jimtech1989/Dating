<?php

namespace Database\Factories;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SupportTicket>
 */
class SupportTicketFactory extends Factory
{
    protected $model = SupportTicket::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'subject' => 'Payment taken twice for Monthly package',
            'category' => 'billing',
            'priority' => 'high',
            'status' => 'open',
            'first_response_at' => null,
            'resolved_at' => null,
        ];
    }

    public function resolved(): static
    {
        return $this->state(fn () => [
            'status' => 'resolved',
            'first_response_at' => now()->subHour(),
            'resolved_at' => now(),
        ]);
    }

    /** Open long enough to breach the 4h first-response SLA (F-WC27). */
    public function breachingSla(): static
    {
        return $this->state(fn () => [
            'status' => 'open',
            'first_response_at' => null,
            'created_at' => now()->subHours(6),
        ]);
    }
}
