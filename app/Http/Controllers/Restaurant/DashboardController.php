<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function overview(Restaurant $restaurant)
    {
        $today = now()->toDateString();
        $thisMonth = now()->format('Y-m');

        $stats = [
            'today' => [
                'orders' => $restaurant->orders()->whereDate('created_at', $today)->count(),
                'revenue' => $restaurant->orders()->whereDate('created_at', $today)->completed()->sum('total_amount'),
                'active_orders' => $restaurant->orders()->active()->count(),
            ],
            'month' => [
                'orders' => $restaurant->orders()->where('created_at', 'like', $thisMonth . '%')->count(),
                'revenue' => $restaurant->orders()->where('created_at', 'like', $thisMonth . '%')->completed()->sum('total_amount'),
            ],
            'total' => [
                'orders' => $restaurant->orders()->count(),
                'revenue' => $restaurant->orders()->completed()->sum('total_amount'),
                'food_items' => $restaurant->foodItems()->count(),
                'tables' => $restaurant->tables()->count(),
                'staff' => $restaurant->staff()->active()->count(),
            ],
            'tables' => [
                'available' => $restaurant->tables()->available()->count(),
                'occupied' => $restaurant->tables()->occupied()->count(),
                'total' => $restaurant->tables()->count(),
            ],
            'inventory' => [
                'low_stock' => $restaurant->inventoryItems()->lowStock()->count(),
                'total_items' => $restaurant->inventoryItems()->count(),
            ],
        ];

        return response()->json($stats);
    }

    public function salesChart(Request $request, Restaurant $restaurant)
    {
        $days = $request->input('days', 7);
        $startDate = now()->subDays($days);

        $sales = $restaurant->orders()
            ->where('created_at', '>=', $startDate)
            ->where('status', 'completed')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as orders'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json($sales);
    }

    public function topItems(Restaurant $restaurant)
    {
        $topItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('food_items', 'order_items.food_item_id', '=', 'food_items.id')
            ->where('orders.restaurant_id', $restaurant->id)
            ->where('orders.status', 'completed')
            ->select(
                'food_items.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('food_items.id', 'food_items.name')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        return response()->json($topItems);
    }

    public function recentOrders(Restaurant $restaurant)
    {
        $orders = $restaurant->orders()
            ->with(['items.foodItem', 'table'])
            ->latest()
            ->limit(10)
            ->get();

        return response()->json($orders);
    }
}
