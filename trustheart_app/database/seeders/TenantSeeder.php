<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

/**
 * Tenant seed (F-TEN2-001…060): AMOUR.COM main + flagship tenant domains.
 * Idempotent — updateOrCreate by host.
 */
class TenantSeeder extends Seeder
{
    public const ROWS = [
        ['host' => 'amour.com', 'name' => 'AMOUR.COM', 'brand_name' => 'AMOUR.COM', 'tagline' => 'Find Your Forever', 'is_main' => true, 'locale' => 'en', 'region' => 'global', 'currency' => 'USD'],
        ['host' => 'amour.ke', 'name' => 'AMOUR Kenya', 'brand_name' => 'AMOUR Kenya', 'tagline' => 'Love, Kenyan Style', 'locale' => 'en', 'region' => 'africa', 'currency' => 'KES'],
        ['host' => 'amour.sa', 'name' => 'AMOUR Saudi', 'brand_name' => 'AMOUR السعودية', 'tagline' => 'اربط حياتك', 'locale' => 'ar', 'rtl' => true, 'region' => 'mena', 'currency' => 'SAR'],
        ['host' => 'amour.ae', 'name' => 'AMOUR UAE', 'brand_name' => 'AMOUR الإمارات', 'tagline' => 'حب في قلب الإمارات', 'locale' => 'ar', 'rtl' => true, 'region' => 'mena', 'currency' => 'AED'],
        ['host' => 'amour.co.uk', 'name' => 'AMOUR UK', 'brand_name' => 'AMOUR UK', 'tagline' => 'Find Your Forever', 'locale' => 'en', 'region' => 'europe', 'currency' => 'GBP'],
        ['host' => 'amour.ca', 'name' => 'AMOUR Canada', 'brand_name' => 'AMOUR Canada', 'tagline' => 'Find Your Forever', 'locale' => 'en', 'region' => 'north_america', 'currency' => 'CAD'],
        ['host' => 'amour.com.au', 'name' => 'AMOUR Australia', 'brand_name' => 'AMOUR Australia', 'tagline' => 'Find Your Forever', 'locale' => 'en', 'region' => 'oceania', 'currency' => 'AUD'],
    ];

    public function run(): void
    {
        foreach (self::ROWS as $row) {
            Tenant::query()->updateOrCreate(
                ['host' => $row['host']],
                [
                    'name' => $row['name'],
                    'brand_name' => $row['brand_name'],
                    'tagline' => $row['tagline'],
                    'locale' => $row['locale'],
                    'rtl' => $row['rtl'] ?? false,
                    'region' => $row['region'],
                    'base_currency' => $row['currency'],
                    'settings' => [],
                    'branding' => [],
                    'active' => true,
                ]
            );
        }
    }
}
