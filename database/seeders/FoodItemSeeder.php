<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use App\Models\FoodCategory;
use App\Models\FoodItem;

class FoodItemSeeder extends Seeder
{
    public function run(): void
    {
        $restaurant = Restaurant::first();

        if (!$restaurant) {
            $this->command->warn('No restaurant found.');
            return;
        }

        $appetizers = FoodCategory::where('slug', 'appetizers')->first();
        $mainCourse = FoodCategory::where('slug', 'main-course')->first();
        $pasta = FoodCategory::where('slug', 'pasta-rice')->first();
        $desserts = FoodCategory::where('slug', 'desserts')->first();
        $beverages = FoodCategory::where('slug', 'beverages')->first();

        if (!$appetizers) return;

        // Appetizers
        FoodItem::create([
            'restaurant_id' => $restaurant->id,
            'category_id' => $appetizers->id,
            'name' => 'Caesar Salad',
            'slug' => 'caesar-salad',
            'description' => 'Fresh romaine lettuce with parmesan and croutons',
            'price' => 8.99,
            'cost_price' => 3.50,
            'preparation_time' => 10,
            'calories' => 250,
            'is_vegetarian' => true,
            'is_available' => true,
        ]);

        FoodItem::create([
            'restaurant_id' => $restaurant->id,
            'category_id' => $appetizers->id,
            'name' => 'Chicken Wings',
            'slug' => 'chicken-wings',
            'description' => 'Crispy wings with your choice of sauce',
            'price' => 12.99,
            'cost_price' => 5.00,
            'preparation_time' => 20,
            'calories' => 450,
            'spice_level' => 'medium',
            'is_available' => true,
        ]);

        // Main Course
        if ($mainCourse) {
            FoodItem::create([
                'restaurant_id' => $restaurant->id,
                'category_id' => $mainCourse->id,
                'name' => 'Grilled Steak',
                'slug' => 'grilled-steak',
                'description' => 'Premium beef steak grilled to perfection',
                'price' => 29.99,
                'cost_price' => 15.00,
                'preparation_time' => 25,
                'calories' => 650,
                'is_featured' => true,
                'is_available' => true,
            ]);

            FoodItem::create([
                'restaurant_id' => $restaurant->id,
                'category_id' => $mainCourse->id,
                'name' => 'Grilled Salmon',
                'slug' => 'grilled-salmon',
                'description' => 'Fresh Atlantic salmon with herbs',
                'price' => 24.99,
                'cost_price' => 12.00,
                'preparation_time' => 20,
                'calories' => 550,
                'is_featured' => true,
                'is_available' => true,
            ]);
        }

        // Pasta
        if ($pasta) {
            FoodItem::create([
                'restaurant_id' => $restaurant->id,
                'category_id' => $pasta->id,
                'name' => 'Spaghetti Carbonara',
                'slug' => 'spaghetti-carbonara',
                'description' => 'Classic Italian pasta with bacon and cream',
                'price' => 16.99,
                'cost_price' => 6.00,
                'preparation_time' => 15,
                'calories' => 750,
                'is_available' => true,
            ]);
        }

        // Desserts
        if ($desserts) {
            FoodItem::create([
                'restaurant_id' => $restaurant->id,
                'category_id' => $desserts->id,
                'name' => 'Chocolate Cake',
                'slug' => 'chocolate-cake',
                'description' => 'Rich chocolate layer cake',
                'price' => 7.99,
                'cost_price' => 2.50,
                'preparation_time' => 5,
                'calories' => 450,
                'is_vegetarian' => true,
                'is_available' => true,
            ]);
        }

        // Beverages
        if ($beverages) {
            FoodItem::create([
                'restaurant_id' => $restaurant->id,
                'category_id' => $beverages->id,
                'name' => 'Fresh Orange Juice',
                'slug' => 'orange-juice',
                'description' => 'Freshly squeezed orange juice',
                'price' => 4.99,
                'cost_price' => 1.50,
                'preparation_time' => 5,
                'calories' => 120,
                'is_vegetarian' => true,
                'is_vegan' => true,
                'is_available' => true,
            ]);
        }
    }
}
