<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Purchase>
 */
class PurchaseFactory extends Factory
{
    protected $model = Purchase::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'package_id' => Package::factory(),
            'coupon_id' => null,
            'amount_kes' => 2200,
            'amount_charged' => 2200,
            'currency' => 'KES',
            'fx_rate' => 1,
            'gateway' => 'mpesa',
            'status' => 'completed',
            'idempotency_key' => 'pur-'.Str::lower(Str::random(12)),
            'coupon_discount_kes' => 0,
            'receipt_number' => 'LC-2026-000001',
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => 'pending']);
    }

    public function failed(): static
    {
        return $this->state(fn () => ['status' => 'failed']);
    }
}
