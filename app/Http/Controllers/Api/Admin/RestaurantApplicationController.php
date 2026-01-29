<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\RestaurantApplication;
use App\Models\User;
use App\Notifications\RestaurantApplicationAccepted;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RestaurantApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:super-admin');
    }

    /**
     * Display a listing of restaurant applications.
     */
    public function index(Request $request): JsonResponse
    {
        $query = RestaurantApplication::with('reviewer:id,name,email')
            ->latest();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('restaurant_name', 'like', "%{$search}%")
                    ->orWhere('restaurant_email', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%")
                    ->orWhere('owner_email', 'like', "%{$search}%");
            });
        }

        $applications = $query->paginate($request->per_page ?? 15);

        return response()->json($applications);
    }

    /**
     * Display the specified restaurant application.
     */
    public function show(RestaurantApplication $restaurantApplication): JsonResponse
    {
        $restaurantApplication->load('reviewer:id,name,email');

        return response()->json($restaurantApplication);
    }

    /**
     * Accept a restaurant application.
     */
    public function accept(Request $request, RestaurantApplication $restaurantApplication): JsonResponse
    {
        if ($restaurantApplication->status !== 'pending') {
            return response()->json([
                'message' => 'Application has already been processed'
            ], 422);
        }

        $validated = $request->validate([
            'owner_password' => 'nullable|string|min:8',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
        ]);

        DB::beginTransaction();
        try {
            // Generate password
            $plainPassword = $validated['owner_password'] ?? Str::random(12);

            // Create owner account
            $owner = User::create([
                'name' => $restaurantApplication->owner_name,
                'email' => $restaurantApplication->owner_email,
                'password' => Hash::make($plainPassword),
                'email_verified_at' => now(),
            ]);

            // Assign restaurant-owner role
            $role = Role::where('slug', 'restaurant-owner')->first();
            if ($role) {
                $owner->assignRole($role);
            }

            // Create restaurant
            $restaurant = Restaurant::create([
                'name' => $restaurantApplication->restaurant_name,
                'email' => $restaurantApplication->restaurant_email,
                'phone' => $restaurantApplication->restaurant_phone,
                'address' => $restaurantApplication->restaurant_address,
                'city' => $restaurantApplication->restaurant_city,
                'state' => $restaurantApplication->restaurant_state,
                'country' => $restaurantApplication->restaurant_country,
                'postal_code' => $restaurantApplication->restaurant_postal_code,
                'description' => $restaurantApplication->restaurant_description,
                'owner_id' => $owner->id,
                'status' => 'active',
                'opening_time' => $validated['opening_time'] ?? null,
                'closing_time' => $validated['closing_time'] ?? null,
            ]);

            // Update application status
            $restaurantApplication->update([
                'status' => 'accepted',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            DB::commit();

            // Send email notification with credentials
            $owner->notify(new RestaurantApplicationAccepted(
                $restaurant,
                $owner,
                $plainPassword
            ));

            return response()->json([
                'message' => 'Restaurant application accepted successfully',
                'restaurant' => $restaurant->load('owner'),
                'owner' => [
                    'email' => $owner->email,
                    'password' => $plainPassword,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to accept application: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject a restaurant application.
     */
    public function reject(Request $request, RestaurantApplication $restaurantApplication): JsonResponse
    {
        if ($restaurantApplication->status !== 'pending') {
            return response()->json([
                'message' => 'Application has already been processed'
            ], 422);
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $restaurantApplication->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Restaurant application rejected successfully',
            'application' => $restaurantApplication,
        ]);
    }
}
