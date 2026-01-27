<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\TableBooking;
use App\Models\Restaurant;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TableBookingController extends Controller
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

        $query = TableBooking::where('restaurant_id', $restaurant->id)
            ->with(['table', 'creator']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date')) {
            $date = Carbon::parse($request->date);
            $query->whereDate('booking_date', $date);
        }

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->search . '%')
                    ->orWhere('customer_phone', 'like', '%' . $request->search . '%')
                    ->orWhere('customer_email', 'like', '%' . $request->search . '%');
            });
        }

        $bookings = $query->orderBy('booking_date')
            ->orderBy('booking_time')
            ->paginate($request->get('per_page', 15));

        if ($request->wantsJson()) {
            return response()->json($bookings);
        }

        return view('restaurant.bookings', compact('restaurant', 'bookings'));
    }

    public function store(StoreBookingRequest $request, Restaurant $restaurant = null)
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
        $validated['guest_count'] = $validated['party_size'] ?? 1;
        $validated['created_by'] = auth()->id();

        // Check table capacity
        $table = RestaurantTable::where('restaurant_id', $restaurant->id)
            ->findOrFail($validated['table_id']);

        if ($validated['guest_count'] > $table->capacity) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Party size exceeds table capacity'
                ], 422);
            }
            return back()->withErrors(['party_size' => 'Party size exceeds table capacity.']);
        }

        // Check for conflicting bookings
        $bookingDateTime = Carbon::parse($validated['booking_date'] . ' ' . $validated['booking_time']);
        $duration = (int) ($validated['duration'] ?? 120); // Default 2 hours, ensure integer
        $conflictStart = $bookingDateTime->copy()->subMinutes($duration);
        $conflictEnd = $bookingDateTime->copy()->addMinutes($duration);

        $hasConflict = TableBooking::where('table_id', $validated['table_id'])
            ->where('restaurant_id', $restaurant->id)
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($conflictStart, $conflictEnd, $validated) {
                $q->whereDate('booking_date', $validated['booking_date'])
                    ->where(function ($q2) use ($conflictStart, $conflictEnd) {
                        $q2->whereTime('booking_time', '>=', $conflictStart->format('H:i:s'))
                            ->whereTime('booking_time', '<=', $conflictEnd->format('H:i:s'));
                    });
            })
            ->exists();

        if ($hasConflict) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Table is already booked for this time slot'
                ], 422);
            }
            return back()->withErrors(['booking_time' => 'Table is already booked for this time slot.']);
        }

        $booking = TableBooking::create($validated);

        // Update table status if booking is for today
        if ($bookingDateTime->isToday() && $bookingDateTime->isFuture()) {
            $table->update(['status' => 'reserved']);
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Booking created successfully', 'booking' => $booking->load(['table', 'creator'])], 201);
        }

        return redirect()->back()->with('success', 'Booking created successfully.');
    }

    public function show(Request $request, Restaurant $restaurant = null, TableBooking $tableBooking = null)
    {
        if (!$restaurant && $tableBooking) {
            $restaurant = $tableBooking->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        if (!$tableBooking && $request->has('id')) {
            $tableBooking = TableBooking::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$tableBooking || $tableBooking->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        return response()->json($tableBooking->load(['table', 'creator']));
    }

    public function update(UpdateBookingRequest $request, Restaurant $restaurant = null, TableBooking $tableBooking = null)
    {
        if (!$restaurant && $tableBooking) {
            $restaurant = $tableBooking->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$tableBooking && $request->has('id')) {
            $tableBooking = TableBooking::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$tableBooking || $tableBooking->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $validated = $request->validated();

        // Map party_size to guest_count
        if (isset($validated['party_size'])) {
            $validated['guest_count'] = $validated['party_size'];
            unset($validated['party_size']);
        }

        // Check table capacity if table_id or party_size changed
        if (isset($validated['table_id']) || isset($validated['guest_count'])) {
            $tableId = $validated['table_id'] ?? $tableBooking->table_id;
            $guestCount = $validated['guest_count'] ?? $tableBooking->guest_count;

            $table = RestaurantTable::where('restaurant_id', $restaurant->id)
                ->findOrFail($tableId);

            if ($guestCount > $table->capacity) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'message' => 'Party size exceeds table capacity'
                    ], 422);
                }
                return back()->withErrors(['party_size' => 'Party size exceeds table capacity.']);
            }
        }

        $tableBooking->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Booking updated successfully', 'booking' => $tableBooking->load(['table', 'creator'])]);
        }

        return redirect()->back()->with('success', 'Booking updated successfully.');
    }

    public function destroy(Request $request, Restaurant $restaurant = null, TableBooking $tableBooking = null)
    {
        if (!$restaurant && $tableBooking) {
            $restaurant = $tableBooking->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Restaurant not found'], 404)
                : back()->with('error', 'Restaurant not found.');
        }

        if (!$tableBooking && $request->has('id')) {
            $tableBooking = TableBooking::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$tableBooking || $tableBooking->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $tableBooking->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Booking deleted successfully'], 200);
        }

        return redirect()->back()->with('success', 'Booking deleted successfully.');
    }

    public function updateStatus(Request $request, Restaurant $restaurant = null, TableBooking $tableBooking = null)
    {
        if (!$restaurant && $tableBooking) {
            $restaurant = $tableBooking->restaurant;
        } elseif (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        if (!$tableBooking && $request->has('id')) {
            $tableBooking = TableBooking::where('restaurant_id', $restaurant->id)
                ->findOrFail($request->id);
        }

        if (!$tableBooking || $tableBooking->restaurant_id !== $restaurant->id) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,seated,completed,cancelled,no_show'
        ]);

        $tableBooking->update($validated);

        // Update table status based on booking status
        $table = $tableBooking->table;
        if ($table) {
            if ($validated['status'] === 'seated') {
                $table->update(['status' => 'occupied']);
            } elseif (in_array($validated['status'], ['completed', 'cancelled', 'no_show'])) {
                $table->update(['status' => 'available']);
            }
        }

        return response()->json(['message' => 'Booking status updated', 'booking' => $tableBooking->load('table')]);
    }

    public function upcoming(Request $request, Restaurant $restaurant = null)
    {
        if (!$restaurant) {
            $restaurant = $this->getWebRestaurant();
        }

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        $this->authorizeRestaurantAccess($restaurant);

        $bookings = TableBooking::where('restaurant_id', $restaurant->id)
            ->with(['table', 'creator'])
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
