<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductPricingTier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['category', 'seller', 'factory', 'allPricingTiers']);

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->has('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $products = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($products);
    }

    public function store(Request $request): JsonResponse
    {
        if (is_string($request->input('order_options'))) {
            $request->merge(['order_options' => json_decode($request->input('order_options'), true) ?: []]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'factory_price' => 'nullable|numeric|min:0',
            'seller_price' => 'nullable|numeric|min:0',
            'moq' => 'nullable|integer|min:1',
            'stock' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products,sku',
            'category_id' => 'required|exists:categories,id',
            'seller_id' => 'nullable|exists:sellers,id',
            'factory_id' => 'nullable|exists:factories,id',
            'image' => 'nullable|string',
            'images' => 'nullable|array',
            'price_type' => 'in:both,factory,supplier',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_age_restricted' => 'boolean',
            'order_options' => 'nullable|array',
            'order_options.*.name' => 'required_with:order_options|string|max:80',
            'order_options.*.values' => 'required_with:order_options|array|min:1',
            'order_options.*.values.*' => 'required|string|max:80',
            'pricing_tiers' => 'nullable|array',
            'pricing_tiers.*.tier_label' => 'required|string|max:255',
            'pricing_tiers.*.min_qty' => 'required|integer|min:1',
            'pricing_tiers.*.max_qty' => 'nullable|integer|min:1',
            'pricing_tiers.*.factory_price_usd' => 'nullable|numeric|min:0',
            'pricing_tiers.*.seller_price_usd' => 'nullable|numeric|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $validated['is_featured'] ?? false;
        $validated['is_bestseller'] = $validated['is_bestseller'] ?? false;
        $validated['is_age_restricted'] = $validated['is_age_restricted'] ?? false;
        $validated['moq'] = $validated['moq'] ?? 1;
        $validated['order_options'] = $this->normalizeOrderOptions($validated['order_options'] ?? []);

        $pricingTiers = $validated['pricing_tiers'] ?? null;
        unset($validated['pricing_tiers']);

        $product = Product::create($validated);

        if ($pricingTiers) {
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

        return response()->json([
            'message' => 'Product created',
            'product' => $product->load(['category', 'seller', 'factory', 'allPricingTiers']),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with(['category', 'seller', 'factory', 'allPricingTiers'])->findOrFail($id);
        return response()->json($product);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $product = Product::findOrFail($id);

        if (is_string($request->input('pricing_tiers'))) {
            $request->merge(['pricing_tiers' => json_decode($request->input('pricing_tiers'), true) ?: []]);
        }

        if (is_string($request->input('order_options'))) {
            $request->merge(['order_options' => json_decode($request->input('order_options'), true) ?: []]);
        }

        if (is_string($request->input('existing_images'))) {
            $request->merge(['existing_images' => json_decode($request->input('existing_images'), true) ?: []]);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'factory_price' => 'nullable|numeric|min:0',
            'seller_price' => 'nullable|numeric|min:0',
            'moq' => 'nullable|integer|min:1',
            'stock' => 'sometimes|integer|min:0',
            'sku' => 'sometimes|string|unique:products,sku,' . $id,
            'category_id' => 'sometimes|exists:categories,id',
            'seller_id' => 'nullable|exists:sellers,id',
            'factory_id' => 'nullable|exists:factories,id',
            'image' => 'nullable|string',
            'images' => 'nullable|array',
            'price_type' => 'in:both,factory,supplier',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_active' => 'boolean',
            'is_age_restricted' => 'boolean',
            'order_options' => 'nullable|array',
            'order_options.*.name' => 'required_with:order_options|string|max:80',
            'order_options.*.values' => 'required_with:order_options|array|min:1',
            'order_options.*.values.*' => 'required|string|max:80',
            'hero_image' => 'nullable|image|max:8192',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|max:8192',
            'existing_images' => 'nullable|array',
            'hero_from_gallery' => 'nullable|string',
            'pricing_tiers' => 'nullable|array',
            'pricing_tiers.*.tier_label' => 'required|string|max:255',
            'pricing_tiers.*.min_qty' => 'required|integer|min:1',
            'pricing_tiers.*.max_qty' => 'nullable|integer|min:1',
            'pricing_tiers.*.factory_price_usd' => 'nullable|numeric|min:0',
            'pricing_tiers.*.seller_price_usd' => 'nullable|numeric|min:0',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        if (array_key_exists('order_options', $validated)) {
            $validated['order_options'] = $this->normalizeOrderOptions($validated['order_options'] ?? []);
        }

        $pricingTiers = $validated['pricing_tiers'] ?? null;
        unset($validated['pricing_tiers'], $validated['hero_image'], $validated['gallery_images'], $validated['existing_images'], $validated['hero_from_gallery']);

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
                $request->input('existing_images', []),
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

        if (isset($validated['factory_price']) || isset($validated['seller_price'])) {
            $factoryPrice = $validated['factory_price'] ?? $product->factory_price;
            $sellerPrice = $validated['seller_price'] ?? $product->seller_price;
            $validated['price'] = $validated['price'] ?? $sellerPrice ?? $factoryPrice ?? $product->price;
            $validated['price_type'] = $this->derivePriceType($factoryPrice, $sellerPrice);
        }

        $product->update($validated);

        if (is_array($pricingTiers)) {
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

        return response()->json([
            'message' => 'Product updated',
            'product' => $product->load(['category', 'seller', 'factory', 'allPricingTiers']),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        Product::findOrFail($id)->delete();
        return response()->json(['message' => 'Product deleted']);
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

    private function storeGallery(Request $request): array
    {
        $files = $request->file('gallery_images');

        return collect(is_array($files) ? $files : [$files])
            ->map(fn ($file) => $this->storeUpload($file, 'products'))
            ->values()
            ->all();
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
}
