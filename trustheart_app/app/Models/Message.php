<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory;

    public const TYPE_TEXT = 'text';

    public const TYPE_PHOTO = 'photo';

    public const TYPE_VOICE = 'voice';

    public const TYPE_SYSTEM = 'system';

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'type',
        'body',
        'attachment_path',
        'attachment_meta',
        'reply_to_id',
        'reactions',
        'translated_body',
        'translated_locale',
        'sent_at',
        'delivered_at',
        'read_at',
        'edited_at',
        'deleted_for_sender_at',
        'deleted_for_everyone_at',
        'moderation_flags',
        'scam_flagged',
        'credits_used',
    ];

    protected function casts(): array
    {
        return [
            'attachment_meta' => 'array',
            'reactions' => 'array',
            'moderation_flags' => 'array',
            'scam_flagged' => 'boolean',
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'read_at' => 'datetime',
            'edited_at' => 'datetime',
            'deleted_for_sender_at' => 'datetime',
            'deleted_for_everyone_at' => 'datetime',
            'credits_used' => 'integer',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'reply_to_id');
    }

    public function isDeletedForEveryone(): bool
    {
        return $this->deleted_for_everyone_at !== null;
    }

    public function scopeVisible($query)
    {
        return $query->whereNull('deleted_for_everyone_at');
    }
}
