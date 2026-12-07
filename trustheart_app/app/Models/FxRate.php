<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FxRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'base',
        'quote',
        'rate',
        'provider',
        'fetched_at',
    ];

    protected function casts(): array
    {
        return [
            'rate' => 'decimal:8',
            'fetched_at' => 'datetime',
        ];
    }

    public static function latestFor(string $base, string $quote): ?self
    {
        return static::query()
            ->where('base', $base)
            ->where('quote', $quote)
            ->orderByDesc('fetched_at')
            ->first();
    }
}
