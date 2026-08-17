<?php

namespace App\Http\Controllers\Administrator\PlottingDospem;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlottingDospem\PlottingDospemRequest;
use App\Models\KelompokMagang;
use App\Services\KelompokMagangService;
use App\Services\PendaftaranMagangViewBuilder;
use App\Services\PlottingDospemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlottingDospemController extends Controller
{
    public const TAB_BELUM_TERPLOT = PlottingDospemService::TAB_BELUM_TERPLOT;

    public const TAB_SUDAH_TERPLOT = PlottingDospemService::TAB_SUDAH_TERPLOT;

    public function __construct(
        private PlottingDospemService $plottingDospemService,
        private PendaftaranMagangViewBuilder $viewBuilder,
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAnyPlotting', KelompokMagang::class);

        $data = $this->plottingDospemService->listForIndex([
            'status' => $request->query('status', self::TAB_BELUM_TERPLOT),
            'program_studi' => $request->query('program_studi', 'semua'),
            'periode' => $request->query('periode', 'semua'),
        ]);

        $unpublishedCount = 0;
        if ($data['status'] === self::TAB_SUDAH_TERPLOT) {
            $unpublishedCount = $data['kelompokList']
                ->filter(fn (KelompokMagang $item) => $this->plottingDospemService->canPublikasikanPlotting($item))
                ->count();
        }

        return view('administrator.plotting-dospem.index', [
            'title' => 'Plotting Dospem',
            'mods' => 'plotting_dospem',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
                ['title' => 'Plotting Dospem', 'is_active' => true],
            ],
            'kelompokList' => $data['kelompokList'],
            'status' => $data['status'],
            'filterProdi' => $data['filterProdi'],
            'filterPeriode' => $data['filterPeriode'],
            'prodi' => $data['prodi'],
            'periode' => $data['periode'],
            'plottingTabs' => [
                self::TAB_BELUM_TERPLOT => 'Plotting Dosen Pembimbing',
                self::TAB_SUDAH_TERPLOT => 'Sudah Terplotting',
            ],
            'tabCounts' => [
                self::TAB_BELUM_TERPLOT => $this->plottingDospemService->countBelumTerplot(
                    isActiveRole('Koordinator_Magang') ? resolveUserJurusanId() : null
                ),
            ],
            'unpublishedCount' => $unpublishedCount,
            'maxAnggotaKelompok' => KelompokMagangService::MAX_ANGGOTA_KELOMPOK,
        ]);
    }

    public function show(KelompokMagang $kelompokMagang)
    {
        abort_unless($this->plottingDospemService->isEligibleForPlotting($kelompokMagang), 404);
        $this->authorize('viewPlotting', $kelompokMagang);

        $kelompokMagang->load([
            'perusahaan.perusahaanProdis.programStudi',
            'mahasiswas.programStudi',
            'mahasiswas.magang.pemberkasans',
            'undanganMenunggu.mahasiswa.programStudi',
            'periodeMagang',
            'mahasiswaKetua.programStudi',
            'dosen',
            'suratIzinProdi',
        ]);

        $mahasiswa = $kelompokMagang->mahasiswaKetua;
        abort_unless($mahasiswa, 404);
        $mahasiswa->loadMissing(['magang.pemberkasans']);

        $tab = $kelompokMagang->id_dosen ? self::TAB_SUDAH_TERPLOT : self::TAB_BELUM_TERPLOT;

        $data = $this->viewBuilder->build(
            perusahaan: $kelompokMagang->perusahaan,
            mahasiswa: $mahasiswa,
            kelompok: $kelompokMagang,
            title: 'Detail Plotting Dospem',
            activeBreadcrumb: 'Detail Plotting Dospem',
            isKoordinatorReview: false,
            isMagangMonitoring: true,
            isPlottingDospem: true,
        );

        $data['backUrl'] = route('apps.plotting-dospem', ['status' => $tab]);
        $data['breadcrumbs'] = [
            ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
            ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
            ['title' => 'Plotting Dospem', 'url' => route('apps.plotting-dospem', ['status' => $tab])],
            ['title' => 'Detail', 'is_active' => true],
        ];

        return view('administrator.plotting-dospem.show', $data);
    }

    public function plotting(PlottingDospemRequest $request, KelompokMagang $kelompokMagang): JsonResponse|RedirectResponse
    {
        abort_unless($this->plottingDospemService->isEligibleForPlotting($kelompokMagang), 404);
        $this->authorize('updatePlotting', $kelompokMagang);

        try {
            $this->plottingDospemService->processPlottingDosenPembimbing(
                $kelompokMagang,
                (int) $request->validated('id_dosen')
            );

            $kelompokMagang->load('dosen');

            $payload = [
                'message' => 'Dosen pembimbing berhasil ditetapkan.',
                'dosen' => $kelompokMagang->dosen?->nama_dosen,
                'redirect_url' => route('apps.plotting-dospem', [
                    'status' => self::TAB_SUDAH_TERPLOT,
                ]),
            ];

            if ($request->expectsJson()) {
                return response()->json($payload);
            }

            return redirect()
                ->route('apps.plotting-dospem', ['status' => self::TAB_SUDAH_TERPLOT])
                ->with('swal_success', 'Dosen pembimbing berhasil ditetapkan.');
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $this->safeErrorMessage($e)], 422);
            }

            return redirect()
                ->back()
                ->with('error', $this->safeErrorMessage($e));
        }
    }

    public function publikasikan(KelompokMagang $kelompokMagang): RedirectResponse
    {
        abort_unless($this->plottingDospemService->isEligibleForPlotting($kelompokMagang), 404);
        $this->authorize('publishPlotting', $kelompokMagang);

        try {
            $this->plottingDospemService->processPublikasiPlottingDosen($kelompokMagang);

            return redirect()
                ->route('apps.plotting-dospem', ['status' => self::TAB_SUDAH_TERPLOT])
                ->with('swal_success', 'Plotting dosen pembimbing berhasil dipublikasikan.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', $this->safeErrorMessage($e));
        }
    }

    public function publikasikanSemua(Request $request): RedirectResponse
    {
        $this->authorize('publishAnyPlotting', KelompokMagang::class);

        try {
            $count = $this->plottingDospemService->publikasikanSemua([
                'program_studi' => $request->input('program_studi', 'semua'),
                'periode' => $request->input('periode', 'semua'),
            ]);

            if ($count === 0) {
                return redirect()
                    ->route('apps.plotting-dospem', [
                        'status' => self::TAB_SUDAH_TERPLOT,
                        'program_studi' => $request->input('program_studi', 'semua'),
                        'periode' => $request->input('periode', 'semua'),
                    ])
                    ->with('swal_warning', 'Tidak ada plotting yang siap dipublikasikan.');
            }

            return redirect()
                ->route('apps.plotting-dospem', [
                    'status' => self::TAB_SUDAH_TERPLOT,
                    'program_studi' => $request->input('program_studi', 'semua'),
                    'periode' => $request->input('periode', 'semua'),
                ])
                ->with('swal_success', "Berhasil mempublikasikan {$count} plotting dosen pembimbing.");
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', $this->safeErrorMessage($e));
        }
    }
}
