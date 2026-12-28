<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/site.css') }}">

    <title>@yield('title', 'Viva el metal')</title>

    @stack('styles')
</head>
<body>
    <canvas id="ascii-fire" class="ascii-fire" aria-hidden="true"></canvas>

    <x-header :locale="$locale" :spanish-url="$spanishUrl" :english-url="$englishUrl" />

    <main>
        @yield('content')
    </main>

    <x-footer :locale="$locale" />

    <script src="{{ asset('js/navigation.js') }}" defer></script>
    <script src="{{ asset('js/youtube.js') }}" defer></script>
    <script src="{{ asset('js/guestbook.js') }}" defer></script>
    <script src="{{ asset('js/ascii-fire.js') }}" defer></script>

    @stack('scripts')
</body>
</html>
