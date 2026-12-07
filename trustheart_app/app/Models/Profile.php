<?php

namespace App\Models;

use App\Enums\Intent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'headline',
        'bio',
        'height_cm',
        'education',
        'religion',
        'smoking',
        'drinking',
        'children',
        'pets',
        'occupation',
        'industry',
        'intent',
        'looking_for',
        'languages',
        'interests',
        'lifestyle',
        'completeness',
        'visibility',
        'incognito',
        'hide_from_search',
        'verified_only_inbox',
        'show_last_seen',
    ];

    protected function casts(): array
    {
        return [
            'looking_for' => 'array',
            'languages' => 'array',
            'interests' => 'array',
            'lifestyle' => 'array',
            'intent' => Intent::class,
            'incognito' => 'boolean',
            'hide_from_search' => 'boolean',
            'verified_only_inbox' => 'boolean',
            'show_last_seen' => 'boolean',
            'completeness' => 'integer',
            'height_cm' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPubliclyVisible(): bool
    {
        return $this->visibility !== 'hidden' && ! $this->hide_from_search;
    }

    public function recomputeCompleteness(): int
    {
        $fields = [
            'headline', 'bio', 'height_cm', 'education', 'religion',
            'occupation', 'industry', 'intent',
        ];

        $filled = 0;
        foreach ($fields as $field) {
            if (filled($this->{$field})) {
                $filled++;
            }
        }

        foreach (['looking_for', 'languages', 'interests'] as $field) {
            if (! empty($this->{$field})) {
                $filled++;
            }
        }

        $photoScore = min($this->user->photos()->count(), 3) / 3;
        $score = (int) round((($filled / count($fields) + 3) * 0.75 + $photoScore * 0.25) * 100);

        $this->forceFill(['completeness' => min($score, 100)])->save();

        return $this->completeness;
    }
}
