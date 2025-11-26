@extends('layouts.app')

@section('title', 'Manage Bookings - Admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                        Bookings
                    </h1>
                    <p class="text-slate-600 mt-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Manage all hotel reservations
                    </p>
                </div>
                <div class="hidden md:flex items-center gap-4">
                    <div class="bg-white rounded-full px-6 py-3 shadow-sm border border-slate-200">
                        <span class="text-sm text-slate-600">Total: </span>
                        <span class="font-bold text-slate-900">{{ $bookings->total() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modern Filter Card -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg shadow-blue-100/50 p-6 mb-8 border border-white">
            <form method="GET" action="{{ route('admin.bookings.index') }}">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    
                    <!-- Status Filter -->
                    <div class="group">
                        <label class="block text-xs font-semibold text-slate-700 mb-2 uppercase tracking-wide">Status</label>
                        <select name="status" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none bg-white text-slate-700">
                            <option value="all">All Statuses</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="checked_in" {{ request('status') === 'checked_in' ? 'selected' : '' }}>Checked In</option>
                            <option value="checked_out" {{ request('status') === 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <!-- From Date -->
                    <div class="group">
                        <label class="block text-xs font-semibold text-slate-700 mb-2 uppercase tracking-wide">Check-in From</label>
                        <input 
                            type="date" 
                            name="start_date" 
                            value="{{ request('start_date') }}"
                            class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                        >
                    </div>

                    <!-- To Date -->
                    <div class="group">
                        <label class="block text-xs font-semibold text-slate-700 mb-2 uppercase tracking-wide">Check-in To</label>
                        <input 
                            type="date" 
                            name="end_date" 
                            value="{{ request('end_date') }}"
                            class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                        >
                    </div>

                    <!-- Search -->
                    <div class="group">
                        <label class="block text-xs font-semibold text-slate-700 mb-2 uppercase tracking-wide">Search</label>
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}"
                            class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" 
                            placeholder="Booking # or Guest"
                        >
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg hover:shadow-blue-500/50 transition-all duration-200 hover:-translate-y-0.5">
                            Apply
                        </button>
                        <a href="{{ route('admin.bookings.index') }}" class="px-4 py-3 rounded-xl border-2 border-slate-200 text-slate-700 hover:bg-slate-50 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Bookings Grid/Cards -->
        @if($bookings->count() > 0)
            <div class="grid grid-cols-1 gap-4 mb-6">
                @foreach($bookings as $booking)
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-slate-100 hover:border-blue-200 group">
                        <div class="p-6">
                            <div class="flex flex-col lg:flex-row lg:items-center gap-6">
                                
                                <!-- Booking Number & Status -->
                                <div class="flex-shrink-0">
                                    <div class="flex items-start gap-4">
                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                            {{ substr($booking->booking_number, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 text-lg">{{ $booking->booking_number }}</div>
                                            <div class="text-sm text-slate-500">{{ $booking->created_at->format('M d, Y') }}</div>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold mt-2
                                                @if($booking->status === 'confirmed') bg-emerald-100 text-emerald-700 ring-1 ring-emerald-500/20
                                                @elseif($booking->status === 'pending') bg-amber-100 text-amber-700 ring-1 ring-amber-500/20
                                                @elseif($booking->status === 'checked_in') bg-blue-100 text-blue-700 ring-1 ring-blue-500/20
                                                @elseif($booking->status === 'checked_out') bg-slate-100 text-slate-700 ring-1 ring-slate-500/20
                                                @else bg-rose-100 text-rose-700 ring-1 ring-rose-500/20
                                                @endif">
                                                <span class="w-1.5 h-1.5 rounded-full 
                                                    @if($booking->status === 'confirmed') bg-emerald-500
                                                    @elseif($booking->status === 'pending') bg-amber-500
                                                    @elseif($booking->status === 'checked_in') bg-blue-500
                                                    @elseif($booking->status === 'checked_out') bg-slate-500
                                                    @else bg-rose-500
                                                    @endif"></span>
                                                {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Guest Info -->
                                <div class="flex-1 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                    <div>
                                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Guest</div>
                                        <div class="font-semibold text-slate-900">{{ $booking->user->name }}</div>
                                        <div class="text-sm text-slate-600">{{ $booking->user->email }}</div>
                                    </div>

                                    <div>
                                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Room</div>
                                        <div class="font-semibold text-slate-900">{{ $booking->room->roomType->name }}</div>
                                        <div class="text-sm text-slate-600">Room {{ $booking->room->room_number }}</div>
                                    </div>

                                    <div>
                                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Duration</div>
                                        <div class="font-semibold text-slate-900">{{ $booking->check_in_date->format('M d') }} - {{ $booking->check_out_date->format('M d, Y') }}</div>
                                        <div class="text-sm text-slate-600">{{ $booking->number_of_nights }} night{{ $booking->number_of_nights > 1 ? 's' : '' }}</div>
                                    </div>

                                    <div>
                                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Amount</div>
                                        <div class="font-bold text-slate-900 text-lg">KES {{ number_format($booking->total_price) }}</div>
                                        @if($booking->payment)
                                            <div class="text-xs font-medium {{ $booking->payment->status === 'completed' ? 'text-emerald-600' : 'text-amber-600' }}">
                                                {{ ucfirst($booking->payment->status) }}
                                            </div>
                                        @else
                                            <div class="text-xs font-medium text-rose-600">No payment</div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex-shrink-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('admin.bookings.show', $booking->id) }}" 
                                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all font-medium text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View
                                        </a>
                                        
                                        @if($booking->status === 'confirmed')
                                            <form action="{{ route('admin.bookings.check-in', $booking->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-100 text-emerald-700 hover:bg-emerald-200 transition-all font-medium text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    Check-in
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if($booking->status === 'checked_in')
                                            <form action="{{ route('admin.bookings.check-out', $booking->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-purple-100 text-purple-700 hover:bg-purple-200 transition-all font-medium text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                                    </svg>
                                                    Check-out
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if($booking->canBeCancelled())
                                            <form action="{{ route('admin.bookings.cancel', $booking->id) }}" method="POST" class="inline" onsubmit="return confirm('Cancel this booking?')">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rose-100 text-rose-700 hover:bg-rose-200 transition-all font-medium text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                    Cancel
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="bg-white rounded-2xl shadow-md p-6 border border-slate-100">
                {{ $bookings->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-md p-16 text-center border border-slate-100">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">
                    <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 mb-2">No bookings found</h3>
                <p class="text-slate-600 mb-6">Try adjusting your filters to see more results</p>
                <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold hover:shadow-lg hover:shadow-blue-500/50 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset Filters
                </a>
            </div>
        @endif
    </div>
</div>
@endsection