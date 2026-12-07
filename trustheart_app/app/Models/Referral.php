<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Referral record (F-WC11): code → invite → join → reward, fraud-checked. */
class Referral extends Model
{
    protected $fillable = ['referrer_id', 'referred_id', 'code', 'status', 'reward_credits', 'rewarded_at'];

    protected function casts(): array
    {
        return ['rewarded_at' => 'datetime', 'reward_credits' => 'integer'];
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referred(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_id');
    }
}
