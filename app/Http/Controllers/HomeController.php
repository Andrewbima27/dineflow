<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(["category", "reviews.user"])
            ->where("is_active", true)
            ->when(request("search"), function ($query) {
                $query->where("name", "like", "%" . request("search") . "%");
            })
            ->when(request("category"), function ($query) {
                $query->where("category_id", request("category"));
            })
            ->latest()
            ->paginate(6);

        $categories = Category::latest()->get();

        if ($request->ajax()) {
            return view(
                "public.partials.products",

                compact("products"),
            )->render();
        }

        $featuredProducts = Product::with(["category", "reviews.user"])
            ->withAvg("reviews", "rating")
            ->withCount(["reviews", "orderItems"])
            ->where("is_active", true)
            ->where("stock", ">", 0)
            ->orderByDesc("reviews_avg_rating")
            ->orderByDesc("order_items_count")
            ->orderByDesc("reviews_count")
            ->take(6)
            ->get();

        return view(
            "public.home",
            compact("products", "featuredProducts", "categories"),
        );
    }

    public function show(Product $product)
    {
        $canReview = false;

        abort_if(!$product->is_active, 404);

        $product->load(["category", "reviews.user", "seller"]);

        $reviews = $product->reviews;

        if (auth()->check() && auth()->user()->hasRole("buyer")) {
            $hasPurchased = auth()
                ->user()
                ->orders()
                ->where("status", "delivered")
                ->whereHas("items", function ($query) use ($product) {
                    $query->where("product_id", $product->id);
                })
                ->exists();

            $alreadyReviewed = auth()
                ->user()
                ->reviews()
                ->where("product_id", $product->id)
                ->exists();

            $canReview = $hasPurchased && !$alreadyReviewed;
        }

        return view(
            "public.products.show",

            compact("product", "reviews", "canReview"),
        );
    }
}
