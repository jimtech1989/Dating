<?php

namespace App\Support\Tenancy;

use App\Models\Tenant;

/**
 * Request-scoped tenant context (F-TEN2-005/006). Resolved by middleware
 * before routing; every service reads the current tenant from here instead
 * of hardcoding anything (F-HARD-027).
 */
class TenantContext
{
    protected static ?Tenant $current = null;

    public static function set(?Tenant $tenant): void
    {
        static::$current = $tenant;
    }

    /** Never null in practice: unknown hosts fall back to the main tenant. */
    public static function current(): Tenant
    {
        return static::$current ??= Tenant::main() ?? Tenant::query()->create([
            'name' => 'AMOUR.COM',
            'slug' => 'amour',
            'domain' => 'amour.com',
            'is_main' => true,
            'status' => 'active',
        ]);
    }

    public static function id(): ?int
    {
        return static::current()?->id;
    }

    /** Cache key with tenant prefix (F-TEN2-008). */
    public static function cacheKey(string $key): string
    {
        return static::current()->cachePrefix().$key;
    }

    /** Storage folder with tenant isolation (F-TEN2-009). */
    public static function storageFolder(): string
    {
        return static::current()->storageFolder();
    }

    public static function flush(): void
    {
        static::$current = null;
    }
}
