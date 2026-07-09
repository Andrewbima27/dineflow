@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    {{-- Hero --}}
    <div class="pre-scale relative overflow-hidden rounded-[36px]
                bg-gradient-to-r from-violet-600 via-fuchsia-500 to-pink-400
                p-10 text-white shadow-2xl">

        <div class="absolute top-0 right-0 w-72 h-72
                    bg-white/10 rounded-full blur-3xl">

        </div>

        <div class="relative z-10">

            <p class="uppercase tracking-[0.3em]
                      text-sm font-semibold text-white/70">

                DineFlow Admin Panel

            </p>

            <h1 class="text-5xl font-black mt-4 leading-tight">

                Order Management
                Center

            </h1>

            <p class="mt-5 text-lg text-white/80
                      max-w-2xl leading-relaxed">

                Monitor transactions, verify payments,
                and manage marketplace food orders.

            </p>

        </div>

    </div>

    {{-- Table --}}
    <div class="dashboard-card pre-scale bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-50 border-b border-slate-100">

                    <tr>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            Invoice

                        </th>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            Buyer

                        </th>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            Payment

                        </th>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            Status

                        </th>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            Total

                        </th>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            Proof

                        </th>

                    </tr>

                </thead>

                <tbody class="auto-animate">

                    @forelse($orders as $order)

                        <tr class="pre-reveal border-b border-slate-100 hover:bg-violet-50/40 transition-all duration-300">

                            {{-- Invoice --}}
                            <td class="px-6 py-5 font-bold text-slate-900">

                                {{ $order->invoice_number }}

                            </td>

                            {{-- Buyer --}}
                            <td class="px-6 py-5">

                                <div>

                                    <h3 class="font-semibold text-slate-900">

                                        {{ $order->user->name }}

                                    </h3>

                                    <p class="text-sm text-slate-500">

                                        {{ $order->user->email }}

                                    </p>

                                </div>

                            </td>

                            {{-- Payment --}}
                            <td class="px-6 py-5">

                            <span @class([
                                        'inline-flex items-center px-3 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:scale-105',

                                        'bg-yellow-100 text-yellow-700' =>
                                            $order->payment?->status === 'pending',

                                        'bg-blue-100 text-blue-700' =>
                                            $order->payment?->status === 'pending_verification',

                                        'bg-green-100 text-green-700' =>
                                            $order->payment?->status === 'paid',

                                        'bg-red-100 text-red-700' =>
                                            $order->payment?->status === 'failed',
                                    ])>

                                    {{ ucwords(str_replace('_', ' ', $order->payment?->status ?? 'no payment')) }}

                                </span>

                            </td>

                            {{-- Order Status --}}
                            <td class="px-6 py-5">

                                <span @class([

                                    'px-4 py-2 rounded-2xl text-xs font-bold inline-flex transition-all duration-300 hover:scale-105',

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

                                    {{ ucfirst($order->status) }}

                                </span>

                            </td>

                            {{-- Total --}}
                            <td class="px-6 py-5 font-bold text-blue-600">

                                Rp {{ number_format($order->total_price) }}

                            </td>

                            <td class="px-6 py-5">

                                @if($order->payment?->payment_proof)

                                    <a href="{{ asset('storage/' . $order->payment?->payment_proof) }}"
                                       target="_blank"
                                       class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-600 text-white text-sm hover:bg-blue-700 hover:scale-105 transition-all duration-300">

                                        View Proof

                                    </a>

                                    @if($order->payment?->status === 'pending_verification')

                                        <div class="flex gap-2 mt-3">

                                            {{-- Verify --}}
                                            <form action="{{ route('admin.payments.verify', $order->payment) }}"
                                                  method="POST" class="confirm-action">

                                                @csrf
                                                @method('PATCH')

                                                <button class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-green-600 text-white text-sm hover:bg-green-700 hover:scale-105 transition-all duration-300">

                                                    Verify

                                                </button>

                                            </form>

                                            {{-- Reject --}}
                                            <form action="{{ route('admin.payments.reject', $order->payment) }}"
                                                  method="POST" class="confirm-action">

                                                @csrf

                                                @method('PATCH')

                                                <button class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-red-600 text-white text-sm hover:bg-red-700 hover:scale-105 transition-all duration-300">

                                                    Reject

                                                </button>

                                            </form>

                                        </div>

                                    @endif

                                @else

                                    <span class="text-slate-400 text-sm">

                                        No Proof

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="px-6 py-20 text-center">

                                <div class="pre-scale flex flex-col items-center">

                                    <div class="w-24 h-24 rounded-full
                                                bg-violet-50 flex items-center
                                                justify-center mb-6">

                                        <i data-lucide="shopping-bag"
                                           class="w-12 h-12 text-violet-600">

                                        </i>

                                    </div>

                                    <h3 class="text-2xl font-bold text-slate-900">

                                        No Orders Found

                                    </h3>

                                    <p class="text-slate-500 mt-3">

                                        Marketplace orders will appear here.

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
