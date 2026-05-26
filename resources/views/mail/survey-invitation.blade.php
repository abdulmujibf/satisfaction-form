<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="x-apple-disable-message-reformatting">
  <!--[if mso]>
  <noscript>
    <xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml>
  </noscript>
  <![endif]-->
</head>

<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;">

  <!-- Wrapper -->
  <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f1f5f9;padding:32px 16px;">
    <tr>
      <td align="center">
        <!-- Card -->
        <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:560px;">

          <!-- Header -->
          <tr>
            <td style="background-color:#991b1b;border-radius:12px 12px 0 0;padding:28px 36px;text-align:center;">
              <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <td align="center">
                    <!-- Brand icon -->
                    <div style="display:inline-block;width:44px;height:44px;background-color:#dc2626;border-radius:10px;line-height:44px;text-align:center;margin-bottom:12px;border:2px solid rgba(255,255,255,0.2);">
                      <span style="font-size:22px;">🎫</span>
                    </div>
                    <div style="font-size:22px;font-weight:700;color:#ffffff;letter-spacing:-0.3px;">IT Support</div>
                    <div style="font-size:13px;color:#fca5a5;margin-top:2px;">{{ config('app.name') }}</div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="background-color:#ffffff;padding:36px 36px 28px;">

              <!-- Greeting -->
              <p style="margin:0 0 20px;font-size:16px;color:#1e293b;font-weight:600;">
                Halo, {{ $recipientName }}!
              </p>

              <p style="margin:0 0 20px;font-size:15px;color:#475569;line-height:1.7;">
                Kami dari tim <strong style="color:#1e293b;">IT Support</strong> mengucapkan terima kasih telah menggunakan layanan kami.
                Kepuasan Anda sangat berarti bagi kami untuk terus meningkatkan kualitas layanan.
              </p>

              <!-- Ticket count callout -->
              <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom:24px;">
                <tr>
                  <td style="background:linear-gradient(135deg,#fef2f2,#fee2e2);border:1px solid #fecaca;border-radius:10px;padding:20px 24px;">
                    <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                      <tr>
                        <td style="vertical-align:middle;padding-right:16px;width:52px;">
                          <div style="width:48px;height:48px;background-color:#dc2626;border-radius:10px;text-align:center;line-height:48px;font-size:22px;">
                            📋
                          </div>
                        </td>
                        <td style="vertical-align:middle;">
                          <div style="font-size:13px;color:#ef4444;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;">Tiket Menunggu Survei</div>
                          <div style="font-size:26px;font-weight:700;color:#991b1b;line-height:1.2;">{{ $pendingTicketCount }} Tiket</div>
                          <div style="font-size:13px;color:#64748b;margin-top:2px;">telah selesai dan siap untuk dinilai</div>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>

              <p style="margin:0 0 8px;font-size:14px;color:#475569;font-weight:600;">Cara mengisi survei:</p>
              <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom:28px;">
                <tr>
                  <td style="padding:4px 0;">
                    <table role="presentation" cellpadding="0" cellspacing="0">
                      <tr>
                        <td style="vertical-align:top;padding-right:10px;padding-top:1px;">
                          <div style="width:20px;height:20px;background-color:#dc2626;border-radius:50%;text-align:center;line-height:20px;font-size:11px;font-weight:700;color:#fff;">1</div>
                        </td>
                        <td style="font-size:14px;color:#475569;line-height:1.6;">Klik tombol <strong style="color:#1e293b;">"Isi Survei Sekarang"</strong> di bawah.</td>
                      </tr>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td style="padding:4px 0;">
                    <table role="presentation" cellpadding="0" cellspacing="0">
                      <tr>
                        <td style="vertical-align:top;padding-right:10px;padding-top:1px;">
                          <div style="width:20px;height:20px;background-color:#dc2626;border-radius:50%;text-align:center;line-height:20px;font-size:11px;font-weight:700;color:#fff;">2</div>
                        </td>
                        <td style="font-size:14px;color:#475569;line-height:1.6;">Pilih tiket yang ingin Anda nilai dan berikan rating kepuasan.</td>
                      </tr>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td style="padding:4px 0;">
                    <table role="presentation" cellpadding="0" cellspacing="0">
                      <tr>
                        <td style="vertical-align:top;padding-right:10px;padding-top:1px;">
                          <div style="width:20px;height:20px;background-color:#dc2626;border-radius:50%;text-align:center;line-height:20px;font-size:11px;font-weight:700;color:#fff;">3</div>
                        </td>
                        <td style="font-size:14px;color:#475569;line-height:1.6;">Tambahkan komentar atau masukan jika ada, lalu kirim.</td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>

              <!-- CTA Button -->
              <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom:28px;">
                <tr>
                  <td align="center">
                    <a href="{{ $surveyUrl }}"
                      style="display:inline-block;background-color:#dc2626;color:#ffffff;text-decoration:none;padding:14px 32px;border-radius:8px;font-size:15px;font-weight:700;letter-spacing:0.2px;box-shadow:0 4px 12px rgba(220,38,38,0.35);">
                      Isi Survei Sekarang &rarr;
                    </a>
                  </td>
                </tr>
              </table>

              <!-- Fallback URL -->
              <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <td style="border-top:1px solid #e2e8f0;padding-top:20px;">
                    <p style="margin:0 0 6px;font-size:12px;color:#94a3b8;">
                      Jika tombol di atas tidak berfungsi, salin dan tempelkan tautan berikut ke peramban Anda:
                    </p>
                    <p style="margin:0;font-size:11px;word-break:break-all;background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-family:ui-monospace,monospace;color:#475569;">
                      {{ $surveyUrl }}
                    </p>
                  </td>
                </tr>
              </table>

            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color:#f8fafc;border-top:1px solid #e2e8f0;border-radius:0 0 12px 12px;padding:20px 36px;text-align:center;">
              <p style="margin:0 0 6px;font-size:13px;color:#64748b;line-height:1.6;">
                Email ini dikirim secara otomatis karena Anda memiliki tiket IT Support yang telah diselesaikan.<br>
                Mohon jangan membalas email ini.
              </p>
              <p style="margin:0;font-size:12px;color:#94a3b8;">
                &copy; {{ date('Y') }} {{ config('app.name') }} &mdash; Tim IT Support
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>

</body>

</html>
