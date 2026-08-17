<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

class SettingService
{
    private const PROTECTED_FILES = [
        'poliwangi.png',
        'app-bg.jpg',
        'bg.jpeg',
        'logo-dark.png',
        'favicon.ico',
    ];

    public function listForIndex(): Collection
    {
        return Setting::query()->orderBy('name')->get();
    }

    public function update(Setting $setting, ?string $value, ?UploadedFile $file = null): Setting
    {
        if ($setting->type === 'file' && $file) {
            $value = $this->storeSettingFile($setting, $file);
        } elseif (MailSettingsService::isSecretKey($setting->key)) {
            $plain = trim((string) $value);
            if ($plain === '') {
                return $setting;
            }
            $value = app(MailSettingsService::class)->encryptPassword($plain);
        }

        $setting->update(['value' => $value ?? '']);

        return $setting->fresh();
    }

    private function storeSettingFile(Setting $setting, UploadedFile $file): string
    {
        $filename = time().'_'.rand(0, 9999999).'.'.$file->getClientOriginalExtension();
        $directory = public_path('storage/images/settings');

        if (! is_dir($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $file->move($directory, $filename);

        if (
            $setting->value
            && file_exists($directory.DIRECTORY_SEPARATOR.$setting->value)
            && ! in_array($setting->value, self::PROTECTED_FILES, true)
        ) {
            File::delete($directory.DIRECTORY_SEPARATOR.$setting->value);
        }

        return $filename;
    }
}
