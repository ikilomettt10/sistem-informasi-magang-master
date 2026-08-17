<?php

namespace App\Http\Controllers\Administrator\Pemberkasan;

use App\Http\Controllers\Controller;
use App\Models\KelompokMagang;
use App\Services\PemberkasanMonitoringService;
use Illuminate\Http\Request;

class PemberkasanMonitoringController extends Controller
{
    public function __construct(private PemberkasanMonitoringService $pemberkasanMonitoringService)
    {
    }

    public function index(Request $request)
    {
        $data = $this->pemberkasanMonitoringService->listForIndex([
            'periode' => $request->periode,
            'status' => $request->status,
            'program_studi' => $request->program_studi,
        ]);

        return view('administrator.pemberkasan-monitoring.index', [
            'title' => 'Pemberkasan',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Pemberkasan', 'is_active' => true],
            ],
            'kelompokList' => $data['kelompokList'],
            'periodeOptions' => $data['periodeOptions'],
            'prodiOptions' => $data['prodiOptions'],
            'isKoordinatorProdi' => $data['isKoordinatorProdi'],
        ]);
    }

    public function show(KelompokMagang $kelompokMagang)
    {
        $data = $this->pemberkasanMonitoringService->detailForShow($kelompokMagang);

        return view('administrator.pemberkasan-monitoring.detail', [
            'title' => 'Pemberkasan - '.($data['kelompok']->nama_kelompok ?? 'Kelompok'),
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Pemberkasan', 'url' => route('apps.pemberkasan-monitoring')],
                ['title' => $data['kelompok']->nama_kelompok ?? 'Detail', 'is_active' => true],
            ],
            'kelompok' => $data['kelompok'],
            'anggotaSections' => $data['anggotaSections'],
        ]);
    }
}
