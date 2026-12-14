<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarApiController extends Controller
{
    public function index()
    {
        return response()->json(['status' => 'success', 'data' => Car::all()], 200);
    }

    public function show(Car $car)
    {
        return response()->json(['status' => 'success', 'data' => $car], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'plate_number' => 'required|string|unique:cars,plate_number',
            'price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance',
        ]);

        $car = Car::create($validated);
        return response()->json(['status' => 'created', 'data' => $car], 201);
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'brand' => 'sometimes|string|max:255',
            'model' => 'sometimes|string|max:255',
            'plate_number' => 'sometimes|string|unique:cars,plate_number,' . $car->id,
            'price_per_day' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:available,rented,maintenance',
        ]);

        $car->update($validated);
        return response()->json(['status' => 'updated', 'data' => $car], 200);
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return response()->json(['status' => 'deleted', 'message' => 'Car deleted successfully'], 200);
    }
}