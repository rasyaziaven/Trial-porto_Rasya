<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendidikan extends Model
{
    protected $table = 'tbl_pendidikan';
    public $timestamps = false;

    protected $fillable = [
        'jenjang',
        'institusi',
        'tahun_mulai',
        'tahun_selesai',
        'keterangan',
    ];
}
