<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrangtuaPPDB extends Model
{
    protected $table = 'orangtua_ppdb';

    protected $fillable = [
        'calon_siswa_id',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'alamat',
        'no_hp',
    ];

    public function calonSiswa()
    {
        return $this->belongsTo(CalonSiswa::class);
    }
}
