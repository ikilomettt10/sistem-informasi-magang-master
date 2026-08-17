<?php

namespace App\Support;

use App\Models\Logbook;
use App\Models\Pembimbingan;
use App\Models\RekapitulasiPenilaian;
use App\Models\UjianMagang;
use App\Models\Dosen;

class AdminNavigation
{
    /**
     * Nested admin side-nav definition.
     *
     * Keys per item:
     * - label (string)
     * - route (string|null) route name
     * - icon (string|null)
     * - can (string|array|null) Gate ability; array uses @canany
     * - roles (string|array|null) must pass isActiveRole()
     * - roles_not (string|array|null) must fail isActiveRole()
     * - session_roles (string|array|null) session('switchRoles') must be in list
     * - session_roles_not (string|array|null) session role must not be in list
     * - badge (string|null) key into $sidebarBadges
     * - live_badge (string|null) dynamic badge resolver key
     * - children (array) nested items
     *
     * @return list<array<string, mixed>>
     */
    public static function items(): array
    {
        return [
            [
                'label' => 'Dashboard',
                'route' => 'apps.dashboard',
                'icon' => 'mdi mdi-airplay',
                'can' => 'read-dashboard',
            ],
            [
                'label' => 'Master Data',
                'icon' => 'mdi mdi-inbox-full',
                'session_roles' => [
                    'Super_Admin',
                    'Koordinator_Magang',
                    'Koordinator_Prodi',
                    'Koordinator_Jurusan',
                    'Admin_prodi',
                ],
                'can' => masterDataPermissions(),
                'children' => [
                    [
                        'label' => 'Jurusan',
                        'route' => 'apps.jurusan',
                        'can' => 'read-jurusan',
                        'session_roles_not' => ['Admin_prodi'],
                    ],
                    [
                        'label' => 'Program Studi',
                        'route' => 'apps.program-studi',
                        'can' => 'read-program-studi',
                        'session_roles_not' => ['Admin_prodi'],
                    ],
                    [
                        'label' => 'Mahasiswa',
                        'route' => 'apps.mahasiswa',
                        'can' => 'read-mahasiswa',
                    ],
                    [
                        'label' => 'Dosen',
                        'route' => 'apps.dosen',
                        'can' => 'read-dosen',
                    ],
                    [
                        'label' => 'Perusahaan',
                        'route' => 'apps.perusahaan',
                        'can' => 'read-perusahaan',
                    ],
                    [
                        'label' => 'Jenis Dokumen',
                        'route' => 'apps.jenis-dokumen',
                        'can' => 'read-jenis-dokumen',
                    ],
                    [
                        'label' => 'Kuota Dosen',
                        'route' => 'apps.kuota-dosen',
                        'can' => 'read-kuota',
                        'session_roles_not' => ['Admin_prodi'],
                    ],
                ],
            ],
            [
                'label' => 'Monitoring Magang',
                'icon' => 'mdi mdi-briefcase-outline',
                'roles_not' => 'Mahasiswa',
                'can' => 'view-magang',
                'badge' => 'monitoring_magang',
                'children' => [
                    [
                        'label' => 'Periode Magang',
                        'route' => 'apps.periode-magang',
                        'can' => 'read-periode-magang',
                        'roles' => ['Super_Admin', 'Koordinator_Magang'],
                    ],
                    [
                        'label' => 'Persyaratan Magang',
                        'route' => 'apps.persyaratan-magang',
                        'roles' => 'Admin_prodi',
                    ],
                    [
                        'label' => 'Surat Izin Prodi',
                        'route' => 'apps.surat-izin-prodi',
                        'can' => 'read-surat-izin-prodi',
                        'roles' => 'Admin_prodi',
                        'badge' => 'surat_izin_prodi',
                    ],
                    [
                        'label' => 'Pendaftaran Magang',
                        'route' => 'apps.pendaftaran-magang-administrator',
                        'can' => 'read-pendaftaran-magang-administrator',
                        'roles' => ['Super_Admin', 'Koordinator_Magang'],
                        'session_roles_not' => ['Admin_prodi'],
                        'badge' => 'pendaftaran_magang',
                    ],
                    [
                        'label' => 'Plotting Dospem',
                        'route' => 'apps.plotting-dospem',
                        'can' => 'read-plotting-dospem',
                        'roles' => ['Super_Admin', 'Koordinator_Magang'],
                        'session_roles_not' => ['Admin_prodi'],
                        'badge' => 'plotting_dospem',
                    ],
                    [
                        'label' => 'Kelompok Magang',
                        'route' => 'apps.kelompok-magang',
                        'can' => 'read-kelompok-magang',
                        'roles' => ['Super_Admin', 'Koordinator_Magang'],
                        'session_roles_not' => ['Admin_prodi'],
                    ],
                    [
                        'label' => 'Pembatalan Pendaftaran',
                        'route' => 'apps.pembatalan-pendaftaran',
                        'can' => 'read-pembatalan-pendaftaran',
                        'roles' => ['Super_Admin', 'Koordinator_Magang'],
                        'session_roles_not' => ['Admin_prodi'],
                        'badge' => 'pembatalan_pendaftaran',
                    ],
                    [
                        'label' => 'Pengunduran Anggota',
                        'route' => 'apps.pengunduran-anggota',
                        'can' => 'read-pengunduran-anggota',
                        'roles' => ['Super_Admin', 'Koordinator_Magang'],
                        'session_roles_not' => ['Admin_prodi'],
                        'badge' => 'pengunduran_anggota',
                    ],
                    [
                        'label' => 'Visitasi',
                        'route' => 'apps.visitasi',
                        'can' => 'read-visitasi',
                        'session_roles_not' => ['Admin_prodi'],
                    ],
                    [
                        'label' => 'Logbook',
                        'route' => 'apps.logbook',
                        'can' => 'read-logbook',
                        'session_roles_not' => ['Admin_prodi'],
                        'live_badge' => 'pending_logbook',
                    ],
                    [
                        'label' => 'Pembimbingan',
                        'route' => 'apps.pembimbingan',
                        'can' => 'read-pembimbingan',
                        'session_roles_not' => ['Admin_prodi'],
                        'live_badge' => 'pending_pembimbingan',
                    ],
                    [
                        'label' => 'Ujian Magang',
                        'route' => 'apps.jadwal-ujian',
                        'can' => 'read-jadwal-ujian',
                        'session_roles_not' => ['Admin_prodi'],
                        'live_badge' => 'pending_ujian',
                    ],
                    [
                        'label' => 'Pemberkasan',
                        'route' => 'apps.pemberkasan',
                        'can' => 'read-pemberkasan',
                        'roles' => ['Super_Admin', 'Koordinator_Magang', 'Admin_prodi'],
                        'badge' => 'pemberkasan',
                    ],
                    [
                        'label' => 'Pemberkasan',
                        'route' => 'apps.pemberkasan-monitoring',
                        'can' => 'read-pemberkasan',
                        'roles' => ['Koordinator_Prodi', 'Koordinator_Jurusan'],
                    ],
                    [
                        'label' => 'Penilaian',
                        'route' => 'apps.penilaian',
                        'can' => 'read-penilaian',
                        'session_roles_not' => ['Admin_prodi'],
                        'live_badge' => 'pending_penilaian',
                    ],
                ],
            ],
            [
                'label' => 'Daftar Perusahaan',
                'route' => 'apps.daftar-perusahaan',
                'icon' => 'mdi mdi-domain',
                'can' => 'read-daftar-perusahaan',
                'roles' => 'Mahasiswa',
            ],
            [
                'label' => 'Pendaftaran Magang',
                'route' => 'apps.pendaftaran-magang-mahasiswa',
                'icon' => 'mdi mdi-calendar-text',
                'can' => 'read-pendaftaran-magang-mahasiswa',
                'roles' => 'Mahasiswa',
            ],
            [
                'label' => 'Logbook',
                'route' => 'apps.logbook',
                'icon' => 'mdi mdi-notebook-outline',
                'can' => 'read-logbook',
                'roles' => 'Mahasiswa',
            ],
            [
                'label' => 'Pembimbingan',
                'route' => 'apps.pembimbingan',
                'icon' => 'mdi mdi-clipboard-pulse-outline',
                'can' => 'read-pembimbingan',
                'roles' => 'Mahasiswa',
            ],
            [
                'label' => 'Jadwal Ujian',
                'route' => 'apps.jadwal-ujian',
                'icon' => 'bx bx-calendar-event',
                'can' => 'read-jadwal-ujian',
                'roles' => 'Mahasiswa',
            ],
            [
                'label' => 'Penilaian',
                'route' => 'apps.penilaian',
                'icon' => 'mdi mdi-clipboard-list-outline',
                'can' => 'read-penilaian',
                'roles' => 'Mahasiswa',
            ],
            [
                'label' => 'Pemberkasan',
                'route' => 'apps.pemberkasan',
                'icon' => 'mdi mdi-folder-outline',
                'can' => 'read-pemberkasan',
                'roles' => 'Mahasiswa',
            ],
            [
                'label' => 'Profile Dosen',
                'route' => 'apps.profile-dosen',
                'icon' => 'mdi mdi-account-details',
                'roles' => 'Mahasiswa',
            ],
            [
                'label' => 'Manajemen Pengguna',
                'icon' => 'mdi mdi-account-settings',
                'session_roles' => ['Super_Admin', 'Koordinator_Magang'],
                'can' => ['read-users', 'read-roles'],
                'children' => [
                    [
                        'label' => 'Pengguna',
                        'route' => 'apps.users',
                        'can' => 'read-users',
                    ],
                    [
                        'label' => 'Role',
                        'route' => 'apps.roles',
                        'can' => 'read-roles',
                        'roles' => 'Super_Admin',
                    ],
                ],
            ],
            [
                'label' => 'Pengaturan',
                'icon' => 'mdi mdi-settings',
                'session_roles' => ['Super_Admin', 'Koordinator_Magang'],
                'can' => ['read-setting', 'update-setting'],
                'children' => [
                    [
                        'label' => 'Aplikasi',
                        'route' => 'apps.settings',
                        'can' => 'read-setting',
                    ],
                ],
            ],
            [
                'label' => 'Panduan',
                'route' => 'apps.guide',
                'icon' => 'mdi mdi-television-guide',
            ],
        ];
    }

    /**
     * Role / session gates only (permission checks stay in Blade @can / @canany).
     */
    public static function passesRoleGates(array $item): bool
    {
        if (isset($item['session_roles'])) {
            $active = session('switchRoles');
            if (! in_array($active, (array) $item['session_roles'], true)) {
                return false;
            }
        }

        if (isset($item['session_roles_not'])) {
            $active = session('switchRoles');
            if (in_array($active, (array) $item['session_roles_not'], true)) {
                return false;
            }
        }

        if (isset($item['roles']) && ! isActiveRole($item['roles'])) {
            return false;
        }

        if (isset($item['roles_not']) && isActiveRole($item['roles_not'])) {
            return false;
        }

        return true;
    }

    /**
     * Resolve badge count from $sidebarBadges and/or live queries.
     *
     * @param  array<string, mixed>  $sidebarBadges
     */
    public static function badgeCount(array $item, array $sidebarBadges = []): int
    {
        if (! empty($item['badge'])) {
            return (int) ($sidebarBadges[$item['badge']] ?? 0);
        }

        if (! empty($item['live_badge'])) {
            return self::liveBadgeCount($item['live_badge']);
        }

        return 0;
    }

    public static function liveBadgeCount(string $key): int
    {
        return match ($key) {
            'pending_logbook' => self::pendingLogbookCount(),
            'pending_pembimbingan' => self::pendingPembimbinganCount(),
            'pending_ujian' => self::pendingUjianCount(),
            'pending_penilaian' => self::pendingPenilaianCount(),
            default => 0,
        };
    }

    private static function pendingLogbookCount(): int
    {
        if (! isActiveRole('Pembimbing_Lapang')) {
            return 0;
        }

        $perusahaanId = resolvePerusahaanIdFromUser();

        if (! $perusahaanId) {
            return 0;
        }

        return Logbook::query()
            ->whereRaw('LOWER(status_validasi) = ?', ['menunggu'])
            ->whereHas('mahasiswa', function ($mq) use ($perusahaanId) {
                $mq->whereHas('kelompokMagang', function ($kq) use ($perusahaanId) {
                    $kq->where('id_perusahaan', $perusahaanId)
                        ->where('status', 'berjalan');
                });
            })
            ->count();
    }

    private static function pendingPembimbinganCount(): int
    {
        if (! isActiveRole('Dosen_Pembimbing')) {
            return 0;
        }

        $dosenId = getInfoLogin()?->userable?->id;

        if (! $dosenId) {
            return 0;
        }

        return Pembimbingan::query()
            ->whereRaw('LOWER(status_validasi) = ?', ['menunggu'])
            ->whereHas('mahasiswa', function ($mq) use ($dosenId) {
                $mq->whereHas('kelompokMagang', function ($kq) use ($dosenId) {
                    $kq->where('id_dosen', $dosenId)
                        ->where('status', 'berjalan');
                });
            })
            ->count();
    }

    private static function pendingUjianCount(): int
    {
        if (! isActiveRole(['Dosen_Pembimbing', 'Koordinator_Magang'])) {
            return 0;
        }

        if (isActiveRole('Dosen_Pembimbing')) {
            $dosenId = getInfoLogin()?->userable?->id;

            if (! $dosenId) {
                return 0;
            }

            return UjianMagang::query()
                ->where('status', 'diajukan')
                ->whereHas('magang.mahasiswa.kelompokMagang', function ($kq) use ($dosenId) {
                    $kq->where('id_dosen', $dosenId)
                        ->where('status', 'berjalan');
                })
                ->count();
        }

        return UjianMagang::query()
            ->whereNull('approved_by_koordinator_at')
            ->whereIn('status', ['dijadwalkan', 'revisi', 'selesai'])
            ->whereHas('magang.mahasiswa.kelompokMagang', function ($kq) {
                $kq->where('status', 'berjalan');
            })
            ->count();
    }

    private static function pendingPenilaianCount(): int
    {
        if (! isActiveRole(['Koordinator_Magang', 'Koordinator_Prodi'])) {
            return 0;
        }

        return RekapitulasiPenilaian::query()
            ->whereNotNull('approved_by_dospem')
            ->when(
                isActiveRole('Koordinator_Magang'),
                fn ($q) => $q->whereNull('approved_by_koormagang')
            )
            ->when(isActiveRole('Koordinator_Prodi'), function ($q) {
                $userable = getInfoLogin()?->userable;
                $idProdi = ($userable instanceof Dosen)
                    ? $userable->id_program_studi
                    : null;
                $q->whereNull('approved_by_koorprodi')
                    ->whereHas(
                        'magang',
                        fn ($mq) => $mq->whereHas(
                            'mahasiswa',
                            fn ($sq) => $sq->where('id_program_studi', $idProdi)
                        )
                    );
            })
            ->count();
    }
}
