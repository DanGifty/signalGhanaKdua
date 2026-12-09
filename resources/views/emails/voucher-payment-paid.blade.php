<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Voucher payment received</title>
</head>
<body style="margin:0; padding:0; background:#f1f5f9; font-family: Arial, Helvetica, sans-serif; color:#0f172a;">
    <div style="max-width:560px; margin:0 auto; padding:24px;">
        <div style="background:#ffffff; border-radius:16px; padding:32px; border:1px solid #e2e8f0;">
            <p style="margin:0 0 4px; font-size:12px; letter-spacing:0.18em; text-transform:uppercase; color:#64748b;">Signal Ghana</p>
            <h1 style="margin:0 0 16px; font-size:22px;">New voucher payment received</h1>
            <p style="margin:0 0 24px; font-size:14px; line-height:1.6; color:#334155;">
                A customer payment was just confirmed and a voucher was issued. Transaction details are below.
            </p>

            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; color:#64748b;">Reference</td>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; font-weight:bold; text-align:right;">{{ $order->reference }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; color:#64748b;">Plan</td>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; text-align:right;">{{ $order->internetPlan?->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; color:#64748b;">Amount</td>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; font-weight:bold; text-align:right;">GH₵ {{ number_format((float) $order->total, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; color:#64748b;">Payment method</td>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; text-align:right;">{{ $order->payment_method }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; color:#64748b;">Voucher code</td>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; font-weight:bold; text-align:right;">{{ $order->voucher_code }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; color:#64748b;">Customer</td>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; text-align:right;">{{ $order->full_name }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; color:#64748b;">Phone</td>
                    <td style="padding:10px 0; border-bottom:1px solid #e2e8f0; text-align:right;">{{ $order->phone }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0; color:#64748b;">Paid at</td>
                    <td style="padding:10px 0; text-align:right;">{{ $order->updated_at?->format('d M Y, H:i') }}</td>
                </tr>
            </table>

            <p style="margin:24px 0 0; font-size:12px; color:#94a3b8;">
                This is an automated notification from the Signal Ghana admin system.
            </p>
        </div>
    </div>
</body>
</html>
