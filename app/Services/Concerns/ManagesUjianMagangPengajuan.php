<?php

namespace App\Services\Concerns;

use App\Models\Magang;
use App\Models\PeriodeMagang;
use App\Models\UjianMagang;
use RuntimeException;

trait ManagesUjianMagangPengajuan
{
    public function storePengajuan(string $judulLaporan, string $dokumenLaporan): UjianMagang
    {
        $user = getInfoLogin();
        abort_unless($user, 401);
        $idMahasiswa = $user->userable->id;

        if (activeRole() === 'Mahasiswa') {
            $mahasiswa = $user->userable;
            $mahasiswa->loadMissing('kelompokMagang');
            $punyaDosen = filled($mahasiswa->kelompokMagang?->id_dosen)
                && $mahasiswa->kelompokMagang?->status === 'berjalan';

            if (! $punyaDosen) {
                throw new RuntimeException('Jadwal ujian belum bisa diajukan. Pastikan Anda sudah memiliki dosen pembimbing dan kelompok Magang Anda aktif.');
            }
        }

        $magang = Magang::where('id_mahasiswa', $idMahasiswa)->first();

        if (! $magang) {
            $periodeAktif = PeriodeMagang::where('is_active', true)->first();

            if (! $periodeAktif) {
                throw new RuntimeException('Data Magang tidak ditemukan dan tidak ada Periode Magang aktif untuk otomatis membuat data.');
            }

            $magang = Magang::create([
                'id_mahasiswa' => $idMahasiswa,
                'id_periode_magang' => $periodeAktif->id,
                'judul_laporan_magang' => $judulLaporan,
            ]);
        } else {
            $hasActive = UjianMagang::where('id_magang', $magang->id)
                ->whereIn('status', ['diajukan', 'dijadwalkan', 'revisi', 'selesai'])
                ->exists();
            if ($hasActive) {
                throw new RuntimeException('Anda sudah pernah mengajukan permohonan ujian. Pengajuan baru hanya bisa dilakukan jika pengajuan sebelumnya ditolak.');
            }
            $magang->update(['judul_laporan_magang' => $judulLaporan]);
        }

        return UjianMagang::create([
            'id_magang' => $magang->id,
            'tanggal_pengajuan' => now()->format('Y-m-d'),
            'dokumen_laporan' => $dokumenLaporan,
            'status' => 'diajukan',
        ]);
    }

    public function updatePengajuan(UjianMagang $ujianMagang, array $data): void
    {
        if ($ujianMagang->status !== 'diajukan') {
            throw new RuntimeException('Hanya pengajuan dengan status "diajukan" yang dapat diupdate.');
        }

        $magang = $ujianMagang->magang;
        if ($magang && ! empty($data['judul_laporan_magang'])) {
            $magang->update(['judul_laporan_magang' => $data['judul_laporan_magang']]);
        }

        $ujianMagang->update([
            'dokumen_laporan' => $data['dokumen_laporan'] ?? $ujianMagang->dokumen_laporan,
        ]);
    }

    public function deletePengajuan(UjianMagang $ujianMagang): void
    {
        if ($ujianMagang->status !== 'diajukan') {
            throw new RuntimeException('Hanya pengajuan dengan status "diajukan" yang dapat dihapus!');
        }

        $ujianMagang->delete();
    }

    public function validateUjian(UjianMagang $ujianMagang, array $data): void
    {
        if ($ujianMagang->status !== 'diajukan') {
            throw new RuntimeException('Hanya pengajuan dengan status "diajukan" yang dapat divalidasi.');
        }

        $ujianMagang->update([
            'tanggal_ujian' => $data['tanggal_ujian'],
            'tempat_ujian' => $data['tempat_ujian'],
            'catatan_dosen' => $data['catatan_dosen'] ?? null,
            'status' => 'dijadwalkan',
        ]);
    }

    public function updateSchedule(UjianMagang $ujianMagang, array $data): void
    {
        if ($ujianMagang->status !== 'dijadwalkan') {
            throw new RuntimeException('Hanya jadwal ujian dengan status "dijadwalkan" yang dapat diperbarui.');
        }

        $ujianMagang->update([
            'tanggal_ujian' => $data['tanggal_ujian'],
            'tempat_ujian' => $data['tempat_ujian'],
            'catatan_dosen' => $data['catatan_dosen'] ?? null,
        ]);
    }

    public function cancel(UjianMagang $ujianMagang): void
    {
        if ($ujianMagang->status !== 'dijadwalkan') {
            throw new RuntimeException('Hanya jadwal ujian dengan status "dijadwalkan" yang dapat dibatalkan.');
        }

        $ujianMagang->update(['status' => 'dibatalkan']);
    }

    public function reject(UjianMagang $ujianMagang): void
    {
        if ($ujianMagang->status !== 'diajukan') {
            throw new RuntimeException('Hanya pengajuan dengan status "diajukan" yang dapat ditolak.');
        }

        $ujianMagang->update(['status' => 'dibatalkan']);
    }

    public function markAsRevisi(UjianMagang $ujianMagang): void
    {
        if ($ujianMagang->status !== 'dijadwalkan') {
            throw new RuntimeException('Hanya ujian berstatus "dijadwalkan" yang dapat dimulai revisinya.');
        }

        $ujianMagang->update(['status' => 'revisi']);
    }

    public function approveKoordinator(UjianMagang $ujianMagang): void
    {
        if (! in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai'])) {
            throw new RuntimeException('Ujian belum dijadwalkan, tidak bisa disetujui.');
        }

        if ($ujianMagang->approved_by_koordinator_at) {
            throw new RuntimeException('Sudah disetujui sebelumnya.');
        }

        $ujianMagang->update(['approved_by_koordinator_at' => now()]);
    }

    public function approveAll(int|string $idMagang): void
    {
        $magang = Magang::findOrFail($idMagang);
        $role = activeRole();
        $user = getInfoLogin();
        abort_unless($user, 401);

        if ($role === 'Dosen_Pembimbing') {
            $dosenId = $user->userable->id;
            if ($magang->mahasiswa->kelompokMagang->id_dosen !== $dosenId) {
                abort(403, 'Anda tidak memiliki akses untuk mengesahkan mahasiswa ini.');
            }
        }

        UjianMagang::where('id_magang', $idMagang)
            ->where('status', 'diajukan')
            ->update(['status' => 'dijadwalkan']);
    }
}
