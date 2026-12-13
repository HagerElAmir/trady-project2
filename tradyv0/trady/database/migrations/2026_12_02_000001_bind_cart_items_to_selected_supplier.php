<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('carts')) {
            return;
        }

        if (!Schema::hasColumn('carts', 'supplier_id')) {
            Schema::table('carts', function (Blueprint $table) {
                $table->unsignedBigInteger('supplier_id')->nullable()->after('price_type');
            });
        }

        // A buyer can hold the Factory and Store offer for the same product as
        // separate cart lines. Keep the legacy rows intact while narrowing the
        // uniqueness rule to the selected offer type.
        Schema::table('carts', function (Blueprint $table) {
            $table->dropUnique('carts_user_id_product_id_unique');
            $table->unique(['user_id', 'product_id', 'price_type'], 'carts_user_product_price_type_unique');
        });

        DB::table('carts')
            ->join('products', 'products.id', '=', 'carts.product_id')
            ->whereNull('carts.supplier_id')
            ->where('carts.price_type', 'factory')
            ->whereNotNull('products.factory_id')
            ->select(['carts.id', 'products.factory_id'])
            ->orderBy('carts.id')
            ->chunkById(200, function ($items) {
                foreach ($items as $item) {
                    DB::table('carts')->where('id', $item->id)->whereNull('supplier_id')->update(['supplier_id' => $item->factory_id]);
                }
            }, 'carts.id');

        DB::table('carts')
            ->join('products', 'products.id', '=', 'carts.product_id')
            ->whereNull('carts.supplier_id')
            ->where('carts.price_type', 'supplier')
            ->whereNotNull('products.seller_id')
            ->select(['carts.id', 'products.seller_id'])
            ->orderBy('carts.id')
            ->chunkById(200, function ($items) {
                foreach ($items as $item) {
                    DB::table('carts')->where('id', $item->id)->whereNull('supplier_id')->update(['supplier_id' => $item->seller_id]);
                }
            }, 'carts.id');
    }

    public function down(): void
    {
        if (!Schema::hasTable('carts')) {
            return;
        }

        $hasMultipleOffersForProduct = DB::table('carts')
            ->select('user_id', 'product_id')
            ->groupBy('user_id', 'product_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasMultipleOffersForProduct) {
            throw new RuntimeException('Cart items contain multiple supplier offers for the same product; refusing to restore the older uniqueness constraint.');
        }

        Schema::table('carts', function (Blueprint $table) {
            $table->dropUnique('carts_user_product_price_type_unique');
            $table->unique(['user_id', 'product_id'], 'carts_user_id_product_id_unique');
        });

        if (Schema::hasColumn('carts', 'supplier_id')) {
            Schema::table('carts', function (Blueprint $table) {
                $table->dropColumn('supplier_id');
            });
        }
    }
};
