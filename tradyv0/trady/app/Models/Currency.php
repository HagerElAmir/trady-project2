<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = [
        'country_name',
        'country_code',
        'currency_code',
        'usd_rate',
        'decimal_places',
        'flag_image',
        'is_usd_only',
        'is_default',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'usd_rate' => 'decimal:4',
            'decimal_places' => 'integer',
            'is_usd_only' => 'boolean',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
