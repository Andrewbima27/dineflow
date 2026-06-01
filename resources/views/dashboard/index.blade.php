@extends('layouts.dashboard')

@section('content')

<div class="space-y-8">

    {{-- Page Header --}}
    <div>
        <h1 class="text-4xl font-extrabold tracking-tight text-slate-800">
            Dashboard
        </h1>

        <p class="text-gray-500 mt-1">
            Welcome back, {{ auth()->user()->name }}
        </p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        {{-- Card 1 --}}
        <div class="dashboard-card group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm font-medium">
                Total Orders
            </p>

            <h2 class="counter text-4xl font-extrabold tracking-tight mt-3 text-slate-800"
                data-target="124">
                0
            </h2>

        </div>

        {{-- Card 2 --}}
        <div class="dashboard-card group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm font-medium">
                Revenue
            </p>

            <h2 class="counter text-4xl font-extrabold tracking-tight mt-3 text-slate-800"
                data-target="12500000">
                0
            </h2>

        </div>

        {{-- Card 3 --}}
        <div class="dashboard-card group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm font-medium">
                Products
            </p>

            <h2 class="counter text-4xl font-extrabold tracking-tight mt-3 text-slate-800"
                data-target="48">
                0
            </h2>

        </div>

        {{-- Card 4 --}}
        <div class="dashboard-card group cursor-pointer bg-white/70 backdrop-blur-xl border border-white/20 rounded-3xl p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-500">

            <p class="text-slate-500 text-sm font-medium">
                Customers
            </p>

            <h2 class="counter text-4xl font-extrabold tracking-tight mt-3 text-slate-800"
                data-target="892">
                0
            </h2>

        </div>

    </div>

</div>

@endsection