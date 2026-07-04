<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserAssignedPlan;
use App\Models\User;
use App\Services\NotificationTriggerService;
use Illuminate\Support\Facades\Auth;

class UserAssignedPlanController extends Controller
{
  public function assignMasterPlan(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'food_plan_id' => 'required|array',
        'food_plan_id.*' => 'exists:food_plans,id',
        'workout_id' => 'required|array',
        'workout_id.*' => 'exists:workout_masters,id',
    ]);

    if (count($request->food_plan_id) !== count($request->workout_id)) {
        return response()->json([
            'status' => false,
            'message' => 'Food plans and workouts count must match'
        ], 400);
    }

    $assignedPlans = [];

    $foodPlans = $request->food_plan_id;
    $workouts = $request->workout_id;

    for ($i = 0; $i < count($foodPlans); $i++) {

        $plan = UserAssignedPlan::create([
            'user_id' => $request->user_id,
            'coach_id' => 29, // or Auth::id()
            'food_plan_id' => $foodPlans[$i],
            'workout_plan_id' => $workouts[$i],
            'assigned_date' => now(),
            'completed' => false,
        ]);

        $assignedPlans[] = $plan;
    }

    return response()->json([
        'status' => true,
        'message' => 'Plans assigned successfully (paired)',
        'data' => $assignedPlans
    ], 200);
}
public function userPlans()
{
    $user = Auth::user();

    $dayMap = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];

    $plans = UserAssignedPlan::with([
        'coach',
        'foodPlan',
        'workoutPlan'
    ])
    ->where('user_id', $user->id)
    ->orderBy('day_number')
    ->get()
    ->map(function ($plan) use ($dayMap) {

        return [
            'id' => $plan->id,
            'user_id' => $plan->user_id,
            'coach' => $plan->coach,
            'food_plan' => $plan->foodPlan,
            'workout_plan' => $plan->workoutPlan,
            'assigned_date' => $plan->assigned_date,
            'completed' => $plan->completed,

            'day' => $dayMap[$plan->day_number] ?? null,
        ];
    });

    return response()->json([
        'status' => true,
        'data' => $plans
    ]);
}
    public function coachPlans()
{
    $coach = Auth::user();

    $dayMap = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];

    $plans = UserAssignedPlan::with([
        'user',
        'foodPlan',
        'workoutPlan'
    ])
    ->where('coach_id', $coach->id)
    ->orderBy('day_number')
    ->get()
    ->map(function ($plan) use ($dayMap) {

        return [
            'id' => $plan->id,
            'user' => $plan->user,
            'food_plan' => $plan->foodPlan,
            'workout_plan' => $plan->workoutPlan,
            'assigned_date' => $plan->assigned_date,
            'completed' => $plan->completed,

            'day' => $dayMap[$plan->day_number] ?? null,
        ];
    });

    return response()->json([
        'status' => true,
        'data' => $plans
    ]);
}
public function markCompleted($id, NotificationTriggerService $notificationTriggerService)
{
    $plan = UserAssignedPlan::findOrFail($id);

    $plan->update([
        'completed' => true
    ]);

    $totalPlans = UserAssignedPlan::where('user_id', $plan->user_id)->count();
    $completedPlans = UserAssignedPlan::where('user_id', $plan->user_id)
        ->where('completed', true)
        ->count();

    $progress = $totalPlans > 0 ? (int) round(($completedPlans / $totalPlans) * 100) : 0;
    $user = User::find($plan->user_id);

    if ($user) {
        $notificationTriggerService->triggerStreakMilestone($user, $completedPlans, $progress);
    }

    return response()->json([
        'status' => true,
        'message' => 'Plan marked as completed'
    ]);
}
}
