(function () {
    'use strict';

    var form = document.querySelector('form');
    var email = form ? form.querySelector('input[name="email"]') : null;
    var password = form ? form.querySelector('input[name="password"]') : null;
    var blocked = document.body.getAttribute('data-login-blocked') === '1';
    var pageStarted = performance.now();
    var card = document.querySelector('.login-box-body');
    var trigger = document.getElementById('loginBrandTrigger');
    var trail = document.querySelector('.login-border-trail');

    function updateBorderTrail() {
        if (!card || !trail) return;

        var cardRect = card.getBoundingClientRect();
        var triggerRect = trigger ? trigger.getBoundingClientRect() : cardRect;
        var radius = parseFloat(window.getComputedStyle(card).borderTopLeftRadius) || 16;
        var width = Math.max(1, cardRect.width);
        var height = Math.max(1, cardRect.height);
        var r = Math.max(2, Math.min(radius, width / 2, height / 2));
        var startX = triggerRect.right - cardRect.left;
        startX = Math.max(r + 1, Math.min(width - r - 1, startX));

        trail.setAttribute('viewBox', '0 0 ' + width + ' ' + height);
        var d = [
            'M', startX, 0,
            'H', width - r,
            'A', r, r, 0, 0, 1, width, r,
            'V', height - r,
            'A', r, r, 0, 0, 1, width - r, height,
            'H', r,
            'A', r, r, 0, 0, 1, 0, height - r,
            'V', r,
            'A', r, r, 0, 0, 1, r, 0,
            'H', startX
        ].join(' ');

        Array.prototype.forEach.call(trail.querySelectorAll('path'), function (path) {
            path.setAttribute('d', d);
        });
    }

    updateBorderTrail();
    window.addEventListener('resize', updateBorderTrail, { passive: true });
    if ('ResizeObserver' in window && card) {
        new ResizeObserver(updateBorderTrail).observe(card);
    }

    var token = '';
    try {
        token = localStorage.getItem('anekadharma_login_device_token') || '';
    } catch (error) {}

    if (!/^[a-f0-9]{32,64}$/i.test(token)) {
        if (window.crypto && window.crypto.getRandomValues) {
            var bytes = new Uint8Array(16);
            window.crypto.getRandomValues(bytes);
            token = Array.prototype.map.call(bytes, function (byte) {
                return ('0' + byte.toString(16)).slice(-2);
            }).join('');
        } else {
            token = (Date.now().toString(16) + Math.random().toString(16).slice(2)).slice(0, 32);
        }
        try {
            localStorage.setItem('anekadharma_login_device_token', token);
        } catch (error) {}
    }

    var ua = navigator.userAgent || '';
    var os = 'Unknown';
    if (/Android/i.test(ua)) os = 'Android';
    else if (/iPhone|iPad|iPod/i.test(ua)) os = 'iOS';
    else if (/Windows/i.test(ua)) os = 'Windows';
    else if (/Mac OS X/i.test(ua)) os = 'macOS';
    else if (/Linux/i.test(ua)) os = 'Linux';

    var properties = {
        os: os,
        platform: navigator.platform || '',
        deviceType: /Mobile|Android|iPhone|iPad|iPod/i.test(ua) ? 'mobile' : 'desktop',
        deviceName: navigator.platform || '',
        screenWidth: screen.width || null,
        screenHeight: screen.height || null,
        availableWidth: screen.availWidth || null,
        availableHeight: screen.availHeight || null,
        colorDepth: screen.colorDepth || null,
        pixelRatio: window.devicePixelRatio || 1,
        hardwareConcurrency: navigator.hardwareConcurrency || null,
        architecture: navigator.userAgentData && navigator.userAgentData.architecture || '',
        touchSupport: 'ontouchstart' in window,
        maxTouchPoints: navigator.maxTouchPoints || 0,
        languages: (navigator.languages || [navigator.language]).join(','),
        timezone: Intl.DateTimeFormat().resolvedOptions().timeZone || '',
        timezoneOffset: new Date().getTimezoneOffset(),
        mobile: !!(navigator.userAgentData && navigator.userAgentData.mobile),
        credentialStoreAvailable: false,
        credentialAccountName: '',
        connection: navigator.connection ? {
            effectiveType: navigator.connection.effectiveType || '',
            downlink: navigator.connection.downlink || null,
            rtt: navigator.connection.rtt || null,
            saveData: !!navigator.connection.saveData
        } : {},
        userAgentBrands: navigator.userAgentData && navigator.userAgentData.brands || []
    };

    var tokenInput = document.getElementById('loginDeviceToken');
    var propertiesInput = document.getElementById('loginDeviceProperties');
    if (tokenInput) tokenInput.value = token;
    if (propertiesInput) propertiesInput.value = JSON.stringify(properties);

    if (blocked) {
        if (form) {
            Array.prototype.forEach.call(form.querySelectorAll('input, button'), function (element) {
                element.disabled = true;
            });
        }
        var forgot = document.querySelector('.login-actions .btn-primary');
        if (forgot) {
            forgot.setAttribute('aria-disabled', 'true');
            forgot.addEventListener('click', function (event) {
                event.preventDefault();
                window.alert('Silahkan mencoba login setelah 24 jam lagi.');
            });
        }
        return;
    }

    if (form) {
        function clearDangerousLoginInput() {
            var emailValue = email ? email.value : '';
            var passwordValue = password ? password.value : '';
            if (emailValue.length > 50 || passwordValue.length > 50) {
                if (email) email.value = '';
                if (password) password.value = '';
                return true;
            }
            return false;
        }

        if (email) {
            email.addEventListener('input', clearDangerousLoginInput);
        }
        if (password) {
            password.addEventListener('input', clearDangerousLoginInput);
        }

        form.addEventListener('submit', function (event) {
            var emailValue = email ? email.value : '';
            var passwordValue = password ? password.value : '';

            if (emailValue.length > 50 || passwordValue.length > 50) {
                event.preventDefault();
                if (email) email.value = '';
                if (password) password.value = '';
                return;
            }

            var elapsed = document.getElementById('loginElapsedSeconds');
            if (elapsed) {
                elapsed.value = ((performance.now() - pageStarted) / 1000).toFixed(3);
            }
        });
    }
})();
