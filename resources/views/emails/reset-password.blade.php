<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — {{ $appName }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f6f9;font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f3f6f9;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.06);">
                    <tr>
                        <td style="background-color:#3b5de7;padding:28px 24px;text-align:center;">
                            @if (! empty($logoUrl))
                                <img src="{{ $logoUrl }}" alt="{{ $appName }}" height="56" style="display:inline-block;margin-bottom:12px;border-radius:50%;background:#fff;">
                            @endif
                            <h1 style="margin:0;color:#ffffff;font-size:20px;font-weight:600;line-height:1.4;">
                                {{ $appName }}
                            </h1>
                            <p style="margin:8px 0 0;color:rgba(255,255,255,.85);font-size:14px;">
                                Permintaan Reset Password
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 24px;color:#343a40;font-size:15px;line-height:1.6;">
                            <p style="margin:0 0 16px;">Halo, <strong>{{ $userName }}</strong>.</p>
                            <p style="margin:0 0 16px;">
                                Kami menerima permintaan untuk mereset password akun Anda.
                                Klik tombol di bawah untuk membuat password baru.
                            </p>
                            <p style="margin:0 0 24px;text-align:center;">
                                <a href="{{ $url }}"
                                   style="display:inline-block;background-color:#3b5de7;color:#ffffff;text-decoration:none;padding:12px 28px;border-radius:6px;font-weight:600;font-size:15px;">
                                    Reset Password
                                </a>
                            </p>
                            <p style="margin:0 0 12px;font-size:13px;color:#6c757d;">
                                Link ini berlaku selama <strong>{{ $expire }} menit</strong>.
                                Jika Anda tidak meminta reset password, abaikan email ini.
                            </p>
                            <p style="margin:0;font-size:12px;color:#adb5bd;word-break:break-all;">
                                Jika tombol tidak berfungsi, salin tautan berikut ke browser:<br>
                                {{ $url }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 24px;background:#f8f9fa;text-align:center;font-size:12px;color:#6c757d;">
                            &copy; {{ date('Y') }} {{ $appName }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
