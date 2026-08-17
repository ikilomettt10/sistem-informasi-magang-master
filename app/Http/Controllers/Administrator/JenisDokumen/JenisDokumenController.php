<?php

namespace App\Http\Controllers\Administrator\JenisDokumen;

use App\Http\Controllers\Controller;
use App\Http\Requests\JenisDokumen\JenisDokumenRequest;
use App\Models\JenisDokumen;
use App\Services\JenisDokumenService;

class JenisDokumenController extends Controller
{
    public function __construct(private JenisDokumenService $jenisDokumenService)
    {
    }

    public function index()
    {
        $this->authorize('viewAny', JenisDokumen::class);

        $data = [
            'title' => 'Jenis Dokumen',
            'mods' => 'jenis_dokumen',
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
                    'title' => 'Jenis Dokumen',
                    'is_active' => true,
                ],
            ],
            'data' => $this->jenisDokumenService->listForIndex(),
        ];

        return view('administrator.jenis-dokumen.index', $data);
    }

    public function store(JenisDokumenRequest $request)
    {
        $this->authorize('create', JenisDokumen::class);

        try {
            $this->jenisDokumenService->create(
                $request->only(['nama', 'jenis', 'tahap', 'tipe_dokumen', 'max_ukuran'])
            );

            return redirect()->route('apps.jenis-dokumen')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('apps.jenis-dokumen')->with('error', $e->getMessage());
        }
    }

    public function show(JenisDokumen $jenisDokumen)
    {
        $this->authorize('view', $jenisDokumen);

        return response()->json($jenisDokumen);
    }

    public function update(JenisDokumenRequest $request, JenisDokumen $jenisDokumen)
    {
        $this->authorize('update', $jenisDokumen);

        try {
            $this->jenisDokumenService->update(
                $jenisDokumen,
                $request->only(['nama', 'jenis', 'tahap', 'tipe_dokumen', 'max_ukuran'])
            );

            return redirect()->route('apps.jenis-dokumen')->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('apps.jenis-dokumen')->with('error', $e->getMessage());
        }
    }

    public function destroy(JenisDokumen $jenisDokumen)
    {
        $this->authorize('delete', $jenisDokumen);

        try {
            $this->jenisDokumenService->delete($jenisDokumen);

            return $this->successResponse('Data berhasil di hapus');
        } catch (\Exception $e) {
            return $this->exceptionResponse($e);
        }
    }
}
