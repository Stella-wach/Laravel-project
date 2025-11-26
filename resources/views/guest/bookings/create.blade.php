@extends('layouts.app')

@section('title', 'Create Booking - Hotel Booking System')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Create Your Booking</h1>
            <p class="text-gray-600 mt-2">Fill in the details to reserve your room</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Booking Form -->
            <div class="lg:col-span-2">
                <form action="{{ route('guest.bookings.store') }}" method="POST" class="bg-white rounded-xl shadow-md p-8 space-y-6">
                    @csrf

                    <!-- Room Selection -->
                    <div>
                        <label for="room_type_id" class="label">Select Room Type <span class="text-red-500">*</span></label>
                        <select 
                            id="room_type_id" 
                            name="room_type_id" 
                            required
                            class="input-field @error('room_type_id') border-red-500 @enderror"
                            onchange="updatePrice()"
                        >
                            <option value="">Choose a room type...</option>
                            @foreach($roomTypes as $type)
                                <option 
                                    value="{{ $type->id }}" 
                                    data-price="{{ $type->base_price }}"
                                    data-capacity="{{ $type->capacity }}"
                                    {{ old('room_type_id', $selectedRoomType->id ?? '') == $type->id ? 'selected' : '' }}
                                >
                                    {{ $type->name }} - KES {{ number_format($type->base_price) }}/night
                                </option>
                            @endforeach
                        </select>
                        @error('room_type_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Check-in Date -->
                    <div>
                        <label for="check_in_date" class="label">Check-in Date <span class="text-red-500">*</span></label>
                        <input 
                            type="date" 
                            id="check_in_date" 
                            name="check_in_date" 
                            value="{{ old('check_in_date', $checkIn ?? '') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                            class="input-field @error('check_in_date') border-red-500 @enderror"
                            onchange="updateCheckoutMin(); calculateTotal();"
                        >
                        @error('check_in_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Check-out Date -->
                    <div>
                        <label for="check_out_date" class="label">Check-out Date <span class="text-red-500">*</span></label>
                        <input 
                            type="date" 
                            id="check_out_date" 
                            name="check_out_date" 
                            value="{{ old('check_out_date', $checkOut ?? '') }}"
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                            required
                            class="input-field @error('check_out_date') border-red-500 @enderror"
                            onchange="calculateTotal()"
                        >
                        @error('check_out_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Number of Guests -->
                    <div>
                        <label for="number_of_guests" class="label">Number of Guests <span class="text-red-500">*</span></label>
                        <input 
                            type="number" 
                            id="number_of_guests" 
                            name="number_of_guests" 
                            value="{{ old('number_of_guests', $guests ?? 1) }}"
                            min="1"
                            required
                            class="input-field @error('number_of_guests') border-red-500 @enderror"
                        >
                        @error('number_of_guests')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Special Requests -->
                    <div>
                        <label for="special_requests" class="label">Special Requests (Optional)</label>
                        <textarea 
                            id="special_requests" 
                            name="special_requests" 
                            rows="4"
                            maxlength="500"
                            class="input-field @error('special_requests') border-red-500 @enderror"
                            placeholder="Any special requirements? (e.g., late check-in, extra pillows, etc.)"
                        >{{ old('special_requests') }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Maximum 500 characters</p>
                        @error('special_requests')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="flex items-start">
                        <input 
                            type="checkbox" 
                            id="terms" 
                            name="terms" 
                            required
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded mt-1"
                        >
                        <label for="terms" class="ml-2 text-sm text-gray-700">
                            I agree to the booking terms and cancellation policy
                        </label>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                        <a href="{{ route('guest.rooms.index') }}" class="btn-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn-primary">
                            Proceed to Payment
                        </button>
                    </div>
                </form>
            </div>

            <!-- Booking Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Booking Summary</h3>
                    
                    <div id="bookingSummary" class="space-y-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Room Type:</span>
                            <span class="font-medium text-gray-800" id="summaryRoom">-</span>
                        </div>
                        
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Check-in:</span>
                            <span class="font-medium text-gray-800" id="summaryCheckIn">-</span>
                        </div>
                        
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Check-out:</span>
                            <span class="font-medium text-gray-800" id="summaryCheckOut">-</span>
                        </div>
                        
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Number of Nights:</span>
                            <span class="font-medium text-gray-800" id="summaryNights">0</span>
                        </div>
                        
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Guests:</span>
                            <span class="font-medium text-gray-800" id="summaryGuests">1</span>
                        </div>
                        
                        <div class="border-t pt-4">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600">Price per night:</span>
                                <span class="font-medium text-gray-800" id="summaryPricePerNight">KES 0</span>
                            </div>
                            
                            <div class="flex justify-between text-lg font-bold">
                                <span class="text-gray-800">Total:</span>
                                <span class="text-blue-600" id="summaryTotal">KES 0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-xs text-blue-800">
                            <strong>💡 Note:</strong> You'll be redirected to payment after booking. Pay via M-Pesa to confirm your reservation.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function updateCheckoutMin() {
        const checkIn = document.getElementById('check_in_date').value;
        if (checkIn) {
            const minCheckout = new Date(checkIn);
            minCheckout.setDate(minCheckout.getDate() + 1);
            document.getElementById('check_out_date').min = minCheckout.toISOString().split('T')[0];
        }
    }

    function updatePrice() {
        const select = document.getElementById('room_type_id');
        const selectedOption = select.options[select.selectedIndex];
        
        if (selectedOption.value) {
            document.getElementById('summaryRoom').textContent = selectedOption.text.split(' - ')[0];
            calculateTotal();
        } else {
            document.getElementById('summaryRoom').textContent = '-';
        }
    }

    function calculateTotal() {
        const roomSelect = document.getElementById('room_type_id');
        const checkIn = document.getElementById('check_in_date').value;
        const checkOut = document.getElementById('check_out_date').value;
        const guests = document.getElementById('number_of_guests').value;

        const selectedOption = roomSelect.options[roomSelect.selectedIndex];
        
        if (selectedOption.value && checkIn && checkOut) {
            const pricePerNight = parseFloat(selectedOption.dataset.price);
            const checkInDate = new Date(checkIn);
            const checkOutDate = new Date(checkOut);
            const nights = Math.max(0, Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24)));
            const total = nights * pricePerNight;

            document.getElementById('summaryCheckIn').textContent = new Date(checkIn).toLocaleDateString();
            document.getElementById('summaryCheckOut').textContent = new Date(checkOut).toLocaleDateString();
            document.getElementById('summaryNights').textContent = nights;
            document.getElementById('summaryGuests').textContent = guests;
            document.getElementById('summaryPricePerNight').textContent = 'KES ' + pricePerNight.toLocaleString();
            document.getElementById('summaryTotal').textContent = 'KES ' + total.toLocaleString();
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        updatePrice();
        calculateTotal();
        updateCheckoutMin();
        
        // Add listeners
        document.getElementById('number_of_guests').addEventListener('input', calculateTotal);
    });
</script>
@endpush
@endsection