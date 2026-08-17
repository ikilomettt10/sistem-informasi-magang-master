<?php

namespace Database\Seeders;

use App\Models\BobotPenilaian;
use App\Models\PeriodeMagang;
use Illuminate\Database\Seeder;

class BobotPenilaianSeeder extends Seeder
{
    public function run(): void
    {
        $periode = PeriodeMagang::where('is_active', true)->orderByDesc('id')->first();

        if (! $periode) {
            $this->command?->warn('BobotPenilaianSeeder: tidak ada periode aktif, id_periode_magang diisi null.');
        }

        $bobots = [
            ['jenis_penilaian' => 'Pembimbing_Lapang', 'persentase' => 40],
            ['jenis_penilaian' => 'Bimbingan',         'persentase' => 35],
            ['jenis_penilaian' => 'Ujian',             'persentase' => 25],
        ];

        foreach ($bobots as $bobot) {
            BobotPenilaian::firstOrCreate(
                [
                    'jenis_penilaian' => $bobot['jenis_penilaian'],
                    'id_periode_magang'  => $periode?->id,
                ],
                array_merge($bobot, ['id_periode_magang' => $periode?->id])
            );
        }
    }
}
