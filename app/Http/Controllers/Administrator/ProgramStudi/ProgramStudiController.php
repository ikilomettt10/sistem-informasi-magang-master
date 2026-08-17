<?php

namespace App\Http\Controllers\Administrator\ProgramStudi;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProgramStudi\ProgramStudiRequest;
use App\Models\ProgramStudi;
use App\Services\ProgramStudiService;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function __construct(private ProgramStudiService $programStudiService)
    {
    }

    public function index()
    {
        $this->authorize('viewAny', ProgramStudi::class);

        $data = $this->programStudiService->listForIndex();

        return view('administrator.program-studi.index', [
            'title' => 'Program Studi',
            'mods' => 'program_studi',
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
                    'title' => 'Program Studi',
                    'is_active' => true,
                ],
            ],
            'programStudi' => $data['programStudi'],
            'jurusan' => $data['jurusan'],
            'dosenOptionsUrl' => route('apps.program-studi.dosen-options'),
        ]);
    }

    public function dosenOptions(Request $request)
    {
        $this->authorize('viewAny', ProgramStudi::class);

        $jurusanId = (int) $request->query('jurusan_id');

        return response()->json([
            'data' => $this->programStudiService->dosenOptions($jurusanId ?: null),
        ]);
    }

    public function store(ProgramStudiRequest $request)
    {
        $this->authorize('create', ProgramStudi::class);

        try {
            $this->programStudiService->create(
                $request->only(['kode', 'nama', 'display', 'jurusan_id']),
                $request->integer('id_dosen_koorprodi') ?: null
            );

            return redirect()->route('apps.program-studi')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('apps.program-studi')->with('error', $e->getMessage());
        }
    }

    public function show(ProgramStudi $programStudi)
    {
        $this->authorize('view', $programStudi);

        return response()->json($this->programStudiService->toShowArray($programStudi));
    }

    public function update(ProgramStudiRequest $request, ProgramStudi $programStudi)
    {
        $this->authorize('update', $programStudi);

        try {
            $this->programStudiService->update(
                $programStudi,
                $request->only(['kode', 'nama', 'display', 'jurusan_id']),
                $request->integer('id_dosen_koorprodi') ?: null
            );

            return redirect()->route('apps.program-studi')->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('apps.program-studi')->with('error', $e->getMessage());
        }
    }

    public function destroy(ProgramStudi $programStudi)
    {
        $this->authorize('delete', $programStudi);

        try {
            $this->programStudiService->delete($programStudi);

            return $this->successResponse('Data berhasil di hapus');
        } catch (\Exception $e) {
            return $this->exceptionResponse($e);
        }
    }
}
