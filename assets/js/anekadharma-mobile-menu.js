(function () {
    'use strict';

    function isDesktopViewport() {
        return window.matchMedia
            && window.matchMedia('(min-width: 1200px)').matches;
    }

    function closeMenu(button, target) {
        document.body.classList.remove('menu-open');
        target.classList.remove('show');
        target.style.display = 'none';
        button.setAttribute('aria-expanded', 'false');
        button.setAttribute('aria-label', 'Buka menu navigasi');
    }

    function toggleMenu(button, target) {
        if (isDesktopViewport()) {
            return;
        }

        resetMenuLogoSize(button);

        var open = !document.body.classList.contains('menu-open');
        document.body.classList.toggle('menu-open', open);
        target.classList.toggle('show', open);
        target.style.display = open ? 'flex' : 'none';
        button.setAttribute('aria-expanded', open ? 'true' : 'false');
        button.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    }

    var menuLogoTimer = null;
    var menuLogoIdleDelay = 5000;

    function shrinkMenuLogo(button) {
        if (!isDesktopViewport()) {
            button.classList.add('mobile-menu-mini');
        }
    }

    function resetMenuLogoSize(button) {
        button.classList.remove('mobile-menu-mini');

        if (menuLogoTimer) {
            window.clearTimeout(menuLogoTimer);
        }

        if (!isDesktopViewport()) {
            menuLogoTimer = window.setTimeout(function () {
                shrinkMenuLogo(button);
            }, menuLogoIdleDelay);
        }
    }

    function initializeMobileMenu() {
        var button = document.querySelector('.dashboard-mobile-menu-toggle');
        var target = document.getElementById('navbarCollapse');
        if (!button || !target) {
            return;
        }

        if (isDesktopViewport()) {
            document.body.classList.remove('menu-open');
            target.classList.remove('show');
            target.style.display = '';
            button.setAttribute('aria-expanded', 'false');
        } else {
            closeMenu(button, target);
            resetMenuLogoSize(button);
        }

        button.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            toggleMenu(button, target);
        }, true);

        window.addEventListener('resize', function () {
            if (isDesktopViewport()) {
                if (menuLogoTimer) {
                    window.clearTimeout(menuLogoTimer);
                }
                button.classList.remove('mobile-menu-mini');
            } else {
                resetMenuLogoSize(button);
            }
        });

        Array.prototype.forEach.call(target.querySelectorAll('a.dropdown-item'), function (link) {
            link.addEventListener('click', function () {
                closeMenu(button, target);
            });
        });

        target.addEventListener('click', function (event) {
            var dropdownLink = event.target.closest('[data-toggle="dropdown"]');
            if (!dropdownLink) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();
            var parent = dropdownLink.parentElement;
            var menu = parent ? parent.querySelector('.dropdown-menu') : null;
            if (!menu) {
                return;
            }

            var open = !parent.classList.contains('show');
            parent.classList.toggle('show', open);
            menu.classList.toggle('show', open);
            dropdownLink.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeMobileMenu);
    } else {
        initializeMobileMenu();
    }
})();
