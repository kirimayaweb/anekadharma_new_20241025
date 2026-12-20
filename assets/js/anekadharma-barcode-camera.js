(function (window, navigator) {
    'use strict';

    var permissionStorageKey = 'anekadharma_camera_permission_granted_v1';

    function isPermissionDenied(error) {
        return error && (error.name === 'NotAllowedError'
            || error.name === 'PermissionDeniedError'
            || error.name === 'SecurityError');
    }

    function cameraErrorMessage(error) {
        if (isPermissionDenied(error)) {
            return 'Izin kamera ditolak. Aktifkan izin kamera untuk situs ini di pengaturan browser, lalu tekan Coba lagi.';
        }
        if (error && (error.name === 'NotFoundError'
            || error.name === 'DevicesNotFoundError')) {
            return 'Kamera tidak ditemukan. Pastikan kamera tersedia dan aktif.';
        }
        if (error && (error.name === 'NotReadableError'
            || error.name === 'TrackStartError')) {
            return 'Kamera sedang digunakan aplikasi lain atau tidak dapat dibuka. Tutup aplikasi tersebut lalu coba lagi.';
        }
        if (error && (error.name === 'OverconstrainedError'
            || error.name === 'ConstraintNotSatisfiedError')) {
            return 'Kamera tidak mendukung pengaturan yang diminta. Pilih kamera lain lalu coba lagi.';
        }
        if (error && error.name === 'AbortError') {
            return 'Permintaan izin kamera dibatalkan.';
        }
        return 'Kamera tidak dapat dijalankan. Pastikan halaman dibuka melalui HTTPS atau localhost dan izin kamera browser aktif.';
    }

    function readRememberedPermission() {
        try {
            return window.localStorage.getItem(permissionStorageKey) === '1';
        } catch (error) {
            console.warn('Status izin kamera lokal tidak dapat dibaca:', error);
            return false;
        }
    }

    function rememberPermission(isGranted) {
        try {
            if (isGranted) {
                window.localStorage.setItem(permissionStorageKey, '1');
            } else {
                window.localStorage.removeItem(permissionStorageKey);
            }
        } catch (error) {
            console.warn('Status izin kamera lokal tidak dapat disimpan:', error);
        }
    }

    function getBrowserPermissionState() {
        if (!navigator.permissions || typeof navigator.permissions.query !== 'function') {
            return Promise.resolve('prompt');
        }
        return navigator.permissions.query({name: 'camera'}).then(function (permission) {
            return permission.state;
        }).catch(function (error) {
            console.warn('Status izin kamera browser tidak dapat diperiksa:', error);
            return 'prompt';
        });
    }

    function cameraConstraints(facing) {
        var requestedFacing = facing === 'user' ? 'user' : 'environment';
        return {
            audio: false,
            video: {
                facingMode: {ideal: requestedFacing},
                width: {ideal: 1280},
                height: {ideal: 720},
                frameRate: {ideal: 30}
            }
        };
    }

    function requestStream(facing) {
        return navigator.mediaDevices.getUserMedia(cameraConstraints(facing)).then(function (stream) {
            rememberPermission(true);
            return stream;
        }).catch(function (error) {
            if (isPermissionDenied(error)) {
                rememberPermission(false);
            }
            throw error;
        });
    }

    function showPermissionDialog(facing) {
        return new Promise(function (resolve, reject) {
            var overlay = document.createElement('div');
            overlay.className = 'barcode-camera-permission';
            overlay.setAttribute('role', 'presentation');

            var dialog = document.createElement('section');
            dialog.className = 'barcode-camera-permission__dialog';
            dialog.setAttribute('role', 'dialog');
            dialog.setAttribute('aria-modal', 'true');
            dialog.setAttribute('aria-labelledby', 'barcode-camera-permission-title');

            var title = document.createElement('h2');
            title.id = 'barcode-camera-permission-title';
            title.className = 'barcode-camera-permission__title';
            title.textContent = 'Izin penggunaan kamera';

            var description = document.createElement('p');
            description.className = 'barcode-camera-permission__description';
            description.textContent = 'Izinkan kamera untuk memindai barcode atau QR code. Browser akan meminta persetujuan kamera.';

            var status = document.createElement('p');
            status.className = 'barcode-camera-permission__status';
            status.setAttribute('role', 'alert');
            status.textContent = 'Tekan tombol Izinkan, lalu pilih Izinkan pada pemberitahuan dari browser.';

            var actions = document.createElement('div');
            actions.className = 'barcode-camera-permission__actions';

            var allowButton = document.createElement('button');
            allowButton.className = 'barcode-camera-permission__allow';
            allowButton.type = 'button';
            allowButton.textContent = 'Izinkan penggunaan kamera';

            var cancelButton = document.createElement('button');
            cancelButton.className = 'barcode-camera-permission__cancel';
            cancelButton.type = 'button';
            cancelButton.textContent = 'Batal';

            actions.appendChild(allowButton);
            actions.appendChild(cancelButton);
            dialog.appendChild(title);
            dialog.appendChild(description);
            dialog.appendChild(status);
            dialog.appendChild(actions);
            overlay.appendChild(dialog);
            document.body.appendChild(overlay);

            var settled = false;
            function closeDialog() {
                if (overlay.parentNode) {
                    overlay.parentNode.removeChild(overlay);
                }
            }

            allowButton.addEventListener('click', function () {
                if (allowButton.disabled || settled) {
                    return;
                }
                allowButton.disabled = true;
                cancelButton.disabled = true;
                status.textContent = 'Meminta akses kamera...';

                requestStream(facing).then(function (stream) {
                    settled = true;
                    closeDialog();
                    resolve(stream);
                }).catch(function (error) {
                    status.textContent = cameraErrorMessage(error);
                    allowButton.textContent = 'Coba lagi';
                    allowButton.disabled = false;
                    cancelButton.disabled = false;
                });
            });

            cancelButton.addEventListener('click', function () {
                if (settled) {
                    return;
                }
                settled = true;
                closeDialog();
                var error = new Error('Permintaan izin kamera dibatalkan.');
                error.name = 'AbortError';
                reject(error);
            });

            allowButton.focus();
        });
    }

    window.requestBarcodeCameraStream = function (facing) {
        if (!window.isSecureContext
            || !navigator.mediaDevices
            || typeof navigator.mediaDevices.getUserMedia !== 'function') {
            return Promise.reject(new Error(
                'Akses kamera memerlukan HTTPS atau localhost dan dukungan kamera pada browser.'
            ));
        }

        if (readRememberedPermission()) {
            return requestStream(facing).catch(function (error) {
                if (isPermissionDenied(error)) {
                    return showPermissionDialog(facing);
                }
                var cameraError = new Error(cameraErrorMessage(error));
                cameraError.name = error && error.name ? error.name : 'CameraError';
                throw cameraError;
            });
        }

        return getBrowserPermissionState().then(function (state) {
            if (state === 'granted') {
                return requestStream(facing);
            }
            return showPermissionDialog(facing);
        }).catch(function (error) {
            if (error && error.name === 'AbortError') {
                throw error;
            }
            if (isPermissionDenied(error)) {
                return showPermissionDialog(facing);
            }
            var cameraError = new Error(cameraErrorMessage(error));
            cameraError.name = error && error.name ? error.name : 'CameraError';
            throw cameraError;
        });
    };

    window.enableBarcodeCameraTorch = function (stream) {
        var tracks = stream && typeof stream.getVideoTracks === 'function'
            ? stream.getVideoTracks()
            : [];
        var track = tracks.length ? tracks[0] : null;
        if (!track || typeof track.getCapabilities !== 'function'
            || typeof track.applyConstraints !== 'function') {
            return Promise.resolve({supported: false, enabled: false});
        }

        try {
            var capabilities = track.getCapabilities();
            var torchSupported = capabilities && (capabilities.torch === true
                || (Array.isArray(capabilities.torch) && capabilities.torch.indexOf(true) !== -1));
            if (!torchSupported) {
                return Promise.resolve({supported: false, enabled: false});
            }
            return Promise.resolve(track.applyConstraints({advanced: [{torch: true}]}).then(function () {
                return {supported: true, enabled: true};
            }).catch(function (error) {
                console.warn('Lampu flash kamera tidak dapat dinyalakan:', error);
                return {supported: true, enabled: false};
            }));
        } catch (error) {
            console.warn('Dukungan flash kamera tidak dapat diperiksa:', error);
            return Promise.resolve({supported: false, enabled: false});
        }
    };

    window.stopBarcodeCameraStream = function (stream) {
        if (!stream || typeof stream.getTracks !== 'function') {
            return;
        }
        stream.getTracks().forEach(function (track) {
            track.stop();
        });
    };
})(window, navigator);
