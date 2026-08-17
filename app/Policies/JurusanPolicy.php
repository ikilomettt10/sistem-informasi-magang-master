<?php

namespace App\Policies;

use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class JurusanPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-jurusan');
    }

    public function view(User $user, Jurusan $jurusan): bool
    {
        return $this->viewAny($user) && $this->withinScope($jurusan);
    }

    public function create(User $user): bool
    {
        return (bool) $user->can('create-jurusan');
    }

    public function update(User $user, Jurusan $jurusan): bool
    {
        return (bool) $user->can('update-jurusan') && $this->withinScope($jurusan);
    }

    public function delete(User $user, Jurusan $jurusan): bool
    {
        return (bool) $user->can('delete-jurusan') && $this->withinScope($jurusan);
    }

    private function withinScope(Jurusan $jurusan): bool
    {
        if (! isActiveRole(['Koordinator_Magang', 'Koordinator_Jurusan'])) {
            return true;
        }

        $jurusanId = resolveUserJurusanId();

        return $jurusanId !== null && (int) $jurusan->id === (int) $jurusanId;
    }
}
