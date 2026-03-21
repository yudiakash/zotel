<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;
use App\Models\RatePlan;
use App\Models\Inventory;
use App\Models\Price;
use App\Models\DiscountRule;
use Carbon\Carbon;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        // ---------------- ROOM TYPES ----------------
        $standard = RoomType::create([
            'name' => 'Standard',
            'max_adults' => 3,
            'total_rooms' => 5
        ]);

        $deluxe = RoomType::create([
            'name' => 'Deluxe',
            'max_adults' => 4,
            'total_rooms' => 5
        ]);

        // ---------------- RATE PLANS ----------------
        $standardEP = RatePlan::create([
            'room_type_id' => $standard->id,
            'code' => 'EP',
            'name' => 'Room Only'
        ]);

        $standardCP = RatePlan::create([
            'room_type_id' => $standard->id,
            'code' => 'CP',
            'name' => 'Breakfast Included'
        ]);

        $deluxeCP = RatePlan::create([
            'room_type_id' => $deluxe->id,
            'code' => 'CP',
            'name' => 'Breakfast Included'
        ]);

        $deluxeMAP = RatePlan::create([
            'room_type_id' => $deluxe->id,
            'code' => 'MAP',
            'name' => 'All Meals Included'
        ]);

        // ---------------- INVENTORY + PRICES ----------------
        $start = Carbon::today();
        $end = Carbon::today()->addDays(15);

        for ($date = $start; $date <= $end; $date->addDay()) {

            // inventory at room type level
            Inventory::create([
                'room_type_id' => $standard->id,
                'date' => $date->format('Y-m-d'),
                'available_rooms' => rand(0,5)
            ]);

            Inventory::create([
                'room_type_id' => $deluxe->id,
                'date' => $date->format('Y-m-d'),
                'available_rooms' => rand(1,5)
            ]);

            // price at rate plan level
            Price::insert([
                [
                    'rate_plan_id' => $standardEP->id,
                    'date' => $date->format('Y-m-d'),
                    'price' => rand(2000,2500),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'rate_plan_id' => $standardCP->id,
                    'date' => $date->format('Y-m-d'),
                    'price' => rand(2500,3000),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'rate_plan_id' => $deluxeCP->id,
                    'date' => $date->format('Y-m-d'),
                    'price' => rand(3500,4000),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'rate_plan_id' => $deluxeMAP->id,
                    'date' => $date->format('Y-m-d'),
                    'price' => rand(4500,5000),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        // ---------------- DISCOUNTS ----------------
        DiscountRule::insert([
            [
                'rate_plan_id' => $standardEP->id,
                'type' => 'early_bird',
                'percentage' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rate_plan_id' => $standardCP->id,
                'type' => 'early_bird',
                'percentage' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rate_plan_id' => $deluxeCP->id,
                'type' => 'early_bird',
                'percentage' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rate_plan_id' => $deluxeMAP->id,
                'type' => 'early_bird',
                'percentage' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}