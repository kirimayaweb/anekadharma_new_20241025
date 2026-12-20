(function (window, navigator) {
    'use strict';

    function cameraErrorMessage(error) {
        if (error && (error.name === 'NotAllowedError'
            || error.name === 'PermissionDeniedError'
            || error.name === 'SecurityError')) {
            return 'Izin kamera belum diberikan. Pilih Izinkan pada pemberitahuan browser atau aktifkan izin kamera untuk situs ini, lalu coba lagi.';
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
        return 'Kamera tidak dapat dijalankan. Pastikan halaman dibuka melalui HTTPS atau localhost dan izin kamera browser aktif.';
    }

    window.requestBarcodeCameraStream = function (facing) {
        if (!window.isSecureContext
            || !navigator.mediaDevices
            || typeof navigator.mediaDevices.getUserMedia !== 'function') {
            return Promise.reject(new Error(
                'Akses kamera memerlukan HTTPS atau localhost dan dukungan kamera pada browser.'
            ));
        }

        var requestedFacing = facing === 'user' ? 'user' : 'environment';
        return navigator.mediaDevices.getUserMedia({
            audio: false,
            video: {
                facingMode: {ideal: requestedFacing},
                width: {ideal: 1280},
                height: {ideal: 720},
                frameRate: {ideal: 30}
            }
        }).catch(function (error) {
            var cameraError = new Error(cameraErrorMessage(error));
            cameraError.name = error && error.name ? error.name : 'CameraError';
            throw cameraError;
        });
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
