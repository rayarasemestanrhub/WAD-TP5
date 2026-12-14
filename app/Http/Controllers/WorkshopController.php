<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function index()
    {
        $workshops = Workshop::latest()->get();
        return view('workshops.index', compact('workshops'));
    }

    public function create()
    {
        return view('workshops.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bengkel'     => 'required|string|max:255',
            'lokasi'           => 'required|string|max:255',
            'kontak'           => 'required|string|max:50',
            'jenis_layanan'    => 'required|string|max:255',
            'status_langganan' => 'required|in:aktif,nonaktif',
        ]);

        Workshop::create($validated);

        return redirect()->route('workshops.index')->with('success', 'Data bengkel mitra berhasil ditambahkan.');
    }

    public function show(Workshop $workshop)
    {
        return view('workshops.edit', compact('workshop'));
    }

    public function edit(Workshop $workshop)
    {
        return view('workshops.edit', compact('workshop'));
    }

    public function update(Request $request, Workshop $workshop)
    {
        $validated = $request->validate([
            'nama_bengkel'     => 'required|string|max:255',
            'lokasi'           => 'required|string|max:255',
            'kontak'           => 'required|string|max:50',
            'jenis_layanan'    => 'required|string|max:255',
            'status_langganan' => 'required|in:aktif,nonaktif',
        ]);

        $workshop->update($validated);

        return redirect()->route('workshops.index')->with('success', 'Data bengkel mitra berhasil diperbarui.');
    }

    public function destroy(Workshop $workshop)
    {
        $workshop->delete();

        return redirect()->route('workshops.index')->with('success', 'Data bengkel mitra berhasil dihapus.');
    }
}