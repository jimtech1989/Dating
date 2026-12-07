<?php

namespace App\Models;

use App\Enums\TransactionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'user_id',
        'gateway',
        'gateway_reference',
        'gateway_response',
        'status',
        'amount',
        'currency',
        'canonical_amount_kes',
        'fx_rate',
        'idempotency_key',
        'webhook_event_id',
        'failure_reason',
        'refunded_amount',
        'refunded_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => TransactionStatus::class,
            'amount' => 'decimal:2',
            'canonical_amount_kes' => 'decimal:2',
            'fx_rate' => 'decimal:8',
            'refunded_amount' => 'decimal:2',
            'gateway_response' => 'array',
            'refunded_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
