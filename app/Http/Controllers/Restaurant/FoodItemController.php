<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFoodItemRequest;
use App\Http\Requests\UpdateFoodItemRequest;
use App\Models\FoodItem;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoodItemController extends Controller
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

        $this->authorizeRestaurantAccess($restaurant);

        $query = $restaurant->foodItems()
            ->with('category')
            ->when(request('category_id'), fn($q, $cat) => $q->where('category_id', $cat))
            ->when(request('is_available'), fn($q, $avail) => $q->where('is_available', $avail))
            ->when(request('available') === '1' || request('available') === 1, fn($q) => $q->where('is_available', true))
            ->when(request('search'), fn($q, $search) => $q->where('name', 'like', "%{$search}%"))
            ->latest();

        // For POS requests, return all items without pagination
        if ($request->has('available') && !$request->has('page')) {
            $items = $query->get();
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json($items);
            }
        } else {
            $items = $query->paginate(20);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($items);
        }

        return view('restaurant.food-items', compact('restaurant', 'items'));
    }

    public function store(StoreFoodItemRequest $request, Restaurant $restaurant = null)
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
            $validated['image'] = $request->file('image')->store('food-items', 'public');
        } elseif ($request->has('image_url')) {
            $validated['image'] = $validated['image_url'] ?? null;
        }

        $item = FoodItem::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Food item created successfully', 'item' => $item->load('category')], 201);
        }

        return redirect()->back()->with('success', 'Food item created successfully.');
    }

    public function show(Restaurant $restaurant, FoodItem $foodItem)
    {
        if ($foodItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        return response()->json($foodItem->load('category'));
    }

    public function update(UpdateFoodItemRequest $request, Restaurant $restaurant = null, FoodItem $foodItem = null)
    {
        // Handle route model binding or manual lookup
        if (!$restaurant && $foodItem) {
            $restaurant = $foodItem->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$foodItem && $request->has('id')) {
            $foodItem = FoodItem::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$foodItem || $foodItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Food item not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $validated = $request->validated();

        // Handle image upload if provided
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($foodItem->image && Storage::disk('public')->exists($foodItem->image)) {
                Storage::disk('public')->delete($foodItem->image);
            }
            $validated['image'] = $request->file('image')->store('food-items', 'public');
        } elseif ($request->has('image_url')) {
            $validated['image'] = $validated['image_url'] ?? $foodItem->image;
        }

        $foodItem->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Food item updated successfully', 'item' => $foodItem->load('category')]);
        }

        return redirect()->back()->with('success', 'Food item updated successfully.');
    }

    public function destroy(Request $request, Restaurant $restaurant = null, FoodItem $foodItem = null)
    {
        // Handle route model binding or manual lookup
        if (!$restaurant && $foodItem) {
            $restaurant = $foodItem->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$foodItem && $request->has('id')) {
            $foodItem = FoodItem::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$foodItem || $foodItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Food item not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        // Delete image if exists
        if ($foodItem->image && Storage::disk('public')->exists($foodItem->image)) {
            Storage::disk('public')->delete($foodItem->image);
        }

        $foodItem->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Food item deleted successfully'], 200);
        }

        return redirect()->back()->with('success', 'Food item deleted successfully.');
    }

    public function toggleAvailability(Request $request, Restaurant $restaurant = null, FoodItem $foodItem = null)
    {
        if (!$restaurant && $foodItem) {
            $restaurant = $foodItem->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        if (!$foodItem && $request->has('id')) {
            $foodItem = FoodItem::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$foodItem || $foodItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $foodItem->update(['is_available' => !$foodItem->is_available]);

        return response()->json(['message' => 'Availability toggled', 'is_available' => $foodItem->is_available]);
    }
}
