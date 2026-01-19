<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Support\Facades\Hash;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        // Get the restaurant-owner role
        $restaurantOwnerRole = Role::where('slug', 'restaurant-owner')->first();

        if (!$restaurantOwnerRole) {
            $this->command->error('restaurant-owner role not found. Please run: php artisan tyro:roles');
            return;
        }

        // Create or get restaurant owner
        $owner = User::firstOrCreate(
            ['email' => 'restaurant@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Assign role if not already assigned
        if (!$owner->hasRole('restaurant-owner')) {
            $owner->assignRole($restaurantOwnerRole);
        }

        // Create restaurant if doesn't exist
        if (!Restaurant::where('email', 'contact@grandrestaurant.com')->exists()) {
            Restaurant::create([
                'name' => 'The Grand Restaurant',
                'slug' => 'the-grand-restaurant',
                'description' => 'A fine dining experience with authentic cuisine',
                'email' => 'contact@grandrestaurant.com',
                'phone' => '+1234567890',
                'address' => '123 Main Street',
                'city' => 'New York',
                'state' => 'NY',
                'country' => 'USA',
                'postal_code' => '10001',
                'owner_id' => $owner->id,
                'status' => 'active',
                'opening_time' => '10:00',
                'closing_time' => '22:00',
            ]);
        }

        // Create second restaurant
        $owner2 = User::firstOrCreate(
            ['email' => 'bistro@example.com'],
            [
                'name' => 'Jane Smith',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        if (!$owner2->hasRole('restaurant-owner')) {
            $owner2->assignRole($restaurantOwnerRole);
        }

        if (!Restaurant::where('email', 'hello@cozybistro.com')->exists()) {
            Restaurant::create([
                'name' => 'Cozy Bistro',
                'slug' => 'cozy-bistro',
                'description' => 'Your neighborhood bistro with comfort food',
                'email' => 'hello@cozybistro.com',
                'phone' => '+1987654321',
                'address' => '456 Oak Avenue',
                'city' => 'Los Angeles',
                'state' => 'CA',
                'country' => 'USA',
                'postal_code' => '90001',
                'owner_id' => $owner2->id,
                'status' => 'active',
                'opening_time' => '09:00',
                'closing_time' => '21:00',
            ]);
        }
    }
}
