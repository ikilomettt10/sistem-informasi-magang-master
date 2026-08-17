<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RevisiUjian extends Model
{
    protected $table = 'revisi_ujians';

    protected $fillable = [
        'id_ujian_magang',
        'nomor_urut',
        'halaman',
        'catatan_revisi',
    ];

    const STATUS_MENUNGGU  = 'menunggu';
    const STATUS_DISETUJUI = 'disetujui';

    public function ujianMagang()
    {
        return $this->belongsTo(UjianMagang::class, 'id_ujian_magang');
    }
}
