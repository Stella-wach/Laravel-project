<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MpesaService;
use App\Models\Payment;
use App\Models\MpesaTransaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class MpesaController extends Controller
{
    protected $mpesaService;

    public function __construct(MpesaService $mpesaService)
    {
        $this->mpesaService = $mpesaService;
    }

    public function callback(Request $request)
    {
        Log::info('M-Pesa Callback Received:', $request->all());

        try {
            $callbackData = $request->all();
            $resultCode = $callbackData['Body']['stkCallback']['ResultCode'];
            $resultDesc = $callbackData['Body']['stkCallback']['ResultDesc'];
            $merchantRequestID = $callbackData['Body']['stkCallback']['MerchantRequestID'];
            $checkoutRequestID = $callbackData['Body']['stkCallback']['CheckoutRequestID'];

            $mpesaTransaction = MpesaTransaction::where('checkout_request_id', $checkoutRequestID)->first();

            if (!$mpesaTransaction) {
                Log::error('M-Pesa Transaction not found');
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
            }

            $payment = $mpesaTransaction->payment;

            if (!$payment) {
                Log::error('Payment not found');
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
            }

            DB::beginTransaction();

            try {
                $mpesaTransaction->update([
                    'response_code' => $resultCode,
                    'response_description' => $resultDesc,
                ]);

                if ($resultCode == 0) {
                    // Payment successful
                    $callbackMetadata = $callbackData['Body']['stkCallback']['CallbackMetadata']['Item'];
                    
                    $mpesaReceiptNumber = null;
                    $amount = null;
                    $phoneNumber = null;
                    
                    foreach ($callbackMetadata as $item) {
                        if ($item['Name'] === 'MpesaReceiptNumber') {
                            $mpesaReceiptNumber = $item['Value'];
                        }
                        if ($item['Name'] === 'Amount') {
                            $amount = $item['Value'];
                        }
                        if ($item['Name'] === 'PhoneNumber') {
                            $phoneNumber = $item['Value'];
                        }
                    }

                    $payment->update([
                        'status' => 'completed',
                        'mpesa_receipt_number' => $mpesaReceiptNumber,
                        'amount' => $amount,
                        'phone_number' => $phoneNumber,
                        'paid_at' => now(),
                    ]);

                    // Update booking status to confirmed
                    $payment->booking->update([
                        'status' => 'confirmed',
                    ]);

                    Log::info('Payment successful for Booking: ' . $payment->booking->booking_number);

                } else {
                    // Payment failed
                    $payment->update(['status' => 'failed']);
                    Log::warning('Payment failed: ' . $resultDesc);
                }

                DB::commit();
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error processing callback: ' . $e->getMessage());
                return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Failed']);
            }

        } catch (\Exception $e) {
            Log::error('M-Pesa Callback Exception: ' . $e->getMessage());
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Error']);
        }
    }
}