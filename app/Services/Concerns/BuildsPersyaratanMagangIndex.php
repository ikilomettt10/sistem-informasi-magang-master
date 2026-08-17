<?php

namespace App\Services\Concerns;

use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use App\Services\PersyaratanMagangService;

trait BuildsPersyaratanMagangIndex
{
    public function listForIndex(array $filters): array
    {
        $query = Mahasiswa::with(['programStudi', 'persyaratanMagangs']);

        $filterProdi = $filters['program_studi'] ?? null;
        $filterPeriode = $filters['periode'] ?? null;
        $filterStatus = $filters['status'] ?? null;

        if (filled($filterProdi) && $filterProdi !== 'semua') {
            $query->where('id_program_studi', $filterProdi);
        }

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

        if (filled($filterProdi) && $filterProdi !== 'semua') {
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
                    'persyaratan_status',
                    $this->resolveStatusPersyaratan($mahasiswa)
                );

                return $mahasiswa;
            });

        if (filled($filterStatus) && $filterStatus !== 'semua') {
            $mahasiswaList = $mahasiswaList
                ->where('persyaratan_status.stage', $filterStatus)
                ->values();
        }

        return [
            'mahasiswaList' => $mahasiswaList,
            'prodi' => ProgramStudi::all(),
            'periode' => $periodeQuery->get(),
        ];
    }

    /**
     * @return array{label: string, class: string, stage: string}
     */
    public function resolveStatusPersyaratan(Mahasiswa $mahasiswa): array
    {
        $requiredKodes = collect(PersyaratanMagangService::PERSYARATAN)
            ->flatMap(fn (array $group) => array_keys($group['items']))
            ->diff(PersyaratanMagangService::PERSYARATAN_OPSIONAL);

        $validatedKodes = $mahasiswa->persyaratanMagangs
            ->pluck('kode')
            ->unique();

        if ($requiredKodes->diff($validatedKodes)->isEmpty()) {
            return [
                'label' => 'Semua Persyaratan Terpenuhi',
                'class' => 'bg-success-subtle text-success',
                'stage' => 'lengkap',
            ];
        }

        $pendaftaranKodes = collect(array_keys(PersyaratanMagangService::PERSYARATAN['fr_mg_003']['items']));

        if ($pendaftaranKodes->diff($validatedKodes)->isEmpty()) {
            return [
                'label' => 'Memenuhi Persyaratan Pendaftaran',
                'class' => 'bg-info-subtle text-info',
                'stage' => 'pendaftaran',
            ];
        }

        return [
            'label' => 'Belum Memenuhi Persyaratan',
            'class' => 'bg-warning-subtle text-warning',
            'stage' => 'belum',
        ];
    }
}
