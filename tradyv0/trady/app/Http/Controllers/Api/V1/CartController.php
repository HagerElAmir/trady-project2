<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductPricingTier;
use App\Services\RewardPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request, RewardPointService $rewards): JsonResponse
    {
        $user = $rewards->syncDueRecurringRewards($request->user());
        $cartItems = Cart::with(['product', 'pricingTier'])
            ->where('user_id', $request->user()->id)
            ->get();

        $cartItems->each(function (Cart $item) {
            $type = $item->price_type === 'factory' ? 'factory' : 'supplier';
            $relation = $type === 'factory' ? 'factory' : 'seller';
            $supplier = $item->product?->{$relation};
            $supplierMatches = $item->supplier_id === null || (string) $item->supplier_id === (string) $supplier?->id;
            $resolvedSupplierId = $item->supplier_id ?? $supplier?->id;
            $item->setAttribute('supplier_id', $resolvedSupplierId);
            $item->setAttribute('supplier_name', !$supplierMatches
                ? 'Selected supplier unavailable'
                : ($type === 'factory' ? ($supplier?->name ?? 'Factory') : 'TradyB Store'));
        });

        $total = $cartItems->sum(fn($item) => $item->getSubtotal());
        $maxDiscount = $rewards->discountPreviewForBalance((int) $user->points_balance, (int) $user->points_balance, (float) $total);

        return response()->json([
            'items' => $cartItems,
            'total' => $total,
            'count' => $cartItems->count(),
            'reward_wallet' => [
                'points_balance' => (int) $user->points_balance,
                'points_per_usd' => $maxDiscount['points_per_usd'],
                'max_points_for_cart' => $maxDiscount['applied_points'],
                'max_discount_usd' => $maxDiscount['discount_usd'],
            ],
        ]);
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price_type' => 'sometimes|in:factory,supplier',
            'supplier_id' => 'sometimes|integer|min:1',
            'tier_id' => 'sometimes|exists:product_pricing_tiers,id',
            'selected_options' => 'sometimes|array',
        ]);

        $product = Product::with([
            'pricingTiers',
            'seller.user:id,is_active',
            'factory.user:id,is_active',
        ])->findOrFail($validated['product_id']);
        $quantity = $validated['quantity'];
        $priceType = $validated['price_type'] ?? 'supplier';
        $tierId = $validated['tier_id'] ?? null;
        $supplierId = $this->assertSupplierCanAcceptOrders($product, $priceType, $validated['supplier_id'] ?? null);
        $selectedOptions = $this->validatedSelectedOptions($product, $validated['selected_options'] ?? []);
        [$tier, $unitPrice] = $this->resolveCartPrice($product, $quantity, $priceType, $tierId);
        $tierId = $tier?->id;
        $requestedProductQuantity = (int) Cart::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->sum('quantity') + $quantity;

        $this->assertStockAvailable($product, $requestedProductQuantity);

        // Check if item already in cart (with same tier)
        $existingItem = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $validated['product_id'])
            ->where('supplier_id', $supplierId)
            ->where('pricing_tier_id', $tierId)
            ->where('price_type', $priceType)
            ->get()
            ->first(fn (Cart $item) => $this->sameSelectedOptions($item->selected_options ?? [], $selectedOptions));

        if ($existingItem) {
            $existingItem->update([
                'quantity' => $existingItem->quantity + $quantity,
                'unit_price' => $unitPrice,
            ]);
        } else {
            Cart::create([
                'user_id' => $request->user()->id,
                'product_id' => $validated['product_id'],
                'quantity' => $quantity,
                'pricing_tier_id' => $tierId,
                'unit_price' => $unitPrice,
                'price_type' => $priceType,
                'supplier_id' => $supplierId,
                'selected_options' => $selectedOptions,
            ]);
        }

        return response()->json([
            'message' => 'Item added to cart',
            'tier' => $tier ?? null,
            'unit_price' => $unitPrice,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:0',
            'price_type' => 'sometimes|in:factory,supplier',
            'supplier_id' => 'sometimes|integer|min:1',
        ]);

        $cartItem = Cart::with([
            'product.pricingTiers',
            'product.seller.user:id,is_active',
            'product.factory.user:id,is_active',
        ])
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        if ($validated['quantity'] === 0) {
            $cartItem->delete();
            return response()->json(['message' => 'Item removed from cart']);
        }

        $quantity = $validated['quantity'];
        $priceType = $cartItem->price_type;
        if (isset($validated['price_type']) && $validated['price_type'] !== $priceType) {
            abort(response()->json(['message' => 'A cart item cannot be changed to a different supplier offer.'], 422));
        }
        $supplierId = $this->assertSupplierCanAcceptOrders(
            $cartItem->product,
            $priceType,
            $validated['supplier_id'] ?? $cartItem->supplier_id
        );
        $requestedProductQuantity = (int) Cart::where('user_id', $request->user()->id)
            ->where('product_id', $cartItem->product_id)
            ->where('id', '!=', $cartItem->id)
            ->sum('quantity') + $quantity;

        $this->assertStockAvailable($cartItem->product, $requestedProductQuantity);

        [$tier, $unitPrice] = $this->resolveCartPrice($cartItem->product, $quantity, $priceType, $cartItem->pricing_tier_id);

        $cartItem->update([
            'quantity' => $quantity,
            'pricing_tier_id' => $tier?->id,
            'unit_price' => $unitPrice,
            'price_type' => $priceType,
            'supplier_id' => $supplierId,
        ]);

        return response()->json([
            'message' => 'Cart updated',
            'unit_price' => $unitPrice,
        ]);
    }

    public function remove(int $id, Request $request): JsonResponse
    {
        Cart::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->delete();

        return response()->json(['message' => 'Item removed from cart']);
    }

    public function clear(Request $request): JsonResponse
    {
        Cart::where('user_id', $request->user()->id)->delete();

        return response()->json(['message' => 'Cart cleared']);
    }

    private function validatedSelectedOptions(Product $product, array $selectedOptions): array
    {
        $options = $this->normalizedProductOptions($product);

        if (empty($options)) {
            return [];
        }

        $normalized = [];
        foreach ($options as $option) {
            $name = $option['name'];
            $values = $option['values'];
            $value = $selectedOptions[$name] ?? null;

            if (!$value || !in_array($value, $values, true)) {
                abort(response()->json([
                    'message' => "Please select a valid {$name} option",
                ], 422));
            }

            $normalized[$name] = $value;
        }

        return $normalized;
    }

    private function normalizedProductOptions(Product $product): array
    {
        $options = $product->order_options ?? [];

        if (is_string($options)) {
            $options = json_decode($options, true) ?: [];
        }

        if (!is_array($options)) {
            return [];
        }

        return collect($options)
            ->map(function ($option) {
                $name = trim((string) ($option['name'] ?? ''));
                $values = collect($option['values'] ?? [])
                    ->map(fn ($value) => trim((string) $value))
                    ->filter()
                    ->values()
                    ->all();

                return $name && $values ? ['name' => $name, 'values' => $values] : null;
            })
            ->filter()
            ->values()
            ->all();
    }

    private function sameSelectedOptions(array $current, array $incoming): bool
    {
        ksort($current);
        ksort($incoming);

        return $current === $incoming;
    }

    private function assertStockAvailable(Product $product, int $requestedQuantity): void
    {
        $availableStock = max(0, (int) $product->stock);

        if ($requestedQuantity <= $availableStock) {
            return;
        }

        abort(response()->json([
            'message' => "Only {$availableStock} units available for {$product->name}.",
            'product_id' => $product->id,
            'available_stock' => $availableStock,
            'requested_quantity' => $requestedQuantity,
        ], 422));
    }

    private function assertSupplierCanAcceptOrders(Product $product, string $priceType, mixed $expectedSupplierId = null): int
    {
        if (!$product->hasSupplierOffer($priceType)) {
            abort(response()->json([
                'message' => $priceType === 'factory'
                    ? 'The Factory offer is no longer available for this product.'
                    : 'The TradyB Store offer is no longer available for this product.',
                'product_id' => $product->id,
                'price_type' => $priceType,
            ], 422));
        }

        $relation = $priceType === 'factory' ? 'factory' : 'seller';
        $supplier = $product->loadMissing("{$relation}.user:id,is_active")->getRelation($relation);

        if (!$supplier || ($expectedSupplierId !== null && (string) $supplier->id !== (string) $expectedSupplierId)) {
            abort(response()->json([
                'message' => 'The selected supplier offer has changed and is no longer available.',
                'product_id' => $product->id,
                'price_type' => $priceType,
            ], 422));
        }

        $availability = $supplier->salesAvailability();
        if (!$availability['can_order']) {
            abort(response()->json([
                'message' => $availability['message'],
                'supplier_status' => $availability['state'],
                'product_id' => $product->id,
                'price_type' => $priceType,
            ], 422));
        }

        return (int) $supplier->id;
    }

    private function resolveCartPrice(Product $product, int $quantity, string $priceType, mixed $requestedTierId = null): array
    {
        $minimumQuantity = max(1, (int) ($product->moq ?? 1));
        if ($quantity < $minimumQuantity) {
            abort(response()->json([
                'message' => "Minimum order quantity is {$minimumQuantity} units",
                'moq' => $minimumQuantity,
            ], 400));
        }

        $tier = null;

        if ($requestedTierId) {
            $requestedTier = $product->allPricingTiers()->find($requestedTierId);

            if (!$requestedTier) {
                abort(response()->json(['message' => 'Invalid pricing tier'], 400));
            }

            if ($requestedTier->isQuantityValid($quantity) && $this->tierPriceForType($requestedTier, $priceType) !== null) {
                $tier = $requestedTier;
            }
        }

        $tier ??= $this->applicableTierForPriceType($product, $quantity, $priceType);

        if ($tier) {
            return [$tier, $this->tierPriceForType($tier, $priceType)];
        }

        $unitPrice = $this->productPriceForType($product, $priceType);
        if ($unitPrice === null) {
            abort(response()->json([
                'message' => $this->priceUnavailableMessage($priceType),
            ], 400));
        }

        return [null, $unitPrice];
    }

    private function applicableTierForPriceType(Product $product, int $quantity, string $priceType): ?ProductPricingTier
    {
        return $product->pricingTiers
            ->filter(fn (ProductPricingTier $tier) => $tier->isQuantityValid($quantity) && $this->tierPriceForType($tier, $priceType) !== null)
            ->sortByDesc('min_qty')
            ->first();
    }

    private function tierPriceForType(ProductPricingTier $tier, string $priceType): ?float
    {
        $price = $priceType === 'factory'
            ? $tier->factory_price_usd
            : $tier->seller_price_usd;

        if ($price === null || (float) $price <= 0) {
            return null;
        }

        return (float) $price;
    }

    private function productPriceForType(Product $product, string $priceType): ?float
    {
        if ($priceType === 'factory' && $product->factory_price !== null && (float) $product->factory_price > 0) {
            return (float) $product->factory_price;
        }

        if ($priceType === 'supplier' && $product->seller_price !== null && (float) $product->seller_price > 0) {
            return (float) $product->seller_price;
        }

        if ($priceType === 'supplier' && $product->price !== null && (float) $product->price > 0) {
            return (float) $product->price;
        }

        return null;
    }

    private function priceUnavailableMessage(string $priceType): string
    {
        return $priceType === 'factory'
            ? 'Factory pricing is not available for this product'
            : 'Seller pricing is not available for this product';
    }
}
