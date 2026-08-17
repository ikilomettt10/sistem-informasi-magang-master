<?php

namespace App\Policies;

use App\Models\Pembimbingan;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PembimbinganPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        $role = session('switchRoles');

        return in_array($role, [
            'Mahasiswa',
            'Dosen_Pembimbing',
            'Koordinator_Magang',
            'Koordinator_Jurusan',
            'Koordinator_Prodi',
            'Super_Admin',
        ]);
    }

    public function view(User $user, Pembimbingan $pembimbingan): bool
    {
        $role = session('switchRoles');

        if ($role === 'Mahasiswa') {
            return $pembimbingan->id_mahasiswa === $user->userable->id;
        }

        if ($role === 'Dosen_Pembimbing') {
            $dosenId = $user->userable->id;

            return $pembimbingan->mahasiswa?->kelompokMagang?->id_dosen === $dosenId;
        }

        if ($role === 'Koordinator_Prodi') {
            $prodiId = $user->userable->id_program_studi;

            return $pembimbingan->mahasiswa?->id_program_studi === $prodiId;
        }

        if ($role === 'Koordinator_Jurusan') {
            $jurusanId = $user->userable->programStudi?->jurusan_id;

            return $pembimbingan->mahasiswa?->programStudi?->jurusan_id === $jurusanId;
        }

        return in_array($role, ['Koordinator_Magang', 'Super_Admin']);
    }

    public function create(User $user): bool
    {
        $role = session('switchRoles');

        return in_array($role, ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin']);
    }

    public function update(User $user, Pembimbingan $pembimbingan): bool
    {
        $role = session('switchRoles');

        if ($role === 'Mahasiswa') {
            return $this->isPembimbinganPending($pembimbingan) && $this->isOwner($user, $pembimbingan);
        }

        return $this->isAdminRole($role);
    }

    public function delete(User $user, Pembimbingan $pembimbingan): bool
    {
        $role = session('switchRoles');

        if ($role === 'Mahasiswa') {
            return $this->isPembimbinganPending($pembimbingan) && $this->isOwner($user, $pembimbingan);
        }

        return $this->isAdminRole($role);
    }

    public function validate(User $user, Pembimbingan $pembimbingan): bool
    {
        $role = session('switchRoles');

        if (! in_array($role, ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin'])) {
            return false;
        }

        if ($role === 'Dosen_Pembimbing') {
            $dosenId = $user->userable->id;

            return $pembimbingan->mahasiswa?->kelompokMagang?->id_dosen === $dosenId;
        }

        return true;
    }

    private function isPembimbinganPending(Pembimbingan $pembimbingan): bool
    {
        return strtolower($pembimbingan->status_validasi) === 'menunggu';
    }

    private function isOwner(User $user, Pembimbingan $pembimbingan): bool
    {
        return $pembimbingan->id_mahasiswa === $user->userable->id;
    }

    private function isAdminRole(string $role): bool
    {
        return in_array($role, ['Koordinator_Magang', 'Super_Admin']);
    }
}

