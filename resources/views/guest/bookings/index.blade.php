@extends('layouts.app')

@section('title', 'My Bookings - Hotel Booking System')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">My Bookings</h1>
            <p class="text-gray-600 mt-2">View and manage all your reservations</p>
        </div>

        @if($bookings->count() > 0)
            <!-- Bookings List -->
            <div class="space-y-6">
                @foreach($bookings as $booking)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
                        <div class="p-6">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                                <!-- Booking Info -->
                                <div class="flex-1">
                                    <div class="flex items-start justify-between mb-4">
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-800">{{ $booking->room->roomType->name }}</h3>
                                            <p class="text-sm text-gray-600 mt-1">Booking #{{ $booking->booking_number }}</p>
                                            <p class="text-sm text-gray-600">Room {{ $booking->room->room_number }} • {{ $booking->room->roomType->capacity }} Guests</p>
                                        </div>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                            @if($booking->status === 'confirmed') bg-green-100 text-green-800
                                            @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($booking->status === 'checked_in') bg-blue-100 text-blue-800
                                            @elseif($booking->status === 'checked_out') bg-gray-100 text-gray-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase">Check-in</p>
                                            <p class="font-medium text-gray-800">{{ $booking->check_in_date->format('M d, Y') }}</p>
                                            <p class="text-sm text-gray-600">{{ $booking->check_in_date->format('l') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase">Check-out</p>
                                            <p class="font-medium text-gray-800">{{ $booking->check_out_date->format('M d, Y') }}</p>
                                            <p class="text-sm text-gray-600">{{ $booking->check_out_date->format('l') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase">Duration</p>
                                            <p class="font-medium text-gray-800">{{ $booking->number_of_nights }} {{ $booking->number_of_nights == 1 ? 'Night' : 'Nights' }}</p>
                                            <p class="text-sm text-gray-600">{{ $booking->number_of_guests }} {{ $booking->number_of_guests == 1 ? 'Guest' : 'Guests' }}</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between pt-4 border-t">
                                        <div>
                                            <p class="text-sm text-gray-600">Total Amount</p>
                                            <p class="text-2xl font-bold text-gray-800">KES {{ number_format($booking->total_price) }}</p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            @if($booking->payment)
                                                <span class="text-xs px-2 py-1 rounded-full {{ $booking->payment->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                    Payment: {{ ucfirst($booking->payment->status) }}
                                                </span>
                                            @else
                                                <span class="text-xs px-2 py-1 rounded-full bg-red-100 text-red-800">
                                                    Payment Pending
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="mt-6 lg:mt-0 lg:ml-8 flex flex-col space-y-2 lg:w-48">
                                    <a href="{{ route('guest.bookings.show', $booking->id) }}" class="btn-primary text-center text-sm">
                                        View Details
                                    </a>
                                    
                                    @if($booking->status === 'pending' && (!$booking->payment || $booking->payment->status !== 'completed'))
                                        <a href="{{ route('guest.payment.show', $booking->id) }}" class="btn-success text-center text-sm">
                                            Pay Now
                                        </a>
                                    @endif

                                    @if($booking->payment && $booking->payment->status === 'completed')
                                        <a href="{{ route('guest.payments.receipt', $booking->payment->id) }}" class="border border-blue-600 text-blue-600 hover:bg-blue-50 font-semibold py-2 px-4 rounded-lg transition text-center text-sm">
                                            View Receipt
                                        </a>
                                    @endif

                                    @if($booking->canBeCancelled())
                                        <form action="{{ route('guest.bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                            @csrf
                                            <button type="submit" class="w-full border border-red-600 text-red-600 hover:bg-red-50 font-semibold py-2 px-4 rounded-lg transition text-sm">
                                                Cancel Booking
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $bookings->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">No Bookings Yet</h3>
                <p class="text-gray-600 mb-6">You haven't made any reservations. Start exploring our rooms!</p>
                <a href="{{ route('guest.rooms.index') }}" class="btn-primary inline-block">
                    Browse Rooms
                </a>
            </div>
        @endif
    </div>
</div>
@endsection