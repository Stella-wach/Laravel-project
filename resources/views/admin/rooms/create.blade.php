@extends('layouts.app')

@section('title', isset($room) ? 'Edit Room' : 'Add Room')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-4">
                <a href="{{ route('admin.rooms.index') }}" class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center hover:shadow-md transition-all border border-gray-200">
                    <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="text-2xl font-bold text-gray-900">
                    {{ isset($room) ? 'Edit Room' : 'Add New Room' }}
                </h1>
            </div>
            <p class="text-gray-600 ml-13">
                {{ isset($room) ? 'Update room details' : 'Add new room to your hotel' }}
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <form action="{{ isset($room) ? route('admin.rooms.update', $room->id) : route('admin.rooms.store') }}" method="POST">
                @csrf
                @if(isset($room))
                    @method('PUT')
                @endif

                <div class="p-6 space-y-6">
                    <!-- Room Type Section -->
                    <div class="space-y-4">
                        <h2 class="text-lg font-semibold text-gray-900 border-b border-gray-100 pb-2">
                            Room Category
                        </h2>

                        <div>
                            <label for="room_type_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Room Type <span class="text-red-500">*</span>
                            </label>
                            <select id="room_type_id" name="room_type_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">Select room type...</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('room_type_id', $room->room_type_id ?? '') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Location Details Section -->
                    <div class="space-y-4">
                        <h2 class="text-lg font-semibold text-gray-900 border-b border-gray-100 pb-2">
                            Location Details
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Room Number -->
                            <div>
                                <label for="room_number" class="block text-sm font-medium text-gray-700 mb-2">
                                    Room Number <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="room_number" 
                                    name="room_number" 
                                    value="{{ old('room_number', $room->room_number ?? '') }}" 
                                    required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                    placeholder="101"
                                >
                            </div>

                            <!-- Floor -->
                            <div>
                                <label for="floor" class="block text-sm font-medium text-gray-700 mb-2">
                                    Floor
                                </label>
                                <input 
                                    type="text" 
                                    id="floor" 
                                    name="floor" 
                                    value="{{ old('floor', $room->floor ?? '') }}" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                    placeholder="1st Floor"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Status Section -->
                    <div class="space-y-4">
                        <h2 class="text-lg font-semibold text-gray-900 border-b border-gray-100 pb-2">
                            Room Status
                        </h2>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                Current Status <span class="text-red-500">*</span>
                            </label>
                            <select id="status" name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="available" {{ old('status', $room->status ?? '') === 'available' ? 'selected' : '' }}>
                                    Available
                                </option>
                                <option value="occupied" {{ old('status', $room->status ?? '') === 'occupied' ? 'selected' : '' }}>
                                    Occupied
                                </option>
                                <option value="maintenance" {{ old('status', $room->status ?? '') === 'maintenance' ? 'selected' : '' }}>
                                    Maintenance
                                </option>
                                <option value="cleaning" {{ old('status', $room->status ?? '') === 'cleaning' ? 'selected' : '' }}>
                                    Cleaning
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="space-y-4">
                        <h2 class="text-lg font-semibold text-gray-900 border-b border-gray-100 pb-2">
                            Additional Notes
                        </h2>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Internal Notes
                            </label>
                            <textarea 
                                id="notes" 
                                name="notes" 
                                rows="4"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                placeholder="Add any special notes about this room..."
                            >{{ old('notes', $room->notes ?? '') }}</textarea>
                            <p class="mt-1 text-xs text-gray-500">These notes are for internal use only</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-gray-50 px-6 py-4 flex items-center justify-between border-t border-gray-200">
                    <a href="{{ route('admin.rooms.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ isset($room) ? 'Update Room' : 'Create Room' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection