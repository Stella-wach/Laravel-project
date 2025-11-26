<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Models\Room;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('availableRooms')->get();
        return view('home', compact('roomTypes'));
    }

    public function rooms()
    {
        $roomTypes = RoomType::with('rooms')->get();
        return view('guest.rooms.index', compact('roomTypes'));
    }

    public function showRoom($id)
    {
        $roomType = RoomType::with('rooms')->findOrFail($id);
        return view('rooms.show', compact('roomType'));
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'room_type_id' => 'required|exists:room_types,id',
        ]);

        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        
        $roomType = RoomType::findOrFail($request->room_type_id);
        
        $availableRooms = $roomType->rooms()
            ->where('status', 'available')
            ->get()
            ->filter(function ($room) use ($checkIn, $checkOut) {
                return $room->isAvailableForDates($checkIn, $checkOut);
            });

        return response()->json([
            'available' => $availableRooms->count() > 0,
            'count' => $availableRooms->count(),
            'price_calculation' => \App\Models\Booking::calculatePrice(
                $request->room_type_id,
                $checkIn,
                $checkOut
            )
        ]);
    }
}
