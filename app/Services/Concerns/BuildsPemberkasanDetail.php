<?php

namespace App\Services\Concerns;

use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Magang;
use Illuminate\Support\Collection;

trait BuildsPemberkasanDetail
{
    /**
     * @return array{
     *     dataMagang: object,
     *     magang: ?Magang,
     *     progressSteps: array,
     *     doc: Collection,
     *     docAkhir: Collection,
     *     detailMahasiswa: Mahasiswa,
     *     isMahasiswaView: bool,
     *     verifierRole: ?string,
     *     akhirContext: array
     * }
     */
    public function buildDetailData(Mahasiswa $mahasiswa): array
    {
        $mahasiswa->loadMissing([
            'programStudi.jurusan',
            'magang.periodeMagang',
            'magang.pemberkasans.jenisDokumen',
            'kelompokMagang.perusahaan.pembimbingLapang',
            'kelompokMagang.dosen',
            'kelompokMagang.pembimbingLapang',
            'kelompokMagang.periodeMagang',
        ]);

        $periodeMagang = $mahasiswa->resolvePeriodeMagang();
        $periodeLabel = $periodeMagang ? 'Magang '.$periodeMagang->label : '-';
        $kelompok = $mahasiswa?->kelompokMagang;
        $magang = $mahasiswa?->magang;
        $terdaftarMagang = filled($mahasiswa?->id_kelompok_magang) && $kelompok;
        $isMahasiswa = getInfoLogin()->userable instanceof Mahasiswa;
        $verifierRole = $this->resolveVerifierRole();
        $akhirContext = $this->buildAkhirContext($mahasiswa, $magang);

        $dataMagang = (object) [
            'judul' => 'Laporan dan Pemberkasan Magang Mahasiswa',
            'institusi' => 'Politeknik Negeri Banyuwangi',
            'periode' => $periodeLabel,
            'nama_mahasiswa' => $this->valueOrDash($mahasiswa?->nama_mhs),
            'nim' => $this->valueOrDash($mahasiswa?->nim),
            'jurusan' => $this->valueOrDash($mahasiswa?->programStudi?->jurusan?->nama),
            'program_studi' => $this->valueOrDash($mahasiswa?->programStudi?->nama),
            'perusahaan_magang' => $terdaftarMagang
                ? $this->valueOrDash($kelompok?->perusahaan?->nama_perusahaan)
                : '-',
            'dosen_pembimbing' => $terdaftarMagang
                ? $this->valueOrDash($kelompok?->dosen?->nama_dosen)
                : '-',
            'pembimbing_lapang' => $terdaftarMagang
                ? $this->valueOrDash(resolvePembimbingLapangFromKelompok($kelompok)?->nama_pl)
                : '-',
            'judul_laporan_magang' => $this->valueOrDash($magang?->judul_laporan_magang),
        ];

        $docAkhir = JenisDokumen::dokumenAkhirQuery()
            ->when(
                $magang?->id,
                fn ($query) => $query->with([
                    'pemberkasans' => fn ($relation) => $relation->where('id_magang', $magang->id),
                ])
            )
            ->get();

        return [
            'dataMagang' => $dataMagang,
            'magang' => $magang,
            'progressSteps' => $this->buildProgressSteps($kelompok, $magang),
            'doc' => $this->buildDokumenList($magang),
            'docAkhir' => $docAkhir,
            'detailMahasiswa' => $mahasiswa,
            'isMahasiswaView' => $isMahasiswa,
            'verifierRole' => $verifierRole,
            'akhirContext' => $akhirContext,
        ];
    }

    public function buildDokumenList(?Magang $magang): Collection
    {
        $magangId = $magang?->id;

        return JenisDokumen::query()
            ->when(
                $magangId,
                fn ($query) => $query->with([
                    'pemberkasans' => fn ($relation) => $relation->where('id_magang', $magangId),
                ])
            )
            ->orderBy('id')
            ->get();
    }

    public function buildProgressSteps(?KelompokMagang $kelompok, ?Magang $magang): array
    {
        $pendaftaran = $this->resolvePendaftaranStep($kelompok);
        $pendaftaranComplete = $pendaftaran['state'] === 'completed';

        $akhirStatus = $magang?->isSelesaiMagang()
            ? 'disetujui'
            : ($magang?->status_pemberkasan_akhir ?? 'belum');
        $pemberkasanAkhir = $this->resolvePemberkasanStatusStep($akhirStatus, $pendaftaranComplete);

        $selesaiMagang = $this->resolvePemberkasanStatusStep(
            $magang?->isSelesaiMagang() ? 'disetujui' : 'belum',
            $pendaftaranComplete
        );

        return [
            array_merge($pendaftaran, ['label' => 'Pendaftaran Magang']),
            array_merge($pemberkasanAkhir, ['label' => 'Pemberkasan Akhir']),
            array_merge($selesaiMagang, ['label' => 'Selesai Magang']),
        ];
    }

    protected function resolvePendaftaranStep(?KelompokMagang $kelompok): array
    {
        if (! $kelompok) {
            return $this->progressStep('pending');
        }

        if ($kelompok->id_dosen) {
            return $this->progressStep('completed');
        }

        return match ($kelompok->status_pendaftaran_magang) {
            'disetujui', 'menunggu_persetujuan' => $this->progressStep('in_progress'),
            'ditolak' => $this->progressStep('rejected'),
            default => $this->progressStep('pending'),
        };
    }

    protected function resolvePemberkasanStatusStep(?string $status, bool $previousComplete): array
    {
        if (! $previousComplete) {
            return $this->progressStep('pending');
        }

        return match ($status) {
            'disetujui' => $this->progressStep('completed'),
            'menunggu', 'revisi' => $this->progressStep('in_progress'),
            default => $this->progressStep('in_progress'),
        };
    }

    protected function progressStep(string $state): array
    {
        return match ($state) {
            'completed' => [
                'state' => 'completed',
                'border_class' => 'border-success bg-soft-success text-success',
                'icon_class' => 'bx-check',
                'status_text' => 'Selesai',
            ],
            'in_progress' => [
                'state' => 'in_progress',
                'border_class' => 'border-primary bg-soft-primary text-primary',
                'icon_class' => 'bx-timer',
                'status_text' => 'Sedang Berlangsung',
            ],
            'rejected' => [
                'state' => 'rejected',
                'border_class' => 'border-danger bg-soft-danger text-danger',
                'icon_class' => 'bx-x',
                'status_text' => 'Ditolak',
            ],
            default => [
                'state' => 'pending',
                'border_class' => 'border-secondary bg-soft-secondary text-secondary',
                'icon_class' => 'bx-timer',
                'status_text' => '',
            ],
        };
    }

    protected function valueOrDash(mixed $value): string
    {
        if ($value === null) {
            return '-';
        }

        if (is_string($value) && trim($value) === '') {
            return '-';
        }

        return (string) $value;
    }
}
