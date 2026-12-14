<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverApiController extends Controller
{
    public function index()
    {
        return response()->json(['status' => 'success', 'data' => Driver::all()], 200);
    }

    public function show(Driver $driver)
    {
        return response()->json(['status' => 'success', 'data' => $driver], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:18',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email|unique:drivers,email',
            'license_number' => 'required|string|unique:drivers,license_number',
            'activity_status' => 'required|string|max:50',
        ]);

        $driver = Driver::create($validated);
        return response()->json(['status' => 'created', 'data' => $driver], 201);
    }

    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'age' => 'sometimes|integer|min:18',
            'contact_number' => 'sometimes|string|max:20',
            'email' => 'sometimes|email|unique:drivers,email,' . $driver->id,
            'license_number' => 'sometimes|string|unique:drivers,license_number,' . $driver->id,
            'activity_status' => 'sometimes|string|max:50',
        ]);

        $driver->update($validated);
        return response()->json(['status' => 'updated', 'data' => $driver], 200);
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();
        return response()->json(['status' => 'deleted', 'message' => 'Driver deleted successfully'], 200);
    }
}