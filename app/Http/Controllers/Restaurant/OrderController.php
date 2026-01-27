<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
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

        $orders = $restaurant->orders()
            ->with(['items.foodItem', 'table', 'creator', 'server'])
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
            ->when($request->order_type, fn($q, $type) => $q->where('order_type', $type))
            ->when($request->date, fn($q, $date) => $q->whereDate('created_at', $date))
            ->latest()
            ->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($orders);
        }

        return view('restaurant.orders', compact('restaurant', 'orders'));
    }

    public function store(Request $request, Restaurant $restaurant)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:dine_in,takeaway,delivery',
            'table_id' => 'nullable|exists:restaurant_tables,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.food_item_id' => 'required|exists:food_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.special_instructions' => 'nullable|string',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $order = $restaurant->orders()->create([
                'order_type' => $validated['order_type'],
                'table_id' => $validated['table_id'] ?? null,
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'status' => 'pending',
                'subtotal' => 0,
                'tax_amount' => $validated['tax_amount'] ?? 0,
                'discount_amount' => $validated['discount_amount'] ?? 0,
                'tip_amount' => 0,
                'total_amount' => 0,
                'payment_status' => 'unpaid',
                'created_by' => $request->user()->id,
            ]);

            foreach ($validated['items'] as $item) {
                $order->items()->create($item);
            }

            $order->calculateTotals();

            if ($order->table_id) {
                $order->table->update(['status' => 'occupied']);
            }

            DB::commit();
            return response()->json(['message' => 'Order created', 'order' => $order->load('items.foodItem')], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(Restaurant $restaurant, Order $order)
    {
        if ($order->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json($order->load(['items.foodItem', 'table', 'payments']));
    }

    public function update(Request $request, Restaurant $restaurant, Order $order)
    {
        if ($order->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'status' => 'sometimes|in:pending,confirmed,preparing,ready,served,completed,cancelled',
            'served_by' => 'nullable|exists:users,id',
        ]);

        $order->update($validated);

        if (isset($validated['status']) && $validated['status'] === 'completed') {
            $order->update(['completed_at' => now()]);
            if ($order->table_id) {
                $order->table->update(['status' => 'available']);
            }
        }

        return response()->json(['message' => 'Updated', 'order' => $order]);
    }

    public function destroy(Restaurant $restaurant, Order $order)
    {
        if ($order->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $order->update(['status' => 'cancelled']);
        if ($order->table_id) {
            $order->table->update(['status' => 'available']);
        }

        return response()->json(['message' => 'Cancelled']);
    }
}
