<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class RestaurantTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $restaurants = Restaurant::whereIn('email', [
            'contact@grandrestaurant.com',
            'hello@cozybistro.com',
        ])->get();

        if ($restaurants->isEmpty()) {
            $this->command->warn('No restaurants found. Run RestaurantSeeder first.');

            return;
        }

        foreach ($restaurants as $restaurant) {
            $tables = [
                ['table_number' => '1', 'capacity' => 2, 'area' => 'Indoor', 'status' => 'available'],
                ['table_number' => '2', 'capacity' => 2, 'area' => 'Indoor', 'status' => 'available'],
                ['table_number' => '3', 'capacity' => 4, 'area' => 'Indoor', 'status' => 'available'],
                ['table_number' => '4', 'capacity' => 4, 'area' => 'Indoor', 'status' => 'occupied'],
                ['table_number' => '5', 'capacity' => 6, 'area' => 'Indoor', 'status' => 'available'],
                ['table_number' => '6', 'capacity' => 2, 'area' => 'Outdoor', 'status' => 'available'],
                ['table_number' => '7', 'capacity' => 4, 'area' => 'Outdoor', 'status' => 'available'],
                ['table_number' => '8', 'capacity' => 8, 'area' => 'VIP', 'status' => 'available'],
                ['table_number' => '9', 'capacity' => 4, 'area' => 'VIP', 'status' => 'reserved'],
                ['table_number' => '10', 'capacity' => 2, 'area' => 'Indoor', 'status' => 'maintenance'],
            ];

            foreach ($tables as $table) {
                RestaurantTable::firstOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'table_number' => $table['table_number'],
                    ],
                    [
                        'capacity' => $table['capacity'],
                        'area' => $table['area'],
                        'status' => $table['status'],
                    ]
                );
            }
        }
    }
}
