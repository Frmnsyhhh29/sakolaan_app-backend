<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilai';

    protected $fillable = [
        'siswa_id',
        'mapel_id',
        'semester',
        'tahun_ajaran',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'grade',
        'catatan',
    ];

    protected $casts = [
        'nilai_tugas' => 'decimal:2',
        'nilai_uts' => 'decimal:2',
        'nilai_uas' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
        'tahun_ajaran' => 'integer',
    ];

    /**
     * Relasi ke SiswaModel
     * ✅ DIUBAH dari Siswa ke SiswaModel
     */
    public function siswa()
    {
        return $this->belongsTo(SiswaModel::class, 'siswa_id');
    }

    /**
     * Relasi ke Mapel
     */
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    /**
     * Hitung nilai akhir berdasarkan bobot
     * Tugas: 30%, UTS: 30%, UAS: 40%
     */
    public static function hitungNilaiAkhir($nilaiTugas, $nilaiUts, $nilaiUas)
    {
        return round(($nilaiTugas * 0.3) + ($nilaiUts * 0.3) + ($nilaiUas * 0.4), 2);
    }

    /**
     * Tentukan grade berdasarkan nilai akhir
     */
    public static function tentukanGrade($nilaiAkhir)
    {
        if ($nilaiAkhir >= 90) return 'A';
        if ($nilaiAkhir >= 80) return 'B';
        if ($nilaiAkhir >= 70) return 'C';
        if ($nilaiAkhir >= 60) return 'D';
        return 'E';
    }

    /**
     * Accessor untuk status kelulusan
     */
    public function getLulusAttribute()
    {
        return $this->nilai_akhir >= 60;
    }
}