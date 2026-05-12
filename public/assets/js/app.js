(function () {
    'use strict';

    // ----------------------------------------------------------------
    // Dark Mode
    // ----------------------------------------------------------------
    var DARK_KEY = 'darkMode';

    function applyDarkMode(isDark) {
        if (isDark) {
            document.documentElement.classList.add('dark');
            localStorage.setItem(DARK_KEY, 'true');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem(DARK_KEY, 'false');
        }
        updateDarkModeUI(isDark);
    }

    function updateDarkModeUI(isDark) {
        // Update all sun/moon icons
        document.querySelectorAll('.icon-sun').forEach(function (el) {
            el.classList.toggle('hidden', !isDark);
        });
        document.querySelectorAll('.icon-moon').forEach(function (el) {
            el.classList.toggle('hidden', isDark);
        });
        // Update label text on profile page
        var label = document.getElementById('darkModeLabel');
        if (label) {
            label.textContent = isDark ? label.dataset.lightText : label.dataset.darkText;
        }
    }

    // Sync icons on load (dark class was already applied by inline <head> script)
    var currentlyDark = document.documentElement.classList.contains('dark');
    updateDarkModeUI(currentlyDark);

    // Bind all dark mode toggle buttons
    document.querySelectorAll('[data-dark-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var nowDark = document.documentElement.classList.contains('dark');
            applyDarkMode(!nowDark);
        });
    });

    // ----------------------------------------------------------------
    // Mobile Menu
    // ----------------------------------------------------------------
    var mobileBtn  = document.getElementById('mobileMenuBtn');
    var mobileMenu = document.getElementById('mobileMenu');

    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', function () {
            var isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', !isHidden);
            mobileBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        });
    }

    // ----------------------------------------------------------------
    // User Dropdown
    // ----------------------------------------------------------------
    var userBtn  = document.getElementById('userMenuBtn');
    var userMenu = document.getElementById('userMenu');

    if (userBtn && userMenu) {
        userBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            userMenu.classList.toggle('hidden');
        });

        // Close when clicking outside
        document.addEventListener('click', function () {
            if (userMenu) userMenu.classList.add('hidden');
        });

        // Prevent closing when clicking inside menu
        userMenu.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    // ----------------------------------------------------------------
    // Password Show / Hide Toggle
    // ----------------------------------------------------------------
    window.togglePassword = function (inputId, btn) {
        var input = document.getElementById(inputId);
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            if (btn) btn.setAttribute('aria-label', 'Hide password');
        } else {
            input.type = 'password';
            if (btn) btn.setAttribute('aria-label', 'Show password');
        }
    };

    // ----------------------------------------------------------------
    // Alert Auto-dismiss (after 6 seconds)
    // ----------------------------------------------------------------
    var alert = document.querySelector('[role="alert"]');
    if (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-8px)';
            setTimeout(function () {
                if (alert.parentNode) alert.parentNode.removeChild(alert);
            }, 400);
        }, 6000);
    }

    // ----------------------------------------------------------------
    // Active nav link highlight
    // ----------------------------------------------------------------
    var currentPath = window.location.pathname.replace(/\/$/, '');
    document.querySelectorAll('[data-nav-path]').forEach(function (el) {
        var path = el.dataset.navPath.replace(/\/$/, '');
        if (currentPath === path || currentPath.startsWith(path + '/')) {
            el.classList.add('nav-active');
        }
    });

})();
