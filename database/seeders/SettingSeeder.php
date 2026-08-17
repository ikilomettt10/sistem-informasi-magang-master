<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Services\MailSettingsService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['type' => 'general', 'key' => 'app_name', 'name' => 'Nama Aplikasi', 'value' => 'Sistem Informasi Monitoring Magang'],
            ['type' => 'file', 'key' => 'app_logo', 'name' => 'Logo Aplikasi', 'value' => 'poliwangi.png'],
            ['type' => 'file', 'key' => 'app_profile', 'name' => 'Foto Profil Default', 'value' => 'poliwangi.png'],
            ['type' => 'general', 'key' => 'app_copyright', 'name' => 'Copyright Aplikasi', 'value' => 'Copyright © '.date('Y').'. Sistem Informasi Magang.'],
            ['type' => 'file', 'key' => 'app_favicon', 'name' => 'Favicon Aplikasi', 'value' => 'poliwangi.png'],
            ['type' => 'general', 'key' => 'app_email', 'name' => 'Email Aplikasi', 'value' => 'magang.poliwangi@gmail.com'],
            ['type' => 'general', 'key' => 'app_phone', 'name' => 'Telepon Aplikasi', 'value' => '(0333) 000000'],
            ['type' => 'general', 'key' => 'app_instagram', 'name' => 'Instagram', 'value' => '#'],
            ['type' => 'general', 'key' => 'app_youtube', 'name' => 'Youtube', 'value' => '#'],
            ['type' => 'general', 'key' => 'app_facebook', 'name' => 'Facebook', 'value' => '#'],
            ['type' => 'general', 'key' => 'app_address', 'name' => 'Alamat Aplikasi', 'value' => 'Alamat Kampus'],
            ['type' => 'file', 'key' => 'app_bg', 'name' => 'Background Login', 'value' => 'app-bg.jpg'],
            ['type' => 'file', 'key' => 'app_guide', 'name' => 'Buku Panduan', 'value' => ''],
            ['type' => 'general', 'key' => 'app_template_logbook', 'name' => 'Template Logbook', 'value' => ''],
            ['type' => 'general', 'key' => 'app_template_pemberkasan', 'name' => 'Template Pemberkasan', 'value' => ''],
            ['type' => 'general', 'key' => 'app_template_visitasi', 'name' => 'Template Visitasi', 'value' => ''],
            ['type' => 'general', 'key' => 'app_template_penilaian', 'name' => 'Template Penilaian Magang', 'value' => ''],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        app(MailSettingsService::class)->seedDefaults();

        $settingsDir = public_path('storage/images/settings');
        if (! is_dir($settingsDir)) {
            File::makeDirectory($settingsDir, 0755, true);
        }

        $taSettings = base_path('../Sistem-Monitoring-TA-master/public/storage/images/settings');
        $seedAssets = database_path('seeders/assets');
        $defaults = [
            'poliwangi.png' => file_exists($taSettings.'/poliwangi.png')
                ? $taSettings.'/poliwangi.png'
                : public_path('build/images/logo-dark.png'),
            'app-bg.jpg' => file_exists($seedAssets.'/app-bg.jpg')
                ? $seedAssets.'/app-bg.jpg'
                : (file_exists($taSettings.'/bg.jpeg')
                    ? $taSettings.'/bg.jpeg'
                    : public_path('build/images/bg-effect-1.jpg')),
            'favicon.ico' => public_path('build/images/favicon.ico'),
        ];

        foreach ($defaults as $filename => $source) {
            if (file_exists($source) && ! file_exists($settingsDir.DIRECTORY_SEPARATOR.$filename)) {
                File::copy($source, $settingsDir.DIRECTORY_SEPARATOR.$filename);
            }
        }

        $usersDir = public_path('storage/images/users');
        if (! is_dir($usersDir)) {
            File::makeDirectory($usersDir, 0755, true);
        }

        $taDefaultAvatar = base_path('../Sistem-Monitoring-TA-master/public/storage/images/users/default.png');
        $defaultAvatarTarget = $usersDir.DIRECTORY_SEPARATOR.'default.png';

        if (! file_exists($defaultAvatarTarget)) {
            if (file_exists($taDefaultAvatar)) {
                File::copy($taDefaultAvatar, $defaultAvatarTarget);
            } elseif (file_exists(public_path('build/images/users/avatar-2.jpg'))) {
                File::copy(public_path('build/images/users/avatar-2.jpg'), $defaultAvatarTarget);
            }
        }
    }
}
