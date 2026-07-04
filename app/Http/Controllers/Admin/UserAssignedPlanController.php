<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserAssignedPlan;
use Illuminate\Http\Request;


class UserAssignedPlanController extends Controller
{
  public function index(Request $request)
{
    $query = UserAssignedPlan::with(['user', 'coach', 'foodPlan', 'workoutPlan'])
        ->whereIn('id', function ($q) {
            $q->selectRaw('MAX(id)')
                ->from('user_assigned_plans')
                ->groupBy('user_id');
        });

    // SEARCH FILTER
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->whereHas('user', function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
            })
            ->orWhereHas('coach', function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
            })
            ->orWhereHas('foodPlan', function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
            })
            ->orWhereHas('workoutPlan', function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
            });
        });
    }

    $plans = $query->latest()->paginate(10);

    return view('admin.user-plans.index', compact('plans'));
}

   public function show($id)
{
    $plans = UserAssignedPlan::with([
        'user',
        'coach',
        'foodPlan',
        'workoutPlan'
    ])
    ->where('user_id', $id)
    ->orderBy('day_number')
    ->get();

    $dayMap = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];

    return view('admin.user-plans.show', compact('plans', 'dayMap'));
}
}