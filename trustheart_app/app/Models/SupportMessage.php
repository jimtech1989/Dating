<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Support thread message (F-WC27). */
class SupportMessage extends Model
{
    protected $fillable = ['support_ticket_id', 'author_id', 'from_staff', 'body'];

    protected function casts(): array
    {
        return ['from_staff' => 'boolean'];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }
}
