<?php

namespace App\Http\Controllers\Api;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\SearchService;

class SearchController extends Controller
{

public function search(Request $request, SearchService $service)
{

    // update validation set max to 4 as rule change 
    $validator = Validator::make($request->all(), [
        'checkin' => 'required|date',
        'checkout' => 'required|date|after:checkin',
        'guests' => 'required|integer|min:1|max:4',
        'meal_plan' => 'required|in:room_only,breakfast'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    try {

        $result = $service->search($validator->validated());

        return response()->json([
            'status' => true,
            'data' => $result
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}


}
