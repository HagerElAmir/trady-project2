<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RechargeCardBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_tier_id',
        'created_by',
        'name',
        'quantity',
        'generated_count',
        'initial_points',
        'recurring_points',
        'recurring_interval',
        'recurring_interval_days',
        'expires_at',
        'is_nonstop',
        'price_egp',
        'price_usd',
        'price_gbp',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'generated_count' => 'integer',
            'initial_points' => 'integer',
            'recurring_points' => 'integer',
            'recurring_interval_days' => 'integer',
            'expires_at' => 'datetime',
            'is_nonstop' => 'boolean',
            'price_egp' => 'decimal:2',
            'price_usd' => 'decimal:2',
            'price_gbp' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(CardTier::class, 'card_tier_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cards(): HasMany
    {
        return $this->hasMany(RechargeCard::class);
    }

    public function unusedCards(): HasMany
    {
        return $this->cards()->where('status', 'unused');
    }

    public function redeemedCards(): HasMany
    {
        return $this->cards()->where('status', 'redeemed');
    }

    public function revokedCards(): HasMany
    {
        return $this->cards()->where('status', 'revoked');
    }
}
