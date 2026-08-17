<?php

namespace App\Policies;

use App\Models\KriteriaPenilaian;
use App\Models\User;

class KriteriaPenilaianPolicy
{
    public function manage(User $user): bool
    {
        return isActiveRole('Koordinator_Magang');
    }

    public function viewAny(User $user): bool
    {
        return $this->manage($user);
    }

    public function create(User $user): bool
    {
        return $this->manage($user);
    }

    public function update(User $user, KriteriaPenilaian $kriteria): bool
    {
        return $this->manage($user);
    }
}
