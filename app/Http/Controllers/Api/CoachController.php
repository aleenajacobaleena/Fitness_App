<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;

class CoachController extends Controller
{
   
    public function index()
    {
        $coaches = Coach::latest()->paginate(10);

        $coaches->getCollection()->transform(function ($coach) {
            $coach->image_url = $coach->image 
                ? asset('storage/' . $coach->image) 
                : null;
            return $coach;
        });

        return response()->json($coaches);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:coaches,email',
            'phone' => 'nullable|string',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'specialities' => 'nullable|array',
            'specialities.*' => 'string',
            'philosophy_quote' => 'nullable|string',
            'sessions_remaining' => 'nullable|integer',
        ]);

        // Upload image
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('coach', 'public');
            $validated['image'] = $path;
        }

        $coach = Coach::create($validated);

        // Add image URL
        $coach->image_url = $coach->image 
            ? asset('storage/' . $coach->image) 
            : null;

        return response()->json([
            'message' => 'Coach created successfully',
            'data' => $coach
        ], 201);
    }

    public function show($id)
    {
        $coach = Coach::findOrFail($id);

        $coach->image_url = $coach->image 
            ? asset('storage/' . $coach->image) 
            : null;

        return response()->json($coach);
    }

    public function update(Request $request, $id)
    {
        $coach = Coach::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:coaches,email,' . $coach->id,
            'phone' => 'nullable|string',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'specialities' => 'nullable|array',
            'specialities.*' => 'string',
            'philosophy_quote' => 'nullable|string',
            'sessions_remaining' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
  if ($coach->image && Storage::disk('public')->exists($coach->image)) {
                Storage::disk('public')->delete($coach->image);
            }

            $path = $request->file('image')->store('coach', 'public');
            $validated['image'] = $path;
        }

        $coach->update($validated);

        $coach->image_url = $coach->image 
            ? asset('storage/' . $coach->image) 
            : null;

        return response()->json([
            'message' => 'Coach updated successfully',
            'data' => $coach
        ]);
    }

    public function destroy($id)
    {
        $coach = Coach::findOrFail($id);

        // Delete image
        if ($coach->image && Storage::disk('public')->exists($coach->image)) {
            Storage::disk('public')->delete($coach->image);
        }

        $coach->delete();

        return response()->json([
            'message' => 'Coach deleted successfully'
        ]);
    }
public function getCoachUsers()
{
    $coachId = Auth::id();

    $users = User::where('coach_id', $coachId)
        ->where('role_id', User::ROLE_CLIENT)
        ->where('is_active', 1)

        ->whereHas('payments', function ($query) {
            $query->where('status', 'success')
                  ->whereDate('membership_end_date', '>=', now());
        })

        ->with([
            'detail',

            'payments' => function ($q) {
                $q->where('status', 'success')
                  ->whereDate('membership_end_date', '>=', now())
                  ->latest()
                  ->limit(1);
            }
        ])

        ->latest()
        ->get();

    if ($users->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No active users found',
            'data' => []
        ]);
    }

    return response()->json([
        'status' => true,
        'message' => 'Coach users fetched successfully',
        'data' => $users
    ]);
}
}