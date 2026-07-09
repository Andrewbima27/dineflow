<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            "rating" => "required|integer|min:1|max:5",
            "comment" => "required|string|max:500",
            "images.*" => "image|mimes:jpg,jpeg,png,webp|max:4096",
        ]);

        $hasPurchased = OrderItem::whereHas("order", function ($query) {
            $query
                ->where("user_id", auth()->id())
                ->where("status", "delivered");
        })
            ->where("product_id", $product->id)
            ->exists();

        if (!$hasPurchased) {
            return back()->with(
                "error",
                "You can only review purchased products.",
            );
        }

        $alreadyReviewed = Review::where("user_id", auth()->id())
            ->where("product_id", $product->id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with("error", "You already reviewed this product.");
        }

        $imagePaths = [];

        if ($request->hasFile("images")) {
            foreach ($request->file("images") as $image) {
                $imagePaths[] = $image->store("reviews", "public");
            }
        }

        Review::create([
            "user_id" => auth()->id(),
            "product_id" => $product->id,
            "rating" => $request->rating,
            "comment" => $request->comment,
            "images" => $imagePaths,
        ]);

        return back()->with("success", "Review submitted successfully.");
    }
}
