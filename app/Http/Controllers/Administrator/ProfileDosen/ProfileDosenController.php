<?php

namespace App\Http\Controllers\Administrator\ProfileDosen;

use App\Http\Controllers\Controller;
use App\Services\ProfileService;

class ProfileDosenController extends Controller
{
    public function __construct(private ProfileService $profileService)
    {
    }

    public function index()
    {
        return view('administrator.profile-dosen.index', [
            'title' => 'Profile Dosen',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Profile Dosen', 'is_active' => true],
            ],
            'data' => $this->profileService->listDosenProfiles(),
        ]);
    }
}
