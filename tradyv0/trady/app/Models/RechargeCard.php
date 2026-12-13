<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RechargeCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'recharge_card_batch_id',
        'card_tier_id',
        'code',
        'name',
        'initial_points',
        'recurring_points',
        'recurring_interval',
        'recurring_interval_days',
        'expires_at',
        'is_nonstop',
        'price_egp',
        'price_usd',
        'price_gbp',
        'status',
        'redeemed_by',
        'redeemed_at',
        'last_granted_at',
        'next_grant_at',
        'revoked_by',
        'revoked_at',
        'revocation_reason',
    ];

    protected function casts(): array
    {
        return [
            'initial_points' => 'integer',
            'recurring_points' => 'integer',
            'recurring_interval_days' => 'integer',
            'expires_at' => 'datetime',
            'is_nonstop' => 'boolean',
            'price_egp' => 'decimal:2',
            'price_usd' => 'decimal:2',
            'price_gbp' => 'decimal:2',
            'redeemed_at' => 'datetime',
            'last_granted_at' => 'datetime',
            'next_grant_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(RechargeCardBatch::class, 'recharge_card_batch_id');
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(CardTier::class, 'card_tier_id');
    }

    public function redeemer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'redeemed_by');
    }

    public function revoker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(UserPointTransaction::class);
    }
}
