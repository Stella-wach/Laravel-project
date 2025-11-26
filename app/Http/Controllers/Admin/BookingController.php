<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room.roomType', 'payment']);

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('check_in_date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('check_out_date', '<=', $request->end_date);
        }

        // Search by booking number or guest name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::with(['user', 'room.roomType', 'payment', 'review'])
            ->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    public function checkIn($id)
    {
        $booking = Booking::findOrFail($id);

        // Validate booking status
        if ($booking->status !== 'confirmed') {
            return back()->with('error', 'Only confirmed bookings can be checked in.');
        }

        // Check if payment is completed
        if (!$booking->payment || $booking->payment->status !== 'completed') {
            return back()->with('error', 'Payment must be completed before check-in.');
        }

        // Check if check-in date is today or past
        if ($booking->check_in_date->isFuture()) {
            return back()->with('error', 'Check-in date has not arrived yet.');
        }

        // Update booking
        $booking->update([
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);

        // Update room status
        $booking->room->update(['status' => 'occupied']);

        return back()->with('success', 'Guest checked in successfully!');
    }

    public function checkOut($id)
    {
        $booking = Booking::findOrFail($id);

        // Validate booking status
        if ($booking->status !== 'checked_in') {
            return back()->with('error', 'Only checked-in guests can be checked out.');
        }

        // Update booking
        $booking->update([
            'status' => 'checked_out',
            'checked_out_at' => now(),
        ]);

        // Update room status to cleaning
        $booking->room->update(['status' => 'cleaning']);

        return back()->with('success', 'Guest checked out successfully! Room status set to cleaning.');
    }

    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);

        if (!$booking->canBeCancelled()) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update(['status' => 'cancelled']);

        // If payment exists, you can add refund logic here
        if ($booking->payment && $booking->payment->status === 'completed') {
            // Add refund logic if needed
            // $booking->payment->update(['status' => 'refunded']);
        }

        return back()->with('success', 'Booking cancelled successfully.');
    }
}