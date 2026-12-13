<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_content_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        DB::table('home_content_settings')->insert([
            [
                'key' => 'offer_messages',
                'value' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'hero_slides',
                'value' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('categories')->updateOrInsert(
            ['slug' => 'other'],
            [
                'name' => 'أخرى',
                'icon' => 'more-horizontal',
                'description' => 'Other categories',
                'parent_id' => null,
                'is_active' => true,
                'sort_order' => 999,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('home_content_settings');
    }
};
