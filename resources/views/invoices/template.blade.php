<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body { font-family: DejaVu Sans; }
        .title { font-size: 22px; font-weight: bold; }
    </style>
</head>
<body>

<h2 class="title">Service Invoice</h2>

<p><b>Customer:</b> {{ $booking->user_name }}</p>
<p><b>Date:</b> {{ $booking->service_date }}</p>

<hr>

<h4>Service Details</h4>
<p>{{ $details }}</p>

<h3>Total Amount: ₹{{ $amount }}</h3>

</body>
</html>
