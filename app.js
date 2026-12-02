(function () {
    'use strict';

    document.addEventListener('submit', function (event) {
        var form = event.target;
        var message = form.getAttribute && form.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        var summary = document.getElementById('error-summary');
        if (summary) {
            summary.focus();
        }

        var select = document.getElementById('film-select');
        var preview = document.getElementById('film-preview');
        if (select && preview) {
            var img = document.getElementById('film-img');
            var cat = document.getElementById('film-cat');
            var desc = document.getElementById('film-desc');
            var update = function () {
                var option = select.options[select.selectedIndex];
                if (!option || !option.value) {
                    preview.hidden = true;
                    return;
                }
                preview.hidden = false;
                img.src = option.getAttribute('data-image');
                cat.textContent = '🎬 ' + (option.getAttribute('data-category') || 'No category');
                desc.textContent = option.getAttribute('data-desc');
            };
            select.addEventListener('change', update);
            update();
        }
    });
})();
