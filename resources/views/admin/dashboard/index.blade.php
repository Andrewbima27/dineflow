    @extends('layouts.admin')

    @section('content')

    <div class="space-y-8">

        {{-- Hero --}}
        <div class="pre-scale relative overflow-hidden rounded-[36px]
                    bg-gradient-to-r from-blue-600 via-cyan-500 to-sky-500
                    p-10 text-white shadow-2xl">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>

            <div class="relative z-10">

                <p class="uppercase tracking-[0.3em] text-sm font-semibold text-white/70">

                    DineFlow Admin Panel

                </p>

                <h1 class="text-5xl font-black mt-4 leading-tight">

                    Marketplace
                    Analytics Dashboard

                </h1>

                <p class="mt-5 text-lg text-white/80 max-w-2xl leading-relaxed">

                    Monitor orders, products, users, and revenue
                    across your food marketplace in real-time.

                </p>

            </div>

        </div>

        {{-- Quick Actions --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 auto-animate">

            <a href="{{ route('admin.orders.index') }}"
            class="dashboard-card pre-reveal bg-white/70 backdrop-blur-2xl
                    border border-white/20 rounded-[32px]
                    p-7 shadow-xl shadow-slate-200/40
                    hover:scale-[1.02] hover:-translate-y-2 transition-all duration-500">

                <div class="w-14 h-14 rounded-3xl bg-blue-100
                            text-blue-600 flex items-center justify-center mb-5">

                    <i data-lucide="shopping-cart" class="w-7 h-7"></i>

                </div>

                <h3 class="text-2xl font-black text-slate-900">

                    Manage Orders

                </h3>

                <p class="text-slate-500 mt-3">

                    Track and manage marketplace orders.

                </p>

            </a>

            <a href="{{ route('admin.users.index') }}"
            class="dashboard-card pre-reveal bg-white/70 backdrop-blur-2xl
                    border border-white/20 rounded-[32px]
                    p-7 shadow-xl shadow-slate-200/40
                    hover:scale-[1.02] hover:-translate-y-2 transition-all duration-500">

                <div class="w-14 h-14 rounded-3xl bg-cyan-100
                            text-cyan-600 flex items-center justify-center mb-5">

                    <i data-lucide="shield-check" class="w-7 h-7"></i>

                </div>

                <h3 class="text-2xl font-black text-slate-900">

                    Verify Sellers

                </h3>

                <p class="text-slate-500 mt-3">

                    Approve new seller registrations.

                </p>

            </a>

            <a href="{{ route('categories.index') }}"
            class="dashboard-card pre-reveal bg-white/70 backdrop-blur-2xl
                    border border-white/20 rounded-[32px]
                    p-7 shadow-xl shadow-slate-200/40
                    hover:scale-[1.02] hover:-translate-y-2 transition-all duration-500">

                <div class="w-14 h-14 rounded-3xl bg-orange-100
                            text-orange-600 flex items-center justify-center mb-5">

                    <i data-lucide="layout-grid" class="w-7 h-7"></i>

                </div>

                <h3 class="text-2xl font-black text-slate-900">

                    Categories

                </h3>

                <p class="text-slate-500 mt-3">

                    Organize food marketplace categories.

                </p>

            </a>

            <a href="{{ route('admin.products.index') }}"
            class="dashboard-card pre-reveal bg-white/70 backdrop-blur-2xl
                    border border-white/20 rounded-[32px]
                    p-7 shadow-xl shadow-slate-200/40
                    hover:scale-[1.02] hover:-translate-y-2 transition-all duration-500">

                <div class="w-14 h-14 rounded-3xl bg-green-100
                            text-green-600 flex items-center justify-center mb-5">

                    <i data-lucide="package" class="w-7 h-7"></i>

                </div>

                <h3 class="text-2xl font-black text-slate-900">

                    Products

                </h3>

                <p class="text-slate-500 mt-3">

                    Monitor marketplace food listings.

                </p>

            </a>

        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 auto-animate">

            {{-- Users --}}
            <div class="dashboard-card pre-reveal bg-white/70 backdrop-blur-2xl
                        border border-white/20
                        rounded-[32px]
                        p-7 shadow-xl shadow-slate-200/40
                        hover:scale-[1.02] hover:-translate-y-2 transition-all duration-500">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-500 font-medium">

                            Total Users

                        </p>

                        <h2 class="counter text-3xl font-black mt-4 text-slate-900"
                            data-target="{{ $users }}">

                            0

                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-3xl bg-blue-100 text-blue-600 flex items-center justify-center">

                        <i data-lucide="users" class="w-8 h-8"></i>

                    </div>

                </div>

            </div>

            {{-- Products --}}
            <div class="dashboard-card pre-reveal bg-white/70 backdrop-blur-2xl
                        border border-white/20
                        rounded-[32px]
                        p-7 shadow-xl shadow-slate-200/40
                        hover:scale-[1.02] hover:-translate-y-2 transition-all duration-500">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-500 font-medium">

                            Products

                        </p>

                        <h2 class="counter text-3xl font-black mt-4 text-slate-900"
                            data-target="{{ $products }}">

                            0

                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-3xl bg-cyan-100 text-cyan-600 flex items-center justify-center">

                        <i data-lucide="package" class="w-8 h-8"></i>

                    </div>

                </div>

            </div>

            {{-- Orders --}}
            <div class="dashboard-card pre-reveal bg-white/70 backdrop-blur-2xl
                        border border-white/20
                        rounded-[32px]
                        p-7 shadow-xl shadow-slate-200/40
                        hover:scale-[1.02] hover:-translate-y-2 transition-all duration-500">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-500 font-medium">

                            Orders

                        </p>

                        <h2 class="counter text-3xl font-black mt-4 text-slate-900"
                            data-target="{{ $orders }}">

                            0

                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-3xl bg-orange-100 text-orange-600 flex items-center justify-center">

                        <i data-lucide="shopping-bag" class="w-8 h-8"></i>

                    </div>

                </div>

            </div>

            {{-- Revenue --}}
            <div class="dashboard-card pre-reveal bg-white/70 backdrop-blur-2xl
                        border border-white/20
                        rounded-[32px]
                        p-7 shadow-xl shadow-slate-200/40
                        hover:scale-[1.02] hover:-translate-y-2 transition-all duration-500">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-slate-500 font-medium">

                            Revenue

                        </p>

                        <h2 class="counter text-3xl font-black mt-4 text-blue-600"
                            data-target="{{ $revenue }}"
                            data-currency="true">

                            0

                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-3xl bg-green-100 text-green-600 flex items-center justify-center">

                        <i data-lucide="wallet" class="w-8 h-8"></i>

                    </div>

                </div>

            </div>

        </div>

        {{-- Analytics --}}
        <div class="pre-scale bg-white/70 backdrop-blur-2xl
                    border border-white/20
                    rounded-[36px]
                    p-8 shadow-xl shadow-slate-200/40">

            <div class="flex items-center justify-between mb-10">

                <div>

                    <p class="text-blue-600 font-semibold mb-2">

                        Revenue Overview

                    </p>

                    <h2 class="text-3xl font-black text-slate-900">

                        Monthly Revenue

                    </h2>

                </div>

                <div class="px-5 py-3 rounded-2xl bg-blue-50 text-blue-600 font-semibold">

                    Live Data

                </div>

            </div>

            <div class="h-[500px]">
                <canvas id="revenueChart"></canvas>
            </div>

        </div>

    </div>

    {{-- Extra Analytics --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mt-10 auto-animate">

        {{-- Recent Users --}}
        <div class="bg-white/70 backdrop-blur-2xl
                    border border-white/20 rounded-[32px]
                    p-8 shadow-xl shadow-slate-200/40">

            <div class="mb-8">

                <p class="text-green-600 font-semibold mb-2">

                    Community Growth

                </p>

                <h2 class="text-2xl font-black text-slate-900">

                    New Users

                </h2>

            </div>

            <div class="space-y-5">

                @forelse($recentUsers as $user)

                    <div class="pre-reveal flex items-center justify-between">

                        <div>

                            <h3 class="font-bold text-slate-900">

                                {{ $user->name }}

                            </h3>

                            <p class="text-sm text-slate-500 mt-1">

                                {{ $user->email }}

                            </p>

                        </div>

                        <span class="px-4 py-2 rounded-2xl
                                    bg-green-100 text-green-700
                                    text-xs font-bold">

                            New

                        </span>

                    </div>

                @empty

                    <p class="text-slate-500">

                        No users found.

                    </p>

                @endforelse

            </div>

        </div>

        {{-- Recent Orders --}}
        <div class="xl:col-span-2 bg-white/70 backdrop-blur-2xl
                    border border-white/20 rounded-[32px]
                    p-8 shadow-xl shadow-slate-200/40">

            <div class="pre-reveal flex items-center justify-between mb-8">

                <div>

                    <p class="text-blue-600 font-semibold mb-2">

                        Marketplace Activity

                    </p>

                    <h2 class="text-2xl font-black text-slate-900">

                        Recent Orders

                    </h2>

                </div>

            </div>

            <div class="space-y-5">

                @forelse($recentOrders as $order)

                    <div class="flex items-center justify-between border-b border-slate-100 pb-5">

                        <div>

                            <h3 class="font-bold text-slate-900">

                                {{ $order->invoice_number }}

                            </h3>

                            <p class="text-sm text-slate-500 mt-1">

                                {{ $order->user->name }}

                            </p>

                        </div>

                        <div class="text-right">

                            <p class="font-bold text-blue-600">

                                Rp {{ number_format($order->total_price) }}

                            </p>

                            <span @class([

                                'inline-flex mt-2 px-4 py-2 rounded-2xl text-xs font-bold',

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

                        </div>

                    </div>

                @empty

                    <p class="text-slate-500">

                        No recent orders.

                    </p>

                @endforelse

            </div>

        </div>

        {{-- Top Products --}}
        <div class="bg-white/70 backdrop-blur-2xl
                    border border-white/20 rounded-[32px]
                    p-8 shadow-xl shadow-slate-200/40">

            <div class="mb-8">

                <p class="text-cyan-600 font-semibold mb-2">

                    Best Sellers

                </p>

                <h2 class="text-2xl font-black text-slate-900">

                    Top Products

                </h2>

            </div>

            <div class="space-y-5">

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

                        <span class="px-4 py-2 rounded-2xl
                                    bg-blue-100 text-blue-700
                                    text-sm font-bold">

                            Rp {{ number_format($product->price) }}

                        </span>

                    </div>

                @empty

                    <p class="text-slate-500">

                        No products found.

                    </p>

                @endforelse

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @push('scripts')

    <script>

        const ctx = document.getElementById('revenueChart');

        new Chart(ctx, {

            type: 'line',

            data: {

                labels: @json($months),

                datasets: [{

                    label: 'Revenue',

                    data: @json($revenueChart),

                    borderColor: '#2563eb',

                    backgroundColor: 'rgba(37,99,235,.15)',

                    fill: true,

                    borderWidth: 4,

                    tension: .45,

                    pointRadius: 5,

                    pointHoverRadius: 8,

                    pointBackgroundColor: '#2563eb',

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                interaction: {

                    intersect: false,

                    mode: 'index'

                },

                plugins: {

                    legend: {

                        display: false

                    },

                    tooltip: {

                        callbacks: {

                            label(context) {

                                return 'Revenue : Rp ' +

                                Number(context.raw).toLocaleString('id-ID');

                            }

                        }

                    }

                },

                scales: {

                    x: {

                        grid: {

                            display: false

                        }

                    },

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback(value) {

                                return 'Rp ' +

                                Number(value).toLocaleString('id-ID');

                            }

                        }

                    }

                }

            }

        });

    </script>

    @endpush

    @endsection
