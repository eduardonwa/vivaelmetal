async function navigate(url, push = true) {
    try {
        const response = await fetch(url);

        if (!response.ok || response.redirected) {
            throw new Error('Navigation failed');
        }

        const html = await response.text();
        const page = new DOMParser().parseFromString(html, 'text/html');
        const main = page.querySelector('main');

        if (!main) {
            throw new Error('Main not found');
        }

        document.querySelector('main').replaceWith(main);
        document.title = page.title;

        if (push) {
            history.pushState({}, '', url);
        }

        window.scrollTo(0, 0);
    } catch {
        window.location.href = url;
    }
}

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[data-navigate]');

    if (!link || event.ctrlKey || event.metaKey ||
        event.shiftKey || event.altKey) return;

    if (link.origin !== location.origin) return;

    event.preventDefault();

    navigate(link.href);
});

window.addEventListener('popstate', () => {
    navigate(location.href, false);
});