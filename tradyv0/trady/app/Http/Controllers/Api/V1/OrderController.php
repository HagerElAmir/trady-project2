<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderTrackingService;
use App\Services\RewardPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['items.product', 'trackingEvents'])
            ->where('user_id', $request->user()->id);

        if ($request->filled('status') && $request->string('status')->toString() !== 'all') {
            $status = $request->string('status')->toString();

            if ($status === 'on-the-way') {
                $query->whereIn('status', ['processing', 'shipped']);
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            if ($search !== '') {
                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhere('shipping_name', 'like', "%{$search}%")
                        ->orWhere('shipping_phone', 'like', "%{$search}%")
                        ->orWhereHas('items', function ($query) use ($search) {
                            $query->where('product_name', 'like', "%{$search}%");
                        });
                });
            }
        }

        $orders = $query->orderBy('created_at', 'desc')
            ->paginate((int) $request->get('per_page', 10));

        return response()->json($orders);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $order = Order::with(['items.product', 'trackingEvents'])
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        return response()->json($order);
    }

    public function tracking(int $id, Request $request, OrderTrackingService $tracking): JsonResponse
    {
        $order = Order::with(['items.product', 'trackingEvents'])
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        return response()->json($tracking->trackingPayload($order));
    }

    public function store(Request $request, OrderTrackingService $tracking, RewardPointService $rewards): JsonResponse
    {
        $validated = $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_country' => 'required|string|max:100',
            'notes' => 'nullable|string|max:1000',
            'points_to_apply' => 'sometimes|integer|min:0',
        ]);
        $pointsToApply = (int) ($validated['points_to_apply'] ?? 0);
        unset($validated['points_to_apply']);

        $cartItems = Cart::with(['product.seller', 'product.factory', 'pricingTier'])
            ->where('user_id', $request->user()->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Cart is empty'], 400);
        }

        $rewards->syncDueRecurringRewards($request->user());

        return DB::transaction(function () use ($cartItems, $validated, $request, $tracking, $rewards, $pointsToApply) {
            $lockedProducts = Product::whereIn('id', $cartItems->pluck('product_id')->unique())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $lockedUser = User::query()->whereKey($request->user()->id)->lockForUpdate()->firstOrFail();

            foreach ($cartItems->groupBy('product_id') as $productId => $items) {
                $product = $lockedProducts->get($productId);
                $requestedQuantity = (int) $items->sum('quantity');

                if (!$product) {
                    abort(response()->json([
                        'message' => 'One of the products in your cart is no longer available.',
                        'product_id' => (int) $productId,
                        'requested_quantity' => $requestedQuantity,
                    ], 422));
                }

                $this->assertStockAvailable($product, $requestedQuantity);

                foreach ($items as $item) {
                    $this->assertSupplierCanAcceptOrders($product, $item->price_type ?? 'supplier', $item->supplier_id);
                }
            }

            // Use cart item's unit_price (which comes from the tier)
            $subtotal = $cartItems->sum(fn($item) => $item->getSubtotal());
            $shippingCost = 0;
            $tax = 0;
            $rewardDiscount = $rewards->discountPreviewForBalance((int) $lockedUser->points_balance, $pointsToApply, (float) $subtotal);
            $pointsUsed = $rewardDiscount['applied_points'];
            $pointsDiscountUsd = $rewardDiscount['discount_usd'];
            $total = max(0, round($subtotal + $shippingCost + $tax - $pointsDiscountUsd, 2));

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => Order::generateOrderNumber(),
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax' => $tax,
                'total' => $total,
                'points_used' => $pointsUsed,
                'points_discount_usd' => $pointsDiscountUsd,
                ...$validated,
            ]);

            $rewards->spendForOrder($lockedUser, $order, $pointsUsed, $pointsDiscountUsd);

            foreach ($cartItems as $item) {
                $commission = $this->commissionSnapshotForCartItem($item);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'total' => $item->getSubtotal(),
                    'tier_label' => $item->pricingTier?->tier_label,
                    'price_type' => $item->price_type,
                    'selected_options' => $item->selected_options ?? [],
                    'commission_vendor_type' => $commission['vendor_type'],
                    'commission_vendor_id' => $commission['vendor_id'],
                    'cut_percentage' => $commission['cut_percentage'],
                    'cut_amount' => $commission['cut_amount'],
                    'fulfillment_status' => 'pending_review',
                ]);

                $lockedProducts->get($item->product_id)->decrement('stock', $item->quantity);
            }

            Cart::where('user_id', $request->user()->id)->delete();
            $tracking->recordOrderCreated($order->fresh(), $request->user());

            return response()->json([
                'message' => 'Order created successfully',
                'order' => $order->load(['items.product', 'trackingEvents']),
            ], 201);
        });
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

    private function commissionSnapshotForCartItem(Cart $item): array
    {
        $isFactory = $item->price_type === 'factory';
        $vendor = $isFactory ? $item->product?->factory : $item->product?->seller;
        $cutPercentage = (float) ($vendor?->cut_percentage ?? 0);

        return [
            'vendor_type' => $vendor ? ($isFactory ? 'factory' : 'seller') : null,
            'vendor_id' => $vendor?->id,
            'cut_percentage' => $cutPercentage,
            'cut_amount' => round($item->getSubtotal() * ($cutPercentage / 100), 2),
        ];
    }
}
