<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Global SEO settings row (F-SEO8-001…015): key→value per tenant. */
class SeoGlobal extends Model
{
    protected $fillable = ['tenant_id', 'key', 'value', 'media_id'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
