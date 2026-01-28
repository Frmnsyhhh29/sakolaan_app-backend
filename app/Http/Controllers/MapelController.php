<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MapelModel;

class MapelController extends Controller
{
    public function index()
    {
        $data = MapelModel::all();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    //CREATE
    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required',
            'nama_mapel' => 'required',
            'deskripsi' => 'required',
        ]);

        $mapel = MapelModel::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data mapel berhasil ditambahkan',
            'data' => $mapel
        ]);
    }

    //READ by ID
    public function show($id)
    {
        $mapel = MapelModel::find($id);

        if (!$mapel) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $mapel
        ]);
    }

    //UPDATE
    public function update(Request $request, $id)
    {
        $mapel = MapelModel::find($id);

        if (!$mapel) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $mapel->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $mapel
        ]);
    }

    //DELETE
    public function destroy($id)
    {
        $mapel = MapelModel::find($id);

        if (!$mapel) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $mapel->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
