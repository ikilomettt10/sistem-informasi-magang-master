<?php

namespace App\Http\Controllers\Administrator\SuratIzinProdi;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuratIzinProdi\SuratIzinProdiTerbitkanRequest;
use App\Http\Requests\SuratIzinProdi\SuratIzinProdiUpdateNomorRequest;
use App\Models\KelompokMagang;
use App\Models\SuratIzinProdi;
use App\Services\SuratIzinProdiService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SuratIzinProdiController extends Controller
{
    public const TAB_MENUNGGU = SuratIzinProdiService::TAB_MENUNGGU;

    public const TAB_DIBUAT = SuratIzinProdiService::TAB_DIBUAT;

    public function __construct(private SuratIzinProdiService $suratIzinProdiService)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', SuratIzinProdi::class);

        $data = $this->suratIzinProdiService->listForIndex([
            'status' => $request->query('status', self::TAB_MENUNGGU),
            'program_studi' => $request->query('program_studi', 'semua'),
            'periode' => $request->query('periode', 'semua'),
        ]);

        return view('administrator.surat-izin-prodi.index', [
            'title' => 'Surat Izin Prodi',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
                ['title' => 'Surat Izin Prodi', 'is_active' => true],
            ],
            'kelompokList' => $data['kelompokList'],
            'status' => $data['status'],
            'filterProdi' => $data['filterProdi'],
            'filterPeriode' => $data['filterPeriode'],
            'prodi' => $data['prodi'],
            'periode' => $data['periode'],
            'tabs' => [
                self::TAB_MENUNGGU => 'Menunggu Penerbitan',
                self::TAB_DIBUAT => 'Surat Dibuat',
            ],
            'tabCounts' => [
                self::TAB_MENUNGGU => $this->suratIzinProdiService->countMenunggu(
                    isActiveRole('Admin_prodi') ? resolveUserJurusanId() : null
                ),
            ],
        ]);
    }

    public function show(KelompokMagang $kelompokMagang)
    {
        $this->authorize('viewAny', SuratIzinProdi::class);

        $data = $this->suratIzinProdiService->detailForShow($kelompokMagang);

        return view('administrator.surat-izin-prodi.index', [
            'title' => 'Surat Izin Prodi',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Surat Izin Prodi', 'url' => route('apps.surat-izin-prodi')],
                ['title' => $kelompokMagang->nama_kelompok, 'is_active' => true],
            ],
            'mods' => 'surat_izin_prodi',
            'detailKelompok' => $data['kelompok'],
            'dokumenAnggota' => $data['dokumenAnggota'],
            'canTerbitkan' => $data['canTerbitkan'],
            'nomorTerakhir' => $data['nomorTerakhir'],
            'riwayatNomor' => $data['riwayatNomor'],
        ]);
    }

    public function terbitkan(SuratIzinProdiTerbitkanRequest $request, KelompokMagang $kelompokMagang)
    {
        $this->authorize('create', SuratIzinProdi::class);

        try {
            $this->suratIzinProdiService->terbitkan($kelompokMagang, $request->validated());

            return redirect()
                ->route('apps.surat-izin-prodi.show', $kelompokMagang)
                ->with('success', 'Surat izin prodi berhasil dibuat.')
                ->with('download_url', route('apps.surat-izin-prodi.unduh', $kelompokMagang));
        } catch (\Throwable $e) {
            return redirect()
                ->route('apps.surat-izin-prodi.show', $kelompokMagang)
                ->with('error', $this->safeErrorMessage($e));
        }
    }

    public function updateNomor(SuratIzinProdiUpdateNomorRequest $request, KelompokMagang $kelompokMagang)
    {
        $this->authorize('update', SuratIzinProdi::class);

        try {
            $message = $this->suratIzinProdiService->updateNomor($kelompokMagang, $request->nomor_surat);

            return redirect()
                ->route('apps.surat-izin-prodi.show', $kelompokMagang)
                ->with('success', $message);
        } catch (\Throwable $e) {
            return redirect()
                ->route('apps.surat-izin-prodi.show', $kelompokMagang)
                ->with('error', $this->safeErrorMessage($e));
        }
    }

    public function unduh(KelompokMagang $kelompokMagang): BinaryFileResponse
    {
        $this->authorize('viewAny', SuratIzinProdi::class);

        return $this->suratIzinProdiService->unduh($kelompokMagang);
    }
}
