<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Media library row (F-IMG-013 / F-HARD-004): uploads only — never URL text
 * inputs. Stored above webroot in the tenant folder, served via signed URL.
 */
class Media extends Model
{
    use SoftDeletes;

    /** Mass noun — the plural inflector would derive "medias". */
    protected $table = 'media';

    protected $fillable = [
        'tenant_id', 'disk', 'path', 'original_name', 'mime', 'size',
        'width', 'height', 'alt_text', 'caption', 'credit', 'variants', 'tags',
    ];

    protected function casts(): array
    {
        return ['variants' => 'array', 'tags' => 'array'];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
