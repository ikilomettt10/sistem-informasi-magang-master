<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KriteriaPenilaian extends Model
{
    protected $fillable = [
        'kategori',
        'nama_kriteria',
        'id_periode_magang',
    ];

    // kategori: 'pembimbing_lapang', 'bimbingan', 'ujian'
    // id_periode_magang: FK ke periode_magangs (nullable untuk backward-compatibility)

    public function periodeMagang()
    {
        return $this->belongsTo(PeriodeMagang::class, 'id_periode_magang');
    }

    public function penilaianPembLaps()
    {
        return $this->hasMany(PenilaianPembLap::class, 'id_kriteria');
    }

    public function penilaianDosenPembimbings()
    {
        return $this->hasMany(PenilaianDosenPembimbing::class, 'id_kriteria');
    }

    public function penilaianUjians()
    {
        return $this->hasMany(PenilaianUjian::class, 'id_kriteria');
    }
}
