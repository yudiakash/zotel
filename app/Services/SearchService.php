<?php

namespace App\Services;

use App\Models\Discount;
use App\Models\Inventory;
use App\Models\Price;
use App\Models\RoomType;
use Carbon\Carbon;

class SearchService
{

    /**
     * @author : akash kumar
     * @return : Array
     * @param   : Array
     * */ 
    public function search($data)
    {
        $checkin = Carbon::parse($data['checkin']);
        $checkout = Carbon::parse($data['checkout']);
        $nights = $checkin->diffInDays($checkout);

        $results = [];

        foreach (RoomType::all() as $roomType) {

            if ($data['guests'] > $roomType->max_adults) {
                continue;
            }

            $minInventory = $this->getMinInventory($roomType->id, $checkin, $checkout);
            $available = $minInventory > 0;

        
            $basePrice = $this->getBasePrice(
                $roomType->id,
                $checkin,
                $checkout,
                $data['meal_plan']
            );

    
                    
        $discounts = $this->getDiscountBreakdown($checkin, $nights);

        $finalPrice = $basePrice - ($basePrice * $discounts['total'] / 100);


            $results[] = [
            'room_type' => $roomType->name,
            'available' => $available,
            'rooms_left' => $minInventory ?? 0,
            'base_price' => round($basePrice, 2),

            'discounts' => [
                'long_stay_percent' => $discounts['long_stay'],
                'last_minute_percent' => $discounts['last_minute'],
                'total_discount_percent' => $discounts['total']
            ],

            'final_price' => round($finalPrice, 2)
        ];

        }

        return $results;
    }

    private function getMinInventory($roomTypeId, $checkin, $checkout)
    {
        return Inventory::where('room_type_id', $roomTypeId)
            ->whereBetween('date', [$checkin, $checkout->copy()->subDay()])
            ->min('available_rooms');
    }

    private function getBasePrice($roomTypeId, $checkin, $checkout, $mealPlan)
    {
        $prices = Price::where('room_type_id', $roomTypeId)
            ->whereBetween('date', [$checkin, $checkout->copy()->subDay()])
            ->get();

        $total = 0;

        foreach ($prices as $price) {
            $total += ($mealPlan === 'breakfast')
                ? $price->breakfast_price
                : $price->room_only_price;
        }

        return $total;
    }

    private function getDiscountBreakdown($checkin, $nights)
{
    $longStayPercent = 0;
    $lastMinutePercent = 0;

    // Long Stay Discount
    $longStay = Discount::where('type', 'long_stay')
        ->where('days_threshold', '<=', $nights)
        ->first();

    if ($longStay) {
        $longStayPercent = $longStay->percentage;
    }

    // Last Minute Discount
    $daysBefore = now()->diffInDays($checkin);

    $lastMinute = Discount::where('type', 'last_minute')
        ->where('valid_before_days', '>=', $daysBefore)
        ->first();

    if ($lastMinute) {
        $lastMinutePercent = $lastMinute->percentage;
    }

    return [
        'long_stay' => $longStayPercent,
        'last_minute' => $lastMinutePercent,
        'total' => $longStayPercent + $lastMinutePercent
    ];
}

}