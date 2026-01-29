<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    /**
     * Display a listing of all restaurants.
     */
    public function index(Request $request)
    {
        $query = Restaurant::with('owner:id,name,email')
            ->where('status', 'active');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('city')) {
            $query->where('city', $request->city);
        }

        if ($request->has('country')) {
            $query->where('country', $request->country);
        }

        $restaurants = $query->latest()->paginate($request->per_page ?? 15);

        return response()->json($restaurants);
    }

    /**
     * Display the specified restaurant.
     */
    public function show(Restaurant $restaurant)
    {
        if ($restaurant->status !== 'active') {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        $restaurant->load(['owner:id,name,email', 'foodCategories' => function ($query) {
            $query->where('is_active', true)->orderBy('sort_order');
        }]);

        return response()->json($restaurant);
    }

    /**
     * Get food categories for a restaurant.
     */
    public function foodCategories(Restaurant $restaurant)
    {
        if ($restaurant->status !== 'active') {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        $categories = FoodCategory::where('restaurant_id', $restaurant->id)
            ->where('is_active', true)
            ->withCount('foodItems')
            ->orderBy('sort_order')
            ->get();

        return response()->json($categories);
    }
}
