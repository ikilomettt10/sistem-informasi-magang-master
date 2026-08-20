<?php

namespace App\Http\Controllers\Administrator\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserRequest;
use App\Models\User;
use App\Services\UserService;

class UserController extends Controller
{
    public function __construct(private UserService $userService)
    {
    }

    public function index()
    {
        $this->authorize('viewAny', User::class);

        $data = $this->userService->listForIndex();

        return view('administrator.user.index', [
            'title' => 'Pengguna',
            'mods' => 'user',
            'breadcrumbs' => [
                [
                    'title' => 'Dashboard',
                    'url' => route('apps.dashboard'),
                ],
                [
                    'title' => 'Pengguna',
                    'is_active' => true,
                ],
            ],
            'users' => $data['users'],
            'roles' => $data['roles'],
            'jurusans' => $data['jurusans'],
            'programStudis' => $data['programStudis'],
            'perusahaans' => $data['perusahaans'],
            'actorJurusanId' => $data['actorJurusanId'],
            'hideJurusanForm' => $data['hideJurusanForm'],
            'jurusanMissing' => $data['jurusanMissing'],
            'userFormConfig' => $data['userFormConfig'],
        ]);
    }

    public function exportExcel()
    {
        $this->authorize('viewAny', User::class);

        return $this->userService->exportExcel();
    }

    public function store(UserRequest $request)
    {
        $this->authorize('create', User::class);

        try {
            $this->userService->create(
                $request->only('name', 'username', 'email', 'password'),
                $request->roles,
                $request->file('picture'),
                $request->only('id_jurusan', 'id_program_studi', 'id_perusahaan')
            );

            return redirect()->route('apps.users')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('apps.users')->with('error', $e->getMessage());
        }
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);

        return response()->json($this->userService->toShowArray($user));
    }

    public function update(UserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        try {
            $this->userService->update(
                $user,
                $request->only('name', 'username', 'email', 'password'),
                $request->roles,
                $request->file('picture'),
                $request->filled('password'),
                $request->only('id_jurusan', 'id_program_studi', 'id_perusahaan')
            );

            return redirect()->route('apps.users')->with('success', 'Data berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->route('apps.users')->with('error', $e->getMessage());
        }
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        try {
            $this->userService->delete($user);

            return $this->successResponse('Data berhasil di hapus');
        } catch (\Exception $e) {
            return $this->exceptionResponse($e);
        }
    }

    public function loginAsUser(User $user)
    {
        $this->authorize('loginAs', $user);

        $this->userService->loginAsUser($user);

        return redirect()->route('apps.dashboard')->with('success', 'Login sebagai user berhasil.');
    }
}
