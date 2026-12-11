<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#073b35">
    <title>Kasir | Aneka Dharma</title>
    <style>
        :root{--ink:#183b38;--muted:#758985;--green:#087b68;--deep:#073b35;--lime:#d9f36a;--line:#e4ece8;--paper:#f4f8f6;--danger:#c94c4c}
        *{box-sizing:border-box}
        body{margin:0;background:var(--paper);color:var(--ink);font:15px/1.45 Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
        button,input{font:inherit}
        .topbar{background:linear-gradient(115deg,#073b35,#0b6658);color:#fff;padding:14px max(18px,calc((100vw - 1180px)/2));display:flex;align-items:center;justify-content:space-between;gap:12px;box-shadow:0 6px 22px #073b3524}
        .brand{display:flex;align-items:center;gap:11px;font-weight:800;letter-spacing:.02em}.brandmark{width:39px;height:39px;border-radius:13px;background:var(--lime);color:var(--deep);display:grid;place-items:center;font-size:19px}
        .brand small{display:block;color:#b9d7cd;font-size:11px;font-weight:500;letter-spacing:.12em;text-transform:uppercase}
        .navright{display:flex;align-items:center;gap:15px}.operator{font-size:13px;color:#d4e7e1}
        .navright a{color:white;text-decoration:none;border:1px solid #ffffff50;border-radius:11px;padding:8px 12px;font-size:13px;font-weight:700}
        main{max-width:1180px;margin:26px auto;padding:0 18px;display:grid;grid-template-columns:minmax(0,1.35fr) minmax(320px,.8fr);gap:20px;align-items:start}
        .panel{background:white;border:1px solid var(--line);border-radius:20px;box-shadow:0 12px 32px #164c3d0c;overflow:hidden}
        .panelhead{padding:20px 22px 14px;display:flex;align-items:center;justify-content:space-between;gap:10px}
        h1,h2,p{margin:0}h1{font-size:21px;letter-spacing:-.03em}h2{font-size:16px;letter-spacing:-.02em}
        .sub{color:var(--muted);font-size:13px;margin-top:4px}
        .scanarea{padding:0 22px 20px}
        .scanbox{display:flex;gap:9px;padding:7px;border:1.5px solid #cfe0da;border-radius:15px;background:#fbfdfc;transition:.2s}
        .scanbox:focus-within{border-color:var(--green);box-shadow:0 0 0 4px #087b6814}
        .scanbox input{flex:1;min-width:0;border:0;outline:0;background:transparent;padding:9px 10px;color:var(--ink);font-size:16px}
        .btn{border:0;border-radius:11px;padding:11px 15px;cursor:pointer;font-weight:750;transition:filter .15s,transform .15s}
        .btn:active{transform:scale(.98)}.btn:hover{filter:brightness(.96)}
        .btn-primary{background:var(--green);color:white}.btn-soft{background:#e8f4ef;color:#17675a}.btn-light{background:#f2f6f4;color:#44635c}.btn-pay{width:100%;padding:15px 16px;background:var(--deep);color:#fff;font-size:16px}
        .scan-note{margin-top:11px;color:var(--muted);font-size:12px;display:flex;gap:7px;align-items:center}
        .scan-note i{color:var(--green);font-style:normal}
        .camera{display:none;margin:0 22px 18px;border-radius:15px;background:#10231f;overflow:hidden;position:relative}
        .camera video{width:100%;max-height:420px;display:block;object-fit:contain}.camera .camclose{position:absolute;right:9px;top:9px;z-index:3}
        #camera-fallback{width:100%;min-height:220px}
        .scan-guide{position:absolute;z-index:2;left:8%;top:50%;width:84%;height:34%;transform:translateY(-50%);border:2px solid #d9f36a;border-radius:12px;box-shadow:0 0 0 999px #0002;pointer-events:none}
        .scan-guide span{position:absolute;left:50%;bottom:-31px;transform:translateX(-50%);padding:3px 8px;border-radius:7px;background:#10231f;color:#fff;font-size:11px;white-space:nowrap}
        .items-head{padding:15px 22px 10px;border-top:1px solid var(--line);display:flex;justify-content:space-between;align-items:center}
        .count{font-size:12px;color:var(--muted)}.cart{padding:0 22px 16px}
        .empty{padding:35px 15px;text-align:center;color:var(--muted);border:1px dashed #d7e3de;border-radius:14px}
        .empty-icon{font-size:28px;margin-bottom:8px}.item{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:8px;padding:14px 0;border-bottom:1px solid #edf2ef}
        .item:last-child{border-bottom:0}.itemname{font-weight:750;line-height:1.25}.itemmeta{font-size:12px;color:var(--muted);margin-top:4px}
        .itemright{text-align:right;font-size:13px;font-weight:750}.remove{background:none;border:0;color:#a6b5b0;padding:5px 0 0 9px;cursor:pointer}
        .itemcontrols{grid-column:1/-1;display:flex;align-items:center;gap:8px;margin-top:3px}
        .qty{width:74px;padding:8px;border:1px solid var(--line);border-radius:9px;text-align:center}
        .price{width:130px;padding:8px;border:1px solid var(--line);border-radius:9px;text-align:right}
        .control-label{font-size:11px;color:var(--muted)}
        .payment{padding:19px 22px 22px;background:#f8fbf9;border-top:1px solid var(--line)}
        .totalrow{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
        .totalrow span{color:var(--muted);font-size:13px}.total{font-size:24px;font-weight:850;letter-spacing:-.04em;color:var(--deep)}
        .paygrid{display:grid;grid-template-columns:1fr 1fr;gap:11px;margin-bottom:14px}
        .field label{display:block;font-size:11px;color:var(--muted);font-weight:700;margin-bottom:5px}
        .field input{width:100%;border:1px solid var(--line);border-radius:10px;padding:11px 12px;outline:0}
        .field input:focus{border-color:var(--green)}
        .field .money{font-weight:750;font-size:16px}.field .change{background:#eaf6ed;color:#197246}
        .receipt-size{display:flex;align-items:center;gap:8px;margin-top:12px;color:var(--muted);font-size:12px}
        .receipt-size select{border:1px solid var(--line);border-radius:8px;background:white;padding:6px;color:var(--ink)}
        .side{display:grid;gap:16px}
        .summary{padding:20px 22px}
        .summary-top{display:flex;align-items:center;gap:12px}.summary-icon{width:42px;height:42px;border-radius:13px;background:#e6f4ee;color:var(--green);display:grid;place-items:center;font-size:19px}
        .summary strong{font-size:18px}.summary p{font-size:12px;color:var(--muted);margin-top:3px}
        .tips{padding:19px 22px}.tips ul{padding-left:18px;margin:13px 0 0;color:#627871;font-size:13px}.tips li{margin:7px 0}
        .status{position:fixed;left:50%;bottom:22px;transform:translate(-50%,20px);opacity:0;pointer-events:none;background:#173f39;color:white;padding:12px 17px;border-radius:12px;box-shadow:0 10px 24px #002c2360;z-index:10;max-width:calc(100vw - 28px);transition:.2s}
        .status.show{opacity:1;transform:translate(-50%,0)}.status.error{background:#9e3030}
        .only-mobile{display:none}
        @media(max-width:760px){.topbar{padding:12px 15px}.operator{display:none}main{display:block;margin:14px auto;padding:0 12px}.panel{border-radius:17px}.side{display:none}.panelhead{padding:17px 17px 12px}.scanarea{padding:0 16px 16px}.scanbox{gap:6px}.scanbox input{padding:8px 5px}.btn{padding:10px 11px}.camera{margin:0 16px 14px}.items-head{padding:14px 16px 9px}.cart{padding:0 16px 13px}.payment{padding:17px 16px 20px}.only-mobile{display:inline}.qty{width:67px}.price{width:117px}.topbar{position:sticky;top:0;z-index:5}}
        @media(max-width:380px){.brand small{font-size:9px}.brand{font-size:14px}.brandmark{width:35px;height:35px}.navright a{padding:7px 9px}.paygrid{gap:8px}.price{width:100px}}
    </style>
</head>
<body>
    <header class="topbar">
        <div class="brand"><div class="brandmark">A</div><div>ANEKA DHARMA<small>Point of Sale</small></div></div>
        <div class="navright">
            <span class="operator"><?php echo html_escape($cashier_name); ?> · Kasir</span>
            <a href="<?php echo html_escape($logout_url); ?>">Keluar&nbsp; ↗</a>
            <?php if ($show_home_button) { ?>
                <a href="<?php echo html_escape($home_url); ?>">Ke Halaman Utama</a>
            <?php } ?>
        </div>
    </header>
    <main>
        <section class="panel">
            <div class="panelhead">
                <div><h1>Transaksi penjualan</h1><p class="sub">Scan barang untuk memulai transaksi</p></div>
                <span class="count" id="clock"></span>
            </div>
            <div class="scanarea">
                <div class="scanbox">
                    <input id="scan-input" type="text" inputmode="search" autocomplete="off" placeholder="Scan atau ketik kode barang…" autofocus>
                    <button class="btn btn-primary" id="scan-submit" type="button">Cari</button>
                    <button class="btn btn-soft" id="camera-button" type="button" aria-label="Buka kamera">📷<span class="only-mobile"> Scan</span></button>
                </div>
                <div class="scan-note"><i>●</i><span id="camera-status">Mengaktifkan kamera…</span></div>
                <div class="scan-note">Kamera dipilih otomatis; izinkan akses saat browser meminta izin pertama kali.</div>
                <div class="scan-note">Jika bunyi scan diblokir browser, sentuh layar sekali untuk mengaktifkannya.</div>
                <div class="scan-note">Barcode scanner USB/Bluetooth juga bisa langsung digunakan.</div>
            </div>
            <div class="camera" id="camera-box">
                <button class="btn btn-light camclose" id="camera-close" type="button">Tutup kamera</button>
                <video id="camera-video" playsinline muted></video>
                <div id="camera-fallback"></div>
                <div class="scan-guide" aria-hidden="true"><span>Posisikan barcode di dalam kotak</span></div>
            </div>
            <div class="items-head"><h2>Barang belanja</h2><span class="count" id="item-count">0 barang</span></div>
            <div class="cart" id="cart"></div>
            <div class="payment">
                <div class="totalrow"><span>Total pembayaran</span><strong class="total" id="grand-total">Rp0</strong></div>
                <div class="paygrid">
                    <div class="field"><label for="paid">Uang diterima</label><input id="paid" class="money" type="number" inputmode="numeric" min="0" step="1" placeholder="0"></div>
                    <div class="field"><label for="change">Uang kembali</label><input id="change" class="money change" type="text" readonly value="Rp0"></div>
                </div>
                <button class="btn btn-pay" id="checkout-button" type="button">Simpan &amp; cetak struk</button>
                <div class="receipt-size">Ukuran struk
                    <select id="paper-size" aria-label="Ukuran kertas struk"><option value="58">58 mm</option><option value="80">80 mm</option></select>
                </div>
            </div>
        </section>
        <aside class="side">
            <section class="panel summary">
                <div class="summary-top"><div class="summary-icon">⌗</div><div><strong>Kasir siap</strong><p>Scan barcode atau QR produk</p></div></div>
            </section>
            <section class="panel tips">
                <h2>Cara pakai</h2>
                <ul>
                    <li>Arahkan kamera ke barcode/QR atau gunakan scanner USB/Bluetooth.</li>
                    <li>Kamera berjalan otomatis. Browser tetap meminta izin satu kali demi keamanan; akses dari ponsel memerlukan HTTPS.</li>
                    <li>Scan kode barang yang tercatat sebagai kode, UUID, atau ID di data persediaan.</li>
                    <li>Harga awal mengambil HPP persediaan; koreksi harga jual pada keranjang jika diperlukan.</li>
                    <li>Hubungkan printer melalui sistem operasi/layanan printer, lalu pilih printer saat dialog cetak.</li>
                </ul>
            </section>
        </aside>
    </main>
    <div class="status" id="status" role="status" aria-live="polite"></div>
    <script>
        (function () {
            var lookupUrl = <?php echo json_encode($lookup_url); ?>;
            var checkoutUrl = <?php echo json_encode($checkout_url); ?>;
            var csrfName = <?php echo json_encode($csrf_name); ?>;
            var csrfHash = <?php echo json_encode($csrf_hash); ?>;
            var cart = [];
            var stream = null;
            var detector = null;
            var qrScanner = null;
            var qrStarted = false;
            var scannerLibraryPromise = null;
            var scanning = false;
            var cameraStarting = false;
            var detectorErrorNotified = false;
            var scanLocked = false;
            var lastCameraCodeSeen = 0;
            var lastCameraCode = '';
            var scanAudioContext = null;
            var scanAudioWarningShown = false;
            var cameraButton = document.getElementById('camera-button');
            var scanInput = document.getElementById('scan-input');
            var statusBox = document.getElementById('status');
            var money = new Intl.NumberFormat('id-ID', {maximumFractionDigits: 0});
            var formatMoney = function (amount) { return 'Rp' + money.format(Math.round(Number(amount) || 0)); };

            function notify(message, error) {
                statusBox.textContent = message;
                statusBox.className = 'status show' + (error ? ' error' : '');
                window.clearTimeout(notify.timeout);
                notify.timeout = window.setTimeout(function () { statusBox.className = 'status'; }, 3000);
            }

            function unlockScanAudio() {
                var AudioContextClass = window.AudioContext || window.webkitAudioContext;
                if (!AudioContextClass) return Promise.resolve(false);
                try {
                    if (!scanAudioContext) scanAudioContext = new AudioContextClass();
                    if (scanAudioContext.state === 'suspended') {
                        return scanAudioContext.resume().then(function () {
                            return scanAudioContext.state === 'running';
                        }).catch(function (error) {
                            if (!scanAudioWarningShown) {
                                scanAudioWarningShown = true;
                                console.warn('Browser belum mengizinkan bunyi konfirmasi scan:', error);
                            }
                            return false;
                        });
                    }
                    return Promise.resolve(scanAudioContext.state === 'running');
                } catch (error) {
                    if (!scanAudioWarningShown) {
                        scanAudioWarningShown = true;
                        console.warn('Bunyi konfirmasi scan tidak tersedia:', error);
                    }
                    return Promise.resolve(false);
                }
            }

            function playScanBeep() {
                unlockScanAudio().then(function (ready) {
                    if (!ready || !scanAudioContext) return;
                    try {
                        var oscillator = scanAudioContext.createOscillator();
                        var volume = scanAudioContext.createGain();
                        var now = scanAudioContext.currentTime;
                        oscillator.type = 'sine';
                        oscillator.frequency.setValueAtTime(1050, now);
                        volume.gain.setValueAtTime(0.001, now);
                        volume.gain.exponentialRampToValueAtTime(0.28, now + 0.012);
                        volume.gain.exponentialRampToValueAtTime(0.001, now + 0.13);
                        oscillator.connect(volume);
                        volume.connect(scanAudioContext.destination);
                        oscillator.start(now);
                        oscillator.stop(now + 0.14);
                    } catch (error) {
                        if (!scanAudioWarningShown) {
                            scanAudioWarningShown = true;
                            console.warn('Gagal membunyikan konfirmasi scan:', error);
                        }
                    }
                });
            }

            function updateCart() {
                var cartBox = document.getElementById('cart');
                var total = 0;
                var count = 0;
                cartBox.textContent = '';
                if (!cart.length) {
                    var empty = document.createElement('div');
                    empty.className = 'empty';
                    empty.innerHTML = '<div class="empty-icon">🛍️</div><strong>Keranjang masih kosong</strong><div class="sub">Scan kode barang untuk menambah produk</div>';
                    cartBox.appendChild(empty);
                }
                cart.forEach(function (item, index) {
                    var line = Math.round(item.quantity * item.price * 100) / 100;
                    total += line;
                    count += item.quantity;
                    var row = document.createElement('div');
                    row.className = 'item';
                    row.innerHTML = '<div><div class="itemname"></div><div class="itemmeta"></div></div>' +
                        '<div class="itemright"><span class="line-total"></span><button class="remove" type="button" aria-label="Hapus barang">Hapus</button></div>' +
                        '<div class="itemcontrols"><label class="control-label">Jumlah</label><input class="qty" type="number" min="1" step="1">' +
                        '<label class="control-label">Harga jual</label><input class="price" type="number" min="1" step="1"></div>';
                    row.querySelector('.itemname').textContent = item.name;
                    row.querySelector('.itemmeta').textContent = (item.code || 'Kode tidak tersedia') + ' · Stok ' + item.stock + (item.unit ? ' ' + item.unit : '');
                    row.querySelector('.line-total').textContent = formatMoney(line);
                    row.querySelector('.qty').value = item.quantity;
                    row.querySelector('.qty').max = item.stock;
                    row.querySelector('.price').value = item.price;
                    row.querySelector('.qty').addEventListener('change', function () {
                        var value = Number(this.value);
                        if (!value || value < 1 || value % 1 !== 0 || value > item.stock) {
                            notify('Jumlah melebihi stok tersedia.', true);
                            this.value = item.quantity;
                            return;
                        }
                        item.quantity = value;
                        updateCart();
                    });
                    row.querySelector('.price').addEventListener('change', function () {
                        var value = Number(this.value);
                        if (!value || value < 1) {
                            notify('Harga jual harus lebih dari nol.', true);
                            this.value = item.price;
                            return;
                        }
                        item.price = Math.round(value * 100) / 100;
                        updateCart();
                    });
                    row.querySelector('.remove').addEventListener('click', function () {
                        cart.splice(index, 1);
                        updateCart();
                    });
                    cartBox.appendChild(row);
                });
                document.getElementById('item-count').textContent = count + ' barang';
                document.getElementById('grand-total').textContent = formatMoney(total);
                document.getElementById('change').value = formatMoney(Math.max(0, Number(document.getElementById('paid').value || 0) - total));
                return total;
            }

            function addProduct(product) {
                if (Number(product.stock) <= 0) {
                    notify('Stok barang habis.', true);
                    return;
                }
                var existing = cart.find(function (item) { return item.key === product.key; });
                if (existing) {
                    if (existing.quantity + 1 > Number(product.stock)) {
                        notify('Jumlah sudah mencapai stok tersedia.', true);
                        return;
                    }
                    existing.quantity += 1;
                    existing.stock = Number(product.stock);
                } else {
                    cart.push({
                        key: product.key,
                        name: product.name,
                        code: product.code,
                        unit: product.unit,
                        stock: Number(product.stock),
                        quantity: 1,
                        price: Number(product.price)
                    });
                }
                updateCart();
                notify(product.name + ' ditambahkan.');
            }

            function lookup(code, keepScannedValue) {
                code = String(code || '').trim();
                if (!code) {
                    scanInput.focus();
                    return;
                }
                scanInput.value = code;
                fetch(lookupUrl + '?code=' + encodeURIComponent(code), {credentials: 'same-origin'})
                    .then(function (response) {
                        return response.json().then(function (data) {
                            if (!response.ok || !data.ok) throw new Error(data.message || 'Barang tidak ditemukan.');
                            return data;
                        });
                    })
                    .then(function (data) { addProduct(data.product); })
                    .catch(function (error) { notify(error.message, true); })
                    .finally(function () {
                        if (!keepScannedValue) scanInput.value = '';
                        scanInput.focus();
                    });
            }

            document.getElementById('scan-submit').addEventListener('click', function () { lookup(scanInput.value); });
            scanInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') { event.preventDefault(); lookup(scanInput.value); }
            });
            document.getElementById('paid').addEventListener('input', updateCart);
            document.getElementById('paper-size').value = localStorage.getItem('kasir-paper-size') || '58';
            document.getElementById('paper-size').addEventListener('change', function () {
                localStorage.setItem('kasir-paper-size', this.value);
            });

            function stopCamera() {
                scanning = false;
                scanLocked = false;
                lastCameraCode = '';
                if (stream) {
                    stream.getTracks().forEach(function (track) { track.stop(); });
                    stream = null;
                }
                document.getElementById('camera-video').srcObject = null;
                document.getElementById('camera-box').style.display = 'none';
                stopFallbackScanner();
            }

            function enableContinuousFocus(video) {
                if (!video || !video.srcObject || typeof video.srcObject.getVideoTracks !== 'function') return;
                var tracks = video.srcObject.getVideoTracks();
                if (!tracks.length || typeof tracks[0].getCapabilities !== 'function'
                    || typeof tracks[0].applyConstraints !== 'function') return;
                var capabilities = tracks[0].getCapabilities();
                if (!capabilities.focusMode || capabilities.focusMode.indexOf('continuous') === -1) return;
                tracks[0].applyConstraints({advanced: [{focusMode: 'continuous'}]}).catch(function (error) {
                    console.warn('Kamera tidak mendukung fokus otomatis kontinu:', error);
                });
            }

            function stopFallbackScanner() {
                if (!qrScanner || !qrStarted) return;
                var scanner = qrScanner;
                qrScanner = null;
                qrStarted = false;
                scanner.stop().then(function () {
                    scanner.clear();
                }).catch(function (error) {
                    console.error('Gagal menghentikan kamera scanner:', error);
                });
            }

            function loadScannerLibrary() {
                if (window.Html5Qrcode) return Promise.resolve();
                if (scannerLibraryPromise) return scannerLibraryPromise;
                scannerLibraryPromise = new Promise(function (resolve, reject) {
                    var script = document.createElement('script');
                    script.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
                    script.onload = resolve;
                    script.onerror = function () { reject(new Error('Library scanner tidak dapat dimuat. Periksa koneksi internet.')); };
                    document.head.appendChild(script);
                });
                return scannerLibraryPromise;
            }

            function startFallbackCamera() {
                return loadScannerLibrary().then(function () {
                    document.getElementById('camera-video').style.display = 'none';
                    document.getElementById('camera-box').style.display = 'block';
                    var formats = Html5QrcodeSupportedFormats;
                    var formatNames = [
                        'QR_CODE', 'AZTEC', 'CODABAR', 'CODE_39', 'CODE_93', 'CODE_128',
                        'DATA_MATRIX', 'MAXICODE', 'ITF', 'EAN_13', 'EAN_8', 'PDF_417',
                        'RSS_14', 'RSS_EXPANDED', 'UPC_A', 'UPC_E', 'UPC_EAN_EXTENSION'
                    ];
                    var supportedFormats = formatNames
                        .map(function (name) { return formats[name]; })
                        .filter(function (format) { return typeof format === 'number'; });
                    qrScanner = new Html5Qrcode('camera-fallback', {
                        formatsToSupport: supportedFormats
                    });
                    scanning = true;
                    return Html5Qrcode.getCameras().then(function (cameras) {
                        if (!cameras || !cameras.length) throw new Error('Kamera tidak ditemukan. Periksa kamera dan izin browser.');
                        var preferredCamera = cameras.find(function (camera) {
                            return /back|rear|environment|belakang/i.test(camera.label || '');
                        }) || cameras[0];
                        return qrScanner.start(
                            preferredCamera.id,
                            {
                            fps: 15,
                            videoConstraints: {
                                deviceId: {exact: preferredCamera.id},
                                width: {ideal: 1920},
                                height: {ideal: 1080},
                                frameRate: {ideal: 30}
                            }
                            },
                            function (value) {
                                acceptCameraCode(value);
                            },
                            function () { releaseScanLockIfCodeGone(); }
                        );
                    });
                }).then(function () {
                    qrStarted = true;
                    enableContinuousFocus(document.querySelector('#camera-fallback video'));
                    if (!scanning) stopFallbackScanner();
                }).catch(function (error) {
                    if (qrScanner && !qrStarted) {
                        try {
                            qrScanner.clear();
                        } catch (cleanupError) {
                            console.error('Gagal membersihkan scanner:', cleanupError);
                        }
                        qrScanner = null;
                    }
                    throw error;
                });
            }

            function scanFrame() {
                if (!scanning || !detector) return;
                var video = document.getElementById('camera-video');
                if (video.readyState >= 2) {
                    detector.detect(video).then(function (codes) {
                        if (codes.length && scanning) {
                            acceptCameraCode(codes[0].rawValue);
                        } else {
                            releaseScanLockIfCodeGone();
                        }
                        window.setTimeout(scanFrame, 180);
                    }).catch(function (error) {
                        if (!scanning) return;
                        if (!detectorErrorNotified) {
                            detectorErrorNotified = true;
                            setCameraStatus('Pemindaian kamera mengalami kendala. Coba muat ulang halaman.');
                            console.error('BarcodeDetector gagal membaca frame:', error);
                        }
                        window.setTimeout(scanFrame, 500);
                    });
                } else {
                    window.setTimeout(scanFrame, 200);
                }
            }

            function acceptCameraCode(value) {
                if (!scanning) return;
                value = String(value || '').trim();
                if (!value) return;
                lastCameraCodeSeen = Date.now();
                if (scanLocked && value === lastCameraCode) return;
                lastCameraCode = value;
                scanLocked = true;
                scanInput.value = value;
                playScanBeep();
                notify('Kode terbaca: ' + value);
                lookup(value, true);
            }

            function releaseScanLockIfCodeGone() {
                if (scanLocked && Date.now() - lastCameraCodeSeen > 900) {
                    scanLocked = false;
                    lastCameraCode = '';
                }
            }

            function setCameraStatus(message) {
                document.getElementById('camera-status').textContent = message;
            }

            function startNativeCamera() {
                if (!('BarcodeDetector' in window) || typeof BarcodeDetector.getSupportedFormats !== 'function') {
                    return Promise.reject(new Error('Pemindai kamera tidak tersedia di browser ini.'));
                }
                detectorErrorNotified = false;
                document.getElementById('camera-video').style.display = 'block';
                document.getElementById('camera-fallback').textContent = '';
                return BarcodeDetector.getSupportedFormats().then(function (formats) {
                    var requested = ['qr_code', 'ean_13', 'ean_8', 'upc_a', 'upc_e', 'code_128', 'code_39', 'codabar', 'itf', 'data_matrix', 'pdf417'];
                    var supported = requested.filter(function (format) { return formats.indexOf(format) !== -1; });
                    if (!supported.length) throw new Error('Format barcode tidak didukung browser ini.');
                    detector = new BarcodeDetector({formats: supported});
                    return navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: {ideal: 'environment'},
                            width: {ideal: 1280},
                            height: {ideal: 720},
                            frameRate: {ideal: 30}
                        },
                        audio: false
                    });
                }).then(function (cameraStream) {
                    stream = cameraStream;
                    var video = document.getElementById('camera-video');
                    document.getElementById('camera-box').style.display = 'block';
                    video.srcObject = stream;
                    enableContinuousFocus(video);
                    scanning = true;
                    return video.play();
                }).then(function () {
                    scanFrame();
                });
            }

            function startCamera() {
                if (scanning || cameraStarting) return;
                if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    setCameraStatus('Kamera memerlukan HTTPS dan izin kamera browser.');
                    notify('Buka aplikasi melalui HTTPS, lalu izinkan akses kamera di browser.', true);
                    return;
                }
                cameraStarting = true;
                cameraButton.disabled = true;
                cameraButton.textContent = 'Memulai…';
                setCameraStatus('Meminta akses kamera…');
                startFallbackCamera().then(function () {
                    setCameraStatus('Kamera aktif — arahkan barcode atau QR ke kotak scan.');
                }).catch(function (fallbackError) {
                    console.warn('Pemindai utama tidak dapat dimulai, mencoba pemindai browser:', fallbackError);
                    stopCamera();
                    return startNativeCamera().then(function () {
                        setCameraStatus('Kamera aktif — mode pemindai browser.');
                    });
                }).catch(function (error) {
                    stopCamera();
                    setCameraStatus(error.message || 'Kamera tidak dapat dibuka.');
                    notify(error.message || 'Kamera tidak dapat dibuka. Periksa izin kamera.', true);
                }).finally(function () {
                    cameraStarting = false;
                    cameraButton.disabled = false;
                    cameraButton.textContent = scanning ? 'Kamera aktif' : 'Coba lagi';
                });
            }

            cameraButton.addEventListener('click', function () {
                unlockScanAudio();
                startCamera();
            });
            document.getElementById('camera-close').addEventListener('click', function () {
                stopCamera();
                setCameraStatus('Kamera dijeda. Tekan Coba lagi untuk memulai.');
                cameraButton.textContent = 'Coba lagi';
            });

            document.getElementById('checkout-button').addEventListener('click', function () {
                var total = updateCart();
                var paid = Number(document.getElementById('paid').value || 0);
                if (!cart.length) { notify('Keranjang masih kosong.', true); return; }
                if (paid < total) { notify('Uang pembayaran masih kurang.', true); return; }
                if (!window.confirm('Simpan transaksi sebesar ' + formatMoney(total) + '?')) return;

                var body = new URLSearchParams();
                body.append('items', JSON.stringify(cart.map(function (item) {
                    return {key: item.key, quantity: item.quantity, price: item.price};
                })));
                body.append('paid', String(paid));
                if (csrfName) body.append(csrfName, csrfHash);
                var button = this;
                button.disabled = true;
                button.textContent = 'Menyimpan…';
                fetch(checkoutUrl, {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/x-www-form-urlencoded'}, body: body.toString()})
                    .then(function (response) {
                        return response.json().then(function (data) {
                            if (!response.ok || !data.ok) throw new Error(data.message || 'Transaksi gagal disimpan.');
                            return data;
                        });
                    })
                    .then(function (data) { window.location.href = data.receipt_url + '?paper=' + document.getElementById('paper-size').value; })
                    .catch(function (error) { notify(error.message, true); })
                    .finally(function () { button.disabled = false; button.textContent = 'Simpan & cetak struk'; });
            });

            function clock() {
                document.getElementById('clock').textContent = new Intl.DateTimeFormat('id-ID', {dateStyle: 'medium', timeStyle: 'short'}).format(new Date());
            }
            clock();
            window.setInterval(clock, 30000);
            updateCart();
            scanInput.focus();
            document.addEventListener('pointerdown', unlockScanAudio, {once: true});
            window.addEventListener('pagehide', stopCamera);
            startCamera();
        })();
    </script>
</body>
</html>
