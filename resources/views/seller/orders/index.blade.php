@extends('layouts.seller')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="pre-scale relative overflow-hidden rounded-3xl lg:rounded-[36px]
                bg-gradient-to-r from-orange-500 via-amber-500 to-yellow-400
                p-6 md:p-8 lg:p-10 text-white shadow-2xl mb-6 md:mb-10">

        <div class="absolute top-0 right-0 w-40 h-40 md:w-72 md:h-72
                    bg-white/10 rounded-full blur-3xl">

        </div>

        <div class="relative z-10">

            <p class="uppercase tracking-[0.2em] md:tracking-[0.3em]
                      text-xs md:text-sm font-semibold text-white/70">

                Seller Panel

            </p>

            <h1 class="text-3xl md:text-4xl lg:text-5xl font-black mt-3 md:mt-4 leading-tight">

                Incoming Orders
                Center

            </h1>

            <p class="mt-4 md:mt-5 text-sm md:text-base lg:text-lg text-white/80
                      max-w-2xl leading-relaxed">

                Manage food deliveries,
                customer payments,
                and shipping status.

            </p>

        </div>

    </div>

    <div class="space-y-8 auto-animate">

        @forelse($orders as $order)

            <div class="dashboard-card pre-reveal
                        bg-white/70 backdrop-blur-2xl
                        border border-white/20
                        rounded-3xl lg:rounded-[32px]
                        shadow-xl p-5 md:p-8
                        hover:shadow-2xl
                        hover:-translate-y-1
                        transition-all duration-500">

                {{-- Header --}}
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 md:gap-5 mb-5 md:mb-6">

                    <div>

                        <p class="text-slate-500 text-sm">

                            Invoice

                        </p>

                        <h2 class="text-xl md:text-2xl font-bold break-all">

                            {{ $order->invoice_number }}

                        </h2>

                        <p class="text-sm md:text-base text-slate-500 mt-2">

                            Buyer:
                            {{ $order->user->name }}

                        </p>

                    </div>

                    @if($order->payment?->status !== 'paid')

                        <div class="w-full lg:w-auto text-sm p-4 rounded-2xl bg-yellow-100 text-yellow-700">

                            Waiting for admin payment verification.

                        </div>

                    @endif

                    {{-- Status --}}
                    <form action="{{ route('seller.orders.status', $order) }}"
                          method="POST" class="w-full lg:w-auto">

                        @csrf
                        @method('PATCH')

                        <select name="status"
                            {{ $order->payment?->status !== 'paid' ? 'disabled' : '' }}
                                onchange="this.form.submit()"
                                class="w-full lg:w-auto
                                       rounded-2xl border-white/20
                                        bg-white/80 backdrop-blur-xl
                                        shadow-lg shadow-orange-100/50
                                        focus:border-orange-500
                                        focus:ring-orange-500
                                        px-5 py-3 font-semibold
                                        transition-all duration-300">

                            <option value="pending"
                                {{ $order->status == 'pending' ? 'selected' : '' }}>

                                Pending

                            </option>

                            <option value="processed"
                                {{ $order->status == 'processed' ? 'selected' : '' }}>

                                Processed

                            </option>

                            <option value="shipped"
                                {{ $order->status == 'shipped' ? 'selected' : '' }}>

                                Shipped

                            </option>

                            <option value="delivered"
                                {{ $order->status == 'delivered' ? 'selected' : '' }}>

                                Delivered

                            </option>

                        </select>

                    </form>

                </div>

                {{-- Items --}}
                <div class="space-y-4">

                    @foreach($order->items as $item)

                        <div class="pre-reveal flex flex-col sm:flex-row
                                sm:items-center
                                sm:justify-between
                                gap-4
                                py-4 md:py-5
                                border-b border-slate-100
                                hover:bg-orange-50/40
                                rounded-2xl px-4
                                transition-all duration-300">

                            <div class="flex items-center gap-4">

                                <img src="{{ $item->product->image }}"
                                     class="w-14 h-14 md:w-16 md:h-16 rounded-2xl object-cover shrink-0">

                                <div>

                                    <h3 class="font-bold text-base md:text-lg">

                                        {{ $item->product->name }}

                                    </h3>

                                    <p class="text-slate-500">

                                        Qty:
                                        {{ $item->quantity }}

                                    </p>

                                </div>

                            </div>

                            <p class="font-bold text-base md:text-lg sm:text-right">

                                Rp {{ number_format($item->subtotal) }}

                            </p>

                        </div>

                    @endforeach

                </div>

                {{-- Footer --}}
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mt-6 md:mt-8">

                    <div>

                        <p class="text-slate-500">

                            Payment Status

                        </p>

                        <span @class([

                            'inline-flex items-center px-4 py-2 mt-2 rounded-xl text-sm font-bold whitespace-nowrap',

                            'bg-yellow-100 text-yellow-700' =>
                                $order->payment?->status === 'pending',

                            'bg-blue-100 text-blue-700' =>
                                $order->payment?->status === 'pending_verification',

                            'bg-green-100 text-green-700' =>
                                $order->payment?->status === 'paid',

                            'bg-red-100 text-red-700' =>
                                $order->payment?->status === 'failed',

                        ])>

                            {{ ucfirst($order->payment?->status ?? 'pending') }}

                        </span>
                        @if($order->payment && $order->payment->payment_proof)

                            <div class="mt-5">

                                <p class="font-semibold mb-3">

                                    Payment Proof

                                </p>

                                <img src="{{ asset('storage/' . $order->payment->payment_proof) }}"
                                     class="pre-scale w-40 md:w-52 rounded-3xl border border-white/20 shadow-lg hover:scale-105 transition-all duration-300">

                            </div>

                        @endif

                    </div>

                    <div class="text-left md:text-right">

                        <p class="text-slate-500">

                            Total Order

                        </p>

                        <h2 class="text-3xl md:text-4xl font-extrabold text-blue-600">

                            Rp {{ number_format($order->total_price) }}

                        </h2>

                    </div>

                </div>

            </div>

@empty

<div class="dashboard-card pre-scale bg-white/70 backdrop-blur-2xl
            border border-white/20
            rounded-[32px]
            shadow-xl p-8 md:p-20 text-center">

    <div class="flex justify-center mb-6">

        <div class="w-20 h-20 md:w-24 md:h-24 rounded-full
                    bg-orange-100
                    flex items-center justify-center">

            <i data-lucide="shopping-bag"
               class="w-12 h-12 text-orange-500">

            </i>

        </div>

    </div>

    <h2 class="text-2xl md:text-3xl font-black text-slate-900">

        No Orders Yet

    </h2>

    <p class="text-slate-500 mt-4">

        Paid customer orders will appear here.

    </p>

</div>

@endforelse

    </div>

</div>

@endsection
