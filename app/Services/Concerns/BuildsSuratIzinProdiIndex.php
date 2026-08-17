<?php

namespace App\Services\Concerns;

use App\Models\KelompokMagang;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;

trait BuildsSuratIzinProdiIndex
{
    public const TAB_MENUNGGU = 'menunggu';

    public const TAB_DIBUAT = 'dibuat';

    public function listForIndex(array $filters): array
    {
        $status = $filters['status'] ?? self::TAB_MENUNGGU;
        $filterProdi = $filters['program_studi'] ?? 'semua';
        $filterPeriode = $filters['periode'] ?? 'semua';

        $query = KelompokMagang::with([
            'perusahaan',
            'mahasiswas.programStudi.jurusan',
            'mahasiswas.magang.pemberkasans.jenisDokumen',
            'mahasiswas.persyaratanMagangs',
            'mahasiswaKetua.programStudi.jurusan',
            'periodeMagang',
            'suratIzinProdi',
        ])
            ->where('status_pendaftaran_magang', 'disetujui')
            ->where('status_pemberkasan_pendaftaran', 'disetujui');

        if (isActiveRole('Admin_prodi')) {
            $jurusanId = resolveUserJurusanId();
            if ($jurusanId) {
                $query->whereHas(
                    'mahasiswas.programStudi',
                    fn ($q) => $q->where('jurusan_id', $jurusanId)
                );
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($filterProdi !== 'semua' && $filterProdi) {
            $query->whereHas('mahasiswas', fn ($q) => $q->where('id_program_studi', $filterProdi));
        }

        if ($filterPeriode !== 'semua' && $filterPeriode) {
            $query->where('id_periode_magang', $filterPeriode);
        }

        $kelompokList = $query->latest()->get()
            ->filter(fn (KelompokMagang $kelompok) => $this->isEligibleForSuratIzinProdi($kelompok))
            ->values();

        if ($status === self::TAB_DIBUAT) {
            $kelompokList = $kelompokList
                ->filter(fn (KelompokMagang $kelompok) => $kelompok->suratIzinProdi !== null)
                ->values();
        } else {
            $status = self::TAB_MENUNGGU;
            $kelompokList = $kelompokList
                ->filter(fn (KelompokMagang $kelompok) => $kelompok->suratIzinProdi === null)
                ->values();
        }

        $periodeQuery = PeriodeMagang::with('jurusan')->where('is_active', true);

        if ($filterProdi !== 'semua' && $filterProdi) {
            $programStudi = ProgramStudi::find($filterProdi);
            if ($programStudi) {
                $periodeQuery->where('id_jurusan', $programStudi->jurusan_id);
            }
        }

        return [
            'kelompokList' => $kelompokList,
            'status' => $status,
            'filterProdi' => $filterProdi,
            'filterPeriode' => $filterPeriode,
            'prodi' => ProgramStudi::orderBy('nama')->get(),
            'periode' => $periodeQuery->get(),
        ];
    }

    public function countMenunggu(?int $jurusanId = null): int
    {
        $query = KelompokMagang::query()
            ->with([
                'mahasiswas.magang.pemberkasans.jenisDokumen',
                'mahasiswas.persyaratanMagangs',
                'suratIzinProdi',
            ])
            ->where('status_pendaftaran_magang', 'disetujui')
            ->where('status_pemberkasan_pendaftaran', 'disetujui')
            ->whereDoesntHave('suratIzinProdi')
            ->when(
                $jurusanId,
                fn ($q) => $q->whereHas(
                    'mahasiswas.programStudi',
                    fn ($sq) => $sq->where('jurusan_id', $jurusanId)
                )
            );

        return $query->get()
            ->filter(fn (KelompokMagang $kelompok) => $this->isEligibleForSuratIzinProdi($kelompok))
            ->count();
    }
}
