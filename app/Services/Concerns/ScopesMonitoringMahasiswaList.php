<?php

namespace App\Services\Concerns;

use App\Models\Dosen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Scope & filter bersama untuk daftar mahasiswa monitoring (Logbook / Pembimbingan).
 */
trait ScopesMonitoringMahasiswaList
{
    public function filterDosen(?string $idProdi): Collection
    {
        $idDosenAktif = KelompokMagang::where('status', 'berjalan')
            ->when($idProdi, function ($q) use ($idProdi) {
                $q->whereHas('mahasiswas', fn ($sq) => $sq->where('id_program_studi', $idProdi));
            })
            ->whereNotNull('id_dosen')
            ->pluck('id_dosen')
            ->unique();

        return Dosen::whereIn('id', $idDosenAktif)
            ->orderBy('nama_dosen')
            ->get(['id', 'nama_dosen']);
    }

    public function filterKelompok(?string $idProdi, ?string $idDosen): Collection
    {
        return KelompokMagang::orderBy('nama_kelompok')
            ->where('status', 'berjalan')
            ->when($idDosen, fn ($q) => $q->where('id_dosen', $idDosen))
            ->when($idProdi, function ($q) use ($idProdi) {
                $q->whereHas('mahasiswas', fn ($sq) => $sq->where('id_program_studi', $idProdi));
            })
            ->get(['id', 'nama_kelompok']);
    }

    /**
     * @return array{0: int|null, 1: Collection}
     */
    protected function resolveMonitoringPeriode(string $role): array
    {
        $idPeriode = null;
        $filterPeriode = collect();

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'], true)) {
            $filterPeriode = PeriodeMagang::orderByDesc('id')->get();
            $periodeAktif = $filterPeriode->firstWhere('is_active', true);

            $idPeriode = request('periode')
                ? (int) request('periode')
                : $periodeAktif?->id;
        }

        return [$idPeriode, $filterPeriode];
    }

    /**
     * @param  Builder<\App\Models\Mahasiswa>  $query
     * @return Builder<\App\Models\Mahasiswa>
     */
    protected function scopeMahasiswaMonitoringList(Builder $query, string $role, User $user, ?int $idPeriode): Builder
    {
        return $query
            ->when(
                in_array($role, ['Koordinator_Magang', 'Super_Admin'], true),
                fn ($q) => $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('id_periode_magang', $idPeriode)),
                fn ($q) => $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('status', 'berjalan'))
            )
            ->when($role === 'Dosen_Pembimbing', function ($q) use ($user) {
                $dosenId = $user->userable->id;

                return $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('id_dosen', $dosenId));
            })
            ->when($role === 'Pembimbing_Lapang', function ($q) use ($user) {
                $perusahaanId = resolvePerusahaanIdFromUser($user);

                return $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('id_perusahaan', $perusahaanId));
            })
            ->when($role === 'Koordinator_Prodi', function ($q) use ($user) {
                $prodiId = $user->userable->id_program_studi;

                return $q->where('id_program_studi', $prodiId);
            })
            ->when($role === 'Koordinator_Jurusan', function ($q) use ($user) {
                $jurusanId = $user->userable->programStudi?->jurusan_id;

                return $q->whereHas('programStudi', fn ($sq) => $sq->where('jurusan_id', $jurusanId));
            })
            ->when(request('prodi'), fn ($q) => $q->where('id_program_studi', request('prodi')))
            ->when(request('kelas'), fn ($q) => $q->where('kelas', request('kelas')));
    }

    /**
     * @return array{filterProdi: Collection, filterKelas: Collection, filterKelompok: mixed, filterDosen: mixed}
     */
    protected function monitoringListSidebarFilters(string $role, ?int $idPeriode): array
    {
        $filterProdi = ProgramStudi::orderBy('nama')->get();
        $filterKelas = Mahasiswa::distinct()->orderBy('kelas')->pluck('kelas');
        $filterKelompok = [];
        $filterDosen = [];

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'], true)) {
            $filterKelompok = KelompokMagang::where('id_periode_magang', $idPeriode)
                ->orderBy('nama_kelompok')
                ->get();
            $dosenIds = KelompokMagang::where('id_periode_magang', $idPeriode)
                ->whereNotNull('id_dosen')
                ->pluck('id_dosen')
                ->unique();
            $filterDosen = Dosen::whereIn('id', $dosenIds)
                ->orderBy('nama_dosen')
                ->get();
        }

        return compact('filterProdi', 'filterKelas', 'filterKelompok', 'filterDosen');
    }
}
