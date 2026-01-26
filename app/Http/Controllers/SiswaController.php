<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiswaModel;

class SiswaController extends Controller
{
    //READ (Semua data)
    public function index()
    {
        $data = SiswaModel::all();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    //CREATE
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'nama' => 'required',
            'kelas' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        $siswa = SiswaModel::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data siswa berhasil ditambahkan',
            'data' => $siswa
        ]);
    }

    //READ by ID
    public function show($id)
    {
        $siswa = SiswaModel::find($id);

        if (!$siswa) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $siswa
        ]);
    }

    //UPDATE
    public function update(Request $request, $id)
    {
        $siswa = SiswaModel::find($id);

        if (!$siswa) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $siswa->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $siswa
        ]);
    }

    //DELETE
    public function destroy($id)
    {
        $siswa = SiswaModel::find($id);

        if (!$siswa) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $siswa->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
