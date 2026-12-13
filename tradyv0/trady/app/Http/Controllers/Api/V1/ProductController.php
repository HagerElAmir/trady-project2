<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['category', 'seller.user:id,is_active', 'factory.user:id,is_active', 'pricingTiers'])
            ->withCount(['reactions', 'comments', 'shares'])
            ->withSum('orderItems as sold_quantity', 'quantity')
            ->where('is_active', true);

        if ($request->has('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->has('seller')) {
            $query->whereHas('seller', fn($q) => $q->where('id', $request->seller));
        }

        if ($request->has('price_type')) {
            $query->where('price_type', $request->price_type);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%')
                    ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('seller', fn ($sellerQuery) => $sellerQuery->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('factory', fn ($factoryQuery) => $factoryQuery->where('name', 'like', '%' . $search . '%'));
            });
        }

        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        $query->orderBy($sort, $direction);

        $products = $query->paginate($request->get('per_page', 15));
        $products->getCollection()->each(fn (Product $product) => $this->attachSalesAvailability($product));

        return response()->json($products);
    }

    public function featured(): JsonResponse
    {
        $products = Product::with(['category', 'seller.user:id,is_active', 'factory.user:id,is_active', 'pricingTiers'])
            ->withCount(['reactions', 'comments', 'shares'])
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->sortByDesc(fn (Product $product) => $product->view_count + $product->reactions_count + $product->comments_count + $product->shares_count)
            ->take(10)
            ->values();
        $products->each(fn (Product $product) => $this->attachSalesAvailability($product));

        return response()->json($products);
    }

    public function bestsellers(): JsonResponse
    {
        $products = Product::with(['category', 'seller.user:id,is_active', 'factory.user:id,is_active', 'pricingTiers'])
            ->withCount(['reactions', 'comments', 'shares'])
            ->withSum('orderItems as sold_quantity', 'quantity')
            ->where('is_active', true)
            ->orderByDesc('sold_quantity')
            ->orderByDesc('view_count')
            ->limit(10)
            ->get();
        $products->each(fn (Product $product) => $this->attachSalesAvailability($product));

        return response()->json($products);
    }

    public function show(string $identifier): JsonResponse
    {
        $product = Product::with(['category', 'seller.user:id,is_active', 'factory.user:id,is_active', 'allPricingTiers'])
            ->withCount(['reactions', 'comments', 'shares'])
            ->withSum('orderItems as sold_quantity', 'quantity')
            ->where('is_active', true)
            ->when(is_numeric($identifier), fn($q) => $q->where('id', $identifier), fn($q) => $q->where('slug', $identifier))
            ->firstOrFail();

        $product->incrementViews();

        $this->attachSalesAvailability($product);

        return response()->json($product);
    }

    public function getApplicableTier(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::with('pricingTiers')->findOrFail($request->product_id);
        $quantity = $request->quantity;

        $tier = $product->getApplicableTier($quantity);

        if (!$tier) {
            $lowestTier = $product->getLowestTier();
            
            if ($lowestTier && $quantity < $lowestTier->moq) {
                return response()->json([
                    'error' => true,
                    'message' => "Minimum order quantity is {$lowestTier->moq} units for this tier",
                    'moq' => $lowestTier->moq,
                ], 400);
            }

            return response()->json([
                'error' => true,
                'message' => 'Quantity exceeds all available tiers',
            ], 400);
        }

        return response()->json([
            'tier' => $tier,
            'total_price' => $quantity * $tier->factory_price_usd,
        ]);
    }

    private function attachSalesAvailability(Product $product): void
    {
        foreach (['seller', 'factory'] as $relation) {
            $supplier = $product->getRelation($relation);
            if (!$supplier) {
                continue;
            }

            $supplier->setAttribute('sales_availability', $supplier->salesAvailability());
            $supplier->unsetRelation('user');
        }
    }
}
