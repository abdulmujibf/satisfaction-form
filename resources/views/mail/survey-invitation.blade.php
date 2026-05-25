<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body
  style="font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; line-height: 1.6; color: #334155; max-width: 36rem; margin: 0 auto; padding: 1.5rem;">
  <p style="margin: 0 0 1rem;">Halo <strong>{{ $recipientName }}</strong>,</p>

  <p style="margin: 0 0 1rem;">
    Anda memiliki <strong>{{ $pendingTicketCount }}</strong>
    tiket layanan IT yang telah ditutup dan menunggu tanggapan survei kepuasan.
  </p>

  <p style="margin: 0 0 1rem;">
    Silakan klik tombol di bawah untuk membuka halaman survei:
  </p>

  <p style="margin: 0 0 1.5rem;">
    <a href="{{ $surveyUrl }}"
      style="display: inline-block; background: #2563eb; color: #fff; text-decoration: none; padding: 0.65rem 1.25rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem;">
      Buka halaman survei
    </a>
  </p>

  <p style="margin: 0 0 0.5rem; font-size: 0.8125rem; color: #64748b;">
    Jika tombol tidak berfungsi, salin tautan berikut ke peramban Anda:
  </p>
  <p    style="margin: 0 0 1.5rem; font-size: 0.75rem; word-break: break-all; background: #f1f5f9; padding: 0.75rem; border-radius: 0.375rem; font-family: ui-monospace, monospace;">
    {{ $surveyUrl }}
  </p>

  <p style="margin: 0; font-size: 0.875rem; color: #64748b;">
    Terima kasih atas waktu Anda.<br>
    <span style="color: #94a3b8;">{{ config('app.name') }}</span>
  </p>
</body>

</html>
