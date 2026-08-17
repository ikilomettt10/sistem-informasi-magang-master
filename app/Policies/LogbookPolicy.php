<?php

namespace App\Policies;

use App\Models\Logbook;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LogbookPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        $role = session('switchRoles');

        return in_array($role, [
            'Mahasiswa',
            'Dosen_Pembimbing',
            'Pembimbing_Lapang',
            'Koordinator_Magang',
            'Koordinator_Jurusan',
            'Koordinator_Prodi',
            'Super_Admin',
        ]);
    }

    public function view(User $user, Logbook $logbook): bool
    {
        $role = session('switchRoles');

        if ($role === 'Mahasiswa') {
            return $logbook->id_mahasiswa === $user->userable->id;
        }

        if ($role === 'Dosen_Pembimbing') {
            $dosenId = $user->userable->id;

            return $logbook->mahasiswa?->kelompokMagang?->id_dosen === $dosenId;
        }

        if ($role === 'Pembimbing_Lapang') {
            $perusahaanId = resolvePerusahaanIdFromUser($user);

            return $perusahaanId && $logbook->mahasiswa?->kelompokMagang?->id_perusahaan === $perusahaanId;
        }

        if ($role === 'Koordinator_Prodi') {
            $prodiId = $user->userable->id_program_studi;

            return $logbook->mahasiswa?->id_program_studi === $prodiId;
        }

        if ($role === 'Koordinator_Jurusan') {
            $jurusanId = $user->userable->programStudi?->jurusan_id;

            return $logbook->mahasiswa?->programStudi?->jurusan_id === $jurusanId;
        }

        return in_array($role, ['Koordinator_Magang', 'Super_Admin']);
    }

    public function create(User $user): bool
    {
        $role = session('switchRoles');

        return in_array($role, ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin']);
    }

    public function update(User $user, Logbook $logbook): bool
    {
        $role = session('switchRoles');

        if ($this->cannotModifyAsRole($role)) {
            return false;
        }

        if ($role === 'Mahasiswa') {
            return $this->isLogbookPending($logbook) && $this->isOwner($user, $logbook);
        }

        return $this->isAdminRole($role);
    }

    public function delete(User $user, Logbook $logbook): bool
    {
        $role = session('switchRoles');

        if ($this->cannotModifyAsRole($role)) {
            return false;
        }

        if ($role === 'Mahasiswa') {
            return $this->isLogbookPending($logbook) && $this->isOwner($user, $logbook);
        }

        return $this->isAdminRole($role);
    }

    public function validate(User $user, Logbook $logbook): bool
    {
        $role = session('switchRoles');

        if (! in_array($role, ['Pembimbing_Lapang', 'Super_Admin', 'Koordinator_Magang'])) {
            return false;
        }

        if ($role === 'Pembimbing_Lapang') {
            $perusahaanId = resolvePerusahaanIdFromUser($user);

            return $perusahaanId && $logbook->mahasiswa?->kelompokMagang?->id_perusahaan === $perusahaanId;
        }

        return true;
    }

    private function cannotModifyAsRole(string $role): bool
    {
        return in_array($role, ['Dosen_Pembimbing', 'Pembimbing_Lapang', 'Koordinator_Jurusan', 'Koordinator_Prodi']);
    }

    private function isLogbookPending(Logbook $logbook): bool
    {
        return strtolower($logbook->status_validasi) === 'menunggu';
    }

    private function isOwner(User $user, Logbook $logbook): bool
    {
        return $logbook->id_mahasiswa === $user->userable->id;
    }

    private function isAdminRole(string $role): bool
    {
        return in_array($role, ['Koordinator_Magang', 'Super_Admin']);
    }
}

