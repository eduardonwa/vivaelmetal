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
        <img src="{{ asset('imgs/fire-footer.gif') }}" alt="" width="468">
        <span id="fireplace-status">🔥 OFF</span>
    </button>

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
