<?php

namespace App\Services\Concerns;

use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Pemberkasan;
use Illuminate\Support\Collection;

/**
 * Konfigurasi + inti sync tahap 1/2 pemberkasan pendaftaran.
 * Public wrappers tetap di PemberkasanPendaftaranService (nama API tidak berubah).
 */
trait ResolvesPemberkasanPendaftaranTahap
{
    /**
     * @return array{
     *     status_column: string,
     *     belum: string,
     *     menunggu: string,
     *     revisi: string,
     *     disetujui: string,
     *     extra_on_all_verified: array<string, mixed>,
     *     load_perusahaan: bool
     * }
     */
    protected function tahapConfig(string $tahap): array
    {
        return match ($tahap) {
            JenisDokumen::TAHAP_2 => [
                'status_column' => 'status_pemberkasan_tahap_2',
                'belum' => KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM,
                'menunggu' => KelompokMagang::PEMBERKASAN_TAHAP_2_MENUNGGU_VERIFIKASI,
                'revisi' => KelompokMagang::PEMBERKASAN_TAHAP_2_REVISI,
                'disetujui' => KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI,
                'extra_on_all_verified' => ['status' => 'berjalan'],
                'load_perusahaan' => false,
            ],
            default => [
                'status_column' => 'status_pemberkasan_pendaftaran',
                'belum' => KelompokMagang::PEMBERKASAN_BELUM,
                'menunggu' => KelompokMagang::PEMBERKASAN_MENUNGGU_VERIFIKASI,
                'revisi' => KelompokMagang::PEMBERKASAN_REVISI,
                'disetujui' => KelompokMagang::PEMBERKASAN_DISETUJUI,
                'extra_on_all_verified' => [],
                'load_perusahaan' => true,
            ],
        };
    }

    protected function requiredDocsForTahap(string $tahap, KelompokMagang $kelompok): Collection
    {
        if ($tahap === JenisDokumen::TAHAP_2) {
            return JenisDokumen::requiredTahap2Ids();
        }

        $wajibProposal = (bool) ($kelompok->perusahaan?->wajib_proposal ?? false);

        return JenisDokumen::requiredTahap1Ids($wajibProposal);
    }

    protected function syncStatusSetelahReuploadRevisiForTahap(KelompokMagang $kelompok, string $tahap): void
    {
        $config = $this->tahapConfig($tahap);
        $relations = $config['load_perusahaan']
            ? ['mahasiswas.magang.pemberkasans', 'perusahaan']
            : ['mahasiswas.magang.pemberkasans'];
        $kelompok->loadMissing($relations);
        $requiredDocs = $this->requiredDocsForTahap($tahap, $kelompok);

        foreach ($kelompok->mahasiswas as $member) {
            $pemberkasanByDoc = $member->magang?->pemberkasans
                ?->keyBy(fn (Pemberkasan $item) => (int) $item->id_jenis_dokumen) ?? collect();

            foreach ($requiredDocs as $jenisDokumenId) {
                $pemberkasan = $pemberkasanByDoc->get((int) $jenisDokumenId);
                if (($pemberkasan?->status_verifikasi ?? '') === Pemberkasan::VERIFIKASI_REVISI) {
                    return;
                }
            }
        }

        $kelompok->update([$config['status_column'] => $config['belum']]);
    }

    protected function syncKelompokPemberkasanStatusForTahap(KelompokMagang $kelompok, string $tahap): void
    {
        $config = $this->tahapConfig($tahap);
        $relations = $config['load_perusahaan']
            ? ['mahasiswas.magang.pemberkasans', 'perusahaan']
            : ['mahasiswas.magang.pemberkasans'];
        $kelompok->loadMissing($relations);
        $requiredDocs = $this->requiredDocsForTahap($tahap, $kelompok);

        if ($requiredDocs->isEmpty()) {
            return;
        }

        $hasRevisi = false;
        $allVerified = true;

        foreach ($kelompok->mahasiswas as $member) {
            $pemberkasanByDoc = $member->magang?->pemberkasans
                ?->keyBy(fn (Pemberkasan $pemberkasan) => (int) $pemberkasan->id_jenis_dokumen) ?? collect();

            foreach ($requiredDocs as $jenisDokumenId) {
                $pemberkasan = $pemberkasanByDoc->get((int) $jenisDokumenId);

                if (! $pemberkasan) {
                    $allVerified = false;
                    continue;
                }

                $status = $pemberkasan->status_verifikasi ?? Pemberkasan::VERIFIKASI_BELUM;

                if ($status === Pemberkasan::VERIFIKASI_REVISI) {
                    $hasRevisi = true;
                    $allVerified = false;
                } elseif ($status !== Pemberkasan::VERIFIKASI_DIVERIFIKASI) {
                    $allVerified = false;
                }
            }
        }

        if ($hasRevisi) {
            $kelompok->update([$config['status_column'] => $config['revisi']]);

            return;
        }

        if ($allVerified) {
            $kelompok->update(array_merge(
                [$config['status_column'] => $config['disetujui']],
                $config['extra_on_all_verified']
            ));

            return;
        }

        $kelompok->update([$config['status_column'] => $config['menunggu']]);
    }

    protected function isPendaftaranPemberkasanCompleteForTahap(KelompokMagang $kelompok, string $tahap): bool
    {
        if ($tahap === JenisDokumen::TAHAP_1) {
            if (! $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)) {
                return false;
            }
        } elseif (! $this->isPemberkasanPendaftaranDisetujui($kelompok)) {
            return false;
        }

        $kelompok->loadMissing('mahasiswas');

        if ($kelompok->mahasiswas->isEmpty()) {
            return false;
        }

        if ($tahap === JenisDokumen::TAHAP_2) {
            $requiredDocs = JenisDokumen::requiredTahap2Ids();
            if ($requiredDocs->isEmpty()) {
                return false;
            }
        }

        foreach ($kelompok->mahasiswas as $member) {
            if ($tahap === JenisDokumen::TAHAP_1) {
                if (! $this->isMemberPemberkasanPendaftaranComplete($member)) {
                    return false;
                }
            } else {
                $progress = $this->getMemberPemberkasanPendaftaranProgress($member, JenisDokumen::TAHAP_2);
                if (! $progress['is_complete']) {
                    return false;
                }
            }
        }

        return true;
    }

    protected function canAjukanKelengkapanForTahap(KelompokMagang $kelompok, Mahasiswa $mahasiswa, string $tahap): bool
    {
        $config = $this->tahapConfig($tahap);

        if ($tahap === JenisDokumen::TAHAP_1) {
            if (! $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)) {
                return false;
            }
        } elseif (! $this->isPemberkasanPendaftaranDisetujui($kelompok)) {
            return false;
        }

        if (! $this->kelompokMagangService->isKetua($kelompok, $mahasiswa)) {
            return false;
        }

        if (! $this->isPendaftaranPemberkasanCompleteForTahap($kelompok, $tahap)) {
            return false;
        }

        $status = $kelompok->{$config['status_column']} ?? $config['belum'];

        return in_array($status, [$config['belum'], $config['revisi']], true);
    }

    protected function isPemberkasanLockedForTahap(KelompokMagang $kelompok, string $tahap): bool
    {
        $config = $this->tahapConfig($tahap);

        return in_array(
            $kelompok->{$config['status_column']} ?? $config['belum'],
            [$config['menunggu'], $config['disetujui']],
            true
        );
    }

    protected function ajukanKelengkapanForTahap(KelompokMagang $kelompok, Mahasiswa $mahasiswa, string $tahap): void
    {
        if (! $this->canAjukanKelengkapanForTahap($kelompok, $mahasiswa, $tahap)) {
            $message = $tahap === JenisDokumen::TAHAP_2
                ? 'Pemberkasan tahap kedua belum dapat diajukan.'
                : 'Kelengkapan pemberkasan belum dapat diajukan.';
            throw new \RuntimeException($message);
        }

        $config = $this->tahapConfig($tahap);
        $kelompok->update([
            $config['status_column'] => $config['menunggu'],
        ]);
    }
}
