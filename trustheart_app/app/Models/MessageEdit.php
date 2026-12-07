<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageEdit extends Model
{
    protected $fillable = ['message_id', 'previous_body'];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }
}
