<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('withdrawal_requests', function (Blueprint $table) {
            $table->string('source', 30)->default('vendor_request')->after('status');
            $table->foreignId('created_by')->nullable()->after('vendor_id')->constrained('users')->nullOnDelete();
            $table->index(['source', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('withdrawal_requests', function (Blueprint $table) {
            $table->dropIndex(['source', 'status']);
            $table->dropConstrainedForeignId('created_by');
            $table->dropColumn('source');
        });
    }
};
