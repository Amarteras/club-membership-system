<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    // Store a new booking
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'activity' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|string',
            'duration' => 'required|integer|min:1|max:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'activity' => $request->activity,
            'date' => $request->date,
            'time' => $request->time,
            'duration' => $request->duration,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'data' => $booking
        ], 201);
    }

    // Get authenticated user's bookings
    public function index(Request $request)
    {
        $bookings = Booking::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $bookings
        ]);
    }

    // Delete a booking
    public function destroy(Request $request, $id)
    {
        $booking = Booking::where('id', $id)->where('user_id', $request->user()->id)->first();
        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found or not authorized.'
            ], 404);
        }
        $booking->delete();
        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully.'
        ]);
    }
} 