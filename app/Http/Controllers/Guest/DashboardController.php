<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get guest's upcoming bookings
        $upcomingBookings = $user->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('check_in_date', '>=', now())
            ->orderBy('check_in_date')
            ->take(3)
            ->get();

        // Get current bookings
        $currentBookings = $user->bookings()
            ->where('status', 'checked_in')
            ->get();

        // Get past bookings
        $pastBookings = $user->bookings()
            ->whereIn('status', ['checked_out', 'cancelled'])
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Counters
        $totalBookings = $user->bookings()->count();
        $activeBookings = $user->bookings()
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->count();

        return view('guest.dashboard', compact(
            'user',
            'upcomingBookings',
            'currentBookings',
            'pastBookings',
            'totalBookings',
            'activeBookings'
        ));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('guest.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:15|unique:users,phone,' . $user->id,
        ]);

        $user->update($request->only('name', 'email', 'phone'));

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect'
            ]);
        }

        Auth::user()->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password updated successfully!');
    }
}
