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
        'code',
        'billing_interval',
        'price_usd',
        'price_gbp',
        'price_eur',
        'trial_days',
        'free_daily_messages',
    ];

    protected function casts(): array
    {
        return [
            'type' => PackageType::class,
            'features' => 'array',
            'gateway_plans' => 'array',
            'price_kes' => 'decimal:2',
            'price_usd' => 'decimal:2',
            'price_gbp' => 'decimal:2',
            'price_eur' => 'decimal:2',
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
