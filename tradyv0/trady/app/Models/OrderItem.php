<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'price',
        'quantity',
        'total',
        'tier_label',
        'price_type',
        'selected_options',
        'commission_vendor_type',
        'commission_vendor_id',
        'cut_percentage',
        'cut_amount',
        'fulfillment_status',
        'forwarded_at',
        'forwarded_by',
        'rejected_at',
        'rejected_by',
        'rejection_reason',
        'status_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'total' => 'decimal:2',
            'selected_options' => 'array',
            'cut_percentage' => 'decimal:2',
            'cut_amount' => 'decimal:2',
            'forwarded_at' => 'datetime',
            'rejected_at' => 'datetime',
            'status_updated_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function forwardedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'forwarded_by');
    }

    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }
}
