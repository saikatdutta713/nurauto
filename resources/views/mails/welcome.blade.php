<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to {{ config('app.name') }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family:Segoe UI, Arial, sans-serif; color:#333;">
    <div style="max-width:600px; margin:30px auto; background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); overflow:hidden;">

        <!-- Header -->
        <div style="background:linear-gradient(135deg, #1d62b1, #143b72); padding:20px;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td align="center" style="vertical-align:middle; text-align:center;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin:0 auto;">
                            <tr>
                                <td style="padding-right:10px; vertical-align:middle;">
                                    <img src="https://cms.nurauto.in/img/logo.png" alt="{{ config('app.name') }} Logo" style="height:48px; width:48px; border-radius:50%; background:#fff; display:block;">
                                </td>
                                <td style="vertical-align:middle;">
                                    <div style="font-weight:bold; font-size:20px; text-transform:uppercase; color:#fff;">
                                        {{ config('app.name', 'NurAuto') }}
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
            <h2 style="color:#143b72; font-size:20px; margin-bottom:12px;">Hello, {{ $user->name }} 👋</h2>
            <p>Your account has been created on <strong>{{ config('app.name') }}</strong>.</p>

            <!-- Account Details -->
            <div style="background:#f9fbff; border:1px solid #e1e6f0; border-radius:10px; padding:15px; margin-top:20px;">
                <p style="margin:8px 0; font-size:14px;"><strong>User ID (email):</strong> {{ $user->email }}</p>
                @if($password)
                    <p style="margin:8px 0; font-size:14px;"><strong>Password:</strong> {{ $password }}</p>
                @endif
            </div>

            <p style="margin-top:20px;">Please log in and change your password immediately for security.</p>

            <p style="text-align:center; margin-top:30px;">
                <a href="{{ config('app.url') . '/login' }}" style="display:inline-block; padding:12px 20px; background-color:#1d62b1; color:#fff; text-decoration:none; border-radius:8px; font-weight:600;">
                    Login to Your Account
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

