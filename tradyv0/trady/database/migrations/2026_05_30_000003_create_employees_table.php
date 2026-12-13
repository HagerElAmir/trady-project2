<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite cannot ALTER a column to a MySQL ENUM. Converting the role
        // column to a string removes the old SQLite enum CHECK constraint and
        // allows every application role (customer, admin, seller, factory,
        // employee). Laravel rebuilds the table safely for SQLite here.
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('customer')->change();
            });
        }

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->unique();
            $table->json('permissions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');

        // Preserve user accounts if the employee profile table is rolled back.
        // Keep the role column as a string so factory and employee remain
        // representable by the application and the earlier factory migration.
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            DB::table('users')
                ->where('role', 'employee')
                ->update(['role' => 'admin']);
        }
    }
};
