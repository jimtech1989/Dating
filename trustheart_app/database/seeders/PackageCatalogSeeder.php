<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

/**
 * Idempotent package catalogue seed (F-PKG-001…020): 8 subscription plans,
 * trial plan and pay-as-you-go offers (day/week pass, credit bundles).
 */
class PackageCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            // [code, name, interval, days, prices KES/USD/GBP/EUR, messages/day, trial days]
            ['trial', 'Free Trial', 'month', 7, [0, 0, 0, 0], 20, 7],
            ['weekly', 'Weekly', 'week', 7, [750, 7, 5, 6], 25, 0],
            ['monthly', 'Monthly', 'month', 30, [2200, 19, 15, 17], 50, 0],
            ['quarterly', 'Quarterly', 'month', 90, [5900, 49, 39, 45], 75, 0],
            ['biannual', 'Half Year', 'month', 180, [10500, 89, 69, 79], 100, 0],
            ['annual', 'Annual', 'year', 365, [18500, 149, 119, 135], 150, 0],
            ['premium', 'Premium', 'year', 365, [28000, 229, 179, 199], 300, 0],
            ['vip', 'VIP', 'year', 365, [45000, 379, 299, 329], 999999, 0],
        ];

        foreach ($plans as $i => [$code, $name, $interval, $days, $prices, $messages, $trial]) {
            Package::query()->updateOrCreate(
                ['slug' => $code],
                [
                    'code' => $code,
                    'slug' => $code,
                    'name' => $name,
                    'type' => 'subscription',
                    'billing_interval' => $interval,
                    'duration_days' => $days,
                    'price_kes' => $prices[0],
                    'price_usd' => $prices[1],
                    'price_gbp' => $prices[2],
                    'price_eur' => $prices[3],
                    'free_daily_messages' => $messages,
                    'features' => array_values(array_filter([
                        'Unlimited likes',
                        $messages >= 999999 ? 'Unlimited messages' : $messages.' messages/day',
                        'See who liked you',
                        'Advanced filters',
                        $days >= 365 ? 'Profile boost monthly' : null,
                        $code === 'vip' ? 'VIP badge + concierge support' : null,
                        $trial > 0 ? $trial.'-day free trial' : null,
                    ])),
                    'trial_days' => $trial,
                    'is_active' => true,
                    'is_featured' => in_array($code, ['monthly', 'premium', 'vip'], true),
                    'sort_order' => $i + 1,
                ]
            );
        }

        // Pay-as-you-go offers (§159): day pass, week pass, credit bundles.
        $offers = [
            ['day-pass', 'Day Pass', 'once', 1, [350, 3, 2, 3], 25],
            ['week-pass', 'Week Pass', 'once', 7, [1400, 12, 9, 11], 25],
            ['credits-100', '100 Credits Bundle', 'once', 365, [900, 8, 6, 7], 0],
            ['credits-500', '500 Credits Bundle', 'once', 365, [3900, 32, 25, 29], 0],
        ];

        foreach ($offers as $i => [$code, $name, $interval, $days, $prices, $messages]) {
            $type = match (true) {
                str_starts_with($code, 'credits-') => 'credits',
                $code === 'day-pass' => 'day_pass',
                $code === 'week-pass' => 'week_pass',
                default => 'subscription',
            };
            Package::query()->updateOrCreate(
                ['slug' => $code],
                [
                    'code' => $code,
                    'slug' => $code,
                    'name' => $name,
                    'type' => $type,
                    'billing_interval' => $interval,
                    'duration_days' => $days,
                    'price_kes' => $prices[0],
                    'price_usd' => $prices[1],
                    'price_gbp' => $prices[2],
                    'price_eur' => $prices[3],
                    'credits' => $type === 'credits' ? max(0, (int) substr($code, strrpos($code, '-') + 1)) : 0,
                    'free_daily_messages' => $messages,
                    'features' => ['Pay once, no renewal', 'Transparent pricing'],
                    'trial_days' => 0,
                    'is_active' => true,
                    'sort_order' => 100 + $i,
                ]
            );
        }
    }
}
