<?php

namespace App\Http\Controllers\Administrator\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\SettingRequest;
use App\Models\Setting;
use App\Services\MailSettingsService;
use App\Services\SettingService;
use App\Services\SettingPenilaianService;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    public function __construct(
        private SettingService $settingService,
        private SettingPenilaianService $settingPenilaianService,
        private MailSettingsService $mailSettingsService
    ) {
    }

    public function index()
    {
        $this->authorize('viewAny', Setting::class);

        $showAppSettings = isActiveRole('Super_Admin');
        $showPenilaianSettings = isActiveRole('Koordinator_Magang');

        $data = [
            'title' => 'Pengaturan Aplikasi',
            'mods' => 'setting',
            'breadcrumbs' => [
                [
                    'title' => 'Dashboard',
                    'url' => route('apps.dashboard'),
                ],
                [
                    'title' => 'Pengaturan',
                    'is_active' => true,
                ],
                [
                    'title' => 'Aplikasi',
                    'is_active' => true,
                ],
            ],
            'showAppSettings' => $showAppSettings,
            'showPenilaianSettings' => $showPenilaianSettings,
            'data' => $showAppSettings ? $this->settingService->listForIndex() : collect(),
            'bobotPenilaian' => $showPenilaianSettings ? $this->settingPenilaianService->getBobotList() : collect(),
            'kriteriaPenilaian' => $showPenilaianSettings ? $this->settingPenilaianService->getKriteriaGrouped() : [],
            'activePeriode' => $showPenilaianSettings ? $this->settingPenilaianService->getActivePeriode() : null,
        ];

        return view('administrator.setting.index', $data);
    }

    public function show(Setting $setting): JsonResponse
    {
        $this->authorize('view', $setting);

        $payload = $setting->toArray();
        if (MailSettingsService::isSecretKey($setting->key)) {
            $payload['value'] = '';
            $payload['is_secret'] = true;
            $payload['has_value'] = $setting->value !== null && $setting->value !== '';
        }

        return response()->json($payload);
    }

    public function update(SettingRequest $request, Setting $setting)
    {
        $this->authorize('update', $setting);

        try {
            $this->settingService->update(
                $setting,
                $request->value,
                $request->hasFile('file') ? $request->file('file') : null
            );
            $this->mailSettingsService->applyToMailConfig();

            return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
