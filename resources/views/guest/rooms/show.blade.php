@extends('layouts.app')

@section('title', $roomType->name . ' - Delux Luxury Hotel')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-white min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-8">
            <ol class="flex items-center space-x-3 text-sm text-gray-600">
                <li>
                    <a href="{{ route('guest.dashboard') }}" class="hover:text-primary-600 transition-colors duration-200 flex items-center">
                        <i class="fas fa-home mr-2"></i>
                        Dashboard
                    </a>
                </li>
                <li><i class="fas fa-chevron-right text-gray-400 text-xs"></i></li>
                <li>
                    <a href="{{ route('guest.rooms.index') }}" class="hover:text-primary-600 transition-colors duration-200 flex items-center">
                        <i class="fas fa-door-open mr-2"></i>
                        Browse Suites
                    </a>
                </li>
                <li><i class="fas fa-chevron-right text-gray-400 text-xs"></i></li>
                <li class="text-gray-800 font-semibold flex items-center">
                    <i class="fas fa-star text-yellow-500 mr-2"></i>
                    {{ $roomType->name }}
                </li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Room Image Gallery -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    @if($roomType->image)
                        <img src="{{ asset('storage/' . $roomType->image) }}" 
                             alt="{{ $roomType->name }}" 
                             class="w-full h-96 object-cover">
                    @else
                        <!-- Default room images from Unsplash -->
                        <div class="relative w-full h-96 bg-gradient-to-br from-primary-500 to-secondary-500 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                 alt="Luxury Hotel Room" 
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/20"></div>
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm rounded-full px-4 py-2">
                                <span class="text-primary-600 font-semibold text-sm">Featured Suite</span>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Additional Room Images -->
                    <div class="grid grid-cols-3 gap-2 p-4 bg-gray-50">
                        <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=958&q=80" 
                                 alt="Room Interior" 
                                 class="w-full h-24 object-cover hover:scale-110 transition-transform duration-300 cursor-pointer">
                        </div>
                        <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" 
                                 alt="Bathroom" 
                                 class="w-full h-24 object-cover hover:scale-110 transition-transform duration-300 cursor-pointer">
                        </div>
                        <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" 
                                 alt="Room View" 
                                 class="w-full h-24 object-cover hover:scale-110 transition-transform duration-300 cursor-pointer">
                        </div>
                    </div>
                </div>

                <!-- Room Info -->
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <div class="flex items-start justify-between mb-6">
                        <div class="space-y-3">
                            <div class="flex items-center space-x-4">
                                <h1 class="text-4xl font-bold text-gray-800">{{ $roomType->name }}</h1>
                                <div class="flex space-x-1">
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                </div>
                            </div>
                            <div class="flex items-center space-x-6 text-gray-600">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-user-friends text-primary-500"></i>
                                    <span>Up to {{ $roomType->capacity }} {{ $roomType->capacity == 1 ? 'guest' : 'guests' }}</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-expand-arrows-alt text-primary-500"></i>
                                    <span>45 m²</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-bed text-primary-500"></i>
                                    <span>King Size</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-4xl font-bold text-primary-600">KES {{ number_format($roomType->base_price) }}</span>
                            <p class="text-gray-600 text-sm">per night</p>
                            <p class="text-green-600 text-sm font-semibold mt-1">
                                <i class="fas fa-bolt mr-1"></i>Free Cancellation
                            </p>
                        </div>
                    </div>

                    <div class="border-t pt-6">
                        <h2 class="text-2xl font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-file-alt mr-3 text-primary-500"></i>
                            Suite Description
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-lg">{{ $roomType->description }}</p>
                    </div>
                </div>

                <!-- Amenities -->
                @if($roomType->amenities && count($roomType->amenities) > 0)
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-spa mr-3 text-primary-500"></i>
                            Premium Amenities
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($roomType->amenities as $amenity)
                                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg hover:bg-primary-50 transition-colors duration-200">
                                    <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-check text-primary-600 text-sm"></i>
                                    </div>
                                    <span class="text-gray-700 font-medium">{{ $amenity }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Additional Features -->
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-crown mr-3 text-yellow-500"></i>
                        Delux Exclusive Features
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-primary-100 to-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-concierge-bell text-primary-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-1">24/7 Concierge</h3>
                                <p class="text-gray-600 text-sm">Personalized service at your fingertips</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-green-100 to-green-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-wifi text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-1">High-Speed WiFi</h3>
                                <p class="text-gray-600 text-sm">Complimentary premium internet access</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-100 to-purple-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-utensils text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-1">Room Service</h3>
                                <p class="text-gray-600 text-sm">Gourmet dining delivered to your suite</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-100 to-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-tv text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-1">Smart Entertainment</h3>
                                <p class="text-gray-600 text-sm">4K TV with streaming services</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl p-6 sticky top-24 border border-gray-100">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-calendar-check text-white text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800">Check Availability</h2>
                        <p class="text-gray-600 text-sm mt-1">Plan your luxury stay</p>
                    </div>
                    
                    <form id="availabilityForm" class="space-y-4">
                        @csrf
                        <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-sign-in-alt mr-2 text-primary-500"></i>
                                Check-in Date
                            </label>
                            <input 
                                type="date" 
                                name="check_in" 
                                id="check_in"
                                min="{{ date('Y-m-d') }}"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-sign-out-alt mr-2 text-primary-500"></i>
                                Check-out Date
                            </label>
                            <input 
                                type="date" 
                                name="check_out" 
                                id="check_out"
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-user-friends mr-2 text-primary-500"></i>
                                Number of Guests
                            </label>
                            <select name="guests" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200">
                                @for($i = 1; $i <= $roomType->capacity; $i++)
                                    <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'Guest' : 'Guests' }}</option>
                                @endfor
                            </select>
                        </div>

                        <button type="button" onclick="checkAvailability()" 
                                class="w-full bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-search mr-3"></i>
                            Check Availability
                        </button>
                    </form>

                    <!-- Availability Result -->
                    <div id="availabilityResult" class="mt-6 hidden"></div>

                    <!-- Room Stats -->
                    <div class="mt-6 pt-6 border-t space-y-4">
                        <div class="flex items-center justify-between text-sm p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-door-open mr-2 text-primary-500"></i>
                                Available Suites:
                            </span>
                            <span class="font-bold text-gray-800">{{ $roomType->availableRooms->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-building mr-2 text-primary-500"></i>
                                Total Suites:
                            </span>
                            <span class="font-bold text-gray-800">{{ $roomType->rooms->count() }}</span>
                        </div>
                    </div>

                    <!-- Quick Book Button -->
                    <a href="{{ route('guest.bookings.create', ['room_type_id' => $roomType->id]) }}" 
                       class="mt-6 block w-full bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-gray-900 font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 text-center">
                        <i class="fas fa-gem mr-3"></i>
                        Book This Suite
                    </a>

                    <!-- Trust Badges -->
                    <div class="mt-6 pt-6 border-t">
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div class="p-2">
                                <i class="fas fa-shield-alt text-green-500 text-xl mb-2"></i>
                                <p class="text-xs text-gray-600">Secure Payment</p>
                            </div>
                            <div class="p-2">
                                <i class="fas fa-mobile-alt text-blue-500 text-xl mb-2"></i>
                                <p class="text-xs text-gray-600">M-Pesa Ready</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Update checkout min date when checkin changes
    document.getElementById('check_in').addEventListener('change', function() {
        const checkinDate = new Date(this.value);
        const checkoutDate = new Date(checkinDate);
        checkoutDate.setDate(checkoutDate.getDate() + 1);
        
        document.getElementById('check_out').min = checkoutDate.toISOString().split('T')[0];
        
        // If checkout is before new min date, clear it
        const currentCheckout = document.getElementById('check_out').value;
        if (currentCheckout && new Date(currentCheckout) < checkoutDate) {
            document.getElementById('check_out').value = '';
        }
    });

    function checkAvailability() {
        const form = document.getElementById('availabilityForm');
        const formData = new FormData(form);
        const resultDiv = document.getElementById('availabilityResult');
        const button = form.querySelector('button');
        
        // Show loading state
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i>Checking...';
        button.disabled = true;
        
        resultDiv.className = 'mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4';
        resultDiv.innerHTML = `
            <div class="flex items-center space-x-3">
                <i class="fas fa-spinner fa-spin text-blue-600"></i>
                <p class="text-blue-800 font-medium">Checking suite availability...</p>
            </div>
        `;
        resultDiv.classList.remove('hidden');

        fetch('{{ route("guest.rooms.check-availability") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.available) {
                const nights = data.price_calculation.nights;
                const total = data.price_calculation.total_price;
                
                resultDiv.className = 'mt-6 bg-green-50 border border-green-200 rounded-xl p-6';
                resultDiv.innerHTML = `
                    <div class="text-green-800">
                        <div class="flex items-center space-x-3 mb-4">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            <p class="font-bold text-lg">Suite Available!</p>
                        </div>
                        <p class="text-sm mb-4 bg-green-100 rounded-lg p-3">
                            <i class="fas fa-info-circle mr-2"></i>
                            ${data.count} suite(s) available for your selected dates
                        </p>
                        <div class="space-y-2 text-sm border-t border-green-200 pt-4">
                            <div class="flex justify-between">
                                <span>Suite Rate:</span>
                                <span class="font-semibold">KES ${data.price_calculation.price_per_night.toLocaleString()}/night</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Duration:</span>
                                <span class="font-semibold">${nights} night(s)</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold border-t border-green-200 pt-2 mt-2">
                                <span>Total Amount:</span>
                                <span class="text-green-700">KES ${total.toLocaleString()}</span>
                            </div>
                        </div>
                        <a href="{{ route('guest.bookings.create') }}?room_type_id={{ $roomType->id }}&check_in=${formData.get('check_in')}&check_out=${formData.get('check_out')}&guests=${formData.get('guests')}" 
                           class="mt-4 block w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 text-center">
                            <i class="fas fa-arrow-right mr-2"></i>
                            Proceed to Book
                        </a>
                    </div>
                `;
            } else {
                resultDiv.className = 'mt-6 bg-red-50 border border-red-200 rounded-xl p-6';
                resultDiv.innerHTML = `
                    <div class="text-red-800">
                        <div class="flex items-center space-x-3 mb-3">
                            <i class="fas fa-times-circle text-red-600 text-xl"></i>
                            <p class="font-bold text-lg">Suite Unavailable</p>
                        </div>
                        <p class="text-sm">No suites available for the selected dates. Please try different dates or contact our concierge for assistance.</p>
                        <button onclick="clearDates()" class="mt-3 w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200">
                            Clear Dates
                        </button>
                    </div>
                `;
            }
        })
        .catch(error => {
            resultDiv.className = 'mt-6 bg-red-50 border border-red-200 rounded-xl p-6';
            resultDiv.innerHTML = `
                <div class="text-red-800">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                        <p class="font-bold">Connection Error</p>
                    </div>
                    <p class="text-sm mt-2">Unable to check availability. Please check your connection and try again.</p>
                </div>
            `;
        })
        .finally(() => {
            // Restore button state
            button.innerHTML = originalText;
            button.disabled = false;
        });
    }

    function clearDates() {
        document.getElementById('check_in').value = '';
        document.getElementById('check_out').value = '';
        document.getElementById('availabilityResult').classList.add('hidden');
    }
</script>
@endpush
@endsection