<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart()->with("items.product")->first();

        return view("buyer.cart.index", compact("cart"));
    }

    public function add(Product $product)
    {
        $user = auth()->user();

        $cart = Cart::firstOrCreate([
            "user_id" => $user->id,
        ]);

        $existingItem = CartItem::where("cart_id", $cart->id)
            ->where("product_id", $product->id)
            ->first();

        if ($existingItem) {
            if ($existingItem->quantity >= $product->stock) {
                if (request()->ajax()) {
                    return response()->json(
                        [
                            "success" => false,
                            "message" => "Stock limit reached.",
                        ],
                        422,
                    );
                }

                return back()->with("error", "Stock limit reached.");
            }

            $existingItem->increment("quantity");
        } else {
            $existingItem = CartItem::create([
                "cart_id" => $cart->id,
                "product_id" => $product->id,
                "quantity" => 1,
            ]);
        }

        if (request()->ajax()) {
            $cart = auth()->user()->cart()->with("items")->first();

            return response()->json([
                "success" => true,
                "message" => "Product added to cart.",
                "cartCount" => $cart?->items()->count() ?? 0,
            ]);
        }

        return back()->with("success", "Product added to cart.");
    }

    public function increase(CartItem $cartItem)
    {
        $cartItem->increment("quantity");

        $cartItem->refresh()->load("product");

        if (request()->ajax()) {
            return response()->json([
                "success" => true,
                "quantity" => $cartItem->quantity,
                "subtotal" => $cartItem->quantity * $cartItem->product->price,
                "total" => $this->cartTotal($cartItem->cart),
                "cartCount" => $cartItem->cart->items()->count(),
            ]);
        }

        return back();
    }

    public function decrease(CartItem $cartItem)
    {
        if ($cartItem->quantity > 1) {
            $cartItem->decrement("quantity");

            $cartItem->refresh()->load("product");

            if (request()->ajax()) {
                return response()->json([
                    "success" => true,
                    "deleted" => false,
                    "quantity" => $cartItem->quantity,
                    "subtotal" =>
                        $cartItem->quantity * $cartItem->product->price,
                    "total" => $this->cartTotal($cartItem->cart),
                    "cartCount" => $cartItem->cart->items()->count(),
                ]);
            }
        } else {
            $cart = $cartItem->cart;

            $cartItem->delete();

            if (request()->ajax()) {
                return response()->json([
                    "success" => true,
                    "deleted" => true,
                    "total" => $this->cartTotal($cart),
                    "cart_empty" => $cart->items()->count() === 0,
                    "cartCount" => $cartItem->cart->items()->count(),
                ]);
            }
        }

        return back();
    }

    public function remove(CartItem $cartItem)
    {
        $cart = $cartItem->cart;

        $cartItem->delete();

        if (request()->ajax()) {
            return response()->json([
                "success" => true,
                "total" => $this->cartTotal($cart),
                "cart_empty" => $cart->items()->count() === 0,
                "cartCount" => $cart->items()->count(),
            ]);
        }

        return back()->with("success", "Item removed.");
    }

    private function cartTotal(Cart $cart)
    {
        return $cart
            ->items()
            ->with("product")
            ->get()
            ->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });
    }
}
