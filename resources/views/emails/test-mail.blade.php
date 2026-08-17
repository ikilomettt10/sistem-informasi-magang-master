<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email uji — {{ $appName }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f6f9;font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f3f6f9;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background:#ffffff;border-radius:8px;overflow:hidden;">
                    <tr>
                        <td style="background-color:#3b5de7;padding:24px;text-align:center;color:#ffffff;">
                            <h1 style="margin:0;font-size:20px;">{{ $appName }}</h1>
                            <p style="margin:8px 0 0;font-size:14px;color:rgba(255,255,255,.85);">Email uji SMTP</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 24px;color:#343a40;font-size:15px;line-height:1.6;">
                            <p style="margin:0 0 16px;">Halo, <strong>{{ $userName }}</strong>.</p>
                            <p style="margin:0 0 16px;">
                                Ini email uji dari Pengaturan Aplikasi. Jika Anda menerima pesan ini,
                                konfigurasi SMTP sudah berfungsi dan sistem dapat mengirim link reset password.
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
