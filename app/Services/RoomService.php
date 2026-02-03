<?php

namespace App\Services;

use App\Models\Room;

class RoomService
{
  public function createRoom(array $data)
  {
    $room = Room::create($data);

    return $room;
  }

  public function editRoom(array $data, Room $room)
  {
    $room->update($data);

    return $room;
  }

  public function deleteRoom(Room $room)
  {
    $room->delete();
  }

  public function getAllRooms()
  {
    return Room::all();
  }

  public function getRoomByAvailableDate($checkIn, $checkOut)
  {
    return Room::availableBetween($checkIn, $checkOut)->get();
  }
}