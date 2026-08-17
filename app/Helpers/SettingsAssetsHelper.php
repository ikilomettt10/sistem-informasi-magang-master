<?php

use App\Models\Setting;

if (! function_exists('getSetting')) {
    function getSetting(string $key): string
    {
        $defaults = [
            'app_name' => config('app.name', 'Sistem Informasi Magang'),
            'app_logo' => 'poliwangi.png',
            'app_favicon' => 'poliwangi.png',
            'app_copyright' => '© '.date('Y').' Sistem Informasi Magang',
            'app_email' => 'magang.poliwangi@gmail.com',
            'app_phone' => '',
            'app_address' => '',
            'app_instagram' => '#',
            'app_youtube' => '#',
            'app_facebook' => '#',
            'app_bg' => 'app-bg.jpg',
            'app_guide' => '',
            'app_template_logbook' => '',
            'app_template_pemberkasan' => '',
            'app_template_visitasi' => '',
            'app_template_penilaian' => '',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => '587',
            'mail_username' => 'magang.poliwangi@gmail.com',
            'mail_encryption' => 'tls',
        ];

        try {
            $setting = Setting::where('key', $key)->first();
            if ($setting && $setting->value !== null && $setting->value !== '') {
                return $setting->value;
            }
        } catch (Throwable $e) {
        }

        return $defaults[$key] ?? '';
    }
}

if (! function_exists('settingAsset')) {
    function settingAsset(string $key): string
    {
        $value = getSetting($key);

        if ($value === '') {
            return '';
        }

        return asset('storage/images/settings/'.$value);
    }
}

if (! function_exists('pdfSettingImagePath')) {
    /**
     * Absolute filesystem path for DomPDF logos under images/settings.
     * Prefer app_logo setting, with fallbacks for legacy filenames.
     */
    function pdfSettingImagePath(?string $filename = null): string
    {
        $filename = $filename ?: getSetting('app_logo');
        if ($filename === '') {
            $filename = 'poliwangi.png';
        }

        $candidates = [
            public_path('storage/images/settings/'.$filename),
            storage_path('app/public/images/settings/'.$filename),
            public_path('storage/images/settings/poliwangi.png'),
            storage_path('app/public/images/settings/poliwangi.png'),
            public_path('build/images/poliwangi.png'),
            public_path('storage/images/settings/Logo_Poliwangi.png'),
            storage_path('app/public/images/settings/Logo_Poliwangi.png'),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return $candidates[0];
    }
}

if (! function_exists('userAvatarUrl')) {
    function userAvatarUrl(?string $image = null, ?string $name = null): string
    {
        $filename = $image ?: 'default.png';

        if ($filename !== 'default.png' && $filename !== '') {
            $userFile = public_path('storage/images/users/'.$filename);

            if (is_file($userFile)) {
                return asset('storage/images/users/'.$filename);
            }
        }

        $profileImage = getSetting('app_profile') ?: 'poliwangi.png';

        return asset('storage/images/settings/'.$profileImage);
    }
}
