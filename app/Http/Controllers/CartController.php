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
        $cart = auth()->user()
            ->cart()
            ->with('items.product')
            ->first();

        return view('buyer.cart.index', compact('cart'));
    }

    public function add(Product $product)
    {
        $user = auth()->user();

        $cart = Cart::firstOrCreate([
            'user_id' => $user->id,
        ]);

        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existingItem) {

            $existingItem->increment('quantity');

        } else {

            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Product added to cart.');
    }

    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();

        return redirect()
            ->back()
            ->with('success', 'Item removed.');
    }
}