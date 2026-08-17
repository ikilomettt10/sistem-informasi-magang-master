<?php

namespace App\Http\Controllers\Administrator\PengunduranAnggotaKelompok;

use App\Http\Controllers\Controller;
use App\Http\Requests\PengunduranAnggotaKelompok\PengunduranAnggotaStoreRequest;
use App\Http\Requests\PengunduranAnggotaKelompok\PengunduranAnggotaTemplateRequest;
use App\Http\Requests\PengunduranAnggotaKelompok\PengunduranAnggotaVerifikasiRequest;
use App\Models\KelompokMagang;
use App\Models\PengunduranAnggotaKelompok;
use App\Services\PengunduranAnggotaKelompokService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PengunduranAnggotaKelompokController extends Controller
{
    public const TAB_PENGAJUAN = PengunduranAnggotaKelompokService::TAB_PENGAJUAN;

    public const TAB_DISETUJUI = PengunduranAnggotaKelompokService::TAB_DISETUJUI;

    public function __construct(private PengunduranAnggotaKelompokService $service)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', PengunduranAnggotaKelompok::class);

        $data = $this->service->listForIndex([
            'status' => $request->query('status', self::TAB_PENGAJUAN),
            'program_studi' => $request->query('program_studi', 'semua'),
            'periode' => $request->query('periode', 'semua'),
        ]);

        return view('administrator.pengunduran-anggota.index', [
            'title' => 'Pengunduran Anggota Kelompok',
            'mods' => 'pengunduran_anggota',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
                ['title' => 'Pengunduran Anggota', 'is_active' => true],
            ],
            'pengunduranList' => $data['list'],
            'status' => $data['status'],
            'filterProdi' => $data['filterProdi'],
            'filterPeriode' => $data['filterPeriode'],
            'prodi' => $data['prodi'],
            'periode' => $data['periode'],
            'tabs' => [
                self::TAB_PENGAJUAN => 'Menunggu Verifikasi',
                self::TAB_DISETUJUI => 'Disetujui',
            ],
        ]);
    }

    public function show(PengunduranAnggotaKelompok $pengunduranAnggotaKelompok)
    {
        $this->authorize('view', $pengunduranAnggotaKelompok);

        $pengunduranAnggotaKelompok->load([
            'kelompokMagang.perusahaan',
            'kelompokMagang.mahasiswas',
            'kelompokMagang.mahasiswaKetua',
            'kelompokMagang.periodeMagang',
            'mahasiswa.programStudi',
            'diprosesOleh',
            'ketuaBaru',
        ]);

        $kelompok = $pengunduranAnggotaKelompok->kelompokMagang;
        $opsiKetuaBaru = collect();
        if (
            $pengunduranAnggotaKelompok->status === PengunduranAnggotaKelompok::STATUS_DIAJUKAN
            && $kelompok
            && (int) $kelompok->id_mahasiswa_ketua === (int) $pengunduranAnggotaKelompok->id_mahasiswa
        ) {
            $opsiKetuaBaru = $this->service->anggotaTersisaUntukKetuaBaru(
                $kelompok,
                (int) $pengunduranAnggotaKelompok->id_mahasiswa
            );
        }

        return view('administrator.pengunduran-anggota.show', [
            'title' => 'Detail Pengunduran Anggota',
            'mods' => 'pengunduran_anggota',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
                ['title' => 'Pengunduran Anggota', 'url' => route('apps.pengunduran-anggota')],
                ['title' => 'Detail', 'is_active' => true],
            ],
            'pengunduran' => $pengunduranAnggotaKelompok,
            'kelompok' => $kelompok,
            'canVerifikasi' => Gate::allows('verify', $pengunduranAnggotaKelompok),
            'opsiKetuaBaru' => $opsiKetuaBaru,
        ]);
    }

    public function ajukan(
        PengunduranAnggotaStoreRequest $request,
        KelompokMagang $kelompokMagang
    ): JsonResponse|RedirectResponse {
        $this->authorize('create', PengunduranAnggotaKelompok::class);

        try {
            $mahasiswa = $this->service->resolveMahasiswa();
            $this->service->ajukan(
                $kelompokMagang,
                $mahasiswa,
                $request->validated('alasan'),
                $request->file('bukti_file')
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Pengajuan mundur dari kelompok berhasil dikirim.',
                    'redirect_url' => route('apps.pendaftaran-magang-mahasiswa.show', $kelompokMagang),
                ]);
            }

            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa.show', $kelompokMagang)
                ->with('success', 'Pengajuan mundur dari kelompok berhasil dikirim.');
        } catch (\Throwable $e) {
            return $this->fail($request, $e);
        }
    }

    public function verifikasi(
        PengunduranAnggotaVerifikasiRequest $request,
        PengunduranAnggotaKelompok $pengunduranAnggotaKelompok
    ): JsonResponse|RedirectResponse {
        $this->authorize('verify', $pengunduranAnggotaKelompok);

        try {
            $keputusan = $request->validated('keputusan');
            $message = $this->service->verifikasi(
                $pengunduranAnggotaKelompok,
                $keputusan,
                $request->validated('catatan_verifikator'),
                $request->validated('id_ketua_baru')
            );

            $redirect = route('apps.pengunduran-anggota', [
                'status' => $keputusan === 'disetujui' ? self::TAB_DISETUJUI : self::TAB_PENGAJUAN,
            ]);

            if ($request->expectsJson()) {
                return response()->json(['message' => $message, 'redirect_url' => $redirect]);
            }

            return redirect()->to($redirect)->with('success', $message);
        } catch (\Throwable $e) {
            return $this->fail($request, $e);
        }
    }

    public function unduhTemplateFrMg050(
        PengunduranAnggotaTemplateRequest $request,
        KelompokMagang $kelompokMagang
    ) {
        $this->authorize('create', PengunduranAnggotaKelompok::class);

        try {
            $mahasiswa = $this->service->resolveMahasiswa();

            return $this->service->streamFrMg050(
                $kelompokMagang,
                $mahasiswa,
                $request->validated('alasan')
            );
        } catch (\Throwable $e) {
            return $this->fail($request, $e);
        }
    }

    public function unduhBukti(PengunduranAnggotaKelompok $pengunduranAnggotaKelompok): BinaryFileResponse
    {
        $this->authorize('downloadBukti', $pengunduranAnggotaKelompok);
        $path = $this->service->buktiPath($pengunduranAnggotaKelompok);

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="'.$pengunduranAnggotaKelompok->bukti_file.'"',
        ]);
    }

    public function tandaiDibaca(
        Request $request,
        PengunduranAnggotaKelompok $pengunduranAnggotaKelompok
    ): JsonResponse|RedirectResponse {
        $this->authorize('view', $pengunduranAnggotaKelompok);

        try {
            $mahasiswa = $this->service->resolveMahasiswa();
            $this->service->markNotifikasiDibaca($pengunduranAnggotaKelompok, $mahasiswa);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Notifikasi ditandai sudah dibaca.']);
            }

            return redirect()->back()->with('success', 'Notifikasi ditandai sudah dibaca.');
        } catch (\Throwable $e) {
            return $this->fail($request, $e);
        }
    }

    private function fail(Request $request, \Throwable $e): JsonResponse|RedirectResponse
    {
        $message = $e instanceof \RuntimeException
            ? $e->getMessage()
            : 'Terjadi kesalahan. Silakan coba lagi.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return redirect()->back()->withInput()->with('error', $message);
    }
}
