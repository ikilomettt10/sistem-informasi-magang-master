<?php

namespace App\Services\Concerns;

use App\Models\Dosen;
use App\Models\KriteriaPenilaian;
use App\Models\Magang;
use App\Models\PenilaianDosenPembimbing;
use App\Models\PenilaianPembLap;
use App\Models\PenilaianUjian;
use App\Models\RekapitulasiPenilaian;
use App\Models\UjianMagang;
use App\Services\PenilaianService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

trait BuildsPenilaianForms
{
    /**
     * @return array<string, mixed>
     */
    public function formPembLapPayload(Magang $magang): array
    {
        $magang->load([
            'mahasiswa.programStudi',
            'mahasiswa.kelompokMagang.perusahaan',
            'mahasiswa.kelompokMagang.dosen',
            'penilaianPembLaps',
            'penilaianDosenPembimbings',
            'penilaianUjians',
            'rekapitulasiPenilaian',
        ]);

        $kriteria = KriteriaPenilaian::where('kategori', 'pembimbing_lapang')
            ->where('id_periode_magang', $magang->id_periode_magang)
            ->get();
        if ($kriteria->isEmpty()) {
            $kriteria = KriteriaPenilaian::where('kategori', 'pembimbing_lapang')
                ->whereNull('id_periode_magang')->get();
        }
        $existingNilai = PenilaianPembLap::where('id_magang', $magang->id)->get()->keyBy('id_kriteria');
        $rataRata = $existingNilai->avg('nilai') ?? 0;

        return [
            'title' => 'Penilaian Pemb. Lapang',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Penilaian', 'url' => route('apps.penilaian')],
                ['title' => 'Penilaian Pemb. Lapang', 'is_active' => true],
            ],
            'magang' => $magang,
            'kriteria' => $kriteria,
            'existingNilai' => $existingNilai,
            'rataRata' => round($rataRata, 2),
            'hurufMutu' => $rataRata > 0 ? PenilaianService::getHurufMutu($rataRata) : '-',
            'totalNilaiKriteria' => round($existingNilai->sum('nilai'), 2),
            'hasExistingNilai' => $existingNilai->isNotEmpty(),
            'canInput' => in_array(activeRole(), ['Pembimbing_Lapang', 'Koordinator_Magang']),
            'role' => activeRole(),
        ];
    }

    /**
     * @param  array<int|string, mixed>  $nilai
     */
    public function storePenilaianPembLap(Magang $magang, array $nilai): void
    {
        $role = activeRole();

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'])) {
            $magang->loadMissing('mahasiswa.kelompokMagang.perusahaan');
            $pembimbingLapang = resolvePembimbingLapangFromKelompok($magang->mahasiswa?->kelompokMagang);
            abort_unless($pembimbingLapang, 422, 'Data pembimbing lapang tidak ditemukan untuk mahasiswa ini.');
        } else {
            $pembimbingLapang = resolvePembimbingLapangFromUser();
            abort_unless($pembimbingLapang, 403, 'Akun pembimbing lapangan belum terhubung ke data pembimbing lapang.');
        }

        $this->assertNilaiNotLocked($magang);

        DB::transaction(function () use ($nilai, $magang, $pembimbingLapang) {
            foreach ($nilai as $idKriteria => $nilaiItem) {
                PenilaianPembLap::updateOrCreate(
                    ['id_magang' => $magang->id, 'id_kriteria' => $idKriteria, 'id_pembimbing_lapang' => $pembimbingLapang->id],
                    ['nilai' => $nilaiItem]
                );
            }
            $this->hitungRekapitulasi($magang->id);
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formUjianPayload(Magang $magang): array
    {
        $magang->load([
            'mahasiswa.programStudi',
            'mahasiswa.kelompokMagang.perusahaan',
            'mahasiswa.kelompokMagang.dosen',
            'ujianMagangs',
            'penilaianPembLaps',
            'penilaianDosenPembimbings',
            'penilaianUjians',
            'rekapitulasiPenilaian',
        ]);

        $kriteria = KriteriaPenilaian::where('kategori', 'ujian')
            ->where('id_periode_magang', $magang->id_periode_magang)
            ->get();
        if ($kriteria->isEmpty()) {
            $kriteria = KriteriaPenilaian::where('kategori', 'ujian')
                ->whereNull('id_periode_magang')->get();
        }
        $dosen = getInfoLogin()?->userable;

        $existingNilai = collect();
        if ($dosen instanceof Dosen) {
            $existingNilai = PenilaianUjian::where('id_magang', $magang->id)
                ->where('id_dosen', $dosen->id)->get()->keyBy('id_kriteria');
        }

        $rataRata = $existingNilai->avg('nilai') ?? 0;

        return [
            'title' => 'Penilaian Ujian',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Penilaian', 'url' => route('apps.penilaian')],
                ['title' => 'Penilaian Ujian', 'is_active' => true],
            ],
            'magang' => $magang,
            'kriteria' => $kriteria,
            'existingNilai' => $existingNilai,
            'rataRata' => round($rataRata, 2),
            'hurufMutu' => $rataRata > 0 ? PenilaianService::getHurufMutu($rataRata) : '-',
            'totalNilaiKriteria' => round($existingNilai->sum('nilai'), 2),
            'hasExistingNilai' => $existingNilai->isNotEmpty(),
            'canInput' => in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang']),
            'role' => activeRole(),
        ];
    }

    /**
     * @param  array<int|string, mixed>  $nilai
     */
    public function storePenilaianUjian(Magang $magang, array $nilai): void
    {
        $dosen = getInfoLogin()?->userable;

        $ujianMagang = UjianMagang::where('id_magang', $magang->id)->latest()->first();

        if (! $ujianMagang) {
            throw new RuntimeException('Nilai ujian belum bisa disimpan. Mahasiswa belum mengajukan jadwal ujian.');
        }

        $isAllowedStatus = (
            ($ujianMagang->status === 'revisi' && ! empty($ujianMagang->published_at))
            || $ujianMagang->status === 'selesai'
        );

        if (! $isAllowedStatus) {
            throw new RuntimeException('Nilai ujian belum bisa disimpan. Ujian harus berada dalam status "revisi" dan surat revisi telah dipublish terlebih dahulu.');
        }

        $this->assertNilaiNotLocked($magang);

        DB::transaction(function () use ($nilai, $magang, $dosen) {
            foreach ($nilai as $idKriteria => $nilaiItem) {
                PenilaianUjian::updateOrCreate(
                    ['id_magang' => $magang->id, 'id_kriteria' => $idKriteria, 'id_dosen' => $dosen->id],
                    ['nilai' => $nilaiItem]
                );
            }
            $this->hitungRekapitulasi($magang->id);

            $ujianMagang = UjianMagang::where('id_magang', $magang->id)
                ->whereIn('status', ['dijadwalkan', 'revisi'])
                ->latest()
                ->first();

            if ($ujianMagang) {
                $rataRata = PenilaianUjian::where('id_magang', $magang->id)->avg('nilai') ?? 0;
                $hasilUjian = $rataRata >= 60 ? 'lulus' : 'tidak_lulus';

                $ujianMagang->update([
                    'status' => 'selesai',
                    'hasil_ujian' => $hasilUjian,
                ]);
            }
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formDosenPayload(Magang $magang): array
    {
        $magang->load([
            'mahasiswa.programStudi',
            'mahasiswa.kelompokMagang.perusahaan',
            'mahasiswa.kelompokMagang.dosen',
            'penilaianPembLaps',
            'penilaianDosenPembimbings',
            'penilaianUjians',
            'rekapitulasiPenilaian',
        ]);

        $kriteria = KriteriaPenilaian::where('kategori', 'bimbingan')
            ->where('id_periode_magang', $magang->id_periode_magang)
            ->get();
        if ($kriteria->isEmpty()) {
            $kriteria = KriteriaPenilaian::where('kategori', 'bimbingan')
                ->whereNull('id_periode_magang')->get();
        }
        $dosen = getInfoLogin()?->userable;

        $existingNilai = collect();
        if ($dosen instanceof Dosen) {
            $existingNilai = PenilaianDosenPembimbing::where('id_magang', $magang->id)
                ->where('id_dosen', $dosen->id)->get()->keyBy('id_kriteria');
        }

        $rataRata = $existingNilai->avg('nilai') ?? 0;

        return [
            'title' => 'Penilaian Dosen Pembimbing',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Penilaian', 'url' => route('apps.penilaian')],
                ['title' => 'Penilaian Dosen Pembimbing', 'is_active' => true],
            ],
            'magang' => $magang,
            'kriteria' => $kriteria,
            'existingNilai' => $existingNilai,
            'rataRata' => round($rataRata, 2),
            'hurufMutu' => $rataRata > 0 ? PenilaianService::getHurufMutu($rataRata) : '-',
            'totalNilaiKriteria' => round($existingNilai->sum('nilai'), 2),
            'hasExistingNilai' => $existingNilai->isNotEmpty(),
            'canInput' => in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang']),
            'role' => activeRole(),
        ];
    }

    /**
     * @param  array<int|string, mixed>  $nilai
     */
    public function storePenilaianDosen(Magang $magang, array $nilai): void
    {
        $dosen = getInfoLogin()?->userable;

        $penilaianUjianAda = PenilaianUjian::where('id_magang', $magang->id)->exists();
        if (! $penilaianUjianAda) {
            throw new RuntimeException('Penilaian dosen belum bisa disimpan. Penilaian ujian untuk mahasiswa ini belum diinput.');
        }

        $this->assertNilaiNotLocked($magang);

        DB::transaction(function () use ($nilai, $magang, $dosen) {
            foreach ($nilai as $idKriteria => $nilaiItem) {
                PenilaianDosenPembimbing::updateOrCreate(
                    ['id_magang' => $magang->id, 'id_kriteria' => $idKriteria, 'id_dosen' => $dosen->id],
                    ['nilai' => $nilaiItem]
                );
            }
            $this->hitungRekapitulasi($magang->id);

            $rekap = RekapitulasiPenilaian::where('id_magang', $magang->id)->first();
            if ($rekap && ! $rekap->approved_by_dospem) {
                $rekap->forceFill(['approved_by_dospem' => now()])->save();
            }
        });
    }

    private function assertNilaiNotLocked(Magang $magang): void
    {
        $rekapitulasi = RekapitulasiPenilaian::where('id_magang', $magang->id)->first();
        if ($rekapitulasi?->approved_by_koormagang) {
            throw new RuntimeException('Nilai tidak dapat diubah. Rekapitulasi sudah disetujui oleh Koordinator Magang.');
        }
    }
}
