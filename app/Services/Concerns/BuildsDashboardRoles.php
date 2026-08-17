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

trait BuildsDashboardRoles
{
    public function monitoringRole(Request $request): array
    {
        $role = session('switchRoles');
        $jurusanId = $role === 'Koordinator_Magang' ? $this->query->resolveUserJurusanId() : null;
        $prodiIds = $jurusanId
            ? ProgramStudi::query()->where('jurusan_id', $jurusanId)->pluck('id')
            : null;

        $periodeMeta = $this->query->resolvePeriodeFilterMeta($request, $jurusanId);
        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $jurusanId);

        return array_merge(
            $this->buildMonitoringStats($prodiIds, $jurusanId, $periodeIds, $periodeMeta, $role),
            [
                'mods' => 'dashboard_charts',
                'dashboardRole' => $role,
                'dashboardScopeLabel' => $role === 'Koordinator_Magang' ? $this->query->resolveUserJurusanName() : null,
                'periodeOptions' => $this->query->periodeOptionsForScope($jurusanId),
                'selectedPeriodeKey' => $periodeMeta['key'],
                'selectedPeriodeLabel' => $periodeMeta['label'],
                'chartData' => [
                    'registration' => $this->registrationChartData($request),
                    'student' => $this->studentChartData($request),
                    'examProgress' => $this->examProgressChartData($request),
                    'visitasi' => $this->visitasiChartData($request),
                ],
            ]
        );
    }

    public function koordinatorProdiRole(Request $request): array
    {
        $prodiId = $this->query->resolveUserProdiId();
        $prodiIds = $prodiId ? collect([$prodiId]) : collect();
        $jurusanId = $this->query->resolveUserJurusanId();
        $periodeMeta = $this->query->resolvePeriodeFilterMeta($request, $jurusanId);
        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $jurusanId);

        return array_merge(
            $this->buildMonitoringStats($prodiIds, $jurusanId, $periodeIds, $periodeMeta, 'Koordinator_Prodi'),
            [
                'mods' => 'dashboard_charts',
                'dashboardRole' => 'Koordinator_Prodi',
                'dashboardScopeLabel' => $this->query->resolveUserProdiName(),
                'periodeOptions' => $this->query->periodeOptionsForScope($jurusanId),
                'selectedPeriodeKey' => $periodeMeta['key'],
                'selectedPeriodeLabel' => $periodeMeta['label'],
                'chartData' => [
                    'registration' => $this->registrationChartData($request),
                    'student' => $this->studentChartData($request),
                    'examProgress' => $this->examProgressChartData($request),
                    'visitasi' => $this->visitasiChartData($request),
                ],
            ]
        );
    }

    public function koordinatorJurusanRole(Request $request): array
    {
        $jurusanId = $this->query->resolveUserJurusanId();
        $prodiIds = $jurusanId
            ? ProgramStudi::query()->where('jurusan_id', $jurusanId)->pluck('id')
            : collect();
        $periodeMeta = $this->query->resolvePeriodeFilterMeta($request, $jurusanId);
        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $jurusanId);

        return array_merge(
            $this->buildMonitoringStats($prodiIds, $jurusanId, $periodeIds, $periodeMeta, 'Koordinator_Jurusan'),
            [
                'mods' => 'dashboard_charts',
                'dashboardRole' => 'Koordinator_Jurusan',
                'dashboardScopeLabel' => $this->query->resolveUserJurusanName(),
                'periodeOptions' => $this->query->periodeOptionsForScope($jurusanId),
                'selectedPeriodeKey' => $periodeMeta['key'],
                'selectedPeriodeLabel' => $periodeMeta['label'],
                'chartData' => [
                    'registration' => $this->registrationChartData($request),
                    'student' => $this->studentChartData($request),
                    'examProgress' => $this->examProgressChartData($request),
                    'visitasi' => $this->visitasiChartData($request),
                ],
            ]
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function adminProdiRole(Request $request): array
    {
        $jurusanId = $this->query->resolveUserJurusanId();
        $prodiIds = $jurusanId
            ? ProgramStudi::query()->where('jurusan_id', $jurusanId)->pluck('id')
            : collect();
        $activePeriodeIds = $this->query->activePeriodeIds($jurusanId);

        $totalMahasiswa = $this->query->countMahasiswaScoped($prodiIds);
        $sudahMendaftar = $this->query->countMahasiswaSudahMendaftar($activePeriodeIds, $prodiIds);
        $persyaratan = $this->countPersyaratanStages($prodiIds);

        $suratTerbitQuery = SuratIzinProdi::query()
            ->when($jurusanId, fn (Builder $q) => $q->where('id_jurusan', $jurusanId));

        $suratMenungguQuery = KelompokMagang::query()
            ->where('status', 'pengajuan')
            ->where('status_pendaftaran_magang', 'disetujui')
            ->where('status_pemberkasan_pendaftaran', 'disetujui')
            ->whereStatusPemberkasanTahap2(KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI)
            ->whereDoesntHave('suratIzinProdi')
            ->when(
                $prodiIds->isNotEmpty(),
                fn (Builder $q) => $q->whereHas(
                    'mahasiswas',
                    fn (Builder $inner) => $inner->whereIn('id_program_studi', $prodiIds)
                )
            )
            ->when(
                $activePeriodeIds->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_periode_magang', $activePeriodeIds)
            );

        return [
            'mhsCount' => $totalMahasiswa,
            'mhsSudahMendaftarCount' => $sudahMendaftar,
            'mhsBelumMendaftarCount' => max(0, $totalMahasiswa - $sudahMendaftar),
            'persyaratanBelumCount' => $persyaratan['belum'],
            'persyaratanPendaftaranCount' => $persyaratan['pendaftaran'],
            'persyaratanLengkapCount' => $persyaratan['lengkap'],
            'suratMenungguCount' => $suratMenungguQuery->count(),
            'suratTerbitCount' => $suratTerbitQuery->count(),
            'dashboardScopeLabel' => $this->query->resolveUserJurusanName() ?: 'Semua Jurusan',
            'mods' => 'dashboard_charts',
        ];
    }

    public function dosenPembimbingRole(Request $request): array
    {
        $dosen = getInfoLogin()->userable;
        if (! $dosen instanceof Dosen) {
            return [
                'bimbinganCount' => 0,
                'kuotaTotal' => 0,
                'kuotaTerpakai' => 0,
                'sisaKuota' => 0,
                'mhsMenungguPersetujuanCount' => 0,
                'mhsSelesaiPemberkasanCount' => 0,
                'logbookCount' => 0,
                'mods' => 'dashboard_charts',
                'periodeOptions' => [],
                'selectedPeriodeKey' => '',
            ];
        }

        $periodeMeta = $this->query->resolvePeriodeFilterMeta($request, $dosen->id_jurusan);
        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $dosen->id_jurusan);

        $bimbinganQuery = Mahasiswa::query()
            ->whereHas('kelompokMagang', function (Builder $q) use ($dosen, $periodeIds) {
                $q->where('id_dosen', $dosen->id)
                    ->whereNotNull('plotting_dipublikasikan_pada')
                    ->whereIn('status', ['pengajuan', 'berjalan'])
                    ->when(
                        $periodeIds->isNotEmpty(),
                        fn (Builder $inner) => $inner->whereIn('id_periode_magang', $periodeIds)
                    );
            });

        $bimbinganCount = (clone $bimbinganQuery)->count();

        $kuotaTotal = $periodeIds->isEmpty()
            ? 0
            : (int) KuotaDosen::query()
                ->where('id_dosen', $dosen->id)
                ->whereIn('id_periode_magang', $periodeIds)
                ->sum('jumlah_kuota');

        $kuotaTerpakai = $bimbinganCount;
        $sisaKuota = max(0, $kuotaTotal - $kuotaTerpakai);

        $logbookCount = Logbook::query()
            ->whereIn('id_mahasiswa', (clone $bimbinganQuery)->pluck('id'))
            ->count();

        $logbookDisetujuiCount = Logbook::query()
            ->whereIn('id_mahasiswa', (clone $bimbinganQuery)->pluck('id'))
            ->where('status_validasi', 'disetujui')
            ->count();

        $pembimbinganCount = DB::table('pembimbingans')
            ->whereIn('id_mahasiswa', (clone $bimbinganQuery)->pluck('id'))
            ->count();

        $pembimbinganDisetujuiCount = DB::table('pembimbingans')
            ->whereIn('id_mahasiswa', (clone $bimbinganQuery)->pluck('id'))
            ->where('status_validasi', 'disetujui')
            ->count();

        return [
            'bimbinganCount' => $bimbinganCount,
            'kuotaTotal' => $kuotaTotal,
            'kuotaTerpakai' => $kuotaTerpakai,
            'sisaKuota' => $sisaKuota,
            'mhsSelesaiPemberkasanCount' => Mahasiswa::query()
                ->whereHas('kelompokMagang', function (Builder $q) use ($dosen, $periodeIds) {
                    $q->where('id_dosen', $dosen->id)
                        ->whereNotNull('plotting_dipublikasikan_pada')
                        ->whereIn('status', ['pengajuan', 'berjalan'])
                        ->where('status_pemberkasan_pendaftaran', 'disetujui')
                        ->when(
                            $periodeIds->isNotEmpty(),
                            fn (Builder $inner) => $inner->whereIn('id_periode_magang', $periodeIds)
                        );
                })
                ->count(),
            'logbookCount' => $logbookCount,
            'logbookDisetujuiCount' => $logbookDisetujuiCount,
            'pembimbinganCount' => $pembimbinganCount,
            'pembimbinganDisetujuiCount' => $pembimbinganDisetujuiCount,
            'mods' => 'dashboard_charts',
            'periodeOptions' => $this->query->periodeOptionsForScope($dosen->id_jurusan),
            'selectedPeriodeKey' => $periodeMeta['key'],
            'chartData' => [
                'examProgress' => $this->dosenExamProgressChartData($request),
                'nilai' => $this->dosenNilaiChartData($request),
                'visitasi' => $this->dosenVisitasiChartData($request),
            ],
        ];
    }

    public function pembimbingLapangRole(Request $request): array
    {
        $pembimbing = getInfoLogin()->userable;
        $scope = match (true) {
            $pembimbing instanceof PembimbingLapang => [
                'column' => 'id_pembimbing_lapang',
                'id' => $pembimbing->id,
            ],
            $pembimbing instanceof Perusahaan => [
                'column' => 'id_perusahaan',
                'id' => $pembimbing->id,
            ],
            default => null,
        };

        if (! $scope) {
            return [
                'mhsBimbinganCount' => 0,
                'kelompokCount' => 0,
                'logbookMenungguCount' => 0,
                'logbookDisetujuiCount' => 0,
                'mahasiswaMagangList' => collect(),
                'mods' => 'dashboard_charts',
                'periodeOptions' => [],
                'selectedPeriodeKey' => '',
            ];
        }

        $periodeMeta = $this->query->resolvePeriodeFilterMeta($request, null);
        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, null);

        $mahasiswaMagangList = Mahasiswa::query()
            ->with('kelompokMagang')
            ->whereHas('kelompokMagang', function (Builder $q) use ($scope, $periodeIds) {
                $q->where($scope['column'], $scope['id'])
                    ->when($periodeIds->isNotEmpty(), fn ($inner) => $inner->whereIn('id_periode_magang', $periodeIds));
            })
            ->orderBy('nama_mhs')
            ->get();

        $mahasiswaIds = $mahasiswaMagangList->pluck('id');

        return [
            'mhsBimbinganCount' => $mahasiswaIds->count(),
            'kelompokCount' => KelompokMagang::query()
                ->where($scope['column'], $scope['id'])
                ->when($periodeIds->isNotEmpty(), fn ($q) => $q->whereIn('id_periode_magang', $periodeIds))
                ->count(),
            'logbookMenungguCount' => Logbook::query()
                ->whereIn('id_mahasiswa', $mahasiswaIds)
                ->where('status_validasi', 'menunggu')
                ->count(),
            'logbookDisetujuiCount' => Logbook::query()
                ->whereIn('id_mahasiswa', $mahasiswaIds)
                ->where('status_validasi', 'disetujui')
                ->count(),
            'mahasiswaMagangList' => $mahasiswaMagangList,
            'mods' => 'dashboard_charts',
            'periodeOptions' => $this->query->periodeOptionsForScope(null),
            'selectedPeriodeKey' => $periodeMeta['key'],
            'chartData' => [
                'logbook' => $this->pemblapLogbookChartData($request),
                'nilai' => $this->pemblapNilaiChartData($request),
            ],
        ];
    }
    /**
     * @return array<string, mixed>
     */
    private function buildMonitoringStats(
        ?Collection $prodiIds = null,
        ?int $jurusanId = null,
        ?Collection $periodeIds = null,
        ?array $periodeMeta = null,
        ?string $role = null
    ): array {
        $periodeIds ??= $this->query->activePeriodeIds($jurusanId);
        $tahunAkademik = $periodeMeta['tahun_akademik'] ?? null;
        $totalMahasiswa = $this->query->countMahasiswaScoped($prodiIds, $tahunAkademik);
        $sudahMendaftar = $this->query->countMahasiswaSudahMendaftar($periodeIds, $prodiIds, $tahunAkademik);

        $dosenQuery = Dosen::query();
        if ($prodiIds?->isNotEmpty()) {
            $jurusanIds = ProgramStudi::query()
                ->whereIn('id', $prodiIds)
                ->pluck('jurusan_id')
                ->unique()
                ->filter();
            $dosenQuery->whereIn('id_jurusan', $jurusanIds);
        }

        $prodiCount = $prodiIds?->isNotEmpty()
            ? $prodiIds->count()
            : ProgramStudi::query()->count();

        $jurusanCount = $jurusanId
            ? 1
            : Jurusan::query()->count();

        $selesaiMendaftar = $this->query->countMahasiswaByKelompokQuery(
            $periodeIds,
            fn (Builder $q) => $q->where('status_pendaftaran_magang', 'disetujui')
                ->where('status_pemberkasan_pendaftaran', 'disetujui')
                ->whereStatusPemberkasanTahap2(KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI),
            $prodiIds,
            $tahunAkademik
        );

        return [
            'periodeLabel' => $periodeMeta['label'] ?? '-',
            'jurusanCount' => $jurusanCount,
            'prodiCount' => $prodiCount,
            'dosenCount' => $dosenQuery->count(),
            'mhsCount' => $totalMahasiswa,
            'kelompokAktifCount' => $this->query->countKelompokAktif($periodeIds, $prodiIds),
            'mhsSudahMendaftarCount' => $sudahMendaftar,
            'mhsBelumMendaftarCount' => max(0, $totalMahasiswa - $sudahMendaftar),
            'mhsSelesaiMendaftarCount' => $selesaiMendaftar,
            'mhsMagangCount' => $this->query->countMahasiswaMagang($periodeIds, $prodiIds, $tahunAkademik),
            'mhsSelesaiPemberkasanAkhirCount' => $this->query->countMahasiswaSelesaiPemberkasanAkhir(
                $periodeIds,
                $prodiIds,
                $tahunAkademik
            ),
            'mhsSelesaiMagangCount' => $this->query->countMahasiswaSelesaiMagang(
                $periodeIds,
                $prodiIds,
                $tahunAkademik
            ),
            'mhsMenungguPersetujuanCount' => $this->query->countMahasiswaByKelompokQuery(
                $periodeIds,
                fn (Builder $q) => $q->where('status_pendaftaran_magang', 'menunggu_persetujuan'),
                $prodiIds,
                $tahunAkademik
            ),
            'mhsPemberkasanTahap1Count' => $this->query->countMahasiswaByKelompokQuery(
                $periodeIds,
                function (Builder $q) {
                    $q->where('status_pendaftaran_magang', 'disetujui')
                        ->where(function (Builder $inner) {
                            $inner->whereNull('status_pemberkasan_pendaftaran')
                                ->orWhereIn('status_pemberkasan_pendaftaran', [
                                    'belum',
                                    'menunggu_verifikasi',
                                    'revisi',
                                ]);
                        });
                },
                $prodiIds,
                $tahunAkademik
            ),
            'mhsPemberkasanTahap2Count' => $this->query->countMahasiswaByKelompokQuery(
                $periodeIds,
                fn (Builder $q) => $q->where('status_pendaftaran_magang', 'disetujui')
                    ->where('status_pemberkasan_pendaftaran', 'disetujui')
                    ->where(function (Builder $inner) {
                        $inner->whereNull('status_pemberkasan_tahap_2')
                            ->orWhere('status_pemberkasan_tahap_2', '!=', KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI);
                    }),
                $prodiIds,
                $tahunAkademik
            ),
            'mhsPlottingDosenCount' => $this->query->countMahasiswaByKelompokQuery(
                $periodeIds,
                fn (Builder $q) => $q->where('status_pendaftaran_magang', 'disetujui')
                    ->where('status_pemberkasan_pendaftaran', 'disetujui')
                    ->whereStatusPemberkasanTahap2(KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI)
                    ->whereNull('id_dosen'),
                $prodiIds,
                $tahunAkademik
            ),
            'mhsSelesaiPendaftaranCount' => $this->query->countMahasiswaByKelompokQuery(
                $periodeIds,
                fn (Builder $q) => $q->where('status_pendaftaran_magang', 'disetujui')
                    ->where('status_pemberkasan_pendaftaran', 'disetujui')
                    ->whereStatusPemberkasanTahap2(KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI),
                $prodiIds,
                $tahunAkademik
            ),
            // keep legacy key for other role partials still using perusahaanCount
            'perusahaanCount' => Perusahaan::query()
                ->when(
                    $prodiIds?->isNotEmpty(),
                    fn (Builder $q) => $q->whereHas(
                        'programStudis',
                        fn (Builder $inner) => $inner->whereIn('program_studis.id', $prodiIds)
                    )
                )
                ->count(),
        ];
    }

    /**
     * @return array{belum: int, pendaftaran: int, lengkap: int}
     */
    private function countPersyaratanStages(?Collection $prodiIds = null): array
    {
        $result = ['belum' => 0, 'pendaftaran' => 0, 'lengkap' => 0];

        $requiredKodes = collect(PersyaratanMagangService::PERSYARATAN)
            ->flatMap(fn (array $group) => array_keys($group['items']))
            ->diff(PersyaratanMagangService::PERSYARATAN_OPSIONAL);

        $pendaftaranKodes = collect(array_keys(
            PersyaratanMagangService::PERSYARATAN['fr_mg_003']['items']
        ));

        Mahasiswa::query()
            ->with('persyaratanMagangs')
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_program_studi', $prodiIds)
            )
            ->get()
            ->each(function (Mahasiswa $mahasiswa) use (&$result, $requiredKodes, $pendaftaranKodes) {
                $validated = $mahasiswa->persyaratanMagangs->pluck('kode')->unique();

                if ($requiredKodes->diff($validated)->isEmpty()) {
                    $result['lengkap']++;
                } elseif ($pendaftaranKodes->diff($validated)->isEmpty()) {
                    $result['pendaftaran']++;
                } else {
                    $result['belum']++;
                }
            });

        return $result;
    }
}
