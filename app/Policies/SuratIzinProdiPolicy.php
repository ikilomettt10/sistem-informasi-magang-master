<?php

namespace App\Policies;

use App\Models\KelompokMagang;
use App\Models\SuratIzinProdi;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SuratIzinProdiPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-surat-izin-prodi');
    }

    public function view(User $user, SuratIzinProdi $suratIzinProdi): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return (bool) $user->can('create-surat-izin-prodi');
    }

    public function update(User $user): bool
    {
        return (bool) $user->can('update-surat-izin-prodi');
    }

    public function manage(User $user, ?KelompokMagang $kelompokMagang = null): bool
    {
        return $this->create($user) || $this->update($user);
    }
}
