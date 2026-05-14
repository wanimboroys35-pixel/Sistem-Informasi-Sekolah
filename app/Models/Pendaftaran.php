<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftarans';

    protected $fillable = [
        'calon_siswa_id',
        'tanggal_daftar',
        'status',
        'berkas_foto',
        'berkas_kk',
        'berkas_ijazah',
    ];

    protected $casts = [
        'tanggal_daftar' => 'datetime',
    ];

    public function calonSiswa()
    {
        return $this->belongsTo(CalonSiswa::class);
    }
}
