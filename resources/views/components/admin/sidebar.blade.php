<aside class="fixed top-0 left-0 h-screen w-72
              overflow-y-auto
              [&::-webkit-scrollbar]:w-1
              [&::-webkit-scrollbar-thumb]:bg-slate-300
              [&::-webkit-scrollbar-thumb]:rounded-full
              bg-white/70 backdrop-blur-2xl
              border-r border-white/20
              shadow-2xl shadow-slate-200/50
              flex flex-col justify-between p-6 z-50">

    {{-- Top --}}
    <div>

        {{-- Logo --}}
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 mb-10">

            <div class="w-12 h-12 flex items-center justify-center">

                <img
                    src="{{ asset('images/df.png') }}"
                    alt="DineFlow"
                    class="w-12 h-12 object-contain">

            </div>

            <div>

                <h1 class="text-2xl font-extrabold text-slate-900">

                    DineFlow

                </h1>

                <p class="text-sm text-slate-500">

                    Admin Panel

                </p>

            </div>

        </a>

        {{-- Menu --}}
        <nav class="space-y-3">

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl
               {{ request()->routeIs('admin.dashboard')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30'
                    : 'text-slate-600 hover:bg-white hover:text-blue-600'
               }}
               transition-all duration-300">

                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>

                <span class="font-semibold">

                    Dashboard

                </span>

            </a>

            {{-- Categories --}}
            <a href="{{ route('categories.index') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl
               {{ request()->routeIs('categories.*')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30'
                    : 'text-slate-600 hover:bg-white hover:text-blue-600'
               }}
               transition-all duration-300">

                <i data-lucide="layout-grid" class="w-5 h-5"></i>

                <span class="font-semibold">

                    Categories

                </span>

            </a>

            {{-- Products --}}
            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl
               {{ request()->routeIs('admin.products.*')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30'
                    : 'text-slate-600 hover:bg-white hover:text-blue-600'
               }}
               transition-all duration-300">

                <i data-lucide="package" class="w-5 h-5"></i>

                <span class="font-semibold">

                    Products

                </span>

            </a>

            {{-- Orders --}}
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl
               {{ request()->routeIs('admin.orders.*')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30'
                    : 'text-slate-600 hover:bg-white hover:text-blue-600'
               }}
               transition-all duration-300">

                <i data-lucide="shopping-bag" class="w-5 h-5"></i>

                <span class="font-semibold">

                    Orders

                </span>

            </a>

            {{-- Users --}}
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl
               {{ request()->routeIs('admin.users.*')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30'
                    : 'text-slate-600 hover:bg-white hover:text-blue-600'
               }}
               transition-all duration-300">

                <i data-lucide="users-2" class="w-5 h-5"></i>

                <span class="font-semibold">

                    Users

                </span>

            </a>

            {{-- Sales Reports --}}
            <a href="{{ route('admin.reports.index') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl
               {{ request()->routeIs('admin.reports.*')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30'
                    : 'text-slate-600 hover:bg-white hover:text-blue-600'
               }}
               transition-all duration-300">

                <i data-lucide="bar-chart-3" class="w-5 h-5"></i>

                <span class="font-semibold">

                    Sales Reports

                </span>

            </a>

            <a href="{{ route('admin.settings.index') }}"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl
                {{ request()->routeIs('admin.settings.*')
                     ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30'
                     : 'text-slate-600 hover:bg-white hover:text-blue-600'
                }}
                transition-all duration-300 mb">

                <i data-lucide="settings" class="w-5 h-5"></i>

                <span class="font-semibold">

                    Settings

                </span>

            </a>

            <a href="{{ route('home') }}"
               class="w-full flex items-center justify-center gap-3
                      px-5 py-4 rounded-2xl
                      bg-slate-100 text-slate-700
                      hover:bg-blue-600 hover:text-white
                      transition-all duration-300 mt-4">

                <i data-lucide="arrow-left" class="w-5 h-5"></i>

                <span class="font-semibold">

                    Back To Marketplace

                </span>

            </a>

        </nav>

    </div>

    {{-- Bottom --}}
    <div class="mt-6">

        <div class="bg-gradient-to-r from-blue-600 to-cyan-500 rounded-3xl p-5 text-white shadow-xl">

            <p class="text-sm opacity-80">

                Logged in as

            </p>

            <h3 class="text-xl font-bold mt-1">

                {{ auth()->user()->name }}

            </h3>

        </div>

        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

           {{ request()->routeIs('profile.*')
                ? 'bg-white text-slate-900 shadow-lg'
                : 'text-slate-500 hover:bg-white/70 hover:text-slate-900' }}">

            <i data-lucide="user-cog" class="w-5 h-5"></i>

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

                <i data-lucide="log-out" class="w-5 h-5"></i>

                <span class="font-semibold">

                    Logout

                </span>

            </button>

        </form>

    </div>

</aside>
