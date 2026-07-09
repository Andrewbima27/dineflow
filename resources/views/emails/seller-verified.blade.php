<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Seller Verified</title>

</head>

<body style="font-family: Arial, sans-serif; background: #f8fafc; padding: 40px;">

    <div style="max-width: 600px; margin: auto; background: white; padding: 40px; border-radius: 24px;">

        <h1 style="font-size: 32px; color: #0f172a; margin-bottom: 20px;">

            Seller Account Approved 🎉

        </h1>

        <p style="font-size: 16px; color: #475569; line-height: 1.8;">

            Hi {{ $user->name }},

        </p>

        <p style="font-size: 16px; color: #475569; line-height: 1.8;">

            Your seller account has been verified successfully.

            You can now access the seller dashboard and start selling products on DineFlow.

        </p>

        <div style="margin-top: 40px;">

            <a href="{{ url('/login') }}"
               style="display: inline-block;
                      background: #2563eb;
                      color: white;
                      padding: 14px 28px;
                      border-radius: 14px;
                      text-decoration: none;
                      font-weight: bold;">

                Login Now

            </a>

        </div>

    </div>

</body>

</html>
