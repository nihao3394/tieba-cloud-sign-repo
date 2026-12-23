/**
 * 明暗主题切换
 */
(function () {
    function current() {
        return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function apply(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        try {
            localStorage.setItem('tc_theme', theme);
        } catch (e) {
        }
        var label = document.getElementById('theme-toggle-text');
        if (label) {
            label.textContent = theme === 'dark' ? '亮色' : '暗色';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var btn = document.getElementById('theme-toggle');
        var label = document.getElementById('theme-toggle-text');
        if (label) {
            label.textContent = current() === 'dark' ? '亮色' : '暗色';
        }
        if (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                apply(current() === 'dark' ? 'light' : 'dark');
            });
        }
    });
})();
