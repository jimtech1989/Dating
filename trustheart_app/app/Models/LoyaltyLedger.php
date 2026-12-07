<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Append-only loyalty points ledger (F-WC12). */
class LoyaltyLedger extends Model
{
    protected $fillable = ['user_id', 'points', 'type', 'reference', 'description', 'expires_at'];

    protected function casts(): array
    {
        return ['points' => 'integer', 'expires_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
