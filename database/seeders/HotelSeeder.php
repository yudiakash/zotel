<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\RoomType;
use App\Models\Inventory;
use App\Models\Price;
use App\Models\Discount;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        // ROOM TYPES
        $standard = RoomType::create([
            'name' => 'Standard',
            'total_rooms' => 5,
            'max_adults' => 3
        ]);

        $deluxe = RoomType::create([
            'name' => 'Deluxe',
            'total_rooms' => 5,
            'max_adults' => 3
        ]);

        $startDate = Carbon::today();
        $days = 60;

        for ($i = 0; $i < $days; $i++) {

            $date = $startDate->copy()->addDays($i);

            $isWeekend = $date->isWeekend();

            // INVENTORY LOGIC (simulate random booking pressure)
            $standardInventory = rand(2,5);
            $deluxeInventory = rand(1,5);

            Inventory::insert([
                [
                    'room_type_id' => $standard->id,
                    'date' => $date,
                    'available_rooms' => $standardInventory,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'room_type_id' => $deluxe->id,
                    'date' => $date,
                    'available_rooms' => $deluxeInventory,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // PRICING LOGIC
            $standardBase = $isWeekend ? 2600 : 2200;
            $deluxeBase = $isWeekend ? 3600 : 3000;

            Price::insert([
                [
                    'room_type_id' => $standard->id,
                    'date' => $date,
                    'room_only_price' => $standardBase,
                    'breakfast_price' => $standardBase + 400,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'room_type_id' => $deluxe->id,
                    'date' => $date,
                    'room_only_price' => $deluxeBase,
                    'breakfast_price' => $deluxeBase + 500,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }

        // DISCOUNTS

        Discount::create([
            'type' => 'long_stay',
            'days_threshold' => 3,
            'percentage' => 10
        ]);

        Discount::create([
            'type' => 'last_minute',
            'valid_before_days' => 2,
            'percentage' => 15
        ]);
    }
}