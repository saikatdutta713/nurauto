<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to NurAuto</title>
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
                                <!-- Logo -->
                                <td style="padding-right:10px; vertical-align:middle;">
                                    <img src="https://nurauto.poqolo.com/img/logo.png" alt="NurAuto Logo" style="height:48px; width:48px; border-radius:50%; background:#fff; display:block;">
                                </td>
                                <!-- App Name -->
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
            <h2 style="color:#143b72; font-size:20px; margin-bottom:12px;">Hello {{ $user->name ?? 'there' }},</h2>
            <p>You recently requested to reset your password for <strong>{{ config('app.name') }}</strong>. Click the button below to reset it. This link will expire in {{ config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60) }} minutes.</p>

            <p style="text-align:center;">
                <a href="{{ $url }}" style="display:inline-block;padding:12px 20px;text-decoration:none;border-radius:6px;background:#2563eb;color:#fff;">
                Reset Password
                </a>
            </p>

            <p>If you did not request a password reset, please ignore this email.</p>

            <p>— {{ config('app.name') }} Team</p>
        </div>

        <!-- Footer -->
        <div style="background:#f0f2f7; text-align:center; font-size:12px; color:#777; padding:15px;">
            &copy; {{ date('Y') }} NurAuto. All rights reserved.
        </div>
    </div>
</body>
</html>
