<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Goal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GoalController extends Controller
{
    
    public function index()
    {
        $goals = Goal::where('is_active', 1)->get();

        return response()->json([
            'status' => true,
            'data' => $goals
        ]);
    }

    public function assignGoal(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'goal_id' => 'required|exists:goals,id'
    ]);

    $user = \App\Models\User::find($request->user_id);

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 302);
    }

    $user->goal_id = $request->goal_id;
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'Goal assigned successfully',
        'data' => $user
    ]);
}
}