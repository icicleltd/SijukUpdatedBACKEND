<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryItemRequest;
use App\Http\Requests\UpdateInventoryItemRequest;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class InventoryItemController extends Controller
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

        $query = InventoryItem::where('restaurant_id', $restaurant->id)
            ->with('supplier');

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('low_stock') && $request->low_stock) {
            $query->whereColumn('current_stock', '<=', 'minimum_stock');
        }

        $items = $query->orderBy('name')->paginate($request->get('per_page', 15));

        if ($request->wantsJson()) {
            return response()->json($items);
        }

        return view('restaurant.inventory', compact('restaurant', 'items'));
    }

    public function store(StoreInventoryItemRequest $request, Restaurant $restaurant = null)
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

        // Map form fields to model fields
        if (isset($validated['current_quantity'])) {
            $validated['current_stock'] = $validated['current_quantity'];
            unset($validated['current_quantity']);
        }
        if (isset($validated['reorder_level'])) {
            $validated['minimum_stock'] = $validated['reorder_level'];
            unset($validated['reorder_level']);
        }
        if (isset($validated['unit_cost'])) {
            $validated['unit_price'] = $validated['unit_cost'];
            unset($validated['unit_cost']);
        }

        $item = InventoryItem::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Inventory item created successfully', 'item' => $item->load('supplier')], 201);
        }

        return redirect()->back()->with('success', 'Inventory item created successfully.');
    }

    public function show(Request $request, Restaurant $restaurant = null, InventoryItem $inventoryItem = null)
    {
        if (!$restaurant && $inventoryItem) {
            $restaurant = $inventoryItem->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        if (!$inventoryItem && $request->has('id')) {
            $inventoryItem = InventoryItem::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$inventoryItem || $inventoryItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Inventory item not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        return response()->json($inventoryItem->load(['supplier', 'transactions' => fn($q) => $q->latest()->limit(10)]));
    }

    public function update(UpdateInventoryItemRequest $request, Restaurant $restaurant = null, InventoryItem $inventoryItem = null)
    {
        if (!$restaurant && $inventoryItem) {
            $restaurant = $inventoryItem->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$inventoryItem && $request->has('id')) {
            $inventoryItem = InventoryItem::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$inventoryItem || $inventoryItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Inventory item not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $validated = $request->validated();

        // Map form fields to model fields
        if (isset($validated['current_quantity'])) {
            $validated['current_stock'] = $validated['current_quantity'];
            unset($validated['current_quantity']);
        }
        if (isset($validated['reorder_level'])) {
            $validated['minimum_stock'] = $validated['reorder_level'];
            unset($validated['reorder_level']);
        }
        if (isset($validated['unit_cost'])) {
            $validated['unit_price'] = $validated['unit_cost'];
            unset($validated['unit_cost']);
        }

        $inventoryItem->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Inventory item updated successfully', 'item' => $inventoryItem->load('supplier')]);
        }

        return redirect()->back()->with('success', 'Inventory item updated successfully.');
    }

    public function destroy(Request $request, Restaurant $restaurant = null, InventoryItem $inventoryItem = null)
    {
        if (!$restaurant && $inventoryItem) {
            $restaurant = $inventoryItem->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$inventoryItem && $request->has('id')) {
            $inventoryItem = InventoryItem::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$inventoryItem || $inventoryItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Inventory item not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $inventoryItem->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Inventory item deleted successfully'], 200);
        }

        return redirect()->back()->with('success', 'Inventory item deleted successfully.');
    }

    public function adjustStock(Request $request, Restaurant $restaurant = null, InventoryItem $inventoryItem = null)
    {
        if (!$restaurant && $inventoryItem) {
            $restaurant = $inventoryItem->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        if (!$inventoryItem && $request->has('id')) {
            $inventoryItem = InventoryItem::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$inventoryItem || $inventoryItem->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Inventory item not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $validated = $request->validate([
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|numeric',
            'reason' => 'nullable|string',
            'reference' => 'nullable|string'
        ]);

        // Update stock based on transaction type
        $quantity = $validated['quantity'];
        if ($validated['type'] === 'in') {
            $inventoryItem->current_stock += $quantity;
        } elseif ($validated['type'] === 'out') {
            $inventoryItem->current_stock = max(0, $inventoryItem->current_stock - $quantity);
        } else {
            $inventoryItem->current_stock = $quantity;
        }
        $inventoryItem->save();

        InventoryTransaction::create([
            'inventory_item_id' => $inventoryItem->id,
            'type' => $validated['type'],
            'quantity' => $quantity,
            'unit_cost' => $inventoryItem->unit_price,
            'reason' => $validated['reason'] ?? null,
            'reference' => $validated['reference'] ?? null
        ]);

        return response()->json(['message' => 'Stock adjusted successfully', 'item' => $inventoryItem->load('supplier')]);
    }

    public function lowStock(Request $request, Restaurant $restaurant = null)
    {
        if (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $items = InventoryItem::where('restaurant_id', $restaurant->id)
            ->whereColumn('current_stock', '<=', 'minimum_stock')
            ->with('supplier')
            ->orderBy('name')
            ->get();

        return response()->json($items);
    }
}
