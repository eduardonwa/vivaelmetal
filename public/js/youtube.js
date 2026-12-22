document.addEventListener('click', (event) => {
    const placeholder = event.target.closest('[data-youtube]');

    if (!placeholder) return;

    if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
        return;
    }

    event.preventDefault();

    const id = placeholder.dataset.youtube;

    const iframe = document.createElement('iframe');

    iframe.src = `https://www.youtube.com/embed/${id}?autoplay=1`;
    iframe.className = 'youtube-embed';
    iframe.title = document.documentElement.lang === 'en' ? 'YouTube video' : 'Video de YouTube';
    iframe.allow = 'autoplay; encrypted-media; picture-in-picture';
    iframe.allowFullscreen = true;
    iframe.referrerPolicy = 'strict-origin-when-cross-origin';

    placeholder.replaceWith(iframe);
    iframe.focus();
});
