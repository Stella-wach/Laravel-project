@extends('layouts.app')

@section('title', 'Browse Rooms - Hotel Booking System')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Browse Our Rooms</h1>
            <p class="text-gray-600 mt-2">Find the perfect room for your stay</p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <form method="GET" action="{{ route('guest.rooms.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Min Price (KES)</label>
                    <input type="number" name="min_price" value="{{ request('min_price') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="0">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Max Price (KES)</label>
                    <input type="number" name="max_price" value="{{ request('max_price') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="50000">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                    <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Default</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                        Apply Filters
                    </button>
                </div>

            </form>
        </div>

        <!-- Room Grid -->
        @if($roomTypes->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                @foreach($roomTypes as $roomType)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">

                        <!-- Room Image -->
                        @if($roomType->image)
                            <img src="{{ asset('storage/' . $roomType->image) }}" alt="{{ $roomType->name }}" class="w-full h-56 object-cover">
                        @else
                            <div class="w-full h-56 bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center">
                                <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                     alt="Luxury Room" 
                                     class="w-full h-full object-cover">
                            </div>
                        @endif

                        <!-- Room Details -->
                        <div class="p-6">

                            <div class="flex items-start justify-between mb-3">
                                <h3 class="text-xl font-bold text-gray-800">{{ $roomType->name }}</h3>

                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    {{ $roomType->availableRooms->count() }} Available
                                </span>
                            </div>

                            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($roomType->description, 100) }}</p>

                            <!-- Amenities -->
                            @if(count($roomType->amenities_list) > 0)
                                <div class="flex flex-wrap gap-2 mb-4">
                                    
                                    @foreach(array_slice($roomType->amenities_list, 0, 3) as $amenity)
                                        <span class="bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded">
                                            {{ $amenity }}
                                        </span>
                                    @endforeach

                                    @if(count($roomType->amenities_list) > 3)
                                        <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded">
                                            +{{ count($roomType->amenities_list) - 3 }} more
                                        </span>
                                    @endif

                                </div>
                            @endif

                            <!-- Capacity & Price -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <span class="text-sm">Up to {{ $roomType->capacity }} guests</span>
                                </div>

                                <div class="text-right">
                                    <span class="text-2xl font-bold text-blue-600">KES {{ number_format($roomType->base_price) }}</span>
                                    <p class="text-sm text-gray-500">/night</p>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex space-x-2">
                                <a href="{{ route('guest.rooms.show', $roomType->id) }}"
                                   class="flex-1 text-center border border-blue-600 text-blue-600 hover:bg-blue-50 font-semibold py-2 px-4 rounded-lg transition">
                                    View Details
                                </a>

                                <a href="{{ route('guest.bookings.create', ['room_type_id' => $roomType->id]) }}"
                                   class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                                    Book Now
                                </a>
                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2060&q=80" 
                     alt="No rooms found" 
                     class="w-32 h-32 object-cover rounded-full mx-auto mb-4">
                
                <h3 class="text-xl font-semibold text-gray-800 mb-2">No rooms found</h3>
                <p class="text-gray-600 mb-4">Try adjusting your filters</p>

                <a href="{{ route('guest.rooms.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition inline-block">
                    Clear Filters
                </a>
            </div>
        @endif

    </div>
</div>
@endsection