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
    <header class="banner-container">
        <a href="{{ route($locale === 'en' ? 'en.home' : 'home') }}" data-navigate>
            <img
                src="{{ asset('imgs/vivaelmetal-banner.png') }}"
                width="468"
                alt="Viva el metal"
            >
        </a>

        <nav>
            <ul>
                <li><a href="{{ route($locale === 'en' ? 'en.home' : 'home') }}" data-navigate>{{ $locale === 'en' ? 'Home' : 'Inicio' }}</a></li>
                <li><a href="#">{{ $locale === 'en' ? 'Contact' : 'Contacto' }}</a></li>
                <li class="language-switch">
                    <select id="site-language" aria-label="{{ $locale === 'en' ? 'Language' : 'Idioma' }}">
                        <option value="es" data-url="{{ $spanishUrl }}" lang="es" @selected($locale === 'es')>Español</option>
                        <option value="en" data-url="{{ $englishUrl }}" lang="en" @selected($locale === 'en')>English</option>
                    </select>
                    <noscript>
                        <a href="{{ $spanishUrl }}" lang="es">ES</a> |
                        <a href="{{ $englishUrl }}" lang="en">EN</a>
                    </noscript>
                </li>
            </ul>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <x-footer :locale="$locale" />

    <script src="{{ asset('js/navigation.js') }}" defer></script>
    <script src="{{ asset('js/youtube.js') }}" defer></script>

    @stack('scripts')
</body>
</html>
