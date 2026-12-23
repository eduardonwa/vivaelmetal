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
    <x-header :locale="$locale" :spanish-url="$spanishUrl" :english-url="$englishUrl" />

    <main>
        @yield('content')
    </main>

    <x-footer :locale="$locale" />

    <script src="{{ asset('js/navigation.js') }}" defer></script>
    <script src="{{ asset('js/youtube.js') }}" defer></script>

    {{-- Keep the public site usable without a Vite build; only optional enhancements need it. --}}
    @if (is_file(public_path('hot')) || is_file(public_path('build/manifest.json')))
        @vite('resources/js/app.js')
    @endif

    @stack('scripts')
</body>
</html>
