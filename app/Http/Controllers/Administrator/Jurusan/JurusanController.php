<?php

namespace App\Http\Controllers\Administrator\Jurusan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jurusan\JurusanRequest;
use App\Models\Jurusan;
use App\Services\JurusanService;

class JurusanController extends Controller
{
    public function __construct(private JurusanService $jurusanService)
    {
    }

    public function index()
    {
        $this->authorize('viewAny', Jurusan::class);

        $data = $this->jurusanService->listForIndex();

        return view('administrator.jurusan.index', [
            'title' => 'Jurusan',
            'mods' => 'jurusan',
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
                    'title' => 'Jurusan',
                    'is_active' => true,
                ],
            ],
            'jurusan' => $data['jurusan'],
            'dosenByJurusan' => $data['dosenByJurusan'],
        ]);
    }

    public function store(JurusanRequest $request)
    {
        $this->authorize('create', Jurusan::class);

        try {
            $this->jurusanService->create($request->only(['kode', 'nama']));

            return redirect()->route('apps.jurusan')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('apps.jurusan')->with('error', $e->getMessage());
        }
    }

    public function show(Jurusan $jurusan)
    {
        $this->authorize('view', $jurusan);

        return response()->json($this->jurusanService->toShowArray($jurusan));
    }

    public function update(JurusanRequest $request, Jurusan $jurusan)
    {
        $this->authorize('update', $jurusan);

        try {
            $this->jurusanService->update(
                $jurusan,
                $request->only(['kode', 'nama']),
                $request->integer('id_dosen_kajur') ?: null
            );

            return redirect()->route('apps.jurusan')->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('apps.jurusan')->with('error', $e->getMessage());
        }
    }

    public function destroy(Jurusan $jurusan)
    {
        $this->authorize('delete', $jurusan);

        try {
            $this->jurusanService->delete($jurusan);

            return $this->successResponse('Data berhasil di hapus');
        } catch (\Exception $e) {
            return $this->exceptionResponse($e);
        }
    }
}
