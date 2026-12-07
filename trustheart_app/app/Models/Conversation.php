<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    use HasFactory;

    public const TYPE_DIRECT = 'direct';

    public const TYPE_GROUP = 'group';

    protected $fillable = [
        'type',
        'title',
        'initiator_id',
        'recipient_id',
        'last_message_id',
        'last_message_at',
        'is_spam',
        'unlocked_by_purchase_id',
        'unlocked_until',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'unlocked_until' => 'datetime',
            'is_spam' => 'boolean',
        ];
    }

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiator_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderByDesc('created_at');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('last_read_at', 'is_muted', 'is_pinned', 'is_archived')
            ->withTimestamps();
    }

    public function lastMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    public function isUnlocked(): bool
    {
        return $this->unlocked_until !== null && $this->unlocked_until->isFuture();
    }

    public function otherParticipant(int $userId): ?User
    {
        return $this->initiator_id === $userId ? $this->recipient : $this->initiator;
    }
}
