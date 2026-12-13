<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeContentSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeContentController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'offer_messages' => HomeContentSetting::valueFor('offer_messages', []),
            'hero_slides' => HomeContentSetting::valueFor('hero_slides', []),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'offer_messages' => 'nullable|array',
            'offer_messages.*.text' => 'nullable|string|max:160',
            'offer_messages.*.is_active' => 'nullable|boolean',
            'offer_messages.*.sort_order' => 'nullable|integer|min:1',
            'hero_slides' => 'nullable|array',
            'hero_slides.*.product_id' => 'required_with:hero_slides|exists:products,id',
            'hero_slides.*.title' => 'nullable|string|max:120',
            'hero_slides.*.subtitle' => 'nullable|string|max:220',
            'hero_slides.*.is_active' => 'nullable|boolean',
            'hero_slides.*.sort_order' => 'nullable|integer|min:1',
        ]);

        $offerMessages = collect($validated['offer_messages'] ?? [])
            ->map(fn (array $message, int $index) => [
                'text' => trim((string) ($message['text'] ?? '')),
                'is_active' => (bool) ($message['is_active'] ?? true),
                'sort_order' => (int) ($message['sort_order'] ?? $index + 1),
            ])
            ->filter(fn (array $message) => $message['text'] !== '')
            ->sortBy('sort_order')
            ->values()
            ->map(function (array $message, int $index) {
                $message['sort_order'] = $index + 1;

                return $message;
            })
            ->all();

        $heroSlides = collect($validated['hero_slides'] ?? [])
            ->map(fn (array $slide, int $index) => [
                'product_id' => (int) $slide['product_id'],
                'title' => trim((string) ($slide['title'] ?? '')),
                'subtitle' => trim((string) ($slide['subtitle'] ?? '')),
                'is_active' => (bool) ($slide['is_active'] ?? true),
                'sort_order' => (int) ($slide['sort_order'] ?? $index + 1),
            ])
            ->sortBy('sort_order')
            ->values()
            ->map(function (array $slide, int $index) {
                $slide['sort_order'] = $index + 1;

                return $slide;
            })
            ->all();

        HomeContentSetting::setValue('offer_messages', $offerMessages);
        HomeContentSetting::setValue('hero_slides', $heroSlides);

        return $this->show();
    }
}
