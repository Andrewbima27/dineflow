@php
    use Illuminate\Support\Str;
@endphp
@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto px-4 md:px-6 py-8 md:py-16">

    <a href="{{ route('orders.index') }}"
       class="inline-flex items-center gap-2 mb-6 px-5 py-3 rounded-2xl
            bg-white/70 backdrop-blur-2xl border border-white/20 shadow-xl
              text-slate-700 font-semibold
              hover:bg-slate-50 hover:shadow-sm transition">

        <i data-lucide="chevron-left" class="w-4 h-4"></i>

        Back to My Orders

    </a>

    {{-- Header --}}
    <div class="bg-white/70 backdrop-blur-2xl border border-white/20 rounded-3xl lg:rounded-[32px] shadow-xl p-5 md:p-8 mb-6 md:mb-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 md:gap-6">

        <div>

            <p class="text-slate-500 text-sm">
                Order Detail
            </p>

            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 mt-1 break-all">
                {{ $order->invoice_number }}
            </h1>

        </div>

        <span @class([

            'px-3 md:px-4 py-2 rounded-2xl shadow-lg font-semibold text-sm md:text-base self-start lg:self-auto',

            'bg-yellow-100 text-yellow-700' =>
                $order->status === 'pending',

            'bg-blue-100 text-blue-700' =>
                $order->status === 'processed',

            'bg-purple-100 text-purple-700' =>
                $order->status === 'shipped',

            'bg-green-100 text-green-700' =>
                $order->status === 'delivered',

            'bg-red-100 text-red-700' =>
                $order->status === 'cancelled',

        ])>

            {{ ucwords(str_replace('_', ' ', $order->status)) }}

        </span>

    </div>


    {{-- Tracking --}}

    @if($order->status === 'cancelled')

        <div class="bg-red-50 border border-red-100 rounded-3xl lg:rounded-[32px] p-5 md:p-8 mb-6 md:mb-8 text-center">

            <h2 class="text-2xl font-bold text-red-600">

                Order Cancelled

            </h2>

            <p class="text-slate-500 mt-3">

                This order has been cancelled.

            </p>

        </div>

    @else

    @php

        $steps = [
            'pending' => 1,
            'processed' => 2,
            'shipped' => 3,
            'delivered' => 4,
        ];

        $currentStep = $steps[$order->status] ?? 1;

    @endphp

    <div class="bg-white/70 backdrop-blur-2xl border border-white/20 rounded-3xl lg:rounded-[32px] shadow-xl p-5 md:p-8 mb-6 md:mb-8">

        <h2 class="text-xl md:text-2xl font-bold text-slate-900 mb-6 md:mb-10">

            Order Tracking

        </h2>

        <div class="relative">

            {{-- Background Line --}}
            <div class="absolute top-4 md:top-5 left-4 md:left-5 right-4 md:right-5 h-1 bg-slate-200 rounded-full"></div>

            {{-- Active Line --}}
            <div
                class="absolute top-4 md:top-5 left-4 md:left-5 h-1 bg-blue-600 rounded-full transition-all duration-700"
                style="width: calc((100% - 2rem) * {{ ($currentStep - 1) / 3 }});">
            </div>

            {{-- Steps --}}
            <div class="relative flex justify-between">

                @foreach([
                    1 => 'Pending',
                    2 => 'Processed',
                    3 => 'Shipped',
                    4 => 'Delivered'
                ] as $step => $label)

                    <div class="flex flex-col items-center">

                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300 {{ $currentStep >= $step ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'bg-slate-200 text-slate-500' }}">

                            {{ $step }}

                        </div>

                        <p class="mt-3 text-xs md:text-sm font-medium text-slate-600 text-center">

                            {{ $label }}

                        </p>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

    @endif

    {{-- Items --}}
    <div class="bg-white/70 backdrop-blur-2xl border border-white/20 rounded-3xl lg:rounded-[32px] shadow-xl p-5 md:p-8 mb-6 md:mb-8">

        <h2 class="text-xl font-bold mb-6">
            Ordered Items
        </h2>

        <div class="space-y-5">

            @foreach($order->items as $item)

                <div class="flex items-start sm:items-center gap-3 md:gap-4">

                    <img src="{{ Str::startsWith($item->product->image, 'http')
                            ? $item->product->image
                            : asset('storage/' . $item->product->image) }}"
                            class="w-16 h-16 md:w-20 md:h-20 rounded-2xl md:rounded-3xl object-cover shadow-md shrink-0">

                    <div>

                        <h3 class="font-bold text-base md:text-lg leading-tight">
                            {{ $item->product->name }}
                        </h3>

                        <p class="text-slate-500">
                            Qty: {{ $item->quantity }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

    <div class="bg-white/70 backdrop-blur-2xl border border-white/20 rounded-3xl lg:rounded-[32px] shadow-xl p-5 md:p-8 mb-6 md:mb-8">

        <h2 class="text-xl md:text-2xl font-bold text-slate-900 mb-6">

            Delivery Information

        </h2>

        <div class="space-y-5">

            <div>

                <p class="text-slate-500 text-sm">

                    Delivery Address

                </p>

                <p class="font-semibold text-slate-900 mt-1 break-words">

                    {{ $order->address }}

                </p>

            </div>

            <div>

                <p class="text-slate-500 text-sm">

                    Phone Number

                </p>

                <p class="font-semibold text-slate-900 mt-1 break-words">

                    {{ $order->phone }}

                </p>

            </div>

            @if($order->notes)

                <div>

                    <p class="text-slate-500 text-sm">

                        Notes

                    </p>

                    <p class="font-semibold text-slate-900 mt-1 break-words">

                        {{ $order->notes }}

                    </p>

                </div>

            @endif

        </div>

    </div>

    {{-- Payment --}}
    <div class="bg-white/70 backdrop-blur-2xl border border-white/20 rounded-3xl lg:rounded-[32px] shadow-xl p-5 md:p-8">

        <h2 class="text-xl font-bold mb-6">
            Payment Information
        </h2>

        <div class="space-y-3">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                <span class="text-slate-500">
                    Payment Method
                </span>

                <span class="font-semibold">
                    {{ $order->payment->payment_method }}
                </span>

            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                <span class="text-slate-500">
                    Payment Status
                </span>

                <span @class([

                    'px-4 py-2 rounded-2xl text-sm font-bold',

                    'bg-yellow-100 text-yellow-700' =>
                        $order->payment->status === 'pending',

                    'bg-blue-100 text-blue-700' =>
                        $order->payment->status === 'pending_verification',

                    'bg-green-100 text-green-700' =>
                        $order->payment->status === 'paid',

                    'bg-red-100 text-red-700' =>
                        $order->payment->status === 'failed',

                ])>
                    {{ ucwords(str_replace('_', ' ', $order->payment->status)) }}

                </span>

            </div>

            @if($order->payment->payment_proof)

                <div class="pt-6 border-t border-slate-100">

                    <p class="text-slate-500 mb-4">

                        Payment Proof

                    </p>

                    <img src="{{ asset('storage/' . $order->payment->payment_proof) }}"
                         class="w-full sm:w-64 rounded-3xl shadow-lg border border-white/20">

                </div>

            @endif

            <div class="flex items-center justify-between text-lg md:text-xl font-bold pt-6 border-t">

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

@endsection
