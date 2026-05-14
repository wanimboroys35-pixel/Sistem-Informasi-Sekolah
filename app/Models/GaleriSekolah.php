<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriSekolah extends Model
{
    protected $fillable = [
        'judul',
        'gambar', 
        'deskripsi',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

