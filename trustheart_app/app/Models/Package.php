<?php

namespace App\Models;

use App\Enums\PackageType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'price_kes',
        'credits',
        'duration_days',
        'features',
        'is_active',
        'is_featured',
        'sort_order',
        'gateway_plans',
    ];

    protected function casts(): array
    {
        return [
            'type' => PackageType::class,
            'features' => 'array',
            'gateway_plans' => 'array',
            'price_kes' => 'decimal:2',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'credits' => 'integer',
            'duration_days' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
