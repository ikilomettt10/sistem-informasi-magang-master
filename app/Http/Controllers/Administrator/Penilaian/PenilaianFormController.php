<?php

namespace App\Http\Controllers\Administrator\Penilaian;

use App\Http\Requests\Penilaian\PenilaianRequest;
use App\Models\Magang;
use RuntimeException;

class PenilaianFormController extends PenilaianController
{
    public function penilaianPembLap(Magang $magang)
    {
        $this->authorize('viewPenilaian', $magang);

        return view(
            'administrator.penilaian.penilaian-pemb-lap',
            array_merge($this->penilaianService->formPembLapPayload($magang), [
                'mods' => 'penilaian',
            ])
        );
    }

    public function storePenilaianPembLap(PenilaianRequest $request, Magang $magang)
    {
        $this->authorize('inputPenilaianIndustri', $magang);

        try {
            $this->penilaianService->storePenilaianPembLap($magang, $request->nilai);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('apps.penilaian-pemb-lap', $magang->id)
            ->with('success', 'Penilaian Pemb. Lapang berhasil disimpan.');
    }

    public function penilaianUjian(Magang $magang)
    {
        $this->authorize('viewPenilaian', $magang);

        return view(
            'administrator.penilaian.penilaian-ujian',
            array_merge($this->penilaianService->formUjianPayload($magang), [
                'mods' => 'penilaian',
            ])
        );
    }

    public function storePenilaianUjian(PenilaianRequest $request, Magang $magang)
    {
        $this->authorize('inputPenilaianDosen', $magang);

        try {
            $this->penilaianService->storePenilaianUjian($magang, $request->nilai);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('apps.penilaian-ujian', $magang->id)
            ->with('success', 'Penilaian ujian berhasil disimpan.');
    }

    public function penilaianDosen(Magang $magang)
    {
        $this->authorize('viewPenilaian', $magang);

        return view(
            'administrator.penilaian.penilaian-dosen',
            array_merge($this->penilaianService->formDosenPayload($magang), [
                'mods' => 'penilaian',
            ])
        );
    }

    public function storePenilaianDosen(PenilaianRequest $request, Magang $magang)
    {
        $this->authorize('inputPenilaianDosen', $magang);

        try {
            $this->penilaianService->storePenilaianDosen($magang, $request->nilai);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('apps.penilaian-dosen', $magang->id)
            ->with('success', 'Penilaian dosen pembimbing berhasil disimpan.');
    }
}
