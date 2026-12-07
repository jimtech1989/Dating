<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Virtual gift catalogue item (F-WC9): upload-only art, credit-priced. */
class Gift extends Model
{
    protected $fillable = ['tenant_id', 'name', 'category', 'price_credits', 'media_id', 'active'];

    protected function casts(): array
    {
        return ['price_credits' => 'integer', 'active' => 'boolean'];
    }

    public function sends(): HasMany
    {
        return $this->hasMany(GiftSend::class);
    }
}
