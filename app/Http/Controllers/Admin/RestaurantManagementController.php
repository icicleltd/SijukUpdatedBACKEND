<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\Order;
use App\Models\FoodItem;
use App\Models\InventoryItem;
use App\Models\TableBooking;
use App\Models\StaffAssignment;
use Illuminate\Http\Request;

class RestaurantManagementController extends Controller
{
    public function pos(Restaurant $restaurant): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        // Store selected restaurant in session
        session(['active_restaurant_id' => $restaurant->id]);
        return view('admin.restaurant.pos', compact('restaurant'));
    }

    public function orders(Restaurant $restaurant, Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        // Store selected restaurant in session
        session(['active_restaurant_id' => $restaurant->id]);

        $orders = $restaurant->orders()
            ->with(['items.foodItem', 'table', 'creator', 'server'])
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
            ->when($request->order_type, fn($q, $type) => $q->where('order_type', $type))
            ->when($request->date, fn($q, $date) => $q->whereDate('created_at', $date))
            ->latest()
            ->paginate(20);

        return view('admin.restaurant.orders', compact('restaurant', 'orders'));
    }

    public function menuItems(Restaurant $restaurant, Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        // Store selected restaurant in session
        session(['active_restaurant_id' => $restaurant->id]);

        $items = $restaurant->foodItems()
            ->with('category')
            ->when($request->category_id, fn($q, $cat) => $q->where('category_id', $cat))
            ->when($request->is_available, fn($q, $avail) => $q->where('is_available', $avail))
            ->paginate(20);

        return view('admin.restaurant.menu-items', compact('restaurant', 'items'));
    }

    public function inventory(Restaurant $restaurant, Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        // Store selected restaurant in session
        session(['active_restaurant_id' => $restaurant->id]);

        $query = InventoryItem::where('restaurant_id', $restaurant->id)
            ->with('supplier');

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('low_stock') && $request->low_stock) {
            $query->whereColumn('current_stock', '<=', 'minimum_stock');
        }

        $items = $query->orderBy('name')->paginate($request->get('per_page', 15));

        return view('admin.restaurant.inventory', compact('restaurant', 'items'));
    }

    public function bookings(Restaurant $restaurant, Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        // Store selected restaurant in session
        session(['active_restaurant_id' => $restaurant->id]);

        // Eager load tables with their relationships for the modal
        $restaurant->load(['tables' => function($query) {
            $query->withCount(['bookings', 'orders']);
        }]);

        $query = TableBooking::where('restaurant_id', $restaurant->id)
            ->with(['table']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        $bookings = $query->orderBy('booking_date')
            ->orderBy('booking_time')
            ->paginate($request->get('per_page', 15));

        return view('admin.restaurant.bookings', compact('restaurant', 'bookings'));
    }

    public function staff(Restaurant $restaurant, Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        // Store selected restaurant in session
        session(['active_restaurant_id' => $restaurant->id]);

        $query = StaffAssignment::where('restaurant_id', $restaurant->id)
            ->with('user');

        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $staff = $query->orderBy('hired_date', 'desc')->paginate($request->get('per_page', 15));

        return view('admin.restaurant.staff', compact('restaurant', 'staff'));
    }
}
