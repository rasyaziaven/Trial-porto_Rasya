<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $table = 'profil';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'alamat',
    ];
}
