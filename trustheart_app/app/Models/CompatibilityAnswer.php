<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Compatibility questionnaire answer (F-WC7): deterministic scoring input. */
class CompatibilityAnswer extends Model
{
    protected $fillable = ['user_id', 'dimension', 'question_no', 'answer'];

    protected function casts(): array
    {
        return ['question_no' => 'integer', 'answer' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
