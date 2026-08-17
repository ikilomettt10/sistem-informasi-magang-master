<?php

namespace App\Policies;

use App\Models\PersyaratanMagang;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PersyaratanMagangPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return isActiveRole(['Koordinator_Magang', 'Admin_prodi']);
    }

    public function view(User $user, PersyaratanMagang $persyaratanMagang): bool
    {
        return $this->viewAny($user);
    }

    public function validate(User $user): bool
    {
        return $this->viewAny($user);
    }
}
