<?php

namespace App\Services;

use App\Models\BobotPenilaian;
use App\Models\KriteriaPenilaian;
use App\Models\PeriodeMagang;
use App\Models\PenilaianPembLap;
use App\Models\PenilaianDosenPembimbing;
use App\Models\PenilaianUjian;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SettingPenilaianService
{
    /**
     * Get active period or throw exception if none active.
     */
    public function getActivePeriode(): ?PeriodeMagang
    {
        return PeriodeMagang::where('is_active', true)->orderByDesc('id')->first();
    }

    /**
     * Get and ensure bobot list exists for the active period.
     */
    public function getBobotList(): Collection
    {
        $periode = $this->getActivePeriode();
        if (!$periode) {
            return collect();
        }

        $bobots = BobotPenilaian::where('id_periode_magang', $periode->id)->get();

        if ($bobots->isEmpty()) {
            // Auto initialize defaults
            $defaults = [
                ['jenis_penilaian' => 'Pembimbing_Lapang', 'persentase' => 40],
                ['jenis_penilaian' => 'Bimbingan',         'persentase' => 35],
                ['jenis_penilaian' => 'Ujian',             'persentase' => 25],
            ];

            foreach ($defaults as $d) {
                $b = new BobotPenilaian();
                $b->jenis_penilaian = $d['jenis_penilaian'];
                $b->persentase = $d['persentase'];
                $b->id_periode_magang = $periode->id;
                $b->save();
            }

            $bobots = BobotPenilaian::where('id_periode_magang', $periode->id)->get();
        }

        return $bobots;
    }

    /**
     * Get kriteria grouped by kategori for the active period.
     */
    public function getKriteriaGrouped(): array
    {
        $periode = $this->getActivePeriode();
        if (!$periode) {
            return [
                'pembimbing_lapang' => collect(),
                'bimbingan' => collect(),
                'ujian' => collect(),
            ];
        }

        $kriterias = KriteriaPenilaian::where('id_periode_magang', $periode->id)->get();

        // Optional: auto seed if completely empty
        if ($kriterias->isEmpty()) {
            $defaults = [
                ['nama_kriteria' => 'Kedisiplinan dan Kehadiran',       'kategori' => 'pembimbing_lapang'],
                ['nama_kriteria' => 'Kemampuan Beradaptasi',            'kategori' => 'pembimbing_lapang'],
                ['nama_kriteria' => 'Kualitas Pekerjaan',               'kategori' => 'pembimbing_lapang'],
                ['nama_kriteria' => 'Inisiatif dan Kreativitas',        'kategori' => 'pembimbing_lapang'],
                ['nama_kriteria' => 'Kemampuan Berkomunikasi',          'kategori' => 'pembimbing_lapang'],

                ['nama_kriteria' => 'Keaktifan Bimbingan',              'kategori' => 'bimbingan'],
                ['nama_kriteria' => 'Pemahaman Materi Magang',             'kategori' => 'bimbingan'],
                ['nama_kriteria' => 'Kualitas Laporan',                 'kategori' => 'bimbingan'],
                ['nama_kriteria' => 'Kemampuan Analisis',               'kategori' => 'bimbingan'],
                ['nama_kriteria' => 'Penguasaan Teknologi',             'kategori' => 'bimbingan'],

                ['nama_kriteria' => 'Presentasi dan Penampilan',        'kategori' => 'ujian'],
                ['nama_kriteria' => 'Penguasaan Materi Laporan',        'kategori' => 'ujian'],
                ['nama_kriteria' => 'Kemampuan Menjawab Pertanyaan',    'kategori' => 'ujian'],
                ['nama_kriteria' => 'Sistematika Laporan',              'kategori' => 'ujian'],
                ['nama_kriteria' => 'Relevansi Topik dengan Prodi',     'kategori' => 'ujian'],
            ];

            foreach ($defaults as $d) {
                $k = new KriteriaPenilaian();
                $k->nama_kriteria = $d['nama_kriteria'];
                $k->kategori = $d['kategori'];
                $k->id_periode_magang = $periode->id;
                $k->save();
            }

            $kriterias = KriteriaPenilaian::where('id_periode_magang', $periode->id)->get();
        }

        return [
            'pembimbing_lapang' => $kriterias->where('kategori', 'pembimbing_lapang')->values(),
            'bimbingan' => $kriterias->where('kategori', 'bimbingan')->values(),
            'ujian' => $kriterias->where('kategori', 'ujian')->values(),
        ];
    }

    /**
     * Update all bobots and ensure the total is exactly 100%.
     */
    public function updateBobots(array $persentase): void
    {
        $periode = $this->getActivePeriode();
        if (!$periode) {
            throw new RuntimeException('Tidak ada periode aktif.');
        }

        // Calculate sum
        $sum = array_sum($persentase);
        if ($sum !== 100) {
            throw new RuntimeException('Total persentase bobot harus 100%. (Total input Anda: ' . $sum . '%)');
        }

        DB::transaction(function () use ($persentase, $periode) {
            foreach ($persentase as $id => $val) {
                $bobot = BobotPenilaian::where('id_periode_magang', $periode->id)
                    ->where('id', $id)
                    ->first();

                if ($bobot) {
                    $bobot->persentase = $val;
                    $bobot->save();
                }
            }
        });
    }

    /**
     * Store new criteria.
     */
    public function storeKriteria(string $nama, string $kategori): KriteriaPenilaian
    {
        $periode = $this->getActivePeriode();
        if (!$periode) {
            throw new RuntimeException('Tidak ada periode aktif.');
        }

        $kriteria = new KriteriaPenilaian();
        $kriteria->nama_kriteria = $nama;
        $kriteria->kategori = $kategori;
        $kriteria->id_periode_magang = $periode->id;
        $kriteria->save();

        return $kriteria;
    }

    /**
     * Update criteria name.
     */
    public function updateKriteria(KriteriaPenilaian $kriteria, string $nama): KriteriaPenilaian
    {
        $kriteria->nama_kriteria = $nama;
        $kriteria->save();

        return $kriteria;
    }

    /**
     * Safely destroy criteria.
     */
    public function destroyKriteria(KriteriaPenilaian $kriteria): void
    {
        $exists = PenilaianPembLap::where('id_kriteria', $kriteria->id)->exists()
            || PenilaianDosenPembimbing::where('id_kriteria', $kriteria->id)->exists()
            || PenilaianUjian::where('id_kriteria', $kriteria->id)->exists();

        if ($exists) {
            throw new RuntimeException('Kriteria ini tidak dapat dihapus karena telah digunakan dalam penilaian mahasiswa.');
        }

        $kriteria->delete();
    }
}
