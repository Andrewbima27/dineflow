@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 md:px-6 py-8 md:py-20">

    {{-- Header --}}
    <div class="mb-12">

        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-900">

            My Wishlist

        </h1>

        <p class="text-sm md:text-base text-slate-500 mt-2 md:mt-3">

            Your saved favorite foods

        </p>

    </div>

    @if($wishlists->count())

        <div id="wishlist-grid"
            class="grid grid-cols-2 lg:grid-cols-3 gap-3 md:gap-8">

            @foreach($wishlists as $wishlist)

                <div id="wishlist-{{ $wishlist->id }}" class="bg-white border border-slate-100 rounded-2xl lg:rounded-[30px] overflow-hidden shadow-sm hover:shadow-lg transition-all">

                    {{-- Image --}}
                    <img src="{{ $wishlist->product->image }}"
                         class="w-full h-32 sm:h-56 md:h-64 object-cover">

                    {{-- Content --}}
                    <div class="p-3 md:p-6">

                        <h2 class="text-[15px] md:text-2xl font-bold leading-tight text-slate-900 h-12 md:h-auto line-clamp-2">

                            {{ $wishlist->product->name }}

                        </h2>

                        <p class="hidden md:block text-sm md:text-base text-slate-500 mt-3 leading-relaxed line-clamp-2">

                            {{ Str::limit($wishlist->product->description, 80) }}

                        </p>

                        <div class="flex items-center justify-between mt-3 md:mt-6">

                            <span class="text-base md:text-2xl font-extrabold text-blue-600">

                                Rp {{ number_format($wishlist->product->price) }}

                            </span>

                        </div>

                        {{-- Actions --}}
                        <div class="grid grid-cols-2 gap-2 mt-4 md:mt-6">

                            {{-- Add To Cart --}}
                            <form
                               class="wishlist-cart-form flex-1"
                                action="{{ route('cart.add', $wishlist->product) }}"
                                  method="POST">

                                @csrf

                                <button class="w-full py-2.5 md:py-3.5 rounded-xl md:rounded-2xl bg-blue-600 text-white font-semibold text-sm md:text-base hover:bg-blue-700 transition-all duration-300">

                                    <span class="md:hidden">
                                        Add
                                    </span>

                                    <span class="hidden md:inline">
                                        Add To Cart
                                    </span>

                                </button>

                            </form>

                            {{-- Remove --}}
                            <form
                                class="wishlist-remove-form flex-1"
                                data-id="{{ $wishlist->id }}"
                                action="{{ route('wishlist.destroy', $wishlist) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button class="w-full py-2.5 md:py-3.5 rounded-xl md:rounded-2xl text-sm md:text-base bg-red-100 text-red-600 hover:bg-red-500 hover:text-white transition-all duration-300">

                                    Remove

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="bg-white rounded-3xl lg:rounded-[40px] p-8 md:p-20 text-center">

            <div class="flex justify-center mb-6">

                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full
                            bg-red-50
                            flex items-center justify-center">

                    <i data-lucide="heart"
                    class="w-12 h-12 text-red-500"></i>

                </div>

            </div>

            <h2 class="text-2xl md:text-3xl font-bold text-slate-900">

                Wishlist Empty

            </h2>

            <p class="text-slate-500 mt-4 max-w-md mx-auto">

                Save your favorite foods and products
                to quickly access them later.

            </p>

            <a href="{{ route('home') }}"
            class="inline-flex items-center justify-center gap-2 mt-8 px-6 py-3 rounded-2xl w-full sm:w-auto
                    bg-blue-600 text-white font-semibold
                    hover:bg-blue-700 transition">

                Explore Products

            </a>

        </div>

    @endif

</div>

@endsection
