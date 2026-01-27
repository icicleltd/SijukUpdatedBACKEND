<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class RestaurantTableController extends Controller
{
    use \App\Traits\ResolvesRestaurant;

    protected function authorizeRestaurantAccess(Restaurant $restaurant): void
    {
        $user = auth()->user();

        if ($user->hasRole('super-admin')) {
            return;
        }

        if ($user->hasRole('restaurant-owner')) {
            if ($restaurant->owner_id !== $user->id) {
                abort(403, 'You do not have access to this restaurant.');
            }
            return;
        }

        abort(403, 'Unauthorized access.');
    }

    public function index(Request $request, ?Restaurant $restaurant = null)
    {
        if (!$restaurant) {
            $restaurantId = $request->route('restaurant');
            if ($restaurantId && is_string($restaurantId)) {
                $restaurant = Restaurant::find($restaurantId);
            } elseif ($restaurantId instanceof Restaurant) {
                $restaurant = $restaurantId;
            }
        }

        if (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
            if (!$restaurant) {
                return $request->wantsJson()
                    ? response()->json(['message' => 'Restaurant not found'], 404)
                    : redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
            }
        }

        $this->authorizeRestaurantAccess($restaurant);

        $query = RestaurantTable::where('restaurant_id', $restaurant->id);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('available')) {
            $query->where('status', 'available');
        }

        if ($request->has('area')) {
            $query->where('area', $request->area);
        }

        $tables = $query->orderBy('table_number')->get();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($tables);
        }

        // Eager load counts for web view
        $tables->loadCount(['bookings', 'orders']);

        return view('restaurant.tables', compact('restaurant', 'tables'));
    }

    public function store(Request $request, Restaurant $restaurant = null)
    {
        if (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
            if (!$restaurant) {
                return $request->wantsJson()
                    ? response()->json(['message' => 'Restaurant not found'], 404)
                    : back()->with('error', 'Restaurant not found.');
            }
        }

        $this->authorizeRestaurantAccess($restaurant);

        $validated = $request->validate([
            'table_number' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'area' => 'nullable|string|max:255',
            'status' => 'nullable|in:available,occupied,reserved,maintenance'
        ]);

        $validated['restaurant_id'] = $restaurant->id;

        // Check for duplicate table number
        $exists = RestaurantTable::where('restaurant_id', $restaurant->id)
            ->where('table_number', $validated['table_number'])
            ->exists();

        if ($exists) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Table number already exists in this restaurant'
                ], 422);
            }
            return back()->withErrors(['table_number' => 'Table number already exists in this restaurant.']);
        }

        $table = RestaurantTable::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Table created successfully', 'table' => $table], 201);
        }

        return redirect()->back()->with('success', 'Table created successfully.');
    }

    public function show(Request $request, Restaurant $restaurant = null, RestaurantTable $restaurantTable = null)
    {
        if (!$restaurant && $restaurantTable) {
            $restaurant = $restaurantTable->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        if (!$restaurantTable && $request->has('id')) {
            $restaurantTable = RestaurantTable::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$restaurantTable || $restaurantTable->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Table not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $restaurantTable->loadCount(['bookings', 'orders']);
        return response()->json($restaurantTable);
    }

    public function update(Request $request, Restaurant $restaurant = null, RestaurantTable $restaurantTable = null)
    {
        if (!$restaurant && $restaurantTable) {
            $restaurant = $restaurantTable->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$restaurantTable && $request->has('id')) {
            $restaurantTable = RestaurantTable::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$restaurantTable || $restaurantTable->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Table not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $validated = $request->validate([
            'table_number' => 'sometimes|required|string|max:50',
            'capacity' => 'sometimes|required|integer|min:1',
            'area' => 'nullable|string|max:255',
            'status' => 'sometimes|in:available,occupied,reserved,maintenance',
            'qr_code' => 'nullable|string'
        ]);

        // Check for duplicate table number if updating
        if (isset($validated['table_number'])) {
            $exists = RestaurantTable::where('restaurant_id', $restaurant->id)
                ->where('table_number', $validated['table_number'])
                ->where('id', '!=', $restaurantTable->id)
                ->exists();

            if ($exists) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'message' => 'Table number already exists in this restaurant'
                    ], 422);
                }
                return back()->withErrors(['table_number' => 'Table number already exists in this restaurant.']);
            }
        }

        $restaurantTable->update($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Table updated successfully', 'table' => $restaurantTable]);
        }

        return redirect()->back()->with('success', 'Table updated successfully.');
    }

    public function destroy(Request $request, Restaurant $restaurant = null, RestaurantTable $restaurantTable = null)
    {
        if (!$restaurant && $restaurantTable) {
            $restaurant = $restaurantTable->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$restaurantTable && $request->has('id')) {
            $restaurantTable = RestaurantTable::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$restaurantTable || $restaurantTable->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Table not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        // Check if table has active bookings or orders
        if ($restaurantTable->status === 'occupied' || $restaurantTable->status === 'reserved') {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Cannot delete table with active bookings or orders'
                ], 422);
            }
            return back()->withErrors(['error' => 'Cannot delete table with active bookings or orders.']);
        }

        if ($restaurantTable->bookings()->count() > 0 || $restaurantTable->orders()->count() > 0) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Cannot delete table with existing bookings or orders'
                ], 422);
            }
            return back()->withErrors(['error' => 'Cannot delete table with existing bookings or orders.']);
        }

        $restaurantTable->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Table deleted successfully'], 200);
        }

        return redirect()->back()->with('success', 'Table deleted successfully.');
    }

    public function updateStatus(Request $request, $restaurantId, $id)
    {
        $table = RestaurantTable::where('restaurant_id', $restaurantId)->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:available,occupied,reserved,maintenance'
        ]);

        $table->update($validated);

        return response()->json($table);
    }

    public function available($restaurantId)
    {
        $tables = RestaurantTable::where('restaurant_id', $restaurantId)
            ->where('status', 'available')
            ->orderBy('table_number')
            ->get();

        return response()->json($tables);
    }
}
