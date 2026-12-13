<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\HasSalesAvailability;

class Factory extends Model
{
    use HasFactory;
    use HasSalesAvailability;

    protected $fillable = [
        'name',
        'user_id',
        'email',
        'phone',
        'online_payment',
        'address',
        'logo',
        'description',
        'is_verified',
        'is_active',
        'cut_percentage',
        'bank_name',
        'bank_account',
        'bank_iban',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
            'cut_percentage' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
