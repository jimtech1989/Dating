<?php

namespace Database\Factories;

use App\Models\Like;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Like>
 */
class LikeFactory extends Factory
{
    protected $model = Like::class;

    public function definition(): array
    {
        return [
            'liker_id' => User::factory(),
            'liked_id' => User::factory(),
            'is_super' => false,
            'matched_at' => null,
        ];
    }

    /** Super like. */
    public function super(): static
    {
        return $this->state(fn () => ['is_super' => true]);
    }

    /** Mutual match (matched_at stamped). */
    public function matched(): static
    {
        return $this->state(fn () => ['matched_at' => now()]);
    }
}
