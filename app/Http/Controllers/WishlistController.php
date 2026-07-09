<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with("product")

            ->where("user_id", auth()->id())

            ->latest()

            ->get();

        return view(
            "buyer.wishlist.index",

            compact("wishlists"),
        );
    }

    public function store(Product $product)
    {
        Wishlist::firstOrCreate([
            "user_id" => auth()->id(),
            "product_id" => $product->id,
        ]);

        if (request()->ajax()) {
            return response()->json([
                "success" => true,
            ]);
        }

        return back();
    }

    public function destroy(Wishlist $wishlist)
    {
        $wishlist->delete();

        if (request()->ajax()) {
            return response()->json([
                "success" => true,
            ]);
        }

        return back();
    }
}
