<?php

namespace App\Policies;

use App\Models\KuotaDosen;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class KuotaDosenPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-kuota');
    }

    public function view(User $user, KuotaDosen $kuotaDosen): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, KuotaDosen $kuotaDosen): bool
    {
        return (bool) $user->can('update-kuota');
    }

    public function createAll(User $user): bool
    {
        return (bool) $user->can('update-kuota');
    }
}
