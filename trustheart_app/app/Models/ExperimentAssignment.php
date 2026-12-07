<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Sticky experiment assignment (F-WC36): unique per experiment+user. */
class ExperimentAssignment extends Model
{
    protected $fillable = ['experiment_id', 'user_id', 'variant', 'converted'];

    protected function casts(): array
    {
        return ['converted' => 'boolean'];
    }

    public function experiment(): BelongsTo
    {
        return $this->belongsTo(Experiment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
