<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    use HasFactory;

    public const MODERATION_PENDING = 'pending';

    public const MODERATION_APPROVED = 'approved';

    public const MODERATION_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'path',
        'disk',
        'position',
        'is_primary',
        'moderation_status',
        'moderation_reason',
        'phash',
        'reverse_checked_at',
        'width',
        'height',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'reverse_checked_at' => 'datetime',
            'position' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isApproved(): bool
    {
        return $this->moderation_status === self::MODERATION_APPROVED;
    }
}
