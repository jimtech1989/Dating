<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/** Moderation case (F-WC25): report/flag → triage → action → appeal-ready. */
class ModerationCase extends Model
{
    protected $fillable = [
        'tenant_id', 'subject_type', 'subject_id', 'reporter_id', 'assignee_id',
        'category', 'severity', 'status', 'resolution', 'notes',
        'first_action_at', 'resolved_at',
    ];

    protected function casts(): array
    {
        return ['first_action_at' => 'datetime', 'resolved_at' => 'datetime'];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /** Take an action and stamp SLA timers (F-WC25-025…029). */
    public function resolve(string $resolution, ?string $notes = null): void
    {
        $this->update([
            'status' => 'resolved',
            'resolution' => $resolution,
            'notes' => $notes ?? $this->notes,
            'first_action_at' => $this->first_action_at ?? now(),
            'resolved_at' => now(),
        ]);
    }
}
