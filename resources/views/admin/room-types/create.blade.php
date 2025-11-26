@extends('layouts.app')

@section('title', isset($roomType) ? 'Edit Room Type' : 'Add Room Type')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('admin.room-types.index') }}" class="w-10 h-10 rounded-xl bg-white shadow-md flex items-center justify-center hover:shadow-lg transition-all hover:-translate-x-1">
                    <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                    {{ isset($roomType) ? 'Edit' : 'Add New' }} Room Type
                </h1>
            </div>
            <p class="text-slate-600 ml-13 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                {{ isset($roomType) ? 'Update' : 'Create' }} room category details and pricing
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-2xl shadow-blue-100/50 border border-white overflow-hidden">
            <form 
                action="{{ isset($roomType) ? route('admin.room-types.update', $roomType->id) : route('admin.room-types.store') }}" 
                method="POST" 
                enctype="multipart/form-data"
            >
                @csrf
                @if(isset($roomType))
                    @method('PUT')
                @endif

                <div class="p-8 space-y-8">
                    <!-- Basic Information Section -->
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/50">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900">Basic Information</h2>
                        </div>

                        <div class="space-y-6">
                            <!-- Room Type Name -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Room Type Name <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name', $roomType->name ?? '') }}"
                                    required
                                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none @error('name') border-red-500 @enderror" 
                                    placeholder="e.g., Standard Single, Deluxe Suite"
                                >
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Description
                                </label>
                                <textarea 
                                    id="description" 
                                    name="description" 
                                    rows="4"
                                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none resize-none @error('description') border-red-500 @enderror" 
                                    placeholder="Describe the room type, its features, and what makes it special..."
                                >{{ old('description', $roomType->description ?? '') }}</textarea>
                                @error('description')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Pricing & Capacity Section -->
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/50">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900">Pricing & Capacity</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Base Price -->
                            <div>
                                <label for="base_price" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Base Price (KES) <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-semibold">KES</span>
                                    <input 
                                        type="number" 
                                        id="base_price" 
                                        name="base_price" 
                                        value="{{ old('base_price', $roomType->base_price ?? '') }}"
                                        step="0.01"
                                        min="0"
                                        required
                                        class="w-full pl-16 pr-4 py-3 rounded-xl border-2 border-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none @error('base_price') border-red-500 @enderror" 
                                        placeholder="5000.00"
                                    >
                                </div>
                                @error('base_price')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Capacity -->
                            <div>
                                <label for="capacity" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Guest Capacity <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2">
                                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                    </span>
                                    <input 
                                        type="number" 
                                        id="capacity" 
                                        name="capacity" 
                                        value="{{ old('capacity', $roomType->capacity ?? '') }}"
                                        min="1"
                                        required
                                        class="w-full pl-12 pr-4 py-3 rounded-xl border-2 border-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none @error('capacity') border-red-500 @enderror" 
                                        placeholder="2"
                                    >
                                </div>
                                @error('capacity')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Amenities Section -->
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center shadow-lg shadow-violet-500/50">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-slate-900">Amenities</h2>
                                <p class="text-sm text-slate-500">Select all amenities available for this room type</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @php
                                $availableAmenities = ['WiFi', 'TV', 'Smart TV', 'Air Conditioning', 'Private Bathroom', 'Luxury Bathroom', 
                                    'Mini Fridge', 'Mini Bar', 'Full Bar', 'City View', 'Panoramic View', 'Work Desk', 
                                    'Living Area', 'Dining Area', 'Room Service', 'Butler Service', 'Jacuzzi', 'Multiple Beds', 'Extra Space'];
                                $selectedAmenities = old('amenities', isset($roomType) && $roomType->amenities ? $roomType->amenities : []);
                            @endphp
                            
                            @foreach($availableAmenities as $amenity)
                                <label class="relative flex items-center p-3 rounded-xl border-2 border-slate-200 hover:border-violet-500 hover:bg-violet-50/50 cursor-pointer transition-all group {{ in_array($amenity, $selectedAmenities) ? 'border-violet-500 bg-violet-50' : '' }}">
                                    <input 
                                        type="checkbox" 
                                        name="amenities[]" 
                                        value="{{ $amenity }}"
                                        {{ in_array($amenity, $selectedAmenities) ? 'checked' : '' }}
                                        class="w-5 h-5 text-violet-600 focus:ring-violet-500 border-slate-300 rounded transition-all"
                                    >
                                    <span class="ml-3 text-sm font-medium text-slate-700 group-hover:text-violet-700">
                                        {{ $amenity }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Image Upload Section -->
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-lg shadow-amber-500/50">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900">Room Image</h2>
                        </div>
                        
                        @if(isset($roomType) && $roomType->image)
                            <div class="mb-6 relative group">
                                <img src="{{ asset('storage/' . $roomType->image) }}" alt="{{ $roomType->name }}" class="w-full h-64 object-cover rounded-2xl shadow-lg">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity rounded-2xl flex items-center justify-center">
                                    <p class="text-white font-semibold">Upload new image to replace</p>
                                </div>
                            </div>
                        @endif
                        
                        <div class="relative">
                            <input 
                                type="file" 
                                id="image" 
                                name="image" 
                                accept="image/*"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                            >
                            <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center hover:border-amber-500 hover:bg-amber-50/50 transition-all @error('image') border-red-500 @enderror">
                                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-amber-100 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                </div>
                                <p class="text-slate-700 font-semibold mb-1">Click to upload or drag and drop</p>
                                <p class="text-sm text-slate-500">Recommended: 800x600px, JPG or PNG, max 2MB</p>
                            </div>
                        </div>
                        @error('image')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-slate-50 px-8 py-6 flex items-center justify-between border-t border-slate-200">
                    <a href="{{ route('admin.room-types.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl border-2 border-slate-300 text-slate-700 font-semibold hover:bg-slate-100 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 px-8 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold hover:shadow-xl hover:shadow-blue-500/50 transition-all hover:-translate-y-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ isset($roomType) ? 'Update' : 'Create' }} Room Type
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection