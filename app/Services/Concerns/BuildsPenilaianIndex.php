<?php

namespace App\Services\Concerns;

use App\Exports\PenilaianExport;
use App\Models\Dosen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Magang;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

trait BuildsPenilaianIndex
{
    public function indexPayload(): array
    {
        $role = activeRole();
        $user = getInfoLogin();
        abort_unless($user instanceof User, 401);

        if (in_array($role, ['Koordinator_Prodi', 'Koordinator_Jurusan'])) {
            $user->load('userable.programStudi');
        }

        if ($role === 'Mahasiswa') {
            $mahasiswaLogin = $user->userable;
            $mahasiswaLogin->loadMissing('kelompokMagang');
            $terdaftarPerusahaan = filled($mahasiswaLogin->kelompokMagang?->id_dosen)
                && $mahasiswaLogin->kelompokMagang?->status === 'berjalan';

            if (! $terdaftarPerusahaan) {
                return [
                    'view' => 'administrator.penilaian.index',
                    'data' => [
                        'title' => 'Penilaian',
                        'breadcrumbs' => [
                            ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                            ['title' => 'Penilaian', 'is_active' => true],
                        ],
                        'terdaftarPerusahaan' => false,
                        'mahasiswas' => collect(),
                        'role' => $role,
                        'filterProdi' => collect(),
                        'filterKelas' => collect(),
                        'filterKelompok' => [],
                        'filterDosen' => [],
                    ],
                ];
            }

            $magang = Magang::where('id_mahasiswa', $user->userable->id)->first();
            if ($magang) {
                return ['redirect' => route('apps.rekapitulasi-penilaian', $magang->id)];
            }
        }

        $mahasiswas = Mahasiswa::with([
            'programStudi',
            'kelompokMagang.perusahaan',
            'kelompokMagang.dosen',
            'magang.rekapitulasiPenilaian',
        ])
            ->when(
                in_array($role, ['Koordinator_Magang', 'Super_Admin']),
                // Super_Admin & Koordinator_Magang: filter berdasarkan periode
                function ($q) {
                    $filterPeriode = PeriodeMagang::orderByDesc('id')->get();
                    $periodeAktif = $filterPeriode->firstWhere('is_active', true);
                    $idPeriode = request('periode')
                        ? (int) request('periode')
                        : $periodeAktif?->id;
                    $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('id_periode_magang', $idPeriode));
                },
                // Role lain: tetap filter status berjalan
                fn ($q) => $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('status', 'berjalan'))
            )
            ->when(
                $role === 'Dosen_Pembimbing',
                fn ($q) => $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('id_dosen', $user->userable->id))
            )
            ->when(
                $role === 'Pembimbing_Lapang',
                fn ($q) => $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('id_perusahaan', resolvePerusahaanIdFromUser($user)))
            )
            ->when($role === 'Koordinator_Prodi', function ($q) use ($user) {
                $idProdi = ($user->userable instanceof Dosen)
                    ? $user->userable->id_program_studi
                    : null;
                $q->where('id_program_studi', $idProdi);
            })
            ->when($role === 'Koordinator_Jurusan', function ($q) use ($user) {
                $dosen = ($user->userable instanceof Dosen) ? $user->userable : null;
                $idJurusan = $dosen?->programStudi?->jurusan_id ?? null;
                if ($idJurusan) {
                    $q->whereHas('programStudi', fn ($sq) => $sq->where('jurusan_id', $idJurusan));
                }
            })
            ->when(request('prodi'), fn ($q) => $q->where('id_program_studi', request('prodi')))
            ->orderBy('nama_mhs')
            ->get();

        $filterProdi = ProgramStudi::orderBy('nama')->get();
        $filterKelas = Mahasiswa::distinct()->orderBy('kelas')->pluck('kelas');
        $filterKelompok = [];
        $filterDosen = [];
        $filterPeriode = collect();
        $selectedPeriode = null;

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'])) {
            $filterKelompok = KelompokMagang::orderBy('nama_kelompok')->get();
            $filterDosen = Dosen::orderBy('nama_dosen')->get();
            $filterPeriode = PeriodeMagang::orderByDesc('id')->get();
            $periodeAktif = $filterPeriode->firstWhere('is_active', true);
            $selectedPeriode = request('periode')
                ? (int) request('periode')
                : $periodeAktif?->id;
        }

        return [
            'view' => 'administrator.penilaian.index',
            'data' => [
                'title' => 'Penilaian',
                'breadcrumbs' => [
                    ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                    ['title' => 'Penilaian', 'is_active' => true],
                ],
                'mahasiswas' => $mahasiswas,
                'role' => $role,
                'filterProdi' => $filterProdi,
                'filterKelas' => $filterKelas,
                'filterKelompok' => $filterKelompok,
                'filterDosen' => $filterDosen,
                'filterPeriode' => $filterPeriode,
                'selectedPeriode' => $selectedPeriode,
            ],
        ];
    }

    public function exportExcel(array $filters): BinaryFileResponse
    {
        $filename = 'penilaian_export_excel_'.now()->format('Y-m-d').'.xlsx';

        return Excel::download(new PenilaianExport($filters), $filename);
    }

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
}
