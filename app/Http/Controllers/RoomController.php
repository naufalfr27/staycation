<?php

namespace App\Http\Controllers;

use App\Http\Requests\Room\StoreRequest;
use App\Http\Requests\Room\UpdatedRequest;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Services\RoomService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    protected $roomService;

    public function __construct(RoomService $roomService)
    {
        $this->roomService = $roomService;
    }

    // index untuk user ketika input/search check in dan check out
    public function index(Request $request)
    {
        $chechIn = $request->input('check_in');
        $checkOut = $request->input('check_out');

        $rooms = $this->roomService->getRoomByAvailableDate($chechIn, $checkOut);

        return response()->json([
            'rooms' => RoomResource::collection($rooms)
        ], 200);
    }

    public function indexAdmin()
    {
        $rooms = $this->roomService->getAllRooms();

        return response()->json([
            'rooms' => RoomResource::collection($rooms)
        ], 200);
    }    

    public function store(StoreRequest $request)
    {
        $validated = $request->validated();

        $room = $this->roomService->createRoom($validated);

        return response()->json([
            'message' => 'Room created successfully',
            'room' => $room
        ], 201);
    }

    public function update(UpdatedRequest $request, Room $room)
    {
        $validated = $request->validated();

        $room = $this->roomService->editRoom($validated, $room);

        return response()->json([
            'message' => 'Room updated successfully',
            'room' => $room
        ], 200);
    }

    public function destroy(Room $room)
    {
        $this->roomService->deleteRoom($room);

        return response()->json([
            'message' => 'Room deleted successfully'
        ], 200);
    }
}
