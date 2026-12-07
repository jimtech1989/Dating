<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'package_id' => Package::factory(),
            'gateway' => 'stripe',
            'gateway_subscription_id' => 'sub_mira_'.fake()->unique()->numerify('######'),
            'status' => 'active',
            'trial_ends_at' => null,
            'renews_at' => now()->addMonth(),
            'ends_at' => null,
            'cancelled_at' => null,
            'dunning_count' => 0,
        ];
    }

    public function trial(): static
    {
        return $this->state(fn () => [
            'status' => 'trialing',
            'trial_ends_at' => now()->addDays(7),
            'renews_at' => now()->addDays(7),
        ]);
    }

    public function expiring(): static
    {
        return $this->state(fn () => ['renews_at' => now()->addDays(2)]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'ends_at' => now()->addMonth(),
        ]);
    }

    public function pastDue(): static
    {
        return $this->state(fn () => ['status' => 'past_due', 'dunning_count' => 2]);
    }
}
