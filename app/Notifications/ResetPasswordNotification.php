<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $appName = getSetting('app_name') ?: config('app.name');
        $expire = (int) config('auth.passwords.users.expire', 60);
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->from(getSetting('app_email') ?: config('mail.from.address'), $appName)
            ->subject('Reset Password — '.$appName)
            ->view('emails.reset-password', [
                'url' => $url,
                'userName' => $notifiable->name ?? 'Pengguna',
                'appName' => $appName,
                'logoUrl' => settingAsset('app_logo'),
                'expire' => $expire,
            ]);
    }
}
