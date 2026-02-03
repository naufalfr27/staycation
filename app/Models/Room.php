<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'number_room',
        'description',
        'type',
        'price_per_night',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // scope local 
    public function scopeAvailableBetween($query, $checkIn, $checkOut)
    {
        // overlap
        return $query->whereDoesntHave('bookings', function ($query) use ($checkIn, $checkOut) {
            $query->where('check_in', '<', $checkOut)->where('check_out', '>', $checkIn);
        });
    }
}
