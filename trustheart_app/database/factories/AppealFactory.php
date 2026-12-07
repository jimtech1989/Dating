<?php

namespace Database\Factories;

use App\Models\Appeal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appeal>
 */
class AppealFactory extends Factory
{
    protected $model = Appeal::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'report_id' => null,
            'reason' => 'I believe the strike was issued in error — my message was misread.',
            'status' => 'open',
            'decision_notes' => null,
        ];
    }

    public function resolved(): static
    {
        return $this->state(fn () => [
            'status' => 'resolved',
            'decided_at' => now(),
            'decision_notes' => 'Upheld — strike removed after review.',
        ]);
    }

    public function denied(): static
    {
        return $this->state(fn () => [
            'status' => 'denied',
            'decided_at' => now(),
            'decision_notes' => 'Denied — policy violation confirmed.',
        ]);
    }
}
