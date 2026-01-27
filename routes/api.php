<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Restaurant\RestaurantController;
use App\Http\Controllers\Restaurant\FoodCategoryController;
use App\Http\Controllers\Restaurant\FoodItemController;
use App\Http\Controllers\Restaurant\InventoryItemController;
use App\Http\Controllers\Restaurant\RestaurantTableController;
use App\Http\Controllers\Restaurant\TableBookingController;
use App\Http\Controllers\Restaurant\OrderController;
use App\Http\Controllers\Restaurant\POSController;
use App\Http\Controllers\Restaurant\StaffController;
use App\Http\Controllers\Restaurant\DashboardController;
use App\Http\Controllers\Admin\SuperAdminDashboardController;
use App\Models\Restaurant;

Route::middleware(['web', 'auth:web'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Super Admin Dashboard
    Route::get('/admin/dashboard/stats', [SuperAdminDashboardController::class, 'getStats'])
        ->middleware('role:super-admin');

    // Restaurant Management (Super Admin + Owners)
    Route::apiResource('restaurants', RestaurantController::class);
    Route::get('restaurants/{restaurant}/stats', [RestaurantController::class, 'stats']);

    // Restaurant Scoped Routes
    Route::prefix('restaurants/{restaurant}')->group(function () {

        // Dashboard & Analytics
        Route::get('dashboard/overview', [DashboardController::class, 'overview']);
        Route::get('dashboard/sales', [DashboardController::class, 'salesChart']);
        Route::get('dashboard/top-items', [DashboardController::class, 'topItems']);
        Route::get('dashboard/recent-orders', [DashboardController::class, 'recentOrders']);

        // Food Categories
        Route::apiResource('categories', FoodCategoryController::class);
        Route::post('categories/reorder', [FoodCategoryController::class, 'reorder']);

        // Suppliers
        Route::apiResource('suppliers', \App\Http\Controllers\Restaurant\SupplierController::class);

        // Food Items
        Route::apiResource('food-items', FoodItemController::class);
        Route::post('food-items/{foodItem}/toggle', [FoodItemController::class, 'toggleAvailability']);

        // Inventory Management
        Route::apiResource('inventory', InventoryItemController::class);
        Route::get('inventory/low-stock', [InventoryItemController::class, 'lowStock']);
        Route::post('inventory/{inventoryItem}/adjust', [InventoryItemController::class, 'adjustStock']);

        // Tables
        Route::apiResource('tables', RestaurantTableController::class);
        Route::post('tables/{table}/status', [RestaurantTableController::class, 'updateStatus']);
        Route::get('tables/available', [RestaurantTableController::class, 'available']);

        // Bookings
        Route::apiResource('bookings', TableBookingController::class);
        Route::post('bookings/{booking}/status', [TableBookingController::class, 'updateStatus']);
        Route::get('bookings/upcoming', [TableBookingController::class, 'upcoming']);

        // Orders
        Route::apiResource('orders', OrderController::class);
        Route::get('orders/active', [OrderController::class, 'active']);
        Route::post('orders/{order}/status', [OrderController::class, 'updateStatus']);

        // POS System
        Route::get('pos/menu', [POSController::class, 'menu']);
        Route::post('pos/create-order', [POSController::class, 'createOrder']);
        Route::post('pos/checkout', [POSController::class, 'checkout']);
        Route::get('pos/active-orders', [POSController::class, 'activeOrders']);

        // Staff Management
        Route::apiResource('staff', StaffController::class);
    });
});

// Public API Routes (No authentication required)
Route::prefix('public')->group(function () {
    // Public Food Items
    Route::get('restaurants/{restaurant}/food-items', [FoodItemController::class, 'index']);
    Route::get('restaurants/{restaurant}/food-items/{foodItem}', [FoodItemController::class, 'show']);

    // Public Inventory (limited info)
    Route::get('restaurants/{restaurant}/inventory', function (Request $request, Restaurant $restaurant) {
        $items = \App\Models\InventoryItem::where('restaurant_id', $restaurant->id)
            ->where('current_stock', '>', 0)
            ->select('id', 'name', 'sku', 'unit', 'current_stock')
            ->orderBy('name')
            ->paginate(20);
        return response()->json($items);
    });

    // Public Bookings (create only)
    Route::post('restaurants/{restaurant}/bookings', [TableBookingController::class, 'store']);
    Route::get('restaurants/{restaurant}/bookings/available-slots', function (Request $request, Restaurant $restaurant) {
        $date = $request->input('date', date('Y-m-d'));
        $tableId = $request->input('table_id');

        $bookedSlots = \App\Models\TableBooking::where('restaurant_id', $restaurant->id)
            ->whereDate('booking_date', $date)
            ->where('status', '!=', 'cancelled')
            ->when($tableId, fn($q) => $q->where('table_id', $tableId))
            ->get()
            ->map(function ($booking) {
                return [
                    'table_id' => $booking->table_id,
                    'time' => \Carbon\Carbon::parse($booking->booking_time)->format('H:i'),
                    'duration' => $booking->duration ?? 120,
                ];
            });

        return response()->json(['booked_slots' => $bookedSlots]);
    });
});
