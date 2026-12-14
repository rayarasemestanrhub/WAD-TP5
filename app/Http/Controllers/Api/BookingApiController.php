<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookingApiController extends Controller
{
    // GET - Display bookings
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Booking::class);

        $query = Booking::with(['user', 'car', 'driver']);

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return response()->json([
            'message' => 'Bookings retrieved successfully',
            'data' => $query->orderBy('id', 'desc')->get()
        ], 200);
    }

    // POST - Create a booking
    public function store(Request $request)
    {
        Gate::authorize('create', Booking::class);

        $data = $request->validate([
            'car_id' => 'nullable|exists:cars,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'package' => 'required|string|max:50',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'rental_date' => 'required|date',
            'duration' => 'required|integer|min:1',
            'pickup_location' => 'required|string|max:150',
            'special_request' => 'nullable|string'
        ]);

        $data['user_id'] = $request->user()->id;

        $booking = Booking::create($data);
        $booking->load(['user', 'car', 'driver']);

        return response()->json([
            'message' => 'Booking created successfully',
            'data' => $booking
        ], 201);
    }

    // GET - Display a specific booking
    public function show(Booking $booking)
    {
        Gate::authorize('view', $booking);

        $booking->load(['user', 'car', 'driver']);

        return response()->json([
            'message' => 'Booking retrieved successfully',
            'data' => $booking
        ], 200);
    }

    // PUT/PATCH - Update a booking
    public function update(Request $request, Booking $booking)
    {
        Gate::authorize('update', $booking);

        $data = $request->validate([
            'car_id' => 'nullable|exists:cars,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'package' => 'sometimes|required|string|max:50',
            'name' => 'sometimes|required|string|max:100',
            'phone' => 'sometimes|required|string|max:20',
            'rental_date' => 'sometimes|required|date',
            'duration' => 'sometimes|required|integer|min:1',
            'pickup_location' => 'sometimes|required|string|max:150',
            'special_request' => 'nullable|string'
        ]);

        $booking->update($data);

        return response()->json([
            'message' => 'Booking updated successfully',
            'data' => $booking->fresh(['user', 'car', 'driver'])
        ], 200);
    }

    // DELETE - Delete a booking
    public function destroy(Booking $booking)
    {
        Gate::authorize('delete', $booking);

        $booking->delete();

        return response()->json([
            'message' => 'Booking deleted successfully'
        ], 200);
    }
}