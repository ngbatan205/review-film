(function () {
    'use strict';
    var KEY = 'film-review-theme';

    function stored() {
        try { return localStorage.getItem(KEY) || 'auto'; } catch (e) { return 'auto'; }
    }

    function resolve(choice) {
        if (choice === 'light' || choice === 'dark') {
            return choice;
        }
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function apply(choice) {
        document.documentElement.setAttribute('data-bs-theme', resolve(choice));
    }

    apply(stored());

    if (window.matchMedia) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
            if (stored() === 'auto') {
                apply('auto');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var select = document.getElementById('theme-select');
        if (!select) {
            return;
        }
        select.value = stored();
        select.addEventListener('change', function () {
            try { localStorage.setItem(KEY, select.value); } catch (e) {  }
            apply(select.value);
            document.dispatchEvent(new CustomEvent('themechange'));
        });
    });
})();
