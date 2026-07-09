<h1>New Payment Proof Uploaded</h1>

<p>
    Buyer has uploaded a payment proof.
</p>

<p>
    Invoice:
    {{ $payment->order->invoice_number }}
</p>

<p>
    Buyer:
    {{ $payment->order->user->name }}
</p>

<p>
    Please verify the payment in admin panel.
</p>
