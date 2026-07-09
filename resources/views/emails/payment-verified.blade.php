<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Payment Verified</title>

</head>

<body style="font-family: Arial, sans-serif; background: #f8fafc; padding: 40px;">

    <div style="max-width: 600px; margin: auto; background: white; padding: 40px; border-radius: 24px;">

        <h1 style="font-size: 32px; color: #0f172a; margin-bottom: 20px;">

            Payment Verified ✅

        </h1>

        <p style="font-size: 16px; color: #475569; line-height: 1.8;">

            Hi {{ $order->user->name }},

        </p>

        <p style="font-size: 16px; color: #475569; line-height: 1.8;">

            Your payment for order

            <strong>#{{ $order->id }}</strong>

            has been verified successfully.

        </p>

        <p style="font-size: 16px; color: #475569; line-height: 1.8;">

            Your order is now being processed by the seller.

        </p>

        <div style="margin-top: 40px;">

            <a href="{{ url('/my-orders') }}"
               style="display: inline-block;
                      background: #2563eb;
                      color: white;
                      padding: 14px 28px;
                      border-radius: 14px;
                      text-decoration: none;
                      font-weight: bold;">

                View My Orders

            </a>

        </div>

    </div>

</body>

</html>
