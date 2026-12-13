<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('actor_type', 30)->default('system');
            $table->string('event_type', 40);
            $table->string('status', 30)->nullable();
            $table->string('payment_status', 30)->nullable();
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('location_label')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at')->nullable()->index();
            $table->timestamps();

            $table->index(['order_id', 'occurred_at']);
            $table->index(['event_type', 'status']);
        });

        $this->backfillExistingOrders();
    }

    public function down(): void
    {
        Schema::dropIfExists('order_tracking_events');
    }

    private function backfillExistingOrders(): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }

        DB::table('orders')
            ->orderBy('id')
            ->chunkById(100, function ($orders) {
                foreach ($orders as $order) {
                    $createdAt = $order->created_at ?? now();
                    $updatedAt = $order->updated_at ?? $createdAt;

                    DB::table('order_tracking_events')->insert([
                        'order_id' => $order->id,
                        'user_id' => $order->user_id,
                        'actor_type' => 'system',
                        'event_type' => 'order_created',
                        'status' => 'pending',
                        'payment_status' => null,
                        'title' => 'Order placed',
                        'message' => 'Your order was received and is waiting for confirmation.',
                        'location_label' => $order->shipping_city ?? null,
                        'metadata' => null,
                        'occurred_at' => $createdAt,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);

                    if ($order->status !== 'pending') {
                        $occurredAt = match ($order->status) {
                            'shipped' => $order->shipped_at ?? $updatedAt,
                            'delivered' => $order->delivered_at ?? $updatedAt,
                            default => $updatedAt,
                        };

                        DB::table('order_tracking_events')->insert([
                            'order_id' => $order->id,
                            'user_id' => null,
                            'actor_type' => 'system',
                            'event_type' => 'status_changed',
                            'status' => $order->status,
                            'payment_status' => null,
                            'title' => $this->statusTitle($order->status),
                            'message' => $this->statusMessage($order->status),
                            'location_label' => $order->shipping_city ?? null,
                            'metadata' => null,
                            'occurred_at' => $occurredAt,
                            'created_at' => $occurredAt,
                            'updated_at' => $occurredAt,
                        ]);
                    }
                }
            });
    }

    private function statusTitle(string $status): string
    {
        return [
            'processing' => 'Order is being prepared',
            'shipped' => 'Order shipped',
            'delivered' => 'Order delivered',
            'cancelled' => 'Order cancelled',
            'refunded' => 'Order refunded',
        ][$status] ?? 'Order updated';
    }

    private function statusMessage(string $status): string
    {
        return [
            'processing' => 'Your order is now being prepared.',
            'shipped' => 'Your order has left fulfillment and is on the way.',
            'delivered' => 'Your order has been marked as delivered.',
            'cancelled' => 'Your order has been cancelled.',
            'refunded' => 'Your order has been refunded.',
        ][$status] ?? 'Your order status changed.';
    }
};
