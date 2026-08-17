<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembimbingan extends Model
{
    protected $fillable = [
        'id_mahasiswa',
        'tanggal',
        'catatan_mahasiswa',
        'catatan_dosen',
        'dokumentasi',
        'status_validasi',
        'publish_pembimbingan',
    ];

    protected $casts = [
        'publish_pembimbingan' => 'datetime',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }
}
