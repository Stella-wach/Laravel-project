<?php

// app/Http/Controllers/Guest/PaymentController.php
namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\MpesaService;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\MpesaTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    protected $mpesaService;

    public function __construct(MpesaService $mpesaService)
    {
        $this->mpesaService = $mpesaService;
    }

    /**
     * Show payment page for a booking
     */
    public function show($bookingId)
    {
        $booking = Auth::user()->bookings()
            ->with(['room.roomType', 'payment'])
            ->findOrFail($bookingId);

        // Check if already paid
        if ($booking->payment && $booking->payment->status === 'completed') {
            return redirect()->route('guest.bookings.show', $booking->id)
                ->with('info', 'This booking has already been paid.');
        }

        return view('guest.payments.show', compact('booking'));
    }

    /**
     * Initiate M-Pesa payment
     */
    public function initiate(Request $request, $bookingId)
    {
        $request->validate([
            'phone_number' => 'required|string',
        ]);

        $booking = Auth::user()->bookings()->findOrFail($bookingId);

        // Check if booking is already paid
        if ($booking->payment && $booking->payment->status === 'completed') {
            return back()->with('error', 'This booking has already been paid.');
        }

        // Validate phone number
        if (!$this->mpesaService->validatePhoneNumber($request->phone_number)) {
            return back()->with('error', 'Invalid phone number format. Use: 0712345678 or 254712345678');
        }

        DB::beginTransaction();

        try {
            // Create or update payment record
            $payment = Payment::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
                    'amount' => $booking->total_price,
                    'payment_method' => 'mpesa',
                    'status' => 'pending',
                    'phone_number' => $request->phone_number,
                    'description' => 'Hotel Booking Payment - ' . $booking->booking_number,
                ]
            );

            // Initiate M-Pesa STK Push
            $mpesaResponse = $this->mpesaService->stkPush(
                $request->phone_number,
                $booking->total_price,
                $booking->booking_number,
                'Hotel Booking Payment'
            );

            if ($mpesaResponse['success']) {
                // Create M-Pesa transaction record
                MpesaTransaction::updateOrCreate(
                    ['payment_id' => $payment->id],
                    [
                        'merchant_request_id' => $mpesaResponse['merchant_request_id'],
                        'checkout_request_id' => $mpesaResponse['checkout_request_id'],
                        'response_code' => $mpesaResponse['response_code'],
                        'response_description' => $mpesaResponse['response_description'],
                        'customer_message' => $mpesaResponse['message'],
                    ]
                );

                DB::commit();

                return redirect()->route('guest.bookings.show', $booking->id)
                    ->with('success', $mpesaResponse['message'] . ' Please enter your M-Pesa PIN to complete the payment.');
            } else {
                DB::rollBack();
                return back()->with('error', $mpesaResponse['message']);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment Initiation Error: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while initiating payment. Please try again.');
        }
    }

    /**
     * View all payments
     */
    public function index()
    {
        $payments = Payment::whereHas('booking', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->with('booking.room.roomType')
        ->orderBy('created_at', 'desc')
        ->paginate(15);

        return view('guest.payments.index', compact('payments'));
    }

    /**
     * View payment receipt
     */
    public function receipt($id)
    {
        $payment = Payment::whereHas('booking', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->with('booking.room.roomType', 'booking.user')
        ->findOrFail($id);

        if ($payment->status !== 'completed') {
            return redirect()->back()->with('error', 'Receipt is only available for completed payments.');
        }

        return view('guest.payments.receipt', compact('payment'));
    }

    /**
     * Download payment receipt as PDF
     */
    public function download($id)
    {
        $payment = Payment::whereHas('booking', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->with('booking.room.roomType', 'booking.user')
        ->findOrFail($id);

        if ($payment->status !== 'completed') {
            return redirect()->back()->with('error', 'Receipt is only available for completed payments.');
        }

        // Generate PDF
        $pdf = \PDF::loadView('guest.payments.receipt-pdf', compact('payment'));
        
        return $pdf->download('receipt-' . $payment->transaction_id . '.pdf');
    }
}

// app/Http/Controllers/Guest/ReviewController.php
namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Show review form
     */
    public function create($bookingId)
    {
        $booking = Auth::user()->bookings()
            ->with('room.roomType')
            ->findOrFail($bookingId);

        // Only allow reviews for checked-out bookings
        if ($booking->status !== 'checked_out') {
            return back()->with('error', 'You can only review completed bookings.');
        }

        // Check if already reviewed
        if ($booking->review) {
            return back()->with('info', 'You have already reviewed this booking.');
        }

        return view('guest.reviews.create', compact('booking'));
    }

    /**
     * Store review
     */
    public function store(Request $request, $bookingId)
    {
        $booking = Auth::user()->bookings()->findOrFail($bookingId);

        // Validate
        if ($booking->status !== 'checked_out') {
            return back()->with('error', 'You can only review completed bookings.');
        }

        if ($booking->review) {
            return back()->with('error', 'You have already reviewed this booking.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('guest.bookings.show', $booking->id)
            ->with('success', 'Thank you for your review!');
    }
}