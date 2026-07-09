@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.seller')

@section('content')

<div class="space-y-8">

    {{-- Hero --}}
    <div class="pre-scale relative overflow-hidden rounded-3xl lg:rounded-[36px]
                bg-gradient-to-r from-orange-500 via-amber-500 to-yellow-400
                p-6 md:p-8 lg:p-10 text-white shadow-2xl">

        <div class="absolute top-0 right-0 w-40 h-40 md:w-72 md:h-72
                    bg-white/10 rounded-full blur-3xl">
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row
                    lg:items-center lg:justify-between gap-6 lg:gap-8">

            <div>

                <p class="uppercase tracking-[0.2em] md:tracking-[0.3em]
                          text-xs md:text-sm font-semibold text-white/70">

                    Seller Panel

                </p>

                <h1 class="text-3xl md:text-4xl lg:text-5xl font-black mt-3 md:mt-4 leading-tight">

                    Product Management
                    Center

                </h1>

                <p class="mt-4 md:mt-5 text-sm md:text-base lg:text-lg text-white/80
                          max-w-2xl leading-relaxed">

                    Manage food listings,
                    stock availability,
                    and marketplace products.

                </p>

            </div>

            <a href="{{ route('seller.products.create') }}"
               class="inline-flex items-center justify-center gap-3
                      w-full sm:w-auto
                      px-6 py-4 rounded-2xl
                      bg-white text-amber-500
                      font-bold shadow-xl
                      hover:scale-105 hover:-translate-y-1 transition-all duration-300">

                <i data-lucide="plus" class="w-5 h-5"></i>

                Add Product

            </a>

        </div>

    </div>

<div class="space-y-8">

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 auto-animate">

        <div class="dashboard-card pre-reveal group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-4 md:p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm">

                Total Products

            </p>

            <h2 class="text-2xl md:text-4xl font-extrabold text-slate-900 mt-3">

                {{ $products->count() }}

            </h2>

        </div>

        <div class="dashboard-card pre-reveal group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-4 md:p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm">

                Active Products

            </p>

            <h2 class="counter text-2xl md:text-4xl font-extrabold text-green-600 mt-3"
                data-target="{{ $products->where('is_active', true)->count() }}">
                    0
            </h2>

        </div>

        <div class="dashboard-card pre-reveal group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-4 md:p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm">

                Out Of Stock

            </p>

            <h2 class="counter text-2xl md:text-4xl font-extrabold text-red-500 mt-3"
                data-target="{{ $products->where('stock', 0)->count() }}">
                    0
            </h2>

        </div>

    </div>

    {{-- Products Table --}}
    <div class="pre-scale bg-white/70 backdrop-blur-2xl border border-white/20 rounded-3xl shadow-lg overflow-hidden">

        <div class="overflow-x-auto
                    [&::-webkit-scrollbar]:h-2
                    [&::-webkit-scrollbar-thumb]:bg-slate-300
                    [&::-webkit-scrollbar-thumb]:rounded-full">

            <table class="w-full min-w-[950px]">

                <thead class="bg-slate-50/70 border-b border-slate-100">

                    <tr class="text-left text-slate-500 text-sm">

                        <th class="p-6 font-semibold">
                            Product
                        </th>

                        <th class="p-6 font-semibold">
                            Category
                        </th>

                        <th class="p-6 font-semibold">
                            Stock
                        </th>

                        <th class="p-6 font-semibold">
                            Prep Time
                        </th>

                        <th class="p-6 font-semibold">
                            Price
                        </th>

                        <th class="p-6 font-semibold">
                            Status
                        </th>

                        <th class="p-6 font-semibold text-center">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr class="pre-reveal border-b border-slate-100 hover:bg-slate-50/50 transition-all duration-300">

                            {{-- Product --}}
                            <td class="p-6">

                                <div class="flex items-center gap-4">

                                    <img src="{{ Str::startsWith($product->image, 'http')
                                            ? $product->image
                                            : asset('storage/' . $product->image) }}"
                                         class="w-16 h-16 md:w-20 md:h-20 rounded-2xl md:rounded-3xl object-cover shadow-md shrink-0">

                                    <div>

                                        <h3 class="font-bold text-base md:text-lg text-slate-900">

                                            {{ $product->name }}

                                        </h3>

                                        <p class="text-slate-500 text-xs md:text-sm mt-1 max-w-xs">

                                            {{ Str::limit($product->description, 60) }}

                                        </p>

                                    </div>

                                </div>

                            </td>

                            {{-- Category --}}
                            <td class="p-6">

                                <span class="inline-flex items-center px-3 md:px-4 py-2 rounded-2xl bg-slate-100 text-slate-700 text-sm font-semibold whitespace-nowrap">
                                    {{ $product->category->name }}
                                </span>

                            </td>

                            {{-- Stock --}}
                            <td class="p-6">

                                @if($product->stock > 0)

                                    <span class="px-3 md:px-4 py-2 rounded-2xl bg-green-100 text-green-700 text-sm font-bold">

                                        {{ $product->stock }}

                                    </span>

                                @else

                                    <span class="inline-flex items-center px-4 py-2 rounded-2xl bg-red-100 text-red-600 text-sm font-bold whitespace-nowrap">

                                        Sold Out

                                    </span>

                                @endif

                            </td>

                            {{-- Prep Time --}}
                            <td class="p-6 text-slate-700 font-medium">

                                {{ $product->preparation_time }} mins

                            </td>

                            {{-- Price --}}
                            <td class="p-6">

                                <span class="text-sm font-bold text-slate-900">

                                    Rp {{ number_format($product->price) }}

                                </span>

                            </td>

                            {{-- Status --}}
                            <td class="p-6">

                                @if($product->is_active)

                                    <span class="px-4 py-2 rounded-2xl bg-blue-100 text-blue-700 text-sm font-bold">

                                        Active

                                    </span>

                                @else

                                    <span class="px-4 py-2 rounded-2xl bg-slate-200 text-slate-600 text-sm font-bold">

                                        Inactive

                                    </span>

                                @endif

                            </td>

                            {{-- Actions --}}
                            <td class="p-6">

                                <div class="flex items-center justify-center gap-3">

                                    {{-- Edit --}}
                                    <a href="{{ route('seller.products.edit', $product) }}"
                                       class="w-9 h-9 md:w-10 md:h-10 rounded-2xl bg-yellow-100 text-yellow-600 flex items-center justify-center hover:bg-yellow-500 hover:text-white hover:scale-110 transition-all duration-300">

                                        <i data-lucide="pencil" class="w-5 h-5"></i>

                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('seller.products.destroy', $product) }}"
                                          method="POST" class="confirm-action">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-9 h-9 md:w-10 md:h-10 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white hover:scale-110 transition-all duration-300">

                                            <i data-lucide="trash-2" class="w-5 h-5"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="p-8 md:p-20 text-center">

                                <div class="pre-scale flex flex-col items-center">

                                    <div class="w-20 h-20 md:w-24 md:h-24 rounded-full bg-slate-100 flex items-center justify-center mb-6">

                                        <i data-lucide="package-search"
                                           class="w-10 h-10 text-slate-400">
                                        </i>

                                    </div>

                                    <h2 class="text-2xl md:text-3xl font-bold text-slate-900">

                                        No Products Yet

                                    </h2>

                                    <p class="text-slate-500 mt-3">

                                        Start adding products to your marketplace.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
