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
        $user = $request->user();
        
        // Check if user can make more bookings this month
        if (!$user->canMakeBooking()) {
            return response()->json([
                'success' => false,
                'message' => 'You have reached your monthly booking limit for your membership tier.',
                'data' => [
                    'monthly_bookings' => $user->monthly_bookings,
                    'monthly_limit' => $user->getMonthlyBookingLimit()
                ]
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'activity' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|string',
            'duration' => 'required|integer|min:1|max:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please fill in all required fields correctly.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $booking = Booking::create([
                'user_id' => $user->id,
                'activity' => $request->activity,
                'date' => $request->date,
                'time' => $request->time,
                'duration' => $request->duration,
            ]);

            // Increment monthly bookings count
            $user->incrementMonthlyBookings();

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully',
                'data' => $booking
            ], 201);
        } catch (\Exception $e) {
            // Log the actual error for debugging but don't show it to users
            \Log::error('Booking creation failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to create booking at this time. Please try again later or contact support.',
            ], 500);
        }
    }

    // Get authenticated user's bookings
    public function index(Request $request)
    {
        try {
            $bookings = Booking::where('user_id', $request->user()->id)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $bookings
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to retrieve bookings: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve bookings at this time. Please try again later.',
            ], 500);
        }
    }

    // Delete a booking
    public function destroy(Request $request, $id)
    {
        try {
            $booking = Booking::where('id', $id)->where('user_id', $request->user()->id)->first();
            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found or you are not authorized to cancel this booking.'
                ], 404);
            }
            
            $booking->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Booking cancelled successfully.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to cancel booking: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to cancel booking at this time. Please try again later or contact support.',
            ], 500);
        }
    }
} 