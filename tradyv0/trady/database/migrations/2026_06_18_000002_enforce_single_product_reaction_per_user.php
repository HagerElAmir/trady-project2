<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicateGroups = DB::table('product_reactions')
            ->select('product_id', 'user_id', DB::raw('MAX(id) as keep_id'))
            ->groupBy('product_id', 'user_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicateGroups as $group) {
            DB::table('product_reactions')
                ->where('product_id', $group->product_id)
                ->where('user_id', $group->user_id)
                ->where('id', '!=', $group->keep_id)
                ->delete();
        }

        Schema::table('product_reactions', function (Blueprint $table) {
            $table->unique(['product_id', 'user_id'], 'product_reactions_product_id_user_id_unique');
            $table->dropUnique('product_reactions_product_id_user_id_type_unique');
        });
    }

    public function down(): void
    {
        Schema::table('product_reactions', function (Blueprint $table) {
            $table->unique(['product_id', 'user_id', 'type'], 'product_reactions_product_id_user_id_type_unique');
            $table->dropUnique('product_reactions_product_id_user_id_unique');
        });
    }
};
