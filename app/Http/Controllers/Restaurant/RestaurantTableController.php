<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class RestaurantTableController extends Controller
{
    use \App\Traits\ResolvesRestaurant;

    public function index(Request $request, ?\App\Models\Restaurant $restaurant = null)
    {
        if (!$restaurant) {
            $restaurantId = $request->route('restaurant');
             if ($restaurantId && is_string($restaurantId)) {
                 $restaurant = \App\Models\Restaurant::find($restaurantId);
             } elseif ($restaurantId instanceof \App\Models\Restaurant) {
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

        $query = RestaurantTable::where('restaurant_id', $restaurant->id);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('location')) {
            $query->where('location', $request->location);
        }

        $tables = $query->orderBy('table_number')->get();

        if ($request->wantsJson()) {
            return response()->json($tables);
        }

        return view('restaurant.tables', compact('restaurant', 'tables'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'table_number' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'location' => 'nullable|string|max:255',
            'status' => 'nullable|in:available,occupied,reserved,maintenance'
        ]);

        // Check for duplicate table number
        $exists = RestaurantTable::where('restaurant_id', $validated['restaurant_id'])
            ->where('table_number', $validated['table_number'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Table number already exists in this restaurant'
            ], 422);
        }

        $table = RestaurantTable::create($validated);

        return response()->json($table, 201);
    }

    public function show($restaurantId, $id)
    {
        $table = RestaurantTable::where('restaurant_id', $restaurantId)
            ->with(['currentBooking', 'activeOrder'])
            ->findOrFail($id);

        return response()->json($table);
    }

    public function update(Request $request, $restaurantId, $id)
    {
        $table = RestaurantTable::where('restaurant_id', $restaurantId)->findOrFail($id);

        $validated = $request->validate([
            'table_number' => 'sometimes|required|string|max:50',
            'capacity' => 'sometimes|required|integer|min:1',
            'location' => 'nullable|string|max:255',
            'status' => 'sometimes|in:available,occupied,reserved,maintenance',
            'qr_code' => 'nullable|string'
        ]);

        // Check for duplicate table number if updating
        if (isset($validated['table_number'])) {
            $exists = RestaurantTable::where('restaurant_id', $restaurantId)
                ->where('table_number', $validated['table_number'])
                ->where('id', '!=', $id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'message' => 'Table number already exists in this restaurant'
                ], 422);
            }
        }

        $table->update($validated);

        return response()->json($table);
    }

    public function destroy($restaurantId, $id)
    {
        $table = RestaurantTable::where('restaurant_id', $restaurantId)->findOrFail($id);

        // Check if table has active bookings or orders
        if ($table->status === 'occupied' || $table->status === 'reserved') {
            return response()->json([
                'message' => 'Cannot delete table with active bookings or orders'
            ], 422);
        }

        $table->delete();

        return response()->json(null, 204);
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
