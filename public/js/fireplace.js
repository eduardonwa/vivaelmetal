const audio = document.getElementById('fireplace-audio');
const toggle = document.getElementById('fireplace-toggle');
const fireplaceStatus = document.getElementById('fireplace-status');

audio.volume = 0.35;

function updateFireplaceState() {
    const english = document.documentElement.lang === 'en';
    const playing = !audio.paused;

    toggle.setAttribute('aria-pressed', String(playing));
    toggle.setAttribute('aria-label', english ? 'Fireplace sound' : 'Sonido de chimenea');

    toggle.title = english
        ? (playing ? 'Turn fireplace sound off' : 'Turn fireplace sound on')
        : (playing ? 'Apagar sonido de chimenea' : 'Encender sonido de chimenea');

    fireplaceStatus.textContent = `${english ? 'Sound' : 'Sonido'}: ${playing ? 'ON' : 'OFF'}`;
}

toggle.addEventListener('click', async () => {
    if (audio.paused) {
        try {
            await audio.play();
        } catch {
            // Playback may be blocked by the browser.
        }
    } else {
        audio.pause();
    }

    updateFireplaceState();
});

document.addEventListener('site:navigated', updateFireplaceState);
audio.addEventListener('play', updateFireplaceState);
audio.addEventListener('pause', updateFireplaceState);

updateFireplaceState();
