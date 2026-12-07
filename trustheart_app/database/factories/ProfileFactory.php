<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */
class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'headline' => 'Building a beautiful life in Nairobi · looking for something real',
            'bio' => 'Engineer by day, cook by weekend. I value kindness, faith and good conversation.',
            'height_cm' => 168,
            'education' => 'university',
            'religion' => 'christian',
            'smoking' => 'never',
            'drinking' => 'socially',
            'children' => 'someday',
            'pets' => 'dog',
            'occupation' => 'Software Engineer',
            'industry' => 'Technology',
            'intent' => 'marriage',
            'looking_for' => 'women',
            'languages' => ['en', 'sw'],
            'interests' => ['cooking', 'hiking', 'photography', 'live-music'],
            'lifestyle' => ['early-bird', 'family-oriented'],
            'completeness' => 95,
            'visibility' => 'public',
        ];
    }

    /** Complete, high-quality profile (Mira standard persona). */
    public function complete(): static
    {
        return $this->state(fn () => ['completeness' => 100]);
    }

    /** Sparse profile — for profile-strength scoring tests. */
    public function sparse(): static
    {
        return $this->state(fn () => [
            'headline' => null,
            'bio' => null,
            'interests' => [],
            'languages' => ['en'],
            'completeness' => 20,
        ]);
    }

    /** Hidden from discovery (privacy controls tests). */
    public function hidden(): static
    {
        return $this->state(fn () => ['visibility' => 'private']);
    }
}
