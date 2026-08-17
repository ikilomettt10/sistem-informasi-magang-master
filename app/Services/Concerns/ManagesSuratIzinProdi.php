<?php

namespace App\Services\Concerns;

use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\SuratIzinProdi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

trait ManagesSuratIzinProdi
{
    /**
     * @param  array{nomor_surat: string, tanggal_surat: mixed}  $data
     */
    public function terbitkan(KelompokMagang $kelompokMagang, array $data): void
    {
        $kelompokMagang->load([
            'perusahaan',
            'mahasiswas.programStudi.jurusan',
            'mahasiswas.magang.pemberkasans',
            'mahasiswaKetua.programStudi.jurusan',
            'periodeMagang',
            'suratIzinProdi',
        ]);

        if (! $this->isEligibleForSuratIzinProdi($kelompokMagang)) {
            abort(404);
        }

        if ($kelompokMagang->suratIzinProdi) {
            throw new \RuntimeException('Surat untuk kelompok ini sudah diterbitkan.');
        }

        if (blank($kelompokMagang->perusahaan?->alamat)) {
            throw new \RuntimeException('Alamat perusahaan belum diisi. Lengkapi alamat perusahaan terlebih dahulu.');
        }

        if (! $kelompokMagang->mulai_magang || ! $kelompokMagang->akhir_magang) {
            throw new \RuntimeException('Rentang magang kelompok belum diisi.');
        }

        $programStudi = $kelompokMagang->mahasiswaKetua?->programStudi
            ?? $kelompokMagang->mahasiswas->first()?->programStudi;
        $jurusan = $programStudi?->jurusan;

        $surat = SuratIzinProdi::create([
            'id_kelompok_magang' => $kelompokMagang->id,
            'id_program_studi' => $programStudi?->id,
            'id_jurusan' => $jurusan?->id,
            'nomor_surat' => trim($data['nomor_surat']),
            'tanggal_surat' => $data['tanggal_surat'],
            'perihal' => 'Pengantar Ijin Magang',
            'tujuan' => 'Ka.AKPSI',
            'status' => SuratIzinProdi::STATUS_DIBUAT,
            'id_admin_prodi' => getInfoLogin()->id,
            'diterbitkan_pada' => now(),
        ]);

        $filename = $this->generatePdf($kelompokMagang, $surat);
        $surat->update(['nama_file' => $filename]);
    }

    public function updateNomor(KelompokMagang $kelompokMagang, string $nomorSurat): string
    {
        $kelompokMagang->load([
            'perusahaan',
            'mahasiswas.programStudi.jurusan',
            'mahasiswaKetua.programStudi.jurusan',
            'periodeMagang',
            'suratIzinProdi',
        ]);

        if (! $this->isEligibleForSuratIzinProdi($kelompokMagang)) {
            abort(404);
        }

        $surat = $kelompokMagang->suratIzinProdi;

        if (! $surat) {
            throw new \RuntimeException('Surat untuk kelompok ini belum diterbitkan.');
        }

        $nomorBaru = trim($nomorSurat);

        if ($nomorBaru === $surat->nomor_surat) {
            return 'Nomor surat tidak berubah.';
        }

        $oldFilename = $surat->nama_file;

        $surat->update(['nomor_surat' => $nomorBaru]);

        $filename = $this->generatePdf($kelompokMagang, $surat->fresh());
        $surat->update(['nama_file' => $filename]);

        if ($oldFilename && $oldFilename !== $filename) {
            $this->deleteSuratFile($oldFilename);
        }

        return 'Nomor surat berhasil diperbarui.';
    }

    public function unduh(KelompokMagang $kelompokMagang): BinaryFileResponse
    {
        $kelompokMagang->loadMissing([
            'suratIzinProdi',
            'perusahaan',
            'mahasiswas.programStudi.jurusan',
            'mahasiswaKetua.programStudi.jurusan',
        ]);
        $surat = $kelompokMagang->suratIzinProdi;

        if (! $surat) {
            abort(404, 'Surat belum diterbitkan.');
        }

        $oldFilename = $surat->nama_file;
        $filename = $this->generatePdf($kelompokMagang, $surat);
        $surat->update(['nama_file' => $filename]);

        if ($oldFilename && $oldFilename !== $filename) {
            $this->deleteSuratFile($oldFilename);
        }

        $path = public_path('storage/files/surat-izin-prodi/'.$filename);

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }

    private function generatePdf(KelompokMagang $kelompok, SuratIzinProdi $surat): string
    {
        $programStudi = $kelompok->mahasiswaKetua?->programStudi
            ?? $kelompok->mahasiswas->first()?->programStudi;
        $jurusan = $programStudi?->jurusan;

        $anggota = $kelompok->mahasiswas
            ->sortBy(fn (Mahasiswa $member) => (int) $member->id === (int) $kelompok->id_mahasiswa_ketua ? 0 : 1)
            ->values();

        $mulai = Carbon::parse($kelompok->mulai_magang)->locale('id');
        $akhir = Carbon::parse($kelompok->akhir_magang)->locale('id');
        $durasiBulan = max(1, (int) round($mulai->diffInDays($akhir) / 30));

        $periodeMagang = $mulai->year === $akhir->year
            ? $mulai->translatedFormat('d F').' s.d '.$akhir->translatedFormat('d F Y')
            : $mulai->translatedFormat('d F Y').' s.d '.$akhir->translatedFormat('d F Y');

        $semesterRaw = trim((string) (
            $kelompok->mahasiswaKetua?->semester
            ?? $anggota->first()?->semester
            ?? ''
        ));
        $semesterLabel = $semesterRaw === ''
            ? 'Semester -'
            : (stripos($semesterRaw, 'semester') === 0 ? $semesterRaw : 'Semester '.$semesterRaw);

        $data = [
            'surat' => $surat,
            'kelompok' => $kelompok,
            'perusahaan' => $kelompok->perusahaan,
            'programStudi' => $programStudi?->nama ?? '-',
            'jurusan' => $jurusan?->nama
                ? preg_replace('/\s*&\s*/', ' DAN ', $jurusan->nama)
                : '-',
            'anggota' => $anggota,
            'tanggalSurat' => Carbon::parse($surat->tanggal_surat)->locale('id')->translatedFormat('d F Y'),
            'periodeMagang' => $periodeMagang,
            'durasiBulan' => $durasiBulan,
            'semesterLabel' => $semesterLabel,
            'namaKajur' => $jurusan?->nama_kajur ?: 'Nama Ketua Jurusan',
            'identitasKajur' => $jurusan?->identitas_kajur ?: 'NIP/NIPPPK Ketua Jurusan',
            'jenisIdentitasKajur' => $jurusan?->jenis_identitas_kajur ?: 'NIP/NIPPPK',
            'namaKoorprodi' => $programStudi?->nama_koorprodi ?: 'Nama Koordinator Program Studi',
            'identitasKoorprodi' => $programStudi?->identitas_koorprodi ?: 'NIP/NIPPPK Koordinator Program Studi',
            'jenisIdentitasKoorprodi' => $programStudi?->jenis_identitas_koorprodi ?: 'NIP/NIPPPK',
            'logoPath' => pdfSettingImagePath(),
        ];

        $pdf = Pdf::loadView('administrator.surat-template.surat-izin-prodi', $data);
        $pdf->setPaper('A4', 'portrait');

        $directory = public_path('storage/files/surat-izin-prodi');
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = 'Surat-Izin-Prodi-'.$kelompok->id.'-'.now()->format('YmdHis').'.pdf';
        $pdf->save($directory.DIRECTORY_SEPARATOR.$filename);

        return $filename;
    }

    private function deleteSuratFile(string $filename): void
    {
        $oldPath = public_path('storage/files/surat-izin-prodi/'.$filename);
        if (is_file($oldPath)) {
            File::delete($oldPath);
        }
    }
}
