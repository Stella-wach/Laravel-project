@extends('layouts.app')

@section('title', 'Manage Room Types - Admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-cyan-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-4xl font-bold bg-gradient-to-r from-cyan-600 to-blue-600 bg-clip-text text-transparent">
                    Room Types
                </h1>
                <p class="text-slate-600 mt-2 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Manage your hotel room categories
                </p>
            </div>
            <a href="{{ route('admin.room-types.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 text-white font-semibold hover:shadow-xl hover:shadow-cyan-500/50 transition-all hover:-translate-y-0.5 whitespace-nowrap">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Room Type
            </a>
        </div>

        <!-- Room Types Grid -->
        @if($roomTypes->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($roomTypes as $roomType)
                    <div class="group bg-white rounded-2xl shadow-lg shadow-blue-100/50 overflow-hidden hover:shadow-2xl hover:shadow-blue-200/50 transition-all duration-300 hover:-translate-y-1 border border-white">
                        <!-- Image -->
                        <div class="relative overflow-hidden h-56">
                            @if($roomType->image)
                                <img src="{{ asset('storage/' . $roomType->image) }}" alt="{{ $roomType->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-cyan-400 via-blue-500 to-indigo-600 flex items-center justify-center">
                                    <svg class="w-24 h-24 text-white opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                </div>
                            @endif
                            
                            <!-- Room Count Badge -->
                            <div class="absolute top-4 right-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 backdrop-blur-sm text-slate-800 text-xs font-bold shadow-lg">
                                    <svg class="w-4 h-4 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                    {{ $roomType->rooms_count }} Room{{ $roomType->rooms_count != 1 ? 's' : '' }}
                                </span>
                            </div>

                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <!-- Title -->
                            <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-cyan-600 transition-colors">
                                {{ $roomType->name }}
                            </h3>

                            <!-- Description -->
                            <p class="text-slate-600 text-sm mb-4 line-clamp-2 leading-relaxed">
                                {{ $roomType->description }}
                            </p>

                            <!-- Details Grid -->
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <!-- Price -->
                                <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-3 border border-emerald-100">
                                    <div class="flex items-center gap-2 mb-1">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span class="text-xs font-semibold text-emerald-700 uppercase">Price</span>
                                    </div>
                                    <p class="font-bold text-slate-900">KES {{ number_format($roomType->base_price) }}</p>
                                    <p class="text-xs text-slate-600">per night</p>
                                </div>

                                <!-- Capacity -->
                                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-3 border border-blue-100">
                                    <div class="flex items-center gap-2 mb-1">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        <span class="text-xs font-semibold text-blue-700 uppercase">Capacity</span>
                                    </div>
                                    <p class="font-bold text-slate-900">{{ $roomType->capacity }}</p>
                                    <p class="text-xs text-slate-600">{{ $roomType->capacity == 1 ? 'Guest' : 'Guests' }}</p>
                                </div>
                            </div>

                            <!-- Amenities -->
                            @php
                                $amenities = $roomType->amenities;
                                if (is_string($amenities)) {
                                    $amenities = array_map('trim', explode(',', $amenities));
                                }
                                if (!is_array($amenities)) {
                                    $amenities = [];
                                }
                            @endphp

                            @if(count($amenities) > 0)
                                <div class="mb-4">
                                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Amenities</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach(array_slice($amenities, 0, 3) as $amenity)
                                            <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-700 text-xs font-medium px-2.5 py-1 rounded-lg">
                                                <svg class="w-3 h-3 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                {{ $amenity }}
                                            </span>
                                        @endforeach

                                        @if(count($amenities) > 3)
                                            <span class="inline-flex items-center bg-gradient-to-r from-cyan-100 to-blue-100 text-cyan-700 text-xs font-semibold px-2.5 py-1 rounded-lg">
                                                +{{ count($amenities) - 3 }} more
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Actions -->
                            <div class="flex gap-2 pt-4 border-t border-slate-100">
                                <a href="{{ route('admin.room-types.edit', $roomType->id) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border-2 border-cyan-600 text-cyan-600 hover:bg-cyan-50 font-semibold transition-all text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </a>
                                <form action="{{ route('admin.room-types.destroy', $roomType->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this room type?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border-2 border-rose-600 text-rose-600 hover:bg-rose-50 font-semibold transition-all text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-lg shadow-blue-100/50 p-16 text-center border border-white">
                <div class="w-32 h-32 mx-auto mb-6 rounded-full bg-gradient-to-br from-cyan-100 to-blue-200 flex items-center justify-center">
                    <svg class="w-16 h-16 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 mb-2">No room types found</h3>
                <p class="text-slate-600 mb-8 max-w-md mx-auto">Get started by adding your first room type to begin managing your hotel inventory</p>
                <a href="{{ route('admin.room-types.create') }}" class="inline-flex items-center gap-2 px-8 py-3 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 text-white font-semibold hover:shadow-xl hover:shadow-cyan-500/50 transition-all hover:-translate-y-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Your First Room Type
                </a>
            </div>
        @endif
    </div>
</div>
@endsection