<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Coach;
use Illuminate\Http\Request;

class AdminCoachAssignController extends Controller
{
    public function index()
    {
        $users = User::where('role_id', 2)->get(); // clients
        $coaches = Coach::all();

        return view('admin.assign_coach', compact('users', 'coaches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'coach_id' => 'required|exists:coaches,id',
        ]);

        $user = User::find($request->user_id);
        $user->coach_id = $request->coach_id;
        $user->save();

        return redirect()->back()->with('success', 'Coach assigned successfully');
    }
}