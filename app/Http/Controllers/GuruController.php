<?php

namespace App\Http\Controllers;

use App\Models\GuruModel;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $data = GuruModel::all();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    //CREATE
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'nama_guru' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        $guru = GuruModel::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data Guru berhasil ditambahkan',
            'data' => $guru
        ]);
    }

    //READ by ID
    public function show($id)
    {
        $guru = GuruModel::find($id);

        if (!$guru) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $guru
        ]);
    }

    //UPDATE
    public function update(Request $request, $id)
    {
        $guru = GuruModel::find($id);

        if (!$guru) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $guru->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $guru
        ]);
    }

    //DELETE
    public function destroy($id)
    {
        $guru = GuruModel::find($id);

        if (!$guru) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $guru->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
