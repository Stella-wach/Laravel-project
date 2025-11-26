<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $totalGuests = User::whereHas('role', function ($q) {
            $q->where('name', 'guest');
        })->count();

        // Bookings statistics
        $todayCheckIns = Booking::whereDate('check_in_date', today())
            ->whereIn('status', ['confirmed'])
            ->count();
        
        $todayCheckOuts = Booking::whereDate('check_out_date', today())
            ->where('status', 'checked_in')
            ->count();

        $pendingBookings = Booking::where('status', 'pending')->count();
        $activeBookings = Booking::whereIn('status', ['confirmed', 'checked_in'])->count();

        // Revenue
        $todayRevenue = Payment::whereDate('paid_at', today())
            ->where('status', 'completed')
            ->sum('amount');
        
        $monthRevenue = Payment::whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->where('status', 'completed')
            ->sum('amount');

        $totalRevenue = Payment::where('status', 'completed')->sum('amount');

        // Recent bookings
        $recentBookings = Booking::with(['user', 'room.roomType', 'payment'])
            ->latest()
            ->take(10)
            ->get();

        // Upcoming check-ins
        $upcomingCheckIns = Booking::with(['user', 'room.roomType'])
            ->where('status', 'confirmed')
            ->where('check_in_date', '>=', today())
            ->orderBy('check_in_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'totalGuests',
            'todayCheckIns',
            'todayCheckOuts',
            'pendingBookings',
            'activeBookings',
            'todayRevenue',
            'monthRevenue',
            'totalRevenue',
            'recentBookings',
            'upcomingCheckIns'
        ));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request)
    {
        // Implement settings update logic
        return back()->with('success', 'Settings updated successfully!');
    }

    public function reports()
    {
        return view('admin.reports.index');
    }

    public function revenueReport(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth();
        $endDate = $request->end_date ?? now()->endOfMonth();

        $payments = Payment::whereBetween('paid_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->with('booking.room.roomType')
            ->get();

        $totalRevenue = $payments->sum('amount');

        return view('admin.reports.revenue', compact('payments', 'totalRevenue', 'startDate', 'endDate'));
    }

    public function bookingsReport(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth();
        $endDate = $request->end_date ?? now()->endOfMonth();

        $bookings = Booking::whereBetween('created_at', [$startDate, $endDate])
            ->with(['user', 'room.roomType', 'payment'])
            ->get();

        return view('admin.reports.bookings', compact('bookings', 'startDate', 'endDate'));
    }

    public function occupancyReport()
    {
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $occupancyRate = $totalRooms > 0 ? ($occupiedRooms / $totalRooms) * 100 : 0;

        $roomsByStatus = Room::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();

        return view('admin.reports.occupancy', compact('totalRooms', 'occupiedRooms', 'occupancyRate', 'roomsByStatus'));
    }
}
