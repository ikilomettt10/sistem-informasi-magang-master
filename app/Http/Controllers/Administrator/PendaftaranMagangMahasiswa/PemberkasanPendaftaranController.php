<?php

namespace App\Http\Controllers\Administrator\PendaftaranMagangMahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\PendaftaranMagangMahasiswa\PendaftaranMagangMahasiswaUpdateRequest;
use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Pemberkasan;
use App\Services\KelompokMagangService;
use App\Services\PemberkasanPendaftaranService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PemberkasanPendaftaranController extends Controller
{
    public function __construct(
        private PemberkasanPendaftaranService $pemberkasanPendaftaranService,
        private KelompokMagangService $kelompokMagangService,
    ) {}

    public function update(PendaftaranMagangMahasiswaUpdateRequest $request, KelompokMagang $kelompokMagang): JsonResponse|RedirectResponse
    {
        $mahasiswa = $this->kelompokMagangService->resolveMahasiswa();

        if ($mahasiswa->id_kelompok_magang !== $kelompokMagang->id) {
            abort(403);
        }

        try {
            $this->kelompokMagangService->assertTidakAdaPembatalanAktif($kelompokMagang);

            $action = $request->input('action', 'pemberkasan');

            if ($action === 'ajukan') {
                $this->kelompokMagangService->ajukanPendaftaran($kelompokMagang, $mahasiswa);

                return redirect()
                    ->route('apps.pendaftaran-magang-mahasiswa.show', $kelompokMagang)
                    ->with('success', 'Pengajuan pendaftaran berhasil dikirim. Menunggu persetujuan Koordinator Magang.');
            }

            $dokumen = [];
            foreach ($request->allFiles() as $key => $file) {
                if (preg_match('/^dokumen_(\d+)$/', $key, $matches)) {
                    $dokumen[$matches[1]] = $file;
                }
            }

            if ($dokumen === []) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'message' => 'Pilih file terlebih dahulu sebelum menyimpan.',
                    ], 422);
                }

                return redirect()
                    ->back()
                    ->with('warning', 'Pilih file terlebih dahulu sebelum menyimpan.');
            }

            $this->pemberkasanPendaftaranService->updatePemberkasanPendaftaran($kelompokMagang, $mahasiswa, [
                'dokumen' => $dokumen,
            ]);

            if ($request->wantsJson()) {
                $jenisDokumenId = (int) array_key_first($dokumen);
                $jenisDokumen = JenisDokumen::findOrFail($jenisDokumenId);
                $mahasiswa->refresh();
                $mahasiswa->load('magang.pemberkasans');
                $pemberkasan = $mahasiswa->magang?->pemberkasans
                    ?->firstWhere(fn ($item) => (int) $item->id_jenis_dokumen === $jenisDokumenId);

                return response()->json([
                    'message' => 'Berkas berhasil ditambahkan',
                    'dokumen_id' => $jenisDokumenId,
                    'file_name' => $dokumen[$jenisDokumenId]->getClientOriginalName(),
                    'view_url' => route('apps.pendaftaran-magang-mahasiswa.lihat-dokumen', [$kelompokMagang, $mahasiswa, $jenisDokumen]),
                    'status_verifikasi' => $pemberkasan?->status_verifikasi ?? Pemberkasan::VERIFIKASI_BELUM,
                    'catatan' => $pemberkasan?->catatan,
                    'progress' => $this->pemberkasanPendaftaranService->getMemberPemberkasanPendaftaranProgress($mahasiswa),
                ]);
            }

            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa.show', $kelompokMagang)
                ->with('pemberkasan_success', 'Berkas berhasil ditambahkan');
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                ], 422);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function ajukanPemberkasan(Request $request, KelompokMagang $kelompokMagang): JsonResponse|RedirectResponse
    {
        $mahasiswa = $this->kelompokMagangService->resolveMahasiswa();

        if ($mahasiswa->id_kelompok_magang !== $kelompokMagang->id) {
            abort(403);
        }

        try {
            $this->kelompokMagangService->assertTidakAdaPembatalanAktif($kelompokMagang);

            if ($this->pemberkasanPendaftaranService->canAjukanKelengkapanPemberkasanTahap2($kelompokMagang, $mahasiswa)) {
                $this->pemberkasanPendaftaranService->ajukanKelengkapanPemberkasanTahap2($kelompokMagang, $mahasiswa);
                $message = 'Pemberkasan tahap kedua berhasil diajukan ke Koordinator Magang.';
            } else {
                $this->pemberkasanPendaftaranService->ajukanKelengkapanPemberkasan($kelompokMagang, $mahasiswa);
                $message = 'Kelengkapan pemberkasan berhasil diajukan ke Koordinator Magang.';
            }

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => $message,
                ]);
            }

            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa.show', $kelompokMagang)
                ->with('success', $message);
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                ], 422);
            }

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}
