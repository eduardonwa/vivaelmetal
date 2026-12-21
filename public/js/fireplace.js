const audio = document.getElementById('fireplace-audio');
const toggle = document.getElementById('fireplace-toggle');
const status = document.getElementById('fireplace-status');

audio.volume = 0.35;

toggle.addEventListener('click', async () => {
    if (audio.paused) {
        try {
            await audio.play();

            toggle.setAttribute('aria-pressed', 'true');
            toggle.title = 'Turn fireplace sound off';
            status.textContent = '🔥 ON';
        } catch {
            toggle.setAttribute('aria-pressed', 'false');
        }
    } else {
        audio.pause();

        toggle.setAttribute('aria-pressed', 'false');
        toggle.title = 'Turn fireplace sound on';
        status.textContent = '🔥 OFF';
    }
});