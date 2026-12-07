<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Event-driven message trigger (F-TRG-151): one row per event × channel ×
 * tenant, with editable content, delay and conditions — all admin-controlled.
 */
class Trigger extends Model
{
    protected $fillable = [
        'tenant_id',
        'event_key',
        'channel',
        'enabled',
        'template_id',
        'delay_minutes',
        'conditions',
        'content',
        'version',
    ];

    protected function casts(): array
    {
        return [
            'conditions' => 'array',
            'content' => 'array',
            'enabled' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
