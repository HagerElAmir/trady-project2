<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('message_threads', function (Blueprint $table) {
            $table->uuid('special_order_submission_key')->nullable();
            $table->unique(['customer_id', 'special_order_submission_key'], 'message_threads_customer_submission_unique');
        });
    }

    public function down(): void
    {
        Schema::table('message_threads', function (Blueprint $table) {
            $table->dropUnique('message_threads_customer_submission_unique');
            $table->dropColumn('special_order_submission_key');
        });
    }
};
