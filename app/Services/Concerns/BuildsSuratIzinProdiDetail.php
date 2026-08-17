<?php

namespace App\Services\Concerns;

use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Pemberkasan;
use App\Models\SuratIzinProdi;
use App\Services\PersyaratanMagangService;
use Illuminate\Support\Collection;

trait BuildsSuratIzinProdiDetail
{
    /**
     * @return array{kelompok: KelompokMagang, dokumenAnggota: Collection, canTerbitkan: bool, nomorTerakhir: ?string, riwayatNomor: Collection}
     */
    public function detailForShow(KelompokMagang $kelompokMagang): array
    {
        $kelompokMagang->load([
            'perusahaan',
            'mahasiswas.programStudi.jurusan',
            'mahasiswas.magang.pemberkasans.jenisDokumen',
            'mahasiswas.persyaratanMagangs',
            'mahasiswaKetua.programStudi.jurusan',
            'periodeMagang',
            'suratIzinProdi',
        ]);

        if (! $this->isEligibleForSuratIzinProdi($kelompokMagang)) {
            abort(404);
        }

        $wajibProposal = (bool) ($kelompokMagang->perusahaan?->wajib_proposal ?? false);
        $requiredDocs = JenisDokumen::query()
            ->whereIn('id', JenisDokumen::requiredTahap1Ids($wajibProposal))
            ->orderBy('nama')
            ->get();

        $dokumenAnggota = $kelompokMagang->mahasiswas
            ->sortBy(fn (Mahasiswa $member) => (int) $member->id === (int) $kelompokMagang->id_mahasiswa_ketua ? 0 : 1)
            ->values()
            ->map(function (Mahasiswa $member) use ($requiredDocs, $kelompokMagang) {
                $pemberkasanByDoc = $member->magang?->pemberkasans
                    ?->keyBy(fn (Pemberkasan $item) => (int) $item->id_jenis_dokumen) ?? collect();

                return [
                    'mahasiswa' => $member,
                    'jabatan' => kelompokMagangKeanggotaanLabel($member->id, $kelompokMagang, $kelompokMagang->mahasiswaKetua),
                    'dokumen' => $requiredDocs->map(function (JenisDokumen $doc) use ($pemberkasanByDoc) {
                        $pemberkasan = $pemberkasanByDoc->get((int) $doc->id);
                        $status = $pemberkasan?->status_verifikasi ?? Pemberkasan::VERIFIKASI_BELUM;

                        return [
                            'nama' => $doc->nama,
                            'status' => $status,
                            'badge' => match ($status) {
                                Pemberkasan::VERIFIKASI_DIVERIFIKASI => [
                                    'label' => 'Diverifikasi',
                                    'class' => 'bg-success-subtle text-success',
                                ],
                                Pemberkasan::VERIFIKASI_REVISI => [
                                    'label' => 'Revisi',
                                    'class' => 'bg-warning-subtle text-warning',
                                ],
                                default => [
                                    'label' => 'Belum Diverifikasi',
                                    'class' => 'bg-secondary-subtle text-secondary',
                                ],
                            },
                            'catatan' => $pemberkasan?->catatan,
                        ];
                    })->values(),
                ];
            });

        $jurusanId = $kelompokMagang->mahasiswaKetua?->programStudi?->jurusan_id
            ?? $kelompokMagang->mahasiswas->first()?->programStudi?->jurusan_id;

        $nomorTerakhir = SuratIzinProdi::query()
            ->when($jurusanId, fn ($q) => $q->where('id_jurusan', $jurusanId))
            ->latest('id')
            ->value('nomor_surat');

        $riwayatNomor = SuratIzinProdi::query()
            ->when($jurusanId, fn ($q) => $q->where('id_jurusan', $jurusanId))
            ->latest('id')
            ->limit(5)
            ->pluck('nomor_surat');

        return [
            'kelompok' => $kelompokMagang,
            'dokumenAnggota' => $dokumenAnggota,
            'canTerbitkan' => $kelompokMagang->suratIzinProdi === null
                && filled($kelompokMagang->perusahaan?->alamat),
            'nomorTerakhir' => $nomorTerakhir,
            'riwayatNomor' => $riwayatNomor,
        ];
    }

    public function isEligibleForSuratIzinProdi(KelompokMagang $kelompok): bool
    {
        if ($kelompok->status_pendaftaran_magang !== 'disetujui') {
            return false;
        }

        if (($kelompok->status_pemberkasan_pendaftaran ?? '') !== 'disetujui') {
            return false;
        }

        $kelompok->loadMissing([
            'mahasiswas.magang.pemberkasans.jenisDokumen',
            'mahasiswas.persyaratanMagangs',
        ]);

        if ($kelompok->mahasiswas->isEmpty()) {
            return false;
        }

        $frMg003DocIds = JenisDokumen::query()
            ->where('nama', 'like', '%FR-MG-003%')
            ->pluck('id');

        if ($frMg003DocIds->isEmpty()) {
            return false;
        }

        foreach ($kelompok->mahasiswas as $member) {
            $pemberkasanByDoc = $member->magang?->pemberkasans
                ?->keyBy(fn (Pemberkasan $item) => (int) $item->id_jenis_dokumen) ?? collect();

            $frMg003Verified = $frMg003DocIds->contains(
                function ($docId) use ($pemberkasanByDoc) {
                    $pemberkasan = $pemberkasanByDoc->get((int) $docId);

                    return $pemberkasan
                        && $pemberkasan->status_verifikasi === Pemberkasan::VERIFIKASI_DIVERIFIKASI;
                }
            );

            if (! $frMg003Verified) {
                return false;
            }

            $pendaftaranKodes = collect(array_keys(PersyaratanMagangService::PERSYARATAN['fr_mg_003']['items']));
            $validatedKodes = $member->persyaratanMagangs->pluck('kode')->unique();

            if ($pendaftaranKodes->diff($validatedKodes)->isNotEmpty()) {
                return false;
            }
        }

        return true;
    }
}
