<?php

namespace App\Policies;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DosenPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-dosen');
    }

    public function view(User $user, Dosen $dosen): bool
    {
        return $this->viewAny($user) && $this->withinJurusanScope($dosen);
    }

    public function create(User $user): bool
    {
        return (bool) $user->can('create-dosen');
    }

    public function update(User $user, Dosen $dosen): bool
    {
        return (bool) $user->can('update-dosen') && $this->withinJurusanScope($dosen);
    }

    public function delete(User $user, Dosen $dosen): bool
    {
        return (bool) $user->can('delete-dosen') && $this->withinJurusanScope($dosen);
    }

    public function import(User $user): bool
    {
        return (bool) $user->can('import-dosen');
    }

    public function export(User $user): bool
    {
        return $this->viewAny($user);
    }

    private function withinJurusanScope(Dosen $dosen): bool
    {
        if (! isActiveRole('Koordinator_Magang')) {
            return true;
        }

        $scopedId = resolveUserJurusanId();

        return $scopedId !== null && (int) $dosen->id_jurusan === (int) $scopedId;
    }
}
