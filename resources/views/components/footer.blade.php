<footer>
    <button
        type="button"
        id="fireplace-toggle"
        class="fireplace-toggle"
        aria-label="Fireplace sound"
        aria-pressed="false"
        title="Turn fireplace sound on"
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