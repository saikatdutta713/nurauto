<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to NurAuto</title>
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
            <h2 style="color:#143b72; font-size:20px; margin-bottom:12px;">Congratulations, {{ $user->name }} 🎉</h2>

            <p>We’re delighted to let you know that your profile has been successfully converted from a lead to a valued customer at <strong>NurAuto</strong>. Welcome to the NurAuto family!</p>

            <p>Here are the details we have on record for you:</p>

            <!-- Customer Info -->
            <div style="margin-top:20px;">
                <h3 style="margin-bottom:8px; font-size:16px; color:#1d62b1;">Your Information</h3>
                <ul style="padding-left:18px; font-size:14px; line-height:1.6;">
                    <li><strong>Name:</strong> {{ $user->name }}</li>
                    <li><strong>Email:</strong> {{ $user->email }}</li>
                    <li><strong>Phone:</strong> {{ $metas['phone'] ?? 'N/A' }}</li>
                    <li><strong>Address:</strong> {{ $metas['address'] ?? 'N/A' }}</li>
                    <li><strong>District:</strong> {{ $metas['district'] ?? 'N/A' }}</li>
                </ul>
            </div>

            <!-- Family Info -->
            <div style="margin-top:20px;">
                <h3 style="margin-bottom:8px; font-size:16px; color:#1d62b1;">Your Family</h3>
                <ul style="padding-left:18px; font-size:14px; line-height:1.6;">
                    <li><strong>Father's Name:</strong> {{ $metas['father_name'] ?? 'N/A' }}</li>
                    <li><strong>Nominee Name:</strong> {{ $metas['nominee_name'] ?? 'N/A' }}</li>
                    <li><strong>Relationship with Nominee:</strong> {{ $metas['relationship'] ?? 'N/A' }}</li>
                </ul>
            </div>

            <!-- Vehicle Info -->
            <div style="margin-top:20px;">
                <h3 style="margin-bottom:8px; font-size:16px; color:#1d62b1;">Your Vehicle</h3>
                <ul style="padding-left:18px; font-size:14px; line-height:1.6;">
                    <li><strong>Bike Model:</strong> {{ $metas['bike_model'] ?? 'N/A' }}</li>
                    <li><strong>Chassis No:</strong> {{ $metas['chassis_no'] ?? 'N/A' }}</li>
                    <li><strong>Engine No:</strong> {{ $metas['engine_no'] ?? 'N/A' }}</li>
                    <li><strong>On-Road Price:</strong> {{ $metas['on_road_price'] ?? 'N/A' }}</li>
                </ul>
            </div>

            <!-- Finance Info -->
            @if(($metas['payment_mode'] ?? '') === 'finance')
            @php $financier = \App\Models\User::where('id', $metas['financier_id'])->first(); @endphp

            <div style="margin-top:20px;">
                <h3 style="margin-bottom:8px; font-size:16px; color:#1d62b1;">Your Finance Plan</h3>
                <ul style="padding-left:18px; font-size:14px; line-height:1.6;">
                    <li><strong>Down Payment:</strong> {{ $metas['down_payment'] ?? 'N/A' }}</li>
                    <li><strong>Financier:</strong> {{ $financier?->name ?? 'N/A' }}</li>
                    <li><strong>Tenure:</strong> {{ $metas['tenure'] ?? 'N/A' }} months</li>
                    <li><strong>Monthly EMI:</strong> {{ $metas['monthly_amount'] ?? 'N/A' }}</li>
                    <li><strong>First EMI Date:</strong> {{ $metas['first_emi_date'] ?? 'N/A' }}</li>
                </ul>
            </div>
            @else
            <div style="margin-top:20px;">
                <h3 style="margin-bottom:8px; font-size:16px; color:#1d62b1;">Payment Summary</h3>
                <ul style="padding-left:18px; font-size:14px; line-height:1.6;">
                    <li><strong>Payment Mode:</strong> {{ ucfirst($metas['payment_mode'] ?? 'N/A') }}</li>
                    <li><strong>Bike Price:</strong> {{ $metas['bike_price'] ?? 'N/A' }}</li>
                </ul>
            </div>
            @endif

            <!-- Submitted Documents -->
            @if(!empty($documents))
            <div style="margin-top:20px;">
                <h3 style="margin-bottom:8px; font-size:16px; color:#1d62b1;">Submitted Documents</h3>
                <ul style="padding-left:18px; font-size:14px; line-height:1.6;">
                    @foreach($documents as $docName => $status)
                     @if(!empty($metas[$docName]))
                        <li><strong>{{ $documents[$docName] }}:</strong> {{ $metas[$docName] ? 'Yes' : 'No' }}</li>
                     @endif
                    @endforeach
                </ul>
            </div>
            @endif


            <p style="margin-top:25px;">We’re committed to ensuring the best experience for you. If you have any questions, please reach us anytime.</p>

            <p style="text-align:center; margin-top:30px;">
                <a href="{{ route('dashboard') }}" style="display:inline-block; padding:12px 20px; background-color:#1d62b1; color:#fff; text-decoration:none; border-radius:8px; font-weight:600;">
                    Visit Your Dashboard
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

