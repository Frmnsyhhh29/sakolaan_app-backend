<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kelas', 'wali_kelas'];

    // Relasi ke siswa
    public function siswa() 
    {
        return $this->hasMany(SiswaModel::class, 'kelas_id');
    }
}