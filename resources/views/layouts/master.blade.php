<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Arunika - Find Your Dream Home')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/images/logos/arunika-home.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="{{ asset('css/output.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('after-styles')
    @livewireStyles
</head>
<body>
    @yield('content')

    <script src="{{ asset('js/navbar-dropdown.js') }}"></script>
    @stack('after-scripts')
    @livewireScripts
</body>
</html>