<?php

namespace App\Services\Concerns;

use App\Models\Dosen;
use App\Models\JenisDokumen;
use App\Models\Jurusan;
use App\Models\KelompokMagang;
use App\Models\KuotaDosen;
use App\Models\Logbook;
use App\Models\Mahasiswa;
use App\Models\PembimbingLapang;
use App\Models\Pemberkasan;
use App\Models\PeriodeMagang;
use App\Models\Perusahaan;
use App\Models\ProgramStudi;
use App\Models\SuratIzinProdi;
use App\Models\UjianMagang;
use App\Models\Visitasi;
use App\Services\PersyaratanMagangService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

trait BuildsDashboardMahasiswa
{
    /**
     * @return array<string, mixed>
     */
    public function mahasiswaRole(): array
    {
        $userable = getInfoLogin()->userable;

        if (! $userable instanceof Mahasiswa) {
            return [
                'pipelineStatus' => $this->pipelineStatusForMahasiswa(null),
                'dokumenProgress' => [
                    'label' => 'Belum ada data',
                    'color' => 'secondary',
                    'uploaded' => 0,
                    'total' => 0,
                    'percent' => 0,
                ],
                'logbookCard' => [
                    'label' => 'Belum ada data',
                    'color' => 'secondary',
                    'count' => 0,
                ],
                'pendaftaranSaya' => null,
                'jadwal' => [],
            ];
        }

        $userable->loadMissing([
            'kelompokMagang.perusahaan',
            'kelompokMagang.dosen',
            'kelompokMagang.suratIzinProdi',
            'kelompokMagang.periodeMagang',
            'kelompokMagang.mahasiswas',
            'magang.pemberkasans',
            'magang.periodeMagang',
            'programStudi',
        ]);

        $kelompok = $userable->kelompokMagang;
        $magang = $userable->magang;
        $logbookCount = Logbook::where('id_mahasiswa', $userable->id)->count();
        $ujian = $magang
            ? UjianMagang::where('id_magang', $magang->id)->latest('id')->first()
            : null;

        $dokumenProgress = $this->buildDokumenProgressCard($userable, $kelompok);
        $pipelineStatus = $this->pipelineStatusForMahasiswa($userable, $kelompok);

        return [
            'pipelineStatus' => $pipelineStatus,
            'dokumenProgress' => $dokumenProgress,
            'logbookCard' => $this->buildLogbookCard($kelompok, $logbookCount),
            'pendaftaranSaya' => $this->buildPendaftaranSayaSummary($userable, $kelompok, $dokumenProgress),
            'jadwal' => $this->buildJadwalCards($ujian),
        ];
    }
    private function pipelineStatusForMahasiswa(?Mahasiswa $mahasiswa, ?KelompokMagang $kelompok = null): array
    {
        if ($mahasiswa instanceof Mahasiswa) {
            $mahasiswa->loadMissing([
                'magang.pemberkasans',
                'magang.periodeMagang',
                'kelompokMagang.periodeMagang',
                'kelompokMagang.suratIzinProdi',
            ]);
            $kelompok ??= $mahasiswa->kelompokMagang;
            $magang = $mahasiswa->magang;

            if ($magang?->isSelesaiMagang()) {
                return [
                    'label' => 'Selesai Magang',
                    'color' => 'success',
                    'icon' => 'mdi mdi-trophy-outline',
                ];
            }

            $statusPendaftaran = $kelompok?->status_pendaftaran_magang ?? 'belum_pengajuan';

            if (! $kelompok || $statusPendaftaran === 'belum_pengajuan') {
                return [
                    'label' => 'Belum Mendaftar',
                    'color' => 'secondary',
                    'icon' => 'mdi mdi-account-off-outline',
                ];
            }

            // Selama alur pendaftaran belum selesai (tahap 2 belum disetujui), tetap "Pendaftaran".
            if ($statusPendaftaran !== 'disetujui'
                || ($kelompok->status_pemberkasan_tahap_2 ?? '') !== KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI) {
                return [
                    'label' => 'Pendaftaran',
                    'color' => 'warning',
                    'icon' => 'mdi mdi-file-document-edit-outline',
                ];
            }

            $mulaiMagang = $kelompok->mulai_magang;
            $magangSudahMulai = $mulaiMagang && ! now()->startOfDay()->lt($mulaiMagang->copy()->startOfDay());

            if (! $magangSudahMulai) {
                return [
                    'label' => 'Selesai Pendaftaran',
                    'color' => 'success',
                    'icon' => 'mdi mdi-check-decagram',
                ];
            }

            $periode = $kelompok->periodeMagang
                ?? $magang?->periodeMagang
                ?? $mahasiswa->resolvePeriodeMagang();
            $windowAktif = (bool) $periode?->isWindowPemberkasanAktif();
            $sudahMasukPemberkasanAkhir = $windowAktif
                || ($magang && ($magang->status_pemberkasan_akhir ?? 'belum') !== 'belum');

            if ($sudahMasukPemberkasanAkhir) {
                return [
                    'label' => 'Pemberkasan Akhir',
                    'color' => 'warning',
                    'icon' => 'mdi mdi-folder-upload-outline',
                ];
            }

            return [
                'label' => 'Pelaksanaan Magang',
                'color' => 'success',
                'icon' => 'mdi mdi-briefcase-outline',
            ];
        }

        return [
            'label' => 'Belum Mendaftar',
            'color' => 'secondary',
            'icon' => 'mdi mdi-account-off-outline',
        ];
    }

    private function isMahasiswaInPemberkasanAkhir(Mahasiswa $mahasiswa, ?KelompokMagang $kelompok = null): bool
    {
        $kelompok ??= $mahasiswa->kelompokMagang;
        $magang = $mahasiswa->magang;

        if ($magang && ($magang->status_pemberkasan_akhir ?? 'belum') !== 'belum') {
            return true;
        }

        if (! $kelompok || ($kelompok->status_pendaftaran_magang ?? '') !== 'disetujui' || ! $kelompok->id_dosen) {
            return false;
        }

        $mulaiMagang = $kelompok->mulai_magang;
        if (! $mulaiMagang || now()->startOfDay()->lt($mulaiMagang->copy()->startOfDay())) {
            return false;
        }

        $periode = $kelompok->periodeMagang
            ?? $magang?->periodeMagang
            ?? $mahasiswa->resolvePeriodeMagang();

        return (bool) $periode?->isWindowPemberkasanAktif();
    }

    private function buildDokumenProgressCard(Mahasiswa $mahasiswa, ?KelompokMagang $kelompok): array
    {
        $magang = $mahasiswa->magang;

        if ($this->isMahasiswaInPemberkasanAkhir($mahasiswa, $kelompok)) {
            $requiredDocs = JenisDokumen::requiredAkhirIds();
            $total = $requiredDocs->count();
            $items = ($total > 0 && $magang)
                ? $magang->pemberkasans->whereIn('id_jenis_dokumen', $requiredDocs)
                : collect();
            $verified = $items
                ->filter(fn (Pemberkasan $item) => $item->status_verifikasi_koordinator === Pemberkasan::VERIFIKASI_DIVERIFIKASI)
                ->count();
            $percent = $total > 0 ? (int) min(100, round(($verified / $total) * 100)) : 0;
            $isLengkap = $total > 0 && $verified >= $total;
            $color = match (true) {
                $magang?->isSelesaiMagang() || $isLengkap => 'success',
                $magang?->status_pemberkasan_akhir === 'revisi' => 'danger',
                $magang?->status_pemberkasan_akhir === 'menunggu' => 'warning',
                $verified > 0 => 'primary',
                default => 'secondary',
            };

            return [
                'label' => $total > 0 ? $verified.'/'.$total.' dokumen' : 'Belum tersedia',
                'color' => $color,
                'uploaded' => $verified,
                'total' => $total,
                'percent' => $percent,
                'tahap' => 'akhir',
            ];
        }

        if (! $kelompok || ($kelompok->status_pendaftaran_magang ?? '') !== 'disetujui') {
            return [
                'label' => 'Belum tersedia',
                'color' => 'secondary',
                'uploaded' => 0,
                'total' => 0,
                'percent' => 0,
            ];
        }

        $wajibProposal = (bool) ($kelompok->perusahaan?->wajib_proposal ?? false);
        $statusPemberkasan = $kelompok->status_pemberkasan_pendaftaran ?? 'belum';
        $isTahap2 = $statusPemberkasan === 'disetujui';

        $requiredDocs = $isTahap2
            ? JenisDokumen::requiredPendaftaranSemuaIds($wajibProposal)
            : JenisDokumen::requiredTahap1Ids($wajibProposal);

        $total = $requiredDocs->count();
        $items = ($total > 0 && $magang)
            ? $magang->pemberkasans->whereIn('id_jenis_dokumen', $requiredDocs)
            : collect();

        // Fallback query jika relasi belum ter-load penuh.
        if ($total > 0 && $magang && $items->isEmpty()) {
            $items = Pemberkasan::where('id_magang', $magang->id)
                ->whereIn('id_jenis_dokumen', $requiredDocs)
                ->get();
        }

        $verified = $items
            ->filter(fn (Pemberkasan $item) => ($item->status_verifikasi ?? '') === Pemberkasan::VERIFIKASI_DIVERIFIKASI)
            ->count();

        $percent = $total > 0 ? (int) min(100, round(($verified / $total) * 100)) : 0;
        $isLengkap = $total > 0 && $verified >= $total;
        $color = match (true) {
            $isLengkap || $statusPemberkasan === 'disetujui' => 'success',
            $statusPemberkasan === 'revisi' => 'danger',
            $statusPemberkasan === 'menunggu_verifikasi' => 'warning',
            $verified > 0 => 'primary',
            default => 'secondary',
        };

        return [
            'label' => $total > 0 ? $verified.'/'.$total.' dokumen' : 'Belum tersedia',
            'color' => $color,
            'uploaded' => $verified,
            'total' => $total,
            'percent' => $percent,
            'tahap' => $isTahap2 ? 'tahap_2' : 'tahap_1',
        ];
    }

    private function buildLogbookCard(?KelompokMagang $kelompok, int $logbookCount): array
    {
        if ($logbookCount > 0) {
            return [
                'label' => $logbookCount.' entri',
                'color' => 'primary',
                'count' => $logbookCount,
            ];
        }

        if ($kelompok?->mulai_magang && $kelompok->mulai_magang->isFuture()) {
            return [
                'label' => 'Belum mulai magang',
                'color' => 'secondary',
                'count' => 0,
            ];
        }

        if ($kelompok?->id_dosen) {
            return [
                'label' => 'Belum ada entri',
                'color' => 'warning',
                'count' => 0,
            ];
        }

        return [
            'label' => 'Belum tersedia',
            'color' => 'secondary',
            'count' => 0,
        ];
    }

    private function buildPendaftaranSayaSummary(
        Mahasiswa $mahasiswa,
        ?KelompokMagang $kelompok,
        array $dokumenProgress
    ): ?array {
        if (! $kelompok) {
            return null;
        }

        $kelompok->loadMissing(['perusahaan', 'dosen', 'mahasiswas']);

        return [
            'perusahaan' => $kelompok->perusahaan?->nama_perusahaan ?? '-',
            'kelompok' => $kelompok->nama_kelompok ?? '-',
            'dosen' => $kelompok->isPlottingDipublikasikan()
                ? $kelompok->dosen?->nama_dosen
                : null,
            'mulai' => $kelompok->mulai_magang?->format('d M Y'),
            'akhir' => $kelompok->akhir_magang?->format('d M Y'),
            'anggota' => $kelompok->mahasiswas->count(),
            'dokumen_label' => $dokumenProgress['label'],
            'detail_url' => route('apps.pendaftaran-magang-mahasiswa.show', $kelompok),
        ];
    }

    private function buildJadwalCards(?UjianMagang $ujian): array
    {
        if (! $ujian || ! $ujian->tanggal_ujian) {
            return [];
        }

        return [[
            'type' => 'Ujian Magang',
            'hari' => $ujian->tanggal_ujian->isoFormat('dddd'),
            'tanggal' => $ujian->tanggal_ujian->format('d M Y'),
            'jam' => $ujian->tanggal_ujian->format('H:i'),
            'ruangan' => $ujian->tempat_ujian ?? '-',
        ]];
    }
}
