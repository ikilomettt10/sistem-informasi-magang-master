<?php

namespace Database\Seeders;

use App\Models\Permission;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $this->insertPermission(collect(config('app_permissions.catalog', [])));
    }

    private function insertPermission(Collection $permissions, string $guardName = 'web'): void
    {
        foreach ($permissions as $permission) {
            $record = Permission::firstOrCreate(
                [
                    'name' => $permission['name'],
                    'guard_name' => $guardName,
                ],
                [
                    'display_name' => $permission['display_name'],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );

            if ($record->display_name !== $permission['display_name']) {
                $record->update(['display_name' => $permission['display_name']]);
            }
        }
    }
}
