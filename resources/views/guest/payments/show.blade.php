@extends('layouts.app')

@section('title', 'Payment - Hotel Booking System')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-800">Complete Your Payment</h1>
            <p class="text-gray-600 mt-2">Booking Number: <span class="font-semibold text-blue-600">{{ $booking->booking_number }}</span></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Payment Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md p-8">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Pay with M-Pesa</h2>

                    <form action="{{ route('guest.payment.initiate', $booking->id) }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- M-Pesa Phone Number -->
                        <div>
                            <label for="phone_number" class="label">M-Pesa Phone Number <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <input 
                                    type="tel" 
                                    id="phone_number" 
                                    name="phone_number" 
                                    value="{{ old('phone_number', auth()->user()->phone) }}"
                                    required
                                    class="input-field pl-10 @error('phone_number') border-red-500 @enderror"
                                    placeholder="0712345678 or 254712345678"
                                >
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Enter the M-Pesa number to receive the STK push</p>
                            @error('phone_number')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Instructions -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h3 class="font-semibold text-blue-900 mb-2">📱 How it works:</h3>
                            <ol class="list-decimal list-inside space-y-1 text-sm text-blue-800">
                                <li>Click "Pay Now" button below</li>
                                <li>You'll receive an M-Pesa prompt on your phone</li>
                                <li>Enter your M-Pesa PIN to complete payment</li>
                                <li>You'll receive instant confirmation</li>
                                <li>Your booking will be confirmed automatically</li>
                            </ol>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full btn-success flex items-center justify-center py-4 text-lg">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Pay KES {{ number_format($booking->total_price) }} Now
                        </button>
                    </form>

                    <!-- Alternative Payment Info -->
                    <div class="mt-6 pt-6 border-t">
                        <p class="text-sm text-gray-600 text-center">
                            Having trouble? Contact us at 
                            <a href="tel:+254712345678" class="text-blue-600 hover:text-blue-700 font-medium">
                                0712 345 678
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Booking Details Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Booking Details</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Room</p>
                            <p class="font-medium text-gray-800">{{ $booking->room->roomType->name }}</p>
                            <p class="text-sm text-gray-600">Room {{ $booking->room->room_number }}</p>
                        </div>

                        <div class="border-t pt-4">
                            <p class="text-xs text-gray-500 uppercase">Check-in</p>
                            <p class="font-medium text-gray-800">{{ $booking->check_in_date->format('D, M d, Y') }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500 uppercase">Check-out</p>
                            <p class="font-medium text-gray-800">{{ $booking->check_out_date->format('D, M d, Y') }}</p>
                        </div>

                        <div class="border-t pt-4">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600">{{ $booking->number_of_nights }} nights</span>
                                <span class="font-medium text-gray-800">{{ $booking->number_of_guests }} guests</span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4 border-t-2 border-blue-600">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700 font-medium">Total Amount</span>
                                <span class="text-2xl font-bold text-blue-600">
                                    KES {{ number_format($booking->total_price) }}
                                </span>
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <div class="pt-4 border-t">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-blue-100 text-blue-800
                                @endif">
                                Status: {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Security Badge -->
                <div class="mt-6 bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-green-600 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <div class="text-xs text-green-800">
                            <p class="font-semibold mb-1">🔒 Secure Payment</p>
                            <p>Your payment is processed securely through M-Pesa</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection