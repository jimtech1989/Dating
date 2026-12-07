<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Enums\Orientation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= 'password12345!X',
            'phone' => '+2547'.fake()->numerify('#######'),
            'phone_verified_at' => now(),
            'gender' => fake()->randomElement(Gender::cases()),
            'orientation' => fake()->randomElement(Orientation::cases()),
            'dob' => fake()->dateTimeBetween('-55 years', '-19 years'),
            'country' => fake()->randomElement(['KE', 'GB', 'US', 'CA', 'AE']),
            'city' => fake()->city(),
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en',
            'currency' => 'KES',
            'referral_code' => Str::upper(Str::random(8)),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
            'phone_verified_at' => null,
        ]);
    }

    public function banned(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_banned' => true,
            'banned_at' => now(),
        ]);
    }

    public function shadowBanned(): static
    {
        return $this->state(fn (array $attributes) => [
            'shadow_banned_at' => now(),
        ]);
    }
}
