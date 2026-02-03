<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('rooms')->truncate();

        $rooms = [
            [
                'number_room' => '101',
                'description' => 'Room 1 description',
                'type' => 'single',
                'price_per_night' => 100000.00,
            ],
            [
                'number_room' => '102',
                'description' => 'Room 2 description',
                'type' => 'double',
                'price_per_night' => 150000.00,
            ],
            [
                'number_room' => '103',
                'description' => 'Room 3 description',
                'type' => 'suite',
                'price_per_night' => 200000.00,
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }

        Schema::enableForeignKeyConstraints();
    }
}
