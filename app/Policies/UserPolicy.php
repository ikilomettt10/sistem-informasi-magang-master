<?php

namespace App\Policies;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PembimbingLapang;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-users');
    }

    public function view(User $actor, User $target): bool
    {
        if ($target->hasRole('Super_Admin')) {
            return false;
        }

        return $this->canManageWithinScope($actor, $target);
    }

    public function create(User $user): bool
    {
        if (isActiveRole('Super_Admin') && (bool) $user->can('create-users')) {
            return true;
        }

        if (isActiveRole('Koordinator_Magang')) {
            if (! $user->can('create-users') && ! $user->can('update-users')) {
                return false;
            }

            if (! resolveUserJurusanId() && ! $user->hasRole('Super_Admin')) {
                return false;
            }

            return true;
        }

        return false;
    }

    public function update(User $actor, User $target): bool
    {
        if ($target->hasRole('Super_Admin')) {
            return false;
        }

        return (bool) $actor->can('update-users')
            && $this->canManageWithinScope($actor, $target);
    }

    public function delete(User $actor, User $target): bool
    {
        if (! isActiveRole('Super_Admin') || ! $actor->can('delete-users')) {
            return false;
        }

        if ($target->hasRole('Super_Admin')) {
            return false;
        }

        return $this->canManageWithinScope($actor, $target);
    }

    public function loginAs(User $actor, User $target): bool
    {
        return (bool) $actor->hasRole('Super_Admin');
    }

    private function canManageWithinScope(User $actor, User $target): bool
    {
        if (! isActiveRole('Koordinator_Magang')) {
            return true;
        }

        $actorJurusanId = resolveUserJurusanId();
        if (! $actorJurusanId) {
            return $actor->hasRole('Super_Admin');
        }

        $target->loadMissing(['userable']);

        if ($target->userable_type === Dosen::class) {
            return resolveUserJurusanId($target) === $actorJurusanId;
        }

        if ($target->userable_type === Mahasiswa::class) {
            $mahasiswa = $target->userable;
            if (! $mahasiswa instanceof Mahasiswa) {
                return false;
            }

            $mahasiswa->loadMissing('programStudi');

            return (int) $mahasiswa->programStudi?->jurusan_id === $actorJurusanId;
        }

        if ($target->userable_type === Perusahaan::class) {
            $perusahaan = $target->userable;
            if (! $perusahaan instanceof Perusahaan) {
                return false;
            }

            return $perusahaan->perusahaanProdis()
                ->whereHas('programStudi', fn ($q) => $q->where('jurusan_id', $actorJurusanId))
                ->exists();
        }

        if ($target->userable_type === PembimbingLapang::class) {
            $pembimbing = $target->userable;
            if (! $pembimbing instanceof PembimbingLapang) {
                return false;
            }

            return $pembimbing->perusahaan()
                ->whereHas('perusahaanProdis.programStudi', fn ($q) => $q->where('jurusan_id', $actorJurusanId))
                ->exists();
        }

        return false;
    }
}
