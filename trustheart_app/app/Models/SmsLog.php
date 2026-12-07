<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'provider',
        'to',
        'from',
        'body',
        'purpose',
        'status',
        'provider_message_id',
        'cost',
        'currency',
        'segments',
        'dlr_status',
        'dlr_at',
        'error',
        'campaign_id',
    ];

    protected function casts(): array
    {
        return [
            'dlr_at' => 'datetime',
            'cost' => 'decimal:4',
            'segments' => 'integer',
        ];
    }
}
