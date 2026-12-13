<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\HomeContentSetting;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class HomeContentController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'offer_messages' => $this->offerMessages(),
            'hero_slides' => $this->heroSlides(),
        ]);
    }

    private function offerMessages(): array
    {
        return collect(HomeContentSetting::valueFor('offer_messages', $this->defaultOfferMessages()))
            ->map(fn (array $message, int $index) => [
                'text' => trim((string) ($message['text'] ?? '')),
                'is_active' => (bool) ($message['is_active'] ?? true),
                'sort_order' => (int) ($message['sort_order'] ?? $index + 1),
            ])
            ->filter(fn (array $message) => $message['is_active'] && $message['text'] !== '')
            ->sortBy('sort_order')
            ->values()
            ->all();
    }

    private function heroSlides(): array
    {
        $configuredSlides = collect(HomeContentSetting::valueFor('hero_slides'))
            ->map(fn (array $slide, int $index) => [
                'product_id' => (int) ($slide['product_id'] ?? 0),
                'title' => trim((string) ($slide['title'] ?? '')),
                'subtitle' => trim((string) ($slide['subtitle'] ?? '')),
                'is_active' => (bool) ($slide['is_active'] ?? true),
                'sort_order' => (int) ($slide['sort_order'] ?? $index + 1),
            ])
            ->filter(fn (array $slide) => $slide['is_active'] && $slide['product_id'] > 0)
            ->sortBy('sort_order')
            ->values();

        $products = Product::with(['category', 'seller.user:id,is_active', 'factory.user:id,is_active', 'pricingTiers'])
            ->where('is_active', true)
            ->whereIn('id', $configuredSlides->pluck('product_id')->all())
            ->get()
            ->keyBy('id');

        $slides = $configuredSlides
            ->map(function (array $slide) use ($products) {
                $product = $products->get($slide['product_id']);
                if (!$product) {
                    return null;
                }

                return $this->formatSlide($product, $slide['title'], $slide['subtitle'], $slide['sort_order']);
            })
            ->filter()
            ->values()
            ->all();

        if ($slides) {
            return $slides;
        }

        return Product::with(['category', 'seller.user:id,is_active', 'factory.user:id,is_active', 'pricingTiers'])
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('created_at')
            ->take(3)
            ->get()
            ->values()
            ->map(fn (Product $product, int $index) => $this->formatSlide($product, '', '', $index + 1))
            ->all();
    }

    private function formatSlide(Product $product, string $title, string $subtitle, int $sortOrder): array
    {
        foreach (['seller', 'factory'] as $relation) {
            $supplier = $product->getRelation($relation);
            if (!$supplier) {
                continue;
            }

            $supplier->setAttribute('sales_availability', $supplier->salesAvailability());
            $supplier->unsetRelation('user');
        }

        return [
            'product_id' => $product->id,
            'title' => $title !== '' ? $title : $product->name,
            'subtitle' => $subtitle !== '' ? $subtitle : Str::limit(strip_tags((string) $product->description), 120),
            'sort_order' => $sortOrder,
            'product' => $product,
        ];
    }

    private function defaultOfferMessages(): array
    {
        return [];
    }
}
