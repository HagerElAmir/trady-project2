<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTrackingEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderTrackingService
{
    public const STATUSES = ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'];
    public const PAYMENT_STATUSES = ['pending', 'paid', 'failed', 'refunded'];
    public const ITEM_REVIEW_STATUS = 'pending_review';
    public const ITEM_FORWARDED_STATUS = 'forwarded';
    public const ITEM_REJECTED_STATUS = 'rejected';
    public const ITEM_ACTIVE_STATUSES = ['forwarded', 'processing', 'shipped', 'delivered'];

    private const STATUS_STEP = [
        'pending' => 0,
        'processing' => 1,
        'shipped' => 2,
        'delivered' => 3,
        'cancelled' => 99,
        'refunded' => 100,
    ];

    private const ACTIVE_FLOW = ['pending', 'processing', 'shipped', 'delivered'];
    private const VENDOR_STATUSES = ['processing', 'shipped', 'delivered'];
    private const TERMINAL_STATUSES = ['delivered', 'cancelled', 'refunded'];

    public function recordOrderCreated(Order $order, ?User $actor = null): OrderTrackingEvent
    {
        return $this->createEvent($order, [
            'user_id' => $actor?->id ?? $order->user_id,
            'actor_type' => $this->actorType($actor) ?? 'customer',
            'event_type' => 'order_created',
            'status' => 'pending',
            'title' => 'Order placed',
            'message' => 'Your order was received and is waiting for confirmation.',
            'location_label' => $order->shipping_city,
            'occurred_at' => $order->created_at ?? now(),
        ]);
    }

    public function forwardItem(Order $order, OrderItem $item, ?User $actor, array $options = []): OrderItem
    {
        $this->assertItemBelongsToOrder($order, $item);
        $this->assertItemHasVendor($item);

        if (($item->fulfillment_status ?? self::ITEM_REVIEW_STATUS) !== self::ITEM_REVIEW_STATUS) {
            throw ValidationException::withMessages([
                'item' => 'Only items waiting for admin review can be forwarded.',
            ]);
        }

        return DB::transaction(function () use ($order, $item, $actor, $options) {
            $item->update([
                'fulfillment_status' => self::ITEM_FORWARDED_STATUS,
                'forwarded_at' => now(),
                'forwarded_by' => $actor?->id,
                'status_updated_at' => now(),
            ]);
            $item->refresh();

            $this->syncOrderStatusFromItems($order->fresh(['items']));

            $event = $this->createEvent($order->fresh(), [
                'order_item_id' => $item->id,
                'user_id' => $actor?->id,
                'actor_type' => $this->actorType($actor) ?? 'admin',
                'event_type' => 'item_forwarded',
                'status' => 'pending',
                'title' => 'Item forwarded to seller',
                'message' => $options['message'] ?? "{$item->product_name} was accepted and forwarded to {$this->itemVendorName($item)}.",
                'location_label' => $options['location_label'] ?? $order->shipping_city,
                'metadata' => $this->itemEventMetadata($item),
                'occurred_at' => now(),
            ]);

            $this->notifyCustomer($order->fresh(), $event);
            $this->notifyVendor($item->fresh(['product.seller.user', 'product.factory.user']), $order, 'New order item forwarded', "{$item->product_name} is ready for fulfillment.");

            return $item->fresh(['product']);
        });
    }

    public function rejectItem(Order $order, OrderItem $item, ?User $actor, string $reason): OrderItem
    {
        $this->assertItemBelongsToOrder($order, $item);

        if (($item->fulfillment_status ?? self::ITEM_REVIEW_STATUS) !== self::ITEM_REVIEW_STATUS) {
            throw ValidationException::withMessages([
                'item' => 'Only items waiting for admin review can be rejected.',
            ]);
        }

        return DB::transaction(function () use ($order, $item, $actor, $reason) {
            $itemTotal = (float) $item->total;

            $item->update([
                'fulfillment_status' => self::ITEM_REJECTED_STATUS,
                'total' => 0,
                'cut_amount' => 0,
                'rejected_at' => now(),
                'rejected_by' => $actor?->id,
                'rejection_reason' => $reason,
                'status_updated_at' => now(),
            ]);
            $item->refresh();

            if ($item->product_id) {
                DB::table('products')
                    ->where('id', $item->product_id)
                    ->increment('stock', (int) $item->quantity);
            }

            $this->recalculateOrderTotals($order->fresh(['items']));
            $this->syncOrderStatusFromItems($order->fresh(['items']));

            $event = $this->createEvent($order->fresh(), [
                'order_item_id' => $item->id,
                'user_id' => $actor?->id,
                'actor_type' => $this->actorType($actor) ?? 'admin',
                'event_type' => 'item_rejected',
                'status' => 'cancelled',
                'title' => 'Item rejected and removed from bill',
                'message' => "{$item->product_name} was rejected and removed from your bill. Reason: {$reason}",
                'location_label' => $order->shipping_city,
                'metadata' => [
                    ...$this->itemEventMetadata($item),
                    'removed_total' => round($itemTotal, 2),
                    'rejection_reason' => $reason,
                ],
                'occurred_at' => now(),
            ]);

            $this->notifyCustomer($order->fresh(), $event);

            return $item->fresh(['product']);
        });
    }

    public function updateItemStatus(Order $order, OrderItem $item, string $status, ?User $actor, array $options = []): OrderItem
    {
        $this->assertItemBelongsToOrder($order, $item);

        $status = strtolower($status);
        if (!in_array($status, self::VENDOR_STATUSES, true)) {
            throw ValidationException::withMessages([
                'status' => 'Invalid item status.',
            ]);
        }

        if (!in_array($status, $this->vendorNextItemStatuses($item->fulfillment_status ?? self::ITEM_REVIEW_STATUS), true)) {
            throw ValidationException::withMessages([
                'status' => 'This item status transition is not allowed.',
            ]);
        }

        return DB::transaction(function () use ($order, $item, $status, $actor, $options) {
            $item->update([
                'fulfillment_status' => $status,
                'status_updated_at' => now(),
            ]);
            $item->refresh();

            $this->syncOrderStatusFromItems($order->fresh(['items']));
            $freshOrder = $order->fresh();

            $event = $this->createEvent($freshOrder, [
                'order_item_id' => $item->id,
                'user_id' => $actor?->id,
                'actor_type' => $this->actorType($actor) ?? 'seller',
                'event_type' => 'item_status_changed',
                'status' => $this->orderStatusForItemStatus($status),
                'title' => $this->itemStatusTitle($status),
                'message' => ($options['message'] ?? null) ?: $this->itemStatusMessage($item, $status),
                'location_label' => $options['location_label'] ?? $order->shipping_city,
                'metadata' => $this->itemEventMetadata($item),
                'occurred_at' => now(),
            ]);

            $this->notifyCustomer($freshOrder, $event);

            return $item->fresh(['product']);
        });
    }

    public function updateStatus(Order $order, string $status, ?User $actor, array $options = []): Order
    {
        $actorType = $this->actorType($actor) ?? 'system';
        $status = strtolower($status);
        $currentStatus = $order->status;

        if ($currentStatus === $status) {
            return $order->fresh(['user', 'items.product', 'trackingEvents']);
        }

        $this->assertValidStatus($status);
        $this->assertTransitionAllowed($currentStatus, $status, $actorType, $options);

        return DB::transaction(function () use ($order, $status, $actor, $actorType, $options) {
            $updates = ['status' => $status];

            if ($status === 'shipped' && !$order->shipped_at) {
                $updates['shipped_at'] = now();
            }

            if ($status === 'delivered' && !$order->delivered_at) {
                $updates['delivered_at'] = now();
            }

            $order->update($updates);

            $metadata = [];
            if (!empty($options['override'])) {
                $metadata['override'] = true;
                $metadata['override_reason'] = $options['override_reason'] ?? null;
            }

            $event = $this->createEvent($order->fresh(), [
                'user_id' => $actor?->id,
                'actor_type' => $actorType,
                'event_type' => 'status_changed',
                'status' => $status,
                'title' => $this->statusTitle($status),
                'message' => $options['message'] ?? $this->statusMessage($status),
                'location_label' => $options['location_label'] ?? $order->shipping_city,
                'metadata' => array_filter($metadata, fn ($value) => $value !== null),
                'occurred_at' => now(),
            ]);

            $this->notifyCustomer($order->fresh(), $event);

            return $order->fresh(['user', 'items.product', 'trackingEvents']);
        });
    }

    public function updatePaymentStatus(Order $order, string $paymentStatus, ?User $actor, array $options = []): Order
    {
        $paymentStatus = strtolower($paymentStatus);

        if (!in_array($paymentStatus, self::PAYMENT_STATUSES, true)) {
            throw ValidationException::withMessages([
                'payment_status' => 'Invalid payment status.',
            ]);
        }

        if ($order->payment_status === $paymentStatus) {
            return $order->fresh(['user', 'items.product', 'trackingEvents']);
        }

        return DB::transaction(function () use ($order, $paymentStatus, $actor, $options) {
            $order->update(['payment_status' => $paymentStatus]);

            $event = $this->createEvent($order->fresh(), [
                'user_id' => $actor?->id,
                'actor_type' => $this->actorType($actor) ?? 'system',
                'event_type' => 'payment_changed',
                'payment_status' => $paymentStatus,
                'title' => $this->paymentTitle($paymentStatus),
                'message' => $options['message'] ?? $this->paymentMessage($paymentStatus),
                'location_label' => $options['location_label'] ?? null,
                'occurred_at' => now(),
            ]);

            $this->notifyCustomer($order->fresh(), $event);

            return $order->fresh(['user', 'items.product', 'trackingEvents']);
        });
    }

    public function trackingPayload(Order $order): array
    {
        $order->loadMissing([
            'items.product',
            'trackingEvents.orderItem',
            'trackingEvents' => fn ($query) => $query->orderBy('occurred_at'),
        ]);

        $events = $order->trackingEvents
            ->sortByDesc(fn (OrderTrackingEvent $event) => $event->occurred_at?->timestamp ?? 0)
            ->values();

        return [
            'order' => $order,
            'summary' => [
                'status' => $order->status,
                'status_label' => $this->statusTitle($order->status),
                'payment_status' => $order->payment_status,
                'payment_label' => $this->paymentTitle($order->payment_status),
                'progress_percent' => $this->progressPercent($order->status),
                'latest_event' => $events->first(),
                'destination' => trim(collect([$order->shipping_city, $order->shipping_country])->filter()->join(', ')),
            ],
            'steps' => $this->stepsFor($order->status),
            'timeline' => $events,
        ];
    }

    public function allowedStatusesForAdmin(Order $order): array
    {
        if (in_array($order->status, self::TERMINAL_STATUSES, true)) {
            return [];
        }

        return match ($order->status) {
            'pending' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['delivered'],
            default => [],
        };
    }

    public function allowedStatusesForVendor(Order $order): array
    {
        return $this->vendorNextStatuses($order->status);
    }

    public function allowedItemStatusesForVendor(OrderItem $item): array
    {
        return $this->vendorNextItemStatuses($item->fulfillment_status ?? self::ITEM_REVIEW_STATUS);
    }

    private function assertItemBelongsToOrder(Order $order, OrderItem $item): void
    {
        if ((int) $item->order_id !== (int) $order->id) {
            throw ValidationException::withMessages([
                'item' => 'This item does not belong to the selected order.',
            ]);
        }
    }

    private function assertItemHasVendor(OrderItem $item): void
    {
        if (!$item->commission_vendor_type || !$item->commission_vendor_id) {
            throw ValidationException::withMessages([
                'item' => 'This item does not have an assigned seller or factory.',
            ]);
        }
    }

    private function recalculateOrderTotals(Order $order): void
    {
        $billableItems = $order->items->reject(
            fn (OrderItem $item) => ($item->fulfillment_status ?? self::ITEM_REVIEW_STATUS) === self::ITEM_REJECTED_STATUS
        );
        $subtotal = $billableItems->sum(fn (OrderItem $item) => (float) $item->total);
        $shippingCost = $billableItems->isEmpty() ? 0 : (float) $order->shipping_cost;
        $tax = $billableItems->isEmpty() ? 0 : (float) $order->tax;

        $order->update([
            'subtotal' => round($subtotal, 2),
            'shipping_cost' => round($shippingCost, 2),
            'tax' => round($tax, 2),
            'total' => round($subtotal + $shippingCost + $tax, 2),
        ]);
    }

    private function syncOrderStatusFromItems(Order $order): void
    {
        $items = $order->items;
        $activeItems = $items->reject(fn (OrderItem $item) => ($item->fulfillment_status ?? self::ITEM_REVIEW_STATUS) === self::ITEM_REJECTED_STATUS);

        $nextStatus = match (true) {
            $activeItems->isEmpty() => 'cancelled',
            $activeItems->contains(fn (OrderItem $item) => in_array($item->fulfillment_status ?? self::ITEM_REVIEW_STATUS, [self::ITEM_REVIEW_STATUS, self::ITEM_FORWARDED_STATUS], true)) => 'pending',
            $activeItems->contains(fn (OrderItem $item) => ($item->fulfillment_status ?? self::ITEM_REVIEW_STATUS) === 'processing') => 'processing',
            $activeItems->contains(fn (OrderItem $item) => ($item->fulfillment_status ?? self::ITEM_REVIEW_STATUS) === 'shipped') => 'shipped',
            $activeItems->every(fn (OrderItem $item) => ($item->fulfillment_status ?? self::ITEM_REVIEW_STATUS) === 'delivered') => 'delivered',
            default => 'pending',
        };

        $updates = ['status' => $nextStatus];

        if ($nextStatus === 'shipped' && !$order->shipped_at) {
            $updates['shipped_at'] = now();
        }

        if ($nextStatus === 'delivered' && !$order->delivered_at) {
            $updates['delivered_at'] = now();
        }

        $order->update($updates);
    }

    private function vendorNextItemStatuses(string $status): array
    {
        return match ($status) {
            self::ITEM_FORWARDED_STATUS => ['processing'],
            'processing' => ['shipped'],
            'shipped' => ['delivered'],
            default => [],
        };
    }

    private function orderStatusForItemStatus(string $status): string
    {
        return $status === self::ITEM_FORWARDED_STATUS ? 'pending' : $status;
    }

    private function itemEventMetadata(OrderItem $item): array
    {
        return [
            'order_item_id' => $item->id,
            'product_id' => $item->product_id,
            'product_name' => $item->product_name,
            'vendor_type' => $item->commission_vendor_type,
            'vendor_id' => $item->commission_vendor_id,
            'fulfillment_status' => $item->fulfillment_status,
        ];
    }

    private function itemVendorName(OrderItem $item): string
    {
        $item->loadMissing(['product.seller', 'product.factory']);

        if ($item->commission_vendor_type === 'factory') {
            return $item->product?->factory?->name ?? 'the factory';
        }

        return $item->product?->seller?->name ?? 'the seller';
    }

    private function itemStatusTitle(string $status): string
    {
        return [
            'processing' => 'Item is being prepared',
            'shipped' => 'Item shipped',
            'delivered' => 'Item delivered',
        ][$status] ?? 'Item updated';
    }

    private function itemStatusMessage(OrderItem $item, string $status): string
    {
        return [
            'processing' => "{$item->product_name} is now being prepared.",
            'shipped' => "{$item->product_name} has been shipped.",
            'delivered' => "{$item->product_name} has been delivered.",
        ][$status] ?? "{$item->product_name} was updated.";
    }

    private function notifyVendor(OrderItem $item, Order $order, string $title, string $message): void
    {
        $item->loadMissing(['product.seller.user', 'product.factory.user']);

        $user = $item->commission_vendor_type === 'factory'
            ? $item->product?->factory?->user
            : $item->product?->seller?->user;

        if (!$user) {
            return;
        }

        Notification::create([
            'user_id' => $user->id,
            'type' => 'order',
            'title' => $title,
            'message' => $message,
            'data' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'order_item_id' => $item->id,
                'url' => '/seller',
            ],
        ]);
    }

    private function assertTransitionAllowed(string $currentStatus, string $nextStatus, string $actorType, array $options): void
    {
        $override = !empty($options['override']);

        if (in_array($actorType, ['seller', 'factory'], true)) {
            if (!in_array($nextStatus, self::VENDOR_STATUSES, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Vendors can only move orders to processing or shipped.',
                ]);
            }

            if (!in_array($nextStatus, $this->vendorNextStatuses($currentStatus), true)) {
                throw ValidationException::withMessages([
                    'status' => 'This vendor status transition is not allowed.',
                ]);
            }

            return;
        }

        if ($this->isNormalTransition($currentStatus, $nextStatus)) {
            return;
        }

        if ($override && in_array($actorType, ['admin', 'employee'], true) && trim((string) ($options['override_reason'] ?? '')) !== '') {
            return;
        }

        throw ValidationException::withMessages([
            'status' => 'This status transition requires an admin override reason.',
        ]);
    }

    private function isNormalTransition(string $currentStatus, string $nextStatus): bool
    {
        return match ($currentStatus) {
            'pending' => in_array($nextStatus, ['processing', 'cancelled'], true),
            'processing' => in_array($nextStatus, ['shipped', 'cancelled'], true),
            'shipped' => $nextStatus === 'delivered',
            default => false,
        };
    }

    private function vendorNextStatuses(string $status): array
    {
        return match ($status) {
            'pending' => ['processing'],
            'processing' => ['shipped'],
            'shipped' => ['delivered'],
            default => [],
        };
    }

    private function assertValidStatus(string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw ValidationException::withMessages([
                'status' => 'Invalid order status.',
            ]);
        }
    }

    private function createEvent(Order $order, array $data): OrderTrackingEvent
    {
        return $order->trackingEvents()->create([
            'order_item_id' => $data['order_item_id'] ?? null,
            'user_id' => $data['user_id'] ?? null,
            'actor_type' => $data['actor_type'] ?? 'system',
            'event_type' => $data['event_type'],
            'status' => $data['status'] ?? null,
            'payment_status' => $data['payment_status'] ?? null,
            'title' => $data['title'],
            'message' => $data['message'] ?? null,
            'location_label' => $data['location_label'] ?? null,
            'metadata' => $data['metadata'] ?? null,
            'occurred_at' => $data['occurred_at'] ?? now(),
        ]);
    }

    private function notifyCustomer(Order $order, OrderTrackingEvent $event): void
    {
        Notification::create([
            'user_id' => $order->user_id,
            'type' => 'order',
            'title' => $event->title,
            'message' => $event->message ?: 'Your order has been updated.',
            'data' => [
                'order_id' => $order->id,
                'order_item_id' => $event->order_item_id,
                'order_number' => $order->order_number,
                'status' => $event->status,
                'payment_status' => $event->payment_status,
                'product_name' => $event->metadata['product_name'] ?? null,
                'url' => "/live-tracking?order={$order->id}",
            ],
        ]);
    }

    private function actorType(?User $actor): ?string
    {
        return $actor?->role;
    }

    private function statusTitle(string $status): string
    {
        return [
            'pending' => 'Order placed',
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
            'pending' => 'Your order was received and is waiting for confirmation.',
            'processing' => 'Your order is now being prepared.',
            'shipped' => 'Your order has left fulfillment and is on the way.',
            'delivered' => 'Your order has been marked as delivered.',
            'cancelled' => 'Your order has been cancelled.',
            'refunded' => 'Your order has been refunded.',
        ][$status] ?? 'Your order status changed.';
    }

    private function paymentTitle(string $paymentStatus): string
    {
        return [
            'pending' => 'Payment pending',
            'paid' => 'Payment confirmed',
            'failed' => 'Payment failed',
            'refunded' => 'Payment refunded',
        ][$paymentStatus] ?? 'Payment updated';
    }

    private function paymentMessage(string $paymentStatus): string
    {
        return [
            'pending' => 'Payment is still pending.',
            'paid' => 'Payment for your order has been confirmed.',
            'failed' => 'Payment for your order failed.',
            'refunded' => 'Payment for your order has been refunded.',
        ][$paymentStatus] ?? 'Your payment status changed.';
    }

    private function progressPercent(string $status): int
    {
        return [
            'pending' => 15,
            'processing' => 45,
            'shipped' => 75,
            'delivered' => 100,
            'cancelled' => 100,
            'refunded' => 100,
        ][$status] ?? 0;
    }

    private function stepsFor(string $currentStatus): array
    {
        if (in_array($currentStatus, ['cancelled', 'refunded'], true)) {
            return array_map(fn (string $status) => [
                'status' => $status,
                'label' => $this->statusTitle($status),
                'state' => $status === $currentStatus ? 'current' : 'inactive',
            ], ['pending', $currentStatus]);
        }

        $currentStep = self::STATUS_STEP[$currentStatus] ?? 0;

        return array_map(fn (string $status) => [
            'status' => $status,
            'label' => $this->statusTitle($status),
            'state' => self::STATUS_STEP[$status] < $currentStep
                ? 'complete'
                : (self::STATUS_STEP[$status] === $currentStep ? 'current' : 'upcoming'),
        ], self::ACTIVE_FLOW);
    }
}
