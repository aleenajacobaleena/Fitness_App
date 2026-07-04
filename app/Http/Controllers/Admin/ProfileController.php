<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        if ($user->role_id !== \App\Models\User::ROLE_ADMIN) {
            abort(403);
        }

        return view('admin.profile', ['user' => $user]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        if ($user->role_id !== \App\Models\User::ROLE_ADMIN) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $user->update($data);

        return back()->with('status', 'profile-updated');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        if ($user->role_id !== \App\Models\User::ROLE_ADMIN) {
            abort(403);
        }

        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return back()->with('status', 'password-updated');
    }
}
