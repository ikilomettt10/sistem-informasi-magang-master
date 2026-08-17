<?php

namespace App\Policies;

use App\Models\PengunduranAnggotaKelompok;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PengunduranAnggotaKelompokPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-pengunduran-anggota')
            || (bool) $user->can('acc-pengunduran-anggota');
    }

    public function view(User $user, PengunduranAnggotaKelompok $pengunduran): bool
    {
        if ($this->viewAny($user)) {
            return true;
        }

        $mahasiswa = $user->userable;
        if ($mahasiswa && (int) $mahasiswa->id === (int) $pengunduran->id_mahasiswa) {
            return (bool) $user->can('create-pengunduran-anggota');
        }

        return false;
    }

    public function create(User $user): bool
    {
        return (bool) $user->can('create-pengunduran-anggota');
    }

    public function verify(User $user, PengunduranAnggotaKelompok $pengunduran): bool
    {
        return $pengunduran->status === PengunduranAnggotaKelompok::STATUS_DIAJUKAN
            && (bool) $user->can('acc-pengunduran-anggota');
    }

    public function downloadBukti(User $user, PengunduranAnggotaKelompok $pengunduran): bool
    {
        return $this->view($user, $pengunduran);
    }
}
