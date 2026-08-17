<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Support\Collection;

class RoleService
{
    public function listForIndex(): Collection
    {
        return Role::whereNotIn('name', ['Super_Admin'])->get();
    }

    /**
     * @return array<string, list<\App\Models\Permission>>
     */
    public function permissionsGroupedForRole(Role $role): array
    {
        $remappedPermission = [];
        $permissions = Permission::all();
        foreach ($permissions as $permission) {
            $explodePermissions = \explode('-', $permission->name);
            $slicePermissions = array_slice($explodePermissions, 1);
            $implodePermissions = \implode('-', $slicePermissions);
            $permission['is_checked'] = $role->permissions->contains('name', $permission->name);
            $remappedPermission[$implodePermissions][] = $permission;
        }

        return $remappedPermission;
    }

    /**
     * @param  list<string>|null  $permissions
     */
    public function syncPermissions(Role $role, ?array $permissions): void
    {
        $role->syncPermissions($permissions ?? []);
    }
}
