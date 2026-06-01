<header class="bg-white/70 backdrop-blur-2xl border-b border-white/20 px-6 py-4 sticky top-0 z-50">

    <div class="flex items-center justify-between">

        {{-- Search --}}
        <div>

            <input type="text"
                placeholder="Search..."
                class="w-80 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>

        {{-- User --}}
        <div class="flex items-center gap-4">

            <span class="text-gray-600">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="px-4 py-2 rounded-xl bg-red-500 text-white hover:bg-red-600 transition">
                    Logout
                </button>
            </form>

        </div>

    </div>

</header>