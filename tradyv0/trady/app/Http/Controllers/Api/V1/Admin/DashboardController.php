<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        return response()->json([
            'total_products' => \App\Models\Product::count(),
            'total_orders' => \App\Models\Order::count(),
            'total_users' => \App\Models\User::where('role', 'customer')->count(),
            'total_sellers' => \App\Models\Seller::count(),
            'total_factories' => \App\Models\Factory::count(),
            'pending_orders' => \App\Models\Order::where('status', 'pending')->count(),
            'recent_orders' => \App\Models\Order::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
            'low_stock_products' => \App\Models\Product::where('stock', '<', 10)
                ->orderBy('stock', 'asc')
                ->limit(5)
                ->get(),
        ]);
    }

    public function salesAnalytics(): JsonResponse
    {
        $startDate = now()->subDays(29)->startOfDay();
        $endDate = now()->endOfDay();
        $orders = Order::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['processing', 'shipped', 'delivered'])
            ->get();

        $ordersByDate = $orders->groupBy(fn (Order $order) => $order->created_at->toDateString());
        $dailySales = collect(CarbonPeriod::create($startDate, $endDate))
            ->map(function ($date) use ($ordersByDate) {
                $key = $date->toDateString();
                $dayOrders = $ordersByDate->get($key, collect());

                return [
                    'date' => $key,
                    'total' => round($dayOrders->sum('total'), 2),
                    'orders_count' => $dayOrders->count(),
                ];
            })
            ->values();

        $topCountries = Order::query()
            ->select('shipping_country', DB::raw('COUNT(*) as orders_count'), DB::raw('SUM(total) as total_sales'))
            ->whereNotNull('shipping_country')
            ->where('shipping_country', '!=', '')
            ->groupBy('shipping_country')
            ->orderByDesc('orders_count')
            ->limit(10)
            ->get()
            ->map(fn (Order $order) => [
                'country' => $order->shipping_country,
                'orders_count' => (int) $order->orders_count,
                'total_sales' => round((float) $order->total_sales, 2),
            ]);

        $topCustomers = User::query()
            ->select('users.id', 'users.name', 'users.email', DB::raw('COUNT(orders.id) as orders_count'), DB::raw('SUM(orders.total) as total_sales'))
            ->join('orders', 'orders.user_id', '=', 'users.id')
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total_sales')
            ->limit(10)
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'orders_count' => (int) $user->orders_count,
                'total_sales' => round((float) $user->total_sales, 2),
            ]);

        return response()->json([
            'range' => [
                'from' => $startDate->toDateString(),
                'to' => $endDate->toDateString(),
            ],
            'summary' => [
                'total_sales' => round($orders->sum('total'), 2),
                'completed_orders' => $orders->count(),
                'new_customers' => User::where('role', 'customer')->whereBetween('created_at', [$startDate, $endDate])->count(),
            ],
            'daily_sales' => $dailySales,
            'top_countries' => $topCountries,
            'top_customers' => $topCustomers,
        ]);
    }
}
