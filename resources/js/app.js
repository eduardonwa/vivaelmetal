function initializeGuestbookEmojis() {
    const disclosure = document.querySelector('[data-guestbook-emojis]');

    if (!disclosure || disclosure.dataset.initialized === 'true') return;

    const form = disclosure.closest('form');
    const textarea = form?.querySelector('#guestbook-message');
    const container = disclosure.querySelector('[data-emoji-picker]');
    const status = disclosure.querySelector('[data-emoji-status]');

    if (!textarea || !container || !status) return;

    const locale = document.documentElement.lang === 'es' ? 'es' : 'en';
    let picker;
    let loading = false;

    disclosure.dataset.initialized = 'true';
    disclosure.hidden = false;

    // Load the picker and its data only when the visitor opens it.
    disclosure.addEventListener('toggle', async () => {
        if (!disclosure.open || picker || loading) return;

        loading = true;
        status.textContent = locale === 'es' ? 'Cargando emojis…' : 'Loading emojis…';

        try {
            const { createEmojiPicker } = await import('./guestbook-emoji-picker.js');

            // The guestbook may have been replaced by navigation while loading.
            if (!disclosure.isConnected) return;

            picker = createEmojiPicker(locale);
            picker.addEventListener('emoji-click', (event) => {
                const emoji = event.detail.unicode;

                if (typeof emoji !== 'string' || !emoji) return;

                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const newLength = textarea.value.length - (end - start) + emoji.length;

                if (textarea.maxLength >= 0 && newLength > textarea.maxLength) {
                    status.textContent = locale === 'es'
                        ? 'El mensaje alcanzó su límite de caracteres.'
                        : 'The message has reached its character limit.';
                    return;
                }

                textarea.setRangeText(emoji, start, end, 'end');
                textarea.dispatchEvent(new Event('input', { bubbles: true }));
                status.textContent = '';
                // Keep the picker open and focused for consecutive selections.
            });

            container.replaceChildren(picker);
            status.textContent = '';
        } catch {
            status.textContent = locale === 'es'
                ? 'No se pudo cargar el selector de emojis.'
                : 'Could not load the emoji picker.';
        } finally {
            loading = false;
        }
    });
}

initializeGuestbookEmojis();
document.addEventListener('site:navigated', initializeGuestbookEmojis);
