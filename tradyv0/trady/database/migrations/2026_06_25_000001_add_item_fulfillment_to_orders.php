<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'fulfillment_status')) {
                $table->string('fulfillment_status', 30)->default('pending_review')->after('cut_amount');
            }
            if (!Schema::hasColumn('order_items', 'forwarded_at')) {
                $table->timestamp('forwarded_at')->nullable()->after('fulfillment_status');
            }
            if (!Schema::hasColumn('order_items', 'forwarded_by')) {
                $table->foreignId('forwarded_by')->nullable()->after('forwarded_at')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('order_items', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('forwarded_by');
            }
            if (!Schema::hasColumn('order_items', 'rejected_by')) {
                $table->foreignId('rejected_by')->nullable()->after('rejected_at')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('order_items', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('rejected_by');
            }
            if (!Schema::hasColumn('order_items', 'status_updated_at')) {
                $table->timestamp('status_updated_at')->nullable()->after('rejection_reason');
            }
        });

        Schema::table('order_tracking_events', function (Blueprint $table) {
            if (!Schema::hasColumn('order_tracking_events', 'order_item_id')) {
                $table->foreignId('order_item_id')->nullable()->after('order_id')->constrained('order_items')->nullOnDelete();
            }
        });

        if (Schema::hasTable('orders') && Schema::hasColumn('order_items', 'fulfillment_status')) {
            DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->select('order_items.id', 'orders.status')
                ->orderBy('order_items.id')
                ->chunk(100, function ($items) {
                    foreach ($items as $item) {
                        DB::table('order_items')
                            ->where('id', $item->id)
                            ->update([
                                'fulfillment_status' => match ($item->status) {
                                    'processing' => 'processing',
                                    'shipped' => 'shipped',
                                    'delivered' => 'delivered',
                                    'cancelled', 'refunded' => 'rejected',
                                    default => 'forwarded',
                                },
                                'forwarded_at' => in_array($item->status, ['pending', 'processing', 'shipped', 'delivered'], true) ? now() : null,
                                'status_updated_at' => now(),
                            ]);
                    }
                });
        }
    }

    public function down(): void
    {
        Schema::table('order_tracking_events', function (Blueprint $table) {
            if (Schema::hasColumn('order_tracking_events', 'order_item_id')) {
                $table->dropForeign(['order_item_id']);
                $table->dropColumn('order_item_id');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            foreach (['forwarded_by', 'rejected_by'] as $column) {
                if (Schema::hasColumn('order_items', $column)) {
                    $table->dropForeign([$column]);
                }
            }

            foreach (['status_updated_at', 'rejection_reason', 'rejected_by', 'rejected_at', 'forwarded_by', 'forwarded_at', 'fulfillment_status'] as $column) {
                if (Schema::hasColumn('order_items', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
