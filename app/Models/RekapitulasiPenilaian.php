<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapitulasiPenilaian extends Model
{
    protected $fillable = [
        'id_magang',
        'rata_rata_pemb_lap',
        'rata_rata_dospem',
        'rata_rata_ujian',
        'total_keseluruhan_nilai',
    ];

    protected $casts = [
        'approved_by_dospem'    => 'datetime',
        'approved_by_koormagang'   => 'datetime',
        'approved_by_koorprodi' => 'datetime',
        'token_generated_at'    => 'datetime',
    ];

    public function magang()
    {
        return $this->belongsTo(Magang::class, 'id_magang');
    }

    public function isFullyApproved(): bool
    {
        return $this->approved_by_dospem !== null
            && $this->approved_by_koormagang !== null
            && $this->approved_by_koorprodi !== null;
    }
}
