<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Ephemeral story (F-WC5): 24h expiry, audience-scoped, soft-deleted. */
class Story extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'type', 'media_id', 'body', 'audience', 'expires_at', 'published_at'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'published_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(StoryView::class);
    }

    public function scopeLive($query)
    {
        return $query->whereNull('published_at')->orWhere('expires_at', '>', now());
    }
}
