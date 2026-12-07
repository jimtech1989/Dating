<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => '100 Chat Credits',
                'slug' => 'credits-100',
                'type' => 'credits',
                'description' => '100 messages to anyone on LoveConnect. Credits never expire.',
                'price_kes' => 200,
                'credits' => 100,
                'duration_days' => 0,
                'features' => ['100 messages', 'Never expires', 'Works in any conversation'],
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'name' => '500 Chat Credits',
                'slug' => 'credits-500',
                'type' => 'credits',
                'description' => '500 messages — best value for active members.',
                'price_kes' => 800,
                'credits' => 500,
                'duration_days' => 0,
                'features' => ['500 messages', 'Never expires', 'Bonus 50 credits'],
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => '7-Day Unlimited Chat',
                'slug' => 'unlimited-7-day',
                'type' => 'day_pass',
                'description' => 'Unlimited messaging for 7 days.',
                'price_kes' => 500,
                'credits' => 0,
                'duration_days' => 7,
                'features' => ['Unlimited messages', 'Read receipts included', 'Priority delivery'],
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Monthly Unlimited',
                'slug' => 'unlimited-monthly',
                'type' => 'subscription',
                'description' => 'Unlimited chat + premium features every month.',
                'price_kes' => 1500,
                'credits' => 0,
                'duration_days' => 30,
                'features' => [
                    'Unlimited messages', 'See who liked you', 'Advanced filters',
                    'Incognito mode', 'Read receipts', '5 profile boosts',
                ],
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Profile Boost',
                'slug' => 'boost-single',
                'type' => 'boost',
                'description' => 'Be a top profile in your area for 30 minutes.',
                'price_kes' => 300,
                'credits' => 0,
                'duration_days' => 1,
                'features' => ['Up to 10x more views', '30-minute spotlight'],
                'sort_order' => 5,
            ],
            [
                'name' => '1,000 Virtual Coins',
                'slug' => 'coins-1000',
                'type' => 'coins',
                'description' => 'Send gifts and unlock special moments.',
                'price_kes' => 1000,
                'credits' => 1000,
                'duration_days' => 0,
                'features' => ['Send virtual gifts', 'Unlock chat with crushes'],
                'sort_order' => 6,
            ],
        ];

        foreach ($packages as $package) {
            Package::query()->updateOrCreate(['slug' => $package['slug']], $package + ['is_active' => true]);
        }
    }
}
