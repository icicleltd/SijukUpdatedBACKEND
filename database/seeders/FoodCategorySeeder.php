<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use App\Models\FoodCategory;

class FoodCategorySeeder extends Seeder
{
    public function run(): void
    {
        $restaurant = Restaurant::first();

        if (!$restaurant) {
            $this->command->warn('No restaurant found. Run RestaurantSeeder first.');
            return;
        }

        $categories = [
            ['name' => 'Appetizers', 'slug' => 'appetizers', 'sort_order' => 1],
            ['name' => 'Main Course', 'slug' => 'main-course', 'sort_order' => 2],
            ['name' => 'Pasta & Rice', 'slug' => 'pasta-rice', 'sort_order' => 3],
            ['name' => 'Seafood', 'slug' => 'seafood', 'sort_order' => 4],
            ['name' => 'Desserts', 'slug' => 'desserts', 'sort_order' => 5],
            ['name' => 'Beverages', 'slug' => 'beverages', 'sort_order' => 6],
        ];

        foreach ($categories as $category) {
            FoodCategory::create([
                'restaurant_id' => $restaurant->id,
                'name' => $category['name'],
                'slug' => $category['slug'],
                'sort_order' => $category['sort_order'],
                'is_active' => true,
            ]);
        }
    }
}
