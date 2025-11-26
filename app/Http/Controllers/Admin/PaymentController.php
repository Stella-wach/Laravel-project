<?php

namespace App\Http\Controllers\Admin;  // ✅ Must include "Admin"

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['booking.user', 'booking.room.roomType']);

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search by transaction ID or M-Pesa receipt
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhere('mpesa_receipt_number', 'like', "%{$search}%");
            });
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(15);

        // Calculate totals
        $totalAmount = Payment::where('status', 'completed')->sum('amount');
        $todayAmount = Payment::where('status', 'completed')
            ->whereDate('paid_at', today())
            ->sum('amount');

        return view('admin.payments.index', compact('payments', 'totalAmount', 'todayAmount'));
    }

    public function show($id)
    {
        $payment = Payment::with([
            'booking.user',
            'booking.room.roomType',
            'mpesaTransaction'
        ])->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }
}