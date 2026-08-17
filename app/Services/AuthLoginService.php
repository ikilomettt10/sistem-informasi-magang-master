<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthLoginService
{
    public function attempt(string $username, string $password): bool
    {
        $username = trim($username);
        $password = trim($password);

        if ($username === '' || $password === '') {
            return false;
        }

        if (Auth::guard('web')->attempt([
            'username' => $username,
            'password' => $password,
        ])) {
            return true;
        }

        return $this->attemptDosenByNidn($username, $password);
    }

    private function attemptDosenByNidn(string $username, string $password): bool
    {
        if (User::query()->where('username', $username)->exists()) {
            return false;
        }

        $matches = Dosen::query()
            ->whereNotNull('nidn')
            ->where('nidn', $username)
            ->whereHas('user')
            ->limit(2)
            ->get();

        if ($matches->count() !== 1) {
            return false;
        }

        $user = $matches->first()->user;
        if (! $user) {
            return false;
        }

        if (Hash::check($password, $user->password)) {
            Auth::guard('web')->login($user);

            return true;
        }

        $dosen = $matches->first();
        $nidn = trim((string) $dosen->nidn);
        $stillDefaultPassword = filled($dosen->nip) && Hash::check((string) $dosen->nip, $user->password);

        if ($stillDefaultPassword && $nidn !== '' && hash_equals($nidn, $password)) {
            Auth::guard('web')->login($user);

            return true;
        }

        return false;
    }
}
