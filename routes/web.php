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

// Super Admin Restaurant Management Routes
Route::middleware(['auth', 'role:super-admin'])->prefix('admin/restaurant')->group(function () {
    Route::get('/{restaurant}/details', [\App\Http\Controllers\Admin\RestaurantDetailsController::class, 'show'])
        ->name('admin.restaurant.details');
    
    Route::get('/{restaurant}/pos', [\App\Http\Controllers\Admin\RestaurantManagementController::class, 'pos'])
        ->name('admin.restaurant.pos');
    
    Route::get('/{restaurant}/orders', [\App\Http\Controllers\Admin\RestaurantManagementController::class, 'orders'])
        ->name('admin.restaurant.orders');
    
    Route::get('/{restaurant}/menu-items', [\App\Http\Controllers\Admin\RestaurantManagementController::class, 'menuItems'])
        ->name('admin.restaurant.menu-items');
    
    Route::get('/{restaurant}/inventory', [\App\Http\Controllers\Admin\RestaurantManagementController::class, 'inventory'])
        ->name('admin.restaurant.inventory');
    
    Route::get('/{restaurant}/bookings', [\App\Http\Controllers\Admin\RestaurantManagementController::class, 'bookings'])
        ->name('admin.restaurant.bookings');
    
    Route::get('/{restaurant}/staff', [\App\Http\Controllers\Admin\RestaurantManagementController::class, 'staff'])
        ->name('admin.restaurant.staff');
});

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

    // Dashboard (Not for super admin)
    Route::get('/dashboard', function () {
        if (auth()->user()->hasRole('super-admin')) {
            abort(403, 'Super admin should use admin restaurant management pages.');
        }
        
        $restaurant = getUserRestaurant();

        if (!$restaurant) {
            return redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
        }

        return view('tyro-dashboard::restaurant.dashboard', compact('restaurant'));
    })->middleware('role:restaurant-owner|staff')->name('restaurant.dashboard');

    // POS System (Not for super admin)
    Route::get('/pos', function () {
        if (auth()->user()->hasRole('super-admin')) {
            abort(403, 'Super admin should use admin restaurant management pages.');
        }
        
        $restaurant = getUserRestaurant();

        if (!$restaurant) {
            return redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
        }

        return view('tyro-dashboard::restaurant.pos', compact('restaurant'));
    })->middleware('role:restaurant-owner|staff')->name('restaurant.pos');

    // Orders (Not for super admin)
    Route::get('/orders', function () {
        if (auth()->user()->hasRole('super-admin')) {
            abort(403, 'Super admin should use admin restaurant management pages.');
        }
        return app(\App\Http\Controllers\Restaurant\OrderController::class)->index(request());
    })->middleware('role:restaurant-owner|staff')->name('restaurant.orders');

    // Food Items (Owner only) & Menu Management (Not for super admin)
    Route::get('/food-items', function () {
        if (auth()->user()->hasRole('super-admin')) {
            abort(403, 'Super admin should use admin restaurant management pages.');
        }
        return app(\App\Http\Controllers\Restaurant\FoodItemController::class)->index(request());
    })->middleware('role:restaurant-owner')->name('restaurant.food-items');

    // Category Routes (Not for super admin)
    Route::get('/categories', function () {
        if (auth()->user()->hasRole('super-admin')) {
            abort(403, 'Super admin should use admin restaurant management pages.');
        }
        return app(\App\Http\Controllers\Restaurant\FoodCategoryController::class)->index(request());
    })->middleware('role:restaurant-owner|staff')->name('restaurant.categories');

    // Inventory (Owner only, Not for super admin)
    Route::get('/inventory', function () {
        if (auth()->user()->hasRole('super-admin')) {
            abort(403, 'Super admin should use admin restaurant management pages.');
        }
        return app(\App\Http\Controllers\Restaurant\InventoryItemController::class)->index(request());
    })->middleware('role:restaurant-owner')->name('restaurant.inventory');

    // Staff (Owner only, Not for super admin)
    Route::get('/staff', function () {
        if (auth()->user()->hasRole('super-admin')) {
            abort(403, 'Super admin should use admin restaurant management pages.');
        }
        return app(\App\Http\Controllers\Restaurant\StaffController::class)->index(request());
    })->middleware('role:restaurant-owner')->name('restaurant.staff');

    // Tables & Bookings (Not for super admin)
    Route::get('/tables', function () {
        if (auth()->user()->hasRole('super-admin')) {
            abort(403, 'Super admin should use admin restaurant management pages.');
        }
        return app(\App\Http\Controllers\Restaurant\RestaurantTableController::class)->index(request());
    })->middleware('role:restaurant-owner|staff')->name('restaurant.tables');
    
    Route::get('/bookings', function () {
        if (auth()->user()->hasRole('super-admin')) {
            abort(403, 'Super admin should use admin restaurant management pages.');
        }
        return app(\App\Http\Controllers\Restaurant\TableBookingController::class)->index(request());
    })->middleware('role:restaurant-owner|staff')->name('restaurant.bookings');
});

// Note: The /dashboard route is now registered in AppServiceProvider::boot()
// to ensure it loads AFTER Tyro Dashboard routes and takes precedence
