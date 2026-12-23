// Storage key for the user's language preference.
const languageStorageKey = 'vivaelmetal.locale';

// Load and replace page content without a full page reload.
async function navigate(url, push = true) {
    try {
        const response = await fetch(url);

        if (!response.ok || response.redirected) {
            throw new Error('Navigation failed');
        }

        // Parse the requested page.
        const html = await response.text();
        const page = new DOMParser().parseFromString(html, 'text/html');
        const main = page.querySelector('main');
        const header = page.querySelector('header.banner-container');

        if (!main || !header) {
            throw new Error('Page content not found');
        }

        // Replace the header and main content.
        document.querySelector('header.banner-container').replaceWith(header);
        document.querySelector('main').replaceWith(main);

        // Update the document language and page title.
        document.documentElement.lang = page.documentElement.lang;
        document.title = page.title;
        
        // Update the browser history.
        if (push) { history.pushState({}, '', url); }

        // Reset scroll position and notify other scripts.
        window.scrollTo(0, 0);
        document.dispatchEvent(new Event('site:navigated'));
    } catch {
        // Fall back to regular browser navigation.
        window.location.href = url;
    }
}

// Handle internal navigation and language switching.
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[data-navigate]');

    // Preserve standard browser shortcuts.
    if (!link || event.ctrlKey || event.metaKey ||
        event.shiftKey || event.altKey) return;

    // Ignore external links.
    if (link.origin !== location.origin) return;

    event.preventDefault();

    // Save the language preference when switching languages.
    const locale = link.dataset.locale;

    if (['es', 'en'].includes(locale)) {
        try {
            window.localStorage.setItem(languageStorageKey, locale);
        } catch {
            // Navigation still works if storage is unavailable.
        }
    }

    navigate(link.href);
});

// Handle the browser's back and forward buttons.
window.addEventListener('popstate', () => {
    navigate(location.href, false);
});

// Restore the saved language preference on the default home URL.
// Direct links to articles always keep their own language.
if (window.location.pathname === '/') {
    try {
        const locale = window.localStorage.getItem(languageStorageKey);
        const englishHome = document.querySelector(
            '.language-switch a[data-locale="en"]'
        )?.href;

        if (locale === 'en' && englishHome) {
            window.location.replace(englishHome);
        }
    } catch {
        // Keep the Spanish home page when storage is unavailable.
    }
}