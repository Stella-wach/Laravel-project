<?php
namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomType;
use Carbon\Carbon;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = RoomType::with('rooms');
        
        // Filter by price range if provided
        if ($request->filled('min_price')) {
$query->where('base_price', '>=', $request->min_price);
        }
        
        if ($request->filled('max_price')) {
            $query->where('base_price', '<=', $request->max_price);
        }
        
        // Sort by price
        if ($request->has('sort')) {
            if ($request->sort === 'price_asc') {
                $query->orderBy('base_price', 'asc');
            } elseif ($request->sort === 'price_desc') {
                $query->orderBy('base_price', 'desc');
            }
        }
        
        $roomTypes = $query->get();
        
        return view('guest.rooms.index', compact('roomTypes'));
    }

    public function show($id)
    {
        $roomType = RoomType::with('rooms')->findOrFail($id);
        return view('guest.rooms.show', compact('roomType'));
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

        if ($availableRooms->count() > 0) {
            $priceCalculation = \App\Models\Booking::calculatePrice(
                $request->room_type_id,
                $checkIn,
                $checkOut
            );
            
            return response()->json([
                'available' => true,
                'count' => $availableRooms->count(),
                'price_calculation' => $priceCalculation
            ]);
        }

        return response()->json(['available' => false, 'count' => 0]);
    }
}
