@php
    use App\Models\Cart;
    use App\Models\Setting;

    $setting = Setting::first();
@endphp
<nav class="sticky top-0 z-50 bg-white/70 backdrop-blur-2xl border-b border-white/20">

    <div class="max-w-7xl mx-auto
            px-4 md:px-6
            py-2.5 md:py-4">

        <div class="flex items-center justify-between">

            {{-- Logo --}}
            <a href="/" class="flex items-center gap-2">

                <img src="{{ asset('images/df.png') }}"
                     alt="DineFlow"
                     class="w-9 h-9 md:w-12 md:h-12 object-contain">

                <span class="text-lg md:text-2xl
                             font-bold
                             text-blue-600">
                    {{ $setting?->marketplace_name ?? 'DineFlow' }}
                </span>

            </a>

            {{-- Navigation --}}
            <div class="hidden md:flex items-center gap-6">

                <a href="/" class="hover:text-blue-600 transition">
                    Home
                </a>

                <a href="#foods" class="nav-scroll hover:text-blue-600 transition">
                    Foods
                </a>

                <a href="#categories" class="nav-scroll hover:text-blue-600 transition">
                    Categories
                </a>

            </div>

            @auth
                @php
                    $user = auth()->user();

                    $cartCount = \App\Models\Cart::where('user_id', $user->id)
                        ->withCount('items')
                        ->first()
                        ?->items_count ?? 0;
                @endphp

                @role('buyer')

                    <div class="flex items-center gap-3">

                        {{-- Cart --}}
                        <a href="{{ route('cart.index') }}"
                            class="relative p-3 rounded-xl bg-white/70 border border-white/20 hover:bg-white transition-all duration-300 hover:scale-105">
                            <i data-lucide="shopping-bag"
                                class="w-5 h-5 text-slate-700"></i>

                            @if($cartCount > 0)

                                <span id="cart-count" class="absolute -top-1 -right-1 md:-top-2 md:-right-2 w-4 h-4 md:w-6 md:h-6 rounded-full bg-blue-600 text-white text-xs flex items-center justify-center font-bold">
                                    {{ $cartCount }}
                                </span>

                            @endif
                        </a>
                    </div>
                @endrole
            @endauth

            <button id="mobileMenuButton"
                    class="md:hidden
                           w-11 h-11
                           rounded-xl
                           bg-white/70 border border-white/20
                           flex items-center justify-center">

                <i data-lucide="menu"
                   class="w-5 h-5">
                </i>

            </button>

            {{-- Auth --}}
            <div class="hidden md:flex items-center gap-3">

                @auth
                    <div class="relative">

                        <button id="profileButton"
                            class="flex items-center gap-3 px-4 py-2 rounded-2xl bg-white/70 border border-white/20 hover:bg-white transition-all duration-300 hover:scale-105">

                            @if(auth()->user()->avatar)

                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                     class="w-12 h-12 rounded-2xl object-cover">

                            @else
                                <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">

                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                                </div>

                            @endif

                            <span class="font-semibold text-slate-700">

                                {{ auth()->user()->name }}

                            </span>

                        </button>

                        <div id="profileDropdown"
                             class="hidden absolute right-0 mt-3 w-52 rounded-3xl bg-white/90 backdrop-blur-2xl border border-white/20 shadow-2xl p-3">

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 transition">

                                Profile

                            </a>

                            @role('buyer')

                            <a href="{{ route('orders.index') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 transition">

                                My Orders

                            </a>

                            <a href="{{ route('wishlist.index') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 transition">

                                Wishlist

                            </a>

                            <a href="{{ route('notifications.index') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 transition">

                                Notifications

                            </a>

                            @endrole

                            <form method="POST"
                                  action="{{ route('logout') }}" class="confirm-action">

                                @csrf

                                <button type="submit"
                                    class="w-full text-left px-4 py-3 rounded-2xl hover:bg-red-50 hover:text-red-500 transition">

                                    Logout

                                </button>

                            </form>

                        </div>

                    </div>
                    @role('admin')
                        <a href="{{ route('admin.dashboard') }}"
                        class="px-4 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">
                            Dashboard
                        </a>
                    @endrole
                    @role('seller')
                        <a href="{{ route('seller.dashboard') }}"
                        class="px-4 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">
                            Dashboard
                        </a>
                    @endrole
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

    <div id="mobileMenu"
         class="hidden md:hidden
                border-t bg-transparent">

        <div class="p-4 space-y-1">

            <a href="/" class="block px-4 py-2.5 rounded-2xl
                      hover:bg-slate-100">Home</a>

            @guest

            <a href="/login"
               class="block px-4 py-2.5 rounded-2xl
                      border text-center">
                          Login
            </a>

            <a href="/register"
               class="block px-4 py-2.5 rounded-2xl
                      bg-blue-600 text-white text-center">
                          Register
            </a>

            @endguest

            @role('buyer')

            <a href="{{ route('orders.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 transition">

                My Orders

            </a>

            <a href="{{ route('wishlist.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 transition">

                Wishlist

            </a>

            <a href="{{ route('notifications.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 transition">

                Notifications

            </a>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 transition">

                Profile

            </a>

            <form method="POST"
                  action="{{ route('logout') }}" class="confirm-action">

                @csrf

                <button type="submit"
                    class="w-full text-left px-4 py-2.5 rounded-2xl hover:bg-red-50 hover:text-red-500 transition">

                    Logout

                </button>

            </form>

            @endrole

            @role('seller')

            <a href="{{ route('seller.dashboard') }}"
               class="block px-4 py-2.5 rounded-2xl
                      bg-blue-600 text-white text-center">
                          Seller Dashboard
            </a>

            @endrole

            @role('admin')

            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-2.5 rounded-2xl
                      bg-blue-600 text-white text-center">
                          Admin Dashboard
            </a>

            @endrole




        </div>

    </div>

</nav>

<script>

    const profileButton =
        document.getElementById('profileButton');

    const profileDropdown =
        document.getElementById('profileDropdown');

    profileButton?.addEventListener('click', () => {

        profileDropdown.classList.toggle('hidden');

    });

    const mobileMenuButton =
        document.getElementById('mobileMenuButton');

    const mobileMenu =
        document.getElementById('mobileMenu');

    mobileMenuButton?.addEventListener('click', () => {

        mobileMenu.classList.toggle('hidden');

    });

</script>
