<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Verification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Verification>
 */
class VerificationFactory extends Factory
{
    protected $model = Verification::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => 'face',
            'status' => 'approved',
            'provider' => 'manual',
            'confidence' => 0.97,
            'liveness_score' => 0.93,
            'spoof_score' => 0.02,
            'reviewed_at' => now(),
            'review_notes' => 'Mira fixture — verified identity.',
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => 'in_review',
            'reviewed_at' => null,
            'review_notes' => null,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => 'rejected',
            'review_notes' => 'Liveness challenge failed — resubmit allowed.',
        ]);
    }
}
