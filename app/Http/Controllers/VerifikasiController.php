<?php

namespace App\Http\Controllers;

use App\Services\PenilaianService;

class VerifikasiController extends Controller
{
    public function __construct(private PenilaianService $penilaianService)
    {
    }

    public function show(string $token)
    {
        return view('verifikasi', $this->penilaianService->verifikasiByToken($token));
    }
}
