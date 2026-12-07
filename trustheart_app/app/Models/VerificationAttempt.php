<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerificationAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'verification_id',
        'challenge_sequence',
        'completed_directions',
        'frames_path',
        'liveness_score',
        'spoof_signals',
        'motion_trajectory_ok',
        'result',
        'failure_reason',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'challenge_sequence' => 'array',
            'completed_directions' => 'array',
            'spoof_signals' => 'array',
            'liveness_score' => 'float',
            'motion_trajectory_ok' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verification(): BelongsTo
    {
        return $this->belongsTo(Verification::class);
    }
}
