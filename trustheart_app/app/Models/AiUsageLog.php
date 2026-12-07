<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiUsageLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider',
        'capability',
        'user_id',
        'tokens_in',
        'tokens_out',
        'cost_usd',
        'latency_ms',
        'status',
        'error',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'tokens_in' => 'integer',
            'tokens_out' => 'integer',
            'cost_usd' => 'decimal:6',
            'latency_ms' => 'integer',
            'meta' => 'array',
        ];
    }
}
