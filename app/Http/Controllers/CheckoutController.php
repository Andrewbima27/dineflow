<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Setting;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart()->with("items.product")->first();

        $setting = Setting::first();

        return view("buyer.checkout.index", compact("cart"));
    }

    public function process(Request $request)
    {
        $request->validate([
            "address" => "required",
            "phone" => "required",
            "shipping_method" => "required",
            "payment_method" => "required",
        ]);

        $cart = auth()->user()->cart()->with("items.product")->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route("cart.index")
                ->with("error", "Your cart is empty.");
        }

        $total = $cart->items->sum(
            fn($item) => $item->product->price * $item->quantity,
        );

        $setting = Setting::first();

        $baseDeliveryFee = $setting?->delivery_fee ?? 10000;

        $shippingCost = match ($request->shipping_method) {
            "regular" => $baseDeliveryFee,

            "express" => $baseDeliveryFee + 10000,

            "same_day" => $baseDeliveryFee + 25000,

            default => $baseDeliveryFee,
        };

        foreach ($cart->items as $item) {
            if ($item->quantity > $item->product->stock) {
                return redirect()
                    ->back()
                    ->with(
                        "error",
                        $item->product->name . " stock is insufficient.",
                    );
            }
        }

        $order = Order::create([
            "user_id" => auth()->id(),

            "invoice_number" => "INV-" . strtoupper(Str::random(10)),

            "address" => $request->address,

            "phone" => $request->phone,

            "notes" => $request->notes,

            "total_price" => $total + $shippingCost,

            "shipping_method" => $request->shipping_method,

            "status" => "pending",
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                "order_id" => $order->id,

                "product_id" => $item->product_id,

                "quantity" => $item->quantity,

                "price" => $item->product->price,

                "subtotal" => $item->product->price * $item->quantity,
            ]);
        }

        Payment::create([
            "order_id" => $order->id,

            "payment_method" => $request->payment_method,

            "amount" => $total + $shippingCost,

            "status" => "pending",
        ]);

        $cart->items()->delete();

        Notification::create([
            "user_id" => auth()->id(),

            "title" => "Order Created",

            "message" =>
                "Your order " .
                $order->invoice_number .
                " has been successfully created.",
        ]);

        return redirect("/")->with("success", "Order created successfully.");
    }
}
