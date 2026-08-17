<?php

namespace App\Services\Concerns;

use App\Models\Dosen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\PenilaianUjian;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use App\Models\UjianMagang;
use Illuminate\Support\Collection;

trait BuildsUjianMagangIndex
{
    public function indexPayload(): array
    {
        $role = activeRole();
        $user = getInfoLogin();
        abort_unless($user, 401);

        $terdaftarPerusahaan = true;
        if ($role === 'Mahasiswa') {
            $mahasiswaLogin = $user->userable;
            $mahasiswaLogin->loadMissing('kelompokMagang');
            $terdaftarPerusahaan = filled($mahasiswaLogin->kelompokMagang?->id_dosen)
                && $mahasiswaLogin->kelompokMagang?->status === 'berjalan';

            if (! $terdaftarPerusahaan) {
                return [
                    'view' => 'administrator.jadwal-ujian.index',
                    'data' => [
                        'title' => 'Jadwal Ujian',
                        'mods' => 'jadwal_ujian',
                        'breadcrumbs' => [
                            ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                            ['title' => 'Jadwal Ujian', 'is_active' => true],
                        ],
                        'terdaftarPerusahaan' => false,
                        'ujianMagangs' => collect(),
                        'hasActivePengajuan' => false,
                        'filterProdi' => collect(),
                        'filterDosen' => [],
                    ],
                ];
            }
        }

        $mahasiswas = collect();
        $ujianMagangs = collect();

        // Untuk Super_Admin dan Koordinator_Magang: filter berdasarkan periode
        $idPeriode = null;
        $filterPeriode = collect();

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'])) {
            $filterPeriode = PeriodeMagang::orderByDesc('id')->get();
            $periodeAktif = $filterPeriode->firstWhere('is_active', true);
            $idPeriode = request('periode')
                ? (int) request('periode')
                : $periodeAktif?->id;
        }

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin', 'Dosen_Pembimbing'])) {
            $mahasiswas = Mahasiswa::with([
                'programStudi',
                'kelompokMagang.dosen',
                'kelompokMagang.perusahaan',
                'magang.ujianMagangs' => fn ($q) => $q->latest()->limit(1),
            ])
                ->when(
                    in_array($role, ['Koordinator_Magang', 'Super_Admin']),
                    // Super_Admin & Koordinator_Magang: filter berdasarkan periode
                    fn ($q) => $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('id_periode_magang', $idPeriode)),
                    // Role lain: tetap filter status berjalan
                    fn ($q) => $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('status', 'berjalan'))
                )
                ->when($role === 'Dosen_Pembimbing', fn ($q) => $q->whereHas(
                    'kelompokMagang', fn ($sq) => $sq->where('id_dosen', $user->userable->id)
                ))
                ->when(request('prodi'), fn ($q) => $q->where('id_program_studi', request('prodi')))
                ->orderBy('nama_mhs')
                ->get();
        } elseif ($role === 'Mahasiswa') {
            $ujianMagangs = UjianMagang::with(['magang.mahasiswa', 'magang.mahasiswa.kelompokMagang.dosen', 'magang.mahasiswa.kelompokMagang.perusahaan'])
                ->whereHas('magang', fn ($sq) => $sq->where('id_mahasiswa', $user->userable->id))
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $hasActivePengajuan = false;
        if ($role === 'Mahasiswa') {
            $hasActivePengajuan = UjianMagang::whereHas('magang', fn ($q) => $q->where('id_mahasiswa', $user->userable->id))
                ->whereIn('status', ['diajukan', 'dijadwalkan', 'revisi', 'selesai'])
                ->exists();
        }

        $filterProdi = ProgramStudi::orderBy('nama')->get();
        $filterDosen = [];

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'])) {
            $filterDosen = Dosen::orderBy('nama_dosen')->get();
        }

        return [
            'view' => 'administrator.jadwal-ujian.index',
            'data' => [
                'title' => 'Jadwal Ujian',
                'mods' => 'jadwal_ujian',
                'breadcrumbs' => [
                    ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                    ['title' => 'Jadwal Ujian', 'is_active' => true],
                ],
                'ujianMagangs' => $ujianMagangs,
                'mahasiswas' => $mahasiswas,
                'hasActivePengajuan' => $hasActivePengajuan,
                'filterProdi' => $filterProdi,
                'filterDosen' => $filterDosen,
                'terdaftarPerusahaan' => true,
                'filterPeriode' => $filterPeriode,
                'selectedPeriode' => $idPeriode,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function detailPayload(UjianMagang $ujianMagang): array
    {
        $ujianMagang->load([
            'magang.mahasiswa.programStudi',
            'magang.mahasiswa.kelompokMagang.dosen',
            'magang.mahasiswa.kelompokMagang.perusahaan',
            'revisiUjians',
        ]);

        return [
            'title' => 'Detail Jadwal Ujian',
            'mods' => 'jadwal_ujian',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Jadwal Ujian', 'url' => route('apps.jadwal-ujian')],
                ['title' => 'Detail', 'is_active' => true],
            ],
            'ujianMagang' => $ujianMagang,
            'nilaiUjianSudahDiinput' => PenilaianUjian::where('id_magang', $ujianMagang->id_magang)->exists(),
            'semuaRevisiDisetujui' => $ujianMagang->isSemuaRevisiDisetujui(),
        ];
    }

    public function prepareApiShow(UjianMagang $ujianMagang): UjianMagang
    {
        $ujianMagang->load(['magang.mahasiswa', 'magang.mahasiswa.kelompokMagang.dosen', 'magang.mahasiswa.kelompokMagang.perusahaan']);

        if ($ujianMagang->dokumen_laporan) {
            $ujianMagang->dokumen_url = $ujianMagang->dokumen_laporan;
        }

        return $ujianMagang;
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
}
