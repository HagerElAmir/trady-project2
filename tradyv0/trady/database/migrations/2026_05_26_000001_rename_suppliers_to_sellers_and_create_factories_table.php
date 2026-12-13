<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('suppliers') && !Schema::hasTable('sellers')) {
            Schema::rename('suppliers', 'sellers');
        }

        if (Schema::hasTable('sellers')) {
            Schema::table('sellers', function (Blueprint $table) {
                if (!Schema::hasColumn('sellers', 'cut_percentage')) {
                    $table->decimal('cut_percentage', 5, 2)->default(0)->after('is_active');
                }
                if (!Schema::hasColumn('sellers', 'bank_name')) {
                    $table->string('bank_name')->nullable()->after('cut_percentage');
                }
                if (!Schema::hasColumn('sellers', 'online_payments')) {
                    $table->string('online_payments', 30)->nullable()->after('phone');
                }
                if (!Schema::hasColumn('sellers', 'bank_account')) {
                    $table->string('bank_account')->nullable()->after('bank_name');
                }
                if (!Schema::hasColumn('sellers', 'bank_iban')) {
                    $table->string('bank_iban')->nullable()->after('bank_account');
                }
            });

            if (Schema::hasColumn('sellers', 'type')) {
                Schema::table('sellers', function (Blueprint $table) {
                    $table->dropColumn('type');
                });
            }
        }

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'supplier_price') && !Schema::hasColumn('products', 'seller_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->renameColumn('supplier_price', 'seller_price');
            });
        }

        if (Schema::hasTable('product_pricing_tiers') && Schema::hasColumn('product_pricing_tiers', 'supplier_price_usd') && !Schema::hasColumn('product_pricing_tiers', 'seller_price_usd')) {
            Schema::table('product_pricing_tiers', function (Blueprint $table) {
                $table->renameColumn('supplier_price_usd', 'seller_price_usd');
            });
        }

        if (Schema::hasTable('sellers') && Schema::hasTable('products') && Schema::hasColumn('products', 'supplier_id')) {
            Schema::table('products', function (Blueprint $table) {
                try {
                    $table->dropForeign(['supplier_id']);
                } catch (Throwable) {
                    //
                }
            });

            Schema::table('products', function (Blueprint $table) {
                $table->renameColumn('supplier_id', 'seller_id');
            });

            Schema::table('products', function (Blueprint $table) {
                $table->foreign('seller_id')->references('id')->on('sellers')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('factories')) {
            Schema::create('factories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('phone')->nullable();
                $table->string('online_payment', 30)->nullable();
                $table->text('address')->nullable();
                $table->string('logo')->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_verified')->default(false);
                $table->boolean('is_active')->default(true);
                $table->decimal('cut_percentage', 5, 2)->default(0);
                $table->string('bank_name')->nullable();
                $table->string('bank_account')->nullable();
                $table->string('bank_iban')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('factories');

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'seller_id')) {
            Schema::table('products', function (Blueprint $table) {
                try {
                    $table->dropForeign(['seller_id']);
                } catch (Throwable) {
                    //
                }
            });

            Schema::table('products', function (Blueprint $table) {
                $table->renameColumn('seller_id', 'supplier_id');
            });

            if (Schema::hasTable('suppliers')) {
                Schema::table('products', function (Blueprint $table) {
                    $table->foreign('supplier_id')->references('id')->on('suppliers')->nullOnDelete();
                });
            }
        }

        if (Schema::hasTable('product_pricing_tiers') && Schema::hasColumn('product_pricing_tiers', 'seller_price_usd') && !Schema::hasColumn('product_pricing_tiers', 'supplier_price_usd')) {
            Schema::table('product_pricing_tiers', function (Blueprint $table) {
                $table->renameColumn('seller_price_usd', 'supplier_price_usd');
            });
        }

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'seller_price') && !Schema::hasColumn('products', 'supplier_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->renameColumn('seller_price', 'supplier_price');
            });
        }

        if (Schema::hasTable('sellers')) {
            Schema::table('sellers', function (Blueprint $table) {
                foreach (['bank_iban', 'bank_account', 'bank_name'] as $column) {
                    if (Schema::hasColumn('sellers', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('sellers') && !Schema::hasTable('suppliers')) {
            Schema::rename('sellers', 'suppliers');
        }
    }
};
