<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuotaDosen extends Model
{
    protected $fillable = [
        'jumlah_kuota',
        'id_dosen',
        'id_periode_magang',
    ];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    public function periodeMagang()
    {
        return $this->belongsTo(PeriodeMagang::class, 'id_periode_magang');
    }
}
