<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('factories') && !Schema::hasColumn('factories', 'online_payment')) {
            Schema::table('factories', function (Blueprint $table) {
                $table->string('online_payment', 30)->nullable()->after('phone');
            });
        }

        if (Schema::hasTable('sellers') && !Schema::hasColumn('sellers', 'online_payments')) {
            Schema::table('sellers', function (Blueprint $table) {
                $table->string('online_payments', 30)->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('factories') && Schema::hasColumn('factories', 'online_payment')) {
            Schema::table('factories', function (Blueprint $table) {
                $table->dropColumn('online_payment');
            });
        }

        if (Schema::hasTable('sellers') && Schema::hasColumn('sellers', 'online_payments')) {
            Schema::table('sellers', function (Blueprint $table) {
                $table->dropColumn('online_payments');
            });
        }
    }
};
