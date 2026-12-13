<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CurrencyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Currency::query();

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($builder) use ($search) {
                $builder->where('country_name', 'like', "%{$search}%")
                    ->orWhere('country_code', 'like', "%{$search}%")
                    ->orWhere('currency_code', 'like', "%{$search}%");
            });
        }

        return response()->json($query
            ->orderBy('sort_order')
            ->orderBy('country_name')
            ->get()
            ->map(fn (Currency $currency) => $this->serialize($currency))
            ->values());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatedCurrency($request);
        $currency = DB::transaction(function () use ($request, $validated) {
            if ($request->hasFile('flag_image')) {
                $validated['flag_image'] = $this->storeFlag($request->file('flag_image'));
            }

            if (!empty($validated['is_default'])) {
                $validated['is_active'] = true;
                Currency::where('is_default', true)->update(['is_default' => false]);
            }

            return Currency::create($validated);
        });

        return response()->json([
            'message' => 'Currency created',
            'currency' => $this->serialize($currency),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json($this->serialize(Currency::findOrFail($id)));
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $currency = Currency::findOrFail($id);
        $validated = $this->validatedCurrency($request, $currency);

        if ($currency->is_default && array_key_exists('is_active', $validated) && !$validated['is_active']) {
            return response()->json(['message' => 'The default currency must stay active.'], 422);
        }

        if ($currency->is_default && array_key_exists('is_default', $validated) && !$validated['is_default']) {
            return response()->json(['message' => 'Choose another default currency before removing this default.'], 422);
        }

        DB::transaction(function () use ($request, $currency, $validated) {
            if ($request->hasFile('flag_image')) {
                $validated['flag_image'] = $this->storeFlag($request->file('flag_image'));
            }

            if (!empty($validated['is_default'])) {
                $validated['is_active'] = true;
                Currency::where('id', '!=', $currency->id)->update(['is_default' => false]);
            }

            $currency->update($validated);
        });

        return response()->json([
            'message' => 'Currency updated',
            'currency' => $this->serialize($currency->fresh()),
        ]);
    }

    private function validatedCurrency(Request $request, ?Currency $currency = null): array
    {
        $creating = !$currency;

        $validated = $request->validate([
            'country_name' => [$creating ? 'required' : 'sometimes', 'string', 'max:255'],
            'country_code' => [
                $creating ? 'required' : 'sometimes',
                'string',
                'max:16',
                'alpha_dash',
                Rule::unique('currencies', 'country_code')->ignore($currency?->id),
            ],
            'currency_code' => [$creating ? 'required' : 'sometimes', 'string', 'max:16'],
            'usd_rate' => [$creating ? 'required' : 'sometimes', 'numeric', 'min:0'],
            'decimal_places' => ['nullable', 'integer', 'min:0', 'max:4'],
            'flag_image' => ['nullable', 'image', 'max:4096'],
            'is_usd_only' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        unset($validated['flag_image']);

        if (isset($validated['country_code'])) {
            $validated['country_code'] = Str::lower($validated['country_code']);
        }

        if (isset($validated['currency_code'])) {
            $validated['currency_code'] = Str::upper($validated['currency_code']);
        }

        $validated['decimal_places'] = (int) ($validated['decimal_places'] ?? $currency?->decimal_places ?? 2);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? $currency?->sort_order ?? 0);
        $validated['is_usd_only'] = (bool) ($validated['is_usd_only'] ?? $currency?->is_usd_only ?? false);
        $validated['is_default'] = (bool) ($validated['is_default'] ?? $currency?->is_default ?? false);
        $validated['is_active'] = (bool) ($validated['is_active'] ?? $currency?->is_active ?? true);

        return $validated;
    }

    private function storeFlag($file): string
    {
        $path = $file->store('currencies', 'public');

        return '/storage/' . ltrim($path, '/');
    }

    private function serialize(Currency $currency): array
    {
        return [
            'id' => $currency->id,
            'country_name' => $currency->country_name,
            'country_code' => $currency->country_code,
            'currency_code' => $currency->currency_code,
            'usd_rate' => (float) $currency->usd_rate,
            'decimal_places' => $currency->decimal_places,
            'flag_image' => $currency->flag_image,
            'is_usd_only' => $currency->is_usd_only,
            'is_default' => $currency->is_default,
            'is_active' => $currency->is_active,
            'sort_order' => $currency->sort_order,
            'created_at' => $currency->created_at,
            'updated_at' => $currency->updated_at,
        ];
    }
}
