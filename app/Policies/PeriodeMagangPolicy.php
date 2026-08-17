<?php

namespace App\Policies;

use App\Models\Dosen;
use App\Models\PeriodeMagang;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PeriodeMagangPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return in_array(activeRole(), [
            'Super_Admin',
            'Koordinator_Magang',
            'Koordinator_Prodi',
        ], true);
    }

    public function view(User $user, PeriodeMagang $periodeMagang): bool
    {
        if (isActiveRole('Super_Admin')) {
            return true;
        }

        if (isActiveRole('Koordinator_Magang')) {
            $jurusanId = $this->resolveKoordinatorMagangJurusanId($user);

            return $jurusanId !== null && (int) $periodeMagang->id_jurusan === $jurusanId;
        }

        if (isActiveRole('Koordinator_Prodi')) {
            $jurusanId = resolveUserJurusanId();

            return $jurusanId !== null && (int) $periodeMagang->id_jurusan === (int) $jurusanId;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return isActiveRole('Super_Admin');
    }

    public function update(User $user, PeriodeMagang $periodeMagang): bool
    {
        if (isActiveRole('Super_Admin')) {
            return true;
        }

        if (isActiveRole('Koordinator_Magang')) {
            $jurusanId = $this->resolveKoordinatorMagangJurusanId($user);

            return $jurusanId !== null && (int) $periodeMagang->id_jurusan === $jurusanId;
        }

        return false;
    }

    public function delete(User $user, PeriodeMagang $periodeMagang): bool
    {
        return isActiveRole('Super_Admin');
    }

    public function changeStatus(User $user, PeriodeMagang $periodeMagang): bool
    {
        return isActiveRole('Super_Admin');
    }

    private function resolveKoordinatorMagangJurusanId(User $user): ?int
    {
        $userable = $user->userable;
        if (! $userable) {
            return null;
        }

        if ($userable instanceof Dosen) {
            return $userable->id_jurusan ? (int) $userable->id_jurusan : null;
        }

        $userable->loadMissing('programStudi');

        return $userable->programStudi?->jurusan_id
            ? (int) $userable->programStudi->jurusan_id
            : null;
    }
}
