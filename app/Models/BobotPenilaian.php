<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BobotPenilaian extends Model
{
    protected $fillable = [
        'jenis_penilaian',
        'persentase',
        'id_periode_magang',
    ];

    // jenis_penilaian: 'Pembimbing_Lapang', 'Bimbingan', 'Ujian'
    // persentase: 40, 35, 25
    // id_periode_magang: FK ke periode_magangs (nullable untuk backward-compatibility)

    public function periodeMagang()
    {
        return $this->belongsTo(PeriodeMagang::class, 'id_periode_magang');
    }

    /**
     * Ambil bobot berdasarkan jenis dan periode tertentu.
     * Fallback ke data tanpa periode jika tidak ditemukan.
     */
    public static function getBobot(string $jenis, ?int $idPeriode = null): int
    {
        $bobot = self::where('jenis_penilaian', $jenis)
            ->where('id_periode_magang', $idPeriode)
            ->first();

        // fallback ke data lama (nullable periode) jika tidak ditemukan
        if (! $bobot) {
            $bobot = self::where('jenis_penilaian', $jenis)
                ->whereNull('id_periode_magang')
                ->first();
        }

        return $bobot ? $bobot->persentase : 0;
    }
}
