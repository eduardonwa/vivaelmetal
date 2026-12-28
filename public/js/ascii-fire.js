(() => {
    const canvas = document.getElementById('ascii-fire');
    const button = document.getElementById('ascii-fire-toggle');
    const context = canvas?.getContext('2d');

    if (!context || !button) { return; }

    const characters = ' .,:;^~*xX$#@';
    const colors = [
        '#0e0d0d', '#4a1c15', '#652219', '#81291e', '#a23220',
        '#bb4024', '#d34e27', '#e55e28', '#f27532', '#ff8c3e',
        '#ffa64f', '#ffc16b', '#ffe19a',
    ];
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const fontSize = 10;
    const frameDelay = 80;
    let columns = 0;
    let rows = 0;
    let heat = new Float32Array(0);
    let nextHeat = new Float32Array(0);
    let enabled = !reducedMotion.matches;
    let animation = null;
    let lastFrame = 0;
    let phase = 0;

    function resize() {
        const width = canvas.clientWidth;
        const height = canvas.clientHeight;

        if (!width || !height) { return; }

        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.round(width * ratio);
        canvas.height = Math.round(height * ratio);
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        context.font = `${fontSize}px Consolas, "Liberation Mono", Menlo, Monaco, monospace`;
        context.textBaseline = 'top';

        columns = Math.max(1, Math.floor(width / context.measureText('M').width));
        rows = Math.max(2, Math.floor(height / fontSize));
        heat = new Float32Array(columns * rows);
        nextHeat = new Float32Array(heat.length);
    }

    function advance() {
        phase += 0.12;
        const base = (rows - 1) * columns;

        for (let x = 0; x < columns; x++) {
            const wave = Math.sin(x * 0.19 + phase) + Math.sin(x * 0.07 - phase * 0.7);
            nextHeat[base + x] = Math.max(0, Math.min(12, 9 + wave * 1.6 + Math.random() * 2));
        }

        for (let y = 0; y < rows - 1; y++) {
            const below = (y + 1) * columns;

            for (let x = 0; x < columns; x++) {
                const left = heat[below + Math.max(0, x - 1)];
                const center = heat[below + x];
                const right = heat[below + Math.min(columns - 1, x + 1)];
                nextHeat[y * columns + x] = Math.max(
                    0, (left + center * 2 + right) / 4 - Math.random() * 1.05
                );
            }
        }

        [heat, nextHeat] = [nextHeat, heat];
    }

    function draw() {
        const width = canvas.clientWidth;
        const height = canvas.clientHeight;

        context.clearRect(0, 0, width, height);

        if (!columns || !rows) { return; }

        const cellWidth = width / columns;
        const cellHeight = height / rows;

        for (let y = 0; y < rows; y++) {
            for (let x = 0; x < columns; x++) {
                const intensity = Math.min(12, Math.floor(heat[y * columns + x]));

                if (intensity === 0) { continue; }

                context.fillStyle = colors[intensity];
                context.fillText(characters[intensity], x * cellWidth, y * cellHeight);
            }
        }
    }

    function animate(timestamp) {
        animation = null;

        if (!enabled || document.hidden) { return; }

        if (timestamp - lastFrame >= frameDelay) {
            lastFrame = timestamp;
            advance();
            draw();
        }

        animation = window.requestAnimationFrame(animate);
    }

    function syncAnimation() {
        if (animation !== null) {
            window.cancelAnimationFrame(animation);
            animation = null;
        }

        if (enabled && !document.hidden) {
            lastFrame = 0;
            animation = window.requestAnimationFrame(animate);
        }
    }

    function updateButton() {
        const english = document.documentElement.lang === 'en';
        button.setAttribute('aria-label', english ? 'ASCII fire' : 'Fuego ASCII');
        button.setAttribute('aria-pressed', String(enabled));
        button.textContent = `ASCII: ${enabled ? 'ON' : 'OFF'}`;
        button.title = english
            ? (enabled ? 'Turn ASCII fire off' : 'Turn ASCII fire on')
            : (enabled ? 'Apagar fuego ASCII' : 'Encender fuego ASCII');
        canvas.hidden = !enabled;
        button.hidden = false;
    }

    function refreshCanvas() {
        if (!enabled) { return; }
        resize();
        for (let i = 0; i < rows; i++) { advance(); }
        draw();
    }

    function setEnabled(value) {
        enabled = value;
        updateButton();
        refreshCanvas();
        syncAnimation();
    }

    button.addEventListener('click', () => setEnabled(!enabled));
    reducedMotion.addEventListener('change', (event) => setEnabled(!event.matches));
    document.addEventListener('visibilitychange', syncAnimation);
    document.addEventListener('site:navigated', updateButton);
    window.addEventListener('resize', refreshCanvas);

    setEnabled(enabled);
})();
