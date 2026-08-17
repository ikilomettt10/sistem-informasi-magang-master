<?php

namespace App\Http\Controllers\Administrator\Logbook;

use App\Http\Controllers\Controller;
use App\Http\Requests\Logbook\LogbookRequest;
use App\Models\Logbook;
use App\Models\Mahasiswa;
use App\Services\LogbookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use RuntimeException;

class LogbookController extends Controller
{
    public function __construct(private LogbookService $logbookService)
    {
    }

    public function index()
    {
        $payload = $this->logbookService->indexPayload();

        return view($payload['view'], $payload['data']);
    }

    public function show(Logbook $logbook)
    {
        $this->authorize('view', $logbook);

        return response()->json($this->logbookService->prepareShow($logbook));
    }

    public function store(LogbookRequest $request)
    {
        $this->authorize('create', Logbook::class);

        try {
            $this->logbookService->create($request->validated(), $request->file('dokumentasi_kegiatan'));
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Logbook berhasil ditambahkan!']);
        }

        return redirect()->back()->with('success', 'Logbook berhasil ditambahkan!');
    }

    public function update(LogbookRequest $request, Logbook $logbook)
    {
        $this->authorize('update', $logbook);

        try {
            $this->logbookService->update($logbook, $request->validated(), $request->file('dokumentasi_kegiatan'));
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Logbook berhasil diupdate!');
    }

    public function validateLogbook(Request $request, Logbook $logbook)
    {
        $this->authorize('validate', $logbook);

        $message = $this->logbookService->toggleValidate($logbook);

        return redirect()->back()->with('success', $message);
    }

    public function destroy(Logbook $logbook)
    {
        $this->authorize('delete', $logbook);

        try {
            $this->logbookService->delete($logbook);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Logbook berhasil dihapus!']);
    }

    public function cetakPdf(Request $request)
    {
        $this->authorize('cetak-logbook-pdf');

        $request->validate([
            'id_mahasiswa' => 'nullable|exists:mahasiswas,id',
        ]);

        try {
            return $this->logbookService->cetakPdf($request->id_mahasiswa ? (int) $request->id_mahasiswa : null);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function approveAll(Request $request, Mahasiswa $mahasiswa)
    {
        $this->authorize('approve-all-logbook', $mahasiswa);

        $this->logbookService->approveAll($mahasiswa);

        return redirect()->back()->with('success', 'Semua logbook mahasiswa berhasil disetujui!');
    }

    public function publishLogbook(Mahasiswa $mahasiswa)
    {
        $this->authorize('approve-all-logbook', $mahasiswa);

        // Pastikan semua logbook sudah disetujui sebelum publish
        $adaPending = $mahasiswa->logbooks()
            ->whereRaw('LOWER(status_validasi) != ?', ['disetujui'])
            ->exists();

        if ($adaPending) {
            return response()->json(['message' => 'Semua logbook harus disetujui terlebih dahulu sebelum dipublikasikan.'], 422);
        }

        $this->logbookService->publishLogbook($mahasiswa);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Logbook berhasil dipublikasikan!']);
        }

        return redirect()->back()->with('success', 'Logbook berhasil dipublikasikan!');
    }

    public function unpublishLogbook(Mahasiswa $mahasiswa)
    {
        $this->authorize('approve-all-logbook', $mahasiswa);

        $this->logbookService->unpublishLogbook($mahasiswa);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Publikasi logbook berhasil dibatalkan.']);
        }

        return redirect()->back()->with('success', 'Publikasi logbook berhasil dibatalkan.');
    }

    public function exportExcel(Request $request)
    {
        Gate::authorize('export-excel');

        return $this->logbookService->exportExcel(
            $request->only(['id_program_studi', 'kelas', 'id_kelompok_magang', 'id_dosen'])
        );
    }

    public function filterDosen(Request $request)
    {
        return response()->json(
            $this->logbookService->filterDosen($request->input('id_program_studi'))
        );
    }

    public function filterKelompok(Request $request)
    {
        return response()->json(
            $this->logbookService->filterKelompok(
                $request->input('id_program_studi'),
                $request->input('id_dosen')
            )
        );
    }

    public function detailMahasiswa(Mahasiswa $mahasiswa)
    {
        abort_if(activeRole() === 'Mahasiswa', 403);
        $this->authorize('view-mahasiswa-logbook', $mahasiswa);

        return view('administrator.logbook.index', $this->logbookService->detailMahasiswaPayload($mahasiswa));
    }
}
