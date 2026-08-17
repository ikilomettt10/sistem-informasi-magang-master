<?php

namespace App\Policies;

use App\Models\PembatalanPendaftaran;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PembatalanPendaftaranPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->can('read-pembatalan-pendaftaran')
            || (bool) $user->can('acc-pembatalan-pendaftaran');
    }

    public function view(User $user, PembatalanPendaftaran $pembatalanPendaftaran): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return (bool) $user->can('create-pembatalan-pendaftaran');
    }

    public function verify(User $user, PembatalanPendaftaran $pembatalanPendaftaran): bool
    {
        return $pembatalanPendaftaran->status === PembatalanPendaftaran::STATUS_DIAJUKAN
            && (bool) $user->can('acc-pembatalan-pendaftaran');
    }

    public function downloadBukti(User $user, PembatalanPendaftaran $pembatalanPendaftaran): bool
    {
        return $this->view($user, $pembatalanPendaftaran)
            || (bool) $user->can('create-pembatalan-pendaftaran');
    }
}
