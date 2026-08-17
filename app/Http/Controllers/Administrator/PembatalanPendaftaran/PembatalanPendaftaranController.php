<?php

namespace App\Http\Controllers\Administrator\PembatalanPendaftaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\PembatalanPendaftaran\PembatalanPendaftaranStoreRequest;
use App\Http\Requests\PembatalanPendaftaran\PembatalanPendaftaranVerifikasiRequest;
use App\Models\KelompokMagang;
use App\Models\PembatalanPendaftaran;
use App\Services\PembatalanPendaftaranService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PembatalanPendaftaranController extends Controller
{
    public const TAB_PENGAJUAN = PembatalanPendaftaranService::TAB_PENGAJUAN;

    public const TAB_DISETUJUI = PembatalanPendaftaranService::TAB_DISETUJUI;

    public function __construct(private PembatalanPendaftaranService $pembatalanPendaftaranService)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', PembatalanPendaftaran::class);

        $data = $this->pembatalanPendaftaranService->listForIndex([
            'status' => $request->query('status', self::TAB_PENGAJUAN),
            'program_studi' => $request->query('program_studi', 'semua'),
            'periode' => $request->query('periode', 'semua'),
        ]);

        return view('administrator.pembatalan-pendaftaran.index', [
            'title' => 'Pembatalan Pendaftaran',
            'mods' => 'pembatalan_pendaftaran',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
                ['title' => 'Pembatalan Pendaftaran', 'is_active' => true],
            ],
            'pembatalanList' => $data['pembatalanList'],
            'status' => $data['status'],
            'filterProdi' => $data['filterProdi'],
            'filterPeriode' => $data['filterPeriode'],
            'prodi' => $data['prodi'],
            'periode' => $data['periode'],
            'tabs' => [
                self::TAB_PENGAJUAN => 'Pengajuan Pembatalan',
                self::TAB_DISETUJUI => 'Disetujui',
            ],
        ]);
    }

    public function show(PembatalanPendaftaran $pembatalanPendaftaran)
    {
        $this->authorize('view', $pembatalanPendaftaran);

        $pembatalanPendaftaran->load([
            'kelompokMagang.perusahaan',
            'kelompokMagang.mahasiswas.programStudi',
            'kelompokMagang.mahasiswaKetua.programStudi',
            'kelompokMagang.periodeMagang',
            'mahasiswaPengaju.programStudi',
            'verifikator',
        ]);

        return view('administrator.pembatalan-pendaftaran.show', [
            'title' => 'Detail Pembatalan Pendaftaran',
            'mods' => 'pembatalan_pendaftaran',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
                ['title' => 'Pembatalan Pendaftaran', 'url' => route('apps.pembatalan-pendaftaran')],
                ['title' => 'Detail', 'is_active' => true],
            ],
            'pembatalan' => $pembatalanPendaftaran,
            'kelompok' => $pembatalanPendaftaran->kelompokMagang,
            'canVerifikasi' => Gate::allows('verify', $pembatalanPendaftaran),
        ]);
    }

    public function ajukan(
        PembatalanPendaftaranStoreRequest $request,
        KelompokMagang $kelompokMagang
    ): JsonResponse|RedirectResponse {
        $this->authorize('create', PembatalanPendaftaran::class);

        try {
            $mahasiswa = $this->pembatalanPendaftaranService->resolveMahasiswa();
            $this->pembatalanPendaftaranService->ajukan(
                $kelompokMagang,
                $mahasiswa,
                $request->validated('alasan'),
                $request->file('bukti_file')
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Pengajuan pembatalan pendaftaran berhasil dikirim.',
                    'redirect_url' => route('apps.pendaftaran-magang-mahasiswa.show', $kelompokMagang),
                ]);
            }

            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa.show', $kelompokMagang)
                ->with('success', 'Pengajuan pembatalan pendaftaran berhasil dikirim.');
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $this->safeErrorMessage($e)], 422);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $this->safeErrorMessage($e));
        }
    }

    public function verifikasi(
        PembatalanPendaftaranVerifikasiRequest $request,
        PembatalanPendaftaran $pembatalanPendaftaran
    ): JsonResponse|RedirectResponse {
        $this->authorize('verify', $pembatalanPendaftaran);

        try {
            $keputusan = $request->validated('keputusan');
            $message = $this->pembatalanPendaftaranService->verifikasi(
                $pembatalanPendaftaran,
                $keputusan,
                $request->validated('catatan_verifikator')
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'redirect_url' => route('apps.pembatalan-pendaftaran', [
                        'status' => $keputusan === 'disetujui'
                            ? self::TAB_DISETUJUI
                            : self::TAB_PENGAJUAN,
                    ]),
                ]);
            }

            return redirect()
                ->route('apps.pembatalan-pendaftaran', [
                    'status' => $keputusan === 'disetujui'
                        ? self::TAB_DISETUJUI
                        : self::TAB_PENGAJUAN,
                ])
                ->with('success', $message);
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $this->safeErrorMessage($e)], 422);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $this->safeErrorMessage($e));
        }
    }

    public function unduhBukti(PembatalanPendaftaran $pembatalanPendaftaran): BinaryFileResponse
    {
        $this->authorize('downloadBukti', $pembatalanPendaftaran);

        $path = $this->pembatalanPendaftaranService->buktiPath($pembatalanPendaftaran);

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="'.$pembatalanPendaftaran->bukti_file.'"',
        ]);
    }
}
