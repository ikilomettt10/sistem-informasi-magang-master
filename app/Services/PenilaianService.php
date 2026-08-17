<?php

namespace App\Services;

use App\Services\Concerns\BuildsPenilaianCetakAndKalkulasi;
use App\Services\Concerns\BuildsPenilaianForms;
use App\Services\Concerns\BuildsPenilaianIndex;
use App\Services\Concerns\BuildsPenilaianRekap;

/**
 * Facade penilaian: listing, form/store, rekap, cetak/kalkulasi.
 * Implementasi di Concerns agar mudah di-maintain.
 */
class PenilaianService
{
    use BuildsPenilaianIndex;
    use BuildsPenilaianForms;
    use BuildsPenilaianRekap;
    use BuildsPenilaianCetakAndKalkulasi;

    public static function getHurufMutu(float $nilai): string
    {
        return match (true) {
            $nilai >= 81 => 'A',
            $nilai >= 71 => 'AB',
            $nilai >= 67 => 'B',
            $nilai >= 61 => 'BC',
            $nilai >= 56 => 'C',
            $nilai >= 41 => 'D',
            default => 'E',
        };
    }
}
