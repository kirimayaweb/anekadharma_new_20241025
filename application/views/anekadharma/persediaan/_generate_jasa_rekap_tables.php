<?php
if (!defined('BASEPATH')) {
	exit('No direct script access allowed');
}

$bulan_target_label = isset($bulan_target_label) ? (string) $bulan_target_label : '';
$jasa_rekap_rows = isset($jasa_rekap_rows) && is_array($jasa_rekap_rows) ? $jasa_rekap_rows : array();
$jasa_unmatched_rows = isset($jasa_unmatched_rows) && is_array($jasa_unmatched_rows) ? $jasa_unmatched_rows : array();
$jasa_source_message = isset($jasa_source_message) ? (string) $jasa_source_message : '';
$jasa_totals = array('jumlah_beli' => 0, 'nilai_beli' => 0, 'jumlah_jual' => 0, 'nilai_jual' => 0);
foreach ($jasa_rekap_rows as $jasa_row) {
	foreach ($jasa_totals as $field => $total) {
		$jasa_totals[$field] += isset($jasa_row[$field]) ? (float) $jasa_row[$field] : 0;
	}
}
$unmatched_qty = 0;
$unmatched_value = 0;
foreach ($jasa_unmatched_rows as $row) {
	$unmatched_qty += isset($row['jumlah_jual']) ? (float) $row['jumlah_jual'] : 0;
	$unmatched_value += isset($row['nilai_jual']) ? (float) $row['nilai_jual'] : 0;
}
?>
<section class="mb-4">
	<h5>11. Datatabel transaksi jasa</h5>
	<p class="small text-muted">
		Rekap bulan <?php echo htmlspecialchars($bulan_target_label, ENT_QUOTES, 'UTF-8'); ?>. Pencocokan unit menggunakan
		<code>tbl_pembelian_jasa.konsumen</code> = <code>tbl_penjualan.unit</code> secara persis. Supplier menampilkan daftar supplier pembelian unik; jumlah tetap direkap per nama jasa, satuan, dan unit. Harga satuan merupakan rata-rata tertimbang.
		<?php if ($jasa_source_message !== '') { ?><br/><span class="text-danger"><?php echo htmlspecialchars($jasa_source_message, ENT_QUOTES, 'UTF-8'); ?></span><?php } ?>
	</p>
	<div class="table-responsive">
		<table id="table-stock-bulanan-jasa-rekap" class="table table-bordered table-striped table-sm persediaan-tab-dt gen-stock-bulanan-dt" style="width:100%;" data-order-col="1" data-fixed-left="0" data-money-cols="[6,9]" data-empty-msg="Tidak ada transaksi jasa pada bulan target.">
			<thead><tr>
				<th>No</th><th>Nama Barang / Jasa</th><th>Satuan</th><th>Supplier</th><th>Unit</th><th>Konsumen Penjualan</th>
				<th>Harga Satuan Beli</th><th>Jumlah Beli</th><th>Nominal Beli</th>
				<th>Harga Satuan Jual</th><th>Jumlah Jual</th><th>Nominal Jual</th><th>Status Jumlah</th>
			</tr></thead>
			<tbody>
				<?php foreach ($jasa_rekap_rows as $index => $row) { ?>
					<tr>
						<td><?php echo (int) ($index + 1); ?></td>
						<td><?php echo htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($row['satuan'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($row['supplier'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($row['unit'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($row['konsumen'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td class="text-right"><?php echo htmlspecialchars(persediaan_format_rupiah_tampil($row['harga_beli']), ENT_QUOTES, 'UTF-8'); ?></td>
						<td class="text-right"><?php echo htmlspecialchars(persediaan_format_angka_tampil($row['jumlah_beli']), ENT_QUOTES, 'UTF-8'); ?></td>
						<td class="text-right"><?php echo htmlspecialchars(persediaan_format_rupiah_tampil($row['nilai_beli']), ENT_QUOTES, 'UTF-8'); ?></td>
						<td class="text-right"><?php echo htmlspecialchars(persediaan_format_rupiah_tampil($row['harga_jual']), ENT_QUOTES, 'UTF-8'); ?></td>
						<td class="text-right<?php echo $row['selisih'] ? ' gen-jasa-qty-mismatch' : ''; ?>"><?php echo htmlspecialchars(persediaan_format_angka_tampil($row['jumlah_jual']), ENT_QUOTES, 'UTF-8'); ?></td>
						<td class="text-right"><?php echo htmlspecialchars(persediaan_format_rupiah_tampil($row['nilai_jual']), ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo $row['selisih'] ? 'Tidak sama' : 'Sama'; ?></td>
					</tr>
				<?php } ?>
			</tbody>
			<tfoot><tr>
				<th colspan="7">TOTAL</th>
				<th><?php echo htmlspecialchars(persediaan_format_angka_tampil($jasa_totals['jumlah_beli']), ENT_QUOTES, 'UTF-8'); ?></th>
				<th><?php echo htmlspecialchars(persediaan_format_rupiah_tampil($jasa_totals['nilai_beli']), ENT_QUOTES, 'UTF-8'); ?></th>
				<th></th>
				<th><?php echo htmlspecialchars(persediaan_format_angka_tampil($jasa_totals['jumlah_jual']), ENT_QUOTES, 'UTF-8'); ?></th>
				<th><?php echo htmlspecialchars(persediaan_format_rupiah_tampil($jasa_totals['nilai_jual']), ENT_QUOTES, 'UTF-8'); ?></th>
				<th></th>
			</tr></tfoot>
		</table>
	</div>
</section>
<section>
	<h5>12. Datatabel data transaksi jasa yang tidak masuk ke rekap transaksi jasa</h5>
	<p class="small text-muted">Penjualan jasa ditampilkan bila nama jasa, satuan, dan unit tidak menemukan pasangan persis pada pembelian jasa bulan target.</p>
	<div class="table-responsive">
		<table id="table-stock-bulanan-jasa-unmatched" class="table table-bordered table-striped table-sm persediaan-tab-dt gen-stock-bulanan-dt" style="width:100%;" data-order-col="1" data-fixed-left="0" data-money-cols="[6]" data-empty-msg="Semua transaksi penjualan jasa memiliki pasangan pembelian jasa.">
			<thead><tr>
				<th>No</th><th>Nama Barang / Jasa</th><th>Satuan</th><th>Unit Penjualan</th><th>Konsumen Penjualan</th>
				<th>Jumlah Jual</th><th>Harga Satuan Jual</th><th>Nominal Jual</th>
			</tr></thead>
			<tbody>
				<?php foreach ($jasa_unmatched_rows as $index => $row) { ?>
					<tr>
						<td><?php echo (int) ($index + 1); ?></td>
						<td><?php echo htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($row['satuan'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($row['unit'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($row['konsumen'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td class="text-right"><?php echo htmlspecialchars(persediaan_format_angka_tampil($row['jumlah_jual']), ENT_QUOTES, 'UTF-8'); ?></td>
						<td class="text-right"><?php echo htmlspecialchars(persediaan_format_rupiah_tampil($row['harga_jual']), ENT_QUOTES, 'UTF-8'); ?></td>
						<td class="text-right"><?php echo htmlspecialchars(persediaan_format_rupiah_tampil($row['nilai_jual']), ENT_QUOTES, 'UTF-8'); ?></td>
					</tr>
				<?php } ?>
			</tbody>
			<tfoot><tr>
				<th colspan="5">TOTAL</th>
				<th><?php echo htmlspecialchars(persediaan_format_angka_tampil($unmatched_qty), ENT_QUOTES, 'UTF-8'); ?></th>
				<th></th>
				<th><?php echo htmlspecialchars(persediaan_format_rupiah_tampil($unmatched_value), ENT_QUOTES, 'UTF-8'); ?></th>
			</tr></tfoot>
		</table>
	</div>
</section>
<style>
	.gen-jasa-qty-mismatch {
		background-color: #f8d7da !important;
		color: #9a6b00 !important;
		font-weight: 700;
	}
</style>
