<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

if (! function_exists('getInfoLogin')) {
    function getInfoLogin(): ?User
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user;
    }
}

if (! function_exists('getProgrammedRoles')) {
    function getProgrammedRoles(): array
    {
        return [
            'Super_Admin',
            'Koordinator_Magang',
            'Koordinator_Jurusan',
            'Koordinator_Prodi',
            'Admin_prodi',
            'Dosen_Pembimbing',
            'Pembimbing_Lapang',
            'Mahasiswa',
        ];
    }
}

if (! function_exists('getRoleLabels')) {
    function getRoleLabels(): array
    {
        return [
            'Super_Admin' => [
                'title' => 'Super Admin',
                'description' => 'Masuk sebagai super admin.',
                'icon' => 'fas fa-user-shield',
            ],
            'Koordinator_Magang' => [
                'title' => 'Koordinator Magang',
                'description' => 'Masuk sebagai koordinator magang.',
                'icon' => 'fas fa-user-tie',
            ],
            'Koordinator_Jurusan' => [
                'title' => 'Koordinator Jurusan',
                'description' => 'Masuk sebagai koordinator jurusan.',
                'icon' => 'fas fa-user-tie',
            ],
            'Koordinator_Prodi' => [
                'title' => 'Koordinator Prodi',
                'description' => 'Masuk sebagai koordinator prodi.',
                'icon' => 'fas fa-user-tie',
            ],
            'Admin_prodi' => [
                'title' => 'Admin Prodi',
                'description' => 'Masuk sebagai admin jurusan (scope seluruh program studi dalam jurusan).',
                'icon' => 'fas fa-user-cog',
            ],
            'Dosen_Pembimbing' => [
                'title' => 'Dosen Pembimbing',
                'description' => 'Masuk sebagai dosen pembimbing.',
                'icon' => 'fas fa-user-tie',
            ],
            'Pembimbing_Lapang' => [
                'title' => 'Pembimbing Lapangan',
                'description' => 'Masuk sebagai pembimbing lapangan.',
                'icon' => 'fas fa-user-tie',
            ],
            'Mahasiswa' => [
                'title' => 'Mahasiswa',
                'description' => 'Masuk sebagai mahasiswa.',
                'icon' => 'fas fa-user-graduate',
            ],
        ];
    }
}

if (! function_exists('formatRoleName')) {
    function formatRoleName(?string $role): string
    {
        if (! $role) {
            return '';
        }

        return getRoleLabels()[$role]['title'] ?? ucwords(str_replace('_', ' ', $role));
    }
}

if (! function_exists('getAvailableRoles')) {
    /**
     * @return list<string>
     */
    function getAvailableRoles(): array
    {
        $user = getInfoLogin();
        if (! $user) {
            return [];
        }

        if ($user->hasRole('Super_Admin')) {
            $existingRoles = Role::pluck('name')->toArray();

            return array_values(array_filter(
                getProgrammedRoles(),
                fn (string $role) => $role !== 'Mahasiswa'
                    && in_array($role, $existingRoles, true)
            ));
        }

        return $user->roles->pluck('name')->toArray();
    }
}

if (! function_exists('userHasRole')) {
    function userHasRole(string|array $role): bool
    {
        $user = getInfoLogin();
        if (! $user) {
            return false;
        }

        if ($user->hasRole('Super_Admin')) {
            $roles = is_array($role) ? $role : [$role];

            return collect($roles)->contains(fn (string $item) => in_array($item, getAvailableRoles(), true));
        }

        return $user->hasRole($role);
    }
}

if (! function_exists('activeRole')) {
    function activeRole(): ?string
    {
        return session('switchRoles');
    }
}

if (! function_exists('isActiveRole')) {
    function isActiveRole(string|array $roles): bool
    {
        $active = activeRole();

        if (! $active) {
            return false;
        }

        return in_array($active, (array) $roles, true);
    }
}

if (! function_exists('assignableUserRoleNames')) {
    function assignableUserRoleNames(?string $actorRole = null): array
    {
        $actorRole ??= activeRole();

        if ($actorRole === 'Koordinator_Magang') {
            return [
                'Koordinator_Jurusan',
                'Koordinator_Prodi',
                'Admin_prodi',
                'Dosen_Pembimbing',
                'Pembimbing_Lapang',
                'Mahasiswa',
            ];
        }

        return array_values(array_filter(
            getProgrammedRoles(),
            fn (string $role) => $role !== 'Super_Admin'
        ));
    }
}

if (! function_exists('masterDataPermissions')) {
    function masterDataPermissions(): array
    {
        return [
            'read-jurusan',
            'read-program-studi',
            'read-mahasiswa',
            'read-dosen',
            'read-perusahaan',
            'read-jenis-dokumen',
            'read-kuota',
        ];
    }
}

if (! function_exists('shouldShowMasterDataMenu')) {
    function shouldShowMasterDataMenu(): bool
    {
        if (! isActiveRole(['Super_Admin', 'Koordinator_Magang', 'Koordinator_Prodi', 'Koordinator_Jurusan', 'Admin_prodi'])) {
            return false;
        }

        $user = getInfoLogin();

        return $user && $user->canAny(masterDataPermissions());
    }
}
