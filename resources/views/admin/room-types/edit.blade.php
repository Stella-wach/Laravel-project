@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-8">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            Edit Room Type
        </h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Update Form -->
        <form action="{{ route('admin.room-types.update', $roomType->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $roomType->name) }}"
                       class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300" required>
                @error('name')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Description</label>
                <textarea name="description" rows="4"
                          class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300">{{ old('description', $roomType->description) }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- Base Price -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Base Price</label>
                <input type="number" name="base_price" value="{{ old('base_price', $roomType->base_price) }}"
                       class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300" required>
                @error('base_price')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- Capacity -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Capacity</label>
                <input type="number" name="capacity" value="{{ old('capacity', $roomType->capacity) }}"
                       class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300" required>
                @error('capacity')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- Amenities -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Amenities (comma-separated)</label>
                <input type="text" name="amenities"
                       value="{{ old('amenities', is_array($roomType->amenities) ? implode(',', $roomType->amenities) : $roomType->amenities) }}"
                       class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300">
                @error('amenities')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Image -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Current Image</label>
                @if($roomType->image)
                    <img src="{{ asset('storage/' . $roomType->image) }}"
                         class="h-40 w-60 object-cover rounded border mb-3">
                @else
                    <p class="text-gray-500">No image uploaded.</p>
                @endif
            </div>

            <!-- Upload New Image -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Upload New Image</label>
                <input type="file" name="image"
                       class="w-full p-3 border rounded-lg bg-white focus:ring focus:ring-blue-300">
                @error('image')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- Button -->
            <div class="pt-4">
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                    Update Room Type
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
