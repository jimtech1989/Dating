<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Per-page SEO row (F-SEO8-016): slug+locale scoped to tenant. */
class SeoPage extends Model
{
    protected $fillable = [
        'tenant_id', 'slug', 'locale', 'title', 'description',
        'og_media_id', 'canonical', 'noindex', 'schema_json',
    ];

    protected function casts(): array
    {
        return ['schema_json' => 'array', 'noindex' => 'boolean'];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
