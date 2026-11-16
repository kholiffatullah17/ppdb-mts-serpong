<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registrasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'sekolah_asal',
        'nama_ortu',
        'whatsapp',
        'email',
        'pekerjaan_ortu',
        'alamat',
        'status',
    ];
}
