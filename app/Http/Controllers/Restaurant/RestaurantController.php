<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class RestaurantController extends Controller
{
    /**
     * Display a listing of restaurants.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Super admin can see all restaurants
        if ($user->hasRole('super-admin')) {
            $restaurants = Restaurant::with('owner')
                ->when($request->status, fn($q, $status) => $q->where('status', $status))
                ->when(
                    $request->search,
                    fn($q, $search) =>
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                )
                ->latest()
                ->paginate(15);
        } else {
            // Restaurant owners can only see their own restaurants
            $restaurants = $user->ownedRestaurants()
                ->with('owner')
                ->latest()
                ->paginate(15);
        }

        return response()->json($restaurants);
    }

    /**
     * Store a newly created restaurant (Super Admin only).
     */
    public function store(Request $request)
    {
        // Only super admin can create restaurants
        if (!$request->user()->hasRole('super-admin')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:restaurants,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'owner_email' => 'required|email|unique:users,email',
            'owner_name' => 'required|string|max:255',
            'owner_password' => 'nullable|string|min:8',
        ]);

        DB::beginTransaction();
        try {
            // Handle file uploads
            $logoPath = null;
            $coverImagePath = null;

            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('restaurants/logos', 'public');
            }

            if ($request->hasFile('cover_image')) {
                $coverImagePath = $request->file('cover_image')->store('restaurants/covers', 'public');
            }

            // Generate password
            $plainPassword = $validated['owner_password'] ?? Str::random(12);

            // Create owner account
            $owner = User::create([
                'name' => $validated['owner_name'],
                'email' => $validated['owner_email'],
                'password' => Hash::make($plainPassword),
                'email_verified_at' => now(),
            ]);

            // Assign restaurant-owner role
            $role = Role::where('name', 'restaurant-owner')->first();
            if ($role) {
                $owner->assignRole($role);
            }

            // Create restaurant
            $restaurant = Restaurant::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'state' => $validated['state'] ?? null,
                'country' => $validated['country'],
                'postal_code' => $validated['postal_code'] ?? null,
                'description' => $validated['description'] ?? null,
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'logo' => $logoPath,
                'cover_image' => $coverImagePath,
                'opening_time' => $validated['opening_time'] ?? null,
                'closing_time' => $validated['closing_time'] ?? null,
                'owner_id' => $owner->id,
                'status' => 'active',
            ]);

            DB::commit();

            // Store data in session for the details page
            session([
                'new_restaurant_data' => [
                    'restaurant' => $restaurant->toArray(),
                    'owner' => [
                        'name' => $owner->name,
                        'email' => $owner->email,
                        'password' => $plainPassword,
                    ],
                    'logo_url' => $logoPath ? asset('storage/' . $logoPath) : null,
                    'cover_image_url' => $coverImagePath ? asset('storage/' . $coverImagePath) : null,
                ]
            ]);

            return redirect()->route('restaurant.details');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create restaurant: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified restaurant.
     */
    public function show(Request $request, Restaurant $restaurant)
    {
        $user = $request->user();

        // Check authorization
        if (!$user->hasRole('super-admin') && $restaurant->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $restaurant->load(['owner', 'foodCategories', 'tables', 'staff']);

        return response()->json($restaurant);
    }

    /**
     * Update the specified restaurant.
     */
    public function update(Request $request, Restaurant $restaurant)
    {
        $user = $request->user();

        // Check authorization
        if (!$user->hasRole('super-admin') && $restaurant->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => ['sometimes', 'email', Rule::unique('restaurants')->ignore($restaurant->id)],
            'phone' => 'sometimes|string|max:20',
            'address' => 'sometimes|string',
            'city' => 'sometimes|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'sometimes|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'status' => [Rule::in(['active', 'inactive', 'suspended'])],
            'logo' => 'nullable|string',
            'cover_image' => 'nullable|string',
        ]);

        $restaurant->update($validated);

        return response()->json([
            'message' => 'Restaurant updated successfully',
            'restaurant' => $restaurant
        ]);
    }

    /**
     * Remove the specified restaurant (Super Admin only).
     */
    public function destroy(Request $request, Restaurant $restaurant)
    {
        if (!$request->user()->hasRole('super-admin')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $restaurant->delete();

        return response()->json([
            'message' => 'Restaurant deleted successfully'
        ]);
    }

    /**
     * Get restaurant statistics.
     */
    public function stats(Request $request, Restaurant $restaurant)
    {
        $user = $request->user();

        // Check authorization
        if (!$user->hasRole('super-admin') && $restaurant->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $stats = [
            'total_orders' => $restaurant->orders()->count(),
            'today_orders' => $restaurant->orders()->today()->count(),
            'total_revenue' => $restaurant->orders()->completed()->sum('total_amount'),
            'today_revenue' => $restaurant->orders()->today()->completed()->sum('total_amount'),
            'active_orders' => $restaurant->orders()->active()->count(),
            'total_food_items' => $restaurant->foodItems()->count(),
            'available_food_items' => $restaurant->foodItems()->available()->count(),
            'total_tables' => $restaurant->tables()->count(),
            'available_tables' => $restaurant->tables()->available()->count(),
            'total_staff' => $restaurant->staff()->active()->count(),
            'low_stock_items' => $restaurant->inventoryItems()->lowStock()->count(),
            'today_bookings' => $restaurant->bookings()->today()->count(),
            'pending_bookings' => $restaurant->bookings()->pending()->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Display newly created restaurant details with credentials.
     */
    public function showDetails()
    {
        $data = session('new_restaurant_data');

        if (!$data) {
            return redirect()->route('restaurant.index')
                ->with('error', 'No restaurant data found. The session may have expired.');
        }

        return view('vendor.tyro-dashboard.restaurant.details', compact('data'));
    }

    /**
     * Download restaurant details as PDF.
     */
    public function downloadPdf()
    {
        $data = session('new_restaurant_data');

        if (!$data) {
            return redirect()->route('restaurant.index')
                ->with('error', 'No restaurant data found. The session may have expired.');
        }

        $pdf = Pdf::loadView('vendor.tyro-dashboard.restaurant.pdf', compact('data'));

        $filename = 'restaurant_' . str_replace(' ', '_', $data['restaurant']['name']) . '_' . date('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }
}
