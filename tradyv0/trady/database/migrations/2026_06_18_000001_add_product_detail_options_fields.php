<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'order_options')) {
                $table->json('order_options')->nullable()->after('images');
            }

            if (!Schema::hasColumn('products', 'is_age_restricted')) {
                $table->boolean('is_age_restricted')->default(false)->after('is_active');
            }
        });

        Schema::table('carts', function (Blueprint $table) {
            if (!Schema::hasColumn('carts', 'selected_options')) {
                $table->json('selected_options')->nullable()->after('price_type');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'selected_options')) {
                $table->json('selected_options')->nullable()->after('price_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'selected_options')) {
                $table->dropColumn('selected_options');
            }
        });

        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'selected_options')) {
                $table->dropColumn('selected_options');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            foreach (['is_age_restricted', 'order_options'] as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
