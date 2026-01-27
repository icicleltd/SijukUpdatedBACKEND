<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RestaurantDetailsController extends Controller
{
    public function show(Restaurant $restaurant): \Illuminate\View\View
    {
        $today = now()->toDateString();
        $thisMonth = now()->format('Y-m');

        // Get restaurant statistics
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
                'low_stock' => $restaurant->inventoryItems()->whereColumn('current_stock', '<=', 'minimum_stock')->count(),
                'total_items' => $restaurant->inventoryItems()->count(),
            ],
        ];

        return view('admin.restaurant.details', compact('restaurant', 'stats'));
    }
}
