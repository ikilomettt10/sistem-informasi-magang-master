<?php

namespace App\Policies;

use App\Models\Magang;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MagangPolicy
{
    use HandlesAuthorization;

    public function viewPenilaian(User $user, Magang $magang): bool
    {
        $role = session('switchRoles');

        if (in_array($role, ['Super_Admin', 'Koordinator_Magang'])) {
            return true;
        }

        if ($role === 'Koordinator_Prodi') {
            return (int) $magang->mahasiswa?->id_program_studi === (int) $user->userable?->id_program_studi;
        }

        if ($role === 'Koordinator_Jurusan') {
            return (int) $magang->mahasiswa?->programStudi?->jurusan_id === (int) $user->userable?->programStudi?->jurusan_id;
        }

        if ($role === 'Dosen_Pembimbing') {
            return $magang->mahasiswa?->kelompokMagang?->id_dosen === $user->userable->id;
        }

        if ($role === 'Pembimbing_Lapang') {
            return $magang->mahasiswa?->kelompokMagang?->id_perusahaan === resolvePerusahaanIdFromUser($user);
        }

        if ($role === 'Mahasiswa') {
            return $magang->id_mahasiswa === $user->userable->id;
        }

        return false;
    }

    public function approveRekapitulasi(User $user, Magang $magang): bool
    {
        $role = activeRole();

        if (in_array($role, ['Super_Admin', 'Koordinator_Magang'])) {
            return true;
        }

        if ($role === 'Koordinator_Prodi') {
            return (int) $magang->mahasiswa?->id_program_studi === (int) $user->userable?->id_program_studi;
        }

        return false;
    }

    public function inputPenilaianIndustri(User $user, Magang $magang): bool
    {
        $role = activeRole();

        if ($role === 'Koordinator_Magang') {
            return true;
        }

        $perusahaanId = resolvePerusahaanIdFromUser($user);

        return $perusahaanId && $magang->mahasiswa?->kelompokMagang?->id_perusahaan === $perusahaanId;
    }

    public function inputPenilaianDosen(User $user, Magang $magang): bool
    {
        $role = activeRole();

        if ($role === 'Koordinator_Magang') {
            return true;
        }

        return $magang->mahasiswa?->kelompokMagang?->id_dosen === $user->userable->id;
    }

    public function viewPemberkasan(User $user, Magang $magang): bool
    {
        $role = session('switchRoles');
        $mahasiswa = $magang->mahasiswa;

        if (! $mahasiswa) {
            return false;
        }

        if ($role === 'Mahasiswa') {
            return (int) $user->userable?->id === (int) $mahasiswa->id;
        }

        if ($role === 'Admin_prodi') {
            $actorJurusanId = resolveUserJurusanId($user);
            if (! $actorJurusanId) {
                $user->userable?->loadMissing('programStudi');
                $actorJurusanId = $user->userable?->programStudi?->jurusan_id;
            }
            $mahasiswa->loadMissing('programStudi');

            return (int) $mahasiswa->programStudi?->jurusan_id === (int) $actorJurusanId;
        }

        return in_array($role, ['Super_Admin', 'Koordinator_Magang'], true)
            || (bool) $user->can('read-pemberkasan');
    }

    public function uploadPemberkasanAkhir(User $user, Magang $magang): bool
    {
        return session('switchRoles') === 'Mahasiswa'
            && (int) $user->userable?->id === (int) $magang->id_mahasiswa;
    }

    public function verifyPemberkasanAkhir(User $user, Magang $magang): bool
    {
        $role = session('switchRoles');

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'], true)) {
            return true;
        }

        if ($role === 'Admin_prodi') {
            $actorJurusanId = resolveUserJurusanId($user);
            if (! $actorJurusanId) {
                $user->userable?->loadMissing('programStudi');
                $actorJurusanId = $user->userable?->programStudi?->jurusan_id;
            }
            $magang->loadMissing('mahasiswa.programStudi');

            return (int) $magang->mahasiswa?->programStudi?->jurusan_id === (int) $actorJurusanId;
        }

        return false;
    }
}

