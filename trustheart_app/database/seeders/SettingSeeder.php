<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'brand.name', 'value' => 'LoveConnect', 'group' => 'brand'],
            ['key' => 'brand.tagline', 'value' => 'Find Love. Build Together.', 'group' => 'brand'],
            ['key' => 'payments.default_gateway', 'value' => 'mpesa', 'group' => 'payments'],
            ['key' => 'payments.test_mode', 'value' => true, 'group' => 'payments'],
            ['key' => 'verification.liveness_threshold', 'value' => 0.85, 'group' => 'verification'],
            ['key' => 'verification.face_match_threshold', 'value' => 0.80, 'group' => 'verification'],
            ['key' => 'chat.free_daily_messages', 'value' => 5, 'group' => 'chat'],
            ['key' => 'chat.verified_bonus_daily_messages', 'value' => 10, 'group' => 'chat'],
            ['key' => 'safety.min_age', 'value' => 18, 'group' => 'safety'],
            ['key' => 'currency.base', 'value' => 'KES', 'group' => 'currency'],
            ['key' => 'locale.default', 'value' => 'en', 'group' => 'locale'],
            ['key' => 'notifications.quiet_hours', 'value' => ['from' => '22:00', 'to' => '07:00'], 'group' => 'notifications'],
        ];

        foreach ($settings as $setting) {
            Setting::write($setting['key'], $setting['value'], $setting['group']);
        }
    }
}
