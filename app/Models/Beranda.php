<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beranda extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul', 'subjudul', 'tentang',
        'fasilitas_1', 'fasilitas_2', 'fasilitas_3',
        'nama_siswa', 'kelas_siswa', 'jurusan_siswa'
    ];
}
