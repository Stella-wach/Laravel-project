<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\RoomType;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Auth::user()->bookings()
            ->with(['room.roomType', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('guest.bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $roomTypes = RoomType::all();
        
        // If coming from room selection
        $selectedRoomType = null;
        $checkIn = $request->check_in;
        $checkOut = $request->check_out;
        $guests = $request->guests ?? 1;
        
        if ($request->has('room_type_id')) {
            $selectedRoomType = RoomType::findOrFail($request->room_type_id);
        }
        
        return view('guest.bookings.create', compact('roomTypes', 'selectedRoomType', 'checkIn', 'checkOut', 'guests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'number_of_guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string|max:500',
        ]);

        $checkIn = Carbon::parse($request->check_in_date);
        $checkOut = Carbon::parse($request->check_out_date);
        
        // Find available room
        $roomType = RoomType::findOrFail($request->room_type_id);
        
        $availableRoom = $roomType->rooms()
            ->where('status', 'available')
            ->get()
            ->first(function ($room) use ($checkIn, $checkOut) {
                return $room->isAvailableForDates($checkIn, $checkOut);
            });

        if (!$availableRoom) {
            return back()->with('error', 'No rooms available for the selected dates. Please choose different dates.');
        }

        // Calculate price
        $priceCalculation = Booking::calculatePrice($request->room_type_id, $checkIn, $checkOut);

        DB::beginTransaction();

        try {
            // Create booking
            $booking = Booking::create([
                'booking_number' => 'BK-' . strtoupper(Str::random(8)),
                'user_id' => Auth::id(),
                'room_id' => $availableRoom->id,
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'number_of_guests' => $request->number_of_guests,
                'number_of_nights' => $priceCalculation['nights'],
                'total_price' => $priceCalculation['total_price'],
                'status' => 'pending',
                'special_requests' => $request->special_requests,
            ]);

            DB::commit();

            return redirect()->route('guest.payment.show', $booking->id)
                ->with('success', 'Booking created successfully! Please proceed to payment.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Booking Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to create booking. Please try again.');
        }
    }

    public function show($id)
    {
        $booking = Auth::user()->bookings()
            ->with(['room.roomType', 'payment'])
            ->findOrFail($id);
        
        return view('guest.bookings.show', compact('booking'));
    }

    public function cancel($id)
    {
        $booking = Auth::user()->bookings()->findOrFail($id);

        if (!$booking->canBeCancelled()) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update(['status' => 'cancelled']);

        // If payment was made, you can add refund logic here

        return back()->with('success', 'Booking cancelled successfully.');
    }
}