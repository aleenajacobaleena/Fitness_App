<?php

namespace App\Http\Controllers;

use App\Models\UserAssignedPlan;
use App\Models\WorkoutMaster;
use App\Models\Goal;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        
        if ($user->isSuperAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isTrainer()) {
            return $this->trainerDashboard();
        } else {
            return $this->customerDashboard($user);
        }
    }

    private function adminDashboard(): View
    {
        $stats = [
            'total_users' => User::count(),
            'trainers_count' => User::where('role_id', User::ROLE_TRAINER)->count(),
            'customers_count' => User::where('role_id', User::ROLE_CLIENT)->count(),
            'total_workouts' => WorkoutMaster::count(),
            'completed_workouts' => UserAssignedPlan::where('completed', true)->count(),
        ];

        return view('dashboard', compact('stats'));
    }

    private function trainerDashboard(): View
    {
        $stats = [
            'total_customers' => User::count(),
            'total_workouts' => WorkoutMaster::count(),
        ];

        return view('dashboard', compact('stats'));
    }

    private function customerDashboard($user): View
    {
        $today = now()->toDateString();
        
        $stats = [
            'todays_workouts' => UserAssignedPlan::where('user_id', $user->id)
                ->whereDate('assigned_date', $today)
                ->count(),
            'completed_today' => UserAssignedPlan::where('user_id', $user->id)
                ->whereDate('assigned_date', $today)
                ->where('completed', true)
                ->count(),
            'membership_status' => $user->getMembershipStatus(),
            'membership_days_left' => $user->membership_end_date ? 
                now()->diffInDays($user->membership_end_date, false) : 0,
        ];

        // Recent 5 workouts
        $recentWorkouts = UserAssignedPlan::with('workoutPlan')
            ->where('user_id', $user->id)
            ->latest('assigned_date')
            ->take(5)
            ->get()
            ->map(function ($plan) {
                return (object) [
                    'date' => $plan->assigned_date,
                    'sets' => $plan->workoutPlan->default_sets ?? 0,
                    'reps' => $plan->workoutPlan->default_reps ?? 0,
                    'is_completed' => $plan->completed,
                ];
            });

        $goal = $user->goal;
        $user_goal = $goal ? [
            'name' => $goal->name,
            'description' => $goal->description,
        ] : null;

        return view('dashboard', compact('stats', 'recentWorkouts', 'user_goal'));
    }
}