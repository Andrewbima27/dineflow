@extends('layouts.dashboard')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">
            Create Product
        </h1>

        <p class="text-slate-500 mt-2">
            Add new delicious food product.
        </p>
    </div>

    <form action="{{ route('products.store') }}"
          method="POST"
          class="bg-white rounded-3xl shadow-sm p-8 space-y-6">

        @csrf

        <div>
            <label class="font-semibold">
                Product Name
            </label>

            <input type="text"
                   name="name"
                   class="w-full mt-2 rounded-2xl border-slate-200">
        </div>

        <div>
            <label class="font-semibold">
                Category
            </label>

            <select name="category_id"
                    class="w-full mt-2 rounded-2xl border-slate-200">

                @foreach($categories as $category)

                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>
        </div>

        <div>
            <label class="font-semibold">
                Description
            </label>

            <textarea name="description"
                      rows="5"
                      class="w-full mt-2 rounded-2xl border-slate-200"></textarea>
        </div>

        <div class="grid grid-cols-3 gap-6">

            <div>
                <label class="font-semibold">
                    Price
                </label>

                <input type="number"
                       name="price"
                       class="w-full mt-2 rounded-2xl border-slate-200">
            </div>

            <div>
                <label class="font-semibold">
                    Stock
                </label>

                <input type="number"
                       name="stock"
                       class="w-full mt-2 rounded-2xl border-slate-200">
            </div>

            <div>
                <label class="font-semibold">
                    Prep Time
                </label>

                <input type="number"
                       name="preparation_time"
                       class="w-full mt-2 rounded-2xl border-slate-200">
            </div>

        </div>

        <div>
            <label class="font-semibold">
                Image URL
            </label>

            <input type="text"
                   name="image"
                   class="w-full mt-2 rounded-2xl border-slate-200">
        </div>

        <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-2xl font-semibold hover:bg-blue-700 transition">

            Create Product

        </button>

    </form>

</div>
    
@endsection