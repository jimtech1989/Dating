<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Saved search alert (F-WC17): criteria JSON + delivery frequency. */
class SearchAlert extends Model
{
    protected $fillable = ['user_id', 'name', 'criteria', 'frequency', 'enabled', 'last_run_at'];

    protected function casts(): array
    {
        return ['criteria' => 'array', 'enabled' => 'boolean', 'last_run_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
