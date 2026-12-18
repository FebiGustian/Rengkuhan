<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Pembayaran Kegiatan</title>
</head>
<body style="margin:0; padding:24px; background:#f4f7fb; font-family:'Segoe UI', Arial, sans-serif; color:#2e2154;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:16px; border:1px solid #e6dff5; overflow:hidden;">
        <div style="background:#5d4692; color:#ffffff; padding:24px 28px;">
            <h1 style="margin:0; font-size:20px; font-weight:800;">Invoice Pembayaran Kegiatan</h1>
            <p style="margin:6px 0 0; font-size:13px; opacity:0.9;">Ranah Rengkuh · Aksiara</p>
        </div>

        <div style="padding:28px;">
            <p style="margin:0 0 16px; font-size:14px; line-height:1.6;">
                Halo <strong>{{ $volunteer?->Nama ?? 'Volunteer' }}</strong>,<br>
                Terima kasih! Pembayaran Anda untuk kegiatan berikut telah berhasil dikonfirmasi.
            </p>

            <table style="width:100%; border-collapse:collapse; margin:20px 0; font-size:13px;">
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; color:#6a5c8e;">No. Invoice / Order ID</td>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; text-align:right; font-weight:700;">
                        {{ $pembayaran->Order_ID ?: ('INV-'.$pembayaran->ID_Pembayaran) }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; color:#6a5c8e;">Nama Kegiatan</td>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; text-align:right; font-weight:700;">
                        {{ $kegiatan?->Nama_Kegiatan ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; color:#6a5c8e;">Tanggal Kegiatan</td>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; text-align:right;">
                        {{ $kegiatan?->Tanggal_Kegiatan ? \Carbon\Carbon::parse($kegiatan->Tanggal_Kegiatan)->translatedFormat('d F Y') : '-' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; color:#6a5c8e;">Lokasi</td>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; text-align:right;">
                        {{ $kegiatan?->Lokasi ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; color:#6a5c8e;">Metode Pembayaran</td>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; text-align:right;">
                        {{ $pembayaran->Metode_Pembayaran ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; color:#6a5c8e;">Status</td>
                    <td style="padding:10px 0; border-bottom:1px solid #eee8fa; text-align:right; font-weight:700; color:#17834a;">
                        {{ $pembayaran->Status }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:12px 0; color:#3b2a68; font-weight:700;">Total Pembayaran</td>
                    <td style="padding:12px 0; text-align:right; font-size:16px; font-weight:800; color:#3b2a68;">
                        Rp {{ number_format((float) $pembayaran->Nominal, 0, ',', '.') }}
                    </td>
                </tr>
            </table>

            <div style="margin-top:24px; padding:18px 20px; background:#f5f1fc; border-radius:12px; border:1px solid #e2d8f7;">
                <p style="margin:0 0 10px; font-size:14px; font-weight:700; color:#3b2a68;">
                    Gabung ke Grup WhatsApp Ranah Rengkuh
                </p>
                <p style="margin:0 0 14px; font-size:13px; color:#55447a; line-height:1.5;">
                    Yuk bergabung ke grup WhatsApp resmi Ranah Rengkuh untuk mendapatkan informasi terbaru, koordinasi kegiatan, dan update dari panitia:
                </p>
                <a href="{{ $whatsappGroupUrl }}" target="_blank" rel="noopener noreferrer"
                   style="display:inline-block; background:#25D366; color:#ffffff; text-decoration:none; font-weight:700; font-size:13px; padding:11px 18px; border-radius:8px;">
                    Gabung Grup WhatsApp Ranah Rengkuh
                </a>
                <p style="margin:12px 0 0; font-size:11px; color:#6a5c8e; word-break:break-all;">
                    Atau buka link berikut: <a href="{{ $whatsappGroupUrl }}" style="color:#5d4692;">{{ $whatsappGroupUrl }}</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
