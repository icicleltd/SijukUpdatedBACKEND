<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function menu(Restaurant $restaurant)
    {
        $categories = $restaurant->foodCategories()
            ->active()
            ->with(['foodItems' => fn($q) => $q->available()])
            ->orderBy('sort_order')
            ->get()
            ->map(function ($category) {
                $category->food_items = $category->foodItems->map(function ($item) {
                    // Add image_url attribute
                    $item->image_url = $item->image_url ?? null;
                    return $item;
                });
                return $category;
            });

        return response()->json($categories);
    }

    public function createOrder(Request $request, Restaurant $restaurant)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:dine_in,takeaway,delivery',
            'table_id' => 'nullable|exists:restaurant_tables,id',
            'items' => 'required|array|min:1',
            'items.*.food_item_id' => 'required|exists:food_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'customer_name' => 'nullable|string',
            'customer_phone' => 'nullable|string',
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
                'tax_amount' => 0,
                'total_amount' => 0,
                'payment_status' => 'unpaid',
                'created_by' => $request->user()->id,
            ]);

            foreach ($validated['items'] as $item) {
                $order->items()->create($item);
            }

            $order->calculateTotals();
            DB::commit();

            return response()->json(['message' => 'Order created', 'order' => $order->load('items.foodItem')], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed', 'error' => $e->getMessage()], 500);
        }
    }

    public function checkout(Request $request, Restaurant $restaurant)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|in:cash,card,digital_wallet,bank_transfer',
            'amount' => 'required|numeric|min:0',
            'tip_amount' => 'nullable|numeric|min:0',
        ]);

        $order = $restaurant->orders()->findOrFail($validated['order_id']);

        DB::beginTransaction();
        try {
            if (isset($validated['tip_amount'])) {
                $order->update(['tip_amount' => $validated['tip_amount']]);
                $order->calculateTotals();
            }

            $payment = Payment::create([
                'restaurant_id' => $restaurant->id,
                'order_id' => $order->id,
                'payment_method' => $validated['payment_method'],
                'amount' => $validated['amount'],
                'status' => 'completed',
                'paid_at' => now(),
                'created_by' => $request->user()->id,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Payment processed',
                'payment' => $payment,
                'order' => $order->fresh(['payments'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Payment failed', 'error' => $e->getMessage()], 500);
        }
    }

    public function activeOrders(Restaurant $restaurant)
    {
        $orders = $restaurant->orders()
            ->active()
            ->with(['items.foodItem', 'table'])
            ->latest()
            ->get();

        return response()->json($orders);
    }
}
