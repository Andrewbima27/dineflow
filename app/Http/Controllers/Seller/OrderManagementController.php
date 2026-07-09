<?php

namespace App\Http\Controllers\Seller;

use App\Models\Order;
use App\Models\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class OrderManagementController extends Controller
{
    public function index()
    {
        $orders = Order::with(["items.product", "user", "payment"])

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

            ->get();

        return view("seller.orders.index", compact("orders"));
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_if(
            !$order
                ->items()
                ->whereHas("product", function ($query) {
                    $query->where("seller_id", auth()->id());
                })
                ->exists(),

            403,
        );

        if (!$order->payment || $order->payment->status !== "paid") {
            return back()->with(
                "error",
                "Order payment has not been verified by admin yet.",
            );
        }

        $request->validate([
            "status" => "required|in:processed,shipped,delivered",
        ]);

        $order->update([
            "status" => $request->status,
        ]);

        $message = match ($request->status) {
            "processed" => "Your order is now being processed.",
            "shipped" => "Your order has been shipped.",
            "delivered" => "Your order has been delivered.",
        };

        Notification::create([
            "user_id" => $order->user_id,

            "title" => "Order Status Updated",

            "message" => $message,

            "is_read" => false,
        ]);

        return redirect()->back()->with("success", "Order status updated.");
    }
}
