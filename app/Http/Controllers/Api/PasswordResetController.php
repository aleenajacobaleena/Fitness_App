<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetController extends Controller
{
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (! $user) {
            return response()->json(['status' => true, 'message' => 'If that email exists, a reset link has been sent.']);
        }

        $status = Password::broker()->sendResetLink(['email' => $request->email]);

        return response()->json([
            'status' => $status === Password::RESET_LINK_SENT,
            'message' => __($status),
        ]);
    }
}
