<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /*
    |----------------------------------------
    | PROFILE
    |----------------------------------------
    */
    public function profile(Request $request)
    {
        $user = $request->user()->load(['coach', 'plan', 'goal']);

        return response()->json([
            'userId' => $user->id,
            'name' => $user->name,
            'email' => $user->email,

            'membership' => [
                'tier' => $user->membership_tier,
                'joinDate' => $user->join_date,
                'startDate' => $user->membership_start_date,
                'endDate' => $user->membership_end_date,
                'isActive' => $user->is_active,
            ],

            'planId' => $user->plan_id,
            'goalId' => $user->goal_id,

            'coach' => $user->coach ? [
                'coachId' => $user->coach->id,
                'name' => $user->coach->name,
                'image' => $user->coach->image,
                'specialities' => $user->coach->specialities,
                'philosophyQuote' => $user->coach->philosophy_quote,
                'sessionsRemaining' => $user->coach->sessions_remaining,
            ] : null,
        ]);
    }

    /*
    |----------------------------------------
    | UPDATE PROFILE
    |----------------------------------------
    */
   public function update(Request $request)
{
    $user = $request->user();

    $request->validate([
        'membership_tier' => 'nullable|in:Basic,Pro,Elite',
        'membership_start_date' => 'nullable|date',
        'membership_end_date' => 'nullable|date',
        'plan_id' => 'nullable|exists:subscription_plans,id',
        'goal_id' => 'nullable|exists:goals,id',
    ]);

    $user->update($request->only([
        'membership_tier',
        'membership_start_date',
        'membership_end_date',
        'plan_id',
        'goal_id',
    ]));

    return response()->json([
        'message' => 'Profile updated successfully',
        'user' => $user
    ]);
}

    /*
    |----------------------------------------
    | DELETE ACCOUNT (SELF)
    |----------------------------------------
    */
    public function delete(Request $request)
    {
        $user = $request->user();

        // delete tokens
        $user->tokens()->delete();

        $user->delete();

        return response()->json([
            'message' => 'Account deleted successfully'
        ]);
    }

    /*
    |----------------------------------------
    | ASSIGN COACH (USER SELF)
    |----------------------------------------
    */
    public function assignCoach(Request $request)
    {
        $request->validate([
            'coach_id' => 'required|exists:coaches,id'
        ]);

        $user = $request->user();

        $user->update([
            'coach_id' => $request->coach_id
        ]);

        return response()->json([
            'message' => 'Coach assigned successfully',
            'coach' => $user->coach
        ]);
    }

    /*
    |----------------------------------------
    | ADMIN: ASSIGN COACH TO ANY USER
    |----------------------------------------
    */
    public function adminAssignCoach(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'coach_id' => 'required|exists:coaches,id',
        ]);

        $user = User::find($request->user_id);

        $user->update([
            'coach_id' => $request->coach_id
        ]);

        return response()->json([
            'message' => 'Coach assigned by admin',
            'data' => $user->load('coach')
        ]);
    }
    
}