<?php

namespace App\Policies;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SettingPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return isActiveRole(['Super_Admin', 'Koordinator_Magang'])
            && (bool) $user->can('read-setting');
    }

    public function view(User $user, Setting $setting): bool
    {
        return isActiveRole('Super_Admin') && (bool) $user->can('read-setting');
    }

    public function update(User $user, Setting $setting): bool
    {
        return isActiveRole('Super_Admin') && (bool) $user->can('update-setting');
    }
}
