<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SettingSeeder::class,
            CountrySeeder::class,
            TenantSeeder::class,
            TriggerSeeder::class,
            PackageCatalogSeeder::class,
            SecurityHardeningSeeder::class,
            PackageSeeder::class,
            CmsPageSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
