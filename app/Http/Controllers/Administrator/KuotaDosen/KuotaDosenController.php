<?php

namespace App\Http\Controllers\Administrator\KuotaDosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\KuotaDosen\KuotaDosenRequest;
use App\Models\KuotaDosen;
use App\Services\KuotaDosenService;
use Illuminate\Http\Request;

class KuotaDosenController extends Controller
{
    public function __construct(private KuotaDosenService $kuotaDosenService)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', KuotaDosen::class);

        $data = $this->kuotaDosenService->listForIndex();

        return view('administrator.kuota-dosen.index', [
            'title' => 'Kuota Dosen',
            'mods' => 'kuota_dosen',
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
                    'title' => 'Kuota Dosen',
                    'is_active' => true,
                ],
            ],
            'data' => $data['data'],
            'periode' => $data['periode'],
        ]);
    }

    public function show(KuotaDosen $kuotaDosen)
    {
        $this->authorize('view', $kuotaDosen);

        return response()->json($this->kuotaDosenService->toShowArray($kuotaDosen));
    }

    public function update(KuotaDosenRequest $request, KuotaDosen $kuotaDosen)
    {
        $this->authorize('update', $kuotaDosen);

        try {
            $this->kuotaDosenService->update($kuotaDosen, (int) $request->jumlah_kuota);

            return redirect()->route('apps.kuota-dosen')->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('apps.kuota-dosen')->with('error', $e->getMessage());
        }
    }

    public function createAll(KuotaDosenRequest $request)
    {
        $this->authorize('createAll', KuotaDosen::class);

        try {
            $result = $this->kuotaDosenService->createAll((int) $request->jumlah_kuota);

            return redirect()->route('apps.kuota-dosen')->with('success', $result['message']);
        } catch (\RuntimeException $e) {
            return redirect()->route('apps.kuota-dosen')->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('apps.kuota-dosen')->with('error', $e->getMessage());
        }
    }
}
