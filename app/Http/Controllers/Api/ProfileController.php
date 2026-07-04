<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Coach;
use App\Models\SubscriptionPlan;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    // =========================
    // CLIENT PROFILE UPDATE
    // =========================
    public function updateClient(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->name = $request->name;

        // Handle Image Upload
        if ($request->hasFile('image')) {

            // Delete old image
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

            // Store new image
            $path = $request->file('image')->store('profile', 'public');

            $user->image = $path;
        }

        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Client profile updated successfully',
            'data' => [
                'name'  => $user->name,
                'image' => $user->image ? asset('storage/' . $user->image) : null,
            ]
        ]);
    }

    // =========================
    // COACH PROFILE UPDATE
    // =========================
    public function updateCoach(Request $request)
    {
        $user = Auth::user();

        $coach = Coach::where('user_id', $user->id)->first();

        if (!$coach) {
            return response()->json([
                'status' => false,
                'message' => 'Coach not found'
            ], 302);
        }

        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coach->name = $request->name;

        // Handle Image Upload
        if ($request->hasFile('image')) {

            // Delete old image
            if ($coach->image && Storage::disk('public')->exists($coach->image)) {
                Storage::disk('public')->delete($coach->image);
            }

            // Store new image
            $path = $request->file('image')->store('profile', 'public');

            $coach->image = $path;
        }

        $coach->save();

        return response()->json([
            'status' => true,
            'message' => 'Coach profile updated successfully',
            'data' => [
                'name'  => $coach->name,
                'image' => $coach->image ? asset('storage/' . $coach->image) : null,
            ]
        ]);
    }
   public function getProfile(Request $request)
{
    $user = Auth::user()->load('coach');

    $plan = null;
    if ($user->plan_id) {
        $plan = SubscriptionPlan::find($user->plan_id);
    }

    $coach = null;

    if ($user->coach) {
        $coach = [
            'id' => $user->coach->id,
            'name' => $user->coach->name,
            'email' => $user->coach->email,
            'image' => $user->coach->image 
                ? asset('storage/' . $user->coach->image)
                : null,
        ];
    }

    return response()->json([
        'status' => true,
        'data' => [

            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'image' => $user->image 
                    ? asset('storage/' . $user->image) 
                    : null,
                'membership_title' => $user->membership_tier,
                'joined_since' => $user->join_date,
                'role' => $user->role_id == 3 ? 'Coach' : 'Client',
            ],

            'membership' => [
                'current_plan' => $plan ? $plan->name : null,
                'price' => $plan ? $plan->price : null,
                'duration_days' => $plan ? $plan->duration_in_days : null,
                'status' => $user->is_active ? 'Active' : 'Inactive',
                'start_date' => $user->membership_start_date,

                'next_billing' => ($user->membership_start_date && $plan)
                    ? date('Y-m-d', strtotime($user->membership_start_date . ' + ' . $plan->duration_in_days . ' days'))
                    : null,
            ],

            'coach' => $coach
        ]
    ]);
}
}