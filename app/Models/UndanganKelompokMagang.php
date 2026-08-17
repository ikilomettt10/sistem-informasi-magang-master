<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UndanganKelompokMagang extends Model
{
    protected $table = 'undangan_kelompok_magangs';

    protected $fillable = [
        'id_kelompok_magang',
        'id_mahasiswa',
        'id_mahasiswa_pengirim',
        'status',
        'alasan_penolakan',
    ];

    public function kelompokMagang()
    {
        return $this->belongsTo(KelompokMagang::class, 'id_kelompok_magang');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }

    public function pengirim()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa_pengirim');
    }
}
