<?php

namespace App\Http\Controllers;

use App\Http\Requests\Booking\StoreRequest;
use App\Http\Resources\BookingResource;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function store(StoreRequest $request)
    {
        $validated = $request->validated();

        $userid = $request->user()->id;

       try {
        $booking = $this->bookingService->createBooking($validated, $userid);

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => new BookingResource($booking)
        ]);
       } catch (\Exception $e) {
        return response()->json([
            'message' => $e->getMessage()
        ], 400);
       }
    }
    
    public function index(Request $request)
    {
        $user = $request->user();

        $bookings = $this->bookingService->getBookingsByUserId($user->id);

        return response()->json([
            'bookings' => BookingResource::collection($bookings)
        ]);
    }
}
