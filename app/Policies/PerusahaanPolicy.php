<?php

namespace App\Policies;

use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PerusahaanPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-perusahaan');
    }

    public function view(User $user, Perusahaan $perusahaan): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return (bool) $user->can('create-perusahaan');
    }

    public function update(User $user, Perusahaan $perusahaan): bool
    {
        return (bool) $user->can('update-perusahaan');
    }

    public function delete(User $user, Perusahaan $perusahaan): bool
    {
        return (bool) $user->can('delete-perusahaan');
    }

    public function import(User $user): bool
    {
        return (bool) $user->can('import-perusahaan');
    }

    public function export(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function viewDaftar(User $user): bool
    {
        return (bool) $user->can('read-daftar-perusahaan');
    }
}
