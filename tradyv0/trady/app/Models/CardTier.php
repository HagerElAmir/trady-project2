<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CardTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'initial_points',
        'recurring_points',
        'recurring_interval',
        'recurring_interval_days',
        'default_expires_in_days',
        'is_nonstop',
        'price_egp',
        'price_usd',
        'price_gbp',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'initial_points' => 'integer',
            'recurring_points' => 'integer',
            'recurring_interval_days' => 'integer',
            'default_expires_in_days' => 'integer',
            'is_nonstop' => 'boolean',
            'price_egp' => 'decimal:2',
            'price_usd' => 'decimal:2',
            'price_gbp' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function batches(): HasMany
    {
        return $this->hasMany(RechargeCardBatch::class);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(RechargeCard::class);
    }
}
