<?php

namespace App\Http\Controllers\Administrator\Penilaian;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingPenilaian\BobotPenilaianRequest;
use App\Http\Requests\SettingPenilaian\KriteriaPenilaianRequest;
use App\Models\BobotPenilaian;
use App\Models\KriteriaPenilaian;
use App\Services\SettingPenilaianService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class SettingPenilaianController extends Controller
{
    public function __construct(private SettingPenilaianService $settingPenilaianService)
    {
    }

    /**
     * Update Bobot Penilaian (all at once).
     */
    public function updateBobot(BobotPenilaianRequest $request): RedirectResponse
    {
        Gate::authorize('manage', BobotPenilaian::class);

        try {
            $this->settingPenilaianService->updateBobots($request->input('persentase'));
            return redirect()->route('apps.settings')->with('success', 'Bobot penilaian berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a new Kriteria Penilaian.
     */
    public function storeKriteria(KriteriaPenilaianRequest $request): RedirectResponse
    {
        Gate::authorize('manage', KriteriaPenilaian::class);

        try {
            $this->settingPenilaianService->storeKriteria(
                $request->input('nama_kriteria'),
                $request->input('kategori')
            );
            return redirect()->route('apps.settings')->with('success', 'Kriteria penilaian berhasil ditambahkan.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Return JSON data for single Kriteria.
     * Hanya kriteria milik periode aktif yang boleh diakses.
     */
    public function showKriteria(KriteriaPenilaian $kriteriaPenilaian): JsonResponse
    {
        Gate::authorize('manage', KriteriaPenilaian::class);

        $idPeriodeAktif = $this->settingPenilaianService->getActivePeriode()?->id;
        abort_if($kriteriaPenilaian->id_periode_magang !== $idPeriodeAktif, 403, 'Kriteria bukan milik periode aktif.');

        return response()->json($kriteriaPenilaian);
    }

    /**
     * Update Kriteria Penilaian.
     * Hanya kriteria milik periode aktif yang boleh diubah.
     */
    public function updateKriteria(KriteriaPenilaianRequest $request, KriteriaPenilaian $kriteriaPenilaian): RedirectResponse
    {
        Gate::authorize('manage', KriteriaPenilaian::class);

        $idPeriodeAktif = $this->settingPenilaianService->getActivePeriode()?->id;
        abort_if($kriteriaPenilaian->id_periode_magang !== $idPeriodeAktif, 403, 'Kriteria bukan milik periode aktif.');

        try {
            $this->settingPenilaianService->updateKriteria($kriteriaPenilaian, $request->input('nama_kriteria'));
            return redirect()->route('apps.settings')->with('success', 'Kriteria penilaian berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Destroy Kriteria Penilaian.
     * Hanya kriteria milik periode aktif yang boleh dihapus.
     */
    public function destroyKriteria(KriteriaPenilaian $kriteriaPenilaian): RedirectResponse
    {
        Gate::authorize('manage', KriteriaPenilaian::class);

        $idPeriodeAktif = $this->settingPenilaianService->getActivePeriode()?->id;
        abort_if($kriteriaPenilaian->id_periode_magang !== $idPeriodeAktif, 403, 'Kriteria bukan milik periode aktif.');

        try {
            $this->settingPenilaianService->destroyKriteria($kriteriaPenilaian);
            return redirect()->route('apps.settings')->with('success', 'Kriteria penilaian berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
