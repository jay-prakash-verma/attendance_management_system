(function () {
    const storageKey = 'attendance-theme';
    const root = document.documentElement;
    let theme = 'dark';

    try {
        const savedTheme = window.localStorage.getItem(storageKey);
        if (savedTheme === 'light' || savedTheme === 'dark') {
            theme = savedTheme;
        }
    } catch (error) {
        console.warn('Unable to read the saved theme preference; using dark theme.', error);
    }

    root.dataset.theme = theme;

    function initializeToggle() {
        const toggle = document.querySelector('[data-theme-toggle]');
        if (!toggle) {
            console.error('Theme toggle control is missing from this page.');
            return;
        }

        function updateToggle() {
            const nextTheme = theme === 'dark' ? 'light' : 'dark';
            toggle.textContent = nextTheme === 'dark' ? 'Dark theme' : 'Light theme';
            toggle.setAttribute('aria-label', 'Switch to ' + nextTheme + ' theme');
            toggle.setAttribute('aria-pressed', String(theme === 'dark'));
        }

        toggle.addEventListener('click', function () {
            theme = theme === 'dark' ? 'light' : 'dark';
            root.dataset.theme = theme;
            updateToggle();

            try {
                window.localStorage.setItem(storageKey, theme);
            } catch (error) {
                console.error('Unable to save the theme preference.', error);
            }
        });

        updateToggle();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeToggle, {once: true});
    } else {
        initializeToggle();
    }
}());
