<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Pesanan | HeritageWorks</title>
</head>
<body style="margin:0; padding:0; background-color:#1F2A44; font-family: Arial, Helvetica, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#1F2A44; padding: 40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 480px; background-color:#28344F; border: 1px solid rgba(242,237,230,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="padding: 32px 32px 16px 32px; text-align: center; border-bottom: 1px solid rgba(242,237,230,0.1);">
                            <div style="font-family: Georgia, serif; font-size: 24px; color: #F2EDE6; letter-spacing: 1px;">HeritageWorks</div>
                            <div style="font-family: 'Courier New', monospace; font-size: 10px; color: #B8975A; text-transform: uppercase; letter-spacing: 2px; margin-top: 4px;">Est. 2018 &middot; Bandung</div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 32px;">
                            <p style="color:#B7B2A9; font-size: 14px; margin: 0 0 24px 0;">Halo {{ $order->customer_name }},</p>

                            <p style="color:#F2EDE6; font-size: 15px; line-height: 1.6; margin: 0 0 24px 0;">
                                Status pesanan Anda <strong>#{{ $order->id }}</strong> telah diperbarui menjadi:
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin: 0 0 24px 0;">
                                <tr>
                                    <td style="background-color: #B8975A; color: #1F2A44; font-family: 'Courier New', monospace; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; padding: 10px 20px;">
                                        {{ $statusLabel }}
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top: 1px solid rgba(242,237,230,0.1); padding-top: 16px; margin-top: 16px;">
                                <tr>
                                    <td style="color:#B7B2A9; font-size: 13px; padding: 6px 0;">Nomor Pesanan</td>
                                    <td style="color:#F2EDE6; font-size: 13px; text-align: right; padding: 6px 0;">#{{ $order->id }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#B7B2A9; font-size: 13px; padding: 6px 0;">Total Pembayaran</td>
                                    <td style="color:#B8975A; font-size: 14px; font-weight: bold; text-align: right; padding: 6px 0;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#B7B2A9; font-size: 13px; padding: 6px 0;">Tanggal Order</td>
                                    <td style="color:#F2EDE6; font-size: 13px; text-align: right; padding: 6px 0;">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top: 32px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/profile') }}" style="display:inline-block; background-color:#B8975A; color:#1F2A44; font-family: 'Courier New', monospace; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; text-decoration: none; padding: 14px 32px;">
                                            Lihat Detail Pesanan
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding: 24px 32px; border-top: 1px solid rgba(242,237,230,0.1); text-align: center;">
                            <p style="color:#B7B2A9; font-size: 11px; margin: 0; font-family: 'Courier New', monospace; text-transform: uppercase; letter-spacing: 1px;">
                                HeritageWorks &copy; {{ date('Y') }} &mdash; Dibuat dengan kecintaan pada denim &amp; kriya klasik
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>