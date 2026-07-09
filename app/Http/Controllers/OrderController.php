<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Mail\PaymentUploadedMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Models\Notification;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(["items.product", "payment"])
            ->where("user_id", auth()->id())
            ->latest()
            ->get();

        return view("buyer.orders.index", compact("orders"));
    }

    public function uploadProof(Request $request, $id)
    {
        $payment = Payment::with("order")->findOrFail($id);

        if (!$payment->order) {
            return back()->with("error", "Order not found.");
        }

        if ($payment->order->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            "payment_proof" => "required|mimes:jpg,jpeg,png,webp|max:4096",
        ]);

        $path = $request
            ->file("payment_proof")
            ->store("payment-proofs", "public");

        Payment::where("id", $payment->id)->update([
            "payment_proof" => $path,
            "status" => "pending_verification",
        ]);

        $admins = User::role("admin")->get();

        foreach ($admins as $admin) {
            Mail::to($admin->email)->send(new PaymentUploadedMail($payment));

            Notification::create([
                "user_id" => $admin->id,
                "title" => "New Payment Proof",
                "message" =>
                    auth()->user()->name .
                    " uploaded a payment proof for order " .
                    $payment->order->invoice_number,
                "is_read" => false,
            ]);
        }

        return redirect()
            ->route("orders.index")
            ->with("success", "Payment proof uploaded successfully.");
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(["items.product", "payment"]);

        return view("buyer.orders.show", compact("order"));
    }

    public function invoice(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        return view("buyer.orders.invoice", compact("order"));
    }

    public function notifications()
    {
        $notifications = auth()
            ->user()
            ->notifications()
            ->latest()
            ->paginate(10);

        auth()
            ->user()
            ->notifications()
            ->where("is_read", false)
            ->update([
                "is_read" => true,
            ]);

        return view(
            "buyer.notifications.index",

            compact("notifications"),
        );
    }
}
