<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Experiment definition (F-WC36): variants + deterministic assignment. */
class Experiment extends Model
{
    protected $fillable = ['key', 'name', 'variants', 'status'];

    protected function casts(): array
    {
        return ['variants' => 'array'];
    }

    public function assignments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ExperimentAssignment::class);
    }
}
