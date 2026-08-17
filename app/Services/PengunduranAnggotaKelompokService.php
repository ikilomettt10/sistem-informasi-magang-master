<?php

namespace App\Services;

use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\PengunduranAnggotaKelompok;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use App\Models\UjianMagang;
use App\Models\UndanganKelompokMagang;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class PengunduranAnggotaKelompokService
{
    public const TAB_PENGAJUAN = 'pengajuan';

    public const TAB_DISETUJUI = 'disetujui';

    /**
     * @param  array{status?: string, program_studi?: string, periode?: string}  $filters
     * @return array{
     *     status: string,
     *     filterProdi: string,
     *     filterPeriode: string,
     *     list: Collection,
     *     prodi: Collection,
     *     periode: Collection
     * }
     */
    public function listForIndex(array $filters): array
    {
        $status = $filters['status'] ?? self::TAB_PENGAJUAN;
        $filterProdi = $filters['program_studi'] ?? 'semua';
        $filterPeriode = $filters['periode'] ?? 'semua';

        if (! in_array($status, [self::TAB_PENGAJUAN, self::TAB_DISETUJUI], true)) {
            $status = self::TAB_PENGAJUAN;
        }

        $query = PengunduranAnggotaKelompok::with([
            'kelompokMagang.perusahaan',
            'kelompokMagang.periodeMagang',
            'mahasiswa.programStudi',
            'diprosesOleh',
            'ketuaBaru',
        ]);

        if ($status === self::TAB_PENGAJUAN) {
            $query->where('status', PengunduranAnggotaKelompok::STATUS_DIAJUKAN);
        } else {
            $query->where('status', PengunduranAnggotaKelompok::STATUS_DISETUJUI);
        }

        if ($filterProdi !== 'semua' && $filterProdi) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('id_program_studi', $filterProdi));
        }

        if ($filterPeriode !== 'semua' && $filterPeriode) {
            $query->whereHas('kelompokMagang', fn ($q) => $q->where('id_periode_magang', $filterPeriode));
        }

        return [
            'status' => $status,
            'filterProdi' => $filterProdi,
            'filterPeriode' => $filterPeriode,
            'list' => $query->latest('diajukan_pada')->latest('id')->get(),
            'prodi' => ProgramStudi::orderBy('nama')->get(),
            'periode' => PeriodeMagang::with('jurusan')->where('is_active', true)->get(),
        ];
    }

    public function canAjukan(Mahasiswa $mahasiswa, ?KelompokMagang $kelompok = null): bool
    {
        $kelompok ??= $mahasiswa->kelompokMagang;
        if (! $kelompok) {
            return false;
        }

        if ((int) $mahasiswa->id_kelompok_magang !== (int) $kelompok->id) {
            return false;
        }

        if (! $this->isDalamJendela($kelompok, $mahasiswa)) {
            return false;
        }

        if ($this->pengajuanAktifMahasiswa($mahasiswa->id)) {
            return false;
        }

        if ($kelompok->pembatalanPendaftaranAktif()->exists()) {
            return false;
        }

        return true;
    }

    public function isDalamJendela(KelompokMagang $kelompok, Mahasiswa $mahasiswa): bool
    {
        if (! in_array($kelompok->status, ['pengajuan', 'berjalan'], true)) {
            return false;
        }

        // Hanya setelah pendaftaran kelompok selesai/disetujui (bukan tahap pengajuan 1–2).
        if ($kelompok->status_pendaftaran_magang !== KelompokMagang::STATUS_DISETUJUI) {
            return false;
        }

        $mahasiswa->loadMissing('magang');
        $magang = $mahasiswa->magang;
        if ($magang) {
            if ($magang->is_completed || filled($magang->diajukan_pemberkasan_akhir_at)) {
                return false;
            }

            $hasUjian = UjianMagang::where('id_magang', $magang->id)->exists();
            if ($hasUjian) {
                return false;
            }
        }

        return true;
    }

    public function ajukan(KelompokMagang $kelompok, Mahasiswa $mahasiswa, string $alasan, UploadedFile $file): PengunduranAnggotaKelompok
    {
        if (! $this->canAjukan($mahasiswa, $kelompok)) {
            throw new RuntimeException(
                'Pengunduran tidak dapat diajukan. Pastikan pendaftaran kelompok sudah disetujui, Anda masih anggota, dan belum ujian/pemberkasan akhir.'
            );
        }

        $filename = $this->storeBukti($file, $kelompok->id, $mahasiswa->id);

        return PengunduranAnggotaKelompok::create([
            'id_kelompok_magang' => $kelompok->id,
            'id_mahasiswa' => $mahasiswa->id,
            'status' => PengunduranAnggotaKelompok::STATUS_DIAJUKAN,
            'alasan' => $alasan,
            'bukti_file' => $filename,
            'diajukan_pada' => now(),
            'snapshot_nama_kelompok' => $kelompok->nama_kelompok,
            'snapshot_nama_perusahaan' => $kelompok->perusahaan?->nama_perusahaan,
        ]);
    }

    public function verifikasi(
        PengunduranAnggotaKelompok $pengunduran,
        string $keputusan,
        ?string $catatan,
        ?int $idKetuaBaru
    ): string {
        if ($pengunduran->status !== PengunduranAnggotaKelompok::STATUS_DIAJUKAN) {
            throw new RuntimeException('Pengajuan pengunduran sudah diproses.');
        }

        DB::transaction(function () use ($pengunduran, $keputusan, $catatan, $idKetuaBaru) {
            $pengunduran->update([
                'status' => $keputusan === 'disetujui'
                    ? PengunduranAnggotaKelompok::STATUS_DISETUJUI
                    : PengunduranAnggotaKelompok::STATUS_DITOLAK,
                'catatan_verifikator' => $catatan,
                'id_diproses_oleh' => getInfoLogin()->id,
                'diproses_pada' => now(),
                'id_ketua_baru' => $keputusan === 'disetujui' ? $idKetuaBaru : null,
            ]);

            if ($keputusan === 'disetujui') {
                $this->finalizeKeluarAnggota($pengunduran->fresh(), $idKetuaBaru);
            }
        });

        return $keputusan === 'disetujui'
            ? 'Pengunduran anggota disetujui.'
            : 'Pengajuan pengunduran ditolak.';
    }

    public function markNotifikasiDibaca(PengunduranAnggotaKelompok $pengunduran, Mahasiswa $mahasiswa): void
    {
        if ((int) $pengunduran->id_mahasiswa !== (int) $mahasiswa->id) {
            throw new RuntimeException('Notifikasi bukan milik Anda.');
        }

        if ($pengunduran->status !== PengunduranAnggotaKelompok::STATUS_DISETUJUI) {
            return;
        }

        if ($pengunduran->notifikasi_dibaca_pada) {
            return;
        }

        $pengunduran->update(['notifikasi_dibaca_pada' => now()]);
    }

    public function unreadForMahasiswa(Mahasiswa $mahasiswa): Collection
    {
        return PengunduranAnggotaKelompok::query()
            ->where('id_mahasiswa', $mahasiswa->id)
            ->where('status', PengunduranAnggotaKelompok::STATUS_DISETUJUI)
            ->whereNull('notifikasi_dibaca_pada')
            ->latest('diproses_pada')
            ->get();
    }

    public function sejarahForMahasiswa(Mahasiswa $mahasiswa): Collection
    {
        return PengunduranAnggotaKelompok::query()
            ->where('id_mahasiswa', $mahasiswa->id)
            ->latest('id')
            ->get();
    }

    public function buktiPath(PengunduranAnggotaKelompok $pengunduran): string
    {
        $path = public_path('storage/files/pengunduran-anggota/'.$pengunduran->bukti_file);
        abort_unless(is_file($path), 404);

        return $path;
    }

    public function resolveMahasiswa(): Mahasiswa
    {
        $user = getInfoLogin();
        $mahasiswa = $user?->userable;

        if (! $mahasiswa instanceof Mahasiswa) {
            throw new RuntimeException('Akun mahasiswa tidak ditemukan.');
        }

        return $mahasiswa;
    }

    public function anggotaTersisaUntukKetuaBaru(KelompokMagang $kelompok, int $excludeMahasiswaId): Collection
    {
        return $kelompok->mahasiswas()
            ->where('id', '!=', $excludeMahasiswaId)
            ->orderBy('id')
            ->get(['id', 'nama_mhs', 'nim']);
    }

    public function pengajuanAktifUntukMahasiswa(int $mahasiswaId): ?PengunduranAnggotaKelompok
    {
        return PengunduranAnggotaKelompok::query()
            ->where('id_mahasiswa', $mahasiswaId)
            ->where('status', PengunduranAnggotaKelompok::STATUS_DIAJUKAN)
            ->latest('id')
            ->first();
    }

    protected function finalizeKeluarAnggota(PengunduranAnggotaKelompok $pengunduran, ?int $idKetuaBaru): void
    {
        $kelompok = KelompokMagang::with(['mahasiswas', 'perusahaan', 'mahasiswaKetua'])
            ->whereKey($pengunduran->id_kelompok_magang)
            ->lockForUpdate()
            ->first();

        if (! $kelompok) {
            throw new RuntimeException('Kelompok tidak ditemukan.');
        }

        $mahasiswa = Mahasiswa::whereKey($pengunduran->id_mahasiswa)->lockForUpdate()->first();
        if (! $mahasiswa || (int) $mahasiswa->id_kelompok_magang !== (int) $kelompok->id) {
            throw new RuntimeException('Mahasiswa sudah tidak tergabung di kelompok ini.');
        }

        $sisa = $kelompok->mahasiswas->where('id', '!=', $mahasiswa->id)->values();
        $isKetua = (int) $kelompok->id_mahasiswa_ketua === (int) $mahasiswa->id;

        if ($sisa->isEmpty()) {
            $this->finalizeKelompokKosong($kelompok, $mahasiswa);

            return;
        }

        if ($isKetua) {
            if (! $idKetuaBaru) {
                throw new RuntimeException('Mahasiswa yang keluar adalah ketua. Pilih ketua baru dari anggota tersisa.');
            }

            if (! $sisa->contains('id', $idKetuaBaru)) {
                throw new RuntimeException('Ketua baru harus dipilih dari anggota kelompok yang tersisa.');
            }

            $kelompok->update(['id_mahasiswa_ketua' => $idKetuaBaru]);
            $pengunduran->update(['id_ketua_baru' => $idKetuaBaru]);
        }

        UndanganKelompokMagang::where('id_kelompok_magang', $kelompok->id)
            ->where('id_mahasiswa', $mahasiswa->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'dibatalkan']);

        $mahasiswa->update(['id_kelompok_magang' => null]);

        // Slot terkunci: tidak restoreKuota, tidak buka undangan pengganti.
        $kelompok->update([
            'catatan' => trim(
                ($kelompok->catatan ? $kelompok->catatan."\n" : '')
                .'Anggota '.$mahasiswa->nama_mhs.' ('.$mahasiswa->nim.') keluar via pengunduran.'
            ),
        ]);
    }

    protected function finalizeKelompokKosong(KelompokMagang $kelompok, Mahasiswa $mahasiswa): void
    {
        app(KelompokMagangService::class)->restoreKuotaForKelompok($kelompok);

        $mahasiswa->update(['id_kelompok_magang' => null]);

        UndanganKelompokMagang::where('id_kelompok_magang', $kelompok->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'dibatalkan']);

        $kelompok->update([
            'status' => 'ditolak',
            'status_pendaftaran_magang' => KelompokMagang::STATUS_DITOLAK,
            'id_dosen' => null,
            'id_mahasiswa_ketua' => null,
            'catatan' => trim(
                ($kelompok->catatan ? $kelompok->catatan."\n" : '')
                .'Kelompok ditutup karena anggota terakhir keluar (pengunduran).'
            ),
        ]);
    }

    /**
     * Unduh blanko FR-MG-050 (belum disimpan sebagai pengajuan).
     * Alasan ikut tercetak; TTD kiri = dospem (jika plotting) atau dosen wali.
     */
    public function streamFrMg050(KelompokMagang $kelompok, Mahasiswa $mahasiswa, string $alasan): Response
    {
        if (! $this->canAjukan($mahasiswa, $kelompok)) {
            throw new RuntimeException(
                'Template pengunduran belum dapat diunduh. Pastikan Anda masih anggota kelompok dan memenuhi syarat pengajuan.'
            );
        }

        $kelompok->loadMissing(['dosen', 'perusahaan']);
        $mahasiswa->loadMissing('programStudi');

        $alasan = trim($alasan);
        if (mb_strlen($alasan) < 10) {
            throw new RuntimeException('Isi alasan mundur terlebih dahulu (minimal 10 karakter).');
        }

        if ($kelompok->id_dosen && $kelompok->dosen) {
            $ttdKiriJabatan = 'Dosen Pembimbing Magang';
            $ttdKiriNama = $kelompok->dosen->nama_dosen ?: '................................';
            $ttdKiriIdentitas = formatNomorIdentitasDosen($kelompok->dosen);
        } else {
            if (blank($mahasiswa->dosen_wali)) {
                throw new RuntimeException(
                    'Dosen wali belum diisi di profil. Lengkapi profil atau tunggu plotting dosen pembimbing sebelum mengunduh template.'
                );
            }

            $ttdKiriJabatan = 'Dosen Wali Akademik';
            $ttdKiriNama = $mahasiswa->dosen_wali;
            $ttdKiriIdentitas = 'Dosen Wali Akademik';
        }

        $data = [
            'mahasiswa' => $mahasiswa,
            'programStudi' => $mahasiswa->programStudi?->nama ?? '-',
            'nomorKelompok' => $kelompok->nomor_kelompok !== null && $kelompok->nomor_kelompok !== ''
                ? (string) $kelompok->nomor_kelompok
                : '-',
            'namaPerusahaan' => $kelompok->perusahaan?->nama_perusahaan ?: '-',
            'alasan' => $alasan,
            'tanggalCetak' => Carbon::now()->locale('id')->translatedFormat('d F Y'),
            'ttdKiriJabatan' => $ttdKiriJabatan,
            'ttdKiriNama' => $ttdKiriNama,
            'ttdKiriIdentitas' => $ttdKiriIdentitas,
            'logoPath' => pdfSettingImagePath(),
        ];

        $pdf = Pdf::loadView('administrator.surat-template.fr-mg-050', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'FR-MG-050-'.$mahasiswa->nim.'.pdf';

        return $pdf->stream($filename);
    }

    protected function pengajuanAktifMahasiswa(int $mahasiswaId): bool
    {
        return PengunduranAnggotaKelompok::query()
            ->where('id_mahasiswa', $mahasiswaId)
            ->where('status', PengunduranAnggotaKelompok::STATUS_DIAJUKAN)
            ->exists();
    }

    protected function storeBukti(UploadedFile $file, int $kelompokId, int $mahasiswaId): string
    {
        $directory = public_path('storage/files/pengunduran-anggota');
        File::ensureDirectoryExists($directory);
        $filename = 'mundur_'.$kelompokId.'_'.$mahasiswaId.'_'.time().'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return $filename;
    }
}
