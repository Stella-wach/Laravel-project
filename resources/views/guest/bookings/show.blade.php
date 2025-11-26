@extends('layouts.app')

@section('title', 'Booking Details')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('guest.bookings.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center text-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to My Bookings
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-8 text-white">
                <h1 class="text-3xl font-bold mb-2">Booking Confirmed! 🎉</h1>
                <p class="text-blue-100">Booking Number: <span class="font-semibold">{{ $booking->booking_number }}</span></p>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Room Details</h2>
                            <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                                <div>
                                    <p class="text-sm text-gray-600">Room Type</p>
                                    <p class="font-semibold text-gray-800">{{ $booking->room->roomType->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Room Number</p>
                                    <p class="font-semibold text-gray-800">{{ $booking->room->room_number }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Floor</p>
                                    <p class="font-semibold text-gray-800">{{ $booking->room->floor }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Stay Information</h2>
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-600">Check-in</p>
                                        <p class="font-medium">{{ $booking->check_in_date->format('l, F d, Y') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-600">Check-out</p>
                                        <p class="font-medium">{{ $booking->check_out_date->format('l, F d, Y') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-600">Guests</p>
                                        <p class="font-medium">{{ $booking->number_of_guests }} {{ $booking->number_of_guests == 1 ? 'Guest' : 'Guests' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($booking->special_requests)
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800 mb-4">Special Requests</h2>
                                <p class="text-gray-700">{{ $booking->special_requests }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Booking Status</h2>
                            <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
                                @if($booking->status === 'confirmed') bg-green-100 text-green-800
                                @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($booking->status === 'checked_in') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>

                        <div>
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Payment Summary</h2>
                            <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">{{ $booking->number_of_nights }} × KES {{ number_format($booking->room->roomType->base_price) }}</span>
                                    <span class="font-medium">KES {{ number_format($booking->total_price) }}</span>
                                </div>
                                <div class="border-t pt-3 flex justify-between items-center">
                                    <span class="text-lg font-semibold text-gray-800">Total</span>
                                    <span class="text-2xl font-bold text-blue-600">KES {{ number_format($booking->total_price) }}</span>
                                </div>
                                @if($booking->payment)
                                    <div class="pt-2 border-t">
                                        <p class="text-sm text-gray-600">Payment Status:</p>
                                        <span class="text-sm font-medium {{ $booking->payment->status === 'completed' ? 'text-green-600' : 'text-yellow-600' }}">
                                            {{ ucfirst($booking->payment->status) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="space-y-3">
                            @if($booking->payment && $booking->payment->status === 'completed')
                                <a href="{{ route('guest.payments.receipt', $booking->payment->id) }}" class="btn-primary w-full text-center block">
                                    Download Receipt
                                </a>
                            @elseif($booking->status === 'pending')
                                <a href="{{ route('guest.payment.show', $booking->id) }}" class="btn-success w-full text-center block">
                                    Complete Payment
                                </a>
                            @endif
                            
                            @if($booking->canBeCancelled())
                                <form action="{{ route('guest.bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Cancel this booking?');">
                                    @csrf
                                    <button type="submit" class="w-full btn-danger">
                                        Cancel Booking
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection