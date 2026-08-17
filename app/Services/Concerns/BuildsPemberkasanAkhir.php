<?php

namespace App\Services\Concerns;

use App\Models\Dosen;
use App\Models\JenisDokumen;
use App\Models\Jurusan;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Magang;
use App\Models\Pemberkasan;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

trait BuildsPemberkasanAkhir
{
    public function buildAkhirContext(Mahasiswa $mahasiswa, ?Magang $magang): array
    {
        $kelompok = $mahasiswa->kelompokMagang;
        $periode = $kelompok?->periodeMagang
            ?? $magang?->periodeMagang
            ?? $mahasiswa->resolvePeriodeMagang();

        $windowAktif = (bool) $periode?->isWindowPemberkasanAktif();
        $requiredIds = JenisDokumen::requiredAkhirIds();
        $pemberkasans = $magang?->pemberkasans ?? collect();
        $akhirDocs = $pemberkasans->whereIn('id_jenis_dokumen', $requiredIds);
        $hasRevisi = $akhirDocs->contains(fn (Pemberkasan $item) => $item->isRevisiAkhir());
        $uploadedCount = $akhirDocs->filter(fn (Pemberkasan $item) => $item->hasContent())->count();
        $lengkap = $requiredIds->isNotEmpty() && $uploadedCount >= $requiredIds->count();
        $diajukan = (bool) $magang?->isPemberkasanAkhirDiajukan();

        return [
            'window_aktif' => $windowAktif,
            'has_revisi' => $hasRevisi,
            'lengkap' => $lengkap,
            'diajukan' => $diajukan,
            'uploaded' => $uploadedCount,
            'total' => $requiredIds->count(),
            'can_upload_any' => $windowAktif || $hasRevisi,
            'can_ajukan' => ($windowAktif || $hasRevisi) && $lengkap && ! $diajukan,
            // Tetap boleh verifikasi dokumen lain meski ada yang berstatus revisi.
            'can_verifikasi' => $diajukan
                || in_array($magang?->status_pemberkasan_akhir, ['menunggu', 'revisi', 'disetujui'], true),
        ];
    }

    public function canUploadDokumenAkhir(array $context, ?Pemberkasan $existing): bool
    {
        if (! $context['can_upload_any']) {
            return false;
        }

        // Sudah diverifikasi Admin Prodi: mahasiswa tidak boleh ganti.
        if ($existing && $existing->status_verifikasi_admin === Pemberkasan::VERIFIKASI_DIVERIFIKASI) {
            return false;
        }

        // Setelah diajukan: terkunci, kecuali dokumen yang direvisi.
        if ($context['diajukan']) {
            return $existing?->isRevisiAkhir() ?? false;
        }

        // Belum diajukan: boleh unggah maupun ganti (kecuali yang sudah diverifikasi di atas).
        return true;
    }

    public function ensureMagang(Mahasiswa $mahasiswa): Magang
    {
        $periodeId = $mahasiswa->kelompokMagang?->id_periode_magang
            ?? $mahasiswa->resolvePeriodeMagang()?->id;

        if (! $periodeId) {
            throw new RuntimeException('Periode Magang mahasiswa belum tersedia.');
        }

        $magang = Magang::firstOrCreate(
            [
                'id_mahasiswa' => $mahasiswa->id,
                'id_periode_magang' => $periodeId,
            ],
            [
                'status_pemberkasan_awal' => 'belum',
                'status_pemberkasan_akhir' => 'belum',
            ]
        );

        $magang->load('pemberkasans');

        return $magang;
    }

    /**
     * @param  array{id_jenis_dokumen: int, link_url?: string|null, dokumen?: UploadedFile|null}  $data
     */
    public function uploadAkhir(Mahasiswa $mahasiswa, array $data): void
    {
        $jenisDokumen = JenisDokumen::findOrFail((int) $data['id_jenis_dokumen']);
        if (! $jenisDokumen->isTahapAkhir()) {
            throw new RuntimeException('Dokumen tidak termasuk pemberkasan akhir.');
        }

        $magang = $this->ensureMagang($mahasiswa);
        $context = $this->buildAkhirContext($mahasiswa, $magang);
        $existing = $magang->pemberkasans
            ->firstWhere('id_jenis_dokumen', $jenisDokumen->id);

        if (! $this->canUploadDokumenAkhir($context, $existing)) {
            throw new RuntimeException('Dokumen tidak dapat diunggah pada kondisi saat ini.');
        }

        if ($jenisDokumen->isLink()) {
            $url = $data['link_url'] ?? null;
            Pemberkasan::updateOrCreate(
                [
                    'id_magang' => $magang->id,
                    'id_jenis_dokumen' => $jenisDokumen->id,
                ],
                [
                    'nama_file' => 'link',
                    'link_url' => $url,
                    'status_verifikasi' => Pemberkasan::VERIFIKASI_BELUM,
                    'catatan' => null,
                    'status_verifikasi_admin' => Pemberkasan::VERIFIKASI_BELUM,
                    'catatan_admin' => null,
                    'status_verifikasi_koordinator' => Pemberkasan::VERIFIKASI_BELUM,
                    'catatan_koordinator' => null,
                ]
            );
        } else {
            /** @var UploadedFile $file */
            $file = $data['dokumen'];
            $maxKb = max(1, (int) $jenisDokumen->max_ukuran);
            if ($file->getSize() > ($maxKb * 1024)) {
                throw new RuntimeException("Ukuran file melebihi batas {$maxKb} KB.");
            }

            $filename = Str::slug($jenisDokumen->nama).'-'.$mahasiswa->nim.'-'.time().'.'.$file->getClientOriginalExtension();
            $directory = public_path('storage/files/pemberkasan');
            File::ensureDirectoryExists($directory);

            if ($existing?->nama_file && $existing->nama_file !== 'link') {
                $oldPath = $directory.DIRECTORY_SEPARATOR.$existing->nama_file;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file->move($directory, $filename);

            Pemberkasan::updateOrCreate(
                [
                    'id_magang' => $magang->id,
                    'id_jenis_dokumen' => $jenisDokumen->id,
                ],
                [
                    'nama_file' => $filename,
                    'link_url' => null,
                    'status_verifikasi' => Pemberkasan::VERIFIKASI_BELUM,
                    'catatan' => null,
                    'status_verifikasi_admin' => Pemberkasan::VERIFIKASI_BELUM,
                    'catatan_admin' => null,
                    'status_verifikasi_koordinator' => Pemberkasan::VERIFIKASI_BELUM,
                    'catatan_koordinator' => null,
                ]
            );
        }

        if ($magang->isPemberkasanAkhirDiajukan()) {
            $magang->update([
                'diajukan_pemberkasan_akhir_at' => null,
                'status_pemberkasan_akhir' => 'belum',
            ]);
        } else {
            $magang->syncStatusPemberkasanAkhir();
        }
    }

    public function ajukanAkhir(Mahasiswa $mahasiswa): void
    {
        $magang = $this->ensureMagang($mahasiswa);
        $context = $this->buildAkhirContext($mahasiswa, $magang);

        if (! $context['window_aktif'] && ! $context['has_revisi']) {
            throw new RuntimeException('Pengajuan hanya dapat dilakukan pada masa pemberkasan.');
        }

        $requiredIds = JenisDokumen::requiredAkhirIds();
        $uploaded = $magang->pemberkasans
            ->whereIn('id_jenis_dokumen', $requiredIds)
            ->filter(fn (Pemberkasan $item) => $item->hasContent())
            ->count();

        if ($uploaded < $requiredIds->count()) {
            throw new RuntimeException('Semua dokumen pemberkasan akhir wajib dilengkapi sebelum diajukan.');
        }

        $magang->update([
            'diajukan_pemberkasan_akhir_at' => now(),
            'status_pemberkasan_akhir' => 'menunggu',
        ]);
    }

    /**
     * Setujui semua dokumen pemberkasan akhir yang sudah diunggah untuk role verifier saat ini.
     */
    public function verifikasiSemuaAkhir(Mahasiswa $mahasiswa, string $role): int
    {
        $mahasiswa->loadMissing('magang.pemberkasans.jenisDokumen');
        $magang = $mahasiswa->magang;
        if (! $magang) {
            throw new RuntimeException('Data Magang belum tersedia.');
        }

        $context = $this->buildAkhirContext($mahasiswa, $magang);
        if (! ($context['can_verifikasi'] ?? false)) {
            throw new RuntimeException('Verifikasi pemberkasan akhir tidak dapat dilakukan pada tahap ini.');
        }

        if (! $magang->isPemberkasanAkhirDiajukan() && $magang->status_pemberkasan_akhir === 'belum') {
            throw new RuntimeException('Mahasiswa belum mengajukan pemberkasan akhir.');
        }

        $requiredIds = JenisDokumen::requiredAkhirIds();
        $items = $magang->pemberkasans
            ->whereIn('id_jenis_dokumen', $requiredIds)
            ->filter(function (Pemberkasan $item) use ($role) {
                if (! $item->hasContent()) {
                    return false;
                }

                $status = $role === 'admin'
                    ? ($item->status_verifikasi_admin ?? Pemberkasan::VERIFIKASI_BELUM)
                    : ($item->status_verifikasi_koordinator ?? Pemberkasan::VERIFIKASI_BELUM);

                // Hanya berkas "belum" yang diverifikasi massal; revisi & diverifikasi tidak disentuh.
                return $status === Pemberkasan::VERIFIKASI_BELUM;
            })
            ->values();

        if ($items->isEmpty()) {
            throw new RuntimeException('Tidak ada berkas pemberkasan akhir yang dapat diverifikasi. Berkas berstatus Revisi atau sudah Diverifikasi tidak diubah.');
        }

        DB::transaction(function () use ($items, $role, $magang) {
            foreach ($items as $pemberkasan) {
                if ($role === 'admin') {
                    $pemberkasan->update([
                        'status_verifikasi_admin' => Pemberkasan::VERIFIKASI_DIVERIFIKASI,
                        'catatan_admin' => null,
                        'status_verifikasi' => Pemberkasan::VERIFIKASI_DIVERIFIKASI,
                        'catatan' => null,
                    ]);
                } else {
                    $pemberkasan->update([
                        'status_verifikasi_koordinator' => Pemberkasan::VERIFIKASI_DIVERIFIKASI,
                        'catatan_koordinator' => null,
                    ]);
                }
            }

            $magang->refresh();
            $magang->load('pemberkasans');
            $magang->syncStatusPemberkasanAkhir();
        });

        $mahasiswa->loadMissing('kelompokMagang');
        $mahasiswa->kelompokMagang?->syncStatusSelesai();

        return $items->count();
    }

    /**
     * @param  array{id_pemberkasan: int, status: string, catatan?: string|null}  $data
     */
    public function verifikasiAkhir(Mahasiswa $mahasiswa, array $data, string $role): void
    {
        $magang = $mahasiswa->magang;
        if (! $magang) {
            throw new RuntimeException('Data Magang belum tersedia.');
        }

        if (! $magang->isPemberkasanAkhirDiajukan() && $magang->status_pemberkasan_akhir === 'belum') {
            throw new RuntimeException('Mahasiswa belum mengajukan pemberkasan akhir.');
        }

        $pemberkasan = Pemberkasan::with('jenisDokumen')
            ->where('id_magang', $magang->id)
            ->where('id', (int) $data['id_pemberkasan'])
            ->firstOrFail();

        if (! $pemberkasan->jenisDokumen?->isTahapAkhir()) {
            throw new RuntimeException('Dokumen tidak termasuk pemberkasan akhir.');
        }

        $status = $data['status'];
        $catatan = $data['catatan'] ?? null;

        if ($status === Pemberkasan::VERIFIKASI_REVISI && ! filled($catatan)) {
            throw new RuntimeException('Catatan wajib diisi saat menolak dokumen.');
        }

        DB::transaction(function () use ($role, $pemberkasan, $status, $catatan, $magang) {
            if ($role === 'admin') {
                $pemberkasan->update([
                    'status_verifikasi_admin' => $status,
                    'catatan_admin' => $catatan,
                    'status_verifikasi' => $status === Pemberkasan::VERIFIKASI_DIVERIFIKASI
                        ? Pemberkasan::VERIFIKASI_DIVERIFIKASI
                        : ($status === Pemberkasan::VERIFIKASI_REVISI ? Pemberkasan::VERIFIKASI_REVISI : Pemberkasan::VERIFIKASI_BELUM),
                    'catatan' => $catatan,
                ]);
            } else {
                $pemberkasan->update([
                    'status_verifikasi_koordinator' => $status,
                    'catatan_koordinator' => $catatan,
                ]);
            }

            if ($status === Pemberkasan::VERIFIKASI_REVISI) {
                $magang->update([
                    'diajukan_pemberkasan_akhir_at' => null,
                    'status_pemberkasan_akhir' => 'revisi',
                ]);
            } else {
                $magang->refresh();
                $magang->load('pemberkasans');
                $magang->syncStatusPemberkasanAkhir();
            }
        });

        $mahasiswa->loadMissing('kelompokMagang');
        $mahasiswa->kelompokMagang?->syncStatusSelesai();
    }

    public function resolveDokumenLinkUrl(Mahasiswa $mahasiswa, JenisDokumen $jenisDokumen): string
    {
        $mahasiswa->loadMissing('magang.pemberkasans');
        $pemberkasan = $mahasiswa->magang?->pemberkasans
            ?->firstWhere('id_jenis_dokumen', $jenisDokumen->id);
        $fileUrl = $pemberkasan?->link_url;

        if (! $fileUrl) {
            abort(404, 'Link dokumen belum diisi.');
        }

        return $fileUrl;
    }

    public function resolveDokumenFilePath(Mahasiswa $mahasiswa, JenisDokumen $jenisDokumen): array
    {
        $mahasiswa->loadMissing('magang.pemberkasans');
        $pemberkasan = $mahasiswa->magang?->pemberkasans
            ?->firstWhere('id_jenis_dokumen', $jenisDokumen->id);

        if (! $pemberkasan || $jenisDokumen->isLink() || ! $pemberkasan->hasContent()) {
            abort(404, 'Dokumen belum diunggah.');
        }

        $path = public_path('storage/files/pemberkasan/'.$pemberkasan->nama_file);

        if (! is_file($path)) {
            $fallback = storage_path('app/public/files/pemberkasan/'.$pemberkasan->nama_file);
            if (is_file($fallback)) {
                File::ensureDirectoryExists(dirname($path));
                File::copy($fallback, $path);
            }
        }

        if (! is_file($path)) {
            abort(404, 'Berkas dokumen tidak ditemukan.');
        }

        return [
            'path' => $path,
            'filename' => $pemberkasan->nama_file,
        ];
    }
}
