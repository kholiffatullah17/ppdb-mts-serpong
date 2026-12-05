<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PromoBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'gambar',
        'alt_text',
    ];

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->gambar, 'assets/')) {
            return asset($this->gambar);
        }

        return Storage::disk('public')->url($this->gambar);
    }
}
