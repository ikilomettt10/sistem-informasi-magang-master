<?php

namespace App\Http\Controllers\Administrator\KelompokMagang;

use App\Http\Controllers\Controller;
use App\Models\KelompokMagang;
use App\Services\KelompokMagangMonitoringService;
use App\Services\KelompokMagangService;
use App\Services\PendaftaranMagangViewBuilder;
use Illuminate\Http\Request;

class KelompokMagangMonitoringController extends Controller
{
    public function __construct(
        private KelompokMagangMonitoringService $monitoringService,
        private PendaftaranMagangViewBuilder $viewBuilder,
    ) {}

    public function index(Request $request)
    {
        $data = $this->monitoringService->listForIndex([
            'program_studi' => $request->query('program_studi', 'semua'),
            'periode' => $request->query('periode', 'semua'),
        ]);

        return view('administrator.kelompok-magang.index', [
            'title' => 'Kelompok Magang',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
                ['title' => 'Kelompok Magang', 'is_active' => true],
            ],
            'kelompokList' => $data['kelompokList'],
            'filterProdi' => $data['filterProdi'],
            'filterPeriode' => $data['filterPeriode'],
            'prodi' => $data['prodi'],
            'periode' => $data['periode'],
            'maxAnggotaKelompok' => KelompokMagangService::MAX_ANGGOTA_KELOMPOK,
        ]);
    }

    public function show(KelompokMagang $kelompokMagang)
    {
        $this->monitoringService->ensureCanViewKelompok($kelompokMagang);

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

        $mahasiswa = $kelompokMagang->mahasiswaKetua ?? $kelompokMagang->mahasiswas->first();
        abort_unless($mahasiswa, 404);
        $mahasiswa->loadMissing(['magang.pemberkasans']);

        $data = $this->viewBuilder->build(
            perusahaan: $kelompokMagang->perusahaan,
            mahasiswa: $mahasiswa,
            kelompok: $kelompokMagang,
            title: 'Detail Kelompok Magang',
            activeBreadcrumb: 'Detail Kelompok Magang',
            isKoordinatorReview: false,
            isMagangMonitoring: true,
            isPlottingDospem: false,
            isKelompokMonitoring: true,
        );

        $data['backUrl'] = route('apps.kelompok-magang');
        $data['breadcrumbs'] = [
            ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
            ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
            ['title' => 'Kelompok Magang', 'url' => route('apps.kelompok-magang')],
            ['title' => 'Detail', 'is_active' => true],
        ];

        return view('administrator.kelompok-magang.show', $data);
    }
}
