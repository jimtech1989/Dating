<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Date safety check-in (F-WC24): schedule → due → checked-in / escalated. */
class DateCheckin extends Model
{
    protected $fillable = [
        'user_id', 'title', 'starts_at', 'checkin_due_at', 'checked_in_at',
        'status', 'emergency_contacts',
    ];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'checkin_due_at' => 'datetime', 'checked_in_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isOverdue(): bool
    {
        return $this->checked_in_at === null
            && $this->checkin_due_at?->isPast() === true
            && ! in_array($this->status, ['checked_in', 'cancelled'], true);
    }
}
