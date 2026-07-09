<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where("seller_id", auth()->id())

            ->when(request("search"), function ($query) {
                $query
                    ->where("name", "like", "%" . request("search") . "%")

                    ->orWhere(
                        "description",
                        "like",
                        "%" . request("search") . "%",
                    );
            })

            ->latest()

            ->get();

        return view("seller.products.index", compact("products"));
    }

    public function create()
    {
        $categories = Category::all();

        return view("seller.products.create", compact("categories"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|max:255",

            "category_id" => "required|exists:categories,id",

            "description" => "required",

            "price" => "required|numeric",

            "stock" => "required|integer",

            "preparation_time" => "required|integer",

            "image" => "nullable|url",

            "image_upload" => "nullable|image|mimes:jpg,jpeg,png,webp|max:4096",
        ]);

        $imagePath = $validated["image"] ?? null;

        if ($request->hasFile("image_upload")) {
            $imagePath = $request
                ->file("image_upload")
                ->store("products", "public");
        }

        Product::create([
            "seller_id" => auth()->id(),

            "category_id" => $validated["category_id"],

            "name" => $validated["name"],

            "slug" => Str::slug($validated["name"]),

            "description" => $validated["description"],

            "price" => $validated["price"],

            "stock" => $validated["stock"],

            "preparation_time" => $validated["preparation_time"],

            "image" => $imagePath,

            "is_featured" => false,

            "is_active" => true,
        ]);

        return redirect()
            ->route("seller.products.index")
            ->with("success", "Product created successfully.");
    }

    public function edit(Product $product)
    {
        abort_if($product->seller_id !== auth()->id(), 403);

        $categories = Category::all();

        return view("seller.products.edit", compact("product", "categories"));
    }

    public function update(Request $request, Product $product)
    {
        abort_if($product->seller_id !== auth()->id(), 403);

        $validated = $request->validate([
            "name" => "required|max:255",

            "category_id" => "required|exists:categories,id",

            "description" => "required",

            "price" => "required|numeric",

            "stock" => "required|integer",

            "preparation_time" => "required|integer",

            "image" => "nullable|url",

            "image_upload" => "nullable|image|mimes:jpg,jpeg,png,webp|max:4096",
        ]);

        $imagePath = $validated["image"] ?? $product->image;

        if ($request->hasFile("image_upload")) {
            $imagePath = $request
                ->file("image_upload")
                ->store("products", "public");
        }

        $product->update([
            "category_id" => $validated["category_id"],

            "name" => $validated["name"],

            "slug" => Str::slug($validated["name"]),

            "description" => $validated["description"],

            "price" => $validated["price"],

            "stock" => $validated["stock"],

            "preparation_time" => $validated["preparation_time"],

            "image" => $imagePath,
        ]);

        return redirect()
            ->route("seller.products.index")
            ->with("success", "Product updated successfully.");
    }

    public function destroy(Product $product)
    {
        abort_if($product->seller_id !== auth()->id(), 403);

        $product->delete();

        return redirect()
            ->route("seller.products.index")
            ->with("success", "Product deleted successfully.");
    }
}
