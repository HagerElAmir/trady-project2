<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderTrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['user', 'items.product.seller', 'items.product.factory', 'trackingEvents.orderItem']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($orders);
    }

    public function show(int $id): JsonResponse
    {
        $order = Order::with(['user', 'items.product.seller', 'items.product.factory', 'trackingEvents.orderItem'])->findOrFail($id);
        return response()->json($order);
    }

    public function commissions(Request $request): JsonResponse
    {
        $query = Order::with(['user', 'items.product.seller', 'items.product.factory'])
            ->whereHas('items');

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        $orders = $query->orderBy('created_at', 'desc')->get();
        $rows = $orders->flatMap(function (Order $order) {
            return $order->items
                ->reject(fn (OrderItem $item) => ($item->fulfillment_status ?? null) === OrderTrackingService::ITEM_REJECTED_STATUS)
                ->groupBy(fn (OrderItem $item) => ($item->commission_vendor_type ?: 'none') . ':' . ($item->commission_vendor_id ?: 0))
                ->map(function ($items) use ($order) {
                    $first = $items->first();
                    $vendorName = $this->commissionVendorName($first);
                    $commissionableTotal = $items->sum(fn (OrderItem $item) => (float) $item->total);
                    $cutAmount = $items->sum(fn (OrderItem $item) => (float) $item->cut_amount);

                    return [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'date' => $order->created_at?->toDateString(),
                        'customer' => $order->user?->name,
                        'vendor_type' => $first->commission_vendor_type,
                        'vendor_id' => $first->commission_vendor_id,
                        'vendor_name' => $vendorName,
                        'order_total' => (float) $order->total,
                        'commissionable_total' => round($commissionableTotal, 2),
                        'cut_percentage' => (float) $first->cut_percentage,
                        'cut_amount' => round($cutAmount, 2),
                        'items_count' => $items->count(),
                    ];
                })
                ->values();
        })->values();

        return response()->json([
            'data' => $rows,
            'totals' => [
                'commissionable_total' => round($rows->sum('commissionable_total'), 2),
                'cut_amount' => round($rows->sum('cut_amount'), 2),
            ],
        ]);
    }

    public function updateCommission(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'vendor_type' => 'required|in:seller,factory',
            'vendor_id' => 'required|integer|min:1',
            'cut_percentage' => 'required|numeric|min:0|max:100',
        ]);

        $order = Order::with('items')->findOrFail($id);
        $items = $order->items
            ->where('commission_vendor_type', $validated['vendor_type'])
            ->where('commission_vendor_id', (int) $validated['vendor_id']);

        if ($items->isEmpty()) {
            return response()->json(['message' => 'No matching order items for this vendor'], 404);
        }

        foreach ($items as $item) {
            $cutPercentage = (float) $validated['cut_percentage'];
            $item->update([
                'cut_percentage' => $cutPercentage,
                'cut_amount' => round(((float) $item->total) * ($cutPercentage / 100), 2),
            ]);
        }

        return response()->json([
            'message' => 'Commission updated',
            'order' => $order->fresh()->load(['user', 'items.product.seller', 'items.product.factory']),
        ]);
    }

    public function updateStatus(Request $request, int $id, OrderTrackingService $tracking): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,refunded',
            'message' => 'nullable|string|max:1000',
            'location_label' => 'nullable|string|max:255',
            'override' => 'sometimes|boolean',
            'override_reason' => 'nullable|string|max:1000',
        ]);

        $order = Order::with('items')->findOrFail($id);

        if (in_array($validated['status'], ['processing', 'shipped', 'delivered'], true) && $order->items->isNotEmpty()) {
            return response()->json([
                'message' => 'Fulfillment statuses are updated by sellers per item after forwarding.',
            ], 422);
        }

        $order = $tracking->updateStatus($order, $validated['status'], $request->user(), $validated);

        return response()->json([
            'message' => 'Order status updated',
            'order' => $order->load(['user', 'items.product.seller', 'items.product.factory', 'trackingEvents.orderItem']),
        ]);
    }

    public function forwardItem(Request $request, int $id, int $itemId, OrderTrackingService $tracking): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'nullable|string|max:1000',
            'location_label' => 'nullable|string|max:255',
        ]);

        $order = Order::with(['items.product.seller', 'items.product.factory'])->findOrFail($id);
        $item = $order->items->firstWhere('id', $itemId) ?? abort(404);

        $tracking->forwardItem($order, $item, $request->user(), $validated);

        return response()->json([
            'message' => 'Item forwarded to seller',
            'order' => $order->fresh()->load(['user', 'items.product.seller', 'items.product.factory', 'trackingEvents.orderItem']),
        ]);
    }

    public function rejectItem(Request $request, int $id, int $itemId, OrderTrackingService $tracking): JsonResponse
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $order = Order::with(['items.product'])->findOrFail($id);
        $item = $order->items->firstWhere('id', $itemId) ?? abort(404);

        $tracking->rejectItem($order, $item, $request->user(), $validated['rejection_reason']);

        return response()->json([
            'message' => 'Item rejected and removed from bill',
            'order' => $order->fresh()->load(['user', 'items.product.seller', 'items.product.factory', 'trackingEvents.orderItem']),
        ]);
    }

    public function updatePaymentStatus(Request $request, int $id, OrderTrackingService $tracking): JsonResponse
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'message' => 'nullable|string|max:1000',
            'location_label' => 'nullable|string|max:255',
        ]);

        $order = $tracking->updatePaymentStatus(Order::findOrFail($id), $validated['payment_status'], $request->user(), $validated);

        return response()->json([
            'message' => 'Payment status updated',
            'order' => $order->load(['user', 'items.product.seller', 'items.product.factory', 'trackingEvents']),
        ]);
    }

    private function commissionVendorName(OrderItem $item): string
    {
        if ($item->commission_vendor_type === 'factory') {
            return $item->product?->factory?->name ?? 'مصنع غير محدد';
        }

        if ($item->commission_vendor_type === 'seller') {
            return $item->product?->seller?->name ?? 'بائع غير محدد';
        }

        return 'بدون بائع';
    }
}
