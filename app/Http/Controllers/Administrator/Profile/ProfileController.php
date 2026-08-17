<?php

namespace App\Http\Controllers\Administrator\Profile;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ProfileService;
use Exception;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(private ProfileService $profileService)
    {
    }

    public function index()
    {
        $user = getInfoLogin();
        abort_unless($user instanceof User, 401);

        $profileData = $this->profileService->dataForIndex($user);

        $data = [
            'title' => 'Profile',
            'breadcrumbs' => [
                [
                    'title' => 'Dashboard',
                    'url' => route('apps.dashboard'),
                ],
                [
                    'title' => 'Profile',
                    'is_active' => true,
                ],
            ],
            'profile' => $profileData['profile'],
            'bidangKeahlian' => $profileData['bidangKeahlian'],
            'dosenList' => $profileData['dosenList'],
            'jurusans' => $profileData['jurusans'],
        ];

        return view('administrator.profile.index', $data);
    }

    public function update(User $user, Request $request)
    {
        try {
            $this->profileService->updateProfile($user, $request);

            return redirect()->route('apps.profile')->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('apps.profile')->with('error', $this->safeErrorMessage($e));
        }
    }

    public function updatePassword(User $user, Request $request)
    {
        $this->profileService->ensureSelf($user);

        $request->validate([
            'passwordOld' => 'required',
            'passwordNew' => 'required',
            'confirmPassword' => 'required|same:passwordNew',
        ], [
            'passwordOld.required' => 'Password lama harus diisi',
            'passwordNew.required' => 'Password baru harus diisi',
            'confirmPassword.required' => 'Konfirmasi password harus diisi',
            'confirmPassword.same' => 'Konfirmasi password tidak sama dengan password baru',
        ]);

        try {
            $this->profileService->updatePassword($user, $request);

            return redirect()->back()->with('success', 'Password berhasil diperbarui');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $this->safeErrorMessage($e));
        }
    }
}
