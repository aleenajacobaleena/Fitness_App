<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\UserAssignedPlan;

class DashboardController extends Controller
{
    public function index()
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

        $plans = UserAssignedPlan::with(['foodPlan', 'workoutPlan'])
            ->where('user_id', $user->id)
            ->orderBy('day_number')
            ->get();

      
        $currentObjective = $plans->first();

       
        $streak = $plans->where('completed', 1)->count();

        $todayNumber = date('N'); // 1 (Mon) - 7 (Sun)

        $todayWorkouts = $plans->where('day_number', $todayNumber)->values();

      
        $recentActivity = $plans->where('completed', 1)
            ->sortByDesc('updated_at')
            ->take(5)
            ->values();

        $metrics = [
            'total_days' => $plans->count(),
            'completed_days' => $streak,
            'pending_days' => $plans->count() - $streak,
            'completion_percentage' => $plans->count() > 0
                ? round(($streak / $plans->count()) * 100, 2)
                : 0,
        ];

        return response()->json([
            'status' => true,

            'current_objective' => [
                'day' => $dayMap[$currentObjective->day_number ?? 0] ?? null,
                'food_plan' => $currentObjective->foodPlan ?? null,
                'workout_plan' => $currentObjective->workoutPlan ?? null,
            ],

            'streak' => $streak,

            'today_workouts' => $todayWorkouts->map(function ($plan) use ($dayMap) {
                return [
                    'id' => $plan->id,
                    'day' => $dayMap[$plan->day_number] ?? null,
                    'food_plan' => $plan->foodPlan,
                    'workout_plan' => $plan->workoutPlan,
                    'completed' => $plan->completed,
                ];
            }),

            'recent_activity' => $recentActivity->map(function ($plan) use ($dayMap) {
                return [
                    'id' => $plan->id,
                    'day' => $dayMap[$plan->day_number] ?? null,
                    'completed_at' => $plan->updated_at,
                ];
            }),

            'metrics' => $metrics,
        ]);
    }
}