<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicates = DB::table('product_shares')
            ->select('product_id', 'user_id', DB::raw('MAX(id) as keep_id'))
            ->whereNotNull('user_id')
            ->groupBy('product_id', 'user_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            DB::table('product_shares')
                ->where('product_id', $duplicate->product_id)
                ->where('user_id', $duplicate->user_id)
                ->where('id', '!=', $duplicate->keep_id)
                ->delete();
        }

        DB::table('product_shares')->whereNull('user_id')->delete();

        Schema::table('product_shares', function (Blueprint $table) {
            $table->unique(['product_id', 'user_id'], 'product_shares_product_id_user_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('product_shares', function (Blueprint $table) {
            $table->dropUnique('product_shares_product_id_user_id_unique');
        });
    }
};
