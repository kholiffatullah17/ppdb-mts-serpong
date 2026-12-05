<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Berita extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'kategori',
        'konten',
        'gambar',
    ];

    public function fotos(): HasMany
    {
        return $this->hasMany(BeritaFoto::class);
    }
}
