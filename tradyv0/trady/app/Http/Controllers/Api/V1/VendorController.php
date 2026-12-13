<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Factory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductPricingTier;
use App\Models\Seller;
use App\Models\WithdrawalRequest;
use App\Services\OrderTrackingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class VendorController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'role' => $request->user()->role,
            'business' => $this->vendor($request),
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $vendor = $this->vendor($request);
        $onlinePaymentColumn = $request->user()->role === 'factory' ? 'online_payment' : 'online_payments';

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'cut_percentage' => 'nullable|numeric|min:0|max:100',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:255',
            'bank_iban' => 'nullable|string|max:255',
            'online_payment' => 'nullable|string|max:30',
            'online_payments' => 'nullable|string|max:30',
            'logo_file' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('logo_file')) {
            $validated['logo'] = $this->storeUpload($request->file('logo_file'), 'vendors');
        }

        if (array_key_exists('online_payment', $validated) || array_key_exists('online_payments', $validated)) {
            $validated[$onlinePaymentColumn] = $validated['online_payment'] ?? $validated['online_payments'] ?? null;
            unset($validated['online_payment'], $validated['online_payments']);
        }

        $vendor->update($validated);
        $vendor->user?->update([
            'name' => $vendor->name,
            'phone' => $vendor->phone,
            'address' => $vendor->address,
            'avatar' => $vendor->logo,
        ]);

        return response()->json([
            'message' => 'Profile updated',
            'business' => $vendor->fresh(),
        ]);
    }

    public function dashboard(Request $request): JsonResponse
    {
        $products = $this->productScope($request)->withCount(['reactions', 'comments', 'shares'])->get();
        $orders = $this->orderScope($request)->get();

        $balances = $this->balanceSummary($request, $orders);

        $topProducts = $products
            ->sortByDesc(fn (Product $product) => $product->reactions_count + $product->comments_count + $product->shares_count + $product->view_count)
            ->take(5)
            ->values()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'image' => $product->image,
                'reactions_count' => $product->reactions_count,
                'comments_count' => $product->comments_count,
                'shares_count' => $product->shares_count,
                'view_count' => $product->view_count,
            ]);

        return response()->json([
            'products_count' => $products->count(),
            'orders_count' => $orders->count(),
            'new_orders_count' => $orders->whereIn('status', ['pending', 'processing'])->count(),
            'earnings' => $balances['available'],
            'views_count' => $products->sum('view_count'),
            'reactions_count' => $products->sum('reactions_count'),
            'comments_count' => $products->sum('comments_count'),
            'shares_count' => $products->sum('shares_count'),
            'top_products' => $topProducts,
            'recent_orders' => $orders->take(5)->values(),
        ]);
    }

    public function products(Request $request): JsonResponse
    {
        $query = $this->productScope($request)
            ->with(['category', 'seller', 'factory', 'allPricingTiers'])
            ->withCount(['reactions', 'comments', 'shares']);

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        return response()->json($query->orderByDesc('created_at')->paginate($request->integer('per_page', 20)));
    }

    public function showProduct(Request $request, int $id): JsonResponse
    {
        $product = $this->productScope($request)
            ->with(['category', 'seller', 'factory', 'allPricingTiers'])
            ->withCount(['reactions', 'comments', 'shares'])
            ->findOrFail($id);

        return response()->json($product);
    }

    public function storeProduct(Request $request): JsonResponse
    {
        $vendor = $this->vendor($request);
        $role = $request->user()->role;
        $validated = $this->validateProduct($request);
        $this->ensureRolePriceIsPresent($validated, $role);
        $pricingTiers = $this->pricingTiersForRole($this->normalizePricingTiers($validated['pricing_tiers'] ?? []), $role);
        unset($validated['pricing_tiers'], $validated['hero_image'], $validated['gallery_images']);

        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['moq'] = $validated['moq'] ?? 1;
        $validated['is_featured'] = false;
        $validated['is_bestseller'] = false;
        $validated['is_age_restricted'] = $validated['is_age_restricted'] ?? false;
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['order_options'] = $this->normalizeOrderOptions($validated['order_options'] ?? []);
        $validated = $this->applyRolePricing($validated, $role);

        if ($role === 'factory') {
            $validated['factory_id'] = $vendor->id;
            $validated['seller_id'] = null;
        } else {
            $validated['seller_id'] = $vendor->id;
            $validated['factory_id'] = null;
        }

        if ($request->hasFile('hero_image')) {
            $validated['image'] = $this->storeUpload($request->file('hero_image'), 'products');
        }

        $validated['images'] = $this->storeGallery($request);

        $product = DB::transaction(function () use ($validated, $pricingTiers) {
            $product = Product::create($validated);
            $this->syncPricingTiers($product, $pricingTiers);

            return $product;
        });

        return response()->json([
            'message' => 'Product created',
            'product' => $product->load(['category', 'seller', 'factory', 'allPricingTiers']),
        ], 201);
    }

    public function updateProduct(Request $request, int $id): JsonResponse
    {
        $product = $this->productScope($request)->findOrFail($id);
        $role = $request->user()->role;
        $validated = $this->validateProduct($request, $product->id, true);
        $pricingTiers = $validated['pricing_tiers'] ?? null;
        unset($validated['pricing_tiers'], $validated['hero_image'], $validated['gallery_images'], $validated['is_featured'], $validated['is_bestseller'], $validated['price_type']);

        if (isset($validated['name'])) {
            $validated['slug'] = $this->uniqueSlug($validated['name'], $product->id);
        }

        if (array_key_exists('order_options', $validated)) {
            $validated['order_options'] = $this->normalizeOrderOptions($validated['order_options'] ?? []);
        }

        if ($request->hasFile('hero_image')) {
            $validated['image'] = $this->storeUpload($request->file('hero_image'), 'products');
        } elseif ($request->filled('hero_from_gallery')) {
            $gallery = $product->images ?? [];
            $hero = $request->string('hero_from_gallery')->toString();
            if (in_array($hero, $gallery, true)) {
                $validated['image'] = $hero;
                $validated['images'] = array_values(array_filter($gallery, fn ($image) => $image !== $hero));
                if ($product->image) {
                    $validated['images'][] = $product->image;
                }
            }
        }

        if ($request->hasFile('gallery_images') || $request->has('existing_images')) {
            $validated['images'] = array_values(array_merge(
                $this->decodeExistingImages($request),
                $request->hasFile('gallery_images') ? $this->storeGallery($request) : []
            ));

            if ($request->filled('hero_from_gallery')) {
                $hero = $request->string('hero_from_gallery')->toString();
                $validated['images'] = array_values(array_filter($validated['images'], fn ($image) => $image !== $hero));
                if ($product->image) {
                    $validated['images'][] = $product->image;
                }
            }
        }

        $validated = $this->applyRolePricing($validated, $role, $product);
        $pricingTiers = is_array($pricingTiers)
            ? $this->pricingTiersForRole($this->normalizePricingTiers($pricingTiers), $role)
            : null;

        DB::transaction(function () use ($product, $validated, $pricingTiers, $role) {
            $product->update($validated);

            if (is_array($pricingTiers)) {
                $this->syncVendorPricingTiers($product, $pricingTiers, $role);
            }
        });

        return response()->json([
            'message' => 'Product updated',
            'product' => $product->fresh()->load(['category', 'seller', 'factory', 'allPricingTiers']),
        ]);
    }

    public function storeSellerOffer(Request $request, int $id): JsonResponse
    {
        if ($request->user()->role !== 'seller') {
            return response()->json(['message' => 'Only sellers can add seller prices.'], 403);
        }

        $seller = $this->vendor($request);
        $validated = $this->validateSellerOffer($request);
        $pricingTiers = $this->pricingTiersForRole($this->normalizePricingTiers($validated['pricing_tiers'] ?? []), 'seller');
        unset($validated['pricing_tiers']);

        $source = Product::with('allPricingTiers')
            ->where('is_active', true)
            ->findOrFail($id);

        [$product, $cloned] = DB::transaction(function () use ($source, $seller, $validated, $pricingTiers) {
            if (!$source->seller_id || (int) $source->seller_id === (int) $seller->id) {
                $source->update([
                    'seller_id' => $seller->id,
                    'seller_price' => $validated['seller_price'],
                    'stock' => $validated['stock'] ?? $source->stock,
                    'moq' => $validated['moq'] ?? $source->moq ?? 1,
                    'price' => $this->displayPrice($source->factory_price, $validated['seller_price']),
                    'price_type' => $this->derivePriceType($source->factory_price, $validated['seller_price']),
                ]);

                if ($pricingTiers) {
                    $this->syncVendorPricingTiers($source, $pricingTiers, 'seller');
                }

                return [$source->fresh(), false];
            }

            $product = Product::create([
                'name' => $source->name,
                'slug' => $this->uniqueSlug($source->name . ' seller ' . $seller->id),
                'description' => $source->description,
                'price' => $validated['seller_price'],
                'factory_price' => null,
                'seller_price' => $validated['seller_price'],
                'moq' => $validated['moq'] ?? $source->moq ?? 1,
                'stock' => $validated['stock'] ?? $source->stock ?? 0,
                'sku' => $this->uniqueSku(($source->sku ?: Str::slug($source->name)) . '-S' . $seller->id),
                'category_id' => $source->category_id,
                'seller_id' => $seller->id,
                'factory_id' => null,
                'image' => $source->image,
                'images' => $source->images,
                'order_options' => $source->order_options,
                'price_type' => 'supplier',
                'is_featured' => false,
                'is_bestseller' => false,
                'is_active' => true,
                'is_age_restricted' => $source->is_age_restricted,
            ]);

            if ($pricingTiers) {
                $this->syncVendorPricingTiers($product, $pricingTiers, 'seller');
            }

            return [$product, true];
        });

        return response()->json([
            'message' => $cloned ? 'Seller product created from existing product' : 'Seller price saved',
            'cloned' => $cloned,
            'product' => $product->load(['category', 'seller', 'factory', 'allPricingTiers']),
        ], $cloned ? 201 : 200);
    }

    public function destroyProduct(Request $request, int $id): JsonResponse
    {
        $this->productScope($request)->findOrFail($id)->delete();

        return response()->json(['message' => 'Product deleted']);
    }

    public function orders(Request $request): JsonResponse
    {
        return response()->json($this->orderScope($request)->paginate($request->integer('per_page', 20)));
    }

    public function updateOrderStatus(Request $request, int $id, OrderTrackingService $tracking): JsonResponse
    {
        return response()->json([
            'message' => 'Order status is updated per forwarded item.',
        ], 422);
    }

    public function updateOrderItemStatus(Request $request, int $id, int $itemId, OrderTrackingService $tracking): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:processing,shipped,delivered',
            'message' => 'nullable|string|max:1000',
            'location_label' => 'nullable|string|max:255',
        ]);

        $order = $this->orderScope($request)->findOrFail($id);
        $item = $order->items->firstWhere('id', $itemId) ?? abort(404);
        $tracking->updateItemStatus($order, $item, $validated['status'], $request->user(), $validated);

        return response()->json([
            'message' => 'Item status updated',
            'order' => $this->orderScope($request)->findOrFail($id),
        ]);
    }

    public function earnings(Request $request): JsonResponse
    {
        $orders = $this->orderScope($request)->get();
        $balances = $this->balanceSummary($request, $orders);

        return response()->json([
            ...$balances,
            'transactions' => $balances['transactions'],
            'withdrawals' => $this->withdrawalRows($request),
        ]);
    }

    public function withdrawals(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->withdrawalRows($request),
            'balances' => $this->balanceSummary($request),
        ]);
    }

    public function storeWithdrawal(Request $request): JsonResponse
    {
        $balances = $this->balanceSummary($request);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0|max:' . $balances['withdrawable'],
            'payout_method' => 'required|in:saved_bank,custom_bank,saved_online_payment,custom_online_payment',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:255',
            'bank_iban' => 'nullable|string|max:255',
            'online_payment' => 'nullable|string|max:255',
        ]);

        if ((float) $validated['amount'] > $balances['withdrawable']) {
            throw ValidationException::withMessages([
                'amount' => 'The withdrawal amount exceeds the withdrawable balance.',
            ]);
        }

        $vendor = $this->vendor($request);
        $details = $this->withdrawalPayoutDetails($request, $validated, $vendor);

        $withdrawal = WithdrawalRequest::create([
            'user_id' => $request->user()->id,
            'vendor_type' => $request->user()->role,
            'vendor_id' => $vendor->id,
            'amount' => round((float) $validated['amount'], 2),
            'status' => 'pending',
            'source' => 'vendor_request',
            'payout_method' => $validated['payout_method'],
            'payout_details' => $details,
        ]);

        return response()->json([
            'message' => 'Withdrawal request created',
            'withdrawal' => $this->formatWithdrawal($withdrawal),
            'balances' => $this->balanceSummary($request),
        ], 201);
    }

    private function vendor(Request $request): Seller|Factory
    {
        $user = $request->user();

        if ($user->role === 'factory') {
            $factory = Factory::where('user_id', $user->id)->first()
                ?? Factory::where('email', $user->email)->first();

            if ($factory) {
                if (!$factory->user_id) {
                    $factory->update(['user_id' => $user->id]);
                }

                return $factory;
            }

            return Factory::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'address' => $user->address,
                'is_active' => true,
            ]);
        }

        $seller = Seller::where('user_id', $user->id)->first()
            ?? Seller::where('email', $user->email)->first();

        if ($seller) {
            if (!$seller->user_id) {
                $seller->update(['user_id' => $user->id]);
            }

            return $seller;
        }

        return Seller::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'online_payments' => $user->phone ?? '',
            'address' => $user->address,
            'is_active' => true,
        ]);
    }

    private function productScope(Request $request): Builder
    {
        $vendor = $this->vendor($request);

        return Product::query()->when(
            $request->user()->role === 'factory',
            fn (Builder $query) => $query->where('factory_id', $vendor->id),
            fn (Builder $query) => $query->where('seller_id', $vendor->id)
        );
    }

    private function orderScope(Request $request): Builder
    {
        $vendor = $this->vendor($request);
        $role = $request->user()->role;
        $productKey = $role === 'factory' ? 'factory_id' : 'seller_id';
        $activeStatuses = OrderTrackingService::ITEM_ACTIVE_STATUSES;

        return Order::query()
            ->with([
                'user',
                'trackingEvents.orderItem',
                'items' => function ($query) use ($vendor, $role, $productKey, $activeStatuses) {
                    $this->applyVendorItemScope($query, $vendor, $role, $productKey)
                        ->whereIn('fulfillment_status', $activeStatuses)
                        ->with('product');
                },
            ])
            ->whereHas('items', function (Builder $query) use ($vendor, $role, $productKey, $activeStatuses) {
                $this->applyVendorItemScope($query, $vendor, $role, $productKey)
                    ->whereIn('fulfillment_status', $activeStatuses);
            })
            ->orderByDesc('created_at');
    }

    private function applyVendorItemScope(Builder|Relation $query, Seller|Factory $vendor, string $role, string $productKey): Builder|Relation
    {
        return $query->where(function (Builder $itemQuery) use ($vendor, $role, $productKey) {
            $itemQuery
                ->where(function (Builder $snapshotQuery) use ($vendor, $role) {
                    $snapshotQuery
                        ->where('commission_vendor_type', $role)
                        ->where('commission_vendor_id', $vendor->id);
                })
                ->orWhere(function (Builder $fallbackQuery) use ($vendor, $productKey) {
                    $fallbackQuery
                        ->whereNull('commission_vendor_type')
                        ->whereHas('product', fn (Builder $productQuery) => $productQuery->where($productKey, $vendor->id));
                });
        });
    }

    private function matchingItems(Request $request, Order $order)
    {
        $vendor = $this->vendor($request);
        $role = $request->user()->role;
        $key = $request->user()->role === 'factory' ? 'factory_id' : 'seller_id';

        return $order->items->filter(function (OrderItem $item) use ($vendor, $role, $key) {
            if (!in_array($item->fulfillment_status, OrderTrackingService::ITEM_ACTIVE_STATUSES, true)) {
                return false;
            }

            if ($item->commission_vendor_type && $item->commission_vendor_id) {
                return $item->commission_vendor_type === $role && (int) $item->commission_vendor_id === (int) $vendor->id;
            }

            return $item->product && (int) $item->product->{$key} === (int) $vendor->id;
        });
    }

    private function balanceSummary(Request $request, $orders = null): array
    {
        $orders ??= $this->orderScope($request)->get();
        $activeOrders = $orders->reject(fn (Order $order) => in_array($order->status, ['cancelled', 'refunded'], true) || $order->payment_status === 'refunded');
        $transactionRows = $activeOrders->map(function (Order $order) use ($request) {
            $items = $this->matchingItems($request, $order);
            $gross = $items->sum(fn ($item) => (float) $item->total);
            $cut = $items->sum(fn ($item) => (float) $item->cut_amount);
            $net = max(0, $gross - $cut);

            return [
                'date' => $order->created_at?->toDateString(),
                'description' => 'Order ' . $order->order_number,
                'status' => $order->status,
                'gross' => round($gross, 2),
                'cut' => round($cut, 2),
                'amount' => round($net, 2),
            ];
        })->values();

        $earned = $transactionRows
            ->where('status', 'delivered')
            ->sum('amount');
        $pending = $transactionRows
            ->reject(fn (array $row) => $row['status'] === 'delivered')
            ->sum('amount');

        $withdrawals = $this->withdrawalQuery($request)->get();
        $reserved = $withdrawals->where('status', 'pending')->sum(fn (WithdrawalRequest $withdrawal) => (float) $withdrawal->amount);
        $withdrawn = $withdrawals->where('status', 'approved')->sum(fn (WithdrawalRequest $withdrawal) => (float) $withdrawal->amount);
        $withdrawable = max(0, $earned - $reserved - $withdrawn);

        return [
            'earned' => round($earned, 2),
            'available' => round($withdrawable, 2),
            'withdrawable' => round($withdrawable, 2),
            'pending' => round($pending, 2),
            'reserved' => round($reserved, 2),
            'withdrawn' => round($withdrawn, 2),
            'transactions' => $transactionRows,
        ];
    }

    private function withdrawalQuery(Request $request): Builder
    {
        $vendor = $this->vendor($request);

        return WithdrawalRequest::query()
            ->where('vendor_type', $request->user()->role)
            ->where('vendor_id', $vendor->id)
            ->orderByDesc('created_at');
    }

    private function withdrawalRows(Request $request)
    {
        return $this->withdrawalQuery($request)->get()->map(fn (WithdrawalRequest $withdrawal) => $this->formatWithdrawal($withdrawal));
    }

    private function formatWithdrawal(WithdrawalRequest $withdrawal): array
    {
        return [
            'id' => $withdrawal->id,
            'amount' => (float) $withdrawal->amount,
            'status' => $withdrawal->status,
            'source' => $withdrawal->source,
            'payout_method' => $withdrawal->payout_method,
            'payout_details' => $withdrawal->payout_details,
            'admin_proof_image' => $withdrawal->admin_proof_image,
            'admin_note' => $withdrawal->admin_note,
            'rejection_reason' => $withdrawal->rejection_reason,
            'created_at' => $withdrawal->created_at?->toDateTimeString(),
            'reviewed_at' => $withdrawal->reviewed_at?->toDateTimeString(),
        ];
    }

    private function withdrawalPayoutDetails(Request $request, array $validated, Seller|Factory $vendor): array
    {
        return match ($validated['payout_method']) {
            'saved_bank' => $this->savedBankDetails($vendor),
            'custom_bank' => $this->customBankDetails($validated),
            'saved_online_payment' => $this->savedOnlinePaymentDetails($request, $vendor),
            'custom_online_payment' => $this->customOnlinePaymentDetails($validated),
        };
    }

    private function savedBankDetails(Seller|Factory $vendor): array
    {
        if (!$vendor->bank_name && !$vendor->bank_account && !$vendor->bank_iban) {
            throw ValidationException::withMessages([
                'payout_method' => 'No saved bank details are available.',
            ]);
        }

        return [
            'bank_name' => $vendor->bank_name,
            'bank_account' => $vendor->bank_account,
            'bank_iban' => $vendor->bank_iban,
        ];
    }

    private function customBankDetails(array $validated): array
    {
        if (empty($validated['bank_name']) || empty($validated['bank_account'])) {
            throw ValidationException::withMessages([
                'bank_account' => 'Bank name and account number are required.',
            ]);
        }

        return [
            'bank_name' => $validated['bank_name'],
            'bank_account' => $validated['bank_account'],
            'bank_iban' => $validated['bank_iban'] ?? null,
        ];
    }

    private function savedOnlinePaymentDetails(Request $request, Seller|Factory $vendor): array
    {
        $number = $request->user()->role === 'factory' ? $vendor->online_payment : $vendor->online_payments;

        if (!$number) {
            throw ValidationException::withMessages([
                'payout_method' => 'No saved online payment number is available.',
            ]);
        }

        return ['online_payment' => $number];
    }

    private function customOnlinePaymentDetails(array $validated): array
    {
        if (empty($validated['online_payment'])) {
            throw ValidationException::withMessages([
                'online_payment' => 'Online payment number is required.',
            ]);
        }

        return ['online_payment' => $validated['online_payment']];
    }

    private function validateProduct(Request $request, ?int $productId = null, bool $partial = false): array
    {
        if (is_string($request->input('pricing_tiers'))) {
            $request->merge(['pricing_tiers' => json_decode($request->input('pricing_tiers'), true) ?: []]);
        }

        if (is_string($request->input('order_options'))) {
            $request->merge(['order_options' => json_decode($request->input('order_options'), true) ?: []]);
        }

        if (is_string($request->input('existing_images'))) {
            $request->merge(['existing_images' => json_decode($request->input('existing_images'), true) ?: []]);
        }

        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'name' => "{$required}|string|max:255",
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'factory_price' => 'nullable|numeric|min:0',
            'seller_price' => 'nullable|numeric|min:0',
            'moq' => 'nullable|integer|min:1',
            'stock' => "{$required}|integer|min:0",
            'sku' => "{$required}|string|unique:products,sku" . ($productId ? ',' . $productId : ''),
            'category_id' => "{$required}|exists:categories,id",
            'seller_id' => 'nullable|exists:sellers,id',
            'factory_id' => 'nullable|exists:factories,id',
            'price_type' => 'nullable|in:both,factory,supplier',
            'is_featured' => 'nullable|boolean',
            'is_bestseller' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'is_age_restricted' => 'nullable|boolean',
            'hero_image' => 'nullable|image|max:8192',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|max:8192',
            'existing_images' => 'nullable',
            'hero_from_gallery' => 'nullable|string',
            'order_options' => 'nullable|array',
            'order_options.*.name' => 'required_with:order_options|string|max:80',
            'order_options.*.values' => 'required_with:order_options|array|min:1',
            'order_options.*.values.*' => 'required|string|max:80',
            'pricing_tiers' => 'nullable',
            'pricing_tiers.*.tier_label' => 'required_with:pricing_tiers|string|max:255',
            'pricing_tiers.*.min_qty' => 'required_with:pricing_tiers|integer|min:1',
            'pricing_tiers.*.max_qty' => 'nullable|integer|min:1',
            'pricing_tiers.*.factory_price_usd' => 'nullable|numeric|min:0',
            'pricing_tiers.*.seller_price_usd' => 'nullable|numeric|min:0',
        ]);
    }

    private function validateSellerOffer(Request $request): array
    {
        if (is_string($request->input('pricing_tiers'))) {
            $request->merge(['pricing_tiers' => json_decode($request->input('pricing_tiers'), true) ?: []]);
        }

        return $request->validate([
            'seller_price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'moq' => 'nullable|integer|min:1',
            'pricing_tiers' => 'nullable',
            'pricing_tiers.*.tier_label' => 'required_with:pricing_tiers|string|max:255',
            'pricing_tiers.*.min_qty' => 'required_with:pricing_tiers|integer|min:1',
            'pricing_tiers.*.max_qty' => 'nullable|integer|min:1',
            'pricing_tiers.*.seller_price_usd' => 'nullable|numeric|min:0',
        ]);
    }

    private function normalizePricingTiers(mixed $pricingTiers): array
    {
        if (is_string($pricingTiers)) {
            $pricingTiers = json_decode($pricingTiers, true) ?: [];
        }

        return is_array($pricingTiers) ? $pricingTiers : [];
    }

    private function normalizeOrderOptions(mixed $orderOptions): array
    {
        if (is_string($orderOptions)) {
            $orderOptions = json_decode($orderOptions, true) ?: [];
        }

        if (!is_array($orderOptions)) {
            return [];
        }

        return collect($orderOptions)
            ->map(function ($option) {
                $name = trim((string) ($option['name'] ?? ''));
                $values = collect($option['values'] ?? [])
                    ->map(fn ($value) => trim((string) $value))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                return $name && $values ? ['name' => $name, 'values' => $values] : null;
            })
            ->filter()
            ->values()
            ->all();
    }

    private function applyRolePricing(array $validated, string $role, ?Product $product = null): array
    {
        unset($validated['price'], $validated['price_type'], $validated['seller_id'], $validated['factory_id']);

        if ($role === 'factory') {
            unset($validated['seller_price']);
            $factoryPrice = $validated['factory_price'] ?? $product?->factory_price;
            $sellerPrice = $product?->seller_price;

            if (!$product) {
                $validated['seller_price'] = null;
            }
        } else {
            unset($validated['factory_price']);
            $factoryPrice = $product?->factory_price;
            $sellerPrice = $validated['seller_price'] ?? $product?->seller_price;

            if (!$product) {
                $validated['factory_price'] = null;
            }
        }

        $validated['price'] = $this->displayPrice($factoryPrice, $sellerPrice);
        $validated['price_type'] = $this->derivePriceType($factoryPrice, $sellerPrice);

        return $validated;
    }

    private function ensureRolePriceIsPresent(array $validated, string $role): void
    {
        $field = $role === 'factory' ? 'factory_price' : 'seller_price';

        if (!array_key_exists($field, $validated) || $validated[$field] === null || $validated[$field] === '') {
            throw ValidationException::withMessages([
                $field => $role === 'factory'
                    ? 'Factory price is required for factory products.'
                    : 'Seller price is required for seller products.',
            ]);
        }
    }

    private function pricingTiersForRole(array $pricingTiers, string $role): array
    {
        return collect($pricingTiers)
            ->map(function (array $tier) use ($role) {
                $tier['factory_price_usd'] = $role === 'factory' ? ($tier['factory_price_usd'] ?? null) : null;
                $tier['seller_price_usd'] = $role === 'seller' ? ($tier['seller_price_usd'] ?? null) : null;

                return $tier;
            })
            ->values()
            ->all();
    }

    private function syncPricingTiers(Product $product, array $pricingTiers): void
    {
        $product->allPricingTiers()->delete();

        foreach ($pricingTiers as $index => $tier) {
            ProductPricingTier::create([
                'product_id' => $product->id,
                'tier_label' => $tier['tier_label'],
                'min_qty' => $tier['min_qty'],
                'max_qty' => $tier['max_qty'] ?? null,
                'moq' => $tier['min_qty'],
                'factory_price_usd' => $tier['factory_price_usd'] ?? 0,
                'seller_price_usd' => $tier['seller_price_usd'] ?? 0,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }

    private function syncVendorPricingTiers(Product $product, array $pricingTiers, string $role): void
    {
        $existingTiers = $product->allPricingTiers()->orderBy('sort_order')->get()->values();
        $existingByKey = $existingTiers->keyBy(fn (ProductPricingTier $tier) => $this->pricingTierKey([
            'tier_label' => $tier->tier_label,
            'min_qty' => $tier->min_qty,
            'max_qty' => $tier->max_qty,
        ]));
        $usedExistingIds = [];
        $sortOrder = 1;

        $product->allPricingTiers()->delete();

        foreach ($pricingTiers as $index => $tier) {
            $existing = $existingByKey->get($this->pricingTierKey($tier)) ?? $existingTiers->get($index);
            if ($existing) {
                $usedExistingIds[] = $existing->id;
            }

            ProductPricingTier::create([
                'product_id' => $product->id,
                'tier_label' => $tier['tier_label'],
                'min_qty' => $tier['min_qty'],
                'max_qty' => $tier['max_qty'] ?? null,
                'moq' => $tier['min_qty'],
                'factory_price_usd' => $role === 'factory' ? ($tier['factory_price_usd'] ?? 0) : ($existing?->factory_price_usd ?? 0),
                'seller_price_usd' => $role === 'seller' ? ($tier['seller_price_usd'] ?? 0) : ($existing?->seller_price_usd ?? 0),
                'is_active' => true,
                'sort_order' => $sortOrder++,
            ]);
        }

        foreach ($existingTiers as $existing) {
            if (in_array($existing->id, $usedExistingIds, true)) {
                continue;
            }

            $shouldPreserveFactorySide = $role === 'seller' && (float) $existing->factory_price_usd > 0;
            $shouldPreserveSellerSide = $role === 'factory' && (float) $existing->seller_price_usd > 0;

            if (!$shouldPreserveFactorySide && !$shouldPreserveSellerSide) {
                continue;
            }

            ProductPricingTier::create([
                'product_id' => $product->id,
                'tier_label' => $existing->tier_label,
                'min_qty' => $existing->min_qty,
                'max_qty' => $existing->max_qty,
                'moq' => $existing->moq,
                'factory_price_usd' => $shouldPreserveFactorySide ? $existing->factory_price_usd : 0,
                'seller_price_usd' => $shouldPreserveSellerSide ? $existing->seller_price_usd : 0,
                'is_active' => $existing->is_active,
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    private function pricingTierKey(array $tier): string
    {
        return strtolower(trim((string) ($tier['tier_label'] ?? '')))
            . '|' . (int) ($tier['min_qty'] ?? 0)
            . '|' . (string) ($tier['max_qty'] ?? '');
    }

    private function storeGallery(Request $request): array
    {
        if (!$request->hasFile('gallery_images')) {
            return [];
        }

        $files = $request->file('gallery_images');

        return collect(is_array($files) ? $files : [$files])
            ->map(fn ($file) => $this->storeUpload($file, 'products'))
            ->values()
            ->all();
    }

    private function decodeExistingImages(Request $request): array
    {
        $existing = $request->input('existing_images', []);

        if (is_string($existing)) {
            $existing = json_decode($existing, true) ?: [];
        }

        return is_array($existing) ? array_values(array_filter($existing)) : [];
    }

    private function storeUpload($file, string $directory): string
    {
        $path = $file->store($directory, 'public');

        return '/storage/' . ltrim($path, '/');
    }

    private function derivePriceType(mixed $factoryPrice, mixed $sellerPrice): string
    {
        $hasFactoryPrice = is_numeric($factoryPrice) && (float) $factoryPrice > 0;
        $hasSellerPrice = is_numeric($sellerPrice) && (float) $sellerPrice > 0;

        if ($hasFactoryPrice && $hasSellerPrice) {
            return 'both';
        }

        return $hasFactoryPrice ? 'factory' : 'supplier';
    }

    private function displayPrice(mixed $factoryPrice, mixed $sellerPrice): float
    {
        if (is_numeric($sellerPrice)) {
            return (float) $sellerPrice;
        }

        if (is_numeric($factoryPrice)) {
            return (float) $factoryPrice;
        }

        return 0.0;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: Str::random(8);
        $slug = $base;
        $counter = 2;

        while (Product::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function uniqueSku(string $baseSku): string
    {
        $base = Str::upper(Str::slug($baseSku)) ?: 'SKU';
        $sku = $base;
        $counter = 2;

        while (Product::where('sku', $sku)->exists()) {
            $sku = $base . '-' . $counter++;
        }

        return $sku;
    }
}
