<header class="sticky top-0 z-40">

    <div class="px-6 pt-6">

        <div class="bg-transparent backdrop-blur-2xl
                    rounded-[28px]
                    px-6 py-5
                    shadow-xl shadow-slate-200/40">

            <div class="flex items-center justify-between">

                {{-- Left --}}
                <div>

                    <p class="text-sm text-slate-500 font-medium">

                        Welcome Back

                    </p>

                    <h1 class="text-3xl font-extrabold text-slate-900 mt-1">

                        {{ $title ?? 'Admin Dashboard' }}

                    </h1>

                </div>

                    {{-- Right --}}
                    <div class="flex items-center gap-4">

                    {{-- Search --}}
                    @if(

                        request()->routeIs('admin.products.*') ||

                        request()->routeIs('admin.orders.*') ||

                        request()->routeIs('admin.users.*') ||

                        request()->routeIs('admin.categories.*')

                    )

                    <div class="hidden lg:flex items-center gap-3
                                px-4 py-3 rounded-2xl
                                bg-transparent
                                w-80">

                        <i data-lucide="search"
                        class="w-5 h-5 text-slate-400">

                        </i>

                        <input type="text"
                            id="adminSearch"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="{{ request()->routeIs('admin.products.*')
                            ? 'Search products...'
                            : 'Search data...' }}"
                            class="w-full bg-transparent border-none focus:ring-0 text-sm">

                    </div>

                    @endif

                    {{-- Notification --}}
                    <div class="relative">

                        <button id="notificationButton"
                                class="relative w-14 h-14 rounded-2xl
                                       bg-transparent
                                       flex items-center justify-center
                                       hover:bg-blue-600 hover:text-white
                                       transition-all duration-300">

                            <i data-lucide="bell"
                               class="w-5 h-5"></i>

                            @php
                                $unreadCount = \App\Models\Notification::where(
                                    'user_id',
                                    auth()->id()
                                )
                                ->where(
                                    'is_read',
                                    false
                                )
                                ->count();
                            @endphp

                            @if($unreadCount > 0)

                                <span class="absolute top-2 right-2 min-w-[20px] h-5 px-1 rounded-full bg-red-500 text-white text-xs flex items-center justify-center">

                                    {{ $unreadCount }}

                                </span>

                            @endif

                        </button>

                        {{-- Dropdown --}}
                        <div id="notificationDropdown"
                             class="hidden absolute right-0 mt-4 w-96 bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden z-50">

                            <div class="p-5 border-b border-slate-100">

                                <h2 class="font-bold text-slate-900 text-lg">

                                    Notifications

                                </h2>

                            </div>

                            <div class="max-h-[400px] overflow-y-auto">

                                @php
                                    $notifications = \App\Models\Notification::where(
                                        'user_id',
                                        auth()->id()
                                    )
                                    ->latest()
                                    ->take(5)
                                    ->get();
                                @endphp

                                @forelse($notifications as $notification)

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
                    <div class="flex items-center gap-3 px-4 py-2 rounded-2xl bg-transparent">
                        @if(auth()->user()->avatar)

                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                 class="w-12 h-12 rounded-2xl object-cover">

                        @else
                            <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-bold text-lg">

                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                            </div>
                        @endif
                        <div class="hidden md:block">

                            <h3 class="font-bold text-slate-900 leading-none">

                                {{ auth()->user()->name }}

                            </h3>

                            <p class="text-sm text-slate-500 mt-1">

                                Administrator

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</header>
<script>

    const notificationButton =
        document.getElementById('notificationButton');

    const notificationDropdown =
        document.getElementById('notificationDropdown');

    notificationButton?.addEventListener('click', () => {

        notificationDropdown.classList.toggle('hidden');

        fetch('/admin/notifications/read', {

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
            !notificationButton.contains(e.target) &&
            !notificationDropdown.contains(e.target)
        ) {

            notificationDropdown.classList.add('hidden');

        }

    });

    const adminSearch =
        document.getElementById('adminSearch');

    let searchTimer;

    adminSearch?.addEventListener('input', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {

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

</script>
