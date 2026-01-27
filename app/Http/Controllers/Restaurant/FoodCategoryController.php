<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use Illuminate\Http\Request;

class FoodCategoryController extends Controller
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

        $query = FoodCategory::where('restaurant_id', $restaurant->id)
            ->withCount('foodItems');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $categories = $query->orderBy('sort_order')->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($categories);
        }

        return view('restaurant.categories', compact('restaurant', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        $category = FoodCategory::create($validated);

        return response()->json($category, 201);
    }

    public function show($restaurantId, $id)
    {
        $category = FoodCategory::where('restaurant_id', $restaurantId)
            ->withCount('foodItems')
            ->findOrFail($id);

        return response()->json($category);
    }

    public function update(Request $request, $restaurantId, $id)
    {
        $category = FoodCategory::where('restaurant_id', $restaurantId)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        $category->update($validated);

        return response()->json($category);
    }

    public function destroy($restaurantId, $id)
    {
        $category = FoodCategory::where('restaurant_id', $restaurantId)->findOrFail($id);

        // Check if category has food items
        if ($category->foodItems()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete category with existing food items'
            ], 422);
        }

        $category->delete();

        return response()->json(null, 204);
    }

    public function reorder(Request $request, $restaurantId)
    {
        $validated = $request->validate([
            'categories' => 'required|array',
            'categories.*.id' => 'required|exists:food_categories,id',
            'categories.*.sort_order' => 'required|integer'
        ]);

        foreach ($validated['categories'] as $categoryData) {
            FoodCategory::where('id', $categoryData['id'])
                ->where('restaurant_id', $restaurantId)
                ->update(['sort_order' => $categoryData['sort_order']]);
        }

        return response()->json(['message' => 'Categories reordered successfully']);
    }
}
