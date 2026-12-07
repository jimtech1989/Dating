<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Community event (F-WC3): publish → RSVP → check-in lifecycle. */
class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id', 'host_id', 'title', 'description', 'type', 'category',
        'venue', 'city', 'country', 'lat', 'lng', 'starts_at', 'ends_at',
        'capacity', 'privacy', 'status', 'banner_media_id',
    ];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(EventRsvp::class);
    }

    public function hasCapacity(): bool
    {
        return $this->rsvps()->where('status', 'going')->count() < $this->capacity;
    }
}
