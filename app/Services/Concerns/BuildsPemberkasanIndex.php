<?php

namespace App\Services\Concerns;

use App\Models\Jurusan;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Magang;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;

trait BuildsPemberkasanIndex
{
    public function listForIndex(array $filters): array
    {
        $query = Mahasiswa::with(['programStudi', 'magang.pemberkasans', 'kelompokMagang']);

        $prodiScopeIds = $this->adminProdiProdiIds();
        if ($prodiScopeIds->isNotEmpty()) {
            $query->whereIn('id_program_studi', $prodiScopeIds);
        }

        $filterProdi = $filters['program_studi'] ?? null;
        if (filled($filterProdi) && $filterProdi !== 'semua') {
            if ($prodiScopeIds->isNotEmpty() && ! $prodiScopeIds->contains((int) $filterProdi)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->where('id_program_studi', $filterProdi);
            }
        }

        $filterPeriode = $filters['periode'] ?? null;
        if (filled($filterPeriode) && $filterPeriode !== 'semua') {
            $periodeFilter = PeriodeMagang::find($filterPeriode);
            if ($periodeFilter) {
                $query->where('tahun_akademik', $periodeFilter->tahun_akademik)
                    ->whereHas('programStudi', fn ($q) => $q->where('jurusan_id', $periodeFilter->id_jurusan));
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $periodeQuery = PeriodeMagang::with('jurusan')->where('is_active', true);

        if ($jurusanScope = $this->adminProdiJurusanId()) {
            $periodeQuery->where('id_jurusan', $jurusanScope);
        } elseif (filled($filterProdi) && $filterProdi !== 'semua') {
            $programStudi = ProgramStudi::find($filterProdi);

            if ($programStudi) {
                $periodeQuery->where('id_jurusan', $programStudi->jurusan_id);
            }
        }

        $mahasiswaList = $query
            ->orderBy('nama_mhs')
            ->get()
            ->map(function (Mahasiswa $mahasiswa) {
                $mahasiswa->setAttribute(
                    'pemberkasan_status',
                    $this->resolveStatusPemberkasan($mahasiswa->magang)
                );

                return $mahasiswa;
            });

        $filterStatus = $filters['status'] ?? null;
        if (filled($filterStatus) && $filterStatus !== 'semua') {
            $mahasiswaList = $mahasiswaList
                ->where('pemberkasan_status.stage', $filterStatus)
                ->values();
        }

        $prodiList = $prodiScopeIds->isNotEmpty()
            ? ProgramStudi::with('jurusan')->whereIn('id', $prodiScopeIds)->orderBy('nama')->get()
            : ProgramStudi::with('jurusan')->orderBy('nama')->get();

        $canExport = in_array(session('switchRoles'), ['Super_Admin', 'Koordinator_Magang', 'Admin_prodi'], true);

        return [
            'mahasiswaList' => $mahasiswaList,
            'prodi' => $prodiList,
            'periode' => $periodeQuery->get(),
            'kelompok' => KelompokMagang::orderBy('nama_kelompok')->get(),
            'canExport' => $canExport,
            'exportJurusan' => $canExport && session('switchRoles') === 'Super_Admin'
                ? Jurusan::orderBy('nama')->get()
                : collect(),
            'exportProdi' => $canExport ? $prodiList : collect(),
            'isSuperAdminExport' => session('switchRoles') === 'Super_Admin',
        ];
    }

    /**
     * @return array{label: string, class: string, stage: string}
     */
    public function resolveStatusPemberkasan(?Magang $magang): array
    {
        if (! $magang) {
            return [
                'label' => 'Belum Memulai',
                'class' => 'bg-secondary-subtle text-secondary',
                'stage' => 'belum',
            ];
        }

        if ($magang->isSelesaiMagang() || $magang->status_pemberkasan_akhir === 'disetujui') {
            return $this->statusBadge('disetujui', 'Selesai Magang')
                + ['stage' => 'selesai'];
        }

        if ($magang->status_pemberkasan_akhir !== 'belum') {
            return $this->statusBadge($magang->status_pemberkasan_akhir, 'Pemberkasan Akhir')
                + ['stage' => 'akhir'];
        }

        return [
            'label' => 'Belum Melengkapi',
            'class' => 'bg-secondary-subtle text-secondary',
            'stage' => 'belum',
        ];
    }

    /**
     * @return array{label: string, class: string}
     */
    public function statusBadge(string $status, string $tahap): array
    {
        return match ($status) {
            'disetujui' => [
                'label' => $tahap.' Disetujui',
                'class' => 'bg-success-subtle text-success',
            ],
            'menunggu' => [
                'label' => $tahap.' Menunggu',
                'class' => 'bg-warning-subtle text-warning',
            ],
            'revisi' => [
                'label' => $tahap.' Revisi',
                'class' => 'bg-danger-subtle text-danger',
            ],
            default => [
                'label' => 'Belum Melengkapi',
                'class' => 'bg-secondary-subtle text-secondary',
            ],
        };
    }

    /**
     * Jumlah mahasiswa pemberkasan akhir yang menunggu aksi verifier.
     * admin = belum selesai verifikasi Admin Prodi
     * koordinator = Admin Prodi sudah selesai, Koor Magang belum
     */
    public function countPendingForVerifier(string $role, ?int $jurusanId = null): int
    {
        $query = Mahasiswa::query()
            ->whereHas('magang', function ($q) {
                $q->whereIn('status_pemberkasan_akhir', ['menunggu', 'revisi']);
            })
            ->with(['magang.pemberkasans'])
            ->when(
                $jurusanId,
                fn ($q) => $q->whereHas(
                    'programStudi',
                    fn ($sq) => $sq->where('jurusan_id', $jurusanId)
                )
            );

        return $query->get()
            ->filter(function (Mahasiswa $mahasiswa) use ($role) {
                $magang = $mahasiswa->magang;
                if (! $magang) {
                    return false;
                }

                if ($role === 'admin') {
                    return ! $magang->isPemberkasanAkhirAccAdmin();
                }

                if ($role === 'koordinator') {
                    return $magang->isPemberkasanAkhirAccAdmin()
                        && ! $magang->isPemberkasanAkhirAccKoordinator();
                }

                return false;
            })
            ->count();
    }
}
