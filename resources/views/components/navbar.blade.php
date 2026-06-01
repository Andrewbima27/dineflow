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