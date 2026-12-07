<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Member credit wallet (F-WC10): balance is derived from the append-only ledger. */
class Wallet extends Model
{
    protected $fillable = ['user_id', 'currency', 'balance_credits'];

    protected function casts(): array
    {
        return ['balance_credits' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(WalletEntry::class);
    }
}
