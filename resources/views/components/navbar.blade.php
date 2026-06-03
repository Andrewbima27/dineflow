@php
    use App\Models\Cart;
@endphp

<nav class="sticky top-0 z-50 bg-white/70 backdrop-blur-2xl border-b border-white/20">

    <div class="max-w-7xl mx-auto px-6 py-4">

        <div class="flex items-center justify-between">

            {{-- Logo --}}
            <a href="/" class="text-2xl font-bold text-blue-600">
                DineFlow
            </a>

            {{-- Navigation --}}
            <div class="hidden md:flex items-center gap-6">

                <a href="/" class="hover:text-blue-600 transition">
                    Home
                </a>

                <a href="#" class="hover:text-blue-600 transition">
                    Foods
                </a>

                <a href="#" class="hover:text-blue-600 transition">
                    Categories
                </a>

            </div>

            <div class="hidden lg:flex">

                <input type="text"
                    placeholder="Search foods..."
                    class="w-72 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm focus:border-blue-500 focus:ring-blue-500">

            </div>

            @auth
                @php

                    $cartCount = auth()->user()
                        ->cart
                        ? auth()->user()->cart->items->count()
                        : 0;

                @endphp

                <a href="{{ route('cart.index') }}"
                class="relative p-3 rounded-2xl bg-white/70 border border-white/20 hover:bg-white transition-all duration-300 hover:scale-105">

                    <i data-lucide="shopping-bag"
                    class="w-5 h-5 text-slate-700"></i>

                    @if($cartCount > 0)

                        <span class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-blue-600 text-white text-xs flex items-center justify-center font-bold">

                            {{ $cartCount }}

                        </span>

                    @endif

                </a>
            @endauth

            {{-- Auth --}}
            <div class="flex items-center gap-3">

                @auth
                    <a href="/dashboard"
                       class="px-4 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">
                        Dashboard
                    </a>
                @else
                    <a href="/login"
                       class="px-4 py-2 rounded-xl border hover:bg-gray-100 transition">
                        Login
                    </a>

                    <a href="/register"
                       class="px-4 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">
                        Register
                    </a>
                @endauth

            </div>

        </div>

    </div>

</nav>