<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\TableBooking;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TableBookingController extends Controller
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

        $query = TableBooking::whereHas('table', function ($q) use ($restaurant) {
            $q->where('restaurant_id', $restaurant->id);
        })->with(['table', 'customer']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date')) {
            $date = Carbon::parse($request->date);
            $query->whereDate('booking_date', $date);
        }

        $bookings = $query->orderBy('booking_date')
            ->orderBy('booking_time')
            ->paginate($request->get('per_page', 15));

        if ($request->wantsJson()) {
            return response()->json($bookings);
        }

        return view('restaurant.bookings', compact('restaurant', 'bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:restaurant_tables,id',
            'customer_id' => 'nullable|exists:users,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|date_format:H:i',
            'party_size' => 'required|integer|min:1',
            'special_requests' => 'nullable|string'
        ]);

        // Check table capacity
        $table = RestaurantTable::findOrFail($validated['table_id']);
        if ($validated['party_size'] > $table->capacity) {
            return response()->json([
                'message' => 'Party size exceeds table capacity'
            ], 422);
        }

        // Check for conflicting bookings (within 2 hours)
        $bookingDateTime = Carbon::parse($validated['booking_date'] . ' ' . $validated['booking_time']);
        $conflictStart = $bookingDateTime->copy()->subHours(2);
        $conflictEnd = $bookingDateTime->copy()->addHours(2);

        $hasConflict = TableBooking::where('table_id', $validated['table_id'])
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($conflictStart, $conflictEnd) {
                $q->whereBetween('booking_date', [$conflictStart->toDateString(), $conflictEnd->toDateString()])
                    ->where(function ($q2) use ($conflictStart, $conflictEnd) {
                        $q2->whereBetween('booking_time', [$conflictStart->format('H:i'), $conflictEnd->format('H:i')]);
                    });
            })
            ->exists();

        if ($hasConflict) {
            return response()->json([
                'message' => 'Table is already booked for this time slot'
            ], 422);
        }

        $booking = TableBooking::create($validated);

        // Update table status if booking is for today
        if ($bookingDateTime->isToday() && $bookingDateTime->isFuture()) {
            $table->update(['status' => 'reserved']);
        }

        return response()->json($booking->load(['table', 'customer']), 201);
    }

    public function show($restaurantId, $id)
    {
        $booking = TableBooking::whereHas('table', function ($q) use ($restaurantId) {
            $q->where('restaurant_id', $restaurantId);
        })->with(['table', 'customer'])->findOrFail($id);

        return response()->json($booking);
    }

    public function update(Request $request, $restaurantId, $id)
    {
        $booking = TableBooking::whereHas('table', function ($q) use ($restaurantId) {
            $q->where('restaurant_id', $restaurantId);
        })->findOrFail($id);

        $validated = $request->validate([
            'table_id' => 'sometimes|exists:restaurant_tables,id',
            'customer_name' => 'sometimes|string|max:255',
            'customer_phone' => 'sometimes|string|max:20',
            'customer_email' => 'nullable|email',
            'booking_date' => 'sometimes|date|after_or_equal:today',
            'booking_time' => 'sometimes|date_format:H:i',
            'party_size' => 'sometimes|integer|min:1',
            'special_requests' => 'nullable|string',
            'status' => 'sometimes|in:pending,confirmed,seated,completed,cancelled,no_show'
        ]);

        $booking->update($validated);

        return response()->json($booking->load(['table', 'customer']));
    }

    public function destroy($restaurantId, $id)
    {
        $booking = TableBooking::whereHas('table', function ($q) use ($restaurantId) {
            $q->where('restaurant_id', $restaurantId);
        })->findOrFail($id);

        $booking->delete();

        return response()->json(null, 204);
    }

    public function updateStatus(Request $request, $restaurantId, $id)
    {
        $booking = TableBooking::whereHas('table', function ($q) use ($restaurantId) {
            $q->where('restaurant_id', $restaurantId);
        })->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,seated,completed,cancelled,no_show'
        ]);

        $booking->update($validated);

        // Update table status based on booking status
        $table = $booking->table;
        if ($validated['status'] === 'seated') {
            $table->update(['status' => 'occupied']);
        } elseif (in_array($validated['status'], ['completed', 'cancelled', 'no_show'])) {
            $table->update(['status' => 'available']);
        }

        return response()->json($booking->load('table'));
    }

    public function upcoming($restaurantId)
    {
        $bookings = TableBooking::whereHas('table', function ($q) use ($restaurantId) {
            $q->where('restaurant_id', $restaurantId);
        })
            ->with(['table', 'customer'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($q) {
                $q->where('booking_date', '>', Carbon::today())
                    ->orWhere(function ($q2) {
                        $q2->whereDate('booking_date', Carbon::today())
                            ->whereTime('booking_time', '>', Carbon::now()->format('H:i'));
                    });
            })
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->limit(10)
            ->get();

        return response()->json($bookings);
    }
}
