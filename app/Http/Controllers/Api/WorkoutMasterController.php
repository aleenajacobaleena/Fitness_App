<?php

namespace App\Http\Controllers\Api;

use App\Models\WorkoutMaster;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WorkoutMasterController extends Controller
{
    public function index(Request $request)
    {
        $query = WorkoutMaster::where('is_active', 1);

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $workouts = $query->latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'Workout list fetched successfully',
            'data' => $workouts
        ]);
    }

    public function show($id)
    {
        $workout = WorkoutMaster::where('is_active', 1)->find($id);

        if (!$workout) {
            return response()->json([
                'status' => false,
                'message' => 'Workout not found'
            ], 302);
        }

        return response()->json([
            'status' => true,
            'data' => $workout
        ]);
    }
}