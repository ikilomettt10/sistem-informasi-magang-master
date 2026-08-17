<?php

namespace Database\Seeders;

use App\Models\KriteriaPenilaian;
use App\Models\PeriodeMagang;
use Illuminate\Database\Seeder;

class KriteriaPenilaianSeeder extends Seeder
{
    public function run(): void
    {
        $periode = PeriodeMagang::where('is_active', true)->orderByDesc('id')->first();

        if (! $periode) {
            $this->command?->warn('KriteriaPenilaianSeeder: tidak ada periode aktif, id_periode_magang diisi null.');
        }

        $kriteria = [
            // Pembimbing Lapang (Penilaian Pembimbing Lapang)
            ['nama_kriteria' => 'Kedisiplinan dan Kehadiran',       'kategori' => 'pembimbing_lapang'],
            ['nama_kriteria' => 'Kemampuan Beradaptasi',            'kategori' => 'pembimbing_lapang'],
            ['nama_kriteria' => 'Kualitas Pekerjaan',               'kategori' => 'pembimbing_lapang'],
            ['nama_kriteria' => 'Inisiatif dan Kreativitas',        'kategori' => 'pembimbing_lapang'],
            ['nama_kriteria' => 'Kemampuan Berkomunikasi',          'kategori' => 'pembimbing_lapang'],

            // Bimbingan (Penilaian Dosen Pembimbing)
            ['nama_kriteria' => 'Keaktifan Bimbingan',              'kategori' => 'bimbingan'],
            ['nama_kriteria' => 'Pemahaman Materi Magang',          'kategori' => 'bimbingan'],
            ['nama_kriteria' => 'Kualitas Laporan',                 'kategori' => 'bimbingan'],
            ['nama_kriteria' => 'Kemampuan Analisis',               'kategori' => 'bimbingan'],
            ['nama_kriteria' => 'Penguasaan Teknologi',             'kategori' => 'bimbingan'],

            // Ujian (Penilaian Dosen Penguji saat Ujian)
            ['nama_kriteria' => 'Presentasi dan Penampilan',        'kategori' => 'ujian'],
            ['nama_kriteria' => 'Penguasaan Materi Laporan',        'kategori' => 'ujian'],
            ['nama_kriteria' => 'Kemampuan Menjawab Pertanyaan',    'kategori' => 'ujian'],
            ['nama_kriteria' => 'Sistematika Laporan',              'kategori' => 'ujian'],
            ['nama_kriteria' => 'Relevansi Topik dengan Prodi',     'kategori' => 'ujian'],
        ];

        foreach ($kriteria as $item) {
            KriteriaPenilaian::firstOrCreate(
                [
                    'nama_kriteria'  => $item['nama_kriteria'],
                    'kategori'       => $item['kategori'],
                    'id_periode_magang' => $periode?->id,
                ],
                array_merge($item, ['id_periode_magang' => $periode?->id])
            );
        }
    }
}
