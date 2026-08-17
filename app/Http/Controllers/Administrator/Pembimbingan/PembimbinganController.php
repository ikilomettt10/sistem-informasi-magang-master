<?php

namespace App\Http\Controllers\Administrator\Pembimbingan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembimbingan\PembimbinganRequest;
use App\Models\Mahasiswa;
use App\Models\Pembimbingan;
use App\Services\PembimbinganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use RuntimeException;

class PembimbinganController extends Controller
{
    public function __construct(private PembimbinganService $pembimbinganService)
    {
    }

    public function index()
    {
        $payload = $this->pembimbinganService->indexPayload();

        return view($payload['view'], $payload['data']);
    }

    public function show(Pembimbingan $pembimbingan)
    {
        $pembimbingan->loadMissing(['mahasiswa.kelompokMagang', 'mahasiswa.programStudi']);
        $this->authorize('view', $pembimbingan);

        return response()->json($this->pembimbinganService->prepareShow($pembimbingan));
    }

    public function store(PembimbinganRequest $request)
    {
        $this->authorize('create', Pembimbingan::class);

        try {
            $this->pembimbinganService->create($request->validated(), $request->file('dokumentasi'));
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Pembimbingan berhasil ditambahkan!']);
        }

        return redirect()->back()->with('success', 'Pembimbingan berhasil ditambahkan!');
    }

    public function update(PembimbinganRequest $request, Pembimbingan $pembimbingan)
    {
        $this->authorize('update', $pembimbingan);

        try {
            $this->pembimbinganService->update($pembimbingan, $request->validated(), $request->file('dokumentasi'));
        } catch (RuntimeException $e) {
            if (request()->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Pembimbingan berhasil diupdate!']);
        }

        return redirect()->back()->with('success', 'Pembimbingan berhasil diupdate!');
    }

    public function validatePembimbingan(Request $request, Pembimbingan $pembimbingan)
    {
        $pembimbingan->loadMissing(['mahasiswa.kelompokMagang', 'mahasiswa.programStudi']);
        $this->authorize('validate', $pembimbingan);

        $request->validate([
            'catatan_dosen' => 'nullable|string|max:1000',
        ]);

        $result = $this->pembimbinganService->toggleValidate($pembimbingan, $request->input('catatan_dosen'));

        return response()->json([
            'message' => $result['message'],
            'status_validasi' => $result['status_validasi'],
            'catatan_dosen' => $result['catatan_dosen'],
        ]);
    }

    public function destroy(Pembimbingan $pembimbingan)
    {
        $this->authorize('delete', $pembimbingan);

        try {
            $this->pembimbinganService->delete($pembimbingan);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Pembimbingan berhasil dihapus!']);
    }

    public function cetakPdf(Request $request)
    {
        $this->authorize('cetak-pembimbingan-pdf');

        $request->validate([
            'id_mahasiswa' => 'nullable|exists:mahasiswas,id',
        ]);

        try {
            return $this->pembimbinganService->cetakPdf($request->id_mahasiswa ? (int) $request->id_mahasiswa : null);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function approveAll(Request $request, Mahasiswa $mahasiswa)
    {
        $this->authorize('approve-all-pembimbingan', $mahasiswa);

        $this->pembimbinganService->approveAll($mahasiswa);

        return redirect()->back()->with('success', 'Semua pembimbingan mahasiswa berhasil disetujui!');
    }

    public function publishPembimbingan(Mahasiswa $mahasiswa)
    {
        $this->authorize('approve-all-pembimbingan', $mahasiswa);

        $adaPending = $mahasiswa->pembimbingans()
            ->whereRaw('LOWER(status_validasi) != ?', ['disetujui'])
            ->exists();

        if ($adaPending) {
            return response()->json(['message' => 'Semua pembimbingan harus disetujui terlebih dahulu sebelum dipublikasikan.'], 422);
        }

        $this->pembimbinganService->publishPembimbingan($mahasiswa);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Pembimbingan berhasil dipublikasikan!']);
        }

        return redirect()->back()->with('success', 'Pembimbingan berhasil dipublikasikan!');
    }

    public function unpublishPembimbingan(Mahasiswa $mahasiswa)
    {
        $this->authorize('approve-all-pembimbingan', $mahasiswa);

        $this->pembimbinganService->unpublishPembimbingan($mahasiswa);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Publikasi pembimbingan berhasil dibatalkan.']);
        }

        return redirect()->back()->with('success', 'Publikasi pembimbingan berhasil dibatalkan.');
    }

    public function exportExcel(Request $request)
    {
        Gate::authorize('export-excel');

        return $this->pembimbinganService->exportExcel(
            $request->only(['id_program_studi', 'kelas', 'id_kelompok_magang', 'id_dosen'])
        );
    }

    public function filterDosen(Request $request)
    {
        return response()->json(
            $this->pembimbinganService->filterDosen($request->input('id_program_studi'))
        );
    }

    public function filterKelompok(Request $request)
    {
        return response()->json(
            $this->pembimbinganService->filterKelompok(
                $request->input('id_program_studi'),
                $request->input('id_dosen')
            )
        );
    }

    public function detailMahasiswa(Mahasiswa $mahasiswa)
    {
        abort_if(activeRole() === 'Mahasiswa', 403);
        $this->authorize('view-mahasiswa-pembimbingan', $mahasiswa);

        return view('administrator.pembimbingan.index', $this->pembimbinganService->detailMahasiswaPayload($mahasiswa));
    }
}
