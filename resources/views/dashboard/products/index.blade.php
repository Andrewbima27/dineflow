@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.dashboard')

@section('content')

<div class="space-y-8">

    {{-- Header --}}
    <div class="flex items-center justify-between">

        <div>

            <h1 class="text-4xl font-extrabold tracking-tight text-slate-800">
                Products
            </h1>

            <p class="text-slate-500 mt-2">
                Manage your marketplace products.
            </p>

        </div>

        <a href="{{ route('products.create') }}"
           class="px-6 py-3 rounded-2xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">

            + Add Product

        </a>

    </div>

    {{-- Table --}}
    <div class="bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl shadow-lg overflow-hidden">

        <table class="w-full">

            <thead class="border-b bg-slate-50/50">

                <tr class="text-left">

                    <th class="p-5">Product</th>
                    <th class="p-5">Category</th>
                    <th class="p-5">Price</th>
                    <th class="p-5">Status</th>
                    <th class="p-5">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse ($products as $product)

                    <tr class="border-b last:border-none hover:bg-slate-50/50 transition">

                        <td class="p-5">

                            <div class="flex items-center gap-4">

                                <img src="{{ $product->image }}"
                                     class="w-16 h-16 rounded-2xl object-cover">

                                <div>

                                    <h3 class="font-bold text-slate-800">
                                        {{ $product->name }}
                                    </h3>

                                    <p class="text-sm text-slate-500">
                                        {{ Str::limit($product->description, 50) }}
                                    </p>

                                </div>

                            </div>

                        </td>

                        <td class="p-5">
                            {{ $product->category->name }}
                        </td>

                        <td class="p-5">
                            Rp {{ number_format($product->price) }}
                        </td>

                        <td class="p-5">

                            @if($product->is_active)

                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">

                                    Active

                                </span>

                            @else

                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-semibold">

                                    Inactive

                                </span>

                            @endif

                        </td>

                        <td class="p-5">

                            <div class="flex gap-3">

                                <a href="{{ route('products.edit', $product) }}"
                                class="px-4 py-2 bg-yellow-500 text-white rounded-xl">

                                    Edit

                                </a>

                                <form action="{{ route('products.destroy', $product) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="px-4 py-2 bg-red-500 text-white rounded-xl">

                                        Delete

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="p-10 text-center text-slate-500">

                            No products found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection