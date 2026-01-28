<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruModel extends Model
{
    protected $table = 'tbl_guru';
    protected $primaryKey = 'id';
    protected $dates = ['delete_at'];

    protected $fillable = [
        'id',
        'nip',
        'nama_guru',
        'alamat',
        'no_hp'
    ];
}
