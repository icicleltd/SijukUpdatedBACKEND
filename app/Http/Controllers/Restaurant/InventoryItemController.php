<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;

class InventoryItemController extends Controller
{
    use \App\Traits\ResolvesRestaurant;
    use \Illuminate\Foundation\Validation\ValidatesRequests;

    public function index(Request $request, ?\App\Models\Restaurant $restaurant = null)
    {
        if (!$restaurant) {
             // Try to get from route if not injected (e.g. if binding failed or not set)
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

        $query = InventoryItem::where('restaurant_id', $restaurant->id)
            ->with('supplier');

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('low_stock') && $request->low_stock) {
            $query->whereRaw('current_quantity <= reorder_level');
        }

        $items = $query->orderBy('name')->paginate($request->get('per_page', 15));

        if ($request->wantsJson()) {
            return response()->json($items);
        }

        return view('restaurant.inventory', compact('restaurant', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|unique:inventory_items,sku',
            'unit' => 'required|string|max:50',
            'current_quantity' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0'
        ]);

        $item = InventoryItem::create($validated);

        return response()->json($item, 201);
    }

    public function show($restaurantId, $id)
    {
        $item = InventoryItem::where('restaurant_id', $restaurantId)
            ->with(['supplier', 'transactions' => fn($q) => $q->latest()->limit(10)])
            ->findOrFail($id);

        return response()->json($item);
    }

    public function update(Request $request, $restaurantId, $id)
    {
        $item = InventoryItem::where('restaurant_id', $restaurantId)->findOrFail($id);

        $validated = $request->validate([
            'supplier_id' => 'nullable|exists:suppliers,id',
            'name' => 'sometimes|required|string|max:255',
            'sku' => 'sometimes|string|unique:inventory_items,sku,' . $id,
            'unit' => 'sometimes|required|string|max:50',
            'reorder_level' => 'sometimes|required|numeric|min:0',
            'unit_cost' => 'sometimes|required|numeric|min:0'
        ]);

        $item->update($validated);

        return response()->json($item);
    }

    public function destroy($restaurantId, $id)
    {
        $item = InventoryItem::where('restaurant_id', $restaurantId)->findOrFail($id);
        $item->delete();

        return response()->json(null, 204);
    }

    public function adjustStock(Request $request, $restaurantId, $id)
    {
        $item = InventoryItem::where('restaurant_id', $restaurantId)->findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|numeric',
            'reason' => 'nullable|string',
            'reference' => 'nullable|string'
        ]);

        InventoryTransaction::create([
            'inventory_item_id' => $item->id,
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'unit_cost' => $item->unit_cost,
            'reason' => $validated['reason'] ?? null,
            'reference' => $validated['reference'] ?? null
        ]);

        // Reload item to get updated quantity
        $item->refresh();

        return response()->json($item);
    }

    public function lowStock($restaurantId)
    {
        $items = InventoryItem::where('restaurant_id', $restaurantId)
            ->whereRaw('current_quantity <= reorder_level')
            ->with('supplier')
            ->orderBy('name')
            ->get();

        return response()->json($items);
    }
}
