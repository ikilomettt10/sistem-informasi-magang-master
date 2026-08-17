<?php

namespace App\Policies;

use App\Models\JenisDokumen;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class JenisDokumenPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-jenis-dokumen');
    }

    public function view(User $user, JenisDokumen $jenisDokumen): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return (bool) $user->can('create-jenis-dokumen');
    }

    public function update(User $user, JenisDokumen $jenisDokumen): bool
    {
        return (bool) $user->can('update-jenis-dokumen');
    }

    public function delete(User $user, JenisDokumen $jenisDokumen): bool
    {
        return (bool) $user->can('delete-jenis-dokumen');
    }
}
