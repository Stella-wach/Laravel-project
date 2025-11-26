@extends('layouts.app')

@section('title', 'Admin Dashboard - Hotel Booking System')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
        <p class="text-gray-600 mt-2">Hotel management overview</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Rooms -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="bg-blue-100 rounded-full p-3 mr-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Rooms</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalRooms }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $availableRooms }} available</p>
                </div>
            </div>
        </div>

        <!-- Occupied Rooms -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="bg-purple-100 rounded-full p-3 mr-4">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Occupied</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $occupiedRooms }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ number_format(($occupiedRooms / max($totalRooms, 1)) * 100, 1) }}% occupancy</p>
                </div>
            </div>
        </div>

        <!-- Total Guests -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="bg-green-100 rounded-full p-3 mr-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Guests</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalGuests }}</p>
                    <p class="text-xs text-gray-500 mt-1">Registered users</p>
                </div>
            </div>
        </div>

        <!-- Active Bookings -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
            <div class="flex items-center">
                <div class="bg-orange-100 rounded-full p-3 mr-4">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Active Bookings</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $activeBookings }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $pendingBookings }} pending</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Revenue Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-4 border rounded-lg">
                <p class="text-gray-500">Today's Revenue</p>
                <p class="text-2xl font-bold text-gray-800 mt-2">KES {{ number_format($todayRevenue) }}</p>
            </div>
            <div class="text-center p-4 border rounded-lg">
                <p class="text-gray-500">This Month</p>
                <p class="text-2xl font-bold text-gray-800 mt-2">KES {{ number_format($monthRevenue) }}</p>
            </div>
            <div class="text-center p-4 border rounded-lg">
                <p class="text-gray-500">Total Revenue</p>
                <p class="text-2xl font-bold text-gray-800 mt-2">KES {{ number_format($totalRevenue) }}</p>
            </div>
        </div>
    </div>

    <!-- Today's Activity -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Today's Check-ins</h3>
                <span class="bg-green-100 text-green-800 text-sm font-semibold px-3 py-1 rounded-full">{{ $todayCheckIns }}</span>
            </div>
            <p class="text-gray-600">Guests checking in today</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Today's Check-outs</h3>
                <span class="bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded-full">{{ $todayCheckOuts }}</span>
            </div>
            <p class="text-gray-600">Guests checking out today</p>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Bookings -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800">Recent Bookings</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    View All →
                </a>
            </div>

            @if($recentBookings->count() > 0)
                <div class="space-y-4">
                    @foreach($recentBookings as $booking)
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-800">{{ $booking->user->name }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">{{ $booking->room->roomType->name }} - Room {{ $booking->room->room_number }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ $booking->check_in_date->format('M d') }} - {{ $booking->check_out_date->format('M d, Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                        @if($booking->status === 'confirmed') bg-green-100 text-green-800
                                        @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($booking->status === 'checked_in') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                    <p class="text-sm font-semibold text-gray-800 mt-2">KES {{ number_format($booking->total_price) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    No recent bookings
                </div>
            @endif
        </div>

        <!-- Upcoming Check-ins -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800">Upcoming Check-ins</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    View All →
                </a>
            </div>

            @if($upcomingCheckIns->count() > 0)
                <div class="space-y-4">
                    @foreach($upcomingCheckIns as $booking)
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-800">{{ $booking->user->name }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">{{ $booking->room->roomType->name }} - Room {{ $booking->room->room_number }}</p>
                                    <p class="text-xs text-green-600 font-medium mt-1">
                                        Check-in: {{ $booking->check_in_date->format('M d, Y') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm text-gray-500">{{ $booking->number_of_nights }} nights</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    No upcoming check-ins
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <a href="{{ route('admin.room-types.create') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition group border border-gray-200">
                <div class="flex flex-col items-center text-center">
                    <div class="bg-blue-100 rounded-full p-3 mb-3 group-hover:bg-blue-200 transition">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800">Add Room Type</h3>
                </div>
            </a>

            <a href="{{ route('admin.rooms.create') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition group border border-gray-200">
                <div class="flex flex-col items-center text-center">
                    <div class="bg-green-100 rounded-full p-3 mb-3 group-hover:bg-green-200 transition">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800">Add Room</h3>
                </div>
            </a>

            <a href="{{ route('admin.bookings.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition group border border-gray-200">
                <div class="flex flex-col items-center text-center">
                    <div class="bg-purple-100 rounded-full p-3 mb-3 group-hover:bg-purple-200 transition">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800">View Bookings</h3>
                </div>
            </a>

            <a href="{{ route('admin.reports') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition group border border-gray-200">
                <div class="flex flex-col items-center text-center">
                    <div class="bg-orange-100 rounded-full p-3 mb-3 group-hover:bg-orange-200 transition">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800">View Reports</h3>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection