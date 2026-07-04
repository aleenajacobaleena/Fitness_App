<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserDetail;
use Illuminate\Support\Facades\Auth;

class UserDetailController extends Controller
{
    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'age' => 'nullable|integer',
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric',
        ]);

        $user = Auth::user();

        $details = UserDetail::updateOrCreate(
            ['user_id' => $user->id],
            [
                'age' => $request->age,
                'weight' => $request->weight,
                'height' => $request->height,
            ]
        );

        return response()->json([
            'message' => 'User details saved successfully',
            'data' => $details
        ]);
    }

    public function show()
    {
        $user = Auth::user();

        $details = UserDetail::where('user_id', $user->id)->first();

        return response()->json([
            'message' => 'User details fetched successfully',
            'data' => $details
        ]);
    }
}