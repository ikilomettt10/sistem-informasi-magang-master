<?php

namespace App\Services\Concerns;

use App\Models\KelompokMagang;
use App\Models\Logbook;
use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use App\Models\Visitasi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait BuildsDashboardMonitoringCharts
{
    public function registrationChartData(Request $request): array
    {
        $scope = $this->query->resolveChartScope();
        $periodeMeta = $this->query->resolvePeriodeFilterMeta($request, $scope['jurusan_id']);
        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $scope['jurusan_id']);
        $programStudies = $this->query->programStudiForChart($scope['prodi_ids']);
        $periodeLabel = $periodeMeta['label'] ?: 'Periode';

        if ($periodeIds->isEmpty() || $programStudies->isEmpty()) {
            return [
                'message' => 'success',
                'categories' => [$periodeLabel],
                'series' => [],
            ];
        }

        $counts = Mahasiswa::query()
            ->select(DB::raw('count(*) as count'), 'mahasiswas.id_program_studi')
            ->join('kelompok_magangs', 'mahasiswas.id_kelompok_magang', '=', 'kelompok_magangs.id')
            ->whereNotNull('mahasiswas.id_kelompok_magang')
            ->whereIn('kelompok_magangs.id_periode_magang', $periodeIds)
            ->when(
                $scope['prodi_ids']?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('mahasiswas.id_program_studi', $scope['prodi_ids'])
            )
            ->groupBy('mahasiswas.id_program_studi')
            ->get()
            ->keyBy('id_program_studi');

        return [
            'message' => 'success',
            'categories' => [$periodeLabel],
            'series' => $programStudies->map(function (ProgramStudi $prodi) use ($counts) {
                $row = $counts->get($prodi->id);

                return [
                    'name' => $prodi->nama,
                    'data' => [$row ? (int) $row->count : 0],
                ];
            })->values()->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function studentChartData(Request $request): array
    {
        $scope = $this->query->resolveChartScope();
        $programStudies = $this->query->programStudiForChart($scope['prodi_ids']);
        $periodeMeta = $this->query->resolvePeriodeFilterMeta($request, $scope['jurusan_id']);

        $counts = Mahasiswa::query()
            ->select(DB::raw('count(*) as count'), 'id_program_studi')
            ->when(
                $periodeMeta['tahun_akademik'],
                fn (Builder $q) => $q->where('tahun_akademik', $periodeMeta['tahun_akademik'])
            )
            ->when(
                $scope['prodi_ids']?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_program_studi', $scope['prodi_ids'])
            )
            ->groupBy('id_program_studi')
            ->get();

        return [
            'message' => 'success',
            'labels' => $programStudies->pluck('nama')->values()->all(),
            'series' => $programStudies->map(function (ProgramStudi $prodi) use ($counts) {
                $row = $counts->where('id_program_studi', $prodi->id)->first();

                return $row ? (int) $row->count : 0;
            })->values()->all(),
        ];
    }

    /**
     * Distribusi nilai mahasiswa per prodi (stacked bar A/B/C/D).
     */
    public function performanceChartData(Request $request): array
    {
        $scope = $this->query->resolveChartScope();
        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $scope['jurusan_id']);
        $programStudies = $this->query->programStudiForChart($scope['prodi_ids']);

        if ($periodeIds->isEmpty() || $programStudies->isEmpty()) {
            return ['categories' => [], 'series' => []];
        }

        $rows = DB::table('rekapitulasi_penilaians as rp')
            ->join('magangs', 'rp.id_magang', '=', 'magangs.id')
            ->join('mahasiswas', 'magangs.id_mahasiswa', '=', 'mahasiswas.id')
            ->whereIn('magangs.id_periode_magang', $periodeIds)
            ->where('rp.total_keseluruhan_nilai', '>', 0)
            ->when(
                $scope['prodi_ids']?->isNotEmpty(),
                fn ($q) => $q->whereIn('mahasiswas.id_program_studi', $scope['prodi_ids'])
            )
            ->select('mahasiswas.id_program_studi', 'rp.total_keseluruhan_nilai')
            ->get();

        $grouped = $rows->groupBy('id_program_studi');

        $grades = ['A (≥85)' => '#45cb85', 'B (70-84)' => '#3b5de7', 'C (55-69)' => '#eeb902', 'D (<55)' => '#ff715b'];
        $series = [];

        foreach ($grades as $label => $color) {
            $data = [];
            foreach ($programStudies as $prodi) {
                $items = $grouped->get($prodi->id, collect());
                $count = $items->filter(function ($r) use ($label) {
                    $v = (float) $r->total_keseluruhan_nilai;

                    return match (true) {
                        str_starts_with($label, 'A') => $v >= 85,
                        str_starts_with($label, 'B') => $v >= 70 && $v < 85,
                        str_starts_with($label, 'C') => $v >= 55 && $v < 70,
                        default => $v < 55,
                    };
                })->count();
                $data[] = $count;
            }
            $series[] = ['name' => $label, 'data' => $data, 'color' => $color];
        }

        // Rata-rata per komponen
        $avgPembLap = $rows->avg('total_keseluruhan_nilai') ? round(DB::table('rekapitulasi_penilaians as rp')
            ->join('magangs', 'rp.id_magang', '=', 'magangs.id')
            ->whereIn('magangs.id_periode_magang', $periodeIds)
            ->where('rp.rata_rata_pemb_lap', '>', 0)
            ->avg('rp.rata_rata_pemb_lap'), 1) : 0;
        $avgDospem = $rows->avg('total_keseluruhan_nilai') ? round(DB::table('rekapitulasi_penilaians as rp')
            ->join('magangs', 'rp.id_magang', '=', 'magangs.id')
            ->whereIn('magangs.id_periode_magang', $periodeIds)
            ->where('rp.rata_rata_dospem', '>', 0)
            ->avg('rp.rata_rata_dospem'), 1) : 0;
        $avgUjian = $rows->avg('total_keseluruhan_nilai') ? round(DB::table('rekapitulasi_penilaians as rp')
            ->join('magangs', 'rp.id_magang', '=', 'magangs.id')
            ->whereIn('magangs.id_periode_magang', $periodeIds)
            ->where('rp.rata_rata_ujian', '>', 0)
            ->avg('rp.rata_rata_ujian'), 1) : 0;

        return [
            'categories' => $programStudies->pluck('display')->values()->all(),
            'series' => $series,
            'avg_pemb_lap' => $avgPembLap,
            'avg_dospem' => $avgDospem,
            'avg_ujian' => $avgUjian,
        ];
    }

    /**
     * Progres ujian & revisi per prodi (grouped bar).
     */
    public function examProgressChartData(Request $request): array
    {
        $scope = $this->query->resolveChartScope();
        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $scope['jurusan_id']);
        $programStudies = $this->query->programStudiForChart($scope['prodi_ids']);

        if ($periodeIds->isEmpty() || $programStudies->isEmpty()) {
            return ['categories' => [], 'series' => [], 'summary' => []];
        }

        $latestExamIds = DB::table('ujian_magangs')
            ->select(DB::raw('MAX(id) as id'))
            ->groupBy('id_magang')
            ->pluck('id');

        $rows = DB::table('ujian_magangs')
            ->join('magangs', 'ujian_magangs.id_magang', '=', 'magangs.id')
            ->join('mahasiswas', 'magangs.id_mahasiswa', '=', 'mahasiswas.id')
            ->whereIn('ujian_magangs.id', $latestExamIds)
            ->whereIn('magangs.id_periode_magang', $periodeIds)
            ->when(
                $scope['prodi_ids']?->isNotEmpty(),
                fn ($q) => $q->whereIn('mahasiswas.id_program_studi', $scope['prodi_ids'])
            )
            ->select('mahasiswas.id_program_studi', 'ujian_magangs.status', 'ujian_magangs.hasil_ujian')
            ->get();

        $grouped = $rows->groupBy('id_program_studi');
        $statuses = ['diajukan', 'dijadwalkan', 'revisi', 'selesai'];
        $colors = ['#eeb902', '#3b5de7', '#ff715b', '#45cb85'];
        $series = [];

        foreach ($statuses as $i => $status) {
            $data = [];
            foreach ($programStudies as $prodi) {
                $data[] = $grouped->get($prodi->id, collect())->where('status', $status)->count();
            }
            $series[] = ['name' => ucfirst($status), 'data' => $data, 'color' => $colors[$i]];
        }

        // Revisi summary
        $revisiTotal = DB::table('revisi_ujians')
            ->join('ujian_magangs', 'revisi_ujians.id_ujian_magang', '=', 'ujian_magangs.id')
            ->join('magangs', 'ujian_magangs.id_magang', '=', 'magangs.id')
            ->whereIn('ujian_magangs.id', $latestExamIds)
            ->whereIn('magangs.id_periode_magang', $periodeIds)
            ->count();
        $revisiMenunggu = DB::table('revisi_ujians')
            ->join('ujian_magangs', 'revisi_ujians.id_ujian_magang', '=', 'ujian_magangs.id')
            ->join('magangs', 'ujian_magangs.id_magang', '=', 'magangs.id')
            ->whereIn('ujian_magangs.id', $latestExamIds)
            ->whereIn('magangs.id_periode_magang', $periodeIds)
            ->where('revisi_ujians.status', 'menunggu')
            ->count();

        return [
            'categories' => $programStudies->pluck('display')->values()->all(),
            'series' => $series,
            'summary' => [
                'lulus' => $rows->where('hasil_ujian', 'lulus')->count(),
                'tidak_lulus' => $rows->where('hasil_ujian', 'tidak_lulus')->count(),
                'revisi_menunggu' => $revisiMenunggu,
                'revisi_selesai' => $revisiTotal - $revisiMenunggu,
            ],
        ];
    }

    /**
     * Aktivitas logbook & pembimbingan per prodi.
     */
    public function activityChartData(Request $request): array
    {
        $scope = $this->query->resolveChartScope();
        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $scope['jurusan_id']);
        $programStudies = $this->query->programStudiForChart($scope['prodi_ids']);

        if ($periodeIds->isEmpty() || $programStudies->isEmpty()) {
            return ['categories' => [], 'bar_series' => [], 'donut' => ['labels' => [], 'series' => []]];
        }

        // Group mahasiswa ids by prodi
        $mhsByProdi = Mahasiswa::query()
            ->whereNotNull('id_kelompok_magang')
            ->whereHas('kelompokMagang', fn (Builder $q) => $q->whereIn('id_periode_magang', $periodeIds))
            ->when(
                $scope['prodi_ids']?->isNotEmpty(),
                fn ($q) => $q->whereIn('id_program_studi', $scope['prodi_ids'])
            )
            ->select('id', 'id_program_studi')
            ->get()
            ->groupBy('id_program_studi');

        $allMhsIds = $mhsByProdi->flatten()->pluck('id');

        $logbookCounts = Logbook::query()
            ->whereIn('id_mahasiswa', $allMhsIds)
            ->select('id_mahasiswa', DB::raw('count(*) as total'))
            ->groupBy('id_mahasiswa')
            ->pluck('total', 'id_mahasiswa');

        $pembimbinganCounts = DB::table('pembimbingans')
            ->whereIn('id_mahasiswa', $allMhsIds)
            ->select('id_mahasiswa', DB::raw('count(*) as total'))
            ->groupBy('id_mahasiswa')
            ->pluck('total', 'id_mahasiswa');

        $logbookData = [];
        $pembimbinganData = [];
        foreach ($programStudies as $prodi) {
            $ids = $mhsByProdi->get($prodi->id, collect())->pluck('id');
            $count = $ids->count();
            $logbookData[] = $count > 0 ? round($ids->sum(fn ($id) => $logbookCounts->get($id, 0)) / $count, 1) : 0;
            $pembimbinganData[] = $count > 0 ? round($ids->sum(fn ($id) => $pembimbinganCounts->get($id, 0)) / $count, 1) : 0;
        }

        // Donut: validasi status
        $logbookMenunggu = Logbook::whereIn('id_mahasiswa', $allMhsIds)->where('status_validasi', 'menunggu')->count();
        $logbookDisetujui = Logbook::whereIn('id_mahasiswa', $allMhsIds)->where('status_validasi', 'disetujui')->count();
        $bimbinganMenunggu = DB::table('pembimbingans')->whereIn('id_mahasiswa', $allMhsIds)->where('status_validasi', 'menunggu')->count();
        $bimbinganDisetujui = DB::table('pembimbingans')->whereIn('id_mahasiswa', $allMhsIds)->where('status_validasi', 'disetujui')->count();

        return [
            'categories' => $programStudies->pluck('display')->values()->all(),
            'bar_series' => [
                ['name' => 'Logbook', 'data' => $logbookData, 'color' => '#3b5de7'],
                ['name' => 'Pembimbingan', 'data' => $pembimbinganData, 'color' => '#45cb85'],
            ],
            'donut' => [
                'labels' => ['Logbook Disetujui', 'Logbook Menunggu', 'Bimbingan Disetujui', 'Bimbingan Menunggu'],
                'series' => [$logbookDisetujui, $logbookMenunggu, $bimbinganDisetujui, $bimbinganMenunggu],
                'colors' => ['#45cb85', '#eeb902', '#0caadc', '#ff715b'],
            ],
        ];
    }

    /**
     * Capaian visitasi (donut).
     */
    public function visitasiChartData(Request $request): array
    {
        $scope = $this->query->resolveChartScope();
        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $scope['jurusan_id']);

        if ($periodeIds->isEmpty()) {
            return ['labels' => [], 'series' => [], 'total' => 0, 'persen' => 0];
        }

        $kelompokIds = KelompokMagang::query()
            ->whereIn('id_periode_magang', $periodeIds)
            ->when(
                $scope['prodi_ids']?->isNotEmpty(),
                fn (Builder $q) => $q->whereHas(
                    'mahasiswas',
                    fn (Builder $inner) => $inner->whereIn('id_program_studi', $scope['prodi_ids'])
                )
            )
            ->pluck('id');

        $selesai = Visitasi::whereIn('id_kelompok_magang', $kelompokIds)->where('status_visitasi', 'selesai')->count();
        $ditugaskan = Visitasi::whereIn('id_kelompok_magang', $kelompokIds)->where('status_visitasi', 'ditugaskan')->count();
        $belum = $kelompokIds->count() - $selesai - $ditugaskan;

        return [
            'labels' => ['Selesai', 'Ditugaskan', 'Belum Divisitasi'],
            'series' => [$selesai, $ditugaskan, max(0, $belum)],
            'colors' => ['#45cb85', '#eeb902', '#e9ecef'],
            'total' => $kelompokIds->count(),
            'persen' => $kelompokIds->count() > 0 ? round(($selesai / $kelompokIds->count()) * 100) : 0,
        ];
    }

    /**
     * Tren pelaksanaan magang tahunan (line chart multi-series).
     */
    public function yearlyTrendChartData(Request $request): array
    {
        $scope = $this->query->resolveChartScope();

        $periodes = PeriodeMagang::query()
            ->when($scope['jurusan_id'], fn (Builder $q) => $q->where('id_jurusan', $scope['jurusan_id']))
            ->orderBy('tahun_akademik')
            ->get()
            ->groupBy('tahun_akademik');

        $categories = [];
        $avgNilai = [];
        $pctLulus = [];
        $pctVisitasi = [];
        $avgLogbook = [];

        foreach ($periodes as $tahun => $periodList) {
            $categories[] = $tahun;
            $pIds = $periodList->pluck('id');

            // Rata-rata nilai
            $avg = DB::table('rekapitulasi_penilaians as rp')
                ->join('magangs', 'rp.id_magang', '=', 'magangs.id')
                ->whereIn('magangs.id_periode_magang', $pIds)
                ->where('rp.total_keseluruhan_nilai', '>', 0)
                ->avg('rp.total_keseluruhan_nilai');
            $avgNilai[] = round((float) $avg, 1);

            // % ujian lulus
            $totalUjian = DB::table('ujian_magangs')
                ->join('magangs', 'ujian_magangs.id_magang', '=', 'magangs.id')
                ->whereIn('magangs.id_periode_magang', $pIds)
                ->whereNotNull('ujian_magangs.hasil_ujian')
                ->count();
            $lulus = DB::table('ujian_magangs')
                ->join('magangs', 'ujian_magangs.id_magang', '=', 'magangs.id')
                ->whereIn('magangs.id_periode_magang', $pIds)
                ->where('ujian_magangs.hasil_ujian', 'lulus')
                ->count();
            $pctLulus[] = $totalUjian > 0 ? round(($lulus / $totalUjian) * 100) : 0;

            // % visitasi selesai
            $kIds = KelompokMagang::whereIn('id_periode_magang', $pIds)->pluck('id');
            $totalVisitasi = Visitasi::whereIn('id_kelompok_magang', $kIds)->count();
            $visitasiSelesai = Visitasi::whereIn('id_kelompok_magang', $kIds)->where('status_visitasi', 'selesai')->count();
            $pctVisitasi[] = $totalVisitasi > 0 ? round(($visitasiSelesai / $totalVisitasi) * 100) : 0;

            // Rata-rata logbook per mahasiswa
            $mhsIds = Mahasiswa::whereNotNull('id_kelompok_magang')
                ->whereHas('kelompokMagang', fn (Builder $q) => $q->whereIn('id_periode_magang', $pIds))
                ->pluck('id');
            $totalLogbook = Logbook::whereIn('id_mahasiswa', $mhsIds)->count();
            $avgLogbook[] = $mhsIds->count() > 0 ? round($totalLogbook / $mhsIds->count(), 1) : 0;
        }

        return [
            'categories' => $categories,
            'series' => [
                ['name' => 'Rata-rata Nilai', 'data' => $avgNilai, 'color' => '#45cb85'],
                ['name' => '% Ujian Lulus', 'data' => $pctLulus, 'color' => '#3b5de7'],
                ['name' => '% Visitasi Selesai', 'data' => $pctVisitasi, 'color' => '#eeb902'],
                ['name' => 'Avg Logbook/Mhs', 'data' => $avgLogbook, 'color' => '#0caadc'],
            ],
        ];
    }
}
