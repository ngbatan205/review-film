(function () {
    'use strict';
    if (typeof tinymce === 'undefined' || !document.getElementById('content')) {
        return;
    }

    function isDark() {
        return document.documentElement.getAttribute('data-bs-theme') === 'dark';
    }

    function start() {
        tinymce.init({
            selector: '#content',
            license_key: 'gpl',
            promotion: false,
            branding: false,
            menubar: false,
            height: 300,
            plugins: 'lists link autolink',
            toolbar: 'undo redo | bold italic underline | bullist numlist blockquote | link',
            valid_elements: 'p,br,strong/b,em/i,u,ul,ol,li,blockquote,a[href|rel]',
            link_default_protocol: 'https',
            link_title: false,
            link_target_list: false,
            iframe_aria_text: 'Your review',
            skin: isDark() ? 'oxide-dark' : 'oxide',
            content_css: isDark() ? 'dark' : 'default',
            setup: function (editor) {
                editor.on('change input', function () { editor.save(); });
            }
        });
    }

    start();

    document.addEventListener('themechange', function () {
        var editor = tinymce.get('content');
        if (editor) {
            editor.save();
            editor.remove();
        }
        start();
    });
})();
