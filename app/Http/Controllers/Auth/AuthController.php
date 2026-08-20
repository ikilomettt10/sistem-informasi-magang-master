<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthLoginService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Login',
        ];

        return view('auth.login', $data);
    }

    public function authenticate(LoginRequest $request, AuthLoginService $login)
    {
        if ($login->attempt((string) $request->username, (string) $request->password)) {
            $request->session()->regenerate();

            return redirect()->route('apps.switching')->with('success', 'Login success!');
        }

        return back()->with('error', 'Username atau password anda salah!');
    }

    public function switching()
    {
        $data = [
            'title' => 'Pilih Role',
            'roles' => getAvailableRoles(),
            'roleLabels' => getRoleLabels(),
        ];

        return view('auth.switch', $data);
    }

    public function switcher(Request $request, string $role)
    {
        $user = getInfoLogin();
        abort_unless($user, 403);

        $allowed = getAvailableRoles();
        if (in_array($role, $allowed, true)) {
            session(['switchRoles' => $role]);

            return redirect()->route('apps.dashboard');
        }

        return abort(403, 'Anda tidak memiliki role tersebut.');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
