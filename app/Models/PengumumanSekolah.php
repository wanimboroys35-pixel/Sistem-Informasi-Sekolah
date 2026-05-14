<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumumanSekolah extends Model
{
    protected $fillable = [
        'start_at', 
        'end_at', 
        'description',
        'judul',
        'gambar',
        'is_active'
    ];

    protected $casts = [
        'start_at' => 'date',
        'end_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now());
    }

    public function scopeLatestActive($query)
    {
        return $query->where('is_active', true)->orderBy('created_at', 'desc')->limit(3);
    }
}

