<?php

namespace App\Services\Concerns;

use App\Models\KelompokMagang;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use Illuminate\Support\Collection;

trait BuildsPendaftaranMagangAdminIndex
{
    public const TAB_PENGAJUAN_PEMBERKASAN = 'pengajuan_pemberkasan';

    public const TAB_PERSIAPAN_DOKUMEN = 'persiapan_dokumen_awal';

    public const TAB_REVISI_PEMBERKASAN = 'revisi_pemberkasan';

    public const TAB_LOLOS_VERIFIKASI = 'lolos_verifikasi_awal';

    public const TAB_PEMBERKASAN_TAHAP_1 = 'pengajuan_pemberkasan_tahap_1';

    public const TAB_PEMBERKASAN_TAHAP_2 = 'pengajuan_pemberkasan_tahap_2';

    public const TAB_PLOATING_DOSEN = 'ploating_dosen_pembimbing';

    public const TAB_DISETUJUI_LENGKAP = 'disetujui';

    public const TAB_SELESAI_PENDAFTARAN = 'selesai_pendaftaran';

    public const TAB_SEMUA = 'semua';

    public function getMagangTab(KelompokMagang $kelompok): string
    {
        if ($kelompok->status_pendaftaran_magang === KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN) {
            return KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN;
        }

        if ($kelompok->status_pendaftaran_magang !== KelompokMagang::STATUS_DISETUJUI) {
            return self::TAB_SEMUA;
        }

        $statusPemberkasan = $kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM;

        if ($statusPemberkasan === KelompokMagang::PEMBERKASAN_DISETUJUI) {
            $tahapKeduaSelesai = ($kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM)
                === KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI;

            return $tahapKeduaSelesai
                ? self::TAB_DISETUJUI_LENGKAP
                : self::TAB_PEMBERKASAN_TAHAP_2;
        }

        return self::TAB_PEMBERKASAN_TAHAP_1;
    }

    public function matchesMagangTab(KelompokMagang $kelompok, string $tab): bool
    {
        if ($tab === self::TAB_SEMUA) {
            return true;
        }

        return $this->getMagangTab($kelompok) === $tab;
    }

    /**
     * Count kelompok yang menunggu aksi per tab (tanpa Semua/Selesai).
     * Tahap 1/2 hanya menghitung yang menunggu verifikasi (sudah diajukan).
     *
     * @return array<string, int>
     */
    public function countActionableTabs(?int $jurusanId = null): array
    {
        $base = fn () => KelompokMagang::query()
            ->whereIn('status', ['pengajuan', 'berjalan'])
            ->when(
                $jurusanId,
                fn ($q) => $q->whereHas(
                    'mahasiswas.programStudi',
                    fn ($sq) => $sq->where('jurusan_id', $jurusanId)
                )
            );

        return [
            KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN => $base()
                ->where('status_pendaftaran_magang', KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN)
                ->count(),
            self::TAB_PEMBERKASAN_TAHAP_1 => $base()
                ->where('status_pendaftaran_magang', KelompokMagang::STATUS_DISETUJUI)
                ->where('status_pemberkasan_pendaftaran', KelompokMagang::PEMBERKASAN_MENUNGGU_VERIFIKASI)
                ->count(),
            self::TAB_PEMBERKASAN_TAHAP_2 => $base()
                ->where('status_pendaftaran_magang', KelompokMagang::STATUS_DISETUJUI)
                ->where('status_pemberkasan_pendaftaran', KelompokMagang::PEMBERKASAN_DISETUJUI)
                ->whereStatusPemberkasanTahap2(KelompokMagang::PEMBERKASAN_TAHAP_2_MENUNGGU_VERIFIKASI)
                ->count(),
        ];
    }

    /**
     * @param  array{status?: string|null, program_studi?: string, periode?: string}  $filters
     * @return array{
     *     status: string,
     *     filterProdi: string,
     *     filterPeriode: string,
     *     pendaftaranList: Collection,
     *     prodi: Collection,
     *     periode: Collection,
     *     legacyRedirect: string|null
     * }
     */
    public function listForIndex(array $filters): array
    {
        $status = $filters['status'] ?? null;
        $filterProdi = $filters['program_studi'] ?? 'semua';
        $filterPeriode = $filters['periode'] ?? 'semua';

        $legacyRedirect = match (true) {
            in_array($status, [
                self::TAB_PERSIAPAN_DOKUMEN,
                self::TAB_PENGAJUAN_PEMBERKASAN,
                self::TAB_REVISI_PEMBERKASAN,
            ], true) => self::TAB_PEMBERKASAN_TAHAP_1,
            $status === self::TAB_LOLOS_VERIFIKASI => self::TAB_PEMBERKASAN_TAHAP_2,
            in_array($status, [self::TAB_SELESAI_PENDAFTARAN, self::TAB_PLOATING_DOSEN], true) => self::TAB_DISETUJUI_LENGKAP,
            default => null,
        };

        if ($legacyRedirect !== null) {
            return [
                'status' => (string) $status,
                'filterProdi' => $filterProdi,
                'filterPeriode' => $filterPeriode,
                'pendaftaranList' => collect(),
                'prodi' => collect(),
                'periode' => collect(),
                'legacyRedirect' => $legacyRedirect,
            ];
        }

        $query = KelompokMagang::with([
            'perusahaan',
            'mahasiswas.programStudi',
            'mahasiswaKetua.programStudi',
            'mahasiswaKetua.magang.pemberkasans',
            'dosen',
            'periodeMagang',
            'suratIzinProdi',
        ])->whereIn('status', ['pengajuan', 'berjalan']);

        if (isActiveRole('Koordinator_Prodi')) {
            $prodiId = getInfoLogin()->userable?->id_program_studi;

            if ($prodiId) {
                $query->whereHas('mahasiswas', fn ($q) => $q->where('id_program_studi', $prodiId));
            }
        } elseif ($filterProdi !== 'semua' && $filterProdi) {
            $query->whereHas('mahasiswas', fn ($q) => $q->where('id_program_studi', $filterProdi));
        }

        if ($filterPeriode !== 'semua' && $filterPeriode) {
            $query->where('id_periode_magang', $filterPeriode);
        }

        if ($status === KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN) {
            $query->where('status_pendaftaran_magang', $status);
        } elseif ($status === self::TAB_PEMBERKASAN_TAHAP_1) {
            $query->where('status_pendaftaran_magang', KelompokMagang::STATUS_DISETUJUI)
                ->where(function ($q) {
                    $q->whereNull('status_pemberkasan_pendaftaran')
                        ->orWhereIn('status_pemberkasan_pendaftaran', [
                            KelompokMagang::PEMBERKASAN_BELUM,
                            KelompokMagang::PEMBERKASAN_MENUNGGU_VERIFIKASI,
                            KelompokMagang::PEMBERKASAN_REVISI,
                        ]);
                });
        } elseif ($status === self::TAB_PEMBERKASAN_TAHAP_2) {
            $query->where('status_pendaftaran_magang', KelompokMagang::STATUS_DISETUJUI)
                ->where('status_pemberkasan_pendaftaran', KelompokMagang::PEMBERKASAN_DISETUJUI)
                ->where(function ($q) {
                    $q->whereNull('status_pemberkasan_tahap_2')
                        ->orWhere('status_pemberkasan_tahap_2', '!=', KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI);
                });
        } elseif ($status === self::TAB_DISETUJUI_LENGKAP) {
            $query->where('status_pendaftaran_magang', KelompokMagang::STATUS_DISETUJUI)
                ->where('status_pemberkasan_pendaftaran', KelompokMagang::PEMBERKASAN_DISETUJUI)
                ->whereStatusPemberkasanTahap2(KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI);
        } elseif ($status === self::TAB_SEMUA) {
            // Semua kelompok pengajuan — tanpa filter status tahap.
        } elseif ($status) {
            $query->where('status_pendaftaran_magang', $status);
        } else {
            $status = KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN;
            $query->where('status_pendaftaran_magang', $status);
        }

        $pendaftaranList = $query->latest()->get();

        if (in_array($status, [
            self::TAB_PEMBERKASAN_TAHAP_1,
            self::TAB_PEMBERKASAN_TAHAP_2,
            self::TAB_DISETUJUI_LENGKAP,
        ], true)) {
            $pendaftaranList = $pendaftaranList
                ->filter(fn (KelompokMagang $kelompok) => $this->matchesMagangTab($kelompok, $status))
                ->values();
        }

        $periodeQuery = PeriodeMagang::with('jurusan')->where('is_active', true);

        if (isActiveRole('Koordinator_Prodi')) {
            $prodiId = getInfoLogin()->userable?->id_program_studi;
            if ($prodiId) {
                $prodi = ProgramStudi::find($prodiId);
                if ($prodi) {
                    $periodeQuery->where('id_jurusan', $prodi->jurusan_id);
                }
            }
        } elseif ($filterProdi !== 'semua' && $filterProdi) {
            $prodi = ProgramStudi::find($filterProdi);
            if ($prodi) {
                $periodeQuery->where('id_jurusan', $prodi->jurusan_id);
            }
        }

        return [
            'status' => (string) $status,
            'filterProdi' => $filterProdi,
            'filterPeriode' => $filterPeriode,
            'pendaftaranList' => $pendaftaranList,
            'prodi' => ProgramStudi::orderBy('nama')->get(),
            'periode' => $periodeQuery->get(),
            'legacyRedirect' => null,
        ];
    }

    public function ensureCanViewKelompok(KelompokMagang $kelompok): void
    {
        if (! isActiveRole('Koordinator_Prodi')) {
            return;
        }

        $prodiId = getInfoLogin()->userable?->id_program_studi;
        abort_unless($prodiId, 403);

        $allowed = $kelompok->mahasiswas()
            ->where('id_program_studi', $prodiId)
            ->exists();

        abort_unless($allowed, 403);
    }
}
