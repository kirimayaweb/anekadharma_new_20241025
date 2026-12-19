<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#073b35">
    <title>Kasir | Aneka Dharma</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/offline-vendor/sweetalert2/11.26.25/sweetalert2.min.css'); ?>">
    <script src="<?php echo base_url('assets/offline-vendor/sweetalert2/11.26.25/sweetalert2.all.min.js'); ?>"></script>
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
        main{max-width:1180px;margin:26px auto;padding:0 18px;display:grid;grid-template-columns:minmax(0,1fr);gap:20px;align-items:start}
        .panel{background:white;border:1px solid var(--line);border-radius:20px;box-shadow:0 12px 32px #164c3d0c;overflow:hidden}
        .panelhead{padding:20px 22px 14px;display:flex;align-items:center;justify-content:space-between;gap:10px}
        h1,h2,p{margin:0}h1{font-size:21px;letter-spacing:-.03em}h2{font-size:16px;letter-spacing:-.02em}
        .sub{color:var(--muted);font-size:13px;margin-top:4px}
        .scanarea{padding:0 22px 20px}
        .scanbox{display:flex;gap:9px;padding:7px;border:1.5px solid #cfe0da;border-radius:15px;background:#fbfdfc;transition:.2s}
        .scanbox:focus-within{border-color:var(--green);box-shadow:0 0 0 4px #087b6814}
        .scanbox input{flex:1;min-width:0;border:0;outline:0;background:transparent;padding:9px 10px;color:var(--ink);font-size:16px}
        .inventory-matches{display:none;margin:11px 22px 18px;border:1px solid #d7e7df;border-radius:13px;background:#f8fbf9;padding:10px}
        .inventory-matches.show{display:block}
        .inventory-matches h3{margin:0 0 8px;font-size:13px;animation:inventory-attention 900ms steps(2,end) infinite}
        @keyframes inventory-attention{0%,100%{color:#dc3545}50%{color:#777}}
        @media(prefers-reduced-motion:reduce){.inventory-matches h3{animation:none;color:#dc3545}}
        .match-list{display:grid;gap:6px}
        .match-row{display:grid;grid-template-columns:minmax(0,1fr) auto auto;gap:8px;align-items:center;padding:8px 10px;border-radius:9px;background:white;border:1px solid #edf2ef;font-size:12px}
        .match-name{font-weight:750}.match-meta{color:var(--muted);margin-top:2px}.match-stock{font-weight:850;color:#197246;white-space:nowrap}
        .match-select{padding:7px 10px;font-size:11px;white-space:nowrap}
        .btn{border:0;border-radius:11px;padding:11px 15px;cursor:pointer;font-weight:750;transition:filter .15s,transform .15s}
        .btn:active{transform:scale(.98)}.btn:hover{filter:brightness(.96)}
        .btn-primary{background:var(--green);color:white}.btn-soft{background:#e8f4ef;color:#17675a}.btn-light{background:#f2f6f4;color:#44635c}.btn-pay{width:100%;padding:15px 16px;background:var(--deep);color:#fff;font-size:16px}
        .scan-note{margin-top:11px;color:var(--muted);font-size:12px;display:flex;gap:7px;align-items:center}
        .scan-note i{color:var(--green);font-style:normal}
        .camera{display:none;margin:0 22px 18px;border-radius:15px;background:#10231f;overflow:hidden;position:relative}
        .camera video{width:100%;height:320px;display:block;object-fit:contain;background:#10231f}
        .camera .camclose,.camera .camfullscreen{position:absolute;top:9px;z-index:3}
        .camera .camclose{right:9px}.camera .camfullscreen{left:9px}
        .camera.is-fullscreen{position:fixed;inset:0;z-index:1000;width:100vw;height:100vh;height:100dvh;margin:0;border-radius:0;overflow:hidden;background:#000;display:block!important}
        .camera.is-fullscreen video{width:100%;height:100%;min-height:0;object-fit:contain;background:#000}
        .scan-guide{position:absolute;z-index:2;left:8%;top:50%;width:84%;height:74%;transform:translateY(-50%);border:2px solid #d9f36a;border-radius:12px;box-shadow:0 0 0 999px #0002;pointer-events:none}
        .scan-guide span{position:absolute;left:50%;bottom:calc(100% + 2px);transform:translateX(-50%);padding:3px 8px;border-radius:7px;background:#10231f;color:#fff;font-size:11px;white-space:nowrap}
        .camera-options{display:flex;align-items:center;justify-content:flex-end;gap:8px;margin:0 22px 10px;color:var(--muted);font-size:12px}
        .camera-options select{border:1px solid var(--line);border-radius:9px;background:white;padding:8px;color:var(--ink)}
        .items-head{padding:15px 22px 10px;border-top:1px solid var(--line);display:flex;justify-content:space-between;align-items:center}
        .count{font-size:12px;color:var(--muted)}.cart{padding:0 22px 16px}
        .empty{padding:35px 15px;text-align:center;color:var(--muted);border:1px dashed #d7e3de;border-radius:14px}
        .empty-icon{font-size:28px;margin-bottom:8px}
        .item{display:grid;grid-template-columns:minmax(120px,1.6fr) minmax(50px,.65fr) minmax(68px,.75fr) minmax(100px,1.1fr) minmax(94px,1fr) minmax(98px,.9fr);align-items:end;gap:8px;padding:14px 0;border-bottom:1px solid #edf2ef}
        .item:last-child{border-bottom:0}.item-product{min-width:0}.item-product-heading{display:flex;align-items:flex-start;gap:7px;min-width:0}.itemname{font-weight:750;line-height:1.25;overflow-wrap:anywhere}
        .item-product-heading .remove{width:auto;flex:0 0 auto;padding:5px 7px}
        .item-name-button{display:block;flex:1;min-width:0;padding:0;border:0;background:transparent;color:inherit;text-align:left;cursor:pointer}
        .item-name-button .itemname{color:#17675a;text-decoration:underline;text-decoration-color:#cfe0da;text-underline-offset:3px}
        .item-name-button:hover .itemname{color:#198754;text-decoration:underline;text-underline-offset:3px}
        .item-name-button:focus-visible{outline:2px solid #198754;outline-offset:3px}.item-name-button:disabled{opacity:.5;cursor:not-allowed}
        .itemmeta{font-size:11px;color:var(--muted);margin-top:4px}
        .item-label{display:block;margin-bottom:4px;color:var(--muted);font-size:10px;font-weight:700}
        .item-hpp{display:block;margin-top:3px;color:var(--muted);font-size:10px;line-height:1.3;overflow-wrap:anywhere}
        .item-unit{min-width:0;font-size:13px;overflow-wrap:anywhere}
        .item-total{text-align:right;min-width:0;padding:7px 8px;border:1px solid var(--line);border-radius:9px;background:#f8fbf9}
        .item-total .item-label{font-size:9px;white-space:nowrap}
        .item-total strong{display:block;font-size:10px;font-weight:800;white-space:nowrap;color:var(--deep)}
        .remove{width:100%;background:#dc3545;border:1px solid #c82333;border-radius:7px;color:#fff;padding:5px 9px;cursor:pointer;font-size:11px;font-weight:700}
        .remove:hover{background:#c82333}.remove:focus-visible{outline:2px solid #a71d2a;outline-offset:2px}
        .item-actions{display:grid;gap:5px}
        .reference-list-button{width:100%;border:1px solid #198754;border-radius:7px;background:#198754;color:#fff;padding:5px 8px;cursor:pointer;font-size:11px;font-weight:700}
        .reference-list-button:hover{background:#157347}.reference-list-button:disabled{opacity:.5;cursor:not-allowed}
        .item-field{display:block;min-width:0}
        .qty,.price{max-width:100%;min-width:0;padding:5px 3px;border:1px solid var(--line);border-radius:9px;font-size:12px}
        .qty{width:60px;text-align:center}.price{width:90px;text-align:right}
        .price.price-at-or-below-hpp{color:#dc3545;font-weight:700}
        .delivery-form{padding:16px 22px;border-top:1px solid var(--line);background:#fcfdfc}
        .delivery-form h2{margin-bottom:11px}
        .delivery-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:11px}
        .delivery-grid .field select{width:100%;border:1px solid var(--line);border-radius:10px;padding:11px 12px;outline:0;background:white;color:var(--ink)}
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
        .status{position:fixed;left:50%;bottom:22px;transform:translate(-50%,20px);opacity:0;pointer-events:none;background:#173f39;color:white;padding:12px 17px;border-radius:12px;box-shadow:0 10px 24px #002c2360;z-index:10;max-width:calc(100vw - 28px);transition:.2s}
        .status.show{opacity:1;transform:translate(-50%,0)}.status.error{background:#9e3030}
        .kasir-scan-alert{max-width:calc(100vw - 24px)!important}
        .reference-modal[hidden]{display:none!important}
        .reference-modal{position:fixed;inset:0;z-index:30;display:grid;place-items:center;padding:12px}
        .reference-backdrop{position:absolute;inset:0;background:#0b211dcc}
        .reference-dialog{position:relative;width:560px;max-width:calc(100vw - 24px);max-height:calc(100vh - 24px);display:flex;flex-direction:column;border-radius:16px;background:#fff;box-shadow:0 20px 70px #0005;overflow:hidden}
        .reference-modal-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:15px 17px;border-bottom:1px solid var(--line)}
        .reference-modal-head h2{overflow-wrap:anywhere}
        .reference-modal-list{display:grid;gap:8px;padding:13px;overflow:auto}
        .reference-choice{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:8px;padding:10px;border:1px solid var(--line);border-radius:10px;background:#fbfdfc}
        .reference-choice-name{font-size:13px;font-weight:750;overflow-wrap:anywhere}
        .reference-choice-meta{margin-top:3px;color:var(--muted);font-size:11px;overflow-wrap:anywhere}
        .reference-empty{padding:18px;text-align:center;color:var(--muted);font-size:13px}
        .camera-warning-red{color:#ef3b3b!important}
        .camera-warning-gray{color:#777777!important}
        .camera-warning strong,.status.windows-warning strong{font-weight:850}
        .status.windows-warning{background:#fff2f2;border:1px solid #ef3b3b}
        .status.windows-warning.windows-red{color:#ef3b3b}
        .status.windows-warning.windows-gray{color:#777777}
        .only-mobile{display:none}
        @media(max-width:<?php echo mobile_view_max_width(); ?>){.topbar{padding:12px 15px}.operator{display:none}main{display:block;margin:14px auto;padding:0 12px}.panel{border-radius:17px}.panelhead{padding:17px 17px 12px}.scanarea{padding:0 16px 16px}.scanbox{gap:6px}.scanbox input{padding:8px 5px}.btn{padding:10px 11px}.camera{margin:0 16px 14px}.camera-options{margin:0 16px 10px}.inventory-matches{margin:11px 16px 14px}.items-head{padding:14px 16px 9px}.cart{padding:0 16px 13px}.delivery-form{padding:14px 16px}.delivery-grid{grid-template-columns:1fr}.payment{padding:17px 16px 20px}.only-mobile{display:inline}.topbar{position:sticky;top:0;z-index:5}}
        @media(max-width:<?php echo mobile_view_max_width(); ?>){.cart{overflow-x:auto}.item{min-width:476px;grid-template-columns:minmax(100px,1.3fr) 36px 60px 90px 110px 55px;align-items:end;gap:5px}.itemmeta{display:none}.item-name-button .itemname{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.item-actions{display:block}.reference-list-button{padding:5px 4px;font-size:10px}}
        @media(max-width:380px){.brand small{font-size:9px}.brand{font-size:14px}.brandmark{width:35px;height:35px}.navright a{padding:7px 9px}.paygrid{gap:8px}}
    </style>
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/anekadharma-mobile-camera-overlay.css">
    <script src="<?php echo base_url();?>assets/js/anekadharma-mobile-camera-overlay.js"></script>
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
            <div class="camera" id="camera-box">
                <button class="btn btn-light camclose" id="camera-close" type="button">Tutup kamera</button>
                <button class="btn btn-light camfullscreen" id="camera-fullscreen" type="button">Layar penuh</button>
                <video id="camera-video" playsinline muted></video>
                <div class="scan-guide" aria-hidden="true"><span>Posisikan barcode di dalam kotak</span></div>
            </div>
            <div class="camera-options">
                <label for="camera-facing">Sumber kamera</label>
                <select id="camera-facing" aria-label="Pilih kamera depan atau belakang">
                    <option value="environment">Kamera belakang</option>
                    <option value="user">Kamera depan</option>
                </select>
            </div>
            <div class="scanarea">
                <div class="scanbox">
                    <input id="scan-input" type="text" inputmode="search" autocomplete="off" placeholder="Scan atau ketik kode barang…" autofocus>
                    <button class="btn btn-primary" id="scan-submit" type="button">Cari</button>
                    <button class="btn btn-soft" id="camera-button" type="button" aria-label="Buka kamera">📷<span class="only-mobile"> Scan</span></button>
                </div>
                <div class="scan-note"><i>●</i><span id="camera-status">Tekan tombol kamera untuk mulai scan barcode.</span></div>
            </div>
            <div class="inventory-matches" id="inventory-matches" aria-live="polite"></div>
            <div class="items-head"><h2>Barang belanja</h2><span class="count" id="item-count">0 barang</span></div>
            <div class="cart" id="cart"></div>
            <div class="delivery-form">
                <h2>Informasi pengiriman</h2>
                <div class="delivery-grid">
                    <div class="field"><label for="spop">Nomor SPOP</label><input id="spop" type="text" autocomplete="off" placeholder="Masukkan nomor SPOP"></div>
                    <div class="field"><label for="nmrpesan">Nomor Pesan</label><input id="nmrpesan" type="text" autocomplete="off" placeholder="Masukkan nomor pesan"></div>
                    <div class="field">
                        <label for="uuid-unit">Unit</label>
                        <select id="uuid-unit">
                            <option value="">Pilih unit</option>
                            <?php foreach ((isset($units) ? $units : array()) as $unit): ?>
                                <option value="<?php echo html_escape($unit->uuid_unit); ?>"><?php echo html_escape(strtoupper((string) $unit->nama_unit)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="uuid-konsumen">Konsumen</label>
                        <select id="uuid-konsumen">
                            <option value="">Pilih konsumen</option>
                            <optgroup label="Unit">
                                <?php foreach ((isset($units) ? $units : array()) as $unit): ?>
                                    <option value="<?php echo html_escape($unit->uuid_unit); ?>"><?php echo html_escape(strtoupper((string) $unit->nama_unit)); ?> — Unit</option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="Konsumen">
                                <?php foreach ((isset($consumers) ? $consumers : array()) as $consumer): ?>
                                    <option value="<?php echo html_escape($consumer->uuid_konsumen); ?>"><?php echo html_escape(strtoupper((string) $consumer->nama_konsumen)); ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>
                    <div class="field"><label for="tgl-kirim">Tanggal kirim</label><input id="tgl-kirim" type="date" value="<?php echo date('Y-m-d'); ?>"></div>
                </div>
            </div>
            <div class="payment">
                <div class="totalrow"><span>Total belanja</span><strong class="total" id="grand-total">Rp0</strong></div>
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
    </main>
    <div class="status" id="status" role="status" aria-live="polite"></div>
    <div class="reference-modal" id="reference-modal" hidden>
        <div class="reference-backdrop" id="reference-backdrop"></div>
        <section class="reference-dialog" role="dialog" aria-modal="true" aria-labelledby="reference-modal-title">
            <header class="reference-modal-head">
                <h2 id="reference-modal-title">Referensi persediaan</h2>
                <button class="btn btn-light" id="reference-modal-close" type="button">Tutup</button>
            </header>
            <div class="reference-modal-list" id="reference-modal-list"></div>
        </section>
    </div>
    <script>
        (function () {
            var lookupUrl = <?php echo json_encode($lookup_url); ?>;
            var inventoryItemUrl = <?php echo json_encode($inventory_item_url); ?>;
            var checkoutUrl = <?php echo json_encode($checkout_url); ?>;
            var csrfName = <?php echo json_encode($csrf_name); ?>;
            var csrfHash = <?php echo json_encode($csrf_hash); ?>;
            var cart = [];
            var zxingReader = null;
            var zxingControls = null;
            var scannerLibraryPromise = null;
            var nativeBarcodeDetector = null;
            var nativeDetectionTimer = null;
            var nativeDetectionRunning = false;
            var scanning = false;
            var cameraStarting = false;
            var scanLocked = false;
            var lastCameraCodeSeen = 0;
            var lastCameraCode = '';
            var scanNoReadTimer = null;
            var inputLookupTimer = null;
            var scanAudioContext = null;
            var scanAudioWarningShown = false;
            var windowsCameraColorTimer = null;
            var windowsToastColorTimer = null;
            var lastProductScan = {};
            var referenceModalItem = null;
            var pendingInventorySelection = null;
            var lookupRequestId = 0;
            var cameraFullscreenNative = false;
            var cameraButton = document.getElementById('camera-button');
            var cameraBox = document.getElementById('camera-box');
            var cameraFullscreenButton = document.getElementById('camera-fullscreen');
            var scanInput = document.getElementById('scan-input');
            var referenceModal = document.getElementById('reference-modal');
            var referenceModalList = document.getElementById('reference-modal-list');
            var cameraFacingSelect = document.getElementById('camera-facing');
            var statusBox = document.getElementById('status');
            var money = new Intl.NumberFormat('id-ID', {maximumFractionDigits: 0});
            var formatMoney = function (amount) { return 'Rp' + money.format(Math.round(Number(amount) || 0)); };

            cameraFacingSelect.value = localStorage.getItem('kasir-camera-facing') || 'environment';
            cameraFacingSelect.addEventListener('change', function () {
                localStorage.setItem('kasir-camera-facing', this.value);
                if (scanning) {
                    stopCamera();
                    setCameraStatus('Pilihan kamera diubah. Tekan tombol kamera untuk membuka kamera ' +
                        (this.value === 'user' ? 'depan.' : 'belakang.'));
                    cameraButton.textContent = 'Coba lagi';
                }
            });

            function renderWindowsWarning(element, message) {
                element.textContent = '';
                var parts = String(message).split(/(kamera laptop)/i);
                parts.forEach(function (part) {
                    if (/^kamera laptop$/i.test(part)) {
                        var bold = document.createElement('strong');
                        bold.textContent = part;
                        element.appendChild(bold);
                    } else {
                        element.appendChild(document.createTextNode(part));
                    }
                });
            }

            function startWindowsCameraColorChange() {
                var cameraStatus = document.getElementById('camera-status');
                window.clearInterval(windowsCameraColorTimer);
                cameraStatus.classList.add('camera-warning-red');
                cameraStatus.classList.remove('camera-warning-gray');
                windowsCameraColorTimer = window.setInterval(function () {
                    if (cameraStatus.classList.contains('camera-warning-red')) {
                        cameraStatus.classList.remove('camera-warning-red');
                        cameraStatus.classList.add('camera-warning-gray');
                    } else {
                        cameraStatus.classList.remove('camera-warning-gray');
                        cameraStatus.classList.add('camera-warning-red');
                    }
                }, 800);
            }

            function stopWindowsCameraColorChange() {
                window.clearInterval(windowsCameraColorTimer);
                windowsCameraColorTimer = null;
                var cameraStatus = document.getElementById('camera-status');
                cameraStatus.classList.remove('camera-warning-red', 'camera-warning-gray');
            }

            function startWindowsToastColorChange() {
                window.clearInterval(windowsToastColorTimer);
                statusBox.classList.add('windows-red');
                statusBox.classList.remove('windows-gray');
                windowsToastColorTimer = window.setInterval(function () {
                    if (statusBox.classList.contains('windows-red')) {
                        statusBox.classList.remove('windows-red');
                        statusBox.classList.add('windows-gray');
                    } else {
                        statusBox.classList.remove('windows-gray');
                        statusBox.classList.add('windows-red');
                    }
                }, 800);
            }

            function stopWindowsToastColorChange() {
                window.clearInterval(windowsToastColorTimer);
                windowsToastColorTimer = null;
                statusBox.classList.remove('windows-red', 'windows-gray');
            }

            function notify(message, error) {
                statusBox.textContent = '';
                statusBox.className = 'status show' + (error ? ' error' : '');
                if (/Anda menggunakan laptop Windows/i.test(message)) {
                    statusBox.className += ' windows-warning';
                    renderWindowsWarning(statusBox, message);
                    startWindowsToastColorChange();
                } else {
                    stopWindowsToastColorChange();
                    statusBox.textContent = message;
                }
                window.clearTimeout(notify.timeout);
                notify.timeout = window.setTimeout(function () {
                    statusBox.className = 'status';
                    stopWindowsToastColorChange();
                }, 3000);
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
                        oscillator.type = 'square';
                        oscillator.frequency.setValueAtTime(1200, now);
                        volume.gain.setValueAtTime(0.001, now);
                        volume.gain.exponentialRampToValueAtTime(0.38, now + 0.012);
                        volume.gain.exponentialRampToValueAtTime(0.001, now + 0.18);
                        oscillator.connect(volume);
                        volume.connect(scanAudioContext.destination);
                        oscillator.start(now);
                        oscillator.stop(now + 0.19);
                    } catch (error) {
                        if (!scanAudioWarningShown) {
                            scanAudioWarningShown = true;
                            console.warn('Gagal membunyikan konfirmasi scan:', error);
                        }
                    }
                });
            }

            function refreshCartSummary() {
                var total = 0;
                var count = 0;
                cart.forEach(function (item) {
                    total += Math.round(item.quantity * item.price * 100) / 100;
                    count += item.quantity;
                });
                document.getElementById('item-count').textContent = count + ' barang';
                document.getElementById('grand-total').textContent = formatMoney(total);
                document.getElementById('change').value = formatMoney(Math.max(0, Number(document.getElementById('paid').value || 0) - total));
                return total;
            }

            function updatePriceHppStyle(input, hpp) {
                var price = input.value === '' ? NaN : Number(input.value);
                if (Number.isFinite(price) && price <= Number(hpp)) {
                    input.classList.add('price-at-or-below-hpp');
                } else {
                    input.classList.remove('price-at-or-below-hpp');
                }
            }

            function updateCart() {
                var cartBox = document.getElementById('cart');
                cartBox.textContent = '';
                if (!cart.length) {
                    var empty = document.createElement('div');
                    empty.className = 'empty';
                    empty.innerHTML = '<div class="empty-icon">🛍️</div><strong>Keranjang masih kosong</strong><div class="sub">Scan kode barang untuk menambah produk</div>';
                    cartBox.appendChild(empty);
                }
                cart.forEach(function (item, index) {
                    var line = Math.round(item.quantity * item.price * 100) / 100;
                    var row = document.createElement('div');
                    row.className = 'item';
                    row.innerHTML = '<div class="item-product"><div class="item-product-heading">' +
                        '<button class="remove" type="button" aria-label="Hapus barang">Hapus</button>' +
                        '<button class="item-name-button" type="button" aria-label="Pilih ulang persediaan untuk barang ini"><span class="itemname"></span></button></div><div class="itemmeta"></div></div>' +
                        '<div class="item-unit"><span class="item-label">Satuan</span><strong class="unit-value"></strong></div>' +
                        '<label class="item-field item-quantity"><span class="item-label">Jumlah</span><input class="qty" type="number" min="1" max="99999" step="1"></label>' +
                        '<label class="item-field item-price"><span class="item-label">Harga jual</span><input class="price" type="number" min="1" max="999999999" step="1"><small class="item-hpp"></small></label>' +
                        '<div class="item-total"><span class="item-label">Total harga jual</span><strong class="line-total"></strong></div>' +
                        '<div class="item-actions">' +
                        '<button class="reference-list-button" type="button">Ubah</button></div>';
                    row.querySelector('.itemname').textContent = item.name;
                    row.querySelector('.itemmeta').textContent = (item.code || 'Kode tidak tersedia') + ' · Stok ' + item.stock;
                    row.querySelector('.unit-value').textContent = item.unit || '-';
                    row.querySelector('.item-name-button').disabled = !item.code;
                    row.querySelector('.item-name-button').setAttribute('aria-label', 'Tampilkan persediaan dengan kode ' + (item.code || 'yang sama'));
                    row.querySelector('.item-name-button').addEventListener('click', function () {
                        openReferenceModal(item);
                    });
                    row.querySelector('.line-total').textContent = formatMoney(line);
                    row.querySelector('.qty').value = item.quantity;
                    row.querySelector('.qty').max = Math.min(99999, Number(item.stock));
                    var priceInput = row.querySelector('.price');
                    priceInput.max = 999999999;
                    priceInput.value = item.price;
                    updatePriceHppStyle(priceInput, item.hpp);
                    row.querySelector('.item-hpp').textContent = 'HPP: ' + formatMoney(item.hpp);
                    row.querySelector('.qty').addEventListener('input', function () {
                        var value = Number(this.value);
                        if (!this.value || value < 1 || value % 1 !== 0 || value > 99999 || value > item.stock) return;
                        item.quantity = value;
                        row.querySelector('.line-total').textContent = formatMoney(value * item.price);
                        refreshCartSummary();
                    });
                    priceInput.addEventListener('input', function () {
                        var value = Number(this.value);
                        updatePriceHppStyle(this, item.hpp);
                        if (!this.value || !Number.isFinite(value) || value < 1 || value > 999999999) return;
                        item.price = Math.round(value * 100) / 100;
                        row.querySelector('.line-total').textContent = formatMoney(item.quantity * item.price);
                        refreshCartSummary();
                    });
                    var referenceButton = row.querySelector('.reference-list-button');
                    referenceButton.disabled = !item.code;
                    referenceButton.setAttribute('aria-label', 'Ubah pilihan persediaan untuk ' + item.name);
                    referenceButton.addEventListener('click', function () {
                        openReferenceModal(item);
                    });
                    row.querySelector('.qty').addEventListener('change', function () {
                        var value = Number(this.value);
                        if (!value || value < 1 || value % 1 !== 0 || value > 99999 || value > item.stock) {
                            notify('Jumlah maksimal 99.999 dan tidak boleh melebihi stok tersedia.', true);
                            this.value = item.quantity;
                            return;
                        }
                        item.quantity = value;
                        updateCart();
                    });
                    priceInput.addEventListener('change', function () {
                        var value = Number(this.value);
                        if (!value || value < 1 || value > 999999999) {
                            notify('Harga jual harus antara Rp1 dan Rp999.999.999.', true);
                            this.value = item.price;
                            updatePriceHppStyle(this, item.hpp);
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
                return refreshCartSummary();
            }

            function escapeAlertText(value) {
                return String(value == null ? '' : value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function showProductScanSuccess(product, quantity, repeated, source) {
                if (typeof window.Swal === 'undefined') return;
                var title = repeated ? 'Tambah Barang' : (source === 'reference' ? 'Barang Dipilih' : 'Scan Berhasil');
                var html = '<div style="text-align:left;line-height:1.75;overflow-wrap:anywhere">' +
                    '<div><strong>Nama barang:</strong> ' + escapeAlertText(product.name) + '</div>' +
                    '<div><strong>Kode barang:</strong> ' + escapeAlertText(product.code || '-') + '</div>' +
                    '<div><strong>Satuan:</strong> ' + escapeAlertText(product.unit || '-') + '</div>' +
                    '<div><strong>Harga jual:</strong> ' + formatMoney(product.price) + '</div>' +
                    '<div><strong>Stock:</strong> ' + escapeAlertText(product.stock) + '</div>' +
                    '<div><strong>Jumlah di keranjang:</strong> ' + escapeAlertText(quantity) + '</div>' +
                    (repeated ? '<div style="margin-top:8px;color:#c62828;font-weight:700">Barang sama sudah di scan dan otomatis ditambahkan jumlahnya.</div>' : '') +
                    '</div>';
                window.Swal.fire({
                    icon: 'success',
                    iconColor: '#dc3545',
                    title: title,
                    html: html,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#087b68',
                    position: 'center',
                    width: 'min(480px, calc(100vw - 24px))',
                    customClass: {popup: 'kasir-scan-alert'},
                    timer: 2000,
                    timerProgressBar: true,
                    allowOutsideClick: true,
                    allowEscapeKey: true,
                    didClose: function () { scanInput.focus(); }
                });
            }

            function addProduct(product, source) {
                if (Number(product.stock) <= 0) {
                    notify('Stok barang habis.', true);
                    return false;
                }
                var existing = cart.find(function (item) { return item.key === product.key; });
                var now = Date.now();
                var repeated = false;
                if (existing) {
                    if (source === 'scan') {
                        var elapsed = now - (lastProductScan[product.key] || 0);
                        if (elapsed < 5000) {
                            showProductScanSuccess(existing, existing.quantity, false, source);
                            return true;
                        }
                        repeated = true;
                    }
                    if (existing.quantity + 1 > Math.min(Number(product.stock), 99999)) {
                        notify('Jumlah sudah mencapai batas jumlah atau stok tersedia.', true);
                        return false;
                    }
                    existing.quantity += 1;
                    existing.stock = Number(product.stock);
                    if (source === 'reference') {
                        existing.inventory_id = product.inventory_id;
                        existing.name = product.name;
                        existing.code = product.code;
                        existing.unit = product.unit;
                        existing.price = Number(product.price);
                        existing.hpp = Number(product.hpp);
                    }
                    if (source === 'scan') {
                        lastProductScan[product.key] = now;
                    }
                    showProductScanSuccess(existing, existing.quantity, repeated, source);
                } else {
                    cart.push({
                        key: product.key,
                        inventory_id: product.inventory_id,
                        name: product.name,
                        code: product.code,
                        unit: product.unit,
                        stock: Number(product.stock),
                        quantity: 1,
                        price: Number(product.price),
                        hpp: Number(product.hpp)
                    });
                    if (source === 'scan') {
                        lastProductScan[product.key] = now;
                    }
                    showProductScanSuccess(cart[cart.length - 1], 1, false, source);
                }
                updateCart();
                notify(product.name + ' ditambahkan.');
                return true;
            }

            function clearScanInput(expectedCode) {
                if (expectedCode && scanInput.value.trim() !== expectedCode) return;
                window.clearTimeout(inputLookupTimer);
                scanInput.value = '';
                scanInput.focus();
            }

            function pauseCameraForInventorySelection() {
                if (scanning) scanLocked = true;
            }

            function resumeCameraAfterInventorySelection() {
                if (!scanning || Date.now() - lastCameraCodeSeen <= 900) return;
                scanLocked = false;
                lastCameraCode = '';
            }

            function cancelPendingInventorySelection() {
                if (!pendingInventorySelection) return;
                pendingInventorySelection = null;
                renderInventoryMatches('', []);
                resumeCameraAfterInventorySelection();
            }

            function finishInventorySelection(code) {
                if (pendingInventorySelection && pendingInventorySelection.code !== code) return;
                pendingInventorySelection = null;
                renderInventoryMatches('', []);
                resumeCameraAfterInventorySelection();
                clearScanInput(code);
            }

            function renderInventoryMatches(code, matches) {
                var box = document.getElementById('inventory-matches');
                box.textContent = '';
                box.className = 'inventory-matches';
                if (!matches || !matches.length) return;

                var title = document.createElement('h3');
                title.textContent = 'Pilih data persediaan kode ' + code + ' yang akan dijual';
                var list = document.createElement('div');
                list.className = 'match-list';
                matches.forEach(function (row) {
                    var item = document.createElement('div');
                    item.className = 'match-row';
                    var left = document.createElement('div');
                    left.innerHTML = '<div class="match-name"></div><div class="match-meta"></div>';
                    left.querySelector('.match-name').textContent = row.namabarang;
                    left.querySelector('.match-meta').textContent =
                        'Kode: ' + (row.kode_barang || row.kode || code) +
                        (row.satuan ? ' · Satuan: ' + row.satuan : '') +
                        (row.tanggal ? ' · Tanggal: ' + row.tanggal : '') +
                        ' · ID: ' + row.id;
                    var stock = document.createElement('div');
                    stock.className = 'match-stock';
                    var availableStock = Number(row.available_stock);
                    if (!Number.isFinite(availableStock)) availableStock = 0;
                    stock.textContent = 'Stok tersedia ' + availableStock;
                    var choose = document.createElement('button');
                    choose.type = 'button';
                    choose.className = 'btn btn-soft match-select';
                    choose.textContent = availableStock > 0 ? 'Pilih' : 'Stok habis';
                    choose.disabled = availableStock <= 0;
                    choose.addEventListener('click', function () {
                        selectInventoryProduct(row.id, code, null, choose);
                    });
                    item.appendChild(left);
                    item.appendChild(stock);
                    item.appendChild(choose);
                    list.appendChild(item);
                });
                box.appendChild(title);
                box.appendChild(list);
                box.className = 'inventory-matches show';
            }

            function loadInventoryProduct(inventoryId, code) {
                return fetch(inventoryItemUrl + '?id=' + encodeURIComponent(inventoryId) +
                    '&code=' + encodeURIComponent(code), {credentials: 'same-origin'})
                    .then(function (response) {
                        return response.json().then(function (data) {
                            if (!response.ok || !data.ok) {
                                throw new Error(data.message || 'Barang persediaan tidak ditemukan.');
                            }
                            return data.product;
                        });
                    });
            }

            function replaceCartProduct(currentItem, product) {
                var currentIndex = cart.indexOf(currentItem);
                if (currentIndex < 0) {
                    notify('Barang ini sudah tidak ada di keranjang.', true);
                    return false;
                }
                if (Number(product.stock) <= 0 || currentItem.quantity > Number(product.stock)) {
                    notify('Stok barang pilihan tidak mencukupi untuk jumlah di keranjang.', true);
                    return false;
                }
                var duplicate = cart.some(function (item, index) {
                    return index !== currentIndex && item.key === product.key;
                });
                if (duplicate) {
                    notify('Barang pilihan sudah ada di keranjang. Hapus atau ubah pilihan barang tersebut terlebih dahulu.', true);
                    return false;
                }

                currentItem.key = product.key;
                currentItem.inventory_id = product.inventory_id;
                currentItem.name = product.name;
                currentItem.code = product.code;
                currentItem.unit = product.unit;
                currentItem.stock = Number(product.stock);
                currentItem.price = Number(product.price);
                currentItem.hpp = Number(product.hpp);
                updateCart();
                showProductScanSuccess(currentItem, currentItem.quantity, false, 'reference');
                notify(product.name + ' dipilih dari referensi persediaan.');
                return true;
            }

            function selectInventoryProduct(inventoryId, code, currentItem, button) {
                var pendingSelection = !currentItem && pendingInventorySelection &&
                    pendingInventorySelection.code === code ? pendingInventorySelection : null;
                if (pendingSelection && !pendingSelection.matches.some(function (match) {
                    return Number(match.id) === Number(inventoryId);
                })) {
                    notify('Barang tersebut tidak termasuk pilihan persediaan yang sedang ditampilkan.', true);
                    return;
                }
                if (button) button.disabled = true;
                loadInventoryProduct(inventoryId, code)
                    .then(function (product) {
                        if (currentItem) {
                            if (referenceModal.hidden || referenceModalItem !== currentItem) return;
                            if (replaceCartProduct(currentItem, product)) closeReferenceModal();
                            return;
                        }
                        if (pendingSelection && pendingInventorySelection !== pendingSelection) return;
                        if (addProduct(product, 'reference')) finishInventorySelection(code);
                    })
                    .catch(function (error) {
                        notify(error.message || 'Gagal memuat barang persediaan.', true);
                    })
                    .finally(function () {
                        if (button) button.disabled = false;
                    });
            }

            function renderReferenceModalMatches(item, matches) {
                referenceModalList.textContent = '';
                if (!matches.length) {
                    var empty = document.createElement('div');
                    empty.className = 'reference-empty';
                    empty.textContent = 'Tidak ada referensi persediaan untuk kode ini.';
                    referenceModalList.appendChild(empty);
                    return;
                }

                matches.forEach(function (match) {
                    var option = document.createElement('div');
                    option.className = 'reference-choice';
                    var details = document.createElement('div');
                    var name = document.createElement('div');
                    name.className = 'reference-choice-name';
                    name.textContent = match.namabarang || 'Barang tanpa nama';
                    var meta = document.createElement('div');
                    meta.className = 'reference-choice-meta';
                    var availableStock = Number(match.available_stock);
                    if (!Number.isFinite(availableStock)) availableStock = 0;
                    meta.textContent = 'Kode: ' + (match.kode_barang || match.kode || item.code) +
                        (match.satuan ? ' · Satuan: ' + match.satuan : '') +
                        (match.tanggal ? ' · Tanggal: ' + match.tanggal : '') +
                        ' · Stok tersedia: ' + availableStock + ' · ID: ' + match.id;
                    details.appendChild(name);
                    details.appendChild(meta);
                    var choose = document.createElement('button');
                    choose.type = 'button';
                    choose.className = 'btn btn-soft match-select';
                    choose.textContent = availableStock > 0 ? 'Pilih' : 'Stok habis';
                    choose.disabled = availableStock <= 0;
                    choose.addEventListener('click', function () {
                        selectInventoryProduct(match.id, item.code, item, choose);
                    });
                    option.appendChild(details);
                    option.appendChild(choose);
                    referenceModalList.appendChild(option);
                });
            }

            function openReferenceModal(item) {
                if (!item.code) {
                    notify('Kode barang tidak tersedia untuk mencari referensi persediaan.', true);
                    return;
                }
                referenceModalItem = item;
                document.getElementById('reference-modal-title').textContent =
                    'Persediaan dengan kode ' + item.code;
                referenceModalList.textContent = '';
                var loading = document.createElement('div');
                loading.className = 'reference-empty';
                loading.textContent = 'Memuat daftar persediaan…';
                referenceModalList.appendChild(loading);
                referenceModal.hidden = false;
                document.getElementById('reference-modal-close').focus();

                fetch(lookupUrl + '?code=' + encodeURIComponent(item.code), {credentials: 'same-origin'})
                    .then(function (response) {
                        return response.json().then(function (data) {
                            return {response: response, data: data};
                        });
                    })
                    .then(function (result) {
                        if (referenceModalItem !== item) return;
                        var matches = result.data.matches || [];
                        if (!matches.length && !result.response.ok) {
                            throw new Error(result.data.message || 'Referensi persediaan tidak ditemukan.');
                        }
                        renderReferenceModalMatches(item, matches);
                    })
                    .catch(function (error) {
                        if (referenceModalItem !== item) return;
                        referenceModalList.textContent = '';
                        var message = document.createElement('div');
                        message.className = 'reference-empty';
                        message.textContent = error.message || 'Gagal memuat daftar persediaan.';
                        referenceModalList.appendChild(message);
                        notify(message.textContent, true);
                    });
            }

            function closeReferenceModal() {
                referenceModal.hidden = true;
                referenceModalItem = null;
                scanInput.focus();
            }

            document.getElementById('reference-modal-close').addEventListener('click', closeReferenceModal);
            document.getElementById('reference-backdrop').addEventListener('click', closeReferenceModal);
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !referenceModal.hidden) closeReferenceModal();
            });

            function lookup(code) {
                code = String(code || '').trim();
                if (!code) {
                    scanInput.focus();
                    return;
                }
                if (pendingInventorySelection) {
                    if (pendingInventorySelection.code === code) return;
                    cancelPendingInventorySelection();
                }
                var requestId = ++lookupRequestId;
                pendingInventorySelection = null;
                scanInput.value = code;
                renderInventoryMatches(code, []);
                setCameraStatus('Mencari barang "' + code + '" di data persediaan…');
                fetch(lookupUrl + '?code=' + encodeURIComponent(code), {credentials: 'same-origin'})
                    .then(function (response) {
                        return response.json().then(function (data) {
                            if (requestId !== lookupRequestId) return null;
                            if ((!response.ok || !data.ok) && !(data.matches && data.matches.length)) {
                                throw new Error(data.message || 'Barang tidak ditemukan.');
                            }
                            return data;
                        });
                    })
                    .then(function (data) {
                        if (!data || requestId !== lookupRequestId) return;
                        var matches = data.matches || [];
                        if (matches.length > 1) {
                            pendingInventorySelection = {code: code, matches: matches};
                            pauseCameraForInventorySelection();
                            renderInventoryMatches(code, matches);
                            setCameraStatus('Kamera dijeda. Pilih salah satu data persediaan yang akan dijual.');
                            return;
                        }
                        if (matches.length === 1 && Number(matches[0].available_stock) <= 0) {
                            pendingInventorySelection = {code: code, matches: matches};
                            pauseCameraForInventorySelection();
                            renderInventoryMatches(code, matches);
                            setCameraStatus('Kamera dijeda. Data persediaan ditemukan, tetapi stoknya habis.');
                            return;
                        }
                        if (matches.length === 1) {
                            return loadInventoryProduct(matches[0].id, code).then(function (product) {
                                if (requestId !== lookupRequestId) return;
                                if (addProduct(product, 'scan')) finishInventorySelection(code);
                                setCameraStatus('Barang ditemukan: ' + product.name + ' (kode ' + product.code + ').');
                            });
                        }
                        if (!data.ok || !data.product) {
                            throw new Error(data.message || 'Barang tidak ditemukan.');
                        }
                        if (addProduct(data.product, 'scan')) finishInventorySelection(code);
                        var result = 'Barang ditemukan: ' + data.product.name + ' (kode ' + data.product.code + ').';
                        if (Number(data.product.stock) <= 0) result += ' Stok habis.';
                        setCameraStatus(result);
                    })
                    .catch(function (error) {
                        setCameraStatus('Pencarian barang "' + code + '" gagal: ' + error.message);
                        notify(error.message, true);
                    })
                    .finally(function () {
                        scanInput.focus();
                    });
            }

            document.getElementById('scan-submit').addEventListener('click', function () { lookup(scanInput.value); });
            scanInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    window.clearTimeout(inputLookupTimer);
                    lookup(scanInput.value);
                }
            });
            scanInput.addEventListener('input', function () {
                window.clearTimeout(inputLookupTimer);
                var code = this.value.trim();
                if (pendingInventorySelection && pendingInventorySelection.code !== code) {
                    cancelPendingInventorySelection();
                }
                if (!code) {
                    renderInventoryMatches('', []);
                    return;
                }
                if (/\s/.test(code)) {
                    renderInventoryMatches('', []);
                    return;
                }
                inputLookupTimer = window.setTimeout(function () {
                    lookup(code);
                }, 450);
            });
            scanInput.addEventListener('change', function () {
                window.clearTimeout(inputLookupTimer);
                var code = this.value.trim();
                if (code && !/\s/.test(code)) lookup(code);
            });
            document.getElementById('paid').addEventListener('input', updateCart);
            document.getElementById('paper-size').value = localStorage.getItem('kasir-paper-size') || '58';
            document.getElementById('paper-size').addEventListener('change', function () {
                localStorage.setItem('kasir-paper-size', this.value);
            });

            function updateCameraFullscreenState(enabled) {
                if (enabled) {
                    cameraBox.classList.add('is-fullscreen');
                    cameraFullscreenButton.textContent = 'Kembali';
                    cameraFullscreenButton.setAttribute('aria-label', 'Kembali ke ukuran kamera standar');
                } else {
                    cameraBox.classList.remove('is-fullscreen');
                    cameraFullscreenButton.textContent = 'Layar penuh';
                    cameraFullscreenButton.setAttribute('aria-label', 'Perbesar kamera ke layar penuh');
                }
            }

            function enterCameraFullscreen() {
                updateCameraFullscreenState(true);
                if (typeof cameraBox.requestFullscreen !== 'function') return;

                try {
                    var request = cameraBox.requestFullscreen();
                    cameraFullscreenNative = true;
                    if (request && typeof request.catch === 'function') {
                        request.catch(function (error) {
                            cameraFullscreenNative = false;
                            console.warn('Fullscreen browser tidak tersedia; menggunakan mode layar penuh dalam halaman:', error);
                            setCameraStatus('Mode fullscreen browser tidak tersedia. Area kamera tetap diperbesar.');
                        });
                    }
                } catch (error) {
                    cameraFullscreenNative = false;
                    console.warn('Fullscreen browser tidak tersedia; menggunakan mode layar penuh dalam halaman:', error);
                    setCameraStatus('Mode fullscreen browser tidak tersedia. Area kamera tetap diperbesar.');
                }
            }

            function exitCameraFullscreen() {
                updateCameraFullscreenState(false);
                if (!cameraFullscreenNative || document.fullscreenElement !== cameraBox) {
                    cameraFullscreenNative = false;
                    return;
                }

                cameraFullscreenNative = false;
                var exit = document.exitFullscreen();
                if (exit && typeof exit.catch === 'function') {
                    exit.catch(function (error) {
                        console.error('Gagal keluar dari fullscreen kamera:', error);
                        setCameraStatus('Tidak dapat keluar dari fullscreen kamera: ' + error.message);
                    });
                }
            }

            document.addEventListener('fullscreenchange', function () {
                if (cameraFullscreenNative && document.fullscreenElement !== cameraBox) {
                    cameraFullscreenNative = false;
                    updateCameraFullscreenState(false);
                }
            });

            function stopCamera() {
                exitCameraFullscreen();
                scanning = false;
                scanLocked = false;
                lastCameraCode = '';
                window.clearTimeout(scanNoReadTimer);
                scanNoReadTimer = null;
                stopZxingScanner();
                var video = document.getElementById('camera-video');
                if (video.srcObject && typeof video.srcObject.getTracks === 'function') {
                    video.srcObject.getTracks().forEach(function (track) { track.stop(); });
                }
                video.pause();
                video.srcObject = null;
                document.getElementById('camera-box').style.display = 'none';
            }

            function enableContinuousFocus(video) {
                if (!video || !video.srcObject || typeof video.srcObject.getVideoTracks !== 'function') return;
                var tracks = video.srcObject.getVideoTracks();
                if (!tracks.length || typeof tracks[0].getCapabilities !== 'function'
                    || typeof tracks[0].applyConstraints !== 'function') return;
                var capabilities = tracks[0].getCapabilities();
                var advanced = [];
                if (capabilities.focusMode && capabilities.focusMode.indexOf('continuous') !== -1) {
                    advanced.push({focusMode: 'continuous'});
                }
                if (cameraFacingSelect.value === 'environment'
                    && capabilities.torch === true) {
                    advanced.push({torch: true});
                }
                if (advanced.length) {
                    tracks[0].applyConstraints({advanced: advanced}).catch(function (error) {
                        console.warn('Pengaturan kamera lanjutan tidak didukung:', error);
                    });
                }
            }

            function stopZxingScanner() {
                var controls = zxingControls;
                zxingControls = null;
                zxingReader = null;
                if (nativeDetectionTimer) {
                    window.clearInterval(nativeDetectionTimer);
                    nativeDetectionTimer = null;
                }
                nativeBarcodeDetector = null;
                nativeDetectionRunning = false;
                if (!controls) return;
                try {
                    controls.stop();
                } catch (error) {
                    console.error('Gagal menghentikan kamera ZXing:', error);
                }
            }

            function cameraErrorCause(error) {
                var name = error && error.name;
                if (name === 'NotAllowedError' || name === 'PermissionDeniedError' || name === 'SecurityError') {
                    return 'izin kamera ditolak oleh browser';
                }
                if (name === 'NotFoundError' || name === 'DevicesNotFoundError') {
                    return 'kamera tidak ditemukan';
                }
                if (name === 'NotReadableError' || name === 'TrackStartError') {
                    return 'kamera sedang digunakan aplikasi lain atau tidak dapat dibuka';
                }
                if (name === 'OverconstrainedError' || name === 'ConstraintNotSatisfiedError') {
                    return 'kamera tidak mendukung pengaturan pemindaian';
                }
                return error && error.message ? error.message : 'penyebab tidak diketahui';
            }

            function cameraErrorMessage(error) {
                var cause = cameraErrorCause(error);
                var guidance = 'Pastikan izin kamera diaktifkan untuk situs ini, kamera tidak sedang dipakai aplikasi lain, dan halaman dibuka melalui HTTPS atau localhost. Coba perbarui browser atau gunakan Chrome, Edge, Firefox, atau Safari versi terbaru.';
                if (cause === 'izin kamera ditolak oleh browser') {
                    return 'Akses kamera ditolak. Izinkan kamera melalui ikon pengaturan situs di address bar browser, lalu tekan Coba lagi.';
                }
                if (cause === 'kamera tidak ditemukan') {
                    return 'Browser tidak menemukan kamera. Pastikan kamera terhubung dan aktif, atau gunakan pemindai barcode USB.';
                }
                if (cause === 'kamera sedang digunakan aplikasi lain atau tidak dapat dibuka') {
                    return 'Kamera sedang digunakan aplikasi lain atau tidak dapat dibuka. Tutup aplikasi yang memakai kamera, lalu tekan Coba lagi.';
                }
                if (cause.indexOf('Library ZXing') !== -1) {
                    return 'Library ZXing gagal dimuat. Periksa koneksi internet atau pemblokiran jaringan, lalu tekan Coba lagi. ' + guidance;
                }
                return 'Pemindai kamera tidak dapat dijalankan: ' + cause + '. ' + guidance;
            }

            function loadScannerLibrary() {
                if (window.ZXingBrowser && window.ZXingBrowser.BrowserMultiFormatReader) return Promise.resolve();
                if (scannerLibraryPromise) return scannerLibraryPromise;
                var sources = [
                    'https://unpkg.com/@zxing/browser@0.1.5/umd/zxing-browser.min.js',
                    'https://cdn.jsdelivr.net/npm/@zxing/browser@0.1.5/umd/zxing-browser.min.js'
                ];
                function loadSource(index) {
                    if (index >= sources.length) {
                        return Promise.reject(new Error('Library ZXing gagal dimuat dari CDN. Periksa koneksi internet atau pemblokiran jaringan.'));
                    }
                    return new Promise(function (resolve, reject) {
                        var script = document.createElement('script');
                        script.src = sources[index];
                        script.async = true;
                        script.onload = function () {
                            if (window.ZXingBrowser && window.ZXingBrowser.BrowserMultiFormatReader) {
                                resolve();
                            } else {
                                reject(new Error('Library ZXing gagal dimuat dengan benar.'));
                            }
                        };
                        script.onerror = function () {
                            reject(new Error('Library ZXing gagal dimuat.'));
                        };
                        document.head.appendChild(script);
                    }).catch(function () {
                        return loadSource(index + 1);
                    });
                }
                scannerLibraryPromise = loadSource(0).catch(function (error) {
                    scannerLibraryPromise = null;
                    throw error;
                });
                return scannerLibraryPromise;
            }

            function createZxingReader() {
                var hints = null;
                try {
                    var hintApi = window.ZXingBrowser && window.ZXingBrowser.DecodeHintType
                        ? window.ZXingBrowser.DecodeHintType
                        : (window.ZXingCore && window.ZXingCore.DecodeHintType
                            ? window.ZXingCore.DecodeHintType
                            : null);
                    if (hintApi) {
                        hints = new Map();
                        if (hintApi.TRY_HARDER !== undefined) hints.set(hintApi.TRY_HARDER, true);
                        if (hintApi.ALSO_INVERTED !== undefined) hints.set(hintApi.ALSO_INVERTED, true);
                        if (hintApi.PURE_BARCODE !== undefined) hints.set(hintApi.PURE_BARCODE, false);
                    }
                } catch (error) {
                    console.warn('Pengaturan optimasi ZXing tidak tersedia:', error);
                }
                return hints
                    ? new ZXingBrowser.BrowserMultiFormatReader(hints, 180)
                    : new ZXingBrowser.BrowserMultiFormatReader();
            }

            function startNativeBarcodeDetector(video) {
                if (!window.BarcodeDetector) return;
                if (nativeDetectionTimer) window.clearInterval(nativeDetectionTimer);
                nativeBarcodeDetector = null;
                nativeDetectionRunning = false;
                try {
                    nativeBarcodeDetector = new window.BarcodeDetector({
                        formats: ['qr_code', 'aztec', 'data_matrix', 'pdf417', 'code_128', 'code_39', 'ean_13', 'ean_8', 'itf', 'codabar', 'upc_a', 'upc_e']
                    });
                } catch (error) {
                    try {
                        nativeBarcodeDetector = new window.BarcodeDetector({formats: ['qr_code']});
                    } catch (qrError) {
                        return;
                    }
                }

                nativeDetectionTimer = window.setInterval(function () {
                    if (!scanning || pendingInventorySelection || nativeDetectionRunning || scanLocked || !nativeBarcodeDetector) return;
                    if (!video || video.readyState < 2) return;
                    nativeDetectionRunning = true;
                    nativeBarcodeDetector.detect(video).then(function (barcodes) {
                        if (barcodes && barcodes.length) {
                            var barcode = barcodes.find(function (item) {
                                return item.rawValue && String(item.rawValue).trim();
                            }) || barcodes[0];
                            if (barcode && barcode.rawValue) acceptCameraCode(barcode.rawValue);
                        }
                    }).catch(function (error) {
                        console.warn('Deteksi BarcodeDetector gagal pada frame ini:', error);
                    }).finally(function () {
                        nativeDetectionRunning = false;
                    });
                }, 220);
            }

            function startZxingCamera() {
                return loadScannerLibrary().then(function () {
                    document.getElementById('camera-box').style.display = 'block';
                    var video = document.getElementById('camera-video');
                    video.style.display = 'block';
                    zxingReader = createZxingReader();
                    scanning = true;
                    return ZXingBrowser.BrowserCodeReader.listVideoInputDevices().then(function (cameras) {
                        if (!cameras || !cameras.length) throw new Error('Kamera tidak ditemukan. Periksa kamera dan izin browser.');
                        var facing = cameraFacingSelect.value === 'user' ? 'user' : 'environment';
                        var preferredCamera;
                        if (facing === 'user') {
                            preferredCamera = cameras.find(function (camera) {
                                return /front|user|depan|facing/i.test(camera.label || '');
                            }) || cameras[cameras.length - 1];
                        } else {
                            preferredCamera = cameras.find(function (camera) {
                                return /back|rear|environment|belakang/i.test(camera.label || '');
                            }) || cameras[0];
                        }
                        return zxingReader.decodeFromConstraints(
                            {
                                video: {
                                    deviceId: {exact: preferredCamera.deviceId},
                                    width: {ideal: 1920},
                                    height: {ideal: 1080},
                                    frameRate: {ideal: 30},
                                    facingMode: {ideal: facing}
                                },
                                audio: false
                            },
                            video,
                            function (result, error) {
                                if (result) {
                                    acceptCameraCode(result.getText());
                                } else {
                                    releaseScanLockIfCodeGone();
                                }
                            }
                        );
                    }).then(function (controls) {
                        zxingControls = controls;
                        enableContinuousFocus(video);
                        startNativeBarcodeDetector(video);
                        if (!scanning) stopZxingScanner();
                    });
                }).catch(function (error) {
                    stopZxingScanner();
                    throw error;
                });
            }

            function acceptCameraCode(value) {
                if (!scanning || pendingInventorySelection) return;
                value = String(value || '').trim();
                if (!value) return;
                lastCameraCodeSeen = Date.now();
                if (scanLocked && value === lastCameraCode) return;
                lastCameraCode = value;
                scanLocked = true;
                window.clearTimeout(scanNoReadTimer);
                scanNoReadTimer = null;
                exitCameraFullscreen();
                scanInput.value = value;
                playScanBeep();
                notify('Kode terbaca: ' + value);
                setCameraStatus('Barcode terbaca: "' + value + '". Sedang mencari barang di persediaan…');
                lookup(value);
            }

            function releaseScanLockIfCodeGone() {
                if (scanLocked && Date.now() - lastCameraCodeSeen > 900) {
                    scanLocked = false;
                    lastCameraCode = '';
                }
            }

            function setCameraStatus(message) {
                var cameraStatus = document.getElementById('camera-status');
                cameraStatus.textContent = '';
                if (/Anda menggunakan laptop Windows/i.test(message)) {
                    renderWindowsWarning(cameraStatus, message);
                    startWindowsCameraColorChange();
                } else {
                    stopWindowsCameraColorChange();
                    cameraStatus.textContent = message;
                }
            }

            function showCameraReadyStatus() {
                window.clearTimeout(scanNoReadTimer);
                if (pendingInventorySelection) {
                    scanLocked = true;
                    setCameraStatus('Pemindaian dijeda. Pilih data persediaan terlebih dahulu.');
                    return;
                }
                setCameraStatus('Kamera aktif — mendukung QR biasa, QR berlogo, dan berbagai model barcode/QR. Arahkan kode ke kotak scan.');
                scanNoReadTimer = window.setTimeout(function () {
                    if (scanning) {
                        setCameraStatus('Belum ada kode terbaca. Pastikan seluruh barcode dan tepi putihnya terlihat, jaga kamera tetap fokus, lalu coba atur jarak atau pencahayaan.');
                    }
                }, 10000);
            }

            function startCamera() {
                if (scanning || cameraStarting) return;
                if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    var message = 'Akses kamera tidak tersedia. Buka halaman melalui HTTPS atau localhost, lalu izinkan kamera di pengaturan browser. Perbarui browser jika opsi kamera tidak tersedia.';
                    setCameraStatus(message);
                    notify(message, true);
                    return;
                }
                cameraStarting = true;
                cameraButton.disabled = true;
                cameraButton.textContent = 'Memulai…';
                setCameraStatus('Meminta akses kamera…');
                startZxingCamera().then(function () {
                    showCameraReadyStatus();
                }).catch(function (error) {
                    stopCamera();
                    var message = cameraErrorMessage(error);
                    setCameraStatus(message);
                    notify(message, true);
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
            cameraFullscreenButton.addEventListener('click', function () {
                if (cameraBox.classList.contains('is-fullscreen')) {
                    exitCameraFullscreen();
                } else {
                    enterCameraFullscreen();
                }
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
                    return {key: item.key, inventory_id: item.inventory_id, quantity: item.quantity, price: item.price};
                })));
                body.append('paid', String(paid));
                body.append('spop', document.getElementById('spop').value.trim());
                body.append('nmrpesan', document.getElementById('nmrpesan').value.trim());
                body.append('uuid_unit', document.getElementById('uuid-unit').value);
                body.append('uuid_konsumen', document.getElementById('uuid-konsumen').value);
                body.append('tgl_kirim', document.getElementById('tgl-kirim').value);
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
            setCameraStatus('Tekan tombol kamera untuk mulai scan barcode.');
            var isWindowsDevice = /Windows NT|Win64|Win32/i.test(navigator.userAgent || navigator.platform || '');
            if (isWindowsDevice) {
                var windowsWarning = 'Anda menggunakan laptop Windows. Kemungkinan scan barcode dengan kamera laptop kurang maksimal dan dapat gagal scan; gunakan HP Android untuk hasil lebih maksimal.';
                setCameraStatus(windowsWarning);
                window.setTimeout(function () { notify(windowsWarning, true); }, 500);
            }
        })();
    </script>
</body>
</html>
