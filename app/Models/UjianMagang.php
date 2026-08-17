<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Domain ujian magang. Tabel: ujian_magangs.
 *
 * Pintu UI/HTTP: Controllers/JadwalUjian, views/jadwal-ujian, route apps.jadwal-ujian.*,
 * mod_jadwal_ujian.js, export JadwalUjianExport.
 *
 * @see docs/NAMING.md
 */
class UjianMagang extends Model
{
    protected $table = 'ujian_magangs';

    protected $fillable = [
        'id_magang',
        'tanggal_pengajuan',
        'dokumen_laporan',
        'tanggal_ujian',
        'tempat_ujian',
        'catatan_dosen',
        'status',
        'hasil_ujian',
        'published_at',
        'approved_by_koordinator_at',
    ];

    protected $casts = [
        'tanggal_pengajuan'          => 'date',
        'tanggal_ujian'              => 'datetime',
        'published_at'               => 'datetime',
        'approved_by_koordinator_at' => 'datetime',
    ];

    public function magang()
    {
        return $this->belongsTo(Magang::class, 'id_magang');
    }

    public function revisiUjians()
    {
        return $this->hasMany(RevisiUjian::class, 'id_ujian_magang')->orderBy('nomor_urut');
    }

    public function isSemuaRevisiDisetujui(): bool
    {
        if ($this->revisiUjians()->count() === 0) {
            return true; // tidak ada revisi = boleh publish
        }

        return $this->revisiUjians()
            ->where('status', RevisiUjian::STATUS_MENUNGGU)
            ->doesntExist();
    }
}
