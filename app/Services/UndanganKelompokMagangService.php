<?php

namespace App\Services;

use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Magang;
use App\Models\UndanganKelompokMagang;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Undangan anggota kelompok Magang + mulai magang.
 *
 * @see docs/NAMING.md
 */
class UndanganKelompokMagangService
{
    public function __construct(private KelompokMagangService $kelompokMagangService)
    {
    }

    /**
     * @return array{
     *     message: string,
     *     mulai_magang: ?string,
     *     mulai_magang_label: ?string,
     *     akhir_magang_label: ?string,
     *     rentang_magang: string
     * }
     */
    public function simpanMulaiMagang(KelompokMagang $kelompokMagang, Mahasiswa $mahasiswa, string $mulaiMagang): array
    {
        $this->kelompokMagangService->assertTidakAdaPembatalanAktif($kelompokMagang);

        if ($kelompokMagang->status !== 'pengajuan') {
            throw new RuntimeException('Tanggal magang tidak dapat diubah.');
        }

        if (! $this->kelompokMagangService->canEditDataKelompok($kelompokMagang)) {
            throw new RuntimeException('Tanggal magang tidak dapat diubah setelah pengajuan pendaftaran dikirim.');
        }

        if (! $this->kelompokMagangService->isKetua($kelompokMagang, $mahasiswa)) {
            throw new RuntimeException('Hanya ketua kelompok yang dapat menentukan tanggal magang.');
        }

        $mulai = Carbon::parse($mulaiMagang);
        $akhir = $mulai->copy()->addDays(KelompokMagangService::MAGANG_DURATION_DAYS);

        $kelompokMagang->update([
            'mulai_magang' => $mulai,
            'akhir_magang' => $akhir,
        ]);

        $kelompokMagang->refresh();

        return [
            'message' => 'Tanggal mulai magang berhasil disimpan.',
            'mulai_magang' => $kelompokMagang->mulai_magang?->format('Y-m-d'),
            'mulai_magang_label' => $kelompokMagang->mulai_magang?->format('d M Y'),
            'akhir_magang_label' => $kelompokMagang->akhir_magang?->format('d M Y'),
            'rentang_magang' => $kelompokMagang->mulai_magang && $kelompokMagang->akhir_magang
                ? $kelompokMagang->mulai_magang->format('d M Y').' — '.$kelompokMagang->akhir_magang->format('d M Y')
                : '-',
        ];
    }

    public function searchMahasiswa(KelompokMagang $kelompokMagang, Mahasiswa $ketua, string $nim): Mahasiswa
    {
        if (! $this->kelompokMagangService->isKetua($kelompokMagang, $ketua)) {
            throw new RuntimeException('Hanya ketua kelompok yang dapat mengundang anggota.', 403);
        }

        if (! $this->kelompokMagangService->hasMulaiMagangTersimpan($kelompokMagang)) {
            throw new RuntimeException('Simpan tanggal mulai magang terlebih dahulu sebelum mengundang anggota.', 422);
        }

        $target = $this->cariMahasiswaUntukUndangan($kelompokMagang, $ketua, $nim);

        if (! $target) {
            throw new RuntimeException('Mahasiswa tidak ditemukan atau tidak dapat diundang.', 404);
        }

        return $target;
    }

    public function invite(KelompokMagang $kelompokMagang, Mahasiswa $ketua, string $nim): Mahasiswa
    {
        $this->kelompokMagangService->assertTidakAdaPembatalanAktif($kelompokMagang);

        $target = $this->cariMahasiswaUntukUndangan($kelompokMagang, $ketua, $nim);

        if (! $target) {
            throw new RuntimeException('Mahasiswa tidak ditemukan atau tidak dapat diundang.');
        }

        $this->inviteAnggota($kelompokMagang, $ketua, $target);

        return $target;
    }

    public function terimaUndangan(UndanganKelompokMagang $undanganKelompokMagang, Mahasiswa $mahasiswa): string
    {
        $namaKelompok = 'kelompok Magang';

        DB::transaction(function () use ($undanganKelompokMagang, $mahasiswa, &$namaKelompok) {
            $undangan = UndanganKelompokMagang::with('kelompokMagang')
                ->whereKey($undanganKelompokMagang->id)
                ->lockForUpdate()
                ->first();

            if (! $undangan) {
                throw new RuntimeException('Undangan tidak ditemukan.');
            }

            if ($undangan->status !== 'menunggu') {
                throw new RuntimeException('Undangan tidak valid.');
            }

            if ((int) $undangan->id_mahasiswa !== (int) $mahasiswa->id) {
                throw new RuntimeException('Anda tidak berhak menerima undangan ini.');
            }

            $mahasiswa->refresh();

            if ($mahasiswa->id_kelompok_magang) {
                throw new RuntimeException('Anda sudah tergabung dalam kelompok Magang lain.');
            }

            $kelompok = $undangan->kelompokMagang;

            if (! $kelompok || $kelompok->status !== 'pengajuan') {
                throw new RuntimeException('Pendaftaran kelompok tidak aktif.');
            }

            if ($this->kelompokMagangService->countAnggotaAktif($kelompok) >= $this->kelompokMagangService->maxAnggotaKelompok($kelompok)) {
                throw new RuntimeException('Kelompok sudah penuh.');
            }

            $namaKelompok = $kelompok->nama_kelompok ?: 'kelompok Magang';

            $mahasiswa->update([
                'id_kelompok_magang' => $kelompok->id,
            ]);

            Magang::firstOrCreate(
                ['id_mahasiswa' => $mahasiswa->id],
                [
                    'id_periode_magang' => $kelompok->id_periode_magang,
                    'status_pemberkasan_awal' => 'belum',
                    'status_pemberkasan_akhir' => 'belum',
                    'is_completed' => false,
                ]
            );

            $undangan->update(['status' => 'diterima']);

            UndanganKelompokMagang::where('id_mahasiswa', $mahasiswa->id)
                ->where('status', 'menunggu')
                ->whereKeyNot($undangan->id)
                ->update([
                    'status' => 'ditolak',
                    'alasan_penolakan' => 'Sudah bergabung dengan kelompok lain',
                ]);
        });

        return $namaKelompok;
    }

    public function tolakUndangan(UndanganKelompokMagang $undanganKelompokMagang, Mahasiswa $mahasiswa, string $alasan): void
    {
        if ($undanganKelompokMagang->status !== 'menunggu') {
            throw new RuntimeException('Undangan tidak valid.');
        }

        if ((int) $undanganKelompokMagang->id_mahasiswa !== (int) $mahasiswa->id) {
            throw new RuntimeException('Anda tidak berhak menolak undangan ini.');
        }

        $alasan = trim($alasan);
        if (mb_strlen($alasan) < 10) {
            throw new RuntimeException('Alasan menolak bergabung minimal 10 karakter.');
        }

        $undanganKelompokMagang->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $alasan,
        ]);
    }

    public function cariMahasiswaUntukUndangan(KelompokMagang $kelompok, Mahasiswa $ketua, string $nim): ?Mahasiswa
    {
        $nim = trim($nim);

        if ($nim === '') {
            return null;
        }

        $target = Mahasiswa::with('programStudi')
            ->where('nim', $nim)
            ->first();

        if (! $target || ! $this->canInviteMahasiswa($kelompok, $ketua, $target)) {
            return null;
        }

        return $target;
    }

    public function inviteAnggota(KelompokMagang $kelompok, Mahasiswa $ketua, Mahasiswa $target): UndanganKelompokMagang
    {
        if ($kelompok->status !== 'pengajuan') {
            throw new RuntimeException('Undangan tidak dapat dikirim pada status pendaftaran ini.');
        }

        if (! $this->kelompokMagangService->canEditDataKelompok($kelompok)) {
            throw new RuntimeException('Undangan tidak dapat dikirim setelah pengajuan pendaftaran dikirim.');
        }

        if (! $this->kelompokMagangService->isKetua($kelompok, $ketua)) {
            throw new RuntimeException('Hanya ketua kelompok yang dapat mengundang anggota.');
        }

        if (! $this->kelompokMagangService->canKirimUndanganAnggota($kelompok)) {
            if (! $this->kelompokMagangService->hasMulaiMagangTersimpan($kelompok)) {
                throw new RuntimeException('Simpan tanggal mulai magang terlebih dahulu sebelum mengundang anggota.');
            }

            if ($this->kelompokMagangService->isKelompokIndividu($kelompok)) {
                throw new RuntimeException('Perusahaan ini hanya menerima 1 mahasiswa (individu), tidak dapat mengundang anggota.');
            }

            throw new RuntimeException('Kuota kelompok sudah penuh (maksimal '.$this->kelompokMagangService->maxAnggotaKelompok($kelompok).' mahasiswa).');
        }

        if (! $this->canInviteMahasiswa($kelompok, $ketua, $target)) {
            throw new RuntimeException('Mahasiswa tidak dapat diundang ke kelompok ini.');
        }

        return UndanganKelompokMagang::create([
            'id_kelompok_magang' => $kelompok->id,
            'id_mahasiswa' => $target->id,
            'id_mahasiswa_pengirim' => $ketua->id,
            'status' => 'menunggu',
        ]);
    }

    private function canInviteMahasiswa(KelompokMagang $kelompok, Mahasiswa $ketua, Mahasiswa $target): bool
    {
        if ((int) $target->id === (int) $ketua->id) {
            return false;
        }

        if ($target->id_kelompok_magang) {
            return false;
        }

        if ((int) $target->id_program_studi !== (int) $ketua->id_program_studi) {
            return false;
        }

        $kelompok->loadMissing('periodeMagang');
        $tahunKelompok = $kelompok->periodeMagang?->tahun_akademik;
        if ($tahunKelompok && $target->tahun_akademik !== $tahunKelompok) {
            return false;
        }

        $hasPendingInvite = UndanganKelompokMagang::where('id_kelompok_magang', $kelompok->id)
            ->where('id_mahasiswa', $target->id)
            ->where('status', 'menunggu')
            ->exists();

        if ($hasPendingInvite) {
            return false;
        }

        $hasOtherPendingInvite = UndanganKelompokMagang::where('id_mahasiswa', $target->id)
            ->where('status', 'menunggu')
            ->exists();

        return ! $hasOtherPendingInvite;
    }
}
