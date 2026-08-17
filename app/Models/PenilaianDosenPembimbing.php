<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianDosenPembimbing extends Model
{
    protected $fillable = [
        'id_magang',
        'id_kriteria',
        'id_dosen',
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
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }
}
