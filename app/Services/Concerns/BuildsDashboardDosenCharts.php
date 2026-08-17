<?php

namespace App\Services\Concerns;

use App\Models\Dosen;
use App\Models\Logbook;
use App\Models\Mahasiswa;
use App\Models\PembimbingLapang;
use App\Models\Perusahaan;
use App\Models\Visitasi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait BuildsDashboardDosenCharts
{
    public function dosenLogbookBimbinganChartData(Request $request): array
    {
        $dosen = getInfoLogin()->userable;
        if (! $dosen instanceof Dosen) {
            return ['logbook' => ['labels' => [], 'series' => []], 'bimbingan' => ['labels' => [], 'series' => []]];
        }

        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $dosen->id_jurusan);
        $mhsIds = Mahasiswa::whereHas('kelompokMagang', function (Builder $q) use ($dosen, $periodeIds) {
            $q->where('id_dosen', $dosen->id)
                ->whereNotNull('plotting_dipublikasikan_pada')
                ->when($periodeIds->isNotEmpty(), fn (Builder $inner) => $inner->whereIn('id_periode_magang', $periodeIds));
        })->pluck('id');

        $logMenunggu = Logbook::whereIn('id_mahasiswa', $mhsIds)->where('status_validasi', 'menunggu')->count();
        $logDisetujui = Logbook::whereIn('id_mahasiswa', $mhsIds)->where('status_validasi', 'disetujui')->count();
        $bimMenunggu = DB::table('pembimbingans')->whereIn('id_mahasiswa', $mhsIds)->where('status_validasi', 'menunggu')->count();
        $bimDisetujui = DB::table('pembimbingans')->whereIn('id_mahasiswa', $mhsIds)->where('status_validasi', 'disetujui')->count();

        return [
            'logbook' => [
                'labels' => ['Disetujui', 'Menunggu'],
                'series' => [$logDisetujui, $logMenunggu],
                'colors' => ['#45cb85', '#eeb902'],
            ],
            'bimbingan' => [
                'labels' => ['Disetujui', 'Menunggu'],
                'series' => [$bimDisetujui, $bimMenunggu],
                'colors' => ['#0caadc', '#ff715b'],
            ],
        ];
    }

    /**
     * Progres ujian mahasiswa bimbingan dosen (horizontal bar).
     */
    public function dosenExamProgressChartData(Request $request): array
    {
        $dosen = getInfoLogin()->userable;
        if (! $dosen instanceof Dosen) {
            return ['categories' => [], 'series' => []];
        }

        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $dosen->id_jurusan);
        $mhsIds = Mahasiswa::whereHas('kelompokMagang', function (Builder $q) use ($dosen, $periodeIds) {
            $q->where('id_dosen', $dosen->id)
                ->whereNotNull('plotting_dipublikasikan_pada')
                ->when($periodeIds->isNotEmpty(), fn (Builder $inner) => $inner->whereIn('id_periode_magang', $periodeIds));
        })->pluck('id');

        $latestExamIds = DB::table('ujian_magangs')
            ->select(DB::raw('MAX(id) as id'))
            ->groupBy('id_magang')
            ->pluck('id');

        $rows = DB::table('ujian_magangs')
            ->join('magangs', 'ujian_magangs.id_magang', '=', 'magangs.id')
            ->whereIn('ujian_magangs.id', $latestExamIds)
            ->whereIn('magangs.id_mahasiswa', $mhsIds)
            ->select('ujian_magangs.status', DB::raw('count(*) as total'))
            ->groupBy('ujian_magangs.status')
            ->pluck('total', 'status');

        $statuses = ['diajukan', 'dijadwalkan', 'revisi', 'selesai'];
        $colors = ['#eeb902', '#3b5de7', '#ff715b', '#45cb85'];

        return [
            'categories' => array_map('ucfirst', $statuses),
            'series' => [['name' => 'Jumlah', 'data' => collect($statuses)->map(fn ($s) => (int) ($rows[$s] ?? 0))->all()]],
            'colors' => $colors,
        ];
    }

    /**
     * Ringkasan nilai mahasiswa bimbingan dosen (bar per mahasiswa).
     */
    public function dosenNilaiChartData(Request $request): array
    {
        $dosen = getInfoLogin()->userable;
        if (! $dosen instanceof Dosen) {
            return ['categories' => [], 'series' => [], 'colors' => []];
        }

        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $dosen->id_jurusan);
        $mahasiswas = Mahasiswa::whereHas('kelompokMagang', function (Builder $q) use ($dosen, $periodeIds) {
            $q->where('id_dosen', $dosen->id)
                ->whereNotNull('plotting_dipublikasikan_pada')
                ->when($periodeIds->isNotEmpty(), fn (Builder $inner) => $inner->whereIn('id_periode_magang', $periodeIds));
        })->with('magang.rekapitulasiPenilaian')->orderBy('nama_mhs')->get();

        $categories = [];
        $data = [];
        $colors = [];

        foreach ($mahasiswas as $mhs) {
            $nilai = $mhs->magang?->rekapitulasiPenilaian?->total_keseluruhan_nilai ?? 0;
            $categories[] = $this->formatShortName($mhs->nama_mhs);
            $data[] = round((float) $nilai, 1);
            $colors[] = match (true) {
                $nilai >= 85 => '#45cb85',
                $nilai >= 70 => '#3b5de7',
                $nilai >= 55 => '#eeb902',
                default => $nilai > 0 ? '#ff715b' : '#e9ecef',
            };
        }

        return [
            'categories' => $categories,
            'series' => [['name' => 'Nilai', 'data' => $data]],
            'colors' => $colors,
        ];
    }

    /**
     * Capaian visitasi dosen (donut).
     */
    public function dosenVisitasiChartData(Request $request): array
    {
        $dosen = getInfoLogin()->userable;
        if (! $dosen instanceof Dosen) {
            return ['labels' => [], 'series' => [], 'total' => 0, 'persen' => 0];
        }

        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, $dosen->id_jurusan);

        $visitasis = Visitasi::where('id_dosen', $dosen->id)
            ->whereHas('kelompokMagang', function (Builder $q) use ($periodeIds) {
                $q->when($periodeIds->isNotEmpty(), fn ($inner) => $inner->whereIn('id_periode_magang', $periodeIds));
            })
            ->get();

        $selesai = $visitasis->where('status_visitasi', 'selesai')->count();
        $ditugaskan = $visitasis->where('status_visitasi', 'ditugaskan')->count();
        $total = $visitasis->count();

        return [
            'labels' => ['Selesai', 'Ditugaskan'],
            'series' => [$selesai, $ditugaskan],
            'colors' => ['#45cb85', '#eeb902'],
            'total' => $total,
            'persen' => $total > 0 ? round(($selesai / $total) * 100) : 0,
        ];
    }

    public function pemblapLogbookChartData(Request $request): array
    {
        $userable = getInfoLogin()->userable;
        $scope = match (true) {
            $userable instanceof PembimbingLapang => ['column' => 'id_pembimbing_lapang', 'id' => $userable->id],
            $userable instanceof Perusahaan => ['column' => 'id_perusahaan', 'id' => $userable->id],
            default => null,
        };

        if (! $scope) {
            return ['labels' => [], 'series' => []];
        }

        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, null);

        $mhsIds = Mahasiswa::whereHas('kelompokMagang', function (Builder $q) use ($scope, $periodeIds) {
            $q->where($scope['column'], $scope['id'])
                ->when($periodeIds->isNotEmpty(), fn ($inner) => $inner->whereIn('id_periode_magang', $periodeIds));
        })->pluck('id');

        $menunggu = Logbook::whereIn('id_mahasiswa', $mhsIds)->where('status_validasi', 'menunggu')->count();
        $disetujui = Logbook::whereIn('id_mahasiswa', $mhsIds)->where('status_validasi', 'disetujui')->count();

        return [
            'labels' => ['Disetujui', 'Menunggu'],
            'series' => [$disetujui, $menunggu],
            'colors' => ['#45cb85', '#eeb902'],
        ];
    }

    public function pemblapNilaiChartData(Request $request): array
    {
        $userable = getInfoLogin()->userable;
        $scope = match (true) {
            $userable instanceof PembimbingLapang => ['column' => 'id_pembimbing_lapang', 'id' => $userable->id],
            $userable instanceof Perusahaan => ['column' => 'id_perusahaan', 'id' => $userable->id],
            default => null,
        };

        if (! $scope) {
            return ['categories' => [], 'series' => []];
        }

        $periodeIds = $this->query->resolvePeriodeIdsFromRequest($request, null);

        $mahasiswas = Mahasiswa::whereHas('kelompokMagang', function (Builder $q) use ($scope, $periodeIds) {
            $q->where($scope['column'], $scope['id'])
                ->when($periodeIds->isNotEmpty(), fn ($inner) => $inner->whereIn('id_periode_magang', $periodeIds));
        })
            ->with('magang.rekapitulasiPenilaian')
            ->orderBy('nama_mhs')
            ->get();

        $categories = [];
        $data = [];
        $colors = [];

        foreach ($mahasiswas as $mhs) {
            $nilai = $mhs->magang?->rekapitulasiPenilaian?->rata_rata_pemb_lap ?? 0;
            $categories[] = $this->formatShortName($mhs->nama_mhs);
            $data[] = round((float) $nilai, 1);
            $colors[] = match (true) {
                $nilai >= 85 => '#45cb85',
                $nilai >= 70 => '#3b5de7',
                $nilai >= 55 => '#eeb902',
                default => $nilai > 0 ? '#ff715b' : '#e9ecef',
            };
        }

        return [
            'categories' => $categories,
            'series' => [['name' => 'Nilai Pemb. Lapang', 'data' => $data]],
            'colors' => $colors,
        ];
    }

    /**
     * Mengambil kata pertama nama mahasiswa secara utuh,
     * dan menyingkat huruf pertama kata-kata berikutnya.
     */
    private function formatShortName(?string $name): string
    {
        if (! $name) {
            return '';
        }

        $parts = array_filter(explode(' ', trim($name)));
        if (empty($parts)) {
            return '';
        }

        $firstName = array_shift($parts);
        if (empty($parts)) {
            return $firstName;
        }

        $abbreviations = array_map(fn ($part) => strtoupper(substr($part, 0, 1)).'.', $parts);

        return $firstName.' '.implode(' ', $abbreviations);
    }
}
