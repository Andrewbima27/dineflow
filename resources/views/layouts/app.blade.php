<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'DineFlow' }}</title>

    <link rel="icon"
          type="image/png"
          href="{{ asset('images/df.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

    {{-- Navbar --}}
    <x-navbar />

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <x-footer />

    <script src="https://unpkg.com/lucide@latest"></script>

    <script>

        window.renderIcons = () => {

            if (window.lucide) {

                lucide.createIcons();

            }

        };

        document.addEventListener('DOMContentLoaded', () => {

            window.renderIcons();

        });

    </script>
@stack('scripts')
</body>
</html>
