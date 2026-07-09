<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\Product;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentVerifiedMail;
use App\Mail\PaymentRejectedMail;
use App\Mail\SellerNewOrderMail;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(["user", "payment"])

            ->when(request("search"), function ($query) {
                $query
                    ->where(
                        "invoice_number",
                        "like",
                        "%" . request("search") . "%",
                    )

                    ->orWhereHas("user", function ($user) {
                        $user->where(
                            "name",
                            "like",
                            "%" . request("search") . "%",
                        );
                    });
            })

            ->latest()

            ->paginate(10);

        return view("admin.orders.index", compact("orders"));
    }

    public function verify(Payment $payment)
    {
        $payment->update([
            "status" => "paid",
        ]);

        $payment->order->update([
            "status" => "processed",
        ]);

        foreach ($payment->order->items as $item) {
            $product = $item->product;

            $product->decrement("stock", $item->quantity);
        }

        Notification::create([
            "user_id" => $payment->order->user_id,

            "title" => "Payment Verified",

            "message" =>
                "Your payment has been verified and your order is being processed.",

            "is_read" => false,
        ]);

        Mail::to($payment->order->user->email)->send(
            new PaymentVerifiedMail($payment->order),
        );

        foreach ($payment->order->items as $item) {
            $seller = $item->product->seller;

            if ($seller) {
                Mail::to($seller->email)->send(
                    new SellerNewOrderMail($payment->order),
                );
            }

            if ($seller) {
                Notification::create([
                    "user_id" => $seller->id,
                    "title" => "New Paid Order",
                    "message" =>
                        "You received a paid order for " . $item->product->name,
                    "is_read" => false,
                ]);
            }
        }

        return back()->with("success", "Payment verified successfully.");
    }

    public function reject(Payment $payment)
    {
        $payment->update([
            "status" => "failed",
        ]);

        Notification::create([
            "user_id" => $payment->order->user_id,

            "title" => "Payment Rejected",

            "message" =>
                "Your payment was rejected. Please upload a valid payment proof.",

            "is_read" => false,
        ]);

        Mail::to($payment->order->user->email)->send(
            new PaymentRejectedMail($payment->order),
        );

        return back()->with("success", "Payment rejected.");
    }
}
