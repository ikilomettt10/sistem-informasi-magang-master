<?php

namespace App\Policies;

use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Services\PlottingDospemService;
use Illuminate\Auth\Access\HandlesAuthorization;

class KelompokMagangPolicy
{
    use HandlesAuthorization;

    public function __construct(private PlottingDospemService $plottingDospemService)
    {
    }

    public function viewAsMember(User $user, KelompokMagang $kelompokMagang): bool
    {
        $mahasiswa = $user->userable;

        return $mahasiswa instanceof Mahasiswa
            && (int) $mahasiswa->id_kelompok_magang === (int) $kelompokMagang->id;
    }

    public function approve(User $user, KelompokMagang $kelompokMagang): bool
    {
        return $user->can('acc-pendaftaran-magang-mahasiswa');
    }

    public function reject(User $user, KelompokMagang $kelompokMagang): bool
    {
        return $user->can('reject-pendaftaran-magang-mahasiswa');
    }

    public function ajukanPembatalan(User $user, KelompokMagang $kelompokMagang): bool
    {
        return $user->can('create-pembatalan-pendaftaran');
    }

    public function viewAnyPlotting(User $user): bool
    {
        return (bool) $user->can('read-plotting-dospem');
    }

    public function viewPlotting(User $user, KelompokMagang $kelompokMagang): bool
    {
        return $this->canAccessKelompokForPlotting($user, $kelompokMagang);
    }

    public function updatePlotting(User $user, KelompokMagang $kelompokMagang): bool
    {
        if (! $user->can('update-plotting-dospem')) {
            return false;
        }

        return $this->canAccessKelompokForPlotting($user, $kelompokMagang);
    }

    public function publishPlotting(User $user, KelompokMagang $kelompokMagang): bool
    {
        if (! $user->can('publish-plotting-dospem')) {
            return false;
        }

        return $this->canAccessKelompokForPlotting($user, $kelompokMagang);
    }

    public function publishAnyPlotting(User $user): bool
    {
        return (bool) $user->can('publish-plotting-dospem');
    }

    private function canAccessKelompokForPlotting(User $user, KelompokMagang $kelompokMagang): bool
    {
        if (! $user->can('read-plotting-dospem')) {
            return false;
        }

        if (! isActiveRole('Koordinator_Magang')) {
            return true;
        }

        $jurusanId = resolveUserJurusanId();
        if (! $jurusanId) {
            return false;
        }

        return $this->plottingDospemService->belongsToKoordinatorJurusan($kelompokMagang, (int) $jurusanId);
    }
}
