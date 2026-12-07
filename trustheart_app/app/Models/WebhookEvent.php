<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'gateway',
        'event_id',
        'event_type',
        'payload',
        'signature_valid',
        'processed_at',
        'attempts',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'signature_valid' => 'boolean',
            'processed_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }

    /** Idempotency guard: true when this event_id was already stored. */
    public static function isDuplicate(string $gateway, string $eventId): bool
    {
        return static::query()
            ->where('gateway', $gateway)
            ->where('event_id', $eventId)
            ->exists();
    }
}
