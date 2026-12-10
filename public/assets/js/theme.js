/**
 * Morad MIS — shared theme controller.
 * Keeps the `dark` class on <html> in sync with localStorage and OS preference.
 */
(function () {
    const STORAGE_KEY = 'theme';

    function getPreferredTheme() {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (saved === 'dark' || saved === 'light') return saved;
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }

    // Apply on load (before paint, if called in <head>)
    applyTheme(getPreferredTheme());

    // Expose a toggle helper for any page
    window.MoradTheme = {
        toggle() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem(STORAGE_KEY, isDark ? 'dark' : 'light');
        },
        set(theme) {
            localStorage.setItem(STORAGE_KEY, theme);
            applyTheme(theme);
        },
        current() {
            return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        },
    };

    // Respond to OS-level changes if user has no explicit preference
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        if (!localStorage.getItem(STORAGE_KEY)) {
            applyTheme(e.matches ? 'dark' : 'light');
        }
    });
})();
