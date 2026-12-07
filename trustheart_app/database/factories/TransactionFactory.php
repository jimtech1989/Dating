<?php

namespace Database\Factories;

use App\Models\Purchase;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        return [
            'purchase_id' => Purchase::factory(),
            'user_id' => User::factory(),
            'gateway' => 'stripe',
            'gateway_reference' => 'ch_'.Str::lower(Str::random(16)),
            'gateway_response' => ['status' => 'succeeded'],
            'status' => 'succeeded',
            'amount' => 1900,
            'currency' => 'USD',
            'canonical_amount_kes' => 220000,
            'fx_rate' => 129.5,
            'idempotency_key' => 'idem-'.Str::lower(Str::random(12)),
            'completed_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => 'pending', 'completed_at' => null]);
    }

    public function failed(): static
    {
        return $this->state(fn () => [
            'status' => 'failed',
            'completed_at' => null,
            'failure_reason' => 'card_declined',
        ]);
    }

    public function refunded(): static
    {
        return $this->state(fn () => [
            'status' => 'refunded',
            'refunded_amount' => 1900,
            'refunded_at' => now(),
        ]);
    }

    /** M-Pesa Daraja transaction (FX snapshot in KES). */
    public function mpesa(): static
    {
        return $this->state(fn () => [
            'gateway' => 'mpesa',
            'currency' => 'KES',
            'amount' => 2200,
            'canonical_amount_kes' => 2200,
            'fx_rate' => 1,
        ]);
    }
}
