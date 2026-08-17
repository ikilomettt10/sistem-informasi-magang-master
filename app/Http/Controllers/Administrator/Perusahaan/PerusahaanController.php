<?php

namespace App\Http\Controllers\Administrator\Perusahaan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Import\ImportFileRequest;
use App\Http\Requests\Perusahaan\PerusahaanRequest;
use App\Models\Perusahaan;
use App\Models\PerusahaanGaleri;
use App\Services\PerusahaanService;

class PerusahaanController extends Controller
{
    public function __construct(private PerusahaanService $perusahaanService)
    {
    }

    public function index()
    {
        $this->authorize('viewAny', Perusahaan::class);

        $data = $this->perusahaanService->listForIndex();

        return view('administrator.perusahaan.index', [
            'title' => 'Perusahaan',
            'mods' => 'perusahaan',
            'breadcrumbs' => [
                [
                    'title' => 'Dashboard',
                    'url' => route('apps.dashboard'),
                ],
                [
                    'title' => 'Master Data',
                    'is_active' => true,
                ],
                [
                    'title' => 'Perusahaan',
                    'is_active' => true,
                ],
            ],
            'perusahaan' => $data['perusahaan'],
        ]);
    }

    public function store(PerusahaanRequest $request)
    {
        $this->authorize('create', Perusahaan::class);

        try {
            $this->perusahaanService->create($request);

            return redirect()->route('apps.perusahaan')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('apps.perusahaan')->with('error', $e->getMessage());
        }
    }

    public function show(Perusahaan $perusahaan)
    {
        $this->authorize('view', $perusahaan);

        return response()->json($this->perusahaanService->show($perusahaan));
    }

    public function update(PerusahaanRequest $request, Perusahaan $perusahaan)
    {
        $this->authorize('update', $perusahaan);

        try {
            $this->perusahaanService->update($perusahaan, $request);

            return redirect()->route('apps.perusahaan')->with('success', 'Data berhasil diperbarui');
        } catch (\RuntimeException $e) {
            return redirect()->route('apps.perusahaan')->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('apps.perusahaan')->with('error', $e->getMessage());
        }
    }

    public function destroy(Perusahaan $perusahaan)
    {
        $this->authorize('delete', $perusahaan);

        try {
            $this->perusahaanService->delete($perusahaan);

            return $this->successResponse('Data berhasil di hapus');
        } catch (\Exception $e) {
            return $this->exceptionResponse($e);
        }
    }

    public function destroyGaleri(PerusahaanGaleri $galeri)
    {
        $galeri->loadMissing('perusahaan');
        $this->authorize('update', $galeri->perusahaan);

        try {
            $this->perusahaanService->destroyGaleri($galeri);

            return $this->successResponse('Foto galeri berhasil dihapus');
        } catch (\Exception $e) {
            return $this->exceptionResponse($e);
        }
    }

    public function import(ImportFileRequest $request)
    {
        $this->authorize('import', Perusahaan::class);

        try {
            $this->perusahaanService->import($request->file('file'));

            return redirect()->route('apps.perusahaan')->with('success', 'Berhasil import perusahaan');
        } catch (\Exception $e) {
            return redirect()->route('apps.perusahaan')->with('error', $e->getMessage());
        }
    }

    public function exportExcel()
    {
        $this->authorize('export', Perusahaan::class);

        return $this->perusahaanService->exportExcel();
    }
}
