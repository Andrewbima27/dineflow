<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-100 via-white to-blue-50 relative min-h-screen overflow-x-hidden antialiased">

<div class="absolute top-0 right-0 w-[250px] h-[250px] md:w-[500px] md:h-[500px] bg-blue-400/20 blur-3xl rounded-full -z-10 pointer-events-none"></div>

<div class="absolute bottom-0 left-0 w-[220px] h-[220px] md:w-[400px] md:h-[400px] bg-cyan-300/20 blur-3xl rounded-full -z-10 pointer-events-none"></div>
    <div class="flex min-h-screen relative z-10">

        {{-- Sidebar --}}
        <x-seller.sidebar />
        <div
            id="sidebar-overlay"
            class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden lg:hidden z-40">
        </div>

        {{-- Content --}}
        <div class="flex-1 lg:ml-72 min-w-0">

            {{-- Topbar --}}
            <x-seller.topbar />

            <main class="p-4 md:p-6">
                @yield('content')
            </main>

        </div>

    </div>

    @if(session('success'))

    <script>

        Swal.fire({

            icon: 'success',

            title: 'Success',

            text: '{{ session('success') }}',

            background: '#fff',

            confirmButtonColor: '#2563eb',

        });

    </script>

    @endif
@stack('scripts')
</body>
</html>
