<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\User;
use App\Models\Order;
use App\Models\InventoryItem;
use App\Models\StaffAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperAdminDashboardController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $stats = $this->getOverallStats();

        return view('admin.dashboard', compact('stats'));
    }

    public function getStats(): \Illuminate\Http\JsonResponse
    {
        $stats = $this->getOverallStats();

        return response()->json($stats);
    }

    private function getOverallStats(): array
    {
        $today = now()->toDateString();
        $thisMonth = now()->format('Y-m');
        $last7Days = now()->subDays(7);

        // Total restaurants
        $totalRestaurants = Restaurant::count();
        $activeRestaurants = Restaurant::active()->count();

        // New users (last 30 days)
        $newUsersLast30Days = User::where('created_at', '>=', now()->subDays(30))->count();
        $newUsersToday = User::whereDate('created_at', $today)->count();

        // Total staff
        $totalStaff = StaffAssignment::where('is_active', true)->count();
        $newStaffLast30Days = StaffAssignment::where('is_active', true)
            ->where('hired_date', '>=', now()->subDays(30))
            ->count();

        // Sales statistics
        $totalRevenue = Order::completed()->sum('total_amount');
        $todayRevenue = Order::completed()->whereDate('created_at', $today)->sum('total_amount');
        $thisMonthRevenue = Order::completed()
            ->where('created_at', 'like', $thisMonth . '%')
            ->sum('total_amount');

        $totalOrders = Order::count();
        $completedOrders = Order::completed()->count();
        $averageOrderValue = $completedOrders > 0 ? $totalRevenue / $completedOrders : 0;

        // Most demanding restaurant (by revenue)
        $topRestaurantByRevenue = Restaurant::withSum(['orders as total_revenue' => function ($query) {
            $query->where('status', 'completed');
        }], 'total_amount')
            ->orderByDesc('total_revenue')
            ->first();

        // Most demanding restaurant (by order count)
        $topRestaurantByOrders = Restaurant::withCount(['orders as completed_orders_count' => function ($query) {
            $query->where('status', 'completed');
        }])
            ->orderByDesc('completed_orders_count')
            ->first();

        // Inventory statistics
        $totalInventoryItems = InventoryItem::count();
        $lowStockItems = InventoryItem::lowStock()->count();
        $outOfStockItems = InventoryItem::where('current_stock', '<=', 0)->count();

        // Restaurants with low/out of stock
        $restaurantsWithLowStock = Restaurant::whereHas('inventoryItems', function ($query) {
            $query->lowStock();
        })->count();

        $restaurantsOutOfStock = Restaurant::whereHas('inventoryItems', function ($query) {
            $query->where('current_stock', '<=', 0);
        })->count();

        // Sales trend (last 7 days)
        $salesTrend = Order::where('created_at', '>=', $last7Days)
            ->where('status', 'completed')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as orders'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top restaurants by revenue
        $topRestaurants = Restaurant::withSum(['orders as total_revenue' => function ($query) {
            $query->where('status', 'completed');
        }], 'total_amount')
            ->withCount(['orders as completed_orders_count' => function ($query) {
                $query->where('status', 'completed');
            }])
            ->get()
            ->filter(function ($restaurant) {
                return ($restaurant->total_revenue ?? 0) > 0;
            })
            ->sortByDesc('total_revenue')
            ->take(10)
            ->values();

        // Recent orders across all restaurants
        $recentOrders = Order::with(['restaurant', 'items.foodItem', 'table'])
            ->latest()
            ->limit(10)
            ->get();

        // Recent users
        $recentUsers = User::latest()
            ->limit(10)
            ->get();

        // Policy violations (placeholder - can be expanded based on business rules)
        $policyViolations = [
            'low_stock_restaurants' => $restaurantsWithLowStock,
            'out_of_stock_restaurants' => $restaurantsOutOfStock,
        ];

        return [
            'restaurants' => [
                'total' => $totalRestaurants,
                'active' => $activeRestaurants,
                'inactive' => $totalRestaurants - $activeRestaurants,
            ],
            'users' => [
                'total' => User::count(),
                'new_today' => $newUsersToday,
                'new_last_30_days' => $newUsersLast30Days,
                'recent' => $recentUsers,
            ],
            'staff' => [
                'total' => $totalStaff,
                'new_last_30_days' => $newStaffLast30Days,
            ],
            'sales' => [
                'total_revenue' => $totalRevenue,
                'today_revenue' => $todayRevenue,
                'this_month_revenue' => $thisMonthRevenue,
                'total_orders' => $totalOrders,
                'completed_orders' => $completedOrders,
                'average_order_value' => $averageOrderValue,
            ],
            'top_restaurant' => [
                'by_revenue' => $topRestaurantByRevenue,
                'by_orders' => $topRestaurantByOrders,
            ],
            'inventory' => [
                'total_items' => $totalInventoryItems,
                'low_stock_items' => $lowStockItems,
                'out_of_stock_items' => $outOfStockItems,
                'restaurants_with_low_stock' => $restaurantsWithLowStock,
                'restaurants_out_of_stock' => $restaurantsOutOfStock,
            ],
            'sales_trend' => $salesTrend,
            'top_restaurants' => $topRestaurants,
            'recent_orders' => $recentOrders,
            'policy_violations' => $policyViolations,
        ];
    }
}
