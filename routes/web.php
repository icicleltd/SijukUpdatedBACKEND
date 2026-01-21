<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Restaurant;

Route::get('/', function () {
    $user = auth()->user();

    // Redirect restaurant owners to their restaurant dashboard
    if ($user && $user->hasRole('restaurant-owner')) {
        return redirect('/restaurant/dashboard');
    }

    // Redirect staff to their restaurant dashboard
    if ($user && $user->hasRole('staff')) {
        return redirect('/restaurant/dashboard');
    }

    return redirect('/dashboard');
});

// Helper function to get user's restaurant
function getUserRestaurant()
{
    $user = auth()->user();

    // Check if restaurant ID is stored in session
    if (session()->has('active_restaurant_id')) {
        $restaurant = Restaurant::find(session('active_restaurant_id'));
        if ($restaurant) {
            return $restaurant;
        }
    }

    // Super admin - get first restaurant or show selection
    if ($user->hasRole('super-admin')) {
        $restaurant = Restaurant::first();
        if ($restaurant) {
            session(['active_restaurant_id' => $restaurant->id]);
        }
        return $restaurant;
    }

    // Restaurant owner - get their restaurant
    if ($user->hasRole('restaurant-owner')) {
        $restaurant = Restaurant::where('owner_id', $user->id)->first();
        if ($restaurant) {
            session(['active_restaurant_id' => $restaurant->id]);
        }
        return $restaurant;
    }

    // Staff - get restaurant from staff assignment
    if ($user->hasRole('staff')) {
        $assignment = $user->staffAssignments()->first();
        $restaurant = $assignment ? $assignment->restaurant : null;
        if ($restaurant) {
            session(['active_restaurant_id' => $restaurant->id]);
        }
        return $restaurant;
    }

    return null;
}

// Restaurant Views (Protected by Tyro auth middleware)
Route::middleware(['auth'])->prefix('restaurant')->group(function () {

    // Store new restaurant (Super Admin only)
    Route::post('/store', [\App\Http\Controllers\Restaurant\RestaurantController::class, 'store'])
        ->middleware('role:super-admin')
        ->name('restaurant.store');

    // Display newly created restaurant details
    Route::get('/details', [\App\Http\Controllers\Restaurant\RestaurantController::class, 'showDetails'])
        ->middleware('role:super-admin')
        ->name('restaurant.details');

    // Download restaurant details as PDF
    Route::get('/download-pdf', [\App\Http\Controllers\Restaurant\RestaurantController::class, 'downloadPdf'])
        ->middleware('role:super-admin')
        ->name('restaurant.download.pdf');

    // Switch restaurant (for super admin)
    Route::get('/switch/{id}', function ($id) {
        if (!auth()->user()->hasRole('super-admin')) {
            abort(403);
        }

        $restaurant = Restaurant::findOrFail($id);
        session(['active_restaurant_id' => $restaurant->id]);

        return redirect('/restaurant/dashboard')->with('success', 'Switched to ' . $restaurant->name);
    })->name('restaurant.switch');

    // Restaurant List (Super Admin only)
    Route::get('/index', function (Request $request) {
        $user = $request->user();

        // Get restaurants based on user role
        if ($user->hasRole('super-admin')) {
            $restaurants = Restaurant::with('owner')
                ->when($request->status, fn($q, $status) => $q->where('status', $status))
                ->when(
                    $request->search,
                    fn($q, $search) =>
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                )
                ->latest()
                ->get();
        } else {
            $restaurants = $user->ownedRestaurants()
                ->with('owner')
                ->latest()
                ->get();
        }

        return view('tyro-dashboard::restaurant.index', compact('restaurants'));
    })->middleware('role:super-admin')->name('restaurant.index');

    // Dashboard
    Route::get('/dashboard', function () {
        $restaurant = getUserRestaurant();

        if (!$restaurant) {
            return redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
        }

        return view('tyro-dashboard::restaurant.dashboard', compact('restaurant'));
    })->name('restaurant.dashboard');

    // POS System
    Route::get('/pos', function () {
        $restaurant = getUserRestaurant();

        if (!$restaurant) {
            return redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
        }

        return view('tyro-dashboard::restaurant.pos', compact('restaurant'));
    })->name('restaurant.pos');

    // Orders
    Route::get('/orders', function () {
        $restaurant = getUserRestaurant();

        if (!$restaurant) {
            return redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
        }

        return File::exists(resource_path('views/restaurant/orders.blade.php'))
            ? view('restaurant.orders', compact('restaurant'))
            : response('Orders view coming soon', 200);
    })->name('restaurant.orders');

    // Food Items (Owner only)
    Route::get('/food-items', function () {
        $restaurant = getUserRestaurant();

        if (!$restaurant) {
            return redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
        }

        return File::exists(resource_path('views/restaurant/food-items.blade.php'))
            ? view('restaurant.food-items', compact('restaurant'))
            : response('Food items view coming soon', 200);
    })->middleware('role:super-admin|restaurant-owner')->name('restaurant.food-items');

    // Inventory (Owner only)
    Route::get('/inventory', function () {
        $restaurant = getUserRestaurant();

        if (!$restaurant) {
            return redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
        }

        return File::exists(resource_path('views/restaurant/inventory.blade.php'))
            ? view('restaurant.inventory', compact('restaurant'))
            : response('Inventory view coming soon', 200);
    })->middleware('role:super-admin|restaurant-owner')->name('restaurant.inventory');

    // Staff (Owner only)
    Route::get('/staff', function () {
        $restaurant = getUserRestaurant();

        if (!$restaurant) {
            return redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
        }

        return File::exists(resource_path('views/restaurant/staff.blade.php'))
            ? view('restaurant.staff', compact('restaurant'))
            : response('Staff view coming soon', 200);
    })->middleware('role:super-admin|restaurant-owner')->name('restaurant.staff');

    // Tables & Bookings
    Route::get('/tables', function () {
        $restaurant = getUserRestaurant();

        if (!$restaurant) {
            return redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
        }

        return File::exists(resource_path('views/restaurant/tables.blade.php'))
            ? view('restaurant.tables', compact('restaurant'))
            : response('Tables view coming soon', 200);
    })->name('restaurant.tables');

    Route::get('/bookings', function () {
        $restaurant = getUserRestaurant();

        if (!$restaurant) {
            return redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
        }

        return File::exists(resource_path('views/restaurant/bookings.blade.php'))
            ? view('restaurant.bookings', compact('restaurant'))
            : response('Bookings view coming soon', 200);
    })->name('restaurant.bookings');
});

// Override the main dashboard route for restaurant owners and staff
Route::get('/dashboard', function () {
    $user = auth()->user();

    // Redirect restaurant owners and staff to restaurant dashboard
    if ($user && ($user->hasRole('restaurant-owner') || $user->hasRole('staff'))) {
        return redirect('/restaurant/dashboard');
    }

    // For other users, show the default Tyro dashboard
    return app()->make(\HasinHayder\Tyro\Http\Controllers\DashboardController::class)->index();
})->middleware(['auth'])->name('tyro-dashboard.index');
