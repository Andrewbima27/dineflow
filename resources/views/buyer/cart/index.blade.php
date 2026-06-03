@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold mb-8">
        Your Cart
    </h1>

    @if($cart && $cart->items->count())

        <div class="space-y-6">

            @foreach($cart->items as $item)

                <div class="bg-white rounded-3xl shadow-sm p-6 flex items-center justify-between">

                    <div class="flex items-center gap-5">

                        <img src="{{ $item->product->image }}"
                             class="w-28 h-28 object-cover rounded-2xl">

                        <div>

                            <h2 class="text-2xl font-bold">
                                {{ $item->product->name }}
                            </h2>

                            <p class="text-slate-500 mt-2">
                                Quantity: {{ $item->quantity }}
                            </p>

                            <p class="font-bold text-xl mt-2">
                                Rp {{ number_format($item->product->price) }}
                            </p>

                        </div>

                    </div>

                    <form action="{{ route('cart.remove', $item) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-2xl">

                            Remove

                        </button>

                    </form>

                </div>

            @endforeach

        </div>

    @else

        <div class="bg-white rounded-3xl p-10 text-center">

            <h2 class="text-2xl font-bold">
                Cart is Empty
            </h2>

        </div>

    @endif

</div>

@endsection