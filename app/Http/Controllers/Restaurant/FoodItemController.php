<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\FoodItem;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class FoodItemController extends Controller
{
    use \App\Traits\ResolvesRestaurant;

    public function index(Request $request, Restaurant $restaurant = null)
    {
        if (!$restaurant) {
             $restaurant = $this->getWebRestaurant();
             if (!$restaurant) {
                 return $request->wantsJson() 
                     ? response()->json(['message' => 'Restaurant not found'], 404)
                     : redirect('/restaurant/index')->with('error', 'Please select a restaurant first.');
             }
        }

        $items = $restaurant->foodItems()
            ->with('category')
            ->when(request('category_id'), fn($q, $cat) => $q->where('category_id', $cat))
            ->when(request('is_available'), fn($q, $avail) => $q->where('is_available', $avail))
            ->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($items);
        }

        return view('restaurant.food-items', compact('restaurant', 'items'));
    }

    public function store(Request $request, Restaurant $restaurant)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:food_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|string',
            'preparation_time' => 'nullable|integer|min:0',
            'calories' => 'nullable|integer|min:0',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'is_vegetarian' => 'boolean',
            'is_vegan' => 'boolean',
            'spice_level' => 'nullable|in:none,mild,medium,hot,extra_hot',
        ]);

        $item = $restaurant->foodItems()->create($validated);

        return response()->json(['message' => 'Food item created', 'item' => $item], 201);
    }

    public function show(Restaurant $restaurant, FoodItem $foodItem)
    {
        if ($foodItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($foodItem->load('category'));
    }

    public function update(Request $request, Restaurant $restaurant, FoodItem $foodItem)
    {
        if ($foodItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $foodItem->update($validated);

        return response()->json(['message' => 'Updated', 'item' => $foodItem]);
    }

    public function destroy(Restaurant $restaurant, FoodItem $foodItem)
    {
        if ($foodItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $foodItem->delete();

        return response()->json(['message' => 'Deleted']);
    }

    public function toggleAvailability(Restaurant $restaurant, FoodItem $foodItem)
    {
        if ($foodItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $foodItem->update(['is_available' => !$foodItem->is_available]);

        return response()->json(['message' => 'Availability toggled', 'is_available' => $foodItem->is_available]);
    }
}
