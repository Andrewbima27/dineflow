@extends('layouts.seller')

@section('content')

<div class="space-y-8">

    {{-- Hero --}}
    <div class="pre-scale relative overflow-hidden rounded-3xl lg:rounded-[36px]
                bg-gradient-to-r from-orange-500 via-amber-400 to-yellow-400
                p-6 md:p-8 lg:p-10 text-white shadow-2xl">

        <div class="absolute top-0 right-0 w-40 h-40 md:w-72 md:h-72
                    bg-white/10 rounded-full blur-3xl">

        </div>

        <div class="relative z-10">

            <p class="uppercase tracking-[0.2em] md:tracking-[0.3em]
                      text-xs md:text-sm font-semibold text-white/70">

                DineFlow Seller Center

            </p>

            <h1 class="text-3xl md:text-4xl lg:text-5xl font-black mt-3 md:mt-4 leading-tight">

                Seller Analytics
                Dashboard

            </h1>

            <p class="mt-4 md:mt-5 text-sm md:text-base lg:text-lg text-white/80
                      max-w-2xl leading-relaxed">

                Monitor products, sales, orders,
                and marketplace performance in real-time.

            </p>

        </div>

    </div>

    {{-- Quick Actions --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <a href="{{ route('seller.products.index') }}"
            class="dashboard-card pre-reveal bg-white/70 backdrop-blur-xl
                   border border-white/20 rounded-3xl p-5 md:p-7
                  shadow-lg hover:shadow-2xl
                  hover:-translate-y-2
                  hover:scale-[1.02]
                  transition-all duration-500">

            <div class="w-12 h-12 md:w-14 md:h-14 rounded-3xl
                        bg-orange-100 text-orange-600
                        flex items-center justify-center mb-5">

                <i data-lucide="package" class="w-7 h-7"></i>

            </div>

            <h3 class="text-xl md:text-2xl font-black text-slate-900">

                Manage Products

            </h3>

            <p class="text-slate-500 mt-3">

                Add and manage your food listings.

            </p>

        </a>

        <a href="{{ route('seller.orders.index') }}"
            class="dashboard-card pre-reveal bg-white/70 backdrop-blur-xl
                   border border-white/20 rounded-3xl p-5 md:p-7
                  shadow-lg hover:shadow-2xl
                  hover:-translate-y-2
                  hover:scale-[1.02]
                  transition-all duration-500">

            <div class="w-12 h-12 md:w-14 md:h-14 rounded-3xl
                        bg-blue-100 text-blue-600
                        flex items-center justify-center mb-5">

                <i data-lucide="shopping-bag" class="w-7 h-7"></i>

            </div>

            <h3 class="text-xl md:text-2xl font-black text-slate-900">

                Orders

            </h3>

            <p class="text-slate-500 mt-3">

                Track customer food orders.

            </p>

        </a>

        <a href="{{ route('seller.products.create') }}"
            class="dashboard-card pre-reveal bg-white/70 backdrop-blur-xl
                   border border-white/20 rounded-3xl p-5 md:p-7
                  shadow-lg hover:shadow-2xl
                  hover:-translate-y-2
                  hover:scale-[1.02]
                  transition-all duration-500">

            <div class="w-12 h-12 md:w-14 md:h-14 rounded-3xl
                        bg-green-100 text-green-600
                        flex items-center justify-center mb-5">

                <i data-lucide="plus" class="w-7 h-7"></i>

            </div>

            <h3 class="text-xl md:text-2xl font-black text-slate-900">

                Add Product

            </h3>

            <p class="text-slate-500 mt-3">

                Publish new food menus instantly.

            </p>

        </a>

    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">

        {{-- Products --}}
        <div class="dashboard-card pre-reveal group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm font-medium">
                Total Products
            </p>

            <h2 class="counter text-2xl md:text-4xl font-extrabold tracking-tight mt-3 text-slate-800"
                data-target="{{ $products }}">

                0

            </h2>

        </div>

        {{-- Orders --}}
        <div class="dashboard-card pre-reveal group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm font-medium">
                Total Orders
            </p>

            <h2 class="counter text-2xl md:text-4xl font-extrabold tracking-tight mt-3 text-slate-800"
                data-target="{{ $orders }}">

                0

            </h2>

        </div>

        {{-- Revenue --}}
        <div class="dashboard-card pre-reveal group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm font-medium">
                Revenue
            </p>

            <h2 class="counter text-2xl md:text-4xl font-extrabold tracking-tight mt-3 text-blue-600"
                data-target="{{ $revenue }}"
                data-currency="true">

                0

            </h2>

        </div>

        {{-- Pending --}}
        <div class="dashboard-card pre-reveal group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm font-medium">
                Pending Orders
            </p>

            <h2 class="counter text-2xl md:text-4xl font-extrabold tracking-tight mt-3 text-orange-500"
                data-target="{{ $pendingOrders }}">

                0

            </h2>

        </div>

    </div>

    {{-- Revenue Analytics --}}
    <div class="pre-reveal bg-white rounded-3xl p-5 md:p-8 shadow-sm border border-slate-100">

        <div class="flex items-center justify-between mb-5 md:mb-8">

            <div>

                <h2 class="text-xl md:text-2xl font-bold text-slate-900">

                    Revenue Analytics

                </h2>

                <p class="text-slate-500 mt-2">

                    Monthly revenue overview

                </p>

            </div>

        </div>

        <canvas id="revenueChart"
                class="max-h-[250px] md:max-h-none"
                height="100">
        </canvas>

    </div>

    {{-- Recent Orders --}}
    <div class="pre-reveal bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl shadow-lg p-5 md:p-8">

        <div class="flex items-center justify-between mb-5 md:mb-6">

            <h2 class="text-xl md:text-2xl font-bold text-slate-900">

                Recent Orders

            </h2>

        </div>

        <div class="space-y-5">

            @foreach($recentOrders as $order)

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">

                    <div>

                        <h3 class="font-bold text-slate-900 break-all">

                            {{ $order->invoice_number }}

                        </h3>

                        <p class="text-slate-500 text-sm">

                            {{ $order->created_at->diffForHumans() }}

                        </p>

                    </div>

                    <div class="sm:text-right">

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

            @endforeach

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const canvas = document.getElementById("revenueChart");

    if (canvas) {

        const ctx = canvas.getContext("2d");

        new Chart(ctx,{

            type: 'line',

            data: {

                labels: [

                    'Jan',
                    'Feb',
                    'Mar',
                    'Apr',
                    'May',
                    'Jun',
                    'Jul',
                    'Aug',
                    'Sep',
                    'Oct',
                    'Nov',
                    'Dec'

                ],

                datasets: [{

                    label: 'Revenue',

                    data: @json($chartData),

                    tension: 0.4,
                    fill: true,

                }]
            },

            options: {

                responsive: true,

                plugins: {

                    legend: {

                        display: false
                    }
                }
            }

        });
    }

</script>
@endpush
