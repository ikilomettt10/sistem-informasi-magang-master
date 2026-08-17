<?php

namespace App\Policies;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MahasiswaPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-mahasiswa');
    }

    public function view(User $user, Mahasiswa $mahasiswa): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return (bool) $user->can('create-mahasiswa');
    }

    public function update(User $user, Mahasiswa $mahasiswa): bool
    {
        return (bool) $user->can('update-mahasiswa');
    }

    public function delete(User $user, Mahasiswa $mahasiswa): bool
    {
        return (bool) $user->can('delete-mahasiswa');
    }

    public function import(User $user): bool
    {
        return (bool) $user->can('import-mahasiswa');
    }

    public function export(User $user): bool
    {
        return $this->viewAny($user);
    }
}
