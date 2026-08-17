<?php

namespace App\Http\Controllers\Administrator\PeriodeMagang;

use App\Http\Controllers\Controller;
use App\Http\Requests\PeriodeMagang\PeriodeMagangChangeRequest;
use App\Http\Requests\PeriodeMagang\PeriodeMagangRequest;
use App\Models\PeriodeMagang;
use App\Services\PeriodeMagangService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PeriodeMagangController extends Controller
{
    public function __construct(private PeriodeMagangService $periodeMagangService)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', PeriodeMagang::class);

        $filters = [
            'semester' => $request->query('semester', 'semua'),
            'tahun_akademik' => $request->query('tahun_akademik', 'semua'),
            'status' => $request->query('status', 'semua'),
            'jurusan' => $request->query('jurusan', 'semua'),
        ];

        $data = $this->periodeMagangService->listForIndex($filters);

        return view('administrator.periode-magang.index', [
            'title' => 'Periode Magang',
            'mods' => 'periode_magang',
            'breadcrumbs' => [
                [
                    'title' => 'Dashboard',
                    'url' => route('apps.dashboard'),
                ],
                [
                    'title' => 'Periode Magang',
                    'is_active' => true,
                ],
            ],
            'jurusan' => $data['jurusan'],
            'periode' => $data['periode'],
            'tahunOptions' => $data['tahunOptions'],
            'filterSemester' => $filters['semester'],
            'filterTahun' => $filters['tahun_akademik'],
            'filterStatus' => $filters['status'],
            'filterJurusan' => $filters['jurusan'],
            'canCreate' => isActiveRole('Super_Admin'),
            'canToggleStatus' => isActiveRole('Super_Admin'),
            'canEditSemesterTahun' => isActiveRole('Super_Admin'),
        ]);
    }

    public function store(PeriodeMagangRequest $request)
    {
        $this->authorize('create', PeriodeMagang::class);

        try {
            $this->periodeMagangService->createForAllJurusan($request->validated());

            return redirect()->route('apps.periode-magang')->with('success', 'Data berhasil ditambahkan ke semua jurusan');
        } catch (ValidationException $e) {
            return redirect()->route('apps.periode-magang')->with('error', collect($e->errors())->flatten()->first());
        } catch (\Exception $e) {
            return redirect()->route('apps.periode-magang')->with('error', $e->getMessage());
        }
    }

    public function show(PeriodeMagang $periodeMagang)
    {
        $this->authorize('view', $periodeMagang);

        return response()->json($this->periodeMagangService->toShowArray($periodeMagang));
    }

    public function update(PeriodeMagangRequest $request, PeriodeMagang $periodeMagang)
    {
        $this->authorize('update', $periodeMagang);

        try {
            $scheduleOnly = isActiveRole('Koordinator_Magang') && ! isActiveRole('Super_Admin');
            $this->periodeMagangService->update($periodeMagang, $request->validated(), $scheduleOnly);

            $message = $scheduleOnly
                ? 'Jadwal periode berhasil diperbarui'
                : 'Data berhasil diperbarui';

            return redirect()->route('apps.periode-magang')->with('success', $message);
        } catch (ValidationException $e) {
            return redirect()->route('apps.periode-magang')->with('error', collect($e->errors())->flatten()->first());
        } catch (\Exception $e) {
            return redirect()->route('apps.periode-magang')->with('error', $e->getMessage());
        }
    }

    public function destroy(PeriodeMagang $periodeMagang)
    {
        $this->authorize('delete', $periodeMagang);

        try {
            $this->periodeMagangService->delete($periodeMagang);

            return $this->successResponse('Data berhasil di hapus');
        } catch (ValidationException $e) {
            return $this->errorResponse(400, collect($e->errors())->flatten()->first());
        } catch (\Exception $e) {
            return $this->exceptionResponse($e);
        }
    }

    public function change(PeriodeMagang $periodeMagang, PeriodeMagangChangeRequest $request)
    {
        $this->authorize('changeStatus', $periodeMagang);

        try {
            $this->periodeMagangService->changeStatus($periodeMagang, (int) $request->is);

            $message = (int) $request->is === 1
                ? 'Periode berhasil diaktifkan. Kuota perusahaan direset; data periode lama tetap di periodenya.'
                : 'Data berhasil diubah';

            return $this->successResponse($message);
        } catch (ValidationException $e) {
            return $this->errorResponse(400, collect($e->errors())->flatten()->first());
        } catch (\Exception $e) {
            return $this->exceptionResponse($e);
        }
    }
}
