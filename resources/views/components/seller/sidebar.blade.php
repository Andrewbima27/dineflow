@php
    use App\Models\Setting;

    $setting = Setting::first();
@endphp

<aside id="seller-sidebar"
        class="fixed top-0 left-0 h-screen
        w-[280px]
        sm:w-72
        bg-white/70 backdrop-blur-2xl
        border-r border-white/20
        shadow-2xl shadow-slate-200/50
        flex flex-col justify-between
        p-5 lg:p-6
        z-50
        transform -translate-x-full
        lg:translate-x-0
        transition-transform duration-300
        overflow-y-auto
        [&::-webkit-scrollbar]:w-1
        [&::-webkit-scrollbar-thumb]:bg-slate-300
        [&::-webkit-scrollbar-thumb]:rounded-full">

    {{-- Top --}}
    <div>

        {{-- Logo --}}
        <a href="{{ route('seller.dashboard') }}"
           class="flex items-center gap-3 mb-8 lg:mb-10">

            <div class="w-12 h-12 flex items-center justify-center">

               <img
                   src="{{ asset('images/df.png') }}"
                   alt="DineFlow"
                   class="w-12 h-12 object-contain">

            </div>

            <div>

                <h1 class="text-xl lg:text-2xl font-extrabold text-slate-900">

                    {{ $setting?->marketplace_name ?? 'DineFlow' }}

                </h1>

                <p class="text-sm text-slate-500">

                    Seller Panel

                </p>

            </div>

        </a>

        {{-- Menu --}}
        <nav class="space-y-2 lg:space-y-3">

            {{-- Dashboard --}}
            <a href="{{ route('seller.dashboard') }}"
               class="flex items-center gap-3 lg:gap-4 px-4 lg:px-5 py-3 lg:py-4 rounded-2xl
               {{ request()->routeIs('seller.dashboard')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30'
                    : 'text-slate-600 hover:bg-white hover:text-blue-600'
               }}
               transition-all duration-300">

                <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>

                <span class="font-semibold">

                    Dashboard

                </span>

            </a>

            {{-- Products --}}
            <a href="{{ route('seller.products.index') }}"
               class="flex items-center gap-3 lg:gap-4 px-4 lg:px-5 py-3 lg:py-4 rounded-2xl
               {{ request()->routeIs('seller.products.*')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30'
                    : 'text-slate-600 hover:bg-white hover:text-blue-600'
               }}
               transition-all duration-300">

                <i data-lucide="package" class="w-5 h-5 shrink-0"></i>

                <span class="font-semibold">

                    My Products

                </span>

            </a>

            {{-- Orders --}}
            <a href="{{ route('seller.orders.index') }}"
               class="flex items-center gap-3 lg:gap-4 px-4 lg:px-5 py-3 lg:py-4 rounded-2xl
               {{ request()->routeIs('seller.orders.*')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30'
                    : 'text-slate-600 hover:bg-white hover:text-blue-600'
               }}
               transition-all duration-300">

                <i data-lucide="shopping-bag" class="w-5 h-5 shrink-0"></i>

                <span class="font-semibold">

                    Orders

                </span>

            </a>

            <a href="{{ route('home') }}"
               class="w-full flex items-center justify-center gap-3
                      px-5 py-4 rounded-2xl
                      bg-slate-100 text-slate-700
                      hover:bg-blue-600 hover:text-white
                      transition-all duration-300 mt-4">

                <i data-lucide="arrow-left" class="w-5 h-5 shrink-0"></i>

                <span class="font-semibold">

                    Back To Marketplace

                </span>

            </a>

        </nav>

    </div>

    {{-- Bottom --}}
    <div>

        <div class="bg-gradient-to-r from-blue-600 to-cyan-500 rounded-3xl p-4 lg:p-5 text-white shadow-xl">

            <p class="text-sm opacity-80">

                Logged in as

            </p>

            <h3 class="text-lg lg:text-xl font-bold mt-1 break-words">

                {{ auth()->user()->name }}

            </h3>

        </div>

        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 lg:gap-4 px-4 lg:px-5 py-3 lg:py-4 rounded-2xl transition-all duration-300 mt-4

           {{ request()->routeIs('profile.*')
                ? 'bg-white text-slate-900 shadow-lg'
                : 'text-slate-500 hover:bg-white/70 hover:text-slate-900' }}">

            <i data-lucide="user-cog" class="w-5 h-5 shrink-0"></i>

            <span class="font-semibold">

                Profile Settings

            </span>

        </a>

        {{-- Logout --}}
        <form action="{{ route('logout') }}"
              method="POST"
              class="confirm-action mt-4">

            @csrf

            <button type="submit"
                    class="w-full flex items-center justify-center gap-3 px-5 py-4 rounded-2xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all duration-300">

                <i data-lucide="log-out" class="w-5 h-5 shrink-0"></i>

                <span class="font-semibold">

                    Logout

                </span>

            </button>

        </form>

    </div>

</aside>

<div
    id="sidebar-overlay"
    class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden lg:hidden">
</div>
