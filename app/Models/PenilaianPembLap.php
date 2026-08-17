<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianPembLap extends Model
{
    protected $table = 'penilaian_pemb_laps';

    protected $fillable = [
        'id_magang',
        'id_kriteria',
        'id_pembimbing_lapang',
        'nilai',
    ];

    public function magang()
    {
        return $this->belongsTo(Magang::class, 'id_magang');
    }

    public function kriteria()
    {
        return $this->belongsTo(KriteriaPenilaian::class, 'id_kriteria');
    }

    public function pembimbingLapang()
    {
        return $this->belongsTo(PembimbingLapang::class, 'id_pembimbing_lapang');
    }
}
