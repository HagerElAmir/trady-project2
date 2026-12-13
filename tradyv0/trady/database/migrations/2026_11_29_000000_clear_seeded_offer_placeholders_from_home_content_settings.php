<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $seededPlaceholders = [
            ['text' => 'Buy 2 for 50% off now', 'is_active' => true, 'sort_order' => 1],
            ['text' => 'Get 10 points free with every order', 'is_active' => true, 'sort_order' => 2],
            ['text' => 'Free delivery this weekend', 'is_active' => true, 'sort_order' => 3],
            ['text' => 'New: Daily recharge card available', 'is_active' => true, 'sort_order' => 4],
        ];

        $setting = DB::table('home_content_settings')->where('key', 'offer_messages')->first();
        if (!$setting || json_decode((string) $setting->value, true) !== $seededPlaceholders) {
            return;
        }

        DB::table('home_content_settings')
            ->where('key', 'offer_messages')
            ->update(['value' => json_encode([]), 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Do not restore placeholder promotions that may be mistaken for live offers.
    }
};
