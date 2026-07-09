<header class="sticky top-0 z-40">

    <div class="px-4 md:px-6 pt-4 md:pt-6">

        <div class="bg-transparent backdrop-blur-2xl
                rounded-3xl lg:rounded-[28px]
                    px-4 md:px-6 py-4 md:py-5
                    shadow-xl shadow-slate-200/40">

            <div class="flex items-center justify-between gap-4 md:gap-6">
                <button
                    id="sidebar-toggle"
                    class="lg:hidden w-11 h-11 rounded-2xl
                        bg-transparent
                        flex items-center justify-center
                        shrink-0">

                    <i data-lucide="menu" class="w-5 h-5"></i>

                </button>
                {{-- Left --}}
                <div class="flex-1 min-w-0">

                    <p class="hidden sm:block text-sm text-slate-500 font-medium">

                        Seller Dashboard

                    </p>

                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-slate-900 mt-1 truncate">

                        {{ $title ?? 'Seller Panel' }}

                    </h1>

                </div>
                <div class="flex items-center gap-2 md:gap-4 shrink-0">
                    {{-- Search --}}
                    @if(

                        request()->routeIs('seller.products.*') ||

                        request()->routeIs('seller.orders.*')

                    )

                    <div class="hidden lg:flex items-center gap-3
                                px-4 py-3 rounded-2xl
                                bg-transparent
                                w-80">

                        <i data-lucide="search"
                        class="w-5 h-5 text-slate-400">

                        </i>

                        <input type="text"
                            id="sellerSearch"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="{{ request()->routeIs('seller.products.*')
                                    ? 'Search products...'
                                    : 'Search orders...' }}"
                            class="w-full bg-transparent border-none
                                    focus:ring-0 text-sm">

                    </div>

                    @endif

                    {{-- Notification --}}
                    <div class="relative notification-wrapper">

                        <button id="sellerNotificationButton"
                                class="relative w-11 h-11 md:w-14 md:h-14 rounded-2xl
                                    bg-transparent
                                    flex items-center justify-center
                                    hover:scale-105
                                    transition-all duration-300">

                            <i data-lucide="bell"
                            class="w-5 h-5"></i>

                            @php

                                $sellerNotifications =
                                    \App\Models\Notification::where(
                                        'user_id',
                                        auth()->id()
                                    )
                                    ->latest()
                                    ->take(5)
                                    ->get();

                                $sellerUnread =
                                    \App\Models\Notification::where(
                                        'user_id',
                                        auth()->id()
                                    )
                                    ->where(
                                        'is_read',
                                        false
                                    )
                                    ->count();

                            @endphp

                            @if($sellerUnread > 0)

                                <span class="absolute top-2 right-2 min-w-[20px]
                                            h-5 px-1 rounded-full bg-red-500
                                            text-white text-xs flex items-center justify-center">

                                    {{ $sellerUnread }}

                                </span>

                            @endif

                        </button>

                        {{-- Dropdown --}}
                        <div id="sellerNotificationDropdown"
                            class="hidden
                            fixed lg:absolute
                            top-[90px] lg:top-auto
                            left-4 lg:left-auto
                            right-4 lg:right-0
                            mt-0 lg:mt-3
                            bg-white rounded-3xl shadow-2xl
                            border border-slate-100
                            overflow-hidden z-50">

                            <div class="p-5 border-b border-slate-100">

                                <h2 class="font-bold text-slate-900 text-lg">

                                    Notifications

                                </h2>

                            </div>

                            <div class="max-h-[55vh] overflow-y-auto">

                                @forelse($sellerNotifications as $notification)

                                    <div class="p-5 border-b border-slate-100 hover:bg-slate-50 transition">

                                        <h3 class="font-semibold text-slate-900">

                                            {{ $notification->title }}

                                        </h3>

                                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">

                                            {{ $notification->message }}

                                        </p>

                                        <p class="text-xs text-slate-400 mt-3">

                                            {{ $notification->created_at->diffForHumans() }}

                                        </p>

                                    </div>

                                @empty

                                    <div class="p-10 text-center text-slate-500">

                                        No notifications.

                                    </div>

                                @endforelse

                            </div>

                        </div>

                    </div>

                    {{-- Profile --}}
                    <div class="flex items-center gap-3 px-3 md:px-4 py-2 rounded-2xl bg-transparent">
                        @if(auth()->user()->avatar)

                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                 class="w-10 h-10 md:w-12 md:h-12 rounded-2xl object-cover">

                        @else
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-bold text-lg">

                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                            </div>
                        @endif
                        <div class="hidden md:block">

                            <h3 class="font-bold text-slate-900 leading-none">

                                {{ auth()->user()->name }}

                            </h3>

                            <p class="text-sm text-slate-500 mt-1">

                                Seller

                            </p>

                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>

</header>

<script>

const sellerSearch =
    document.getElementById('sellerSearch');

let sellerSearchTimer;

sellerSearch?.addEventListener('input', function () {

    clearTimeout(sellerSearchTimer);

    sellerSearchTimer = setTimeout(() => {

        const search =
            this.value;

        const url =
            new URL(window.location.href);

        if (search.length > 0) {

            url.searchParams.set(
                'search',
                search
            );

        } else {

            url.searchParams.delete(
                'search'
            );

        }

        window.location.href =
            url.toString();

    }, 500);

});

    const sellerNotificationButton =
        document.getElementById('sellerNotificationButton');

    const sellerNotificationDropdown =
        document.getElementById('sellerNotificationDropdown');

        sellerNotificationButton?.addEventListener('click', () => {

            sellerNotificationDropdown.classList.toggle('hidden');

            fetch('/seller/notifications/read', {

                method: 'POST',

                headers: {

                    'X-CSRF-TOKEN':
                        '{{ csrf_token() }}',

                    'Content-Type':
                        'application/json'
                }
            });

        });

    document.addEventListener('click', (e) => {

        if (
            !sellerNotificationButton.contains(e.target) &&
            !sellerNotificationDropdown.contains(e.target)
        ) {

            sellerNotificationDropdown.classList.add('hidden');

        }

    });


    const sidebar =
    document.getElementById('seller-sidebar');

    const overlay =
    document.getElementById('sidebar-overlay');

    const sidebarToggle =
    document.getElementById('sidebar-toggle');

    sidebarToggle?.addEventListener('click', () => {

        sidebar.classList.remove('-translate-x-full');

        overlay.classList.remove('hidden');

    });

    overlay?.addEventListener('click', () => {

        sidebar.classList.add('-translate-x-full');

        overlay.classList.add('hidden');

    });

</script>
