<?php
$paper = isset($_GET['paper']) && $_GET['paper'] === '80' ? 80 : 58;
$sale = $sale;
$items = $items;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk <?php echo html_escape($sale->invoice); ?></title>
    <style>
        *{box-sizing:border-box}body{margin:0;padding:20px;background:#eef3f1;color:#182a26;font:12px/1.4 Arial,sans-serif}
        .actions{max-width:420px;margin:0 auto 14px;display:flex;gap:8px}.actions a,.actions button{flex:1;border:0;border-radius:8px;padding:11px;background:#087b68;color:#fff;text-align:center;text-decoration:none;font-weight:bold;cursor:pointer}
        .receipt{width:<?php echo $paper; ?>mm;max-width:100%;margin:auto;background:#fff;padding:5mm 4mm;box-shadow:0 7px 24px #00000012}
        .center{text-align:center}.brand{font-size:15px;font-weight:bold;letter-spacing:.05em}.muted{color:#65736e;font-size:10px}
        .rule{border:0;border-top:1px dashed #555;margin:9px 0}
        .meta{display:flex;justify-content:space-between;gap:8px;font-size:10px;margin:3px 0}
        .product{margin:8px 0}.product-name{font-weight:bold;overflow-wrap:anywhere}.product-sub{display:flex;justify-content:space-between;gap:8px;font-size:10px}
        .total-line{display:flex;justify-content:space-between;margin:4px 0}.grand{font-size:13px;font-weight:bold;margin-top:7px}
        .footer{margin-top:12px}.footer p{margin:3px 0}
        .qr-section{margin-top:12px;padding-top:10px;border-top:1px dashed #555;text-align:center;page-break-inside:avoid}
        .qr-section p{margin:3px 0}.qr-image{display:block;width:28mm;height:28mm;margin:6px auto 3px;padding:2mm;background:#fff}
        @media print{@page{size:<?php echo $paper; ?>mm auto;margin:2mm}body{padding:0;background:#fff}.actions{display:none}.receipt{width:<?php echo $paper; ?>mm;max-width:none;margin:0;box-shadow:none;padding:2mm}}
    </style>
</head>
<body>
    <div class="actions">
        <a href="<?php echo html_escape($back_url); ?>">Kembali ke kasir</a>
        <button type="button" onclick="window.print()">Cetak ulang</button>
    </div>
    <article class="receipt">
        <header class="center">
            <div class="brand">ANEKA DHARMA</div>
            <div class="muted">Bukti transaksi penjualan</div>
        </header>
        <hr class="rule">
        <div class="meta"><span>No. struk</span><strong><?php echo html_escape($sale->invoice); ?></strong></div>
        <div class="meta"><span>Waktu</span><span><?php echo html_escape($sale->created_at); ?></span></div>
        <div class="meta"><span>Kasir</span><span><?php echo html_escape($sale->cashier_name); ?></span></div>
        <?php if (!empty($sale->spop)): ?><div class="meta"><span>SPOP</span><span><?php echo html_escape($sale->spop); ?></span></div><?php endif; ?>
        <?php if (!empty($sale->nmrpesan)): ?><div class="meta"><span>Nomor Pesan</span><span><?php echo html_escape($sale->nmrpesan); ?></span></div><?php endif; ?>
        <?php if (!empty($sale->unit_nama)): ?><div class="meta"><span>Unit</span><span><?php echo html_escape($sale->unit_nama); ?></span></div><?php endif; ?>
        <?php if (!empty($sale->konsumen_nama)): ?><div class="meta"><span>Konsumen</span><span><?php echo html_escape($sale->konsumen_nama); ?></span></div><?php endif; ?>
        <?php if (!empty($sale->tgl_kirim)): ?><div class="meta"><span>Tanggal Kirim</span><span><?php echo html_escape(date('d-m-Y', strtotime($sale->tgl_kirim))); ?></span></div><?php endif; ?>
        <hr class="rule">
        <?php foreach ($items as $item): ?>
            <div class="product">
                <div class="product-name"><?php echo html_escape($item->product_name); ?></div>
                <div class="product-sub">
                    <span><?php echo rtrim(rtrim(number_format((float) $item->quantity, 3, ',', '.'), '0'), ','); ?> × <?php echo number_format((float) $item->unit_price, 0, ',', '.'); ?></span>
                    <strong><?php echo number_format((float) $item->line_total, 0, ',', '.'); ?></strong>
                </div>
            </div>
        <?php endforeach; ?>
        <hr class="rule">
        <div class="total-line grand"><span>TOTAL</span><span>Rp<?php echo number_format((float) $sale->total, 0, ',', '.'); ?></span></div>
        <div class="total-line"><span>Tunai</span><span>Rp<?php echo number_format((float) $sale->paid, 0, ',', '.'); ?></span></div>
        <div class="total-line"><span>Kembali</span><span>Rp<?php echo number_format((float) $sale->change_amount, 0, ',', '.'); ?></span></div>
        <hr class="rule">
        <footer class="center footer"><p>Terima kasih atas kunjungan Anda.</p><p class="muted">Barang yang sudah dibeli tidak dapat ditukar.</p></footer>
        <section class="qr-section">
            <p><strong><?php echo html_escape($qr_label); ?></strong></p>
            <img class="qr-image" src="data:image/svg+xml;base64,<?php echo html_escape($qr_svg); ?>" alt="QR <?php echo html_escape($qr_label); ?>">
            <p class="muted"><?php echo html_escape($qr_value); ?></p>
        </section>
    </article>
    <script>window.addEventListener('load', function(){window.setTimeout(function(){window.print();}, 250);});</script>
</body>
</html>
