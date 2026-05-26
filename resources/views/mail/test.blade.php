<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;">
  <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f1f5f9;padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:520px;">
          <tr>
            <td style="background-color:#991b1b;border-radius:12px 12px 0 0;padding:24px 36px;text-align:center;">
              <div style="font-size:20px;font-weight:700;color:#ffffff;">IT Support</div>
              <div style="font-size:12px;color:#fca5a5;margin-top:2px;">{{ config('app.name') }}</div>
            </td>
          </tr>
          <tr>
            <td style="background-color:#ffffff;padding:36px;border-radius:0 0 12px 12px;">
              <p style="margin:0 0 16px;font-size:22px;">✅</p>
              <p style="margin:0 0 12px;font-size:16px;font-weight:600;color:#1e293b;">Konfigurasi email berhasil!</p>
              <p style="margin:0 0 20px;font-size:14px;color:#475569;line-height:1.7;">
                Email ini dikirim sebagai uji coba dari halaman <strong>Pengaturan</strong>. Jika Anda menerima email ini, berarti konfigurasi SMTP Anda sudah benar.
              </p>
              <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:16px;margin-bottom:20px;">
                <tr><td style="font-size:12px;color:#64748b;">Dikirim pada: <strong style="color:#1e293b;">{{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</strong></td></tr>
                <tr><td style="font-size:12px;color:#64748b;padding-top:4px;">Aplikasi: <strong style="color:#1e293b;">{{ config('app.name') }}</strong></td></tr>
              </table>
              <p style="margin:0;font-size:12px;color:#94a3b8;">Mohon abaikan email ini.</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
