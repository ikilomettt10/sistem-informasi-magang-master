<?php

namespace App\Policies;

use App\Models\BobotPenilaian;
use App\Models\User;

class BobotPenilaianPolicy
{
    public function manage(User $user): bool
    {
        return isActiveRole('Koordinator_Magang');
    }

    public function viewAny(User $user): bool
    {
        return $this->manage($user);
    }

    public function update(User $user, BobotPenilaian $bobot): bool
    {
        return $this->manage($user);
    }
}
