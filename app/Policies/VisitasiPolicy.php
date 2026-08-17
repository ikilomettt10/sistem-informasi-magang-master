<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Visitasi;
use Illuminate\Auth\Access\HandlesAuthorization;

class VisitasiPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        $role = activeRole();

        return in_array($role, [
            'Dosen_Pembimbing',
            'Koordinator_Magang',
            'Koordinator_Jurusan',
            'Koordinator_Prodi',
            'Super_Admin',
        ]);
    }

    public function view(User $user, Visitasi $visitasi): bool
    {
        $role = activeRole();

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'])) {
            return true;
        }

        if ($role === 'Dosen_Pembimbing') {
            return $visitasi->id_dosen === $user->userable?->id;
        }

        if ($role === 'Koordinator_Prodi') {
            $prodiId = $user->userable?->id_program_studi;
            return $visitasi->kelompokMagang?->mahasiswas?->contains('id_program_studi', $prodiId) ?? false;
        }

        if ($role === 'Koordinator_Jurusan') {
            $jurusanId = $user->userable?->programStudi?->jurusan_id;
            return $visitasi->kelompokMagang?->mahasiswas?->contains(fn($mhs) => $mhs->programStudi?->jurusan_id === $jurusanId) ?? false;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']);
    }

    public function update(User $user, Visitasi $visitasi): bool
    {
        $role = activeRole();

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'])) {
            return true;
        }

        if ($role === 'Dosen_Pembimbing') {
            return $visitasi->id_dosen === $user->userable?->id;
        }

        return false;
    }

    public function delete(User $user, Visitasi $visitasi): bool
    {
        return in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']);
    }

    public function publish(User $user, Visitasi $visitasi): bool
    {
        return in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']);
    }
}

