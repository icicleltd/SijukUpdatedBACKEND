<?php

namespace App\Traits;

use App\Models\Restaurant;

trait ResolvesRestaurant
{
    protected function getWebRestaurant()
    {
        $user = auth()->user();

        // Check if restaurant ID is stored in session
        if (session()->has('active_restaurant_id')) {
            $restaurant = Restaurant::find(session('active_restaurant_id'));
            if ($restaurant) {
                return $restaurant;
            }
        }

        // Restaurant owner - get their restaurant
        if ($user->hasRole('restaurant-owner')) {
            $restaurant = Restaurant::where('owner_id', $user->id)->first();
            if ($restaurant) {
                session(['active_restaurant_id' => $restaurant->id]);
                return $restaurant;
            }
        }

        // Staff - get restaurant from staff assignment
        if ($user->hasRole('staff')) {
            $assignment = $user->staffAssignments()->first();
            $restaurant = $assignment ? $assignment->restaurant : null;
            if ($restaurant) {
                session(['active_restaurant_id' => $restaurant->id]);
                return $restaurant;
            }
        }

        // Super admin - get first restaurant or show selection
        if ($user->hasRole('super-admin')) {
            $restaurant = Restaurant::first();
            if ($restaurant) {
                session(['active_restaurant_id' => $restaurant->id]);
                return $restaurant;
            }
        }

        return null;
    }
}
