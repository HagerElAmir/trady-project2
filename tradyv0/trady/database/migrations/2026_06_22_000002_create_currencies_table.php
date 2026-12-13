<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('country_name');
            $table->string('country_code', 16)->unique();
            $table->string('currency_code', 16);
            $table->decimal('usd_rate', 12, 4)->default(1);
            $table->unsignedTinyInteger('decimal_places')->default(2);
            $table->string('flag_image')->nullable();
            $table->boolean('is_usd_only')->default(false);
            $table->boolean('is_default')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });

        DB::table('currencies')->insert([
            [
                'country_name' => 'Egypt',
                'country_code' => 'eg',
                'currency_code' => 'EGP',
                'usd_rate' => 50,
                'decimal_places' => 0,
                'flag_image' => 'https://img.icons8.com/color/48/egypt-circular.png',
                'is_usd_only' => false,
                'is_default' => true,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'Saudi Arabia',
                'country_code' => 'sa',
                'currency_code' => 'SAR',
                'usd_rate' => 3.75,
                'decimal_places' => 2,
                'flag_image' => 'https://img.icons8.com/color/48/saudi-arabia-circular.png',
                'is_usd_only' => false,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'China',
                'country_code' => 'cn',
                'currency_code' => 'CNY',
                'usd_rate' => 6.77,
                'decimal_places' => 2,
                'flag_image' => 'https://img.icons8.com/color/48/china-circular.png',
                'is_usd_only' => false,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'United States',
                'country_code' => 'us',
                'currency_code' => 'USD',
                'usd_rate' => 1,
                'decimal_places' => 2,
                'flag_image' => 'https://img.icons8.com/color/48/usa-circular.png',
                'is_usd_only' => true,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'United Arab Emirates',
                'country_code' => 'ae',
                'currency_code' => 'AED',
                'usd_rate' => 3.67,
                'decimal_places' => 2,
                'flag_image' => 'https://img.icons8.com/color/48/united-arab-emirates-circular.png',
                'is_usd_only' => false,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
