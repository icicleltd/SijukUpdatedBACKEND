<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Restaurant;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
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

        $query = Supplier::where('restaurant_id', $restaurant->id)
            ->withCount('inventoryItems');

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('contact_person', 'like', '%' . $request->search . '%')
                    ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $suppliers = $query->orderBy('name')->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($suppliers);
        }

        return view('restaurant.suppliers', compact('restaurant', 'suppliers'));
    }

    public function store(StoreSupplierRequest $request, Restaurant $restaurant = null)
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

        $supplier = Supplier::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Supplier created successfully', 'supplier' => $supplier], 201);
        }

        return redirect()->back()->with('success', 'Supplier created successfully.');
    }

    public function show(Request $request, Restaurant $restaurant = null, Supplier $supplier = null)
    {
        if (!$restaurant && $supplier) {
            $restaurant = $supplier->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        if (!$supplier && $request->has('id')) {
            $supplier = Supplier::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$supplier || $supplier->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Supplier not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        return response()->json($supplier->loadCount('inventoryItems'));
    }

    public function update(UpdateSupplierRequest $request, Restaurant $restaurant = null, Supplier $supplier = null)
    {
        if (!$restaurant && $supplier) {
            $restaurant = $supplier->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$supplier && $request->has('id')) {
            $supplier = Supplier::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$supplier || $supplier->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Supplier not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $validated = $request->validated();
        $supplier->update($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Supplier updated successfully', 'supplier' => $supplier]);
        }

        return redirect()->back()->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Request $request, Restaurant $restaurant = null, Supplier $supplier = null)
    {
        if (!$restaurant && $supplier) {
            $restaurant = $supplier->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$supplier && $request->has('id')) {
            $supplier = Supplier::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$supplier || $supplier->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Supplier not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        // Check if supplier has inventory items
        if ($supplier->inventoryItems()->count() > 0) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Cannot delete supplier with existing inventory items'
                ], 422);
            }
            return back()->withErrors(['error' => 'Cannot delete supplier with existing inventory items.']);
        }

        $supplier->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Supplier deleted successfully'], 200);
        }

        return redirect()->back()->with('success', 'Supplier deleted successfully.');
    }
}
