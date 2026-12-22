<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    
    <title>@yield('title', 'Viva el metal')</title>

    @stack('styles')
</head>
<body>
    <header class="banner-container">
        <a href="{{ route('home') }}" data-navigate>
            <img
                src="{{ asset('imgs/vivaelmetal-banner.png') }}"
                width="468"
                alt="Viva el metal"
            >
        </a>

        <nav>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <x-footer />
    
    <script src="{{ asset('js/navigation.js') }}" defer></script>
    <script src="{{ asset('js/youtube.js') }}" defer></script>
    
    @stack('scripts')
</body>
</html>