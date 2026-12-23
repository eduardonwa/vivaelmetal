// Edit this list to change the emojis offered by the guestbook.
const guestbookEmojis = [
    '😀', '😂', '😅', '😎', '🤔', '😡', '😭',
    '🤘', '🤟', '👍', '👎', '👊', '💀', '☠️',
    '🔥', '🍺', '🎸', '🤯', '🖤', '❤️', '👹', '😈',
];

function initializeGuestbookEmojis() {
    const disclosure = document.querySelector('[data-guestbook-emojis]');

    if (!disclosure || disclosure.dataset.initialized === 'true') return;

    const textarea = disclosure.closest('form')?.querySelector('#guestbook-message');
    const container = disclosure.querySelector('[data-emoji-picker]');
    const status = disclosure.querySelector('[data-emoji-status]');

    if (!textarea || !container || !status) return;

    const locale = document.documentElement.lang === 'es' ? 'es' : 'en';

    for (const emoji of guestbookEmojis) {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = emoji;

        button.addEventListener('click', () => {
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const newLength = textarea.value.length - (end - start) + emoji.length;

            if (textarea.maxLength >= 0 && newLength > textarea.maxLength) {
                status.textContent = locale === 'es'
                    ? 'El mensaje alcanzó su límite de caracteres.'
                    : 'The message has reached its character limit.';
                return;
            }

            // Insert without closing the picker or moving focus away from it.
            textarea.setRangeText(emoji, start, end, 'end');
            textarea.dispatchEvent(new Event('input', { bubbles: true }));
            status.textContent = '';
        });

        container.append(button);
    }

    disclosure.dataset.initialized = 'true';
    disclosure.hidden = false;
}

initializeGuestbookEmojis();
document.addEventListener('site:navigated', initializeGuestbookEmojis);
