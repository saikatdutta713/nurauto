<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Updated</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, sans-serif; background:#f5f7fb; color:#333;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="600" style="background:#fff; border-radius:8px; overflow:hidden; margin:20px auto; box-shadow:0 2px 6px rgba(0,0,0,0.1);">

                    <!-- Header -->
                    <tr>
                        <td style="background:linear-gradient(135deg, #1d62b1, #143b72); padding:20px;">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin:0 auto;">
                                <tr>
                                    <td style="padding-right:10px; vertical-align:middle;">
                                        <img src="https://cms.nurauto.in/img/logo.png" alt="NurAuto Logo" style="height:48px; width:48px; border-radius:50%; background:#fff; display:block;">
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

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px; text-align:center;">
                            <h2 style="color:#143b72; margin:0 0 10px;">Password Reset Successful ✅</h2>
                            <p style="margin:0 0 20px; font-size:15px; color:#555;">
                                Hi <strong>{{ $user->name }}</strong>, your password for <strong>NurAuto</strong> has been successfully updated.
                            </p>

                            <div style="background:#f5f7fb; border:1px solid #e0e6ed; border-radius:6px; padding:15px; font-size:14px; color:#333; margin-bottom:20px;">
                                You can now log in using your new password.
                            </div>

                            <a href="{{ url('/login') }}" style="display:inline-block; background:#1d62b1; color:#fff; text-decoration:none; padding:12px 24px; border-radius:6px; font-weight:bold;">
                                Go to Login
                            </a>

                            {{-- <p style="margin-top:20px; font-size:13px; color:#888;">
                                Didn’t request this change? <a href="{{ url('/support') }}" style="color:#1d62b1; text-decoration:none;">Contact Support</a> immediately.
                            </p> --}}
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f5f7fb; padding:15px; text-align:center; font-size:12px; color:#888;">
                            © {{ date('Y') }} NurAuto. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>