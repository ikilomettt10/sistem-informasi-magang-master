<?php

namespace App\Http\Controllers\Administrator\Penilaian;

use App\Models\Magang;
use RuntimeException;

class PenilaianCetakController extends PenilaianController
{
    public function cetakRekapitulasi(Magang $magang)
    {
        $this->authorize('viewPenilaian', $magang);

        try {
            return $this->penilaianService->cetakRekapitulasi($magang);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cetakPenilaianPembLap(Magang $magang)
    {
        $this->authorize('viewPenilaian', $magang);

        try {
            return $this->penilaianService->cetakPenilaianPembLap($magang);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cetakPenilaianUjian(Magang $magang)
    {
        $this->authorize('viewPenilaian', $magang);

        try {
            return $this->penilaianService->cetakPenilaianUjian($magang);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cetakPenilaianDosen(Magang $magang)
    {
        $this->authorize('viewPenilaian', $magang);

        try {
            return $this->penilaianService->cetakPenilaianDosen($magang);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
