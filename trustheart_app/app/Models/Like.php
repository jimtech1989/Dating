<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Like extends Model
{
    use HasFactory;

    protected $fillable = [
        'liker_id',
        'liked_id',
        'is_super',
        'matched_at',
    ];

    protected function casts(): array
    {
        return [
            'is_super' => 'boolean',
            'matched_at' => 'datetime',
        ];
    }

    public function liker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'liker_id');
    }

    public function liked(): BelongsTo
    {
        return $this->belongsTo(User::class, 'liked_id');
    }

    public function isMatch(): bool
    {
        return $this->matched_at !== null;
    }
}
