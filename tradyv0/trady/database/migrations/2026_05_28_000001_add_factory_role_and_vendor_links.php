
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add the factory role without using MySQL-specific SQL.
        // SQLite stores enum values as strings and does not need ALTER MODIFY.
        if (Schema::hasTable('users')) {
            DB::table('users')
                ->where('role', 'factory')
                ->update(['role' => 'seller']);
        }

        if (Schema::hasTable('sellers') && !Schema::hasColumn('sellers', 'user_id')) {
            Schema::table('sellers', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->unique('user_id');
            });
        }

        if (Schema::hasTable('factories') && !Schema::hasColumn('factories', 'user_id')) {
            Schema::table('factories', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->unique('user_id');
            });
        }

        if (Schema::hasTable('products') && Schema::hasTable('factories') && !Schema::hasColumn('products', 'factory_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->foreignId('factory_id')->nullable()->constrained('factories')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'factory_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropConstrainedForeignId('factory_id');
            });
        }

        foreach (['factories', 'sellers'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'user_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->dropUnique($tableName . '_user_id_unique');
                    $table->dropConstrainedForeignId('user_id');
                });
            }
        }

        if (Schema::hasTable('users')) {
            DB::table('users')->where('role', 'factory')->update(['role' => 'seller']);
        }
    }
};
