<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas';

    protected $fillable = [
        'nim',
        'nama',
        'email',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'program_studi',
        'angkatan',
        'agama',
        'status',
    ];
}