<?php

namespace App\Http\Controllers\Administrator\JadwalUjian;

use App\Http\Controllers\Controller;
use App\Http\Requests\UjianMagang\StoreUjianRequest;
use App\Models\UjianMagang;
use App\Services\UjianMagangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use RuntimeException;

/**
 * UI “Jadwal Ujian” — pintu HTTP di atas domain {@see \App\Models\UjianMagang}
 * dan {@see \App\Services\UjianMagangService}.
 *
 * Tidak diganti namanya ke UjianMagangController (Phase 3 opsional B) agar route/
 * view/mod tetap stabil. Lihat docs/NAMING.md.
 */
class JadwalUjianController extends Controller
{
    public function __construct(private UjianMagangService $ujianMagangService)
    {
    }

    public function index()
    {
        $payload = $this->ujianMagangService->indexPayload();

        return view($payload['view'], $payload['data']);
    }

    public function exportExcel(Request $request)
    {
        Gate::authorize('export-excel');

        return $this->ujianMagangService->exportExcel(
            $request->only(['id_program_studi', 'id_dosen', 'status'])
        );
    }

    public function filterDosen(Request $request)
    {
        return response()->json(
            $this->ujianMagangService->filterDosen($request->input('id_program_studi'))
        );
    }

    public function show(UjianMagang $ujianMagang)
    {
        $this->authorize('view', $ujianMagang);

        return view('administrator.jadwal-ujian.detail-ujian', $this->ujianMagangService->detailPayload($ujianMagang));
    }

    public function apiShow(UjianMagang $ujianMagang)
    {
        $this->authorize('view', $ujianMagang);

        return response()->json($this->ujianMagangService->prepareApiShow($ujianMagang));
    }

    public function store(StoreUjianRequest $request)
    {
        $this->authorize('create', UjianMagang::class);

        try {
            $this->ujianMagangService->storePengajuan($request->judul_laporan_magang, $request->dokumen_laporan);
        } catch (RuntimeException $e) {
            $status = str_contains($e->getMessage(), 'tidak ditemukan') ? 404 : 422;

            return response()->json(['message' => $e->getMessage()], $status);
        }

        return response()->json(['message' => 'Pengajuan jadwal ujian berhasil ditambahkan!']);
    }

    public function update(Request $request, UjianMagang $ujianMagang)
    {
        $this->authorize('update', $ujianMagang);

        try {
            if ($ujianMagang->status !== 'diajukan') {
                throw new RuntimeException('Hanya pengajuan dengan status "diajukan" yang dapat diupdate.');
            }

            $request->validate([
                'judul_laporan_magang' => 'required|string|min:5',
                'dokumen_laporan' => [
                    'nullable',
                    'url',
                    'max:500',
                    function ($attribute, $value, $fail) {
                        if (! $value) {
                            return;
                        }
                        $allowedDomains = ['drive.google.com', 'docs.google.com', 'sheets.google.com', 'forms.google.com', 'onedrive.live.com', 'sharepoint.com'];
                        $host = parse_url($value, PHP_URL_HOST) ?? '';
                        $isAllowed = collect($allowedDomains)->some(fn ($domain) => str_contains($host, $domain));
                        if (! $isAllowed) {
                            $fail('Link dokumen hanya boleh dari Google Drive, Google Docs, atau OneDrive.');
                        }
                    },
                ],
            ]);

            $this->ujianMagangService->updatePengajuan($ujianMagang, [
                'judul_laporan_magang' => $request->judul_laporan_magang,
                'dokumen_laporan' => $request->filled('dokumen_laporan') ? $request->dokumen_laporan : null,
            ]);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Pengajuan jadwal ujian berhasil diupdate!']);
    }

    public function destroy(UjianMagang $ujianMagang)
    {
        $this->authorize('delete', $ujianMagang);

        try {
            $this->ujianMagangService->deletePengajuan($ujianMagang);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Pengajuan jadwal ujian berhasil dihapus!']);
    }

    public function validateUjian(Request $request, UjianMagang $ujianMagang)
    {
        $this->authorize('validate', $ujianMagang);

        $request->validate([
            'tanggal_ujian' => 'required|date',
            'tempat_ujian' => 'required|string|max:255',
            'catatan_dosen' => 'nullable|string',
        ]);

        try {
            $this->ujianMagangService->validateUjian($ujianMagang, $request->only(['tanggal_ujian', 'tempat_ujian', 'catatan_dosen']));
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Jadwal ujian berhasil divalidasi dan dijadwalkan!']);
    }

    public function cetakPdf(UjianMagang $ujianMagang)
    {
        $this->authorize('view', $ujianMagang);

        try {
            return $this->ujianMagangService->cetakPdf($ujianMagang);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cancel(UjianMagang $ujianMagang)
    {
        $this->authorize('delete', $ujianMagang);

        $this->ujianMagangService->cancel($ujianMagang);

        return redirect()->back()->with('success', 'Pengajuan jadwal ujian berhasil dibatalkan!');
    }

    public function reject(UjianMagang $ujianMagang)
    {
        $this->authorize('reject', $ujianMagang);

        try {
            $this->ujianMagangService->reject($ujianMagang);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return redirect()->back()->with('success', 'Pengajuan jadwal ujian berhasil ditolak!');
    }

    public function markAsRevisi(Request $request, UjianMagang $ujianMagang)
    {
        $this->authorize('validate', $ujianMagang);

        try {
            $this->ujianMagangService->markAsRevisi($ujianMagang);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Ujian berhasil dimulai proses revisi!',
            'redirect_url' => route('apps.jadwal-ujian.revisi', $ujianMagang->id),
        ]);
    }

    public function cetakSuratRevisi(UjianMagang $ujianMagang)
    {
        $this->authorize('view', $ujianMagang);

        try {
            return $this->ujianMagangService->cetakSuratRevisi($ujianMagang);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cetakBeritaAcara(UjianMagang $ujianMagang)
    {
        $this->authorize('view', $ujianMagang);

        try {
            return $this->ujianMagangService->cetakBeritaAcara($ujianMagang);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function updateSchedule(Request $request, UjianMagang $ujianMagang)
    {
        $this->authorize('updateSchedule', $ujianMagang);

        $request->validate([
            'tanggal_ujian' => 'required|date',
            'tempat_ujian' => 'required|string|max:255',
            'catatan_dosen' => 'nullable|string',
        ]);

        try {
            $this->ujianMagangService->updateSchedule($ujianMagang, $request->only(['tanggal_ujian', 'tempat_ujian', 'catatan_dosen']));
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Jadwal ujian berhasil diperbarui!']);
    }

    public function approveKoordinator(UjianMagang $ujianMagang)
    {
        // Gate role di controller (sebelum try) agar 403 tidak tertangkap sebagai RuntimeException → 422
        abort_unless(
            in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']),
            403,
            'Hanya Koordinator Magang yang dapat menyetujui.'
        );

        try {
            $this->ujianMagangService->approveKoordinator($ujianMagang);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Surat permohonan ujian berhasil disetujui oleh Koordinator Magang!']);
    }

    public function approveAll(Request $request, int|string $idMagang)
    {
        // Hanya Koordinator Magang dan Super Admin yang bisa approve semua
        abort_unless(
            in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']),
            403,
            'Anda tidak memiliki akses untuk menyetujui semua pengajuan ujian.'
        );

        $this->ujianMagangService->approveAll($idMagang);

        return redirect()->back()->with('success', 'Semua pengajuan ujian untuk mahasiswa ini berhasil dijadwalkan!');
    }
}
