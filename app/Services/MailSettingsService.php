<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Throwable;

class MailSettingsService
{
    public const KEY_FROM = 'app_email';

    public const KEY_HOST = 'mail_host';

    public const KEY_PORT = 'mail_port';

    public const KEY_USERNAME = 'mail_username';

    public const KEY_PASSWORD = 'mail_password';

    public const KEY_ENCRYPTION = 'mail_encryption';

    /**
     * @return list<array{type: string, key: string, name: string, value: string}>
     */
    public static function defaultRows(): array
    {
        $email = 'magang.poliwangi@gmail.com';

        return [
            ['type' => 'general', 'key' => self::KEY_FROM, 'name' => 'Email Aplikasi', 'value' => $email],
            ['type' => 'config', 'key' => self::KEY_HOST, 'name' => 'SMTP Host', 'value' => 'smtp.gmail.com'],
            ['type' => 'config', 'key' => self::KEY_PORT, 'name' => 'SMTP Port', 'value' => '587'],
            ['type' => 'config', 'key' => self::KEY_USERNAME, 'name' => 'SMTP Username', 'value' => $email],
            ['type' => 'config', 'key' => self::KEY_PASSWORD, 'name' => 'SMTP Password', 'value' => ''],
            ['type' => 'config', 'key' => self::KEY_ENCRYPTION, 'name' => 'SMTP Encryption', 'value' => 'tls'],
        ];
    }

    public static function isSecretKey(string $key): bool
    {
        return $key === self::KEY_PASSWORD;
    }

    public function seedDefaults(): void
    {
        foreach (self::defaultRows() as $row) {
            if ($row['key'] === self::KEY_PASSWORD) {
                Setting::firstOrCreate(['key' => $row['key']], $row);

                continue;
            }

            if ($row['key'] === self::KEY_FROM) {
                Setting::updateOrCreate(
                    ['key' => $row['key']],
                    ['type' => $row['type'], 'name' => $row['name'], 'value' => $row['value']]
                );

                continue;
            }

            $existing = Setting::where('key', $row['key'])->first();
            if ($existing) {
                $existing->update([
                    'type' => $row['type'],
                    'name' => $row['name'],
                ]);

                continue;
            }

            Setting::create($row);
        }
    }

    public function applyToMailConfig(): void
    {
        try {
            if (! Schema::hasTable('settings')) {
                return;
            }
        } catch (Throwable $e) {
            return;
        }

        $host = $this->plainValue(self::KEY_HOST);
        $password = $this->decryptedPassword();
        if ($host === '' || $password === '') {
            return;
        }

        $from = $this->plainValue(self::KEY_FROM) ?: $this->plainValue(self::KEY_USERNAME);
        $username = $this->plainValue(self::KEY_USERNAME) ?: $from;
        $port = (int) ($this->plainValue(self::KEY_PORT) ?: 587);
        $encryption = strtolower($this->plainValue(self::KEY_ENCRYPTION) ?: 'tls');
        $fromName = $this->plainValue('app_name') ?: config('app.name', 'Sistem Informasi Magang');

        Config::set('mail.default', 'smtp');
        Config::set('mail.mailers.smtp.transport', 'smtp');
        Config::set('mail.mailers.smtp.host', $host);
        Config::set('mail.mailers.smtp.port', $port);
        Config::set('mail.mailers.smtp.username', $username);
        Config::set('mail.mailers.smtp.password', $password);
        Config::set('mail.mailers.smtp.encryption', $encryption);
        Config::set('mail.mailers.smtp.scheme', $encryption === 'ssl' ? 'smtps' : 'smtp');

        if ($from !== '') {
            Config::set('mail.from.address', $from);
        }
        Config::set('mail.from.name', $fromName);

        try {
            app('mail.manager')->purge('smtp');
        } catch (Throwable $e) {
        }
    }

    public function encryptPassword(string $plain): string
    {
        $plain = str_replace(' ', '', trim($plain));

        return Crypt::encryptString($plain);
    }

    public function decryptedPassword(): string
    {
        $stored = $this->plainValue(self::KEY_PASSWORD);
        if ($stored === '') {
            return '';
        }

        try {
            return Crypt::decryptString($stored);
        } catch (Throwable $e) {
            return $stored;
        }
    }

    public function sendTest(User $user): void
    {
        if ($this->plainValue(self::KEY_HOST) === '' || $this->decryptedPassword() === '') {
            throw new \RuntimeException('Lengkapi SMTP Host dan SMTP Password di Pengaturan Aplikasi dulu.');
        }

        $this->applyToMailConfig();

        $to = trim((string) $user->email);
        if ($to === '') {
            throw new \RuntimeException('Akun Anda belum memiliki email. Isi email di profil dulu.');
        }

        $appName = $this->plainValue('app_name') ?: config('app.name', 'Sistem Informasi Magang');

        Mail::send('emails.test-mail', [
            'appName' => $appName,
            'userName' => $user->name ?? 'Pengguna',
        ], function ($message) use ($to, $appName) {
            $message->to($to)->subject('Email uji — '.$appName);
        });
    }

    private function plainValue(string $key): string
    {
        try {
            $setting = Setting::query()->where('key', $key)->first();
        } catch (Throwable $e) {
            return '';
        }

        if (! $setting || $setting->value === null) {
            return '';
        }

        return trim((string) $setting->value);
    }
}
