<?php

use App\Models\Package;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Schema completeness guard (Part 24): the installer runs migrate + db:seed on
 * a virgin database. This suite reproduces exactly that against every schema
 * change, so a missing table/column breaks CI instead of a live install.
 */

it('runs the complete DatabaseSeeder against the migrated schema', function () {
    $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

    expect(DB::table('countries')->count())->toBeGreaterThan(200)
        ->and(Tenant::query()->count())->toBe(7)
        ->and(Tenant::query()->where('domain', 'amour.com')->where('is_main', true)->exists())->toBeTrue()
        ->and(User::query()->where('email', 'admin@loveconnect.example.com')->exists())->toBeTrue()
        ->and(Package::query()->count())->toBeGreaterThanOrEqual(12)
        ->and(DB::table('roles')->where('name', 'super-admin')->exists())->toBeTrue()
        ->and(DB::table('settings')->count())->toBeGreaterThan(0)
        ->and(DB::table('triggers')->count())->toBeGreaterThan(0)
        ->and(DB::table('cms_pages')->count())->toBeGreaterThan(0)
        ->and(DB::table('security_settings')->count())->toBeGreaterThan(0);
});

it('every factory definition inserts against the migrated schema', function () {
    $files = glob(database_path('factories/*Factory.php'));
    expect($files)->not->toBeEmpty();

    foreach ($files as $file) {
        $class = 'Database\\Factories\\'.basename($file, '.php');
        expect(class_exists($class))->toBeTrue("{$class} must be autoloadable");
        $class::new()->create();
    }
});
