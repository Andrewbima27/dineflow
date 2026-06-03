<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->get();

        return view('dashboard.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('dashboard.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|max:255',

            'category_id' => 'required|exists:categories,id',

            'description' => 'required',

            'price' => 'required|numeric',

            'stock' => 'required|integer',

            'preparation_time' => 'required|integer',

            'image' => 'required|url',
        ]);

        Product::create([

            'seller_id' => auth()->id(),

            'category_id' => $validated['category_id'],

            'name' => $validated['name'],

            'slug' => Str::slug($validated['name']),

            'description' => $validated['description'],

            'price' => $validated['price'],

            'stock' => $validated['stock'],

            'preparation_time' => $validated['preparation_time'],

            'image' => $validated['image'],

            'is_featured' => false,

            'is_active' => true,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view(
            'dashboard.products.edit',
            compact('product', 'categories')
        );
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([

            'name' => 'required|max:255',

            'category_id' => 'required|exists:categories,id',

            'description' => 'required',

            'price' => 'required|numeric',

            'stock' => 'required|integer',

            'preparation_time' => 'required|integer',

            'image' => 'required|url',
        ]);

        $product->update([

            'category_id' => $validated['category_id'],

            'name' => $validated['name'],

            'slug' => Str::slug($validated['name']),

            'description' => $validated['description'],

            'price' => $validated['price'],

            'stock' => $validated['stock'],

            'preparation_time' => $validated['preparation_time'],

            'image' => $validated['image'],
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}