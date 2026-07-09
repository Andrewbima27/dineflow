<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-100 via-white to-blue-50 relative min-h-screen overflow-x-hidden">

<div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-400/20 blur-3xl rounded-full -z-10 pointer-events-none"></div>

<div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-cyan-300/20 blur-3xl rounded-full -z-10 pointer-events-none"></div>
    <div class="flex min-h-screen relative z-10">

        {{-- Sidebar --}}
        <x-admin.sidebar />

        {{-- Content --}}
        <div class="flex-1 ml-72">

            {{-- Topbar --}}
            <x-admin.topbar />

            <main class="p-6">
                @yield('content')
            </main>

        </div>

    </div>

    @if(session('success'))

    <script>

        document.addEventListener('DOMContentLoaded', () => {

            Swal.fire({

                icon: 'success',

                title: 'DineFlow',

                text: '{{ session('success') }}',

                background: '#fff',

                confirmButtonColor: '#2563eb',

                timer: 2200,

                showConfirmButton: false,

            });

        });

    </script>

    @endif
@stack('scripts')
</body>
</html>
