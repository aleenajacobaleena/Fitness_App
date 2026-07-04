<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Coach;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * REGISTER
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|in:2,3',
            'phone' => 'nullable|string|max:20',
            'specialities' => 'nullable|array',
            'philosophy_quote' => 'nullable|string',
            'is_personal_trainer' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {

            $coach = null;

            $user = User::create([
                'name' => trim($request->name),
                'email' => strtolower($request->email),
                'password' => Hash::make($request->password),
                'role_id' => $request->role_id,

                'coach_id' => null,
                'is_active' => 1,
                'join_date' => now(),
                'membership_tier' => null,
            ]);

            /**
             * CREATE COACH
             */
            if ($request->role_id == 3) {

                $coach = Coach::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,

                    // PHONE ONLY IN COACH TABLE
                    'phone' => $request->phone,

                    'specialities' => $request->specialities,
                    'philosophy_quote' => $request->philosophy_quote,
                    'is_personal_trainer' => $request->is_personal_trainer ?? 0,
                    'is_active' => 1,
                ]);

                $user->update([
                    'coach_id' => $coach->id
                ]);
            }

            DB::commit();

            // TOKEN
            $token = $user->createToken('authToken')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'Registered successfully',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role_id' => $user->role_id,
                        'coach_id' => $user->coach_id,
                    ],
                    'coach' => $coach,
                    'token' => $token
                ]
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * LOGIN
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', strtolower($request->email))->first();

        if (!$user || !Hash::check($request->password, $user->password)) {

            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        if (!$user->is_active) {

            return response()->json([
                'status' => false,
                'message' => 'Account inactive'
            ], 403);
        }

        $user->tokens()->delete();

        $token = $user->createToken('authToken')->plainTextToken;

        $coach = null;

        if ($user->role_id == 3) {
            $coach = Coach::where('user_id', $user->id)->first();
        }

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role_id' => $user->role_id,
                    'coach_id' => $user->coach_id,
                ],
                'coach' => $coach,
                'token' => $token
            ]
        ]);
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}