<?php

namespace App\Http\Controllers\Administrator\Role;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function __construct(private RoleService $roleService)
    {
    }

    public function index()
    {
        $this->authorize('viewAny', Role::class);

        return view('administrator.role.index', [
            'title' => 'Role',
            'mods' => null,
            'roles' => $this->roleService->listForIndex(),
            'breadcrumbs' => [
                [
                    'title' => 'Dashboard',
                    'url' => route('apps.dashboard'),
                ],
                [
                    'title' => 'Manajemen Pengguna',
                    'is_active' => true,
                ],
                [
                    'title' => 'Role',
                    'is_active' => true,
                ],
            ],
        ]);
    }

    public function change(Role $role)
    {
        $this->authorize('view', $role);

        return view('administrator.role.change', [
            'title' => "Ubah Hak Akses $role->name",
            'breadcrumbs' => [
                [
                    'title' => 'Dashboard',
                    'url' => route('apps.dashboard'),
                ],
                [
                    'title' => 'Manajemen Pengguna',
                    'is_active' => true,
                ],
                [
                    'title' => 'Role',
                    'url' => route('apps.roles'),
                ],
                [
                    'title' => 'Change Permission',
                    'is_active' => true,
                ],
            ],
            'permissions' => $this->roleService->permissionsGroupedForRole($role),
            'role' => $role,
        ]);
    }

    public function changePermissions(Request $request, Role $role)
    {
        $this->authorize('changePermissions', $role);

        try {
            $this->roleService->syncPermissions($role, $request->permission);

            return redirect()->route('apps.roles')->with('success', 'Hak Akses Berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('apps.roles')->with('error', $e->getMessage());
        }
    }
}
