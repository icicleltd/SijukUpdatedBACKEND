<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFoodCategoryRequest;
use App\Http\Requests\UpdateFoodCategoryRequest;
use App\Models\FoodCategory;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoodCategoryController extends Controller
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

    public function store(StoreFoodCategoryRequest $request, Restaurant $restaurant = null)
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

        $validated = $request->validated();
        $validated['restaurant_id'] = $restaurant->id;

        // Handle image upload if provided
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('categories', 'public');
        } elseif ($request->has('image_url')) {
            $validated['image'] = $validated['image_url'] ?? null;
        }

        $category = FoodCategory::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Category created successfully', 'category' => $category], 201);
        }

        return redirect()->back()->with('success', 'Category created successfully.');
    }

    public function show(Request $request, Restaurant $restaurant = null, FoodCategory $foodCategory = null)
    {
        if (!$restaurant && $foodCategory) {
            $restaurant = $foodCategory->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        if (!$foodCategory && $request->has('id')) {
            $foodCategory = FoodCategory::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$foodCategory || $foodCategory->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        return response()->json($foodCategory->loadCount('foodItems'));
    }

    public function update(UpdateFoodCategoryRequest $request, Restaurant $restaurant = null, FoodCategory $foodCategory = null)
    {
        if (!$restaurant && $foodCategory) {
            $restaurant = $foodCategory->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$foodCategory && $request->has('id')) {
            $foodCategory = FoodCategory::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$foodCategory || $foodCategory->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $validated = $request->validated();

        // Handle image upload if provided
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($foodCategory->image && Storage::disk('public')->exists($foodCategory->image)) {
                Storage::disk('public')->delete($foodCategory->image);
            }
            $validated['image'] = $request->file('image')->store('categories', 'public');
        } elseif ($request->has('image_url')) {
            $validated['image'] = $validated['image_url'] ?? $foodCategory->image;
        }

        $foodCategory->update($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Category updated successfully', 'category' => $foodCategory]);
        }

        return redirect()->back()->with('success', 'Category updated successfully.');
    }

    public function destroy(Request $request, Restaurant $restaurant = null, FoodCategory $foodCategory = null)
    {
        if (!$restaurant && $foodCategory) {
            $restaurant = $foodCategory->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$foodCategory && $request->has('id')) {
            $foodCategory = FoodCategory::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$foodCategory || $foodCategory->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        // Check if category has food items
        if ($foodCategory->foodItems()->count() > 0) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Cannot delete category with existing food items'
                ], 422);
            }
            return back()->withErrors(['error' => 'Cannot delete category with existing food items.']);
        }

        // Delete image if exists
        if ($foodCategory->image && Storage::disk('public')->exists($foodCategory->image)) {
            Storage::disk('public')->delete($foodCategory->image);
        }

        $foodCategory->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Category deleted successfully'], 200);
        }

        return redirect()->back()->with('success', 'Category deleted successfully.');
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
