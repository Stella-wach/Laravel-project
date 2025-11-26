<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\User;
use App\Models\Room;
use App\Models\Payment;
use App\Models\Review;
use App\Models\RoomType;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number',
        'user_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'number_of_guests',
        'number_of_nights',
        'total_price',
        'status',
        'special_requests',
        'checked_in_at',
        'checked_out_at',
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo('App\Models\Room');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Calculate total price based on nights and room price
     */
    public static function calculatePrice($roomTypeId, $checkIn, $checkOut)
    {
        $roomType = RoomType::find($roomTypeId);
        $checkInDate = Carbon::parse($checkIn);
        $checkOutDate = Carbon::parse($checkOut);
        
        $nights = $checkInDate->diffInDays($checkOutDate);
        $totalPrice = $nights * $roomType->base_price;

        return [
            'nights' => $nights,
            'price_per_night' => $roomType->base_price,
            'total_price' => $totalPrice
        ];
    }

    /**
     * Check if booking is active
     */
    public function isActive()
    {
        return in_array($this->status, ['confirmed', 'checked_in']);
    }

    /**
     * Check if booking can be cancelled
     */
    public function canBeCancelled()
    {
        return $this->status === 'pending' || $this->status === 'confirmed';
    }
}

