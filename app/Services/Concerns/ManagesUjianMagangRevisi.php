<?php

namespace App\Services\Concerns;

use App\Models\RevisiUjian;
use App\Models\UjianMagang;
use RuntimeException;

trait ManagesUjianMagangRevisi
{
    public function revisiIndexPayload(UjianMagang $ujianMagang): array
    {
        $ujianMagang->load([
            'magang.mahasiswa.programStudi',
            'magang.mahasiswa.kelompokMagang.dosen',
            'magang.mahasiswa.kelompokMagang.perusahaan',
            'revisiUjians',
        ]);

        $revisis = $ujianMagang->revisiUjians;

        return [
            'title' => 'Revisi Ujian - '.($ujianMagang->magang->mahasiswa->nama_mhs ?? '-'),
            'mods' => 'jadwal_ujian',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Jadwal Ujian', 'url' => route('apps.jadwal-ujian')],
                ['title' => 'Revisi Ujian', 'is_active' => true],
            ],
            'ujianMagang' => $ujianMagang,
            'revisis' => $revisis,
            'totalRevisi' => $revisis->count(),
            'totalDisetujui' => $revisis->where('status', RevisiUjian::STATUS_DISETUJUI)->count(),
            'semuaDisetujui' => $ujianMagang->isSemuaRevisiDisetujui(),
        ];
    }

    public function assertCanManageRevisi(UjianMagang $ujianMagang, string $forbiddenMessage): void
    {
        abort_unless(
            in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']),
            403,
            $forbiddenMessage
        );

        if (activeRole() === 'Dosen_Pembimbing') {
            $ujianMagang->loadMissing('magang.mahasiswa.kelompokMagang');
            $dosenId = getInfoLogin()?->userable?->id;
            if ($ujianMagang->magang?->mahasiswa?->kelompokMagang?->id_dosen !== $dosenId) {
                abort(403, 'Anda tidak memiliki akses ke revisi ujian ini.');
            }
        }
    }

    public function storeRevisi(UjianMagang $ujianMagang, array $data): RevisiUjian
    {
        $this->assertCanManageRevisi($ujianMagang, 'Anda tidak memiliki akses untuk menambah revisi.');

        if ($ujianMagang->status !== 'revisi') {
            throw new RuntimeException('Revisi hanya bisa ditambahkan saat status ujian adalah "revisi".');
        }

        if ($ujianMagang->published_at) {
            throw new RuntimeException('Surat revisi sudah dipublish. Revisi tidak bisa diubah lagi.');
        }

        $nomorUrut = $ujianMagang->revisiUjians()->max('nomor_urut') + 1;

        return RevisiUjian::create([
            'id_ujian_magang' => $ujianMagang->id,
            'nomor_urut' => $nomorUrut,
            'halaman' => $data['halaman'],
            'catatan_revisi' => $data['catatan_revisi'],
            'status' => RevisiUjian::STATUS_MENUNGGU,
        ]);
    }

    /**
     * @return array{message: string, status: string}
     */
    public function toggleSetujuiRevisi(UjianMagang $ujianMagang, RevisiUjian $revisiUjian): array
    {
        $this->assertCanManageRevisi($ujianMagang, 'Anda tidak memiliki akses untuk menyetujui revisi.');

        if ($revisiUjian->id_ujian_magang !== $ujianMagang->id) {
            abort(404, 'Revisi tidak ditemukan untuk ujian ini.');
        }

        if ($ujianMagang->published_at) {
            throw new RuntimeException('Surat revisi sudah dipublish. Status revisi tidak bisa diubah lagi.');
        }

        $newStatus = $revisiUjian->status === RevisiUjian::STATUS_MENUNGGU
            ? RevisiUjian::STATUS_DISETUJUI
            : RevisiUjian::STATUS_MENUNGGU;

        $revisiUjian->forceFill(['status' => $newStatus])->save();

        return [
            'message' => $newStatus === RevisiUjian::STATUS_DISETUJUI
                ? 'Revisi berhasil disetujui!'
                : 'Status revisi dikembalikan menjadi menunggu.',
            'status' => $newStatus,
        ];
    }

    public function deleteRevisi(UjianMagang $ujianMagang, RevisiUjian $revisiUjian): void
    {
        $this->assertCanManageRevisi($ujianMagang, 'Anda tidak memiliki akses untuk menghapus revisi.');

        if ($revisiUjian->id_ujian_magang !== $ujianMagang->id) {
            abort(404, 'Revisi tidak ditemukan untuk ujian ini.');
        }

        if ($ujianMagang->published_at) {
            throw new RuntimeException('Surat revisi sudah dipublish. Revisi tidak bisa dihapus lagi.');
        }

        $revisiUjian->delete();

        $ujianMagang->revisiUjians()
            ->orderBy('id')
            ->get()
            ->each(function ($item, $index) {
                $item->update(['nomor_urut' => $index + 1]);
            });
    }

    public function publishRevisi(UjianMagang $ujianMagang): void
    {
        $this->assertCanManageRevisi($ujianMagang, 'Anda tidak memiliki akses untuk mempublish.');

        if ($ujianMagang->status !== 'revisi') {
            throw new RuntimeException('Hanya ujian berstatus "revisi" yang dapat dipublish.');
        }

        $ujianMagang->forceFill(['published_at' => now()])->save();
    }

    public function unpublishRevisi(UjianMagang $ujianMagang): void
    {
        $this->assertCanManageRevisi($ujianMagang, 'Anda tidak memiliki akses untuk membatalkan publish.');

        if (! $ujianMagang->published_at) {
            throw new RuntimeException('Surat revisi belum dipublish.');
        }

        if ($ujianMagang->hasil_ujian) {
            throw new RuntimeException('Tidak bisa membatalkan publish karena nilai ujian sudah diinput.');
        }

        $ujianMagang->forceFill(['published_at' => null])->save();
    }
}
