<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A tenant = one country + one domain (F-TEN2-001): AMOUR.COM (main) plus
 * tenant domains such as amour.ke, amour.sa, amour.ae.
 */
class Tenant extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'domain',
        'country',
        'default_locale',
        'default_currency',
        'timezone',
        'rtl',
        'is_main',
        'status',
        'branding',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'branding' => 'array',
            'settings' => 'array',
            'rtl' => 'boolean',
            'is_main' => 'boolean',
        ];
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /** Cache key prefix — tenant cache isolation (F-TEN2-008). */
    public function cachePrefix(): string
    {
        return 'tenant:'.$this->slug.':';
    }

    /** Storage folder — tenant storage isolation (F-TEN2-009). */
    public function storageFolder(): string
    {
        return 'tenants/'.$this->slug;
    }

    /** Setting override cascade: tenant value → main tenant → default. */
    public function setting(string $key, mixed $default = null): mixed
    {
        $value = data_get($this->settings, $key);

        return $value ?? $default;
    }

    public function triggers(): HasMany
    {
        return $this->hasMany(Trigger::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    /** Resolve tenant by hostname (F-TEN2-005/006). */
    public static function fromHost(?string $host): ?self
    {
        if (blank($host)) {
            return null;
        }

        return static::query()
            ->where('domain', strtolower($host))
            ->where('status', 'active')
            ->first();
    }

    /** The main AMOUR.COM tenant (F-TEN2-002). */
    public static function main(): ?self
    {
        return static::query()->where('is_main', true)->first();
    }
}
