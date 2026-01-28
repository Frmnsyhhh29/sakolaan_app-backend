<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MapelModel extends Model
{
    protected $table = 'tbl_mapel';
    protected $primaryKey = 'id';
    protected $dates = ['delete_at'];

    protected $fillable = [
        'id',
        'kode_mapel',
        'nama_mapel',
        'deskripsi',
    ];
    
}