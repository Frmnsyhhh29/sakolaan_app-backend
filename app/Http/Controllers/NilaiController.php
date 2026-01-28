<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\SiswaModel; // ✅ DIUBAH dari Siswa ke SiswaModel
use App\Models\Mapel;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    /**
     * GET - Semua nilai dengan relasi siswa & mapel
     */
    public function index(Request $request)
    {
        $query = Nilai::with(['siswa', 'mapel']);

        // Filter by siswa_id
        if ($request->has('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        // Filter by mapel_id
        if ($request->has('mapel_id')) {
            $query->where('mapel_id', $request->mapel_id);
        }

        // Filter by semester
        if ($request->has('semester')) {
            $query->where('semester', $request->semester);
        }

        // Filter by tahun_ajaran
        if ($request->has('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }

        $nilai = $query->orderBy('created_at', 'desc')->get();

        return response()->json($nilai, 200);
    }

    /**
     * POST - Tambah nilai baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mapel_id' => 'required|exists:mapel,id',
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|integer|min:2020|max:2100',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string',
        ]);

        // Hitung nilai akhir & grade otomatis
        $nilaiAkhir = Nilai::hitungNilaiAkhir(
            $validated['nilai_tugas'],
            $validated['nilai_uts'],
            $validated['nilai_uas']
        );
        $grade = Nilai::tentukanGrade($nilaiAkhir);

        $validated['nilai_akhir'] = $nilaiAkhir;
        $validated['grade'] = $grade;

        $nilai = Nilai::create($validated);

        // Load relasi
        $nilai->load(['siswa', 'mapel']);

        return response()->json([
            'status' => 'success',
            'message' => 'Nilai berhasil ditambahkan',
            'data' => $nilai
        ], 201);
    }

    /**
     * GET - Detail nilai by ID
     */
    public function show($id)
    {
        $nilai = Nilai::with(['siswa', 'mapel'])->find($id);

        if (!$nilai) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nilai tidak ditemukan'
            ], 404);
        }

        return response()->json($nilai, 200);
    }

    /**
     * PUT - Update nilai
     */
    public function update(Request $request, $id)
    {
        $nilai = Nilai::find($id);

        if (!$nilai) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nilai tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mapel_id' => 'required|exists:mapel,id',
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|integer|min:2020|max:2100',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string',
        ]);

        // Hitung ulang nilai akhir & grade
        $nilaiAkhir = Nilai::hitungNilaiAkhir(
            $validated['nilai_tugas'],
            $validated['nilai_uts'],
            $validated['nilai_uas']
        );
        $grade = Nilai::tentukanGrade($nilaiAkhir);

        $validated['nilai_akhir'] = $nilaiAkhir;
        $validated['grade'] = $grade;

        $nilai->update($validated);
        $nilai->load(['siswa', 'mapel']);

        return response()->json([
            'status' => 'success',
            'message' => 'Nilai berhasil diupdate',
            'data' => $nilai
        ], 200);
    }

    /**
     * DELETE - Hapus nilai
     */
    public function destroy($id)
    {
        $nilai = Nilai::find($id);

        if (!$nilai) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nilai tidak ditemukan'
            ], 404);
        }

        $nilai->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Nilai berhasil dihapus'
        ], 200);
    }
}