<?php

namespace App\Policies;

use App\Models\UjianMagang;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UjianMagangPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        $role = activeRole();

        return in_array($role, ['Mahasiswa', 'Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']);
    }

    public function view(User $user, UjianMagang $ujianMagang): bool
    {
        $role = activeRole();

        if ($role === 'Mahasiswa') {
            return $ujianMagang->magang?->id_mahasiswa === $user->userable->id;
        }

        if ($role === 'Dosen_Pembimbing') {
            return $ujianMagang->magang?->mahasiswa?->kelompokMagang?->id_dosen === $user->userable->id;
        }

        return in_array($role, ['Koordinator_Magang', 'Super_Admin']);
    }

    public function create(User $user): bool
    {
        return activeRole() === 'Mahasiswa';
    }

    public function update(User $user, UjianMagang $ujianMagang): bool
    {
        $role = activeRole();

        if ($role === 'Mahasiswa') {
            // Cek kepemilikan saja. Aturan status (mis. hanya "diajukan") di controller/service → 422, bukan 403.
            return $ujianMagang->magang?->id_mahasiswa === $user->userable->id;
        }

        return in_array($role, ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']);
    }

    public function delete(User $user, UjianMagang $ujianMagang): bool
    {
        $role = activeRole();

        if ($role === 'Mahasiswa') {
            return $ujianMagang->magang?->id_mahasiswa === $user->userable->id && $ujianMagang->status === 'diajukan';
        }

        return in_array($role, ['Koordinator_Magang', 'Super_Admin']);
    }

    public function validate(User $user, UjianMagang $ujianMagang): bool
    {
        $role = activeRole();

        if (! in_array($role, ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin'])) {
            return false;
        }

        if ($role === 'Dosen_Pembimbing') {
            return $ujianMagang->magang?->mahasiswa?->kelompokMagang?->id_dosen === $user->userable->id;
        }

        return true;
    }

    public function reject(User $user, UjianMagang $ujianMagang): bool
    {
        $role = activeRole();

        if (! in_array($role, ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin'])) {
            return false;
        }

        if ($role === 'Dosen_Pembimbing') {
            return $ujianMagang->magang?->mahasiswa?->kelompokMagang?->id_dosen === $user->userable->id;
        }

        return true;
    }

    public function updateSchedule(User $user, UjianMagang $ujianMagang): bool
    {
        $role = activeRole();

        if (! in_array($role, ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin'])) {
            return false;
        }

        if ($role === 'Dosen_Pembimbing') {
            return $ujianMagang->magang?->mahasiswa?->kelompokMagang?->id_dosen === $user->userable->id;
        }

        return true;
    }
}

