<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SubscriptionPlan;
use Carbon\Carbon;

class SubscriptionPlanController extends Controller
{
    public function activePlans()
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();

        return response()->json([
            'status' => true,
            'message' => 'Active subscription plans fetched successfully',
            'data' => $plans
        ]);
    }



   public function assignPlan(Request $request)
{
    $request->validate([
        'plan_id' => 'required|exists:subscription_plans,id'
    ]);

    $user = $request->user();

    $plan = SubscriptionPlan::find($request->plan_id);

    $startDate = Carbon::now();
    $endDate = Carbon::now()->addDays($plan->duration_in_days);

    $user->update([
        'plan_id' => $plan->id,
        'membership_tier' => $plan->name,
        'membership_start_date' => $startDate,
        'membership_end_date' => $endDate,
        'is_active' => 1
    ]);

    return response()->json([
        'message' => 'Plan selected successfully',
        'data' => [
            'plan_name' => $plan->name,
            'price' => $plan->price,
            'start_date' => $startDate,
            'end_date' => $endDate,

            'plan_status' => $plan->is_active ? 'active' : 'inactive'
        ]
    ]);
}
}