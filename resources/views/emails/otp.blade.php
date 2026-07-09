<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>OTP Verification</title>

</head>

<body style="font-family: Arial, sans-serif; background: #f8fafc; padding: 40px;">

    <div style="max-width: 600px; margin: auto; background: white; padding: 40px; border-radius: 24px;">

        <h1 style="font-size: 32px; color: #0f172a; margin-bottom: 20px;">

           OTP Verification

        </h1>

        <p style="font-size: 16px; color: #475569; line-height: 1.8;">

            Hi {{ $user->name }},

        </p>

        <p style="font-size: 16px; color: #475569; line-height: 1.8;">

            Your verification code is:

        </p>

        <div style="margin: 30px 0;">

            <div style="font-size: 42px;
                        font-weight: bold;
                        letter-spacing: 10px;
                        color: #2563eb;">

                {{ $otp }}

            </div>

        </div>

        <p style="font-size: 14px; color: #94a3b8;">

            This OTP will expire in 10 minutes.

        </p>

    </div>

</body>

</html>
