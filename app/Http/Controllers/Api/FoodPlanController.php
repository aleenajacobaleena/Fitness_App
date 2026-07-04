<?php

namespace App\Http\Controllers\Api;

use App\Models\FoodPlan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FoodPlanController extends Controller
{
    public function index(Request $request)
    {
        $query = FoodPlan::query();

        // Optional filters
        if ($request->food_type) {
            $query->where('food_type', $request->food_type);
        }

        if ($request->plan_name) {
            $query->where('plan_name', 'like', '%' . $request->plan_name . '%');
        }

        $foodPlans = $query->latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'Food Plans fetched successfully',
            'data' => $foodPlans
        ]);
    }

    public function show($id)
    {
        $foodPlan = FoodPlan::find($id);

        if (!$foodPlan) {
            return response()->json([
                'status' => false,
                'message' => 'Food Plan not found'
            ], 302);
        }

        return response()->json([
            'status' => true,
            'data' => $foodPlan
        ]);
    }
}