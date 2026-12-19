(function () {
    'use strict';

    var selectors = [
        '#camera-box',
        '#penjualan-camera-box',
        '#pembelian-camera-panel',
        '#pembelian-modal-camera-panel',
        '#kode-barang-camera-panel',
        '#pembelian-modal-camera-panel',
        '#pembelian-camera-panel'
    ].join(',');

    var positions = new WeakMap();

    function isMobileCameraMode() {
        if (!window.matchMedia || !window.matchMedia('(max-width: 1024px)').matches) {
            return false;
        }

        var coarsePointer = window.matchMedia('(pointer: coarse)').matches;
        var mobileAgent = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent || '');
        return coarsePointer || mobileAgent || (navigator.maxTouchPoints && navigator.maxTouchPoints > 0);
    }

    function isVisible(panel) {
        if (!panel || panel.offsetParent === null) {
            var style = window.getComputedStyle(panel);
            if (!style || style.display === 'none') {
                return false;
            }
        }

        var style = window.getComputedStyle(panel);
        if (style.display === 'none') {
            return false;
        }

        return panel.classList.contains('is-open')
            || panel.classList.contains('is-fullscreen')
            || (panel.id === 'camera-box' && style.display !== 'none')
            || panel.style.display === 'block'
            || panel.style.display === 'flex';
    }

    function activate(panel) {
        if (!isMobileCameraMode() || panel.classList.contains('barcode-mobile-overlay')) {
            updateBodyLock();
            return;
        }

        if (typeof panel.setAttribute === 'function') {
            panel.setAttribute('aria-modal', 'true');
        }

        var placeholder = document.createElement('span');
        placeholder.setAttribute('data-barcode-camera-placeholder', '');
        placeholder.style.display = 'none';
        panel.parentNode.insertBefore(placeholder, panel);

        positions.set(panel, {
            placeholder: placeholder,
            parent: placeholder.parentNode
        });

        document.body.appendChild(panel);
        panel.classList.add('barcode-mobile-overlay');
        updateBodyLock();
    }

    function restore(panel) {
        if (!panel.classList.contains('barcode-mobile-overlay')) {
            updateBodyLock();
            return;
        }

        var position = positions.get(panel);
        if (position && position.placeholder.parentNode) {
            position.placeholder.parentNode.insertBefore(panel, position.placeholder);
        }

        if (position && position.placeholder.parentNode) {
            position.placeholder.parentNode.removeChild(position.placeholder);
        }

        positions.delete(panel);
        panel.classList.remove('barcode-mobile-overlay');
        panel.removeAttribute('aria-modal');
        updateBodyLock();
    }

    function updateBodyLock() {
        var active = false;
        document.querySelectorAll('.barcode-mobile-overlay').forEach(function (panel) {
            if (isVisible(panel)) {
                active = true;
            }
        });
        document.body.classList.toggle('barcode-mobile-overlay-open', active);
    }

    function syncPanels() {
        if (!isMobileCameraMode()) {
            document.querySelectorAll('.barcode-mobile-overlay').forEach(restore);
            return;
        }

        document.querySelectorAll(selectors).forEach(function (panel) {
            if (isVisible(panel)) {
                activate(panel);
            } else {
                restore(panel);
            }
        });
        updateBodyLock();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncPanels);
    } else {
        syncPanels();
    }

    var observer = new MutationObserver(syncPanels);
    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['style', 'class'],
        childList: true,
        subtree: true
    });

    window.addEventListener('resize', syncPanels);
}
)();
