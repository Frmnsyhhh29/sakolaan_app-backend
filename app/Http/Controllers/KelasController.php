<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\SiswaModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasController extends Controller
{
    /**
     * GET - Semua kelas
     */
    public function index()
    {
        $data = Kelas::all()->map(function ($kelas) {
            return [
                'id' => $kelas->id,
                'nama_kelas' => $kelas->nama_kelas,
                'wali_kelas' => $kelas->wali_kelas,
                'siswa_count' => SiswaModel::where('kelas', $kelas->nama_kelas)->count(),
            ];
        });
        
        return response()->json($data, 200);
    }

    /**
     * POST - Tambah kelas baru dengan siswa
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string',
            'wali_kelas' => 'required|string',
            'siswa'      => 'required|array|min:1',
            'siswa.*.nis' => 'required|string|unique:siswa,nis',
            'siswa.*.nama' => 'required|string',
            'siswa.*.alamat' => 'required|string',
            'siswa.*.no_hp' => 'required|string',
        ]);

        return DB::transaction(function () use ($validated) {
            // Simpan kelas
            $kelas = Kelas::create([
                'nama_kelas' => $validated['nama_kelas'],
                'wali_kelas' => $validated['wali_kelas'],
            ]);

            // Simpan siswa
            foreach ($validated['siswa'] as $siswaData) {
                SiswaModel::create([
                    'nis'     => $siswaData['nis'],
                    'nama'    => $siswaData['nama'],
                    'kelas'   => $validated['nama_kelas'], // Otomatis set kelas
                    'alamat'  => $siswaData['alamat'],
                    'no_hp'   => $siswaData['no_hp'],
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Kelas dan siswa berhasil disimpan',
                'data'    => [
                    'id' => $kelas->id,
                    'nama_kelas' => $kelas->nama_kelas,
                    'wali_kelas' => $kelas->wali_kelas,
                    'siswa_count' => count($validated['siswa'])
                ]
            ], 201);
        });
    }

    /**
     * GET - Detail kelas dengan daftar siswa
     */
    public function show($id)
    {
        try {
            $kelas = Kelas::findOrFail($id);
            
            // Ambil siswa berdasarkan nama kelas
            $siswa = SiswaModel::where('kelas', $kelas->nama_kelas)->get();
            
            return response()->json([
                'id' => $kelas->id,
                'nama_kelas' => $kelas->nama_kelas,
                'wali_kelas' => $kelas->wali_kelas,
                'siswa' => $siswa
            ], 200);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }
    }
}