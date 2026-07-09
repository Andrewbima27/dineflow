@extends('layouts.seller')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="pre-scale relative overflow-hidden rounded-3xl lg:rounded-[36px]
        bg-gradient-to-r from-orange-500 via-amber-500 to-yellow-400
        p-6 md:p-8 lg:p-10 text-white shadow-2xl mb-6 md:mb-8">

        <div class="absolute top-0 right-0 w-40 h-40 md:w-72 md:h-72
            bg-white/10 rounded-full blur-3xl">
        </div>

        <div class="relative z-10">

            <p class="uppercase tracking-[0.2em] md:tracking-[0.3em]
                      text-xs md:text-sm font-semibold text-white/70">

                          Seller Panel

            </p>

            <h1 class="text-3xl md:text-4xl lg:text-5xl font-black mt-3 md:mt-4">

                Edit Product

            </h1>

            <p class="mt-4 md:mt-5 text-white/80 text-sm md:text-base lg:text-lg">

                Update the details of your product.

            </p>

        </div>

    </div>

    @if ($errors->any())

        <div class="bg-red-50 border border-red-100 text-red-600 px-5 md:px-6 py-4 md:py-5 rounded-3xl mb-6">

            <ul class="list-disc pl-5 space-y-1">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('seller.products.update', $product) }}"
          method="POST"
          enctype="multipart/form-data"
          class="pre-reveal bg-white/70 backdrop-blur-2xl border border-white/20 rounded-3xl lg:rounded-[32px] shadow-xl p-5 md:p-8 lg:p-10 space-y-6 md:space-y-8 mb-10">

        @csrf
        @method('PUT')

        <div>
            <label class="text-sm font-semibold text-slate-700">
                Product Name
            </label>

            <input type="text"
                    name="name"
                    value="{{ $product->name }}"
                    class="w-full mt-2 md:mt-3 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="text-sm font-semibold text-slate-700">
                Category
            </label>

            <select name="category_id"
                    class="w-full mt-2 md:mt-3 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm px-4 py-3 focus:border-blue-500 focus:ring-blue-500">

                @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    {{ $product->category_id == $category->id ? 'selected' : '' }}>

                    {{ $category->name }}

                </option>

                @endforeach

            </select>
        </div>

        <div>
            <label class="text-sm font-semibold text-slate-700">
                Description
            </label>

            <textarea name="description"
                      rows="4"
                      class="w-full mt-2 md:mt-3 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm px-4 py-3 focus:border-blue-500 focus:ring-blue-500">{{ $product->description }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div>
                <label class="text-sm font-semibold text-slate-700">
                    Price
                </label>

                <input type="number"
                       name="price"
                       value="{{ $product->price }}"
                       class="w-full mt-2 md:mt-3 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">
                    Stock
                </label>

                <input type="number"
                       name="stock"
                       value="{{ $product->stock }}"
                       class="w-full mt-2 md:mt-3 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">
                    Prep Time
                </label>

                <input type="number"
                       name="preparation_time"
                       value="{{ $product->preparation_time }}"
                       class="w-full mt-2 md:mt-3 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
            </div>

        </div>

        <div class="space-y-4 md:space-y-5">

            <div>

                <label class="text-sm font-semibold text-slate-700">
                    Image URL
                </label>

                <input id="image_url"
                       type="text"
                       name="image"
                       placeholder="https://example.com/image.jpg"
                       class="w-full mt-2 md:mt-3 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm px-4 py-3 focus:border-blue-500 focus:ring-blue-500
                       file:mr-3 md:file:mr-4
                              file:py-2
                              file:px-4
                              file:rounded-xl
                              file:border-0
                              file:text-sm
                              file:font-semibold
                              file:bg-blue-600
                              file:text-white
                              hover:file:bg-blue-700
                              cursor-pointer">

            </div>

            <div class="text-center text-slate-400 text-sm font-semibold">
                OR
            </div>

            <div>

                <label class="text-sm font-semibold text-slate-700">
                    Upload Product Image
                </label>

                <input id="image_upload"
                       type="file"
                       name="image_upload"
                       accept="image/*"
                       class="w-full mt-3 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm
                       file:mr-4 file:py-2 file:px-4
                           file:rounded-md file:border-0
                           file:text-sm file:font-semibold
                           file:bg-blue-600 file:text-white
                           hover:file:bg-blue-700
                           cursor-pointer">

            </div>

        </div>

        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-6 py-4 rounded-2xl
        bg-blue-600 text-white font-semibold
        shadow-lg shadow-blue-500/20
        hover:bg-blue-700 hover:-translate-y-1
        transition-all duration-300">

            Update Product <i data-lucide="save" class="w-5 h-5"></i>

        </button>

        <script>
            document.addEventListener("DOMContentLoaded", () => {

                const urlInput = document.getElementById("image_url");
                const uploadInput = document.getElementById("image_upload");

                urlInput.addEventListener("input", () => {

                    uploadInput.disabled = urlInput.value.trim() !== "";

                });

                uploadInput.addEventListener("change", () => {

                    urlInput.disabled = uploadInput.files.length > 0;

                });

            });
        </script>

    </form>

</div>

@endsection
