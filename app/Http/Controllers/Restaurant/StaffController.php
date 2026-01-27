<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StaffController extends Controller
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

        $staff = $restaurant->staff()
            ->with('user')
            ->when(request('role'), fn($q, $role) => $q->where('role', $role))
            ->when(request('is_active'), fn($q, $active) => $q->where('is_active', $active))
            ->get();

        if ($request->wantsJson()) {
            return response()->json($staff);
        }

        return view('restaurant.staff', compact('restaurant', 'staff'));
    }

    public function store(Request $request, Restaurant $restaurant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:manager,waiter,chef,cashier,delivery',
            'hired_date' => 'required|date',
            'hourly_rate' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'] ?? Str::random(12)),
            'email_verified_at' => now(),
        ]);

        $staffRole = Role::where('name', 'staff')->firstOrFail();
        $user->assignRole($staffRole);

        $assignment = $restaurant->staff()->create([
            'user_id' => $user->id,
            'role' => $validated['role'],
            'hired_date' => $validated['hired_date'],
            'hourly_rate' => $validated['hourly_rate'] ?? null,
            'commission_rate' => $validated['commission_rate'] ?? null,
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Staff member created',
            'staff' => $assignment->load('user')
        ], 201);
    }

    public function show(Restaurant $restaurant, $id)
    {
        $staff = $restaurant->staff()->with('user')->findOrFail($id);
        return response()->json($staff);
    }

    public function update(Request $request, Restaurant $restaurant, $id)
    {
        $staff = $restaurant->staff()->findOrFail($id);

        $validated = $request->validate([
            'role' => 'sometimes|in:manager,waiter,chef,cashier,delivery',
            'is_active' => 'boolean',
            'hourly_rate' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $staff->update($validated);

        return response()->json(['message' => 'Updated', 'staff' => $staff]);
    }

    public function destroy(Restaurant $restaurant, $id)
    {
        $staff = $restaurant->staff()->findOrFail($id);
        $staff->update(['is_active' => false]);

        return response()->json(['message' => 'Staff member deactivated']);
    }
}
