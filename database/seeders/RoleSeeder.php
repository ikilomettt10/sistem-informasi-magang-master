<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::firstOrCreate([
            'name' => 'Super_Admin',
            'guard_name' => 'web',
        ]);

        $roleNames = [
            'Koordinator_Magang',
            'Koordinator_Jurusan',
            'Koordinator_Prodi',
            'Admin_prodi',
            'Dosen_Pembimbing',
            'Pembimbing_Lapang',
            'Mahasiswa',
        ];

        $roles = [];
        foreach ($roleNames as $roleName) {
            $roles[$roleName] = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        $superAdmin->syncPermissions(Permission::all());

        $rolePermissions = config('app_permissions.roles', []);

        foreach ($roles as $roleName => $role) {
            $role->syncPermissions($rolePermissions[$roleName] ?? []);
        }
    }
}
