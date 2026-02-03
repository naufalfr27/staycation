<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingService 
{
  public function createBooking(array $data, $userId)
  {
    $booking = DB::transaction(function () use ($data, $userId) {
      $room = Room::lockForUpdate()->findOrFail($data['room_id']);

      // cek dulu apakah kamar nya kosong apa ngga menggunakan availableBetween
      if(Room::availableBetween($data['check_in'], $data['check_out'])->where('id', $data['room_id'])->exists()) {
        
        // mengubah tanggal string agar bisa di hitung durasi
        $checkOut = Carbon::parse($data['check_out']); 
        $checkIn = Carbon::parse($data['check_in']);

        $duration = $checkIn->diffInDays($checkOut);

        // jika check out dan check in di hari yang sama
        if($duration == 0) { $duration = 1; }

        $total_price = $room->price_per_night * $duration;

        $booking = Booking::create([
          'user_id' => $userId,
          'room_id' => $data['room_id'],
          'check_in' => $data['check_in'],
          'check_out' => $data['check_out'],
          'total_price' => $total_price,
          'status' => 'paid',
        ]);

        return $booking;
      } else {
        throw new \Exception('Room is not available');
      }      
    });

    return $booking;
  }

  public function getBookingsByUserId($userId)
  {
    return Booking::with(['user', 'room'])->where('user_id', $userId)->get();
  }
}