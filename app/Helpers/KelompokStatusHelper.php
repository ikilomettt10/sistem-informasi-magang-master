<?php

use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Pemberkasan;

if (! function_exists('isPendaftaranPemberkasanCompleteKelompok')) {
    function isPendaftaranPemberkasanCompleteKelompok(KelompokMagang $kelompok): bool
    {
        if ($kelompok->status_pendaftaran_magang !== KelompokMagang::STATUS_DISETUJUI) {
            return false;
        }

        $kelompok->loadMissing(['mahasiswas', 'perusahaan']);
        $requiredDocs = JenisDokumen::requiredTahap1Ids((bool) ($kelompok->perusahaan?->wajib_proposal ?? false));
        $total = $requiredDocs->count();

        if ($kelompok->mahasiswas->isEmpty() || $total === 0) {
            return false;
        }

        foreach ($kelompok->mahasiswas as $member) {
            $member->loadMissing('magang');
            $magang = $member->magang;

            $uploaded = $magang
                ? Pemberkasan::where('id_magang', $magang->id)
                    ->whereIn('id_jenis_dokumen', $requiredDocs)
                    ->count()
                : 0;

            if ($uploaded < $total) {
                return false;
            }
        }

        return true;
    }
}

if (! function_exists('pendaftaranMagangStatusLabel')) {
    function pendaftaranMagangStatusLabel(KelompokMagang $kelompok): array
    {
        return match ($kelompok->status_pendaftaran_magang) {
            KelompokMagang::STATUS_BELUM_PENGAJUAN => [
                'label' => 'Belum Melakukan Pengajuan Pendaftaran',
                'class' => 'bg-secondary-subtle text-secondary',
            ],
            KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN => [
                'label' => 'Menunggu Persetujuan Koordinator Magang',
                'class' => 'bg-warning-subtle text-warning',
            ],
            KelompokMagang::STATUS_DITOLAK => [
                'label' => 'Pengajuan Ditolak',
                'class' => 'bg-danger-subtle text-danger',
            ],
            KelompokMagang::STATUS_DISETUJUI => match ($kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM) {
                KelompokMagang::PEMBERKASAN_MENUNGGU_VERIFIKASI => [
                    'label' => 'Pengajuan Tahap 1',
                    'class' => 'bg-info-subtle text-info',
                ],
                KelompokMagang::PEMBERKASAN_DISETUJUI => pendaftaranMagangStatusSetelahPemberkasanAwal($kelompok),
                KelompokMagang::PEMBERKASAN_REVISI => [
                    'label' => 'Revisi Pemberkasan Tahap 1',
                    'class' => 'bg-danger-subtle text-danger',
                ],
                default => isPendaftaranPemberkasanCompleteKelompok($kelompok)
                    ? [
                        'label' => 'Pemberkasan Tahap 1 Siap Diajukan',
                        'class' => 'bg-primary-subtle text-primary',
                    ]
                    : [
                        'label' => 'Pengajuan Tahap 1',
                        'class' => 'bg-warning-subtle text-warning',
                    ],
            },
            default => kelompokMagangStatusLabel($kelompok->status),
        };
    }
}

if (! function_exists('pendaftaranMagangStatusSetelahPemberkasanAwal')) {
    function pendaftaranMagangStatusSetelahPemberkasanAwal(KelompokMagang $kelompok): array
    {
        $statusTahap2 = $kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM;
        if ($statusTahap2 === KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI) {
            return [
                'label' => 'Selesai Pendaftaran',
                'class' => 'bg-success-subtle text-success',
            ];
        }

        return match ($statusTahap2) {
            KelompokMagang::PEMBERKASAN_TAHAP_2_MENUNGGU_VERIFIKASI => [
                'label' => 'Pengajuan Tahap 2',
                'class' => 'bg-info-subtle text-info',
            ],
            KelompokMagang::PEMBERKASAN_TAHAP_2_REVISI => [
                'label' => 'Revisi Pemberkasan Tahap 2',
                'class' => 'bg-danger-subtle text-danger',
            ],
            default => [
                'label' => 'Pengajuan Tahap 2',
                'class' => 'bg-success-subtle text-success',
            ],
        };
    }
}

if (! function_exists('kelompokMagangStatusLabel')) {
    function kelompokMagangStatusLabel(?string $status): array
    {
        return match ($status) {
            'pengajuan' => [
                'label' => 'Pengajuan',
                'class' => 'bg-warning-subtle text-warning',
            ],
            'berjalan' => [
                'label' => 'Berjalan',
                'class' => 'bg-primary-subtle text-primary',
            ],
            'selesai' => [
                'label' => 'Selesai',
                'class' => 'bg-success-subtle text-success',
            ],
            'ditolak' => [
                'label' => 'Ditolak',
                'class' => 'bg-danger-subtle text-danger',
            ],
            default => [
                'label' => '-',
                'class' => 'bg-secondary-subtle text-secondary',
            ],
        };
    }
}

if (! function_exists('kelompokMagangKeanggotaanLabel')) {
    function kelompokMagangKeanggotaanLabel(int $mahasiswaId, ?KelompokMagang $kelompok, ?Mahasiswa $pendaftar = null): string
    {
        $ketuaId = $kelompok?->id_mahasiswa_ketua ?? $pendaftar?->id;

        if (! $ketuaId) {
            return 'Anggota';
        }

        return $mahasiswaId === $ketuaId ? 'Ketua' : 'Anggota';
    }
}
