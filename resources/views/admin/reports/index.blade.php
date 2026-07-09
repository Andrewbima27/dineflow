@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    {{-- Hero --}}
    <div class="pre-scale relative overflow-hidden rounded-[36px]
                bg-gradient-to-r from-blue-600 via-cyan-500 to-sky-400
                p-10 text-white shadow-2xl">

        <div class="absolute top-0 right-0 w-72 h-72
                    bg-white/10 rounded-full blur-3xl">

        </div>

        <div class="relative z-10">

            <p class="uppercase tracking-[0.3em]
                    text-sm font-semibold text-white/70">

                DineFlow Analytics

            </p>

            <h1 class="text-5xl font-black mt-4 leading-tight">

                Sales Reports
                Center

            </h1>

            <p class="mt-5 text-lg text-white/80
                    max-w-2xl leading-relaxed">

                Monitor marketplace revenue,
                transactions, and sales performance.

            </p>

            <a href="{{ route('admin.reports.pdf') }}"
            class="inline-flex items-center gap-3
                    px-6 py-4 rounded-2xl
                    bg-white text-blue-600
                    font-bold shadow-xl
                    hover:scale-105 hover:-translate-y-1 transition-all duration-300 mt-8">

                <i data-lucide="download" class="w-5 h-5"></i>

                Export PDF Report

            </a>

        </div>

    </div>


    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        {{-- Revenue --}}
        <div class="dashboard-card pre-scale bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:-translate-y-1 hover:shadow-xl transition-all duration-500">

            <p class="text-slate-500 text-sm">

                Total Revenue

            </p>

            <h2 class="counter text-4xl font-extrabold text-blue-600 mt-3"
                data-target="{{ $totalRevenue }}"
                data-currency="true">

                    0

            </h2>

        </div>

        {{-- Orders --}}
        <div class="dashboard-card pre-scale bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:-translate-y-1 hover:shadow-xl transition-all duration-500">

            <p class="text-slate-500 text-sm">

                Total Orders

            </p>

            <h2 class="counter text-4xl font-extrabold text-slate-900 mt-3"
                data-target="{{ $totalOrders }}">

                0

            </h2>

        </div>

        {{-- Completed --}}
        <div class="dashboard-card pre-scale bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:-translate-y-1 hover:shadow-xl transition-all duration-500">

            <p class="text-slate-500 text-sm">

                Completed Orders

            </p>

            <h2 class="counter text-4xl font-extrabold text-green-600 mt-3"
                data-target="{{ $completedOrders }}">

                0

            </h2>

        </div>

        {{-- Pending --}}
        <div class="dashboard-card pre-scale bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:-translate-y-1 hover:shadow-xl transition-all duration-500">

            <p class="text-slate-500 text-sm">

                Pending Orders

            </p>

            <h2 class="counter text-4xl font-extrabold text-yellow-500 mt-3"
                data-target="{{ $pendingOrders }}">

                0

            </h2>

        </div>

    </div>

    {{-- Content --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Transactions --}}
        <div class="dashboard-card pre-scale xl:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-100 p-8">

            <div class="mb-8">

                <h2 class="text-2xl font-bold text-slate-900">

                    Recent Transactions

                </h2>

                <p class="text-slate-500 mt-2">

                    Latest marketplace orders

                </p>

            </div>

            <div class="space-y-5 auto-animate">

                @forelse($recentTransactions as $transaction)

                    <div class="pre-reveal flex items-center justify-between border-b border-slate-100 pb-5">

                        <div>

                            <h3 class="font-bold text-slate-900">

                                {{ $transaction->invoice_number }}

                            </h3>

                            <p class="text-sm text-slate-500 mt-1">

                                {{ $transaction->user->name }}

                            </p>

                        </div>

                        <div class="text-right">

                            <p class="font-bold text-blue-600">

                                Rp {{ number_format($transaction->total_price) }}

                            </p>

                            <span @class([

                                'inline-flex mt-2 px-4 py-2 rounded-2xl text-xs font-bold transition-all duration-300 hover:scale-105',

                                'bg-yellow-100 text-yellow-700' =>
                                    $transaction->status === 'pending',

                                'bg-blue-100 text-blue-700' =>
                                    $transaction->status === 'processed',

                                'bg-purple-100 text-purple-700' =>
                                    $transaction->status === 'shipped',

                                'bg-green-100 text-green-700' =>
                                    $transaction->status === 'delivered',

                                'bg-red-100 text-red-700' =>
                                    $transaction->status === 'cancelled',

                            ])>

                                {{ ucfirst($transaction->status) }}

                            </span>

                        </div>

                    </div>

                @empty

                    <div class="pre-scale text-center py-10">

                        <i data-lucide="receipt-text"
                        class="w-12 h-12 mx-auto text-slate-300 mb-4"></i>

                        <p class="text-slate-500">

                            No transactions found.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>

        {{-- Top Products --}}
        <div class="dashboard-card pre-scale bg-white rounded-3xl shadow-sm border border-slate-100 p-8">

            <div class="mb-8">

                <h2 class="text-2xl font-bold text-slate-900">

                    Top Products

                </h2>

                <p class="text-slate-500 mt-2">

                    Best selling marketplace products

                </p>

            </div>

            <div class="space-y-5 auto-animate">

                @forelse($topProducts as $product)

                    <div class="pre-reveal flex items-center justify-between">

                        <div>

                            <h3 class="font-bold text-slate-900">

                                {{ $product->name }}

                            </h3>

                            <p class="text-sm text-slate-500 mt-1">

                                {{ $product->order_items_count }} sales

                            </p>

                        </div>

                        <span class="inline-flex items-center px-4 py-2 rounded-2xl bg-blue-100 text-blue-700 text-sm font-bold transition-all duration-300 hover:scale-105">

                            Rp {{ number_format($product->price) }}

                        </span>

                    </div>

                @empty

                    <div class="pre-scale text-center py-10">

                        <i data-lucide="package-search"
                        class="w-12 h-12 mx-auto text-slate-300 mb-4"></i>

                        <p class="text-slate-500">

                            No products found.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection
