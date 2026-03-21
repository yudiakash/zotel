<?php

namespace App\Services;

use App\Models\Discount;
use App\Models\DiscountRule;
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
   public function search(array $data)
    {
        $checkin = Carbon::parse($data['checkin']);
        $checkout = Carbon::parse($data['checkout']);
        $nights = $checkin->diffInDays($checkout);

        $results = [];

        $roomTypes = RoomType::with('ratePlans')->get();

        foreach ($roomTypes as $roomType) {

            // Occupancy validation
            if ($data['guests'] > $roomType->max_adults) {
                continue;
            }

            //  Inventory check 
            $minInventory = Inventory::where('room_type_id', $roomType->id)
                ->whereBetween('date', [$checkin, $checkout->copy()->subDay()])
                ->min('available_rooms');

            $available = $minInventory > 0;

            foreach ($roomType->ratePlans as $ratePlan) {

                // Price aggregation per rate plan
                $prices = Price::where('rate_plan_id', $ratePlan->id)
                    ->whereBetween('date', [$checkin, $checkout->copy()->subDay()])
                    ->pluck('price');

                //  Missing price guard
                if ($prices->count() != $nights) {
                    continue;
                }

                $basePrice = $prices->sum();

                //  Discount calculation
                $discountPercent = $this->calculateDiscount(
                    $ratePlan->id,
                    $checkin,
                    $nights
                );

                $finalPrice = $basePrice - ($basePrice * $discountPercent / 100);

                $results[] = [
                    'room_type' => $roomType->name,
                    'rate_plan' => $ratePlan->code,
                    'max_occupancy' => $roomType->max_adults,
                    'available' => $available,
                    'rooms_left' => $minInventory ?? 0,
                    'base_price' => round($basePrice, 2),
                    'discount_percent' => $discountPercent,
                    'final_price' => number_format($finalPrice, 2, '.', ''),
                ];
            }
        }

        return collect($results)
            ->sortBy('final_price')
            ->values();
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


 private function calculateDiscount($ratePlanId, $checkin, $nights)
    {
        $discount = 0;

        $rules = DiscountRule::where('rate_plan_id', $ratePlanId)->get();

        foreach ($rules as $rule) {

            if ($rule->type === 'early_bird') {

                $daysBefore = now()->diffInDays($checkin);

                if ($rule->valid_before_days === null ||
                    $daysBefore >= $rule->valid_before_days) {

                    $discount += $rule->percentage;
                }
            }

            if ($rule->type === 'long_stay') {

                if ($rule->days_threshold &&
                    $nights >= $rule->days_threshold) {

                    $discount += $rule->percentage;
                }
            }

            if ($rule->type === 'last_minute') {

                $daysBefore = now()->diffInDays($checkin);

                if ($rule->valid_before_days &&
                    $daysBefore <= $rule->valid_before_days) {

                    $discount += $rule->percentage;
                }
            }
        }

        return $discount;
    }


}