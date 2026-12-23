<header class="banner-container">
    <div class="language-switch">
        <a href="{{ $englishUrl }}" class="{{ $locale === 'en' ? 'active' : '' }}"
            lang="en" data-locale="en" data-navigate
        >
            EN
        </a> |
        
        <a href="{{ $spanishUrl }}" class="{{ $locale === 'es' ? 'active' : '' }}"
            lang="es" data-locale="es" data-navigate
        >
            ES
        </a>
    </div>

    <a href="{{ route($locale === 'en' ? 'en.home' : 'home') }}" data-navigate>
        <img src="{{ asset('imgs/vivaelmetal-banner.png') }}"
            width="468" alt="Viva el metal"
        >
    </a>

    <nav>
        <ul>
            <li><a href="{{ route($locale === 'en' ? 'en.home' : 'home') }}" data-navigate>{{ $locale === 'en' ? 'Home' : 'Inicio' }}</a></li>
            <li><a href="{{ route($locale === 'en' ? 'en.guestbook.index' : 'guestbook.index') }}" data-navigate>{{ $locale === 'en' ? 'Guestbook' : 'Libro de visitas' }}</a></li>
        </ul>
    </nav>
</header>
