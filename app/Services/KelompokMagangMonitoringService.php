<?php

namespace App\Services;

use App\Models\KelompokMagang;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class KelompokMagangMonitoringService
{
    /**
     * @param  array{program_studi?: string, periode?: string}  $filters
     * @return array{
     *     filterProdi: string,
     *     filterPeriode: string,
     *     kelompokList: Collection,
     *     prodi: Collection,
     *     periode: Collection
     * }
     */
    public function listForIndex(array $filters): array
    {
        $filterProdi = $filters['program_studi'] ?? 'semua';
        $filterPeriode = $filters['periode'] ?? 'semua';

        $query = KelompokMagang::with([
            'perusahaan',
            'mahasiswas.programStudi',
            'mahasiswaKetua.programStudi',
            'dosen',
            'periodeMagang',
        ]);

        $this->applyEligibleScope($query);

        if (isActiveRole('Koordinator_Magang')) {
            $jurusanId = resolveUserJurusanId();
            abort_unless($jurusanId, 403, 'Akun Koordinator Magang belum tertaut ke data dosen/jurusan.');
            $query->whereHas('mahasiswas.programStudi', fn ($q) => $q->where('jurusan_id', $jurusanId));
        } elseif ($filterProdi !== 'semua' && $filterProdi) {
            $query->whereHas('mahasiswas', fn ($q) => $q->where('id_program_studi', $filterProdi));
        }

        if ($filterPeriode !== 'semua' && $filterPeriode) {
            $query->where('id_periode_magang', $filterPeriode);
        }

        $periodeQuery = PeriodeMagang::with('jurusan')->where('is_active', true);
        $prodiQuery = ProgramStudi::query()->orderBy('nama');

        if (isActiveRole('Koordinator_Magang')) {
            $jurusanId = resolveUserJurusanId();
            if ($jurusanId) {
                $periodeQuery->where('id_jurusan', $jurusanId);
                $prodiQuery->where('jurusan_id', $jurusanId);
            }
        }

        return [
            'filterProdi' => $filterProdi,
            'filterPeriode' => $filterPeriode,
            'kelompokList' => $query->latest('id')->get(),
            'prodi' => $prodiQuery->get(),
            'periode' => $periodeQuery->get(),
        ];
    }

    public function isEligibleForMonitoring(KelompokMagang $kelompok): bool
    {
        if ($kelompok->status === 'ditolak') {
            return false;
        }

        if ($kelompok->status_pendaftaran_magang === KelompokMagang::STATUS_DISETUJUI) {
            return true;
        }

        if ($kelompok->mulai_magang !== null) {
            return true;
        }

        return $kelompok->status === 'berjalan';
    }

    public function applyEligibleScope(Builder $query): Builder
    {
        return $query
            ->where('status', '!=', 'ditolak')
            ->where(function (Builder $q) {
                $q->where('status_pendaftaran_magang', KelompokMagang::STATUS_DISETUJUI)
                    ->orWhereNotNull('mulai_magang')
                    ->orWhere('status', 'berjalan');
            });
    }

    public function ensureCanViewKelompok(KelompokMagang $kelompok): void
    {
        abort_unless($this->isEligibleForMonitoring($kelompok), 404);

        if (isActiveRole('Koordinator_Magang')) {
            $jurusanId = resolveUserJurusanId();
            abort_unless($jurusanId, 403, 'Akun Koordinator Magang belum tertaut ke data dosen/jurusan.');

            $kelompok->loadMissing('mahasiswas.programStudi');
            $inJurusan = $kelompok->mahasiswas
                ->contains(fn ($m) => (int) ($m->programStudi?->jurusan_id) === (int) $jurusanId);

            abort_unless($inJurusan, 403);
        }
    }
}
