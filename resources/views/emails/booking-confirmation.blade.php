<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family:Segoe UI, Arial, sans-serif; color:#333;">
    <div style="max-width:650px; margin:30px auto; background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); overflow:hidden;">

        <!-- Header -->
        <div style="background:linear-gradient(135deg, #1d62b1, #143b72); padding:20px;">
            <table width="100%">
                <tr>
                    <td align="center">
                        <table>
                            <tr>
                                <td style="padding-right:10px;">
                                    <img src="https://cms.nurauto.in/img/logo.png" alt="{{ config('app.name') }} Logo" style="height:48px; width:48px; border-radius:50%; background:#fff; display:block;">
                                </td>
                                <td>
                                    <div style="font-weight:bold; font-size:20px; text-transform:uppercase; color:#fff;">
                                        {{ config('app.name') }}
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Content -->
        <div style="padding:30px 25px; line-height:1.6;">
            <h2 style="color:#143b72; font-size:20px; margin-bottom:12px;">Booking Confirmed! 🎉</h2>
            <p>Dear <strong>{{ $lead ? $lead->name : $booking->getMeta('customer_name') }}</strong>,</p>

            <p>We are excited to confirm your booking with <strong>NurAuto</strong>. Thank you for choosing us!</p>

            <p>Here are your booking details:</p>

            <!-- Booking Info -->
            <div style="margin-top:20px;">
                <h3 style="margin-bottom:8px; font-size:16px; color:#1d62b1;">Booking Summary</h3>
                <ul style="padding-left:18px; font-size:14px; line-height:1.6;">
                    <li><strong>Booking ID:</strong> #{{ strtoupper(substr($booking->uid, -6)) }}</li>
                    <li><strong>Date:</strong> {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M, Y') }}</li>
                    <li><strong>Amount:</strong> ₹{{ number_format($booking->amount, 2) }}</li>
                    <li><strong>Payment Mode:</strong> {{ ucfirst($booking->payment_mode) }}</li>
                    <li><strong>Receipt No:</strong> {{ $booking->receipt_no ?? 'N/A' }}</li>
                    @if($booking->commitment_date)
                    <li><strong>Commitment Date:</strong> {{ \Carbon\Carbon::parse($booking->commitment_date)->format('d M, Y') }}</li>
                    @endif
                </ul>
            </div>

            @if($booking->getMeta('vehicle_model'))
            <!-- Vehicle Info -->
            <div style="margin-top:20px;">
                <h3 style="margin-bottom:8px; font-size:16px; color:#1d62b1;">Vehicle Interest</h3>
                <ul style="padding-left:18px; font-size:14px; line-height:1.6;">
                    <li><strong>Model:</strong> {{ $booking->getMeta('vehicle_model') }}</li>
                </ul>
            </div>
            @endif

            @if($booking->remarks)
            <div style="margin-top:20px; background-color:#f8f9fa; padding:15px; border-radius:8px; border-left:4px solid #1d62b1;">
                <strong>Remarks:</strong><br>
                {{ $booking->remarks }}
            </div>
            @endif

            <p style="margin-top:25px;">Our team will get in touch with you shortly for the next steps.</p>

            <p style="text-align:center; margin-top:30px;">
                <a href="{{ config('app.url') }}" style="display:inline-block; padding:12px 20px; background-color:#1d62b1; color:#fff; text-decoration:none; border-radius:8px; font-weight:600;">
                    Visit Website
                </a>
            </p>
        </div>

        <!-- Footer -->
        <div style="background:#f0f2f7; text-align:center; font-size:12px; color:#777; padding:15px;">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </div>
</body>
</html>
