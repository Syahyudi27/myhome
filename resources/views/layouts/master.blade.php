<!doctype html>
<html lang="id">
<head>
    <title>@yield('title')</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Arunika - Find Your Dream Home</title>
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
     <link rel="icon" type="image/png" href="{{ asset('assets/images/logos/arunika-home.png') }}">
    <link href="{{ asset('css/output.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    @stack('after-styles')
   
</head>
<body>


    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
    @yield('content')
    <script src="{{ asset('js/navbar-dropdown.js') }}"></script>
    @stack('after-scripts')
</body>