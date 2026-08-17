<?php

namespace App\Services;

use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\PembatalanPendaftaran;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use App\Models\UndanganKelompokMagang;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class PembatalanPendaftaranService
{
    public const TAB_PENGAJUAN = 'pengajuan';

    public const TAB_DISETUJUI = 'disetujui';

    /**
     * @param  array{status?: string, program_studi?: string, periode?: string}  $filters
     * @return array{
     *     status: string,
     *     filterProdi: string,
     *     filterPeriode: string,
     *     pembatalanList: Collection,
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

        $query = PembatalanPendaftaran::with([
            'kelompokMagang.perusahaan',
            'kelompokMagang.mahasiswas.programStudi',
            'kelompokMagang.mahasiswaKetua.programStudi',
            'kelompokMagang.periodeMagang',
            'mahasiswaPengaju',
            'verifikator',
        ]);

        if ($status === self::TAB_PENGAJUAN) {
            $query->where('status', PembatalanPendaftaran::STATUS_DIAJUKAN);
        } else {
            $query->where('status', PembatalanPendaftaran::STATUS_DISETUJUI);
        }

        if ($filterProdi !== 'semua' && $filterProdi) {
            $query->whereHas('kelompokMagang.mahasiswas', fn ($q) => $q->where('id_program_studi', $filterProdi));
        }

        if ($filterPeriode !== 'semua' && $filterPeriode) {
            $query->whereHas('kelompokMagang', fn ($q) => $q->where('id_periode_magang', $filterPeriode));
        }

        return [
            'status' => $status,
            'filterProdi' => $filterProdi,
            'filterPeriode' => $filterPeriode,
            'pembatalanList' => $query->latest('diajukan_pada')->latest('id')->get(),
            'prodi' => ProgramStudi::orderBy('nama')->get(),
            'periode' => PeriodeMagang::with('jurusan')->where('is_active', true)->get(),
        ];
    }

    public function ajukan(KelompokMagang $kelompokMagang, Mahasiswa $mahasiswa, string $alasan, UploadedFile $file): PembatalanPendaftaran
    {
        if ((int) $mahasiswa->id_kelompok_magang !== (int) $kelompokMagang->id) {
            throw new RuntimeException('Anda bukan anggota kelompok ini.');
        }

        if (! app(KelompokMagangService::class)->canAjukanPembatalanPendaftaran($kelompokMagang, $mahasiswa)) {
            throw new RuntimeException(
                'Pembatalan pendaftaran hanya dapat diajukan oleh ketua kelompok pada tahap yang diizinkan.'
            );
        }

        if ($kelompokMagang->pembatalanPendaftaranAktif()->exists()) {
            throw new RuntimeException('Sudah ada pengajuan pembatalan yang menunggu verifikasi.');
        }

        $directory = public_path('storage/files/pembatalan-pendaftaran');
        File::ensureDirectoryExists($directory);
        $filename = 'batal_'.$kelompokMagang->id.'_'.time().'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return PembatalanPendaftaran::create([
            'id_kelompok_magang' => $kelompokMagang->id,
            'id_mahasiswa_pengaju' => $mahasiswa->id,
            'status' => PembatalanPendaftaran::STATUS_DIAJUKAN,
            'alasan' => $alasan,
            'bukti_file' => $filename,
            'diajukan_pada' => now(),
        ]);
    }

    public function verifikasi(PembatalanPendaftaran $pembatalanPendaftaran, string $keputusan, ?string $catatan): string
    {
        if ($pembatalanPendaftaran->status !== PembatalanPendaftaran::STATUS_DIAJUKAN) {
            throw new RuntimeException('Pengajuan pembatalan sudah diproses.');
        }

        DB::transaction(function () use ($pembatalanPendaftaran, $keputusan, $catatan) {
            $pembatalanPendaftaran->update([
                'status' => $keputusan === 'disetujui'
                    ? PembatalanPendaftaran::STATUS_DISETUJUI
                    : PembatalanPendaftaran::STATUS_DITOLAK,
                'catatan_verifikator' => $catatan,
                'id_verifikator' => getInfoLogin()->id,
                'diproses_pada' => now(),
            ]);

            if ($keputusan === 'disetujui') {
                $this->finalizePembatalanKelompok($pembatalanPendaftaran->kelompokMagang);
            }
        });

        return $keputusan === 'disetujui'
            ? 'Pembatalan pendaftaran disetujui.'
            : 'Pengajuan pembatalan ditolak.';
    }

    public function buktiPath(PembatalanPendaftaran $pembatalanPendaftaran): string
    {
        $path = public_path('storage/files/pembatalan-pendaftaran/'.$pembatalanPendaftaran->bukti_file);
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

    protected function finalizePembatalanKelompok(KelompokMagang $kelompok): void
    {
        $kelompok = KelompokMagang::with(['mahasiswas', 'perusahaan', 'mahasiswaKetua'])
            ->whereKey($kelompok->id)
            ->lockForUpdate()
            ->first();

        if (! $kelompok) {
            return;
        }

        $this->restoreKuotaForKelompok($kelompok);

        foreach ($kelompok->mahasiswas as $mahasiswa) {
            $mahasiswa->update(['id_kelompok_magang' => null]);
        }

        UndanganKelompokMagang::where('id_kelompok_magang', $kelompok->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'dibatalkan']);

        $kelompok->update([
            'status' => 'ditolak',
            'status_pendaftaran_magang' => KelompokMagang::STATUS_DITOLAK,
            'id_dosen' => null,
            'catatan' => trim(($kelompok->catatan ? $kelompok->catatan."\n" : '').'Dibatalkan melalui pengajuan pembatalan pendaftaran.'),
        ]);
    }

    protected function restoreKuotaForKelompok(KelompokMagang $kelompok): void
    {
        app(KelompokMagangService::class)->restoreKuotaForKelompok($kelompok);
    }
}
