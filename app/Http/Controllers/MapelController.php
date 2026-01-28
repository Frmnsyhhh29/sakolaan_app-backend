<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    /**
     * GET - Semua mapel
     */
    public function index()
    {
        $mapel = Mapel::orderBy('nama_mapel', 'asc')->get();
        
        return response()->json($mapel, 200);
    }

    /**
     * POST - Tambah mapel baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|string|unique:mapel,kode_mapel',
            'nama_mapel' => 'required|string',
            'guru_pengampu' => 'required|string',
            'jam_pelajaran' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        $mapel = Mapel::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Mata pelajaran berhasil ditambahkan',
            'data' => $mapel
        ], 201);
    }

    /**
     * GET - Detail mapel by ID
     */
    public function show($id)
    {
        $mapel = Mapel::find($id);

        if (!$mapel) {
            return response()->json([
                'status' => 'error',
                'message' => 'Mata pelajaran tidak ditemukan'
            ], 404);
        }

        return response()->json($mapel, 200);
    }

    /**
     * PUT - Update mapel
     */
    public function update(Request $request, $id)
    {
        $mapel = Mapel::find($id);

        if (!$mapel) {
            return response()->json([
                'status' => 'error',
                'message' => 'Mata pelajaran tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'kode_mapel' => 'required|string|unique:mapel,kode_mapel,' . $id,
            'nama_mapel' => 'required|string',
            'guru_pengampu' => 'required|string',
            'jam_pelajaran' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        $mapel->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Mata pelajaran berhasil diupdate',
            'data' => $mapel
        ], 200);
    }

    /**
     * DELETE - Hapus mapel
     */
    public function destroy($id)
    {
        $mapel = Mapel::find($id);

        if (!$mapel) {
            return response()->json([
                'status' => 'error',
                'message' => 'Mata pelajaran tidak ditemukan'
            ], 404);
        }

        $mapel->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Mata pelajaran berhasil dihapus'
        ], 200);
    }
}