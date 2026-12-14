<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Driver;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (strtolower(trim($user->role)) === 'admin') {
            $bookings = Booking::with(['user', 'car', 'driver'])->latest()->get();
        } else {
            $bookings = Booking::with(['user', 'car', 'driver'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('booking.index', compact('bookings'));
    }

    public function create()
    {
        $cars = Car::where('status', 'tersedia')->get();
        $drivers = Driver::all();

        return view('booking.create', compact('cars', 'drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id'     => 'required|exists:cars,id',
            'driver_id'  => 'nullable|exists:drivers,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $car = Car::findOrFail($validated['car_id']);
        $days = Carbon::parse($validated['start_date'])->diffInDays(Carbon::parse($validated['end_date'])) + 1;
        $totalPrice = $days * $car->harga_per_hari;

        Booking::create([
            'user_id'     => Auth::id(),
            'car_id'      => $validated['car_id'],
            'driver_id'   => $validated['driver_id'] ?? null,
            'start_date'  => $validated['start_date'],
            'end_date'    => $validated['end_date'],
            'total_price' => $totalPrice,
            'status'      => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibuat.');
    }

    public function edit(Booking $booking)
    {
        $cars = Car::all();
        $drivers = Driver::all();

        return view('booking.edit', compact('booking', 'cars', 'drivers'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'car_id'     => 'required|exists:cars,id',
            'driver_id'  => 'nullable|exists:drivers,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'status'     => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $car = Car::findOrFail($validated['car_id']);
        $days = Carbon::parse($validated['start_date'])->diffInDays(Carbon::parse($validated['end_date'])) + 1;
        $totalPrice = $days * $car->harga_per_hari;

        $booking->update([
            'car_id'      => $validated['car_id'],
            'driver_id'   => $validated['driver_id'] ?? null,
            'start_date'  => $validated['start_date'],
            'end_date'    => $validated['end_date'],
            'total_price' => $totalPrice,
            'status'      => $validated['status'],
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dihapus.');
    }
}