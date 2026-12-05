<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BeritaFoto extends Model
{
    protected $table = 'berita_fotos';

    protected $fillable = [
        'berita_id',
        'path',
    ];

    public function berita(): BelongsTo
    {
        return $this->belongsTo(Berita::class);
    }
}
