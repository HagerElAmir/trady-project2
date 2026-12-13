<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('suppliers') || Schema::hasColumn('suppliers', 'cut_percentage')) {
            return;
        }

        Schema::table('suppliers', function (Blueprint $table) {
            $table->decimal('cut_percentage', 5, 2)->default(0)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('suppliers') || !Schema::hasColumn('suppliers', 'cut_percentage')) {
            return;
        }

        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('cut_percentage');
        });
    }
};
