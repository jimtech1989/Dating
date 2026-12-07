<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'coupon_id',
        'amount_kes',
        'amount_charged',
        'currency',
        'fx_rate',
        'gateway',
        'status',
        'idempotency_key',
        'coupon_discount_kes',
        'notes',
        'receipt_number',
    ];

    protected function casts(): array
    {
        return [
            'amount_kes' => 'decimal:2',
            'amount_charged' => 'decimal:2',
            'fx_rate' => 'decimal:8',
            'coupon_discount_kes' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
