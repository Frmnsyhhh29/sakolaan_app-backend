<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaModel extends Model
{
    protected $table = 'tbl_siswa';
    protected $primaryKey = 'id';
    protected $dates = ['delete_at'];

    protected $fillable = [
        'id',
        'nis',
        'nama',
        'kelas',
        'alamat',
        'no_hp'
    ];
    
}
