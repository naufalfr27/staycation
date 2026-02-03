<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('bookings')->truncate();

        $bookings = [
            'user_id' => 2,
            'room_id' => 1,
            'check_in' => '2026-02-10',
            'check_out' => '2026-02-15',
            'total_price' => 500000.00,
            'status' => 'paid',
        ];

        Booking::create($bookings);

        Schema::enableForeignKeyConstraints();        
    }
}
