<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'commission_vendor_type')) {
                $table->string('commission_vendor_type', 20)->nullable()->after('price_type');
            }
            if (!Schema::hasColumn('order_items', 'commission_vendor_id')) {
                $table->unsignedBigInteger('commission_vendor_id')->nullable()->after('commission_vendor_type');
            }
            if (!Schema::hasColumn('order_items', 'cut_percentage')) {
                $table->decimal('cut_percentage', 5, 2)->default(0)->after('commission_vendor_id');
            }
            if (!Schema::hasColumn('order_items', 'cut_amount')) {
                $table->decimal('cut_amount', 10, 2)->default(0)->after('cut_percentage');
            }
        });

        if (Schema::hasColumn('order_items', 'commission_vendor_type')) {
            DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->leftJoin('sellers', 'products.seller_id', '=', 'sellers.id')
                ->leftJoin('factories', 'products.factory_id', '=', 'factories.id')
                ->select([
                    'order_items.id',
                    'order_items.total',
                    'order_items.price_type',
                    'products.seller_id',
                    'products.factory_id',
                    'sellers.cut_percentage as seller_cut',
                    'factories.cut_percentage as factory_cut',
                ])
                ->orderBy('order_items.id')
                ->chunk(100, function ($items) {
                    foreach ($items as $item) {
                        $isFactory = $item->price_type === 'factory';
                        $vendorType = $isFactory ? 'factory' : 'seller';
                        $vendorId = $isFactory ? $item->factory_id : $item->seller_id;
                        $cutPercentage = (float) ($isFactory ? $item->factory_cut : $item->seller_cut);

                        DB::table('order_items')
                            ->where('id', $item->id)
                            ->update([
                                'commission_vendor_type' => $vendorId ? $vendorType : null,
                                'commission_vendor_id' => $vendorId,
                                'cut_percentage' => $cutPercentage,
                                'cut_amount' => round(((float) $item->total) * ($cutPercentage / 100), 2),
                            ]);
                    }
                });
        }
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            foreach (['cut_amount', 'cut_percentage', 'commission_vendor_id', 'commission_vendor_type'] as $column) {
                if (Schema::hasColumn('order_items', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
