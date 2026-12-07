<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Gift delivery record (F-WC9): wallet-debited, reference-idempotent. */
class GiftSend extends Model
{
    protected $fillable = ['gift_id', 'sender_id', 'recipient_id', 'message', 'status', 'reference'];

    public function gift(): BelongsTo
    {
        return $this->belongsTo(Gift::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }
}
