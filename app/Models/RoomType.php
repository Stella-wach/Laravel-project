<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'base_price',
        'capacity',
        'amenities',
        'image',
    ];

    /**
     * Cast amenities to array if stored as JSON.
     */
    protected $casts = [
        'amenities' => 'array',
    ];

    /**
     * Rooms under this room type.
     */
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    /**
     * Only rooms that are currently available.
     */
    public function availableRooms()
    {
        return $this->hasMany(Room::class)->where('status', 'available');
    }

    /**
     * Safe amenities getter (fixes count() errors)
     * Converts comma-separated string → array
     */
    public function getAmenitiesListAttribute()
    {
        if (is_array($this->amenities)) {
            return $this->amenities;
        }

        if (is_string($this->amenities)) {
            return array_map('trim', explode(',', $this->amenities));
        }

        return [];
    }
}
