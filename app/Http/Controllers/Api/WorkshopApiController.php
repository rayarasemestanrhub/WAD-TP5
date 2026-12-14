<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopApiController extends Controller
{

    public function index()
    {
        $workshops = Workshop::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar bengkel mitra berhasil diambil.',
            'data'    => $workshops,
        ], 200);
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

        $workshop = Workshop::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data bengkel mitra berhasil ditambahkan.',
            'data'    => $workshop,
        ], 201);
    }


    public function show($id)
    {
        $workshop = Workshop::find($id);

        if (!$workshop) {
            return response()->json([
                'success' => false,
                'message' => 'Data bengkel mitra tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail bengkel mitra berhasil diambil.',
            'data'    => $workshop,
        ], 200);
    }


    public function update(Request $request, $id)
    {
        $workshop = Workshop::find($id);

        if (!$workshop) {
            return response()->json([
                'success' => false,
                'message' => 'Data bengkel mitra tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'nama_bengkel'     => 'sometimes|required|string|max:255',
            'lokasi'           => 'sometimes|required|string|max:255',
            'kontak'           => 'sometimes|required|string|max:50',
            'jenis_layanan'    => 'sometimes|required|string|max:255',
            'status_langganan' => 'sometimes|required|in:aktif,nonaktif',
        ]);

        $workshop->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data bengkel mitra berhasil diperbarui.',
            'data'    => $workshop,
        ], 200);
    }


    public function destroy($id)
    {
        $workshop = Workshop::find($id);

        if (!$workshop) {
            return response()->json([
                'success' => false,
                'message' => 'Data bengkel mitra tidak ditemukan.',
            ], 404);
        }

        $workshop->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data bengkel mitra berhasil dihapus.',
        ], 200);
    }
}