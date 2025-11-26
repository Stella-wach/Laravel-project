<?php


namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Show review form
     */
    public function create($bookingId)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->with('room.roomType')
            ->findOrFail($bookingId);

        // Only allow reviews for checked-out bookings
        if ($booking->status !== 'checked_out') {
            return back()->with('error', 'You can only review completed bookings.');
        }

        // Check if already reviewed
        if ($booking->review) {
            return back()->with('info', 'You have already reviewed this booking.');
        }

        return view('guest.reviews.create', compact('booking'));
    }

    /**
     * Store review
     */
    public function store(Request $request, $bookingId)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($bookingId);

        // Validate
        if ($booking->status !== 'checked_out') {
            return back()->with('error', 'You can only review completed bookings.');
        }

        if ($booking->review) {
            return back()->with('error', 'You have already reviewed this booking.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('guest.bookings.show', $booking->id)
            ->with('success', 'Thank you for your review!');
    }
}
