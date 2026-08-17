<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function showForgotForm(): View
    {
        return view('auth.forgot-password', [
            'title' => 'Lupa Password',
        ]);
    }

    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse
    {
        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Terlalu banyak permintaan. Silakan coba lagi dalam beberapa saat.');
        }

        if ($status === Password::INVALID_USER) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email tidak valid atau tidak terdaftar.');
        }

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'success',
                'Link reset password telah dikirim. Silakan periksa kotak masuk atau folder spam.'
            );
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Gagal mengirim link reset password. Silakan coba lagi.');
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'title' => 'Reset Password',
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function reset(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Password berhasil diubah. Silakan login dengan password baru.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $this->resetErrorMessage($status)]);
    }

    private function resetErrorMessage(string $status): string
    {
        return match ($status) {
            Password::INVALID_TOKEN => 'Link reset tidak valid atau sudah kedaluwarsa. Silakan ajukan ulang lupa password.',
            Password::INVALID_USER => 'Email tidak ditemukan.',
            Password::RESET_THROTTLED => 'Terlalu banyak percobaan. Silakan coba lagi nanti.',
            default => 'Gagal mereset password. Silakan coba lagi.',
        };
    }
}
