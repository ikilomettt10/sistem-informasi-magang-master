<?php

namespace App\Services\Concerns;

use App\Exports\JadwalUjianExport;
use App\Models\Dosen;
use App\Models\UjianMagang;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

trait BuildsUjianMagangCetak
{
    public function cetakPdf(UjianMagang $ujianMagang)
    {
        if (! in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai'])) {
            throw new RuntimeException('PDF hanya dapat dicetak untuk pengajuan yang sudah disetujui.');
        }

        if (! $ujianMagang->approved_by_koordinator_at) {
            throw new RuntimeException('Surat permohonan belum disetujui oleh Koordinator Magang.');
        }

        if (in_array(activeRole(), ['Pembimbing_Lapang'])) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak dokumen ini.');
        }

        $ujianMagang->load([
            'magang.mahasiswa.programStudi',
            'magang.mahasiswa.kelompokMagang.dosen',
            'magang.mahasiswa.kelompokMagang.perusahaan',
        ]);

        $mahasiswa = $ujianMagang->magang->mahasiswa;

        $koordinator = User::whereHas('roles', fn ($q) => $q->where('name', 'Koordinator_Magang'))
            ->where('userable_type', Dosen::class)
            ->with('userable')
            ->first();

        $pdf = Pdf::loadView('administrator.surat-template.form_permohonan_ujian', compact('ujianMagang', 'mahasiswa', 'koordinator'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Form_Permohonan_Ujian_'.str_replace(' ', '_', $mahasiswa->nama_mhs).'.pdf');
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function cetakSuratRevisi(UjianMagang $ujianMagang)
    {
        if (! $ujianMagang->published_at) {
            throw new RuntimeException('Surat revisi hanya dapat dicetak setelah dosen mempublish surat revisi.');
        }

        $ujianMagang->load([
            'magang.mahasiswa.programStudi',
            'magang.mahasiswa.kelompokMagang.dosen',
            'magang.mahasiswa.kelompokMagang.perusahaan',
            'revisiUjians',
        ]);

        $mahasiswa = $ujianMagang->magang->mahasiswa;
        $revisis   = $ujianMagang->revisiUjians;
        $grouped   = $this->groupRevisiByCharWeight($revisis, 1200);

        $pdf = Pdf::loadView('administrator.surat-template.surat_revisi_ujian', compact('ujianMagang', 'mahasiswa', 'grouped'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Surat_Revisi_Ujian_'.str_replace(' ', '_', $mahasiswa->nama_mhs).'.pdf');
    }

    /**
     * Group revisi entries by estimated character weight per page.
     * Each entry weight = overhead (80) + length of catatan_revisi.
     */
    private function groupRevisiByCharWeight(\Illuminate\Support\Collection $revisis, int $threshold = 1200): \Illuminate\Support\Collection
    {
        $pages       = collect();
        $currentPage = collect();
        $currentWeight = 0;

        foreach ($revisis as $r) {
            $weight = max(80, mb_strlen($r->catatan_revisi ?? '') + 80);

            if ($currentWeight + $weight > $threshold && $currentPage->isNotEmpty()) {
                $pages->push($currentPage);
                $currentPage   = collect();
                $currentWeight = 0;
            }

            $currentPage->push($r);
            $currentWeight += $weight;
        }

        if ($currentPage->isNotEmpty()) {
            $pages->push($currentPage);
        }

        return $pages;
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function cetakBeritaAcara(UjianMagang $ujianMagang)
    {
        if ($ujianMagang->status !== 'selesai') {
            throw new RuntimeException('Berita acara hanya dapat dicetak setelah ujian selesai.');
        }

        if (! $ujianMagang->hasil_ujian) {
            throw new RuntimeException('Hasil ujian belum diisi.');
        }

        $ujianMagang->load([
            'magang.mahasiswa.programStudi',
            'magang.mahasiswa.kelompokMagang.dosen',
            'magang.mahasiswa.kelompokMagang.perusahaan',
        ]);

        $mahasiswa = $ujianMagang->magang->mahasiswa;

        $pdf = Pdf::loadView('administrator.surat-template.berita_acara_ujian', compact('ujianMagang', 'mahasiswa'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Berita_Acara_Ujian_'.str_replace(' ', '_', $mahasiswa->nama_mhs).'.pdf');
    }

    public function exportExcel(array $filters): BinaryFileResponse
    {
        $filename = 'jadwal_ujian_export_excel_'.now()->format('Y-m-d').'.xlsx';

        return Excel::download(new JadwalUjianExport($filters), $filename);
    }
}
