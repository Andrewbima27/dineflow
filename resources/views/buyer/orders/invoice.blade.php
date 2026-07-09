@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto px-4 md:px-6 py-8 md:py-16">

    <a href="{{ route('orders.index') }}"
       class="back-button inline-flex items-center gap-2 mb-6 px-5 py-3 rounded-2xl
            bg-white/70 backdrop-blur-2xl border border-white/20 shadow-xl
              text-slate-700 font-semibold
              hover:bg-slate-50 hover:shadow-sm transition">

        <i data-lucide="chevron-left" class="w-4 h-4"></i>

        Back to My Orders

    </a>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-5 md:p-10">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-6 pb-8 border-b">

            <div>

                <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900">

                    Invoice

                </h1>

                <p class="text-slate-500 mt-2 break-all">

                    {{ $order->invoice_number }}

                </p>

            </div>

            <div class="text-left sm:text-right">

                <h2 class="text-xl md:text-2xl font-bold text-blue-600">

                    DineFlow

                </h2>

                <p class="text-slate-500 mt-2">

                    Food Delivery Marketplace

                </p>

                <button onclick="window.print()"
                        class="mt-5 w-full sm:w-auto px-5 py-3 rounded-2xl bg-slate-900 text-white hover:bg-blue-600 transition-all duration-300">

                    Print Invoice

                </button>

            </div>

        </div>

        {{-- Customer --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10 py-8 md:py-10 border-b">

            <div>

                <p class="text-slate-500 text-sm mb-2">

                    Customer

                </p>

                <h3 class="text-lg md:text-xl font-bold text-slate-900">

                    {{ $order->user->name }}

                </h3>

                <p class="text-slate-500 mt-2">

                    {{ $order->user->email }}

                </p>

            </div>

            <div class="text-left md:text-right">

                <p class="text-slate-500 text-sm mb-2">

                    Order Date

                </p>

                <h3 class="text-xl font-bold text-slate-900">

                    {{ $order->created_at->format('d M Y') }}

                </h3>

            </div>

        </div>

        {{-- Items --}}
        <div class="py-8 md:py-10">

            <div class="space-y-5">

                @foreach($order->items as $item)

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b pb-5">

                        <div>

                            <h3 class="font-bold text-base md:text-lg text-slate-900">

                                {{ $item->product->name }}

                            </h3>

                            <p class="text-slate-500 text-sm mt-1">

                                Qty: {{ $item->quantity }}

                            </p>

                        </div>

                        <p class="font-bold text-blue-600 text-base md:text-lg sm:text-right">

                            Rp {{ number_format($item->subtotal) }}

                        </p>

                    </div>

                @endforeach

            </div>

        </div>

        {{-- Footer --}}
        <div class="pt-8 border-t">

            <div class="flex items-center justify-between text-lg md:text-2xl font-bold">

                <span>
                    Total
                </span>

                <span class="text-blue-600">

                    Rp {{ number_format($order->total_price) }}

                </span>

            </div>

        </div>

    </div>

</div>

<style>

    @media print {

        body {

            background: white !important;

        }

        nav,
        button,
        .back-button{

            display: none !important;

        }

    }

</style>

@endsection
