<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Payment Rejected</title>

</head>

<body style="font-family: Arial, sans-serif; background: #f8fafc; padding: 40px;">

    <div style="max-width: 600px; margin: auto; background: white; padding: 40px; border-radius: 24px;">

        <h1 style="font-size: 32px; color: #dc2626; margin-bottom: 20px;">

            Payment Rejected ❌

        </h1>

        <p style="font-size: 16px; color: #475569; line-height: 1.8;">

            Hi {{ $order->user->name }},

        </p>

        <p style="font-size: 16px; color: #475569; line-height: 1.8;">

            Unfortunately, your payment for order

            <strong>#{{ $order->id }}</strong>

            was rejected by the admin.

        </p>

        <p style="font-size: 16px; color: #475569; line-height: 1.8;">

            Please upload a valid payment proof and try again.

        </p>

        <div style="margin-top: 40px;">

            <a href="{{ url('/my-orders') }}"
               style="display: inline-block;
                      background: #dc2626;
                      color: white;
                      padding: 14px 28px;
                      border-radius: 14px;
                      text-decoration: none;
                      font-weight: bold;">

                Upload Again

            </a>

        </div>

    </div>

</body>

</html>
