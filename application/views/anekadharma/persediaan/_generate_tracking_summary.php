<?php
if (!defined('BASEPATH')) {
	exit('No direct script access allowed');
}

$tracking_report = isset($tracking_report) && is_array($tracking_report) ? $tracking_report : array();
$tracking_headers = isset($tracking_report['headers']) && is_array($tracking_report['headers']) ? $tracking_report['headers'] : array();
$tracking_month_label = isset($tracking_month_label) ? (string) $tracking_month_label : '';
$total_sales_all_units = isset($tracking_report['total_penjualan_all_units']) && is_array($tracking_report['total_penjualan_all_units'])
	? $tracking_report['total_penjualan_all_units']
	: array();
$tracking_tables = array(
	array(
		'id' => 'table-gen-tracking-updated',
		'title' => '1. Persediaan yang di-update pembelian / penjualan',
		'key' => 'updated',
		'export' => 'generate_persediaan_updated',
		'empty' => 'Belum ada record persediaan yang di-update oleh tbl_pembelian atau tbl_penjualan.',
	),
	array(
		'id' => 'table-gen-tracking-untouched',
		'title' => '2. Persediaan yang tidak di-update pembelian / penjualan',
		'key' => 'untouched',
		'export' => 'generate_persediaan_untouched',
		'empty' => 'Semua record persediaan bulan ini sudah diproses pembelian atau penjualan.',
	),
	array(
		'id' => 'table-gen-tracking-inserted',
		'title' => '3. Persediaan baru hasil insert pembelian / penjualan',
		'key' => 'inserted',
		'export' => 'generate_persediaan_inserted',
		'headers_key' => 'headers',
		'empty' => 'Tidak ada record persediaan baru yang di-insert oleh pembelian atau penjualan.',
	),
	array(
		'id' => 'table-gen-tracking-purchase-comparison',
		'title' => '4. Perbandingan Beli Persediaan dengan tbl_pembelian',
		'key' => 'purchase_comparison',
		'export' => 'generate_pembelian_comparison',
		'headers_key' => 'purchase_headers',
		'empty' => 'Tidak ada data persediaan atau tbl_pembelian pada bulan ini.',
	),
	array(
		'id' => 'table-gen-tracking-source-transactions',
		'title' => '5. Tracking seluruh record tbl_pembelian dan tbl_penjualan',
		'key' => 'source_transactions',
		'export' => 'generate_source_transactions',
		'headers_key' => 'source_headers',
		'empty' => 'Tidak ada record tbl_pembelian atau tbl_penjualan pada bulan ini.',
	),
);
?>
<div class="gen-stock-bulanan-tracking mt-4">
	<h4>Rekap Tracking Persediaan — <?php echo htmlspecialchars($tracking_month_label, ENT_QUOTES, 'UTF-8'); ?></h4>
	<p class="small text-muted">ID pada kolom tracking adalah ID record sumber yang memproses setiap baris persediaan. Jika ada beberapa transaksi, setiap ID tersimpan di kolom bernomor terpisah.</p>
	<p class="small text-muted">Perbandingan menampilkan total jumlah tbl_pembelian terhadap nilai beli persediaan per nama, HPP, dan satuan. Nilai beli persediaan juga dapat mencakup sumber produksi pada proses Generate.</p>
	<?php foreach ($tracking_tables as $table) {
		$rows = isset($tracking_report[$table['key']]) && is_array($tracking_report[$table['key']])
			? $tracking_report[$table['key']]
			: array();
		$headers_key = isset($table['headers_key']) ? $table['headers_key'] : 'headers';
		$headers = isset($tracking_report[$headers_key]) && is_array($tracking_report[$headers_key])
			? $tracking_report[$headers_key]
			: $tracking_headers;
	?>
		<section class="mb-4">
			<div class="d-flex justify-content-between align-items-center flex-wrap">
				<h5><?php echo htmlspecialchars($table['title'], ENT_QUOTES, 'UTF-8'); ?> <span class="badge badge-secondary"><?php echo count($rows); ?></span></h5>
				<button type="button" class="btn btn-sm btn-success btn-gen-proses-excel mb-2"
					data-jenis="<?php echo htmlspecialchars($table['export'], ENT_QUOTES, 'UTF-8'); ?>"
					title="Cetak tabel ini ke Excel">
					<i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
				</button>
			</div>
			<div class="table-responsive">
				<table id="<?php echo htmlspecialchars($table['id'], ENT_QUOTES, 'UTF-8'); ?>"
					class="table table-bordered table-striped table-sm persediaan-tab-dt gen-stock-bulanan-dt"
					style="width:100%;" data-order-col="1" data-fixed-left="0"
					data-empty-msg="<?php echo htmlspecialchars($table['empty'], ENT_QUOTES, 'UTF-8'); ?>">
					<thead><tr>
						<?php foreach ($headers as $header) { ?>
							<th><?php echo htmlspecialchars((string) $header, ENT_QUOTES, 'UTF-8'); ?></th>
						<?php } ?>
					</tr></thead>
					<tbody>
						<?php foreach ($rows as $row) { ?>
							<tr>
								<?php foreach ($headers as $column => $header) { ?>
									<td><?php echo htmlspecialchars(isset($row[$column]) ? (string) $row[$column] : '', ENT_QUOTES, 'UTF-8'); ?></td>
								<?php } ?>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</section>
		<?php if ($table['id'] === 'table-gen-tracking-source-transactions') {
			$manual_compare_summary = isset($tracking_report['manual_compare_summary']) && is_array($tracking_report['manual_compare_summary'])
				? $tracking_report['manual_compare_summary']
				: array();
			$summary_available = !empty($manual_compare_summary['available']);
			$summary_table = isset($manual_compare_summary['table']) ? (string) $manual_compare_summary['table'] : '';
			$total_manual = isset($manual_compare_summary['total_manual']) ? $manual_compare_summary['total_manual'] : array();
			$total_app = isset($manual_compare_summary['total_app']) ? $manual_compare_summary['total_app'] : array();
			$total_diff = isset($manual_compare_summary['total_diff']) ? $manual_compare_summary['total_diff'] : array();
			$mismatch_records = isset($manual_compare_summary['mismatch_records']) ? $manual_compare_summary['mismatch_records'] : array();
			$summary_fields = array(
				'sa' => 'SA',
				'beli' => 'Beli',
				'total_10' => 'Total_10',
				'nilai_persediaan' => 'Saldo Akhir (Nilai Persediaan)',
			);
		?>
		<section class="mb-4" id="section-manual-compare-summary">
			<div class="d-flex justify-content-between align-items-center flex-wrap">
				<h5><i class="fas fa-balance-scale text-primary mr-1"></i> Ringkasan Perbedaan File Excel/Manual vs Persediaan</h5>
				<button type="button" id="btn-export-manual-compare-summary" class="btn btn-sm btn-success mb-2">
					<i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
				</button>
			</div>
			<?php if (!$summary_available) { ?>
				<div class="alert alert-warning small mb-2">
					Belum ada hasil Compare Manual — Persediaan tersimpan untuk bulan <strong><?php echo htmlspecialchars($tracking_month_label, ENT_QUOTES, 'UTF-8'); ?></strong>.
					Jalankan <strong>Compare</strong> pada tab Compare Data Manual — Online terlebih dahulu.
				</div>
			<?php } else { ?>
				<p class="small text-muted mb-2">
					Sumber tabel manual: <code><?php echo htmlspecialchars($summary_table, ENT_QUOTES, 'UTF-8'); ?></code>
					— Bulan proses: <strong><?php echo htmlspecialchars($tracking_month_label, ENT_QUOTES, 'UTF-8'); ?></strong>
				</p>
			<?php } ?>
			<div class="table-responsive">
				<table id="table-gen-manual-compare-summary"
					class="table table-bordered table-striped table-sm persediaan-tab-dt gen-stock-bulanan-dt"
					style="width:100%;" data-order-col="0" data-fixed-left="0">
					<thead><tr>
						<th>Kolom</th>
						<th>Total Manual/Excel</th>
						<th>Total Tabel Persediaan</th>
						<th>Selisih Total</th>
						<th>Jumlah Record Berbeda</th>
						<th>Status</th>
						<th>Total Penjualan Semua Unit (Rp)</th>
					</tr></thead>
					<tbody>
						<?php foreach ($summary_fields as $field => $label) {
							$manual_value = isset($total_manual[$field]) ? (float) $total_manual[$field] : 0.0;
							$app_value = isset($total_app[$field]) ? (float) $total_app[$field] : 0.0;
							$diff_value = isset($total_diff[$field]) ? (float) $total_diff[$field] : ($manual_value - $app_value);
							$mismatch_count = isset($mismatch_records[$field]) ? (int) $mismatch_records[$field] : 0;
							$is_mismatch = $summary_available && (abs($diff_value) >= 0.0001 || $mismatch_count > 0);
						?>
						<tr>
							<td><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></td>
							<td <?php echo $is_mismatch ? 'class="compare-cell-mismatch"' : ''; ?>><?php echo number_format($manual_value, $field === 'nilai_persediaan' ? 2 : 4, ',', '.'); ?></td>
							<td <?php echo $is_mismatch ? 'class="compare-cell-mismatch"' : ''; ?>><?php echo number_format($app_value, $field === 'nilai_persediaan' ? 2 : 4, ',', '.'); ?></td>
							<td <?php echo $is_mismatch ? 'class="compare-cell-mismatch"' : ''; ?>><?php echo number_format($diff_value, $field === 'nilai_persediaan' ? 2 : 4, ',', '.'); ?></td>
							<td <?php echo $mismatch_count > 0 ? 'class="compare-cell-mismatch"' : ''; ?>><?php echo $mismatch_count; ?> record</td>
							<td><span class="badge <?php echo $is_mismatch ? 'badge-warning' : 'badge-success'; ?>"><?php echo $is_mismatch ? 'ADA PERBEDAAN' : 'SESUAI'; ?></span></td>
							<td>—</td>
						</tr>
						<?php } ?>
						<tr class="table-info">
							<td><strong>Total Penjualan Semua Unit</strong></td>
							<td>—</td>
							<td>—</td>
							<td>—</td>
							<td>—</td>
							<td><span class="badge badge-info">TOTAL BULAN</span></td>
							<td class="text-right">
								<?php if (!empty($total_sales_all_units['available'])) { ?>
									<strong><?php echo number_format((float) (isset($total_sales_all_units['total']) ? $total_sales_all_units['total'] : 0), 2, ',', '.'); ?></strong>
									<br><small><?php echo (int) (isset($total_sales_all_units['records']) ? $total_sales_all_units['records'] : 0); ?> transaksi</small>
								<?php } else { ?>
									<span class="text-muted">Data tidak tersedia</span>
								<?php } ?>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</section>
		<?php } ?>
	<?php } ?>
</div>
