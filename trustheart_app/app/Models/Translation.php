<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * DB-driven translations (F-HARD-001/028): every UI string is a tenant-scoped
 * row, admin-editable, with locale + group + key uniqueness.
 */
class Translation extends Model
{
    protected $fillable = ['tenant_id', 'locale', 'group', 'key', 'value'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /** Resolve a string: tenant row → main-tenant row → default. */
    public static function resolve(string $key, string $locale = 'en', ?int $tenantId = null, string $default = ''): string
    {
        $query = static::query()
            ->where('locale', $locale)
            ->where('key', $key);

        $row = (clone $query)->where('tenant_id', $tenantId)->first()
            ?? (clone $query)->whereNull('tenant_id')->first();

        return $row?->value ?? $default;
    }
}
