@extends('layouts.app')

@section('title', 'Payments - Admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-50 via-teal-50 to-cyan-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">
                Payment Transactions
            </h1>
            <p class="text-slate-600 mt-2 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                Monitor all payment records and revenue
            </p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Total Payments Card -->
            <div class="relative overflow-hidden bg-white rounded-2xl shadow-lg shadow-emerald-100/50 border border-white">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-400/20 to-transparent rounded-full -mr-16 -mt-16"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/50">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">All Time</span>
                    </div>
                    <p class="text-sm font-semibold text-slate-600 uppercase tracking-wide mb-1">Total Revenue</p>
                    <p class="text-3xl font-bold text-slate-900">KES {{ number_format($totalAmount) }}</p>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <p class="text-xs text-slate-500">{{ $payments->total() }} transactions processed</p>
                    </div>
                </div>
            </div>

            <!-- Today's Revenue Card -->
            <div class="relative overflow-hidden bg-white rounded-2xl shadow-lg shadow-teal-100/50 border border-white">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-teal-400/20 to-transparent rounded-full -mr-16 -mt-16"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500 to-cyan-600 flex items-center justify-center shadow-lg shadow-teal-500/50">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-teal-100 text-teal-700 text-xs font-semibold">Today</span>
                    </div>
                    <p class="text-sm font-semibold text-slate-600 uppercase tracking-wide mb-1">Today's Revenue</p>
                    <p class="text-3xl font-bold text-slate-900">KES {{ number_format($todayAmount) }}</p>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <p class="text-xs text-slate-500">{{ now()->format('l, F d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments List -->
        @if($payments->count() > 0)
            <div class="space-y-4 mb-6">
                @foreach($payments as $payment)
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-slate-100 hover:border-emerald-200 group">
                        <div class="p-6">
                            <div class="flex flex-col lg:flex-row lg:items-center gap-6">
                                
                                <!-- Transaction Icon & ID -->
                                <div class="flex-shrink-0">
                                    <div class="flex items-start gap-4">
                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br 
                                            @if($payment->status === 'completed') from-emerald-500 to-teal-600
                                            @elseif($payment->status === 'pending') from-amber-500 to-orange-600
                                            @else from-rose-500 to-red-600
                                            @endif
                                            flex items-center justify-center text-white font-bold shadow-lg">
                                            @if($payment->mpesa_receipt_number)
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                </svg>
                                            @else
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900">{{ $payment->transaction_id }}</div>
                                            @if($payment->mpesa_receipt_number)
                                                <div class="text-sm text-emerald-600 font-medium mt-1 flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    {{ $payment->mpesa_receipt_number }}
                                                </div>
                                            @endif
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold mt-2
                                                @if($payment->status === 'completed') bg-emerald-100 text-emerald-700 ring-1 ring-emerald-500/20
                                                @elseif($payment->status === 'pending') bg-amber-100 text-amber-700 ring-1 ring-amber-500/20
                                                @else bg-rose-100 text-rose-700 ring-1 ring-rose-500/20
                                                @endif">
                                                <span class="w-1.5 h-1.5 rounded-full 
                                                    @if($payment->status === 'completed') bg-emerald-500
                                                    @elseif($payment->status === 'pending') bg-amber-500
                                                    @else bg-rose-500
                                                    @endif"></span>
                                                {{ ucfirst($payment->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Details -->
                                <div class="flex-1 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                    <div>
                                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Guest</div>
                                        <div class="font-semibold text-slate-900">{{ $payment->booking->user->name }}</div>
                                        <div class="text-sm text-slate-600">{{ $payment->booking->user->email }}</div>
                                    </div>

                                    <div>
                                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Booking</div>
                                        <div class="font-semibold text-slate-900">{{ $payment->booking->booking_number }}</div>
                                        <div class="text-sm text-slate-600">{{ $payment->booking->room->roomType->name }}</div>
                                    </div>

                                    <div>
                                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Amount</div>
                                        <div class="font-bold text-slate-900 text-xl">KES {{ number_format($payment->amount) }}</div>
                                    </div>

                                    <div>
                                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Payment Date</div>
                                        @if($payment->paid_at)
                                            <div class="font-semibold text-slate-900">{{ $payment->paid_at->format('M d, Y') }}</div>
                                            <div class="text-sm text-slate-600">{{ $payment->paid_at->format('H:i A') }}</div>
                                        @else
                                            <div class="text-sm text-amber-600 font-medium">Pending</div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Action -->
                                <div class="flex-shrink-0">
                                    <a href="{{ route('admin.payments.show', $payment->id) }}" 
                                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all font-medium text-sm group-hover:bg-emerald-100 group-hover:text-emerald-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="bg-white rounded-2xl shadow-md p-6 border border-slate-100">
                {{ $payments->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-md p-16 text-center border border-slate-100">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">
                    <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 mb-2">No payments yet</h3>
                <p class="text-slate-600">Payment transactions will appear here once customers complete their bookings</p>
            </div>
        @endif
    </div>
</div>
@endsection