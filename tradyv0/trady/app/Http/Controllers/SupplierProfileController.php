<?php

namespace App\Http\Controllers;

use App\Models\Factory;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Contracts\View\View;

class SupplierProfileController extends Controller
{
    public function factory(string $id): View
    {
        if (str_starts_with($id, 'demo-factory-')) {
            abort_unless(app()->environment('local') && preg_match('/^demo-factory-[a-z0-9-]+$/', $id), 404);

            return $this->demoProfile('factory', $id);
        }

        abort_unless(ctype_digit($id), 404);
        $factory = Factory::query()->with('user:id,is_active')->findOrFail((int) $id);
        $products = Product::query()
            ->where('factory_id', $factory->id)
            ->where('is_active', true)
            ->with(['category', 'seller.user:id,is_active', 'factory.user:id,is_active', 'pricingTiers'])
            ->orderBy('name')
            ->get();

        $factory->setAttribute('sales_availability', $factory->salesAvailability());
        $factory->unsetRelation('user');
        $this->attachSalesAvailability($products);

        return view('suppliers.profile', [
            'profileKind' => 'factory',
            'supplier' => $factory,
            'products' => $products,
            'demoId' => null,
        ]);
    }

    public function store(string $id): View
    {
        if (str_starts_with($id, 'demo-seller-')) {
            abort_unless(app()->environment('local') && preg_match('/^demo-seller-[a-z0-9-]+$/', $id), 404);

            return $this->demoProfile('store', $id);
        }

        abort_unless(ctype_digit($id), 404);
        $seller = Seller::query()->with('user:id,is_active')->findOrFail((int) $id);
        $products = Product::query()
            ->where('seller_id', $seller->id)
            ->where('is_active', true)
            ->with(['category', 'seller.user:id,is_active', 'factory.user:id,is_active', 'pricingTiers'])
            ->orderBy('name')
            ->get();

        $seller->setAttribute('sales_availability', $seller->salesAvailability());
        $seller->unsetRelation('user');
        $this->attachSalesAvailability($products);

        return view('suppliers.profile', [
            'profileKind' => 'store',
            'supplier' => $seller,
            'products' => $products,
            'demoId' => null,
        ]);
    }

    private function demoProfile(string $profileKind, string $demoId): View
    {
        return view('suppliers.profile', [
            'profileKind' => $profileKind,
            'supplier' => null,
            'products' => collect(),
            'demoId' => $demoId,
        ]);
    }

    private function attachSalesAvailability($products): void
    {
        foreach ($products as $product) {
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
}
