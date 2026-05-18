<!DOCTYPE html>
<html>
<head>
    <title>Registration Initiated</title>
</head>
<body>
    <h2>Detailed Registration Request</h2>
    <p>Dear Dealer,</p>
    <p>Please proceed with the registration for the following vehicle:</p>
    
    <ul>
        <li><strong>Customer Name:</strong> {{ $customer->name }}</li>
        <li><strong>Phone:</strong> {{ $customer->phone }}</li>
        <li><strong>Vehicle Model:</strong> {{ $customer->getMeta('bike_model') }}</li>
        <li><strong>Chassis No:</strong> {{ $customer->getMeta('chassis_no') }}</li>
    </ul>

    <p>Thank you,</p>
    <p>NurAuto Team</p>
</body>
</html>
