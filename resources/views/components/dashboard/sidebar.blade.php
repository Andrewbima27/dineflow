<aside class="w-72 bg-gradient-to-b from-slate-950 to-slate-900 text-white min-h-screen p-6 border-r border-slate-800">

    {{-- Logo --}}
    <div class="mb-10">

        <a href="/dashboard"
           class="text-3xl font-bold text-blue-400 drop-shadow-[0_0_12px_rgba(96,165,250,0.5)]">
            DineFlow
        </a>

    </div>

    {{-- Navigation --}}
    <nav class="space-y-2">

        <a href="/dashboard"
        class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300
        {{ request()->is('dashboard') ? 'bg-blue-500/20 text-blue-300 shadow-lg shadow-blue-500/10' : 'hover:bg-slate-800/80 text-slate-300 hover:text-white' }}">

            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>

            Dashboard

        </a>

        <a href="/dashboard/products"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300
        {{ request()->is('dashboard/products*') ? 'bg-blue-500/20 text-blue-300 shadow-lg shadow-blue-500/10' : 'hover:bg-slate-800/80 text-slate-300 hover:text-white' }}">
           <i data-lucide="package" class="w-5 h-5"></i>

            Products

        </a>

        <a href="#"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-800 transition">

           <i data-lucide="shopping-cart" class="w-5 h-5"></i>
            Orders

        </a>

        <a href="#"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-800 transition">

            <i data-lucide="users" class="w-5 h-5"></i>
            Customers

        </a>

    </nav>

</aside>