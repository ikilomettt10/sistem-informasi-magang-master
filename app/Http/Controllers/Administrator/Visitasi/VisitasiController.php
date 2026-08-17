<?php

namespace App\Http\Controllers\Administrator\Visitasi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Visitasi\VisitasiRequest;
use App\Models\Dosen;
use App\Models\Visitasi;
use App\Services\VisitasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use RuntimeException;

class VisitasiController extends Controller
{
    public function __construct(private VisitasiService $visitasiService)
    {
    }

    public function index()
    {
        $payload = $this->visitasiService->indexPayload();

        return view($payload['view'], $payload['data']);
    }

    public function exportExcel(Request $request)
    {
        Gate::authorize('export-excel');

        return $this->visitasiService->exportExcel(
            $request->only(['id_program_studi', 'status_visitasi'])
        );
    }

    public function kelompokByPerusahaan(Request $request)
    {
        return response()->json(
            $this->visitasiService->kelompokByPerusahaan((int) $request->id_perusahaan)
        );
    }

    public function store(VisitasiRequest $request)
    {
        try {
            $this->visitasiService->assign($request->validated());
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Visitasi berhasil ditugaskan.');
    }

    public function detailDosen(Dosen $dosen)
    {
        return view('administrator.visitasi.detail_dosen', $this->visitasiService->detailDosenPayload($dosen));
    }

    public function detailPerusahaan(Visitasi $visitasi)
    {
        return view(
            'administrator.visitasi.detail_perusahaan',
            $this->visitasiService->detailPerusahaanPayload($visitasi)
        );
    }

    public function show(Visitasi $visitasi)
    {
        $this->authorize('view', $visitasi);

        return response()->json($this->visitasiService->prepareShow($visitasi));
    }

    public function update(VisitasiRequest $request, Visitasi $visitasi)
    {
        $this->authorize('update', $visitasi);

        $visitasi = $this->visitasiService->update(
            $visitasi,
            $request->validated(),
            $this->normalizeDokumentasiFiles($request->file('dokumentasi_visitasi'))
        );

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Visitasi berhasil disimpan.',
                'status' => $visitasi->status_visitasi,
            ]);
        }

        return redirect()->back()->with('success', 'Visitasi berhasil diupdate.');
    }

    public function publish(Visitasi $visitasi)
    {
        $this->authorize('publish', $visitasi);

        try {
            $result = $this->visitasiService->publish($visitasi);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json($result);
    }

    public function unpublish(Visitasi $visitasi)
    {
        $this->authorize('publish', $visitasi);

        try {
            $this->visitasiService->unpublish($visitasi);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Publish berhasil dibatalkan.']);
    }

    public function publishSemua(Request $request)
    {
        $this->authorize('create', Visitasi::class);

        try {
            $count = $this->visitasiService->publishSemua();
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Berhasil mempublish {$count} penugasan."]);
    }

    public function destroy(Visitasi $visitasi)
    {
        $this->authorize('delete', $visitasi);

        try {
            $this->visitasiService->delete($visitasi);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('apps.visitasi')->with('success', 'Assignment visitasi berhasil dihapus.');
    }

    public function deleteImage(Visitasi $visitasi, int $key)
    {
        $this->authorize('update', $visitasi);

        $this->visitasiService->deleteImage($visitasi, $key);

        return response()->json(['message' => 'Foto berhasil dihapus.']);
    }

    /**
     * @param  mixed  $files
     * @return array<int, \Illuminate\Http\UploadedFile>
     */
    private function normalizeDokumentasiFiles(mixed $files): array
    {
        if ($files instanceof \Illuminate\Http\UploadedFile) {
            return [$files];
        }

        if (! is_array($files)) {
            return [];
        }

        return array_values(array_filter(
            $files,
            fn ($file) => $file instanceof \Illuminate\Http\UploadedFile
        ));
    }
}
