<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RolePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-roles');
    }

    public function view(User $user, Role $role): bool
    {
        return $this->viewAny($user) && (bool) $user->can('read-permissions');
    }

    public function changePermissions(User $user, Role $role): bool
    {
        return (bool) $user->can('change-permissions');
    }
}
