@props(['locale' => 'es'])

<footer>
    <button
        type="button"
        id="fireplace-toggle"
        class="fireplace-toggle"
        aria-label="{{ $locale === 'en' ? 'Fireplace sound' : 'Sonido de chimenea' }}"
        aria-pressed="false"
        title="{{ $locale === 'en' ? 'Turn fireplace sound on' : 'Encender sonido de chimenea' }}"
    >
        <span id="fireplace-status">{{ $locale === 'en' ? 'Sound: OFF' : 'Sonido: OFF' }}</span>
    </button>

    <button
        type="button"
        id="ascii-fire-toggle"
        class="fireplace-toggle"
        aria-label="{{ $locale === 'en' ? 'ASCII fire' : 'Fuego ASCII' }}"
        aria-pressed="true"
        hidden
    >ASCII: ON</button>

    <audio
        id="fireplace-audio"
        src="{{ asset('audio/fire-loop.mp3') }}"
        preload="none"
        loop
    ></audio>
</footer>

@once
    @push('scripts')
        <script src="{{ asset('js/fireplace.js') }}" defer></script>
    @endpush
@endonce
