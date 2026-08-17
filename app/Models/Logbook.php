<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    protected $fillable = [
        'id_mahasiswa',
        'tanggal',
        'kegiatan',
        'dokumentasi_kegiatan',
        'publish_logbook',
    ];

    protected $casts = [
        'publish_logbook' => 'datetime',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }
}