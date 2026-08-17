<?php

namespace App\Services;

use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Magang;
use App\Models\Pemberkasan;
use App\Services\Concerns\ResolvesPemberkasanPendaftaranTahap;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class PemberkasanPendaftaranService
{
    use ResolvesPemberkasanPendaftaranTahap;

    public function __construct(
        protected KelompokMagangService $kelompokMagangService,
        protected PersyaratanMagangService $persyaratanMagangService,
    ) {}

    public function updatePemberkasanPendaftaran(KelompokMagang $kelompok, Mahasiswa $mahasiswa, array $data): void
    {
        if ($kelompok->status !== 'pengajuan') {
            throw new RuntimeException('Pendaftaran tidak dapat diubah.');
        }

        if (! $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)) {
            throw new RuntimeException('Pemberkasan pendaftaran belum dapat dilakukan. Tunggu persetujuan Koordinator Magang.');
        }

        $statusPemberkasan = $kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM;

        if ($statusPemberkasan === KelompokMagang::PEMBERKASAN_MENUNGGU_VERIFIKASI) {
            throw new RuntimeException('Pemberkasan pendaftaran tidak dapat diubah selama menunggu verifikasi Koordinator Magang.');
        }

        $dokumenIds = collect($data['dokumen'] ?? [])->keys()->map(fn ($id) => (int) $id)->filter()->values();
        $jenisDokumens = JenisDokumen::whereIn('id', $dokumenIds)->get()->keyBy('id');

        foreach ($dokumenIds as $jenisDokumenId) {
            $jenisDokumen = $jenisDokumens->get($jenisDokumenId);
            if (! $jenisDokumen) {
                throw new RuntimeException('Jenis dokumen tidak ditemukan.');
            }

            $gate = $this->persyaratanMagangService->resolveAdminProdiGateForDokumen(
                $mahasiswa,
                (string) $jenisDokumen->nama
            );
            if ($gate && $gate['requires_admin_prodi'] && ! $gate['validated']) {
                throw new RuntimeException('Silahkan menghadap ke Admin Prodi untuk memvalidasi persyaratan pendaftaran');
            }

            if ($jenisDokumen->isTahap2()) {
                if ($statusPemberkasan !== KelompokMagang::PEMBERKASAN_DISETUJUI) {
                    throw new RuntimeException('Dokumen tahap 2 hanya dapat diunggah setelah verifikasi awal Koordinator Magang.');
                }

                $statusTahap2 = $kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM;
                if (! in_array($statusTahap2, [KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM, KelompokMagang::PEMBERKASAN_TAHAP_2_REVISI], true)) {
                    throw new RuntimeException('Dokumen tahap kedua tidak dapat diubah selama menunggu verifikasi Koordinator Magang.');
                }
            } elseif (! in_array($statusPemberkasan, [KelompokMagang::PEMBERKASAN_BELUM, KelompokMagang::PEMBERKASAN_REVISI], true)) {
                throw new RuntimeException('Dokumen pendaftaran awal tidak dapat diubah pada tahap ini.');
            }
        }

        DB::transaction(function () use ($kelompok, $mahasiswa, $data) {
            $magang = Magang::firstOrCreate(
                ['id_mahasiswa' => $mahasiswa->id],
                [
                    'id_periode_magang' => $kelompok->id_periode_magang,
                    'status_pemberkasan_awal' => 'belum',
                    'status_pemberkasan_akhir' => 'belum',
                    'is_completed' => false,
                ]
            );

            foreach ($data['dokumen'] ?? [] as $jenisDokumenId => $file) {
                if (! $file) {
                    continue;
                }

                $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $directory = public_path('storage/files/pemberkasan');
                File::ensureDirectoryExists($directory);
                $file->move($directory, $filename);

                $pemberkasan = Pemberkasan::firstOrNew([
                    'id_magang' => $magang->id,
                    'id_jenis_dokumen' => (int) $jenisDokumenId,
                ]);

                if ($pemberkasan->exists
                    && ($pemberkasan->status_verifikasi ?? Pemberkasan::VERIFIKASI_BELUM) === Pemberkasan::VERIFIKASI_DIVERIFIKASI) {
                    throw new RuntimeException('Dokumen yang sudah diverifikasi tidak dapat diubah.');
                }

                if ($pemberkasan->exists && $pemberkasan->nama_file && $pemberkasan->nama_file !== 'link') {
                    $oldPath = public_path('storage/files/pemberkasan/'.$pemberkasan->nama_file);
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                // Upload ulang selalu reset ke belum diverifikasi + hapus catatan revisi.
                $pemberkasan->fill([
                    'nama_file' => $filename,
                    'link_url' => null,
                    'status_verifikasi' => Pemberkasan::VERIFIKASI_BELUM,
                    'catatan' => null,
                ]);
                $pemberkasan->save();
            }

            $kelompok->refresh();
            if (($kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM) === KelompokMagang::PEMBERKASAN_REVISI) {
                $this->syncStatusSetelahReuploadRevisi($kelompok);
            }

            if (($kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM) === KelompokMagang::PEMBERKASAN_TAHAP_2_REVISI) {
                $this->syncStatusSetelahReuploadRevisiTahap2($kelompok);
            }
        });
    }

    public function syncStatusSetelahReuploadRevisi(KelompokMagang $kelompok): void
    {
        $this->syncStatusSetelahReuploadRevisiForTahap($kelompok, JenisDokumen::TAHAP_1);
    }

    public function syncStatusSetelahReuploadRevisiTahap2(KelompokMagang $kelompok): void
    {
        $this->syncStatusSetelahReuploadRevisiForTahap($kelompok, JenisDokumen::TAHAP_2);
    }

    public function ajukanKelengkapanPemberkasan(KelompokMagang $kelompok, Mahasiswa $mahasiswa): void
    {
        $this->ajukanKelengkapanForTahap($kelompok, $mahasiswa, JenisDokumen::TAHAP_1);
    }

    public function ajukanKelengkapanPemberkasanTahap2(KelompokMagang $kelompok, Mahasiswa $mahasiswa): void
    {
        $this->ajukanKelengkapanForTahap($kelompok, $mahasiswa, JenisDokumen::TAHAP_2);
    }

    /**
     * @return array{
     *     uploaded: int,
     *     total: int,
     *     percent: int,
     *     is_complete: bool,
     *     tahap: string
     * }
     */
    public function getMemberPemberkasanPendaftaranProgress(Mahasiswa $mahasiswa, ?string $forceTahap = null): array
    {
        $mahasiswa->loadMissing(['magang', 'kelompokMagang.perusahaan']);
        $kelompok = $mahasiswa->kelompokMagang;
        $wajibProposal = (bool) ($kelompok?->perusahaan?->wajib_proposal ?? false);
        $statusPemberkasan = $kelompok?->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM;

        $tahap = $forceTahap ?? (
            $statusPemberkasan === KelompokMagang::PEMBERKASAN_DISETUJUI
                ? JenisDokumen::TAHAP_2
                : JenisDokumen::TAHAP_1
        );

        $requiredDocs = $tahap === JenisDokumen::TAHAP_2
            ? JenisDokumen::requiredTahap2Ids()
            : JenisDokumen::requiredTahap1Ids($wajibProposal);

        $total = $requiredDocs->count();

        if ($total === 0) {
            return [
                'uploaded' => 0,
                'total' => 0,
                'percent' => 0,
                'is_complete' => false,
                'tahap' => $tahap,
            ];
        }

        $magang = $mahasiswa->magang;

        $uploaded = $magang
            ? Pemberkasan::where('id_magang', $magang->id)
                ->whereIn('id_jenis_dokumen', $requiredDocs)
                ->count()
            : 0;

        $percent = (int) round(($uploaded / $total) * 100);

        return [
            'uploaded' => $uploaded,
            'total' => $total,
            'percent' => min($percent, 100),
            'is_complete' => $uploaded >= $total,
            'tahap' => $tahap,
        ];
    }

    public function isMemberPemberkasanPendaftaranComplete(Mahasiswa $mahasiswa): bool
    {
        return $this->getMemberPemberkasanPendaftaranProgress($mahasiswa, JenisDokumen::TAHAP_1)['is_complete'];
    }

    public function isPendaftaranPemberkasanComplete(KelompokMagang $kelompok): bool
    {
        return $this->isPendaftaranPemberkasanCompleteForTahap($kelompok, JenisDokumen::TAHAP_1);
    }

    public function isPemberkasanPendaftaranDisetujui(KelompokMagang $kelompok): bool
    {
        return ($kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM) === KelompokMagang::PEMBERKASAN_DISETUJUI;
    }

    public function canAjukanKelengkapanPemberkasan(KelompokMagang $kelompok, Mahasiswa $mahasiswa): bool
    {
        return $this->canAjukanKelengkapanForTahap($kelompok, $mahasiswa, JenisDokumen::TAHAP_1);
    }

    public function isPendaftaranPemberkasanTahap2Complete(KelompokMagang $kelompok): bool
    {
        return $this->isPendaftaranPemberkasanCompleteForTahap($kelompok, JenisDokumen::TAHAP_2);
    }

    public function canAjukanKelengkapanPemberkasanTahap2(KelompokMagang $kelompok, Mahasiswa $mahasiswa): bool
    {
        return $this->canAjukanKelengkapanForTahap($kelompok, $mahasiswa, JenisDokumen::TAHAP_2);
    }

    public function isPemberkasanPendaftaranLocked(KelompokMagang $kelompok): bool
    {
        return $this->isPemberkasanLockedForTahap($kelompok, JenisDokumen::TAHAP_1);
    }

    public function isPemberkasanTahap2Locked(KelompokMagang $kelompok): bool
    {
        return $this->isPemberkasanLockedForTahap($kelompok, JenisDokumen::TAHAP_2);
    }

    public function canVerifikasiPemberkasan(KelompokMagang $kelompok): bool
    {
        if (! $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)) {
            return false;
        }

        $status = $kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM;
        $statusTahap2 = $kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM;

        return in_array($status, [
            KelompokMagang::PEMBERKASAN_MENUNGGU_VERIFIKASI,
            KelompokMagang::PEMBERKASAN_DISETUJUI,
            KelompokMagang::PEMBERKASAN_REVISI,
        ], true)
            || in_array($statusTahap2, [
                KelompokMagang::PEMBERKASAN_TAHAP_2_MENUNGGU_VERIFIKASI,
                KelompokMagang::PEMBERKASAN_TAHAP_2_REVISI,
            ], true);
    }

    public function canVerifikasiDokumenTahap1(KelompokMagang $kelompok): bool
    {
        return $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)
            && ($kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM)
                === KelompokMagang::PEMBERKASAN_MENUNGGU_VERIFIKASI;
    }

    public function canVerifikasiDokumenTahap2(KelompokMagang $kelompok): bool
    {
        return $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)
            && ($kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM)
                === KelompokMagang::PEMBERKASAN_DISETUJUI
            && ($kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM)
                === KelompokMagang::PEMBERKASAN_TAHAP_2_MENUNGGU_VERIFIKASI;
    }

    /**
     * Tahap yang sedang dapat diverifikasi (menunggu) atau dikoreksi (revisi).
     */
    public function resolveTahapVerifikasiAktif(KelompokMagang $kelompok): ?string
    {
        if ($this->canVerifikasiDokumenTahap1($kelompok)) {
            return JenisDokumen::TAHAP_1;
        }

        if ($this->canVerifikasiDokumenTahap2($kelompok)) {
            return JenisDokumen::TAHAP_2;
        }

        if (! $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)) {
            return null;
        }

        $status = $kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM;
        $statusTahap2 = $kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM;

        // Saat status kelompok revisi, koordinator masih boleh menyetujui sisa berkas "belum".
        if ($status === KelompokMagang::PEMBERKASAN_REVISI) {
            return JenisDokumen::TAHAP_1;
        }

        if ($status === KelompokMagang::PEMBERKASAN_DISETUJUI
            && $statusTahap2 === KelompokMagang::PEMBERKASAN_TAHAP_2_REVISI) {
            return JenisDokumen::TAHAP_2;
        }

        return null;
    }

    public function canTampilkanVerifikasiSemuaBerkas(KelompokMagang $kelompok): bool
    {
        return $this->resolveTahapVerifikasiAktif($kelompok) !== null;
    }

    /**
     * Setujui semua berkas tahap aktif (1 atau 2) untuk seluruh anggota kelompok.
     * Hanya berkas berstatus "belum" yang diubah; revisi dan diverifikasi tidak disentuh.
     */
    public function verifikasiSemuaBerkas(KelompokMagang $kelompok): int
    {
        $kelompok->loadMissing(['mahasiswas.magang.pemberkasans.jenisDokumen', 'perusahaan']);

        $allowedTahap = $this->resolveTahapVerifikasiAktif($kelompok);
        if ($allowedTahap === null) {
            throw new RuntimeException('Verifikasi pemberkasan tidak dapat dilakukan pada tahap ini.');
        }

        $verifikasiTahap1 = $allowedTahap === JenisDokumen::TAHAP_1;
        $allowedJenisIds = $verifikasiTahap1
            ? JenisDokumen::requiredTahap1Ids((bool) ($kelompok->perusahaan?->wajib_proposal ?? false))
            : JenisDokumen::requiredTahap2Ids();

        $dokumen = [];

        foreach ($kelompok->mahasiswas as $member) {
            foreach ($member->magang?->pemberkasans ?? [] as $pemberkasan) {
                $jenisDokumen = $pemberkasan->jenisDokumen;
                if (! $jenisDokumen || ! $pemberkasan->hasContent()) {
                    continue;
                }

                if (($jenisDokumen->tahap ?? JenisDokumen::TAHAP_1) !== $allowedTahap) {
                    continue;
                }

                $statusVerifikasi = $pemberkasan->status_verifikasi ?? Pemberkasan::VERIFIKASI_BELUM;
                if ($statusVerifikasi !== Pemberkasan::VERIFIKASI_BELUM) {
                    continue;
                }

                $jenisId = (int) $pemberkasan->id_jenis_dokumen;
                $isAllowed = $allowedJenisIds->contains($jenisId)
                    || ($verifikasiTahap1 && $jenisDokumen->isProposalMagang());

                if (! $isAllowed) {
                    continue;
                }

                $dokumen[] = [
                    'id' => (int) $pemberkasan->id,
                    'status_verifikasi' => Pemberkasan::VERIFIKASI_DIVERIFIKASI,
                    'catatan' => '',
                ];
            }
        }

        if ($dokumen === []) {
            throw new RuntimeException('Tidak ada berkas yang dapat diverifikasi. Berkas berstatus Revisi atau sudah Diverifikasi tidak diubah.');
        }

        $this->processSimpanVerifikasiPemberkasan($kelompok, $dokumen);

        return count($dokumen);
    }

    public function processSimpanVerifikasiPemberkasan(KelompokMagang $kelompok, array $dokumen): void
    {
        $kelompok->loadMissing(['mahasiswas.magang', 'perusahaan']);

        $allowedTahap = $this->resolveTahapVerifikasiAktif($kelompok);
        if ($allowedTahap === null) {
            throw new RuntimeException('Verifikasi pemberkasan tidak dapat dilakukan pada tahap ini.');
        }

        $verifikasiTahap1 = $allowedTahap === JenisDokumen::TAHAP_1;

        $allowedMagangIds = $kelompok->mahasiswas
            ->map(fn (Mahasiswa $member) => $member->magang?->id)
            ->filter()
            ->values();

        $allowedJenisIds = $verifikasiTahap1
            ? JenisDokumen::requiredTahap1Ids((bool) ($kelompok->perusahaan?->wajib_proposal ?? false))
            : JenisDokumen::requiredTahap2Ids();

        DB::transaction(function () use ($kelompok, $dokumen, $allowedMagangIds, $allowedJenisIds, $verifikasiTahap1, $allowedTahap) {
            foreach ($dokumen as $item) {
                $pemberkasan = Pemberkasan::query()
                    ->whereKey($item['id'])
                    ->whereIn('id_magang', $allowedMagangIds)
                    ->first();

                if (! $pemberkasan) {
                    throw new RuntimeException('Dokumen pemberkasan tidak ditemukan.');
                }

                $jenisDokumen = JenisDokumen::find($pemberkasan->id_jenis_dokumen);
                if (! $jenisDokumen || ($jenisDokumen->tahap ?? JenisDokumen::TAHAP_1) !== $allowedTahap) {
                    throw new RuntimeException('Dokumen tidak dapat diverifikasi pada tahap ini.');
                }

                if (! $allowedJenisIds->contains((int) $pemberkasan->id_jenis_dokumen)) {
                    if ($allowedTahap !== JenisDokumen::TAHAP_1 || ! $jenisDokumen->isProposalMagang()) {
                        throw new RuntimeException('Dokumen tidak termasuk daftar verifikasi tahap ini.');
                    }
                }

                $status = $item['status_verifikasi'];
                $catatan = trim((string) ($item['catatan'] ?? ''));

                if ($status === Pemberkasan::VERIFIKASI_REVISI && $catatan === '') {
                    throw new RuntimeException('Catatan wajib diisi untuk dokumen yang direvisi.');
                }

                $pemberkasan->update([
                    'status_verifikasi' => $status,
                    'catatan' => $catatan !== '' ? $catatan : null,
                ]);
            }

            if ($verifikasiTahap1) {
                $this->syncKelompokPemberkasanStatus($kelompok);
            } else {
                $this->syncKelompokPemberkasanTahap2Status($kelompok);
            }
        });
    }

    public function syncKelompokPemberkasanStatus(KelompokMagang $kelompok): void
    {
        $this->syncKelompokPemberkasanStatusForTahap($kelompok, JenisDokumen::TAHAP_1);
    }

    public function syncKelompokPemberkasanTahap2Status(KelompokMagang $kelompok): void
    {
        $this->syncKelompokPemberkasanStatusForTahap($kelompok, JenisDokumen::TAHAP_2);
    }

    public function releaseExpiredSlots(): void
    {
        $expiredKelompoks = KelompokMagang::with(['mahasiswaKetua.magang', 'mahasiswas'])
            ->where('status', 'pengajuan')
            ->where('status_pendaftaran_magang', KelompokMagang::STATUS_DISETUJUI)
            ->whereNotNull('slot_locked_until')
            ->where('slot_locked_until', '<', now())
            ->get()
            ->filter(fn (KelompokMagang $kelompok) => ! $this->isPendaftaranPemberkasanComplete($kelompok));

        foreach ($expiredKelompoks as $kelompok) {
            $this->kelompokMagangService->cancelKelompokAndRestoreKuota($kelompok);
        }

        $this->kelompokMagangService->normalizeKuotaKelompok();
    }
}
