<?php

namespace App\Policies;

use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProgramStudiPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-program-studi');
    }

    public function view(User $user, ProgramStudi $programStudi): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return (bool) $user->can('create-program-studi');
    }

    public function update(User $user, ProgramStudi $programStudi): bool
    {
        return (bool) $user->can('update-program-studi');
    }

    public function delete(User $user, ProgramStudi $programStudi): bool
    {
        return (bool) $user->can('delete-program-studi');
    }
}
