<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $booking->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; color: #333; margin: 0; padding: 0; }
        .container { width: 90%; margin: 30px auto; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { margin: 10px 0 5px; font-size: 24px; }
        .header img { max-height: 80px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f8f8f8; }
        .total { text-align: right; font-weight: bold; }
        .footer { margin-top: 40px; text-align: center; font-size: 13px; color: #666; }
        .print-btn {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 15px;
        }
        .print-btn:hover {
            background: #0056b3;
        }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Print Button -->
        <div style="text-align: right;">
            <a href="#" class="print-btn" onclick="window.print()">🖨️ Print Invoice</a>
        </div>

        <!-- Header with Logo -->
        <div class="header">
            <img src="https://cms.nurauto.in/img/logo.png" alt="">
            <h2>Service Invoice</h2>
            <p><strong>Invoice #{{ $booking->id }}</strong> | Date: {{ \Carbon\Carbon::now()->format('d M Y') }}</p>
        </div>

        <!-- Customer Details -->
        <h4>Customer Details</h4>
        <p><b>Name:</b> {{ $booking->user_name ?? 'N/A' }}</p>
        <p><b>Email:</b> {{ $booking->user_email ?? 'N/A' }}</p>
        <p><b>Mobile:</b> {{ $booking->user_mobile ?? 'N/A' }}</p>

        <!-- Service Details -->
        <h4>Service Details</h4>
        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time Slot</th>
                    <th>Cost</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($booking->services_list))
                    @foreach($booking->services_list as $service)
                        <tr>
                            <td>{{ $service['name'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->service_date)->format('d M Y') }}</td>
                            <td>{{ $booking->time_slot ?? 'N/A' }}</td>
                            <td>₹{{ number_format($service['price'], 2) }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" style="text-align:center;">No services found</td>
                    </tr>
                @endif

                <tr>
                    <td colspan="3" class="total">Total</td>
                    <td><b>₹{{ number_format($booking->total_amount ?? 0, 2) }}</b></td>
                </tr>
            </tbody>
        </table>

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for choosing our service!</p>
            <p><b>{{ config('app.name') }}</b></p>
        </div>
    </div>

    <script>
        // Optional: Auto-print on load if needed
        // window.onload = () => window.print();
    </script>
</body>
</html>
