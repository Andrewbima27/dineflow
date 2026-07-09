@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    {{-- Hero --}}
    <div class="pre-scale relative overflow-hidden rounded-[36px]
                bg-gradient-to-r from-rose-600 via-pink-500 to-orange-400
                p-10 text-white shadow-2xl">

        <div class="absolute top-0 right-0 w-72 h-72
                    bg-white/10 rounded-full blur-3xl">

        </div>

        <div class="relative z-10">

            <p class="uppercase tracking-[0.3em]
                      text-sm font-semibold text-white/70">

                DineFlow Marketplace

            </p>

            <h1 class="text-5xl font-black mt-4 leading-tight">

                Product Moderation
                Center

            </h1>

            <p class="mt-5 text-lg text-white/80
                      max-w-2xl leading-relaxed">

                Monitor marketplace products,
                activate listings, and moderate food menus.

            </p>

        </div>

    </div>

    {{-- Table --}}
    <div class="dashboard-card pre-scale bg-white/70 backdrop-blur-xl border border-white/20 rounded-[32px] shadow-xl overflow-hidden">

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

            <tbody class="auto-animate">

                @forelse ($products as $product)

                <tr class="pre-reveal border-b last:border-none hover:bg-rose-50/50 transition-all duration-300">

                        <td class="p-5">

                            <div class="flex items-center gap-4">

                                <img src="{{ $product->image }}"
                                     class="w-20 h-20 rounded-3xl shadow-xl
                                            object-cover border border-white/20
                                            transition-all duration-300
                                                   hover:scale-110">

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
                            <span class="inline-flex items-center px-4 py-2 rounded-2xl bg-rose-100 text-rose-700 text-sm font-semibold whitespace-nowrap transition-all duration-300 hover:scale-105">

                                {{ $product->category->name }}

                            </span>
                        </td>

                        <td class="p-5">
                            <span class="text-lg font-bold text-slate-900">

                                Rp {{ number_format($product->price) }}

                            </span>
                        </td>

                        <td class="p-5">

                            @if($product->is_active)

                                <span class="inline-flex px-4 py-2 rounded-2xl
                                             bg-green-100 text-green-700
                                             text-xs font-bold">

                                    Active

                                </span>

                            @else

                                <span class="inline-flex px-4 py-2 rounded-2xl
                                             bg-red-100 text-red-700
                                             text-xs font-bold">

                                    Inactive

                                </span>

                            @endif

                        </td>

                        <td class="p-5">

                            <div class="flex gap-3">

                                <form action="{{ route('admin.products.toggle', $product) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    @if($product->is_active)

                                        <button class="w-28 h-11 rounded-2xl
                                                       bg-red-100 text-red-600
                                                       flex items-center justify-center
                                                       hover:bg-red-500 hover:text-white hover:scale-110
                                                       transition-all duration-300">

                                            Deactivate

                                        </button>

                                    @else

                                        <button class="w-28 h-11 rounded-2xl
                                                       bg-green-100 text-green-600
                                                       flex items-center justify-center
                                                       hover:bg-green-500 hover:text-white hover:scale-110
                                                       transition-all duration-300">

                                            Activate

                                        </button>

                                    @endif

                                </form>

                                <form action="{{ route('admin.products.destroy', $product) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="w-24 h-11 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white hover:scale-110 transition-all duration-300">

                                        Delete <i data-lucide="trash-2" class="w-5 h-5 ml-1"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="p-10 text-center text-slate-500">

                            <div class="pre-scale flex flex-col items-center">

                                <div class="w-24 h-24 rounded-full bg-slate-100 flex items-center justify-center mb-6">

                                    <i data-lucide="package-search"
                                       class="w-10 h-10 text-slate-400">
                                    </i>

                                </div>

                                <h2 class="text-3xl font-bold text-slate-900">

                                    No Products Yet

                                </h2>

                                <p class="text-slate-500 mt-3">

                                    Marketplace products will appear here.

                                </p>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
