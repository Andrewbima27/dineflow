@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('content')

{{-- HERO --}}
<section class="relative overflow-hidden">

    {{-- Background Glow --}}
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-blue-300/20 blur-3xl rounded-full"></div>

    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-300/20 blur-3xl rounded-full"></div>

    <div class="max-w-7xl mx-auto px-6 py-28 relative z-10">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            {{-- LEFT --}}
            <div>

                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold mb-6">

                    🚀 Modern Food Marketplace

                </div>

                <h1 class="text-6xl font-extrabold leading-tight tracking-tight text-slate-900">

                    Discover Delicious
                    Foods Near You

                </h1>

                <p class="mt-6 text-lg text-slate-600 leading-relaxed max-w-xl">

                    DineFlow helps you explore trending foods,
                    discover local restaurants,
                    and enjoy a modern ordering experience.

                </p>

                {{-- CTA --}}
                <div class="flex flex-wrap gap-4 mt-10">

                    <a href="#foods"
                       class="px-8 py-4 rounded-2xl bg-blue-600 text-white font-semibold shadow-lg shadow-blue-500/20 hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300">

                        Explore Foods

                    </a>

                    <a href="#"
                       class="px-8 py-4 rounded-2xl border border-slate-200 bg-white/70 backdrop-blur-xl hover:bg-white transition-all duration-300">

                        Become Seller

                    </a>

                </div>

            </div>

            {{-- RIGHT --}}
            <div class="relative">

                <div class="absolute -top-8 -left-8 w-32 h-32 bg-blue-400/20 blur-3xl rounded-full"></div>

                <div class="relative bg-white/70 backdrop-blur-2xl border border-white/20 shadow-2xl rounded-[40px] p-6">

                    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1200&auto=format&fit=crop"
                         class="rounded-[30px] w-full h-[500px] object-cover">

                </div>

            </div>

        </div>

    </div>

</section>

{{-- TRENDING FOODS --}}
<section id="foods" class="py-24">

    <div class="max-w-7xl mx-auto px-6">

        {{-- Section Header --}}
        <div class="flex items-end justify-between mb-14">

            <div>

                <p class="text-blue-600 font-semibold mb-2">
                    Trending Foods
                </p>

                <h2 class="text-4xl font-extrabold tracking-tight text-slate-900">

                    Popular This Week

                </h2>

            </div>

        </div>

        {{-- Cards --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

            {{-- Card --}}
            @foreach ($products as $product)

                <div class="food-card group bg-white/70 backdrop-blur-xl border border-white/20 rounded-[30px] overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">

                    {{-- Image --}}
                    <div class="overflow-hidden">

                        <img src="{{ $product->image }}"
                             class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">

                    </div>

                    {{-- Content --}}
                    <div class="p-6">

                        <div class="flex items-center justify-between mb-3">

                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                {{ $product->category->name }}
                            </span>

                            <span class="text-yellow-500 font-semibold">
                                ⭐ 4.9
                            </span>

                        </div>

                        <h3 class="text-2xl font-bold text-slate-900">

                            {{ $product->name }}

                        </h3>

                        <p class="mt-3 text-slate-500 leading-relaxed">

                            {{ Str::limit($product->description, 80) }}.

                        </p>

                        <div class="flex items-center justify-between mt-6">

                            <span class="text-2xl font-extrabold text-slate-900">

                                Rp {{ number_format($product->price) }}

                            </span>

                            <form action="{{ route('cart.add', $product) }}"
                                method="POST">

                                @csrf

                                <button type="submit"
                                    class="px-5 py-3 rounded-2xl bg-blue-600 text-white hover:bg-blue-700 hover:scale-105 transition-all duration-300">

                                    Add To Cart

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endsection