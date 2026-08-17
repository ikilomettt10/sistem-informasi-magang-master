<?php

namespace App\Http\Controllers\Administrator\Penilaian;

use App\Http\Controllers\Controller;
use App\Models\Magang;
use App\Services\PenilaianService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PenilaianController extends Controller
{
    public function __construct(protected PenilaianService $penilaianService)
    {
    }

    public function index()
    {
        $payload = $this->penilaianService->indexPayload();

        if (isset($payload['redirect'])) {
            return redirect($payload['redirect']);
        }

        return view($payload['view'], array_merge($payload['data'], [
            'mods' => 'penilaian',
        ]));
    }

    public function exportExcel(Request $request)
    {
        Gate::authorize('export-excel');

        return $this->penilaianService->exportExcel(
            $request->only(['id_program_studi', 'kelas', 'id_kelompok_magang', 'id_dosen'])
        );
    }

    public function filterDosen(Request $request)
    {
        return response()->json(
            $this->penilaianService->filterDosen($request->input('id_program_studi'))
        );
    }

    public function filterKelompok(Request $request)
    {
        return response()->json(
            $this->penilaianService->filterKelompok(
                $request->input('id_program_studi'),
                $request->input('id_dosen')
            )
        );
    }

    public function rekapitulasiPenilaian(Magang $magang)
    {
        $this->authorize('viewPenilaian', $magang);

        return view(
            'administrator.penilaian.rekapitulasi-penilaian',
            array_merge($this->penilaianService->rekapitulasiPayload($magang), [
                'mods' => 'penilaian',
            ])
        );
    }

    public function approve(Magang $magang)
    {
        $this->authorize('approveRekapitulasi', $magang);

        $result = $this->penilaianService->approveRekapitulasi($magang, request('type', 'koormagang'));

        return redirect()->back()->with($result['flash'], $result['message']);
    }

    public function resetApproval(Magang $magang)
    {
        $this->authorize('approveRekapitulasi', $magang);

        $this->penilaianService->resetApproval($magang);

        return redirect()->back()->with('success', 'Persetujuan rekapitulasi berhasil di-reset untuk koreksi.');
    }
}
