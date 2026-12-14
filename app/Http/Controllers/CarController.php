<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::all();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mobil'     => 'required|string|max:255',
            'plat_nomor'     => 'required|string|max:20|unique:cars,plat_nomor',
            'harga_per_hari' => 'required|numeric|min:0',
            'status'         => 'required|in:tersedia,disewa',
        ]);

        Car::create($validated);

        return redirect()->route('cars.index')->with('success', 'Data mobil berhasil ditambahkan.');
    }

    public function show(Car $car)
    {
        return view('cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'nama_mobil'     => 'required|string|max:255',
            'plat_nomor'     => 'required|string|max:20|unique:cars,plat_nomor,' . $car->id,
            'harga_per_hari' => 'required|numeric|min:0',
            'status'         => 'required|in:tersedia,disewa',
        ]);

        $car->update($validated);

        return redirect()->route('cars.index')->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Data mobil berhasil dihapus.');
    }
}