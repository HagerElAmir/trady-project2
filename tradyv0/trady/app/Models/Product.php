<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'factory_price',
        'seller_price',
        'moq',
        'stock',
        'sku',
        'category_id',
        'seller_id',
        'factory_id',
        'image',
        'images',
        'order_options',
        'price_type',
        'is_featured',
        'is_bestseller',
        'is_active',
        'is_age_restricted',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'factory_price' => 'decimal:2',
            'seller_price' => 'decimal:2',
            'moq' => 'integer',
            'images' => 'array',
            'order_options' => 'array',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_active' => 'boolean',
            'is_age_restricted' => 'boolean',
            'view_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function factory(): BelongsTo
    {
        return $this->belongsTo(Factory::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function pricingTiers(): HasMany
    {
        return $this->hasMany(ProductPricingTier::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function allPricingTiers(): HasMany
    {
        return $this->hasMany(ProductPricingTier::class)->orderBy('sort_order');
    }

    public function getApplicableTier(int $quantity): ?ProductPricingTier
    {
        return $this->pricingTiers()
            ->where('moq', '<=', $quantity)
            ->where(function ($query) use ($quantity) {
                $query->whereNull('max_qty')
                    ->orWhere('max_qty', '>=', $quantity);
            })
            ->orderBy('min_qty', 'desc')
            ->first();
    }

    public function getLowestTier(): ?ProductPricingTier
    {
        return $this->pricingTiers()->orderBy('min_qty', 'asc')->first();
    }

    /**
     * A purchasable offer is identified by this product and its supplier type.
     * It exists only when the matching supplier relationship and usable price
     * (base or active tier) both exist.
     */
    public function hasSupplierOffer(string $priceType): bool
    {
        if (!in_array($priceType, ['factory', 'supplier'], true)) {
            return false;
        }

        if (($this->price_type === 'factory' && $priceType !== 'factory')
            || ($this->price_type === 'supplier' && $priceType !== 'supplier')) {
            return false;
        }

        $supplierRelation = $priceType === 'factory' ? 'factory' : 'seller';
        if (!$this->getRelationValue($supplierRelation)) {
            return false;
        }

        $basePrice = $priceType === 'factory'
            ? $this->factory_price
            : ($this->seller_price ?? ($this->price_type === 'supplier' ? $this->price : null));

        if ($basePrice !== null && (float) $basePrice > 0) {
            return true;
        }

        $tiers = $this->relationLoaded('pricingTiers')
            ? $this->getRelation('pricingTiers')
            : $this->pricingTiers()->get();

        return $tiers->contains(function (ProductPricingTier $tier) use ($priceType) {
            $price = $priceType === 'factory' ? $tier->factory_price_usd : $tier->seller_price_usd;
            return $price !== null && (float) $price > 0;
        });
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function shares(): HasMany
    {
        return $this->hasMany(ProductShare::class);
    }

    public function incrementViews(): void
    {
        $this->increment('view_count');
    }
}
