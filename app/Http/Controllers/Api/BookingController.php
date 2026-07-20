<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'coach_id' => 'nullable|exists:users,id',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'coach_id' => $request->coach_id,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'status' => 'pending',
            'amount' => $request->amount ?? 0,
            'notes' => $request->notes,
        ]);

        return response()->json(['status' => true, 'message' => 'Booking requested', 'data' => $booking], 201);
    }

    public function index(Request $request)
    {
        $bookings = Booking::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json(['status' => true, 'data' => $bookings]);
    }
}
