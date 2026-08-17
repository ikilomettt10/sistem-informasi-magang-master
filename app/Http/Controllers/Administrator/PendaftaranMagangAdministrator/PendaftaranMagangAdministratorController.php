<?php

namespace App\Http\Controllers\Administrator\PendaftaranMagangAdministrator;

use App\Http\Controllers\Controller;
use App\Http\Requests\PendaftaranMagangAdministrator\PendaftaranMagangAdministratorPlottingDosenRequest;
use App\Http\Requests\PendaftaranMagangAdministrator\PendaftaranMagangAdministratorRentangRequest;
use App\Http\Requests\PendaftaranMagangAdministrator\PendaftaranMagangAdministratorSimpanVerifikasiRequest;
use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Services\KelompokMagangService;
use App\Services\PendaftaranMagangAdministratorService;
use App\Services\PendaftaranMagangViewBuilder;
use App\Services\PemberkasanPendaftaranService;
use App\Services\PlottingDospemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PendaftaranMagangAdministratorController extends Controller
{
    public const STATUS_MENUNGGU_PERSETUJUAN = KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN;

    public const TAB_PEMBERKASAN_TAHAP_1 = PendaftaranMagangAdministratorService::TAB_PEMBERKASAN_TAHAP_1;

    public const TAB_PEMBERKASAN_TAHAP_2 = PendaftaranMagangAdministratorService::TAB_PEMBERKASAN_TAHAP_2;

    public const TAB_DISETUJUI_LENGKAP = PendaftaranMagangAdministratorService::TAB_DISETUJUI_LENGKAP;

    public function __construct(
        private PendaftaranMagangAdministratorService $administratorService,
        private PendaftaranMagangViewBuilder $viewBuilder,
        private PemberkasanPendaftaranService $pemberkasanPendaftaranService,
        private PlottingDospemService $plottingDospemService,
    ) {}

    public function index(Request $request)
    {
        $this->pemberkasanPendaftaranService->releaseExpiredSlots();

        $data = $this->administratorService->listForIndex([
            'status' => $request->query('status'),
            'program_studi' => $request->query('program_studi', 'semua'),
            'periode' => $request->query('periode', 'semua'),
        ]);

        if ($data['legacyRedirect'] !== null) {
            return redirect()->route('apps.pendaftaran-magang-administrator', array_filter([
                'status' => $data['legacyRedirect'],
                'program_studi' => $data['filterProdi'] !== 'semua' ? $data['filterProdi'] : null,
                'periode' => $data['filterPeriode'] !== 'semua' ? $data['filterPeriode'] : null,
            ]));
        }

        return view('administrator.pendaftaran-magang-administrator.index', [
            'title' => 'Pendaftaran Magang',
            'mods' => 'pendaftaran_magang_administrator',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
                ['title' => 'Pendaftaran Magang', 'is_active' => true],
            ],
            'pendaftaranList' => $data['pendaftaranList'],
            'status' => $data['status'],
            'filterProdi' => $data['filterProdi'],
            'filterPeriode' => $data['filterPeriode'],
            'prodi' => $data['prodi'],
            'periode' => $data['periode'],
            'magangTabs' => PendaftaranMagangAdministratorService::magangTabs(),
            'tabCounts' => $this->administratorService->countActionableTabs(
                isActiveRole('Koordinator_Magang') ? resolveUserJurusanId() : null
            ),
            'maxAnggotaKelompok' => KelompokMagangService::MAX_ANGGOTA_KELOMPOK,
            'statusMenungguPersetujuan' => self::STATUS_MENUNGGU_PERSETUJUAN,
        ]);
    }

    public function show(KelompokMagang $kelompokMagang)
    {
        $this->pemberkasanPendaftaranService->releaseExpiredSlots();

        if (! in_array($kelompokMagang->status, ['pengajuan', 'berjalan'], true)) {
            abort(404);
        }

        $this->administratorService->ensureCanViewKelompok($kelompokMagang);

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

        if (! $mahasiswa) {
            abort(404);
        }

        $mahasiswa->loadMissing(['magang.pemberkasans']);

        $isKoordinatorReview = getInfoLogin()->can('acc-pendaftaran-magang-mahasiswa')
            && $kelompokMagang->status_pendaftaran_magang === self::STATUS_MENUNGGU_PERSETUJUAN;

        return view('administrator.pendaftaran-magang-administrator.show', $this->viewBuilder->build(
            perusahaan: $kelompokMagang->perusahaan,
            mahasiswa: $mahasiswa,
            kelompok: $kelompokMagang,
            title: 'Detail Pendaftaran Magang',
            activeBreadcrumb: 'Detail Pendaftaran Magang',
            isKoordinatorReview: $isKoordinatorReview,
            isMagangMonitoring: true,
        ));
    }

    public function embedDokumen(KelompokMagang $kelompokMagang, Mahasiswa $mahasiswa, JenisDokumen $jenisDokumen)
    {
        if (! in_array($kelompokMagang->status, ['pengajuan', 'berjalan'], true)) {
            abort(404);
        }

        $this->administratorService->ensureCanViewKelompok($kelompokMagang);

        if ((int) $mahasiswa->id_kelompok_magang !== (int) $kelompokMagang->id) {
            abort(404);
        }

        return response()->view('administrator.pendaftaran-magang-administrator.embed-dokumen', [
            'fileUrl' => route('apps.pendaftaran-magang-mahasiswa.lihat-dokumen', [$kelompokMagang, $mahasiswa, $jenisDokumen]),
        ]);
    }

    public function simpanVerifikasiPemberkasan(
        PendaftaranMagangAdministratorSimpanVerifikasiRequest $request,
        KelompokMagang $kelompokMagang,
    ): JsonResponse|RedirectResponse {
        if (! in_array($kelompokMagang->status, ['pengajuan', 'berjalan'], true)) {
            abort(404);
        }

        $this->administratorService->ensureCanViewKelompok($kelompokMagang);

        try {
            $this->pemberkasanPendaftaranService->processSimpanVerifikasiPemberkasan(
                $kelompokMagang,
                $request->validated('dokumen')
            );

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Verifikasi pemberkasan berhasil disimpan.',
                ]);
            }

            return redirect()
                ->route('apps.pendaftaran-magang-administrator.show', $kelompokMagang)
                ->with('success', 'Verifikasi pemberkasan berhasil disimpan.');
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => $this->safeErrorMessage($e),
                ], 422);
            }

            return redirect()
                ->back()
                ->with('error', $this->safeErrorMessage($e));
        }
    }

    public function verifikasiSemuaBerkas(KelompokMagang $kelompokMagang): JsonResponse
    {
        if (! in_array($kelompokMagang->status, ['pengajuan', 'berjalan'], true)) {
            abort(404);
        }

        $this->administratorService->ensureCanViewKelompok($kelompokMagang);

        try {
            $count = $this->pemberkasanPendaftaranService->verifikasiSemuaBerkas($kelompokMagang);

            return response()->json([
                'message' => "Berhasil memverifikasi {$count} berkas.",
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $this->safeErrorMessage($e),
            ], 422);
        }
    }

    public function simpanTahap1(KelompokMagang $kelompokMagang): RedirectResponse
    {
        abort_unless(getInfoLogin()?->can('acc-pendaftaran-magang-mahasiswa'), 403);

        if ($kelompokMagang->status !== 'pengajuan') {
            abort(404);
        }

        $this->administratorService->ensureCanViewKelompok($kelompokMagang);

        try {
            $result = $this->administratorService->simpanTahap1($kelompokMagang);

            return redirect()
                ->route('apps.pendaftaran-magang-administrator', [
                    'status' => $result['status'],
                ])
                ->with($result['flash_key'], $result['message']);
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', $this->safeErrorMessage($e));
        }
    }

    public function simpanTahap2(KelompokMagang $kelompokMagang): RedirectResponse
    {
        abort_unless(getInfoLogin()?->can('acc-pendaftaran-magang-mahasiswa'), 403);

        if (! in_array($kelompokMagang->status, ['pengajuan', 'berjalan'], true)) {
            abort(404);
        }

        $this->administratorService->ensureCanViewKelompok($kelompokMagang);

        try {
            $result = $this->administratorService->simpanTahap2($kelompokMagang);

            return redirect()
                ->route('apps.pendaftaran-magang-administrator', [
                    'status' => $result['status'],
                ])
                ->with($result['flash_key'], $result['message']);
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', $this->safeErrorMessage($e));
        }
    }

    public function simpanRentangMagang(
        PendaftaranMagangAdministratorRentangRequest $request,
        KelompokMagang $kelompokMagang
    ): JsonResponse|RedirectResponse {
        if ($kelompokMagang->status !== 'pengajuan') {
            abort(404);
        }

        $this->administratorService->ensureCanViewKelompok($kelompokMagang);

        try {
            $this->administratorService->simpanRentangMagang(
                $kelompokMagang,
                $request->mulai_magang,
                $request->akhir_magang,
            );

            $kelompokMagang->refresh();

            $payload = [
                'message' => 'Rentang magang berhasil disimpan.',
                'mulai_magang' => $kelompokMagang->mulai_magang?->format('Y-m-d'),
                'mulai_magang_label' => $kelompokMagang->mulai_magang?->format('d M Y'),
                'akhir_magang' => $kelompokMagang->akhir_magang?->format('Y-m-d'),
                'akhir_magang_label' => $kelompokMagang->akhir_magang?->format('d M Y'),
                'rentang_magang' => $kelompokMagang->mulai_magang && $kelompokMagang->akhir_magang
                    ? $kelompokMagang->mulai_magang->format('d M Y').' — '.$kelompokMagang->akhir_magang->format('d M Y')
                    : '-',
            ];

            if ($request->expectsJson()) {
                return response()->json($payload);
            }

            return redirect()
                ->route('apps.pendaftaran-magang-administrator.show', $kelompokMagang)
                ->with('success', $payload['message']);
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

    public function plottingDosen(
        PendaftaranMagangAdministratorPlottingDosenRequest $request,
        KelompokMagang $kelompokMagang
    ): JsonResponse|RedirectResponse {
        if ($kelompokMagang->status !== 'pengajuan') {
            abort(404);
        }

        $this->administratorService->ensureCanViewKelompok($kelompokMagang);

        try {
            $this->plottingDospemService->processPlottingDosenPembimbing(
                $kelompokMagang,
                (int) $request->validated('id_dosen')
            );

            $kelompokMagang->load('dosen');

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Dosen pembimbing berhasil ditetapkan.',
                    'dosen' => $kelompokMagang->dosen?->nama_dosen,
                    'redirect_url' => route('apps.pendaftaran-magang-administrator', [
                        'status' => self::TAB_DISETUJUI_LENGKAP,
                    ]),
                ]);
            }

            return redirect()
                ->route('apps.pendaftaran-magang-administrator', ['status' => self::TAB_DISETUJUI_LENGKAP])
                ->with('success', 'Dosen pembimbing berhasil ditetapkan.');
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
}
