<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    public function index(): JsonResponse
    {
        $currencies = Currency::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('country_name')
            ->get()
            ->map(fn (Currency $currency) => $this->serialize($currency))
            ->values();

        return response()->json($currencies);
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
            'sort_order' => $currency->sort_order,
        ];
    }
}
