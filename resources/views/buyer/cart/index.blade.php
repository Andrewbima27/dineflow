@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto px-4 md:px-6 py-8 md:py-10">

    <h1 class="text-2xl md:text-3xl font-bold mb-6 md:mb-8">
        Your Cart
    </h1>

    @if($cart && $cart->items->count())

        <div class="space-y-6 auto-animate">

            @foreach($cart->items as $item)

                <div id="cart-item-{{ $item->id }}" class="bg-white rounded-3xl shadow-sm p-4 md:p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                    <div class="flex items-start sm:items-center gap-4 md:gap-5 flex-1">

                        <img src="{{ $item->product->image }}"
                             class="w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 object-cover rounded-2xl shrink-0">

                        <div>

                            <h2 class="text-lg md:text-xl lg:text-2xl font-bold leading-tight">
                                {{ $item->product->name }}
                            </h2>

                                <div class="flex items-center gap-3 mt-4">
                                    {{-- Decrease --}}
                                    <form
                                        class="decrease-form"
                                        data-id="{{ $item->id }}"
                                        action="{{ route('cart.decrease', $item) }}"
                                        method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="decrease-btn w-9 h-9 md:w-10 md:h-10 rounded-xl bg-slate-100 hover:bg-slate-200 transition flex items-center justify-center">

                                            -

                                        </button>

                                    </form>

                                    {{-- Quantity --}}
                                    <div id="qty-{{ $item->id }}" class="w-11 md:w-12 h-9 md:h-10 rounded-xl bg-blue-50 text-blue-700 font-bold flex items-center justify-center">

                                        {{ $item->quantity }}

                                    </div>

                                    {{-- Increase --}}
                                    <form
                                        class="increase-form"
                                        data-id="{{ $item->id }}"
                                        action="{{ route('cart.increase', $item) }}"
                                        method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="increase-btn w-9 h-9 md:w-10 md:h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition flex items-center justify-center">

                                            +

                                        </button>

                                    </form>

                                </div>

                            <p class="font-bold text-lg md:text-xl mt-2">
                                Rp {{ number_format($item->product->price) }}
                            </p>

                            <p id="subtotal-{{ $item->id }}" class="text-xs md:text-sm text-slate-500 mt-2">
                                Subtotal:
                                Rp {{ number_format($item->product->price * $item->quantity) }}
                            </p>

                        </div>

                    </div>

                    <form
                        class="remove-form w-full lg:w-auto"
                        data-id="{{ $item->id }}"
                        action="{{ route('cart.remove', $item) }}"
                        method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="remove-btn w-full lg:w-auto bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-2xl">

                            Remove

                        </button>

                    </form>

                </div>

            @endforeach

            <div class="bg-white rounded-3xl shadow-sm p-5 md:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                <div>

                    <p class="text-slate-500">
                        Total Payment
                    </p>

                    <h2 id="cart-total" class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-slate-900 mt-2">

                        Rp {{ number_format(
                            $cart->items->sum(fn($item) =>
                                $item->product->price * $item->quantity
                            )
                        ) }}

                    </h2>

                </div>

                <a href="{{ route('checkout.index') }}"
                class="w-full sm:w-auto text-center px-8 py-4 rounded-2xl bg-blue-600 text-white font-semibold hover:bg-blue-700 hover:scale-105 transition-all duration-300">

                    Checkout

                </a>

            </div>

        </div>

    @else

        <div class="bg-white rounded-3xl lg:rounded-[40px]
                p-8 md:p-20 text-center
                shadow-sm border border-slate-100">

            <div class="flex justify-center mb-6">

                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full
                            bg-blue-50
                            flex items-center justify-center">

                    <i data-lucide="shopping-cart"
                    class="w-12 h-12 text-blue-600"></i>

                </div>

            </div>

            <h2 class="text-2xl md:text-3xl font-bold text-slate-900">

                Your Cart is Empty

            </h2>

            <p class="text-slate-500 mt-4 max-w-md mx-auto">

                Looks like you haven't added
                any products to your cart yet.

            </p>

            <a href="{{ route('home') }}"
                class="inline-flex items-center justify-center gap-2
                        mt-8 px-6 py-3 rounded-2xl
                        bg-blue-600 text-white font-semibold
                        hover:bg-blue-700 transition
                        w-full sm:w-auto">

                Start Shopping

            </a>

        </div>

    @endif

</div>

@endsection
