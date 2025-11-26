<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'transaction_id',
        'mpesa_receipt_number',
        'amount',
        'payment_method',
        'status',
        'phone_number',
        'description',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function mpesaTransaction()
    {
        return $this->hasOne(MpesaTransaction::class);
    }
}
