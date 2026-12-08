<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Persediaan extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		is_login();
		$this->load->model(array('Persediaan_model', 'Sys_konsumen_model'));
		$this->load->library('form_validation');
		$this->load->library('datatables');
		$this->load->helper(array('pembelian_persediaan', 'menu_tab_access', 'login_security'));
	}

	public function ajax_tracking_data_barang()
	{
		$request = $this->input->get(NULL, TRUE);
		$draw = isset($request['draw']) ? max(0, (int) $request['draw']) : 0;
		$start = isset($request['start']) ? max(0, (int) $request['start']) : 0;
		$length = isset($request['length']) ? (int) $request['length'] : 10;
		$length = ($length < 1) ? 10 : min($length, 100);
		$search = '';
		if (isset($request['search']) && is_array($request['search']) && isset($request['search']['value'])) {
			$search = trim((string) $request['search']['value']);
		}
		try {
			$month = $this->tracking_data_barang_normalize_month(isset($request['bulan_persediaan']) ? $request['bulan_persediaan'] : '');
		} catch (InvalidArgumentException $e) {
			$this->output->set_status_header(400)->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(array('error' => $e->getMessage())));
			return;
		}
		$order_fields = array(
			1 => 'nama_barang',
			2 => 'satuan',
			3 => 'hpp_persediaan',
			4 => 'saldo_awal',
			5 => 'total_beli',
			6 => 'nilai_beli',
			7 => 'total_penjualan',
			8 => 'nilai_penjualan',
			9 => 'saldo_akhir',
		);
		$order_specs = array();
		if (isset($request['order']) && is_array($request['order'])) {
			foreach ($request['order'] as $order) {
				if (!is_array($order) || !isset($order['column'])) {
					continue;
				}
				$order_column = (int) $order['column'];
				if (!isset($order_fields[$order_column])) {
					continue;
				}
				$order_specs[] = array(
					'field' => $order_fields[$order_column],
					'direction' => isset($order['dir']) && is_string($order['dir']) && strtolower($order['dir']) === 'desc' ? 'desc' : 'asc',
				);
			}
			if (!$is_mode_data_dasar_des2025) {
				foreach ($rows_sumber as $source_row) {
					$source_stock = $this->parse_angka_persediaan(
						isset($source_row->total_10) ? $source_row->total_10 : 0
					);
					if ($source_stock < -0.0000001) {
						return array(
							'ok' => false,
							'message' => 'Generate ' . $label_target . ' dihentikan: saldo sumber '
								. $label_sumber . ' masih memiliki total_10 negatif pada persediaan id='
								. (isset($source_row->id) ? (int) $source_row->id : 0)
								. ' (' . $this->format_angka_persediaan($source_stock)
								. '). Generate ulang bulan sumber setelah perbaikan penjualan; saldo negatif tidak disalin.',
							'deleted' => 0,
							'bulan_target' => $bulan_target,
							'bulan_sumber' => $bulan_sumber_key,
							'label_sumber' => $label_sumber,
							'label_target' => $label_target,
							'mode_data_dasar' => $is_mode_data_dasar_des2025,
							'rows' => array(),
						);
					}
				}
			}
		}
		if (empty($order_specs)) {
			$order_specs[] = array('field' => 'nama_barang', 'direction' => 'asc');
		}

		try {
			$this->tracking_data_barang_assert_schema();
			$groups = $this->tracking_data_barang_get_groups('', null, null, $month);
			$all_rows = $this->tracking_data_barang_build_summary_rows($groups['rows'], $month);
			$rows = array();
			$attention_count = 0;
			$excluded_count = 0;
			$totals = array(
				'saldo_awal' => 0,
				'total_beli' => 0,
				'saldo_akhir' => 0,
			);
			foreach ($all_rows as $row) {
				if ((float) $row['saldo_akhir'] < 0) {
					$attention_count++;
				}
				if ($this->tracking_data_barang_is_unstocked_negative($row)) {
					$excluded_count++;
					continue;
				}
				if ($search !== ''
					&& stripos($row['nama_barang'], $search) === FALSE
					&& stripos($row['satuan'], $search) === FALSE) {
					continue;
				}
				$rows[] = $row;
				$totals['saldo_awal'] += (float) $row['saldo_awal'];
				$totals['total_beli'] += (float) $row['total_beli'];
				$totals['saldo_akhir'] += (float) $row['saldo_akhir'];
			}
			$filtered_count = count($rows);
			usort($rows, function ($left, $right) use ($order_specs) {
				foreach ($order_specs as $order_spec) {
					$left_value = $left[$order_spec['field']];
					$right_value = $right[$order_spec['field']];
					if (is_numeric($left_value) && is_numeric($right_value)) {
						$comparison = ((float) $left_value < (float) $right_value) ? -1 : (((float) $left_value > (float) $right_value) ? 1 : 0);
					} else {
						$comparison = strcasecmp((string) $left_value, (string) $right_value);
					}
					if ($comparison !== 0) {
						return $order_spec['direction'] === 'desc' ? -$comparison : $comparison;
					}
				}

				$name_comparison = strcasecmp($left['nama_barang'], $right['nama_barang']);
				if ($name_comparison !== 0) {
					return $name_comparison;
				}
				$unit_comparison = strcasecmp($left['satuan'], $right['satuan']);
				if ($unit_comparison !== 0) {
					return $unit_comparison;
				}
				return ((float) $left['hpp_persediaan'] < (float) $right['hpp_persediaan'])
					? -1
					: (((float) $left['hpp_persediaan'] > (float) $right['hpp_persediaan']) ? 1 : 0);
			});
			$rows = array_slice($rows, $start, $length);

			$this->output
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(array(
					'draw' => $draw,
					'recordsTotal' => count($all_rows) - $excluded_count,
					'recordsFiltered' => $filtered_count,
					'attentionCount' => $attention_count,
					'excludedAttentionCount' => $excluded_count,
					'totals' => $totals,
					'data' => $rows,
				)));
		} catch (Throwable $e) {
			log_message('error', 'Tracking persediaan gagal dimuat: ' . $e->getMessage());
			$this->output
				->set_status_header(500)
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(array(
					'draw' => $draw,
					'recordsTotal' => 0,
					'recordsFiltered' => 0,
					'data' => array(),
					'error' => 'Data tracking tidak dapat dimuat. Silakan periksa log aplikasi.',
				)));
		}
	}

	public function ajax_tracking_data_barang_attention()
	{
		try {
			$month = $this->tracking_data_barang_normalize_month($this->input->get('bulan_persediaan', TRUE));
			$this->tracking_data_barang_assert_schema();
			$groups = $this->tracking_data_barang_get_groups('', null, null, $month);
			$summary_rows = $this->tracking_data_barang_build_summary_rows($groups['rows'], $month);
			$attention_rows = array();
			foreach ($summary_rows as $row) {
				if ((float) $row['saldo_akhir'] >= 0) {
					continue;
				}
				$row['dikeluarkan_dari_tracking'] = $this->tracking_data_barang_is_unstocked_negative($row);
				if ($row['saldo_awal'] <= 0 && $row['total_beli'] <= 0 && $row['total_penjualan'] > 0) {
					$row['status_pengecekan'] = 'Penjualan bulan ini tanpa stok awal/pembelian tersedia';
				} elseif ($row['saldo_awal'] <= 0 && $row['total_beli'] <= 0) {
					$row['status_pengecekan'] = 'Saldo awal minus; telusuri transaksi bulan sebelumnya';
				} else {
					$row['status_pengecekan'] = 'Penjualan melebihi stok tersedia';
				}
				$attention_rows[] = $row;
			}
			$this->output
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(array(
					'bulan_persediaan' => $month,
					'attentionCount' => count($attention_rows),
					'excludedAttentionCount' => count(array_filter($attention_rows, function ($row) {
						return $row['dikeluarkan_dari_tracking'];
					})),
					'data' => $attention_rows,
				)));
		} catch (InvalidArgumentException $e) {
			$this->output->set_status_header(400)->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(array('error' => $e->getMessage())));
		} catch (Throwable $e) {
			log_message('error', 'Daftar saldo minus tracking gagal dimuat: ' . $e->getMessage());
			$this->output->set_status_header(500)->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(array('error' => 'Daftar pengecekan saldo minus tidak dapat dimuat. Silakan periksa log aplikasi.')));
		}
	}

	public function ajax_tracking_data_barang_detail()
	{
		$nama_barang = (string) $this->input->get('nama_barang', FALSE);
		$satuan = (string) $this->input->get('satuan', FALSE);
		$hpp = $this->input->get('hpp_persediaan', TRUE);
		$include_all_months = $this->input->get('all_months', TRUE) === '1';
		try {
			$month = $this->tracking_data_barang_normalize_month($this->input->get('bulan_persediaan', TRUE));
		} catch (InvalidArgumentException $e) {
			$this->output->set_status_header(400)->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(array('error' => $e->getMessage())));
			return;
		}
		if ($nama_barang === '' || !is_numeric($hpp)) {
			$this->output->set_status_header(400);
			$this->output->set_content_type('application/json', 'utf-8');
			$this->output->set_output(json_encode(array('error' => 'Nama barang dan HPP persediaan wajib diisi.')));
			return;
		}
		$hpp = round((float) $hpp, 4);

		try {
			$this->tracking_data_barang_assert_schema();
			$bounds = $this->tracking_data_barang_month_bounds($month);
			$exists = $this->db->query(
				"SELECT 1 FROM `persediaan`
				 WHERE LOWER(`namabarang`) = LOWER(?) AND LOWER(`satuan`) = LOWER(?)
				 AND CAST(COALESCE(NULLIF(TRIM(`hpp`), ''), '0') AS DECIMAL(18,4)) = ?
				 AND `tanggal_beli` < ?
				 LIMIT 1",
				array($nama_barang, $satuan, $hpp, $bounds['end'])
			)->row();
			if (!$exists) {
				$this->output->set_status_header(404);
				$this->output->set_content_type('application/json', 'utf-8');
				$this->output->set_output(json_encode(array('error' => 'Barang persediaan tidak ditemukan.')));
				return;
			}

			$this->output
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode($this->tracking_data_barang_get_history($nama_barang, $satuan, $hpp, $month, $include_all_months)));
		} catch (Throwable $e) {
			log_message('error', 'Detail tracking persediaan gagal dimuat: ' . $e->getMessage());
			$this->output
				->set_status_header(500)
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(array('error' => 'Riwayat tracking tidak dapat dimuat. Silakan periksa log aplikasi.')));
		}
	}

	public function excel_tracking_data_barang()
	{
		$this->load->helper('persediaan_display');
		$search = trim((string) $this->input->get('search', TRUE));
		try {
			$month = $this->tracking_data_barang_normalize_month($this->input->get('bulan_persediaan', TRUE));
			$this->tracking_data_barang_assert_schema();
			$groups = $this->tracking_data_barang_get_groups('', null, null, $month);
			$summary_rows = $this->tracking_data_barang_build_summary_rows($groups['rows'], $month);
		} catch (Throwable $e) {
			log_message('error', 'Export tracking persediaan gagal: ' . $e->getMessage());
			show_error('Data tracking tidak dapat diekspor. Silakan periksa log aplikasi.', 500);
			return;
		}

		$filename = 'Tracking_Data_Barang_' . date('Ymd_His') . '.xls';
		header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Pragma: no-cache');
		header('Expires: 0');

		echo '<html><head><meta charset="UTF-8"><style>';
		echo 'body{font-family:Arial,sans-serif;font-size:11px;color:#222}table{border-collapse:collapse;width:100%;margin:8px 0 18px}th,td{border:1px solid #c9d2dc;padding:5px 7px;vertical-align:top}th{background:#24476b;color:#fff;text-align:center}.item-title td{background:#e8f1fb;font-weight:bold;font-size:13px}.opening-total td{background:#d9edf7;font-weight:bold}.purchase-total td{background:#d4edda;font-weight:bold}.sales-total td{background:#e2e3e5;font-weight:bold}.balance-total td{background:#fff3cd;font-weight:bold}.text-right{text-align:right}.muted{color:#666}';
		echo '</style></head><body>';
		echo '<h2>Tracking Data Barang Persediaan</h2>';
		echo '<div class="muted">Periode: ' . htmlspecialchars($month, ENT_QUOTES, 'UTF-8') . '</div>';
		$negative_count = 0;
		$excluded_count = 0;
		$visible_rows = array();
		foreach ($summary_rows as $row) {
			if ((float) $row['saldo_akhir'] < 0) {
				$negative_count++;
			}
			if ($this->tracking_data_barang_is_unstocked_negative($row)) {
				$excluded_count++;
				continue;
			}
			if ($search !== ''
				&& stripos($row['nama_barang'], $search) === FALSE
				&& stripos($row['satuan'], $search) === FALSE) {
				continue;
			}
			$visible_rows[] = $row;
		}
		if ($negative_count > 0) {
			echo '<div class="muted">Saldo minus untuk pengecekan manual: ' . (int) $negative_count
				. '; dikeluarkan dari ringkasan karena tanpa stok awal/pembelian yang tersedia: ' . (int) $excluded_count . '.</div>';
		}
		if ($search !== '') {
			echo '<div class="muted">Pencarian nama barang/satuan: ' . htmlspecialchars($search, ENT_QUOTES, 'UTF-8') . '</div>';
		}
		echo '<table><thead><tr><th>No</th><th>Nama Barang</th><th>Satuan</th><th>HPP Persediaan</th><th>Saldo Awal</th><th>Total Beli</th><th>Nominal Beli</th><th>Total Penjualan</th><th>Nominal Penjualan</th><th>Sisa Saldo</th></tr></thead><tbody>';
		foreach ($visible_rows as $index => $group) {
			$history = $this->tracking_data_barang_get_history($group['nama_barang'], $group['satuan'], $group['hpp_persediaan'], $month);
			$totals = $history['totals'];
			echo '<tr class="item-title"><td>' . (int) ($index + 1) . '</td><td>' . htmlspecialchars((string) $group['nama_barang'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars((string) $group['satuan'], ENT_QUOTES, 'UTF-8') . '</td><td class="text-right">' . $this->tracking_excel_number($totals['hpp_persediaan']) . '</td><td class="text-right">' . $this->tracking_excel_number($totals['saldo_awal']) . '</td><td class="text-right">' . $this->tracking_excel_number($totals['total_beli']) . '</td><td class="text-right">' . $this->tracking_excel_number($totals['nilai_beli']) . '</td><td class="text-right">' . $this->tracking_excel_number($totals['total_penjualan']) . '</td><td class="text-right">' . $this->tracking_excel_number($totals['nilai_penjualan']) . '</td><td class="text-right">' . $this->tracking_excel_number($totals['saldo_akhir']) . '</td></tr>';
			echo '<tr><td></td><td colspan="9"><table><thead><tr><th>Tanggal</th><th>Jenis Transaksi</th><th>Referensi</th><th>Jumlah</th><th>Harga Satuan / HPP</th><th>Nominal</th></tr></thead><tbody>';
			foreach ($history['saldo_awal'] as $event) {
				$this->tracking_excel_event_row($event, 'Saldo Awal');
			}
			$this->tracking_excel_total_row('opening-total', 'Total Saldo Awal', $totals['saldo_awal'], $totals['nilai_saldo_awal']);
			foreach ($history['pembelian'] as $event) {
				$this->tracking_excel_event_row($event, 'Pembelian');
			}
			$this->tracking_excel_total_row('purchase-total', 'Total Pembelian', $totals['total_beli'], $totals['nilai_beli']);
			foreach ($history['penjualan'] as $event) {
				$this->tracking_excel_event_row($event, 'Penjualan');
			}
			$this->tracking_excel_total_row('sales-total', 'Total Penjualan', $totals['total_penjualan'], $totals['nilai_penjualan']);
			$this->tracking_excel_total_row('balance-total', 'Saldo Akhir (SA + Pembelian - Penjualan)', $totals['saldo_akhir'], $totals['nilai_saldo_akhir'], $totals['hpp_persediaan']);
			echo '</tbody></table></td></tr>';
		}
		echo '</tbody></table></body></html>';
	}

	private function tracking_data_barang_assert_schema()
	{
		$required = array(
			'persediaan' => array('id', 'uuid_persediaan', 'namabarang', 'satuan', 'sa', 'hpp', 'tanggal_beli'),
			'tbl_pembelian' => array('id', 'uraian', 'satuan', 'jumlah', 'tgl_po', 'harga_satuan'),
			'tbl_penjualan' => array('id', 'nama_barang', 'satuan', 'jumlah', 'tgl_jual', 'harga_satuan'),
		);
		foreach ($required as $table => $fields) {
			if (!$this->db->table_exists($table)) {
				throw new RuntimeException('Tabel ' . $table . ' tidak ditemukan.');
			}
			foreach ($fields as $field) {
				if (!$this->db->field_exists($field, $table)) {
					throw new RuntimeException('Kolom ' . $table . '.' . $field . ' tidak ditemukan.');
				}
			}
		}
	}

	private function tracking_data_barang_normalize_month($month)
	{
		$month = trim((string) $month);
		if ($month === '') {
			return date('Y-m');
		}
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
			throw new InvalidArgumentException('Bulan tracking harus menggunakan format YYYY-MM.');
		}
		return $month;
	}

	private function tracking_data_barang_is_unstocked_negative($row)
	{
		return (float) $row['saldo_akhir'] < 0
			&& (float) $row['saldo_awal'] <= 0
			&& (float) $row['total_beli'] <= 0;
	}

	private function tracking_data_barang_month_bounds($month)
	{
		$start = $month . '-01';
		$start_timestamp = strtotime($start);
		if ($start_timestamp === false) {
			throw new InvalidArgumentException('Bulan tracking tidak valid.');
		}
		return array(
			'start' => $start,
			'end' => date('Y-m-d', strtotime('+1 month', $start_timestamp)),
		);
	}

	private function tracking_data_barang_get_groups($search = '', $start = null, $length = null, $month = null)
	{
		$month = $this->tracking_data_barang_normalize_month($month);
		$bounds = $this->tracking_data_barang_month_bounds($month);
		$hpp_group_sql = "CAST(COALESCE(NULLIF(TRIM(`hpp`), ''), '0') AS DECIMAL(18,4))";
		$base_where = " WHERE `namabarang` IS NOT NULL AND `namabarang` <> '' AND `tanggal_beli` < ?";
		$base_bindings = array($bounds['end']);
		$filtered_where = $base_where;
		$filtered_bindings = $base_bindings;
		if ($search !== '') {
			$filtered_where .= " AND (LOWER(`namabarang`) LIKE LOWER(?) OR LOWER(`satuan`) LIKE LOWER(?))";
			$filtered_bindings[] = '%' . $search . '%';
			$filtered_bindings[] = '%' . $search . '%';
		}

		$total_count = $this->db->query(
			"SELECT COUNT(*) AS `jumlah` FROM (
				SELECT 1 FROM `persediaan` {$base_where}
				GROUP BY LOWER(`namabarang`), LOWER(`satuan`), {$hpp_group_sql}
			) AS `tracking_groups`",
			$base_bindings
		)->row();
		$filtered_count = $this->db->query(
			"SELECT COUNT(*) AS `jumlah` FROM (
				SELECT 1 FROM `persediaan` {$filtered_where}
				GROUP BY LOWER(`namabarang`), LOWER(`satuan`), {$hpp_group_sql}
			) AS `tracking_groups`",
			$filtered_bindings
		)->row();

		$sql = "SELECT MIN(`namabarang`) AS `namabarang`, MIN(`satuan`) AS `satuan`,
				LOWER(`namabarang`) AS `normalized_name`, LOWER(`satuan`) AS `normalized_unit`, {$hpp_group_sql} AS `hpp`
			FROM `persediaan` {$filtered_where}
			GROUP BY LOWER(`namabarang`), LOWER(`satuan`), {$hpp_group_sql}
			ORDER BY `namabarang` ASC, `satuan` ASC, `hpp` ASC";
		if ($start !== null && $length !== null) {
			$sql .= ' LIMIT ' . max(0, (int) $length) . ' OFFSET ' . max(0, (int) $start);
		}
		$rows = $this->db->query($sql, $filtered_bindings)->result();
		return array(
			'total' => (int) ($total_count ? $total_count->jumlah : 0),
			'filtered' => (int) ($filtered_count ? $filtered_count->jumlah : 0),
			'rows' => $rows,
		);
	}

	private function tracking_data_barang_group_key($nama_barang, $satuan, $hpp)
	{
		$nama_barang = (string) $nama_barang;
		$satuan = (string) $satuan;
		return strlen($nama_barang) . ':' . $nama_barang . strlen($satuan) . ':' . $satuan . number_format(round((float) $hpp, 4), 4, '.', '');
	}

	private function tracking_data_barang_build_summary_rows($groups, $month)
	{
		$this->load->helper('persediaan_display');
		$bounds = $this->tracking_data_barang_month_bounds($month);
		$rows = array();
		$group_indexes = array();
		foreach ($groups as $group) {
			$key = $this->tracking_data_barang_group_key($group->normalized_name, $group->normalized_unit, $group->hpp);
			$group_indexes[$key] = count($rows);
			$rows[] = array(
				'nama_barang' => (string) $group->namabarang,
				'satuan' => (string) $group->satuan,
				'hpp_persediaan' => (float) $group->hpp,
				'saldo_awal' => 0,
				'nilai_saldo_awal' => 0,
				'total_beli' => 0,
				'nilai_beli' => 0,
				'total_penjualan' => 0,
				'nilai_penjualan' => 0,
				'saldo_akhir' => 0,
				'nilai_saldo_akhir' => 0,
				'_normalized_name' => (string) $group->normalized_name,
				'_normalized_unit' => (string) $group->normalized_unit,
			);
		}

		$inventory_uuid_spop = $this->db->field_exists('uuid_spop', 'persediaan') ? '`uuid_spop`' : 'NULL';
		$inventory_rows = $this->db->query(
			"SELECT `id`, LOWER(`namabarang`) AS `normalized_name`, LOWER(`satuan`) AS `normalized_unit`,
				`uuid_persediaan`, {$inventory_uuid_spop} AS `uuid_spop`, `tanggal_beli`, `sa`,
				CAST(COALESCE(NULLIF(TRIM(`hpp`), ''), '0') AS DECIMAL(18,4)) AS `hpp_group`
			 FROM `persediaan` WHERE `namabarang` IS NOT NULL AND `namabarang` <> '' AND `tanggal_beli` < ?
			 ORDER BY `tanggal_beli` ASC, `id` ASC",
			array($bounds['end'])
		)->result_array();
		$uuid_group_indexes = array();
		$stock_baselines = array();
		foreach ($inventory_rows as $inventory) {
			$key = $this->tracking_data_barang_group_key($inventory['normalized_name'], $inventory['normalized_unit'], $inventory['hpp_group']);
			if (!isset($group_indexes[$key])) {
				continue;
			}
			$index = $group_indexes[$key];
			$uuid = isset($inventory['uuid_persediaan']) ? (string) $inventory['uuid_persediaan'] : '';
			if (trim($uuid) !== '') {
				if (!isset($uuid_group_indexes[$uuid])) {
					$uuid_group_indexes[$uuid] = array();
				}
				$uuid_group_indexes[$uuid][$key] = $index;
				$identity = 'uuid:' . $uuid;
			} else {
				$uuid_spop = isset($inventory['uuid_spop']) ? trim((string) $inventory['uuid_spop']) : '';
				$identity = $uuid_spop !== '' ? 'spop:' . $uuid_spop : 'row:' . (int) $inventory['id'];
			}

			$quantity = max(0, persediaan_parse_angka(isset($inventory['sa']) ? $inventory['sa'] : 0));
			if (!isset($stock_baselines[$key])) {
				$stock_baselines[$key] = array();
			}
			if (!isset($stock_baselines[$key][$identity])) {
				$stock_baselines[$key][$identity] = array('quantity' => 0, 'date' => '');
			}
			$stock_date = (string) $inventory['tanggal_beli'];
			if ($quantity > 0 && (
				$stock_baselines[$key][$identity]['quantity'] <= 0
				|| ($stock_baselines[$key][$identity]['date'] !== '' && $stock_date < $stock_baselines[$key][$identity]['date'])
			)) {
				$stock_baselines[$key][$identity] = array('quantity' => $quantity, 'date' => $stock_date);
			}
		}
		foreach ($stock_baselines as $key => $baselines) {
			$index = $group_indexes[$key];
			foreach ($baselines as $baseline) {
				$rows[$index]['saldo_awal'] += $baseline['quantity'];
			}
		}

		$purchase_uuid = $this->db->field_exists('uuid_persediaan', 'tbl_pembelian') ? '`uuid_persediaan`' : 'NULL';
		$purchase_total = $this->db->field_exists('harga_total', 'tbl_pembelian') ? '`harga_total`' : 'NULL';
		$purchase_rows = $this->db->query(
			"SELECT LOWER(`uraian`) AS `normalized_name`, LOWER(`satuan`) AS `normalized_unit`,
				{$purchase_uuid} AS `uuid_persediaan`, `tgl_po` AS `tanggal`,
				`jumlah`, `harga_satuan`, {$purchase_total} AS `harga_total`
			 FROM `tbl_pembelian` WHERE `tgl_po` < ?",
			array($bounds['end'])
		)->result_array();
		foreach ($purchase_rows as $purchase) {
			$uuid = isset($purchase['uuid_persediaan']) ? (string) $purchase['uuid_persediaan'] : '';
			if (trim($uuid) !== '') {
				$candidate_indexes = isset($uuid_group_indexes[$uuid]) ? array_values($uuid_group_indexes[$uuid]) : array();
			} else {
				$price = persediaan_parse_angka(isset($purchase['harga_satuan']) ? $purchase['harga_satuan'] : 0);
				$key = $this->tracking_data_barang_group_key($purchase['normalized_name'], $purchase['normalized_unit'], $price);
				$candidate_indexes = isset($group_indexes[$key]) ? array($group_indexes[$key]) : array();
			}
			$quantity = persediaan_parse_angka(isset($purchase['jumlah']) ? $purchase['jumlah'] : 0);
			$unit_price = persediaan_parse_angka(isset($purchase['harga_satuan']) ? $purchase['harga_satuan'] : 0);
			$amount = isset($purchase['harga_total']) && $purchase['harga_total'] !== null
				? persediaan_parse_angka($purchase['harga_total'])
				: $quantity * $unit_price;
			$is_current_month = substr((string) $purchase['tanggal'], 0, 7) === $month;
			foreach ($candidate_indexes as $index) {
				if ($rows[$index]['_normalized_name'] !== (string) $purchase['normalized_name']
					|| $rows[$index]['_normalized_unit'] !== (string) $purchase['normalized_unit']) {
					continue;
				}
				if ($is_current_month) {
					$rows[$index]['total_beli'] += $quantity;
					$rows[$index]['nilai_beli'] += $amount;
				} else {
					$rows[$index]['saldo_awal'] += $quantity;
				}
			}
		}

		$sales_uuid = $this->db->field_exists('uuid_persediaan', 'tbl_penjualan') ? '`uuid_persediaan`' : 'NULL';
		$sales_hpp = $this->db->field_exists('hpp_persediaan', 'tbl_penjualan') ? '`hpp_persediaan`' : 'NULL';
		$sales_total = $this->db->field_exists('total_nominal', 'tbl_penjualan') ? '`total_nominal`' : 'NULL';
		$sales_rows = $this->db->query(
			"SELECT LOWER(`nama_barang`) AS `normalized_name`, LOWER(`satuan`) AS `normalized_unit`,
				{$sales_uuid} AS `uuid_persediaan`, {$sales_hpp} AS `hpp_persediaan`,
				`tgl_jual` AS `tanggal`, `jumlah`, `harga_satuan`, {$sales_total} AS `total_nominal`
			 FROM `tbl_penjualan` WHERE `tgl_jual` < ?",
			array($bounds['end'])
		)->result_array();
		foreach ($sales_rows as $sale) {
			$uuid = isset($sale['uuid_persediaan']) ? (string) $sale['uuid_persediaan'] : '';
			if (trim($uuid) !== '') {
				$candidate_indexes = isset($uuid_group_indexes[$uuid]) ? array_values($uuid_group_indexes[$uuid]) : array();
			} elseif (isset($sale['hpp_persediaan']) && trim((string) $sale['hpp_persediaan']) !== '') {
				$hpp = persediaan_parse_angka($sale['hpp_persediaan']);
				$key = $this->tracking_data_barang_group_key($sale['normalized_name'], $sale['normalized_unit'], $hpp);
				$candidate_indexes = isset($group_indexes[$key]) ? array($group_indexes[$key]) : array();
			} else {
				$candidate_indexes = array();
			}
			$quantity = persediaan_parse_angka(isset($sale['jumlah']) ? $sale['jumlah'] : 0);
			$unit_price = persediaan_parse_angka(isset($sale['harga_satuan']) ? $sale['harga_satuan'] : 0);
			$amount = isset($sale['total_nominal']) && $sale['total_nominal'] !== null
				? persediaan_parse_angka($sale['total_nominal'])
				: $quantity * $unit_price;
			$is_current_month = substr((string) $sale['tanggal'], 0, 7) === $month;
			foreach ($candidate_indexes as $index) {
				if ($rows[$index]['_normalized_name'] !== (string) $sale['normalized_name']
					|| $rows[$index]['_normalized_unit'] !== (string) $sale['normalized_unit']) {
					continue;
				}
				if ($is_current_month) {
					$rows[$index]['total_penjualan'] += $quantity;
					$rows[$index]['nilai_penjualan'] += $amount;
				} else {
					$rows[$index]['saldo_awal'] -= $quantity;
				}
			}
		}

		foreach ($rows as &$row) {
			$row['nilai_saldo_awal'] = $row['saldo_awal'] * $row['hpp_persediaan'];
			$row['saldo_akhir'] = $row['saldo_awal'] + $row['total_beli'] - $row['total_penjualan'];
			$row['nilai_saldo_akhir'] = $row['saldo_akhir'] * $row['hpp_persediaan'];
			unset($row['_normalized_name'], $row['_normalized_unit']);
		}
		unset($row);
		return $rows;
	}

	private function tracking_data_barang_get_group_uuids($nama_barang, $satuan, $hpp, $month)
	{
		$bounds = $this->tracking_data_barang_month_bounds($month);
		$rows = $this->db->query(
			"SELECT DISTINCT `uuid_persediaan` FROM `persediaan`
			 WHERE LOWER(`namabarang`) = LOWER(?) AND LOWER(`satuan`) = LOWER(?)
			 AND CAST(COALESCE(NULLIF(TRIM(`hpp`), ''), '0') AS DECIMAL(18,4)) = ?
			 AND `tanggal_beli` < ?
			 AND COALESCE(TRIM(`uuid_persediaan`), '') <> ''",
			array($nama_barang, $satuan, $hpp, $bounds['end'])
		)->result_array();
		$uuids = array();
		foreach ($rows as $row) {
			$uuid = trim((string) $row['uuid_persediaan']);
			if ($uuid !== '') {
				$uuids[] = $uuid;
			}
		}
		return array_values(array_unique($uuids));
	}

	private function tracking_data_barang_build_source_scope($table, $name_field, $unit_field, $nama_barang, $satuan, $hpp, $uuids)
	{
		$where = 'LOWER(`' . $name_field . '`) = LOWER(?) AND LOWER(`' . $unit_field . '`) = LOWER(?)';
		$bindings = array($nama_barang, $satuan);
		$has_uuid = $this->db->field_exists('uuid_persediaan', $table);
		$uuid_match = '1 = 0';
		if ($has_uuid && !empty($uuids)) {
			$placeholders = implode(', ', array_fill(0, count($uuids), 'BINARY ?'));
			$uuid_match = 'BINARY `uuid_persediaan` IN (' . $placeholders . ')';
			$bindings = array_merge($bindings, $uuids);
		}

		if ($table === 'tbl_pembelian') {
			$price_match = 'CAST(COALESCE(`harga_satuan`, 0) AS DECIMAL(18,4)) = ?';
			if ($has_uuid) {
				$where .= " AND ({$uuid_match} OR (COALESCE(TRIM(`uuid_persediaan`), '') = '' AND {$price_match}))";
			} else {
				$where .= ' AND ' . $price_match;
			}
			$bindings[] = $hpp;
		} else {
			$has_hpp = $this->db->field_exists('hpp_persediaan', $table);
			$hpp_match = $has_hpp
				? "(COALESCE(TRIM(CAST(`hpp_persediaan` AS CHAR)), '') <> '' AND CAST(`hpp_persediaan` AS DECIMAL(18,4)) = ?)"
				: '1 = 0';
			if ($has_uuid) {
				$where .= " AND ({$uuid_match} OR (COALESCE(TRIM(`uuid_persediaan`), '') = '' AND {$hpp_match}))";
			} else {
				$where .= ' AND ' . $hpp_match;
			}
			if ($has_hpp) {
				$bindings[] = $hpp;
			}
		}

		return array('where' => $where, 'bindings' => $bindings);
	}

	private function tracking_data_barang_get_history($nama_barang, $satuan, $hpp, $month, $include_all_months = FALSE)
	{
		$this->load->helper('persediaan_display');
		$hpp = round((float) $hpp, 4);
		$month = $this->tracking_data_barang_normalize_month($month);
		$bounds = $this->tracking_data_barang_month_bounds($month);
		$group = $this->db->query(
			"SELECT MIN(`namabarang`) AS `namabarang`, MIN(`satuan`) AS `satuan`,
				LOWER(`namabarang`) AS `normalized_name`, LOWER(`satuan`) AS `normalized_unit`,
				CAST(COALESCE(NULLIF(TRIM(`hpp`), ''), '0') AS DECIMAL(18,4)) AS `hpp`
			 FROM `persediaan`
			 WHERE LOWER(`namabarang`) = LOWER(?) AND LOWER(`satuan`) = LOWER(?)
			 AND CAST(COALESCE(NULLIF(TRIM(`hpp`), ''), '0') AS DECIMAL(18,4)) = ?
			 AND `tanggal_beli` < ?
			 GROUP BY LOWER(`namabarang`), LOWER(`satuan`), CAST(COALESCE(NULLIF(TRIM(`hpp`), ''), '0') AS DECIMAL(18,4))
			 LIMIT 1",
			array($nama_barang, $satuan, $hpp, $bounds['end'])
		)->row();
		if (!$group) {
			throw new RuntimeException('Barang persediaan tidak ditemukan untuk periode yang dipilih.');
		}
		$summary_rows = $this->tracking_data_barang_build_summary_rows(array($group), $month);
		$summary = $summary_rows[0];
		$uuids = $this->tracking_data_barang_get_group_uuids($nama_barang, $satuan, $hpp, $month);

		$purchase_amount = $this->db->field_exists('harga_total', 'tbl_pembelian')
			? 'COALESCE(`harga_total`, COALESCE(`jumlah`, 0) * COALESCE(`harga_satuan`, 0))'
			: '(COALESCE(`jumlah`, 0) * COALESCE(`harga_satuan`, 0))';
		$purchase_scope = $this->tracking_data_barang_build_source_scope('tbl_pembelian', 'uraian', 'satuan', $nama_barang, $satuan, $hpp, $uuids);
		$purchase_rows = $this->db->query(
			"SELECT `id`, `tgl_po` AS `tanggal`, `jumlah`, `harga_satuan`, {$purchase_amount} AS `nominal`
			 FROM `tbl_pembelian` WHERE {$purchase_scope['where']} AND `tgl_po` >= ? AND `tgl_po` < ?
			 ORDER BY `tgl_po` ASC, `id` ASC",
			array_merge($purchase_scope['bindings'], array($bounds['start'], $bounds['end']))
		)->result_array();

		$sales_amount = $this->db->field_exists('total_nominal', 'tbl_penjualan')
			? 'COALESCE(`total_nominal`, COALESCE(`jumlah`, 0) * COALESCE(`harga_satuan`, 0))'
			: '(COALESCE(`jumlah`, 0) * COALESCE(`harga_satuan`, 0))';
		$sales_scope = $this->tracking_data_barang_build_source_scope('tbl_penjualan', 'nama_barang', 'satuan', $nama_barang, $satuan, $hpp, $uuids);
		$sales_rows = $this->db->query(
			"SELECT `id`, `tgl_jual` AS `tanggal`, `jumlah`, `harga_satuan`, {$sales_amount} AS `nominal`
			 FROM `tbl_penjualan` WHERE {$sales_scope['where']} AND `tgl_jual` >= ? AND `tgl_jual` < ?
			 ORDER BY `tgl_jual` ASC, `id` ASC",
			array_merge($sales_scope['bindings'], array($bounds['start'], $bounds['end']))
		)->result_array();

		$saldo_awal = array();
		$pembelian = array();
		$penjualan = array();
		$totals = array(
			'saldo_awal' => $summary['saldo_awal'],
			'nilai_saldo_awal' => $summary['nilai_saldo_awal'],
			'total_beli' => $summary['total_beli'],
			'nilai_beli' => $summary['nilai_beli'],
			'total_penjualan' => $summary['total_penjualan'],
			'nilai_penjualan' => $summary['nilai_penjualan'],
			'saldo_akhir' => $summary['saldo_akhir'],
			'hpp_persediaan' => $summary['hpp_persediaan'],
			'nilai_saldo_akhir' => $summary['nilai_saldo_akhir'],
		);

		if ((float) $totals['saldo_awal'] != 0.0) {
			$saldo_awal[] = array(
				'tanggal' => $bounds['start'],
				'referensi' => 'Saldo awal bulan ' . $month,
				'jumlah' => $totals['saldo_awal'],
				'harga_satuan' => $hpp,
				'nominal' => $totals['nilai_saldo_awal'],
			);
		}
		foreach ($purchase_rows as $row) {
			$quantity = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
			$unit_price = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
			$amount = persediaan_parse_angka(isset($row['nominal']) ? $row['nominal'] : 0);
			$pembelian[] = array(
				'tanggal' => isset($row['tanggal']) ? $row['tanggal'] : '',
				'referensi' => 'Pembelian #' . (int) $row['id'],
				'jumlah' => $quantity,
				'harga_satuan' => $unit_price,
				'nominal' => $amount,
			);
		}
		foreach ($sales_rows as $row) {
			$quantity = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
			$unit_price = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
			$amount = persediaan_parse_angka(isset($row['nominal']) ? $row['nominal'] : 0);
			$penjualan[] = array(
				'tanggal' => isset($row['tanggal']) ? $row['tanggal'] : '',
				'referensi' => 'Penjualan #' . (int) $row['id'],
				'jumlah' => $quantity,
				'harga_satuan' => $unit_price,
				'nominal' => $amount,
			);
		}

		$result = array(
			'saldo_awal' => $saldo_awal,
			'pembelian' => $pembelian,
			'penjualan' => $penjualan,
			'totals' => $totals,
		);
		if ($include_all_months) {
			$all_history = array();
			$all_purchase_rows = $this->db->query(
				"SELECT `id`, `tgl_po` AS `tanggal`, `jumlah`, `harga_satuan`, {$purchase_amount} AS `nominal`
				 FROM `tbl_pembelian` WHERE {$purchase_scope['where']} AND `tgl_po` < ?
				 ORDER BY `tgl_po` ASC, `id` ASC",
				array_merge($purchase_scope['bindings'], array($bounds['end']))
			)->result_array();
			$all_sales_rows = $this->db->query(
				"SELECT `id`, `tgl_jual` AS `tanggal`, `jumlah`, `harga_satuan`, {$sales_amount} AS `nominal`
				 FROM `tbl_penjualan` WHERE {$sales_scope['where']} AND `tgl_jual` < ?
				 ORDER BY `tgl_jual` ASC, `id` ASC",
				array_merge($sales_scope['bindings'], array($bounds['end']))
			)->result_array();
			foreach ($all_purchase_rows as $row) {
				$date = (string) $row['tanggal'];
				$all_history[] = array(
					'_id' => (int) $row['id'],
					'tanggal' => $date,
					'bulan' => substr($date, 0, 7),
					'jenis' => 'Pembelian',
					'referensi' => 'Pembelian #' . (int) $row['id'],
					'jumlah' => persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0),
					'harga_satuan' => persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0),
					'nominal' => persediaan_parse_angka(isset($row['nominal']) ? $row['nominal'] : 0),
					'dalam_bulan_terpilih' => substr($date, 0, 7) === $month,
				);
			}
			foreach ($all_sales_rows as $row) {
				$date = (string) $row['tanggal'];
				$all_history[] = array(
					'_id' => (int) $row['id'],
					'tanggal' => $date,
					'bulan' => substr($date, 0, 7),
					'jenis' => 'Penjualan',
					'referensi' => 'Penjualan #' . (int) $row['id'],
					'jumlah' => persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0),
					'harga_satuan' => persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0),
					'nominal' => persediaan_parse_angka(isset($row['nominal']) ? $row['nominal'] : 0),
					'dalam_bulan_terpilih' => substr($date, 0, 7) === $month,
				);
			}
			usort($all_history, function ($left, $right) {
				$date_comparison = strcmp($left['tanggal'], $right['tanggal']);
				if ($date_comparison !== 0) {
					return $date_comparison;
				}
				return $left['_id'] <=> $right['_id'];
			});
			foreach ($all_history as &$event) {
				unset($event['_id']);
			}
			unset($event);
			$result['seluruh_riwayat'] = $all_history;
		}
		return $result;
	}

	private function tracking_excel_event_row($event, $type)
	{
		echo '<tr><td>' . htmlspecialchars((string) $event['tanggal'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($type, ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars((string) $event['referensi'], ENT_QUOTES, 'UTF-8') . '</td><td class="text-right">' . $this->tracking_excel_number($event['jumlah']) . '</td><td class="text-right">' . $this->tracking_excel_number($event['harga_satuan']) . '</td><td class="text-right">' . $this->tracking_excel_number($event['nominal']) . '</td></tr>';
	}

	private function tracking_excel_total_row($class, $label, $quantity, $amount, $unit_price = null)
	{
		echo '<tr class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"><td colspan="3">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</td><td class="text-right">' . $this->tracking_excel_number($quantity) . '</td><td class="text-right">' . ($unit_price === null ? '' : $this->tracking_excel_number($unit_price)) . '</td><td class="text-right">' . ($amount === null ? '' : $this->tracking_excel_number($amount)) . '</td></tr>';
	}

	private function tracking_excel_number($value)
	{
		return htmlspecialchars(number_format((float) $value, 2, ',', '.'), ENT_QUOTES, 'UTF-8');
	}

	// CEK UUID-PERSEIDAAN SAMA ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

	// PERSEDIAAN + PEMBELIAN ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	// SELECT p.id AS id_persediaan, p.uuid_persediaan, p.uuid_spop, p.tanggal_beli, p.namabarang, p.satuan AS satuan_persediaan, p.spop AS spop_persediaan, b.id AS id_pembelian, b.uuid_pembelian, b.tgl_po, b.uraian, b.satuan AS satuan_pembelian, b.harga_satuan FROM `persediaan` p INNER JOIN `tbl_pembelian` b ON p.uuid_persediaan = b.uuid_persediaan WHERE p.tanggal_beli LIKE '2026-01%' AND b.tgl_po LIKE '2026-01%';


	// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


	// 
	public function cek_barang_pembelian_tidakADA_di_persediaan()
	{
		$sql = "SELECT * FROM `tbl_pembelian` order by id";
		// $sql = "SELECT * FROM `persediaan_all` order by id";

		foreach ($this->db->query($sql)->result() as $m) {
			print_r($m->uuid_spop);
			print_r(" - SPOP:");
			print_r($m->spop);
			print_r(" - ");
			print_r($m->uraian);
			print_r(" - ");
			print_r($m->jumlah);
			print_r(" ----> ");

			// cek di persediaan
			// $sql = "SELECT `id`,`uuid_persediaan` FROM `persediaan` where `uuid_spop`='$m->uuid_spop' ";

			// $data_persediaan=$this->db->query($sql)->row();
			// print_r($data_persediaan->id);

			$this->db->where('uuid_spop', $m->uuid_spop);
			$this->db->where('uuid_barang', $m->uuid_barang);
			$data_persediaan = $this->db->get('persediaan');

			if ($data_persediaan->num_rows() > 0) {
				print_r("Ada data");
			} else {
				print_r("Tidak ada data");
				print_r("<br/>");

				// PROSES INPUT DATA KE PERSEDIAAN

				$Total_Nilai_Persediaan = $m->jumlah * $m->harga_satuan;
				$data_persediaan = array(
					// 'id' => $this->input->post('id', TRUE),
					'tanggal' => $m->date_input,
					'tanggal_beli' => $m->tgl_po,
					// 'kode' => $this->input->post('kode', TRUE),
					'uuid_barang' => $m->uuid_barang,
					'namabarang' => $m->uraian,
					'satuan' => $m->satuan,
					'hpp' => $m->harga_satuan,
					'sa' => $m->jumlah,
					'uuid_spop' => $m->uuid_spop,
					'spop' => $m->spop,
					// 'beli' => $this->input->post('beli', TRUE),
					// 'tuj' => $this->input->post('tuj', TRUE),
					// 'tgl_keluar' => $this->input->post('tgl_keluar', TRUE),
					// 'sekret' => $this->input->post('sekret', TRUE),
					// 'cetak' => $this->input->post('cetak', TRUE),
					// 'grafikita' => $this->input->post('grafikita', TRUE),
					// 'dinas_umum' => $this->input->post('dinas_umum', TRUE),
					// 'atk_rsud' => $this->input->post('atk_rsud', TRUE),
					// 'ppbmp_kbs' => $this->input->post('ppbmp_kbs', TRUE),
					// 'kbs' => $this->input->post('kbs', TRUE),
					// 'ppbmp' => $this->input->post('ppbmp', TRUE),
					// 'medis' => $this->input->post('medis', TRUE),
					// 'siiplah_bosda' => $this->input->post('siiplah_bosda', TRUE),
					// 'sembako' => $this->input->post('sembako', TRUE),
					// 'fc_gose' => $this->input->post('fc_gose', TRUE),
					// 'fc_manding' => $this->input->post('fc_manding', TRUE),
					// 'fc_psamya' => $this->input->post('fc_psamya', TRUE),
					'total_10' => $m->jumlah,
					'nilai_persediaan' => $Total_Nilai_Persediaan,
				);

				$this->Persediaan_model->insert($data_persediaan);

				print_r($data_persediaan);
				// die;


			}
			print_r("<br/>");
			print_r("<br/>");
		}
	}

	// -------------- PROSES UPDATE DATA PERSEDIAAN (STOCK) -------------- 

	public function cek_nominal_persediaan()
	{
		$sql = "SELECT `id`,`uuid_persediaan`,`nilai_persediaan` FROM `persediaan`";

		$start = 0;
		foreach ($this->db->query($sql)->result() as $m) {
			print_r($m->id);
			print_r(" : ");
			print_r($m->nilai_persediaan);
			// print_r(" :=> ");
			// print_r($start);
			print_r(" :=====> ");
			$start = $start + $m->nilai_persediaan;
			print_r($start);
			print_r("<br/>");
		}
	}


	public function cek_uuid_persediaan_kosong()
	{
		$sql = "SELECT `id`,`uuid_persediaan`,`nilai_persediaan` FROM `persediaan` where `uuid_persediaan`='' ";

		$start = 0;
		foreach ($this->db->query($sql)->result() as $m) {

			$get_id = $m->id;
			print_r($m->id);
			print_r(" : ");
			print_r($m->nilai_persediaan);
			// print_r(" :=> ");
			// print_r($start);
			print_r(" :=====> ");
			$start = $start + $m->nilai_persediaan;
			print_r($start);
			print_r("<br/>");

			// id dengan uuid_persediaan = kosong di update di isi dengan uuid
			$sql_update_uuid_persediaan = "UPDATE `persediaan` SET `uuid_persediaan`=replace(uuid(),'-','') WHERE `id`='$get_id'";
			$this->db->query($sql_update_uuid_persediaan);


			print_r($get_id);
			print_r("====> isi : ");

			$sql_data_id = "SELECT `uuid_persediaan` FROM `persediaan` WHERE `id`='$get_id'";
			// $this->db->query($sql_data_id)->row();
			print_r($this->db->query($sql_data_id)->row()->uuid_persediaan);
			print_r("<br/>");

			usleep(500000);
		}
	}


	public function moving_persediaan_master_from_persediaan_update_tanggal_beli_by_spop()
	{
		$sql = "SELECT * FROM `persediaan_master_new` order by id";
		// $sql = "SELECT * FROM `persediaan_all` order by id";

		foreach ($this->db->query($sql)->result() as $m) {


			// print;
			// $date_persediaan = date("Y-m-d", strtotime($m->tanggal));


			$tahun_process = substr($m->tanggal, 6);

			print_r($tahun_process);
			print_r("<br/>");


			$bulan_process = substr($m->tanggal, 3, 2);

			print_r($bulan_process);
			print_r("<br/>");

			$day_process = substr($m->tanggal, 0, 2);

			print_r($day_process);
			print_r("<br/>");


			$date_process = $tahun_process . "-" . $bulan_process . "-" . $day_process;

			print_r($date_process);
			print_r("<br/>");

			$date_persediaan = date("Y-m-d", strtotime($date_process));

			print_r($date_persediaan);
			print_r("<br/>");



			if ($m->spop) {
				print_r("ada spop");
				print_r("<br/>");

				$date_beli_process = $tahun_process . "-" . $bulan_process . "-01";
				$date_beli = date("Y-m-d", strtotime($date_beli_process));
				print_r($date_beli);
				print_r("<br/>");
				print_r("<br/>");
				print_r("<br/>");


				$data = array(
					// 'id' => $this->input->post('id', TRUE),
					'tanggal' => $date_persediaan,
					'tanggal_new' => $date_persediaan,
					'kode' => $m->kode,
					'namabarang' => $m->namabarang,
					'satuan' => $m->satuan,
					'hpp' => $m->hpp,
					'sa' => $m->sa,
					'tanggal_beli' => $date_beli,
					'spop' => $m->spop,
					'beli' => $m->beli,
					'tuj' => $m->tuj,
					'tgl_keluar' => $m->tgl_keluar,
					'sekret' => $m->sekret,
					'cetak' => $m->cetak,
					'grafikita' => $m->grafikita,
					'dinas_umum' => $m->dinas_umum,
					'atk_rsud' => $m->atk_rsud,
					'ppbmp_kbs' => $m->ppbmp_kbs,
					'kbs' => $m->kbs,
					'ppbmp' => $m->ppbmp,
					'medis' => $m->medis,
					'siiplah_bosda' => $m->siiplah_bosda,
					'sembako' => $m->sembako,
					'fc_gose' => $m->fc_gose,
					'fc_manding' => $m->fc_manding,
					'fc_psamya' => $m->fc_psamya,
					'total_10' => $m->total_10,
					'nilai_persediaan' => $m->nilai_persediaan,
				);
			} else {


				$data = array(
					// 'id' => $this->input->post('id', TRUE),
					'tanggal' => $date_persediaan,
					'tanggal_new' => $date_persediaan,
					'kode' => $m->kode,
					'namabarang' => $m->namabarang,
					'satuan' => $m->satuan,
					'hpp' => $m->hpp,
					'sa' => $m->sa,
					'spop' => $m->spop,
					'beli' => $m->beli,
					'tuj' => $m->tuj,
					'tgl_keluar' => $m->tgl_keluar,
					'sekret' => $m->sekret,
					'cetak' => $m->cetak,
					'grafikita' => $m->grafikita,
					'dinas_umum' => $m->dinas_umum,
					'atk_rsud' => $m->atk_rsud,
					'ppbmp_kbs' => $m->ppbmp_kbs,
					'kbs' => $m->kbs,
					'ppbmp' => $m->ppbmp,
					'medis' => $m->medis,
					'siiplah_bosda' => $m->siiplah_bosda,
					'sembako' => $m->sembako,
					'fc_gose' => $m->fc_gose,
					'fc_manding' => $m->fc_manding,
					'fc_psamya' => $m->fc_psamya,
					'total_10' => $m->total_10,
					'nilai_persediaan' => $m->nilai_persediaan,
				);
			}


			$this->Persediaan_model->insert($data);
		}
	}


	public function Update_uuid_persediaan()
	{

		// Proses : update uuid_persediaan yang kosong karena import data dari csv dan belum ada record uuid_persediaan

		$sql = "SELECT `id`,`uuid_persediaan` FROM `persediaan` where `uuid_persediaan`='' ";

		foreach ($this->db->query($sql)->result() as $m) {
			$get_id = $m->id;



			$sql_update_uuid_persediaan = "UPDATE `persediaan` SET `uuid_persediaan`=replace(uuid(),'-','') WHERE `id`='$get_id'";
			$this->db->query($sql_update_uuid_persediaan);


			print_r($get_id);
			print_r("<br/>");

			$sql_data_id = "SELECT `uuid_persediaan` FROM `persediaan` WHERE `id`='$get_id'";
			// $this->db->query($sql_data_id)->row();
			print_r($this->db->query($sql_data_id)->row()->uuid_persediaan);



			usleep(500000);
		}
	}

	public function refresh_data_from_sys_data_barang()
	{

		$sql = "SELECT `namabarang`,`satuan` FROM `persediaan` WHERE `namabarang`<>'' GROUP by `namabarang`";

		foreach ($this->db->query($sql)->result() as $m) {

			$data_barang = $this->Sys_nama_barang_model->get_by_nama_barang($m->namabarang);

			// $sql = "UPDATE `persediaan` SET `uuid_barang`='$data_barang->uuid_barang',`kode_barang`='$data_barang->kode_barang' WHERE `namabarang`= '$m->namabarang'";

			// $this->db->set('uuid_persediaan', replace(uuid(),'-',''), true);
			$this->db->set('uuid_barang', $data_barang->uuid_barang, true);
			$this->db->set('kode_barang', $data_barang->kode_barang, true);
			$this->db->where('namabarang', $m->namabarang);
			$this->db->update('persediaan');
		}

		print_r("Selesai update uuid_barang dan kode_barang di tabel persediaan berdasarkan uuid_barang dan kode barang dari sys_data_barang");
	}

	public function cek_pembelian_persediaan()
	{
		$sql = "SELECT * FROM `tbl_pembelian` GROUP by `uuid_barang`";
		$start = 0;
		foreach ($this->db->query($sql)->result() as $list_data) {

			$GET_uuid_barang_cek = $list_data->uuid_barang;

			$this->db->where('uuid_barang', $GET_uuid_barang_cek);
			$get_data_persediaan = $this->db->get('persediaan');

			$data_persediaan = $get_data_persediaan->row();


			if ($get_data_persediaan->num_rows() > 0) {

				print_r($start++);
				print_r(" - PEMBELIAN: ");
				print_r($list_data->uuid_barang);
				print_r(" : ");
				print_r($list_data->uraian);
				print_r(" ----- ");
				print_r($data_persediaan->uuid_barang);
				print_r(" : ");
				print_r($data_persediaan->namabarang);

				// print_r("<br/>");
			} else {
				print_r($start++);
				print_r(" - PEMBELIAN: ");
				print_r($list_data->uuid_barang);
				print_r(" : ");
				print_r($list_data->uraian);
				print_r(" ----- TIDAK ADA ");

				// Simpan Ke persediaan
				if ($list_data->kode_barang) {
					$GET_kode_barang = $list_data->kode_barang;
				} else {
					// GENERATE KODE BARANG

					$teks = $list_data->kode_barang;

					$split = explode(' ', $teks);
					foreach ($split as $kata) {
						$get_kode_barang = $get_kode_barang . substr($kata, 0, 2);
					}

					// CEK KODE APAKAH SUDAH ADA, JIKA SUDAH ADA MAKA DITAMBAHKAN NOMOR
					// query chek sys_nama_barang
					$this->db->where('kode_barang', $get_kode_barang);
					$sys_nama_barang = $this->db->get('sys_nama_barang');

					if ($sys_nama_barang->num_rows() > 0) {
						// print_r ("Sudah ada ");
						$get_kode_barang = $get_kode_barang . "_" . $sys_nama_barang->num_rows();
					}
				}


				$data = array(
					// 'id' => $this->input->post('id', TRUE),
					'tanggal' => $list_data->tgl_po,
					'uuid_barang' => $list_data->uuid_barang,

					'kode' => $GET_kode_barang,
					'kode_barang' => $GET_kode_barang,

					'namabarang' => $list_data->uraian,
					'satuan' => $list_data->satuan,
					'hpp' => $list_data->harga_satuan,
					'sa' => $list_data->jumlah,
					'spop' => $list_data->spop,
					'beli' => $list_data->jumlah,
					'tuj' => $list_data->jumlah,
					// 'tgl_keluar' => $list_data->,
					// 'sekret' => $list_data->,
					// 'cetak' => $this->input->post('cetak', TRUE),
					// 'grafikita' => $this->input->post('grafikita', TRUE),
					// 'dinas_umum' => $this->input->post('dinas_umum', TRUE),
					// 'atk_rsud' => $this->input->post('atk_rsud', TRUE),
					// 'ppbmp_kbs' => $this->input->post('ppbmp_kbs', TRUE),
					// 'kbs' => $this->input->post('kbs', TRUE),
					// 'ppbmp' => $this->input->post('ppbmp', TRUE),
					// 'medis' => $this->input->post('medis', TRUE),
					// 'siiplah_bosda' => $this->input->post('siiplah_bosda', TRUE),
					// 'sembako' => $this->input->post('sembako', TRUE),
					// 'fc_gose' => $this->input->post('fc_gose', TRUE),
					// 'fc_manding' => $this->input->post('fc_manding', TRUE),
					// 'fc_psamya' => $this->input->post('fc_psamya', TRUE),
					'total_10' => $list_data->jumlah,
					'nilai_persediaan' => $list_data->jumlah * $list_data->harga_satuan,
				);
				$this->Persediaan_model->insert($data);

				// Simpan ke sys_nama_barang

				$data = array(
					// 'uuid_barang' => $this->input->post('uuid_barang',TRUE),
					'kode_barang' => $GET_kode_barang,
					'nama_barang' => $list_data->uraian,
					'satuan' => $list_data->satuan,
					'keterangan' => "Update dari pembelian",
				);

				$this->Sys_nama_barang_model->insert($data);
			}
			print_r("<br/>");
			print_r("<br/>");
		}
	}


	public function update_id_persediaan_pembelian_penjualan()
	{
		//  ------------------ PEMBELIAN ------------------
		$sql = "SELECT * FROM `tbl_pembelian` GROUP by `uuid_barang`";

		$start = 0;
		foreach ($this->db->query($sql)->result() as $list_data) {

			$GET_uuid_barang_cek = $list_data->uuid_barang;

			$this->db->where('uuid_barang', $GET_uuid_barang_cek);
			$get_data_persediaan = $this->db->get('persediaan');
			// $data_persediaan = $get_data_persediaan->row();



			// $data = array(

			// 	'id_persediaan_barang' => $get_data_persediaan->row()->id,
			// 	'uuid_persediaan' => $get_data_persediaan->row()->uuid_persediaan,

			// );

			print_r(++$start);
			print_r(" : ");
			print_r($list_data->uraian);
			print_r(" ==> ");
			print_r($get_data_persediaan->row()->id);
			print_r("<br/>");

			// print_r($data);
			// die;
			// $this->Tbl_pembelian_model->update($this->input->post('id', TRUE), $data);
			$id_persediaan_barang = 0;

			$this->db->set('id_persediaan_barang', $get_data_persediaan->row()->id, true);
			$this->db->set('uuid_persediaan', $get_data_persediaan->row()->uuid_persediaan, true);
			$this->db->where('uuid_barang', $list_data->uuid_barang);
			// $this->db->where('id_persediaan_barang', $id_persediaan_barang);
			$this->db->update('tbl_pembelian');
		}



		print_r("Penjualan");
		print_r("<br/>");
		print_r("<br/>");
		print_r("<br/>");
		print_r("<br/>");
		print_r("<br/>");


		$sql_tbl_penjualan = "SELECT * FROM `tbl_penjualan`  order by `id_persediaan_barang` ";

		$start = 0;
		foreach ($this->db->query($sql_tbl_penjualan)->result() as $list_data) {

			print_r("Data - ");
			print_r("<br/>");
			print_r($list_data->id_persediaan_barang);
			print_r("<br/>");

			if ($list_data->id_persediaan_barang == "" or $list_data->id_persediaan_barang == 0 or $list_data->id_persediaan_barang == null) {

				print_r("ada data id kosong");
				print_r("<br/>");
				$GET_uuid_barang_cek = $list_data->uuid_barang;

				$this->db->where('uuid_barang', $GET_uuid_barang_cek);
				$get_data_persediaan = $this->db->get('persediaan');


				print_r(++$start);
				print_r(" : ");
				print_r($list_data->nama_barang);
				print_r(" ==> ");
				print_r($get_data_persediaan->row()->id);
				print_r("<br/>");



				$this->db->set('id_persediaan_barang', $get_data_persediaan->row()->id, true);
				$this->db->set('uuid_persediaan', $get_data_persediaan->row()->uuid_persediaan, true);
				$this->db->where('uuid_barang', $list_data->uuid_barang);
				$this->db->update('tbl_penjualan');
			}
		}
	}




	// -------------- END OF PROSES PENGKONDISIAN DAN UPDATE DATA PERSEDIAAN (STOCK) -------------- 


	public function index()
	{

		$bulan = trim((string) $this->input->get('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		$this->render_persediaan_list_page($bulan);
	}

	public function search()
	{
		// Input <input type="month" name="bulan_persediaan"> mengirim YYYY-MM.
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		$this->render_persediaan_list_page($bulan);
	}

	private function render_persediaan_list_page($bulan)
	{
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
		$this->output->set_header('Pragma: no-cache');
		$this->output->set_header('Expires: 0');

		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		$page_error = '';
		$Persediaan = array();
		$debug = trim((string) $this->input->get('debug_persediaan', TRUE)) === '1';
		$debug_steps = array();
		$checkpoint = function ($label, $detail = '') use (&$debug_steps, $debug) {
			if (!$debug) {
				return;
			}
			$debug_steps[] = array($label, $detail);
			log_message('debug', 'Persediaan debug ' . $label . ($detail !== '' ? ': ' . $detail : ''));
		};
		$buffer_level = ob_get_level();
		ob_start();
		$checkpoint('Proses A', 'Fungsi render dipanggil; bulan=' . trim((string) $bulan));

		try {
			if ($debug) {
				try {
					$table_exists = $this->db->table_exists('persediaan');
					$fields = $table_exists ? array_map('strtolower', (array) $this->db->list_fields('persediaan')) : array();
					$required_fields = array('id', 'tanggal_beli', 'namabarang', 'satuan', 'hpp', 'spop');
					$missing_fields = array_values(array_diff($required_fields, $fields));
					$schema_status = !$table_exists
						? 'Tabel persediaan tidak ditemukan'
						: (empty($missing_fields) ? 'Tabel ditemukan; kolom wajib tersedia' : 'Kolom wajib tidak ditemukan: ' . implode(', ', $missing_fields));
					$checkpoint('Proses B', $schema_status);
				} catch (Throwable $e) {
					$checkpoint('Proses B - PERINGATAN', 'Pemeriksaan struktur tabel gagal di ' . basename($e->getFile()) . ':' . $e->getLine() . '; lanjutkan ke query');
					log_message('error', 'Persediaan debug pemeriksaan struktur tabel gagal: ' . $e->getMessage());
				}
			}

			try {
				$Persediaan = $this->get_persediaan_by_bulan($bulan);
				$checkpoint('Proses C', 'Query persediaan selesai; jumlah baris=' . count($Persediaan));
			} catch (Throwable $e) {
				$Persediaan = array();
				$page_error = 'Data persediaan tidak dapat dimuat. Silakan periksa log aplikasi atau hubungi administrator.';
				log_message('error', 'Persediaan page data query gagal untuk bulan ' . $bulan . ': ' . $e->getMessage());
				$checkpoint('Proses C - GAGAL', 'Query gagal di ' . basename($e->getFile()) . ':' . $e->getLine() . '; detail ada di application/logs');
			}

			$data = $this->get_persediaan_list_view_data($bulan, $Persediaan);
			$checkpoint('Proses D', 'Data untuk tampilan berhasil disiapkan');
			$data['persediaan_page_error'] = $page_error;
			$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/persediaan/adminlte310_persediaan_list', $data);
			$checkpoint('Proses E', 'Template berhasil dirender');
			$page_output = ob_get_clean();
			echo $page_output;
		} catch (Throwable $e) {
			while (ob_get_level() > $buffer_level) {
				ob_end_clean();
			}
			log_message(
				'error',
				'Persediaan page render gagal untuk bulan ' . $bulan . ' di ' . $e->getFile() . ':' . $e->getLine() . ': ' . $e->getMessage()
			);
			$checkpoint('Proses D/E - GAGAL', 'Gagal di ' . basename($e->getFile()) . ':' . $e->getLine() . '; detail ada di application/logs');
			$this->output->set_status_header(200);
			echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
			echo '<title>Persediaan</title><style>body{font:14px Arial,sans-serif;margin:24px;color:#222}table{border-collapse:collapse;width:100%}th,td{border:1px solid #ccc;padding:6px;text-align:left}th{background:#f3f3f3}.notice{padding:10px;background:#fff3cd;border:1px solid #ffeeba;margin-bottom:16px}</style></head><body>';
			echo '<h1>Persediaan</h1><p>Bulan: ' . htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8') . '</p>';
			echo '<div class="notice">Halaman lengkap Persediaan mengalami kendala saat dimuat. Data yang berhasil dibaca tetap ditampilkan; silakan muat ulang atau hubungi administrator.</div>';
			echo '<table><thead><tr><th>No</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>Total Stok</th></tr></thead><tbody>';
			foreach ($Persediaan as $index => $row) {
				$row = is_object($row) ? get_object_vars($row) : (array) $row;
				echo '<tr><td>' . (int) ($index + 1) . '</td>';
				foreach (array('namabarang', 'satuan', 'hpp', 'spop', 'total_10') as $field) {
					$value = isset($row[$field]) && is_scalar($row[$field]) ? (string) $row[$field] : '';
					echo '<td>' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '</td>';
				}
				echo '</tr>';
			}
			echo '</tbody></table></body></html>';
		} finally {
			$this->db->db_debug = $db_debug;
		}

		$checkpoint('Proses F', 'Fungsi render selesai');
		if ($debug) {
			echo '<section style="margin:16px;padding:12px;border:2px solid #d39e00;background:#fffbe6;color:#222">';
			echo '<strong>Diagnostik Persediaan</strong><ol>';
			foreach ($debug_steps as $step) {
				echo '<li><strong>' . htmlspecialchars($step[0], ENT_QUOTES, 'UTF-8') . '</strong>';
				if ($step[1] !== '') {
					echo ': ' . htmlspecialchars($step[1], ENT_QUOTES, 'UTF-8');
				}
				echo '</li>';
			}
			echo '</ol></section>';
		}
	}

	private function get_persediaan_list_view_data($bulan, $Persediaan)
	{
		$this->load->helper(array('persediaan_display', 'pembelian_persediaan'));
		$Persediaan_data_barang_stock = null;
		$Persediaan_data_jasa_stock = null;
		$Persediaan_data_barang_stock_error = '';
		$bulan = trim((string) $bulan);
		if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			try {
				$Persediaan_data_barang_stock = $this->get_persediaan_stock_rows_by_bulan($bulan, false);
				$Persediaan_data_jasa_stock = $this->get_persediaan_stock_rows_by_bulan($bulan, true);
			} catch (Throwable $e) {
				$Persediaan_data_barang_stock = array();
				$Persediaan_data_jasa_stock = array();
				$Persediaan_data_barang_stock_error = 'Data Stok Siap Jual tidak dapat dimuat. Silakan periksa log aplikasi atau hubungi administrator.';
				log_message('error', 'Persediaan Stok Siap Jual gagal dimuat untuk bulan ' . $bulan . ': ' . $e->getMessage());
			}
		}

		$ts_gen_default = strtotime('+1 month', strtotime(date('Y-m-01')));
		if ($ts_gen_default === false) {
			$ts_gen_default = time();
		}
		$can_generate = $this->persediaan_user_can_generate();
		$can_compare = $this->persediaan_user_can_compare();
		$can_view_cek_data = $this->persediaan_user_can_view_cek_data();
		$draft_data = array();
		$draft_bulan_sumber = '';
		if ($can_generate) {
			try {
				$draft_data = $this->get_persediaan_draft_bulan_referensi_by_target($bulan);
				$draft_bulan_sumber = $this->get_persediaan_draft_bulan_referensi_sumber_label($bulan);
			} catch (Throwable $e) {
				log_message('error', 'Persediaan draft referensi gagal dimuat untuk bulan ' . $bulan . ': ' . $e->getMessage());
			}
		}

		return array(
			'Persediaan_data' => $Persediaan,
			'Persediaan_data_barang_stock' => $Persediaan_data_barang_stock,
			'Persediaan_data_jasa_stock' => $Persediaan_data_jasa_stock,
			'Persediaan_data_barang_stock_error' => $Persediaan_data_barang_stock_error,
			'action_cari' => site_url('persediaan/search'),
			'bulan_persediaan_selected' => $bulan,
			'url_rekap_ajax' => site_url('Persediaan/ajax_rekap_bulan'),
			'url_rekap_ajax_serverside' => site_url('Persediaan/ajax_rekap_bulan_serverside'),
			'url_rekap_sync_step' => site_url('Persediaan/ajax_rekap_sync_step'),
			'url_rekap_excel' => site_url('Persediaan/excel_rekap'),
			'url_rekap_detail_produksi' => site_url('Persediaan/ajax_rekap_detail_produksi'),
			'url_rekap_detail_produksi_serverside' => site_url('Persediaan/ajax_rekap_detail_produksi_serverside'),
			'url_rekap_detail_produksi_excel' => site_url('Persediaan/excel_rekap_detail_produksi'),
			'url_rekap_detail_pecah_satuan' => site_url('Persediaan/ajax_rekap_detail_pecah_satuan'),
			'url_rekap_detail_pecah_satuan_serverside' => site_url('Persediaan/ajax_rekap_detail_pecah_satuan_serverside'),
			'url_rekap_detail_pecah_satuan_excel' => site_url('Persediaan/excel_rekap_detail_pecah_satuan'),
			'url_rekap_detail_pembelian_barang' => site_url('Persediaan/ajax_rekap_detail_pembelian_barang'),
			'url_rekap_detail_pembelian_barang_serverside' => site_url('Persediaan/ajax_rekap_detail_pembelian_barang_serverside'),
			'url_rekap_detail_pembelian_barang_excel' => site_url('Persediaan/excel_rekap_detail_pembelian_barang'),
			'url_gen_rekap_pembelian_bulanan' => site_url('Persediaan/ajax_generate_rekap_pembelian_bulanan'),
			'url_gen_rekap_pembelian_bulanan_excel' => site_url('Persediaan/excel_generate_rekap_pembelian_bulanan'),
			'url_rekap_detail_pembelian_jasa_serverside' => site_url('Persediaan/ajax_rekap_detail_pembelian_jasa_serverside'),
			'url_rekap_detail_pembelian_jasa_excel' => site_url('Persediaan/excel_rekap_detail_pembelian_jasa'),
			'url_rekap_detail_pembelian_jasa' => site_url('Persediaan/ajax_rekap_detail_pembelian_jasa'),
			'url_rekap_detail_penjualan_barang_serverside' => site_url('Persediaan/ajax_rekap_detail_penjualan_barang_serverside'),
			'url_rekap_detail_penjualan_barang_excel' => site_url('Persediaan/excel_rekap_detail_penjualan_barang'),
			'url_rekap_detail_penjualan_barang' => site_url('Persediaan/ajax_rekap_detail_penjualan_barang'),
			'url_rekap_detail_penjualan_jasa_serverside' => site_url('Persediaan/ajax_rekap_detail_penjualan_jasa_serverside'),
			'url_rekap_detail_penjualan_jasa_excel' => site_url('Persediaan/excel_rekap_detail_penjualan_jasa'),
			'url_rekap_detail_penjualan_jasa' => site_url('Persediaan/ajax_rekap_detail_penjualan_jasa'),
			'url_tambah_persediaan' => site_url('Persediaan/ajax_tambah_persediaan'),
			'url_get_persediaan_jasa' => site_url('Persediaan/ajax_get_persediaan_jasa'),
			'url_update_persediaan_jasa' => site_url('Persediaan/ajax_update_persediaan_jasa'),
			'url_hapus_persediaan_jasa' => site_url('Persediaan/ajax_hapus_persediaan_jasa'),
			'url_hapus_persediaan_verifikasi' => site_url('Persediaan/ajax_hapus_persediaan_verifikasi'),
			'url_cek_generate_persediaan' => site_url('Persediaan/ajax_cek_generate_persediaan_bulan'),
			'url_generate_stock_bulanan' => site_url('Persediaan/ajax_generate_stock_bulanan'),
			'url_analisa_generate_persediaan' => site_url('Persediaan/ajax_analisa_generate_persediaan_bulan'),
			'url_generate_persediaan_base' => site_url('Persediaan/GENERATE_PERSEDIAN_BULAN'),
			'url_recalculate_persediaan' => site_url('Persediaan/recalculate_data_persediaan'),
			'url_analisa_recalculate_persediaan' => site_url('Persediaan/ajax_analisa_recalculate_persediaan'),
			'url_recalculate_persediaan_batch' => site_url('Persediaan/ajax_recalculate_persediaan_batch'),
			'url_generate_recalculate_batch' => site_url('Persediaan/ajax_generate_recalculate_batch'),
			'url_generate_copy_bulan_sebelumnya' => site_url('Persediaan/ajax_generate_copy_bulan_sebelumnya'),
			'url_generate_penjualan_referensi_list' => site_url('Persediaan/ajax_generate_penjualan_referensi_list'),
			'url_generate_penjualan_refered' => site_url('Persediaan/ajax_generate_penjualan_refered'),
			'url_generate_proses_persediaan_view' => site_url('Persediaan/ajax_generate_proses_persediaan_view'),
			'url_generate_proses_pembelian_view' => site_url('Persediaan/ajax_generate_proses_pembelian_view'),
			'url_generate_proses_produksi_view' => site_url('Persediaan/ajax_generate_proses_produksi_view'),
			'url_generate_proses_pecah_satuan_view' => site_url('Persediaan/ajax_generate_proses_pecah_satuan_view'),
			'url_gen_pecah_cari_persediaan_sumber' => site_url('Persediaan/ajax_gen_pecah_cari_persediaan_sumber'),
			'url_gen_pecah_proses_record' => site_url('Persediaan/ajax_gen_pecah_proses_record'),
			'url_generate_proses_penjualan_view' => site_url('Persediaan/ajax_generate_proses_penjualan_view'),
			'url_generate_proses_persediaan_full_view' => site_url('Persediaan/ajax_generate_proses_persediaan_full_view'),
			'url_gen_penjualan_cari_persediaan_mirip' => site_url('Persediaan/ajax_gen_penjualan_cari_persediaan_mirip'),
			'url_gen_penjualan_apply_persediaan' => site_url('Persediaan/ajax_gen_penjualan_apply_persediaan'),
			'url_gen_penjualan_penyesuaian_pecah' => site_url('Persediaan/ajax_gen_penjualan_penyesuaian_pecah'),
			'url_gen_penjualan_penyesuaian_produksi' => site_url('Persediaan/ajax_gen_penjualan_penyesuaian_produksi'),
			'url_excel_generate_proses' => site_url('Persediaan/excel_generate_proses'),
			'url_load_gen_recalc_history' => site_url('Persediaan/ajax_load_gen_recalc_history'),
			'url_gen_recalc_summary_tables' => site_url('Persediaan/ajax_gen_recalc_summary_tables'),
			'url_gen_recalc_extra_tables' => site_url('Persediaan/ajax_gen_recalc_extra_tables'),
			'url_gen_recalc_gagal_preview_persediaan' => site_url('Persediaan/ajax_gen_recalc_gagal_preview_persediaan'),
			'url_gen_recalc_gagal_save_persediaan' => site_url('Persediaan/ajax_gen_recalc_gagal_save_persediaan'),
			'url_gen_recalc_sync_gagal_snapshot' => site_url('Persediaan/ajax_gen_recalc_sync_gagal_snapshot'),
			'url_list_history_generate' => site_url('Persediaan/ajax_list_history_generate'),
			'url_load_history_generate' => site_url('Persediaan/ajax_load_history_generate'),
			'url_cek_data_generate_load' => site_url('Persediaan/ajax_cek_data_generate_load'),
			'url_excel_gen_recalc_summary' => site_url('Persediaan/excel_gen_recalc_summary'),
			'url_excel_gen_recalc' => site_url('Persediaan/excel_gen_recalc'),
			'url_excel_rekonsiliasi_transaksi' => site_url('Persediaan/excel_rekonsiliasi_transaksi'),
			'url_recalculate_excel' => site_url('Persediaan/excel_recalculate'),
			'url_excel_persediaan' => site_url('Persediaan/excel'),
			'url_tracking_data_barang' => site_url('Persediaan/ajax_tracking_data_barang'),
			'url_tracking_data_barang_detail' => site_url('Persediaan/ajax_tracking_data_barang_detail'),
			'url_tracking_data_barang_excel' => site_url('Persediaan/excel_tracking_data_barang'),
			'url_excel_draft_bulan_referensi' => site_url('Persediaan/excel_draft_bulan_referensi'),
			'url_compare_tabel_list' => site_url('Persediaan/ajax_compare_tabel_list'),
			'url_compare_tabel_run' => site_url('Persediaan/ajax_compare_tabel_run'),
			'url_compare_penjualan_save' => site_url('Persediaan/ajax_compare_penjualan_save'),
			'url_compare_history_load' => site_url('Persediaan/ajax_compare_history_load'),
			'url_compare_history_excel' => site_url('Persediaan/excel_compare_history'),
			'url_compare_sales_unit_options' => site_url('Persediaan/ajax_compare_sales_unit_options'),
			'url_compare_sales_unit_load' => site_url('Persediaan/ajax_compare_sales_unit_load'),
			'url_compare_sales_unit_excel' => site_url('Persediaan/excel_compare_sales_unit'),
			'url_compare_tabel_excel' => site_url('Persediaan/excel_compare_tabel'),
			'url_compare_tabel_excel_all' => site_url('Persediaan/excel_compare_tabel_all'),
			'url_compare_import_csv' => site_url('Persediaan/ajax_compare_import_csv'),
			'url_compare_tabel_preview' => site_url('Persediaan/ajax_compare_tabel_preview'),
			'url_compare_insert_to_persediaan' => site_url('Persediaan/ajax_compare_insert_to_persediaan'),
			'url_compare_insert_row_to_persediaan' => site_url('Persediaan/ajax_compare_insert_row_to_persediaan'),
			'url_compare_insert_pembelian_to_persediaan' => site_url('Persediaan/ajax_compare_insert_pembelian_to_persediaan'),
			'url_compare_check_insert_eligible' => site_url('Persediaan/ajax_compare_check_insert_persediaan_eligible'),
			'gen_bulan_default' => (int) date('n', $ts_gen_default),
			'gen_tahun_default' => (int) date('Y', $ts_gen_default),
			'gen_tahun_min' => 2020,
			'gen_tahun_max' => (int) date('Y') + 2,
			'can_generate_persediaan' => $can_generate,
			'can_compare_persediaan' => $can_compare,
			'can_view_cek_data' => $can_view_cek_data,
			'can_view_persediaan_restricted_tabs' => $can_generate,
			'rekap_total_steps' => $this->get_rekap_total_steps(),
			'Persediaan_data_draft_referensi' => $draft_data,
			'draft_referensi_bulan_sumber' => $draft_bulan_sumber,
		);
	}

	/**
	 * Legacy email used to seed default level grants when tab access is first enabled.
	 */
	private function persediaan_allowed_restricted_emails()
	{
		return array(
			'iwanesia.id@gmail.com',
		);
	}

	private function persediaan_current_user_email()
	{
		$candidates = array(
			$this->session->userdata('sess_email_user'),
			$this->session->userdata('email'),
			$this->session->userdata('sess_username'),
		);

		foreach ($candidates as $raw) {
			$email = strtolower(trim((string) $raw));
			if ($email === '') {
				continue;
			}
			if (strpos($email, '@') !== false) {
				return $email;
			}
		}

		return '';
	}

	/**
	 * Apakah bulan target boleh di-generate/recalculate tanpa data bulan sumber.
	 */
	private function persediaan_target_can_proceed_without_source($bulan_target, $tanggal_beli_target, $tgl_awal, $tgl_akhir)
	{
		$this->load->helper('pembelian_persediaan');

		if ($this->persediaan_count_by_tanggal_beli($tanggal_beli_target) > 0) {
			return true;
		}

		$ctx = persediaan_recalculate_full_context($this, $bulan_target);
		if (!empty($ctx['ok']) && !empty($ctx['can_proceed'])) {
			return true;
		}

		return false;
	}

	/**
	 * Tab Generate & Recalculate follows the selected level's tab grant.
	 */
	private function persediaan_user_can_generate()
	{
		$email = $this->persediaan_current_user_email();
		$fallback = $email !== '' && in_array($email, $this->persediaan_allowed_restricted_emails(), true);
		$level = $this->session->userdata('sess_id_user_level');
		if (!$level) {
			$level = $this->session->userdata('id_user_level');
		}

		return menu_tab_access_is_enabled($this, (int) $level, 'generate_persediaan', $fallback);
	}

	/**
	 * Tab Compare Data Manual — Online memiliki hak akses terpisah dari Generate.
	 */
	private function persediaan_user_can_compare()
	{
		$email = $this->persediaan_current_user_email();
		$fallback = $email !== '' && in_array($email, $this->persediaan_allowed_restricted_emails(), true);
		$level = $this->session->userdata('sess_id_user_level');
		if (!$level) {
			$level = $this->session->userdata('id_user_level');
		}

		return menu_tab_access_is_enabled($this, (int) $level, 'compare_manual_online', $fallback);
	}

	private function persediaan_user_can_view_cek_data()
	{
		$email = $this->persediaan_current_user_email();
		$level = $this->session->userdata('sess_id_user_level');
		if (!$level) {
			$level = $this->session->userdata('id_user_level');
		}
		$fallback = login_is_admin_level($level)
			|| ($email !== '' && in_array($email, $this->persediaan_allowed_restricted_emails(), true));

		return menu_tab_access_is_enabled($this, (int) $level, 'cek_data', $fallback);
	}

	private function persediaan_user_can_view_compare_results()
	{
		return $this->persediaan_user_can_compare() || $this->persediaan_user_can_view_cek_data();
	}

	private function persediaan_restricted_access_message($action_label = 'fitur ini')
	{
		return 'Hak akses ' . $action_label . ' belum diberikan untuk level pengguna Anda. Hubungi admin.';
	}

	private function ensure_generate_rekap_history_tables()
	{
		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		$this->db->query(
			"CREATE TABLE IF NOT EXISTS `persediaan_generate_rekap_history` (
				`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				`bulan_target` VARCHAR(7) NOT NULL,
				`generated_at` DATETIME NOT NULL,
				`id_user` INT(11) NULL DEFAULT NULL,
				`nama_user` VARCHAR(150) NULL DEFAULT NULL,
				`meta_json` LONGTEXT NULL,
				PRIMARY KEY (`id`),
				KEY `idx_bulan_generated` (`bulan_target`, `generated_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
		);
		$this->db->query(
			"CREATE TABLE IF NOT EXISTS `persediaan_generate_rekap_history_detail` (
				`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
				`history_id` INT(11) UNSIGNED NOT NULL,
				`table_key` VARCHAR(64) NOT NULL,
				`row_no` INT(11) NOT NULL,
				`payload_json` LONGTEXT NOT NULL,
				PRIMARY KEY (`id`),
				KEY `idx_history_table_row` (`history_id`, `table_key`, `row_no`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
		);
		$this->db->db_debug = $db_debug;

		return $this->db->table_exists('persediaan_generate_rekap_history')
			&& $this->db->table_exists('persediaan_generate_rekap_history_detail');
	}

	private function attach_generate_rekap_history(array &$result, $bulan)
	{
		try {
			$history_id = $this->save_generate_rekap_history($bulan, $result);
			$result['history_saved'] = true;
			$result['history_id'] = $history_id;
			$result['history_saved_at'] = date('Y-m-d H:i:s');
		} catch (Throwable $e) {
			$result['history_saved'] = false;
			$result['history_save_message'] = $e->getMessage();
			log_message('error', 'Simpan history Generate Persediaan ' . $bulan . ' gagal: ' . $e->getMessage());
		}
	}

	private function save_generate_rekap_history($bulan, array $result, $generated_at = null, $legacy_history_id = 0)
	{
		if (!persediaan_history_generate_ensure_tables($this)) {
			throw new Exception('Tabel history Generate Persediaan tidak dapat dibuat atau diakses.');
		}

		$table_keys = array(
			'saldo_rows',
			'pembelian_rows',
			'pembelian_updated_rows',
			'produksi_rows',
			'produksi_updated_rows',
			'pecah_satuan_rows',
			'pecah_satuan_updated_rows',
			'penjualan_rows',
			'penjualan_updated_rows',
			'pembelian_saldo_negatif_rows',
			'produksi_saldo_negatif_rows',
			'pecah_satuan_saldo_negatif_rows',
			'penjualan_saldo_negatif_rows',
			'jasa_rekap_rows',
			'jasa_unmatched_rows',
		);
		foreach ($result as $key => $value) {
			if (is_string($key)
				&& preg_match('/^[a-z0-9_]+_rows$/', $key)
				&& is_array($value)
				&& !in_array($key, $table_keys, true)) {
				$table_keys[] = $key;
			}
		}
		$meta = array();
		foreach ($result as $key => $value) {
			if (!in_array($key, $table_keys, true) && is_scalar($value)) {
				$meta[$key] = $value;
			}
		}
		$meta['generate_rekap_table_keys'] = $table_keys;
		$meta['unit_columns'] = isset($result['unit_columns']) && is_array($result['unit_columns'])
			? array_values($result['unit_columns'])
			: array();
		$generated_at = $generated_at ? $generated_at : date('Y-m-d H:i:s');
		$ts = strtotime($bulan . '-01');
		if ($ts === false) {
			throw new Exception('Bulan target history Generate tidak valid.');
		}

		$state = array('reset_target' => 0, 'target_kosong_verified' => 1, 'log_id' => null);
		$context = array(
			'bulan' => $bulan,
			'tanggal_beli_target' => date('Y-m-01', $ts),
			'tanggal_beli_sumber' => date('Y-m-01', strtotime('-1 month', $ts)),
		);
		$history_id = persediaan_history_generate_start($this, $context, $generated_at, $state);
		if ($history_id < 1) {
			throw new Exception('Gagal membuat header history Generate.');
		}

		try {
			foreach ($table_keys as $table_key) {
				$rows = isset($result[$table_key]) && is_array($result[$table_key])
					? $result[$table_key]
					: array();
				if (!persediaan_history_generate_append_data(
					$this,
					$history_id,
					'generate_rekap_' . $table_key,
					$table_key,
					$rows
				)) {
					throw new Exception('Gagal menyimpan detail history ' . $table_key . '.');
				}
			}
			if (!persediaan_history_generate_append_data(
				$this,
				$history_id,
				'generate_rekap_meta',
				'Metadata Generate Persediaan',
				array($meta)
			)) {
				throw new Exception('Gagal menyimpan metadata history Generate.');
			}
			if ((int) $legacy_history_id > 0
				&& !persediaan_history_generate_append_data(
					$this,
					$history_id,
					'generate_rekap_legacy_id',
					'ID history Generate lama',
					array((int) $legacy_history_id)
				)) {
				throw new Exception('Gagal menandai migrasi history Generate lama.');
			}

			$summary = array(
				'bulan' => $bulan,
				'generate_insert' => (int) (isset($result['count_copied']) ? $result['count_copied'] : 0),
				'pembelian_insert' => (int) (isset($result['count_purchase_updated']) ? $result['count_purchase_updated'] : 0),
				'total_pembelian' => count(isset($result['pembelian_rows']) && is_array($result['pembelian_rows']) ? $result['pembelian_rows'] : array()),
			);
			$summary_json = persediaan_history_generate_json_encode($summary);
			$updated = $summary_json !== false && $this->db->where('id', $history_id)->update('persediaan_history_generate', array(
				'tanggal_selesai' => $generated_at,
				'generate_insert' => $summary['generate_insert'],
				'pembelian_insert' => $summary['pembelian_insert'],
				'total_pembelian' => $summary['total_pembelian'],
				'summary_json' => $summary_json,
				'status' => 'selesai',
				'fase_terakhir' => 'generate',
			));
			if (!$updated || $this->db->trans_status() === false) {
				throw new Exception('Gagal menandai history Generate selesai.');
			}
		} catch (Throwable $e) {
			$this->db->where('id', $history_id)->update('persediaan_history_generate', array(
				'tanggal_selesai' => date('Y-m-d H:i:s'),
				'status' => 'gagal',
				'fase_terakhir' => 'gagal',
			));
			throw $e;
		}
		return $history_id;
	}

	private function migrate_legacy_generate_rekap_history($bulan)
	{
		if (!$this->db->table_exists('persediaan_generate_rekap_history')
			|| !$this->db->table_exists('persediaan_generate_rekap_history_detail')) {
			return;
		}
		foreach ($this->list_generate_rekap_history($bulan) as $legacy) {
			$legacy_id_json = persediaan_history_generate_json_encode(array((int) $legacy->id));
			$exists = $this->db->where('id_history', (int) $legacy->id)
				->where('jenis', 'generate_rekap_legacy_id')
				->where('data_json', $legacy_id_json)
				->limit(1)
				->get('persediaan_history_generate_data')
				->row();
			if ($exists) {
				continue;
			}
			$loaded = $this->load_generate_rekap_history((int) $legacy->id, $bulan);
			if (!$loaded) {
				continue;
			}
			$data = $loaded['data'];
			try {
				$history_id = $this->save_generate_rekap_history(
					$bulan,
					$data,
					$legacy->generated_at,
					(int) $legacy->id
				);
				if (!empty($legacy->nama_user)) {
					$this->db->where('id', $history_id)->update('persediaan_history_generate', array(
						'nama_user' => $legacy->nama_user,
					));
				}
			} catch (Throwable $e) {
				log_message('error', 'Migrasi history Generate lama #' . (int) $legacy->id . ' gagal: ' . $e->getMessage());
			}
		}
	}

	private function list_generate_rekap_history($bulan)
	{
		if (!$this->ensure_generate_rekap_history_tables()) {
			return array();
		}
		return $this->db->where('bulan_target', $bulan)
			->order_by('generated_at', 'DESC')
			->order_by('id', 'DESC')
			->limit(500)
			->get('persediaan_generate_rekap_history')
			->result();
	}

	private function load_generate_rekap_history($history_id, $bulan)
	{
		$query = $this->db->where('id', (int) $history_id)
			->where('bulan_target', $bulan)
			->limit(1)
			->get('persediaan_generate_rekap_history');
		$header = $query ? $query->row() : null;
		if (!$header) {
			return null;
		}

		$table_keys = array(
			'saldo_rows',
			'pembelian_rows',
			'pembelian_updated_rows',
			'produksi_rows',
			'produksi_updated_rows',
			'pecah_satuan_rows',
			'pecah_satuan_updated_rows',
			'penjualan_rows',
			'penjualan_updated_rows',
			'pembelian_saldo_negatif_rows',
			'produksi_saldo_negatif_rows',
			'pecah_satuan_saldo_negatif_rows',
			'penjualan_saldo_negatif_rows',
		);
		$data = array_fill_keys($table_keys, array());
		$details = $this->db->where('history_id', (int) $history_id)
			->order_by('row_no', 'ASC')
			->get('persediaan_generate_rekap_history_detail');
		if (!$details) {
			return null;
		}
		foreach ($details->result() as $detail) {
			if (!isset($data[$detail->table_key])) {
				continue;
			}
			$row = json_decode($detail->payload_json, true);
			if (json_last_error() === JSON_ERROR_NONE) {
				$data[$detail->table_key][] = $row;
			}
		}
		$meta = json_decode((string) $header->meta_json, true);
		if (is_array($meta)) {
			$data = array_merge($meta, $data);
		}

		return array(
			'header' => $header,
			'data' => $data,
		);
	}

	/**
	 * Generate Januari 2026 dari master Desember; tabel transaksi hanya dibaca.
	 */
	public function ajax_generate_januari_2026_master()
	{
		@set_time_limit(0);
		@ini_set('max_execution_time', '0');
		$this->output->set_header('Content-Type: application/x-ndjson; charset=utf-8');
		$this->output->set_header('Cache-Control: no-cache, no-store, must-revalidate');
		$this->output->set_header('X-Accel-Buffering: no');
		@ini_set('zlib.output_compression', '0');
		@ini_set('output_buffering', 'off');

		$emit = function ($event) {
			echo json_encode($event) . "\n";
			while (ob_get_level() > 0) {
				if (!@ob_end_flush()) {
					break;
				}
			}
			flush();
		};

		if (!$this->persediaan_user_can_generate()) {
			$emit(array('type' => 'result', 'ok' => false, 'message' => strip_tags(
				$this->persediaan_restricted_access_message('Generate Persediaan')
			)));
			return;
		}
		if (strtolower($this->input->method()) !== 'post'
			|| trim((string) $this->input->post('bulan', TRUE)) !== '2026-01') {
			$emit(array('type' => 'result', 'ok' => false, 'message' => 'Proses master ini hanya berlaku untuk Januari 2026.'));
			return;
		}

		$this->load->helper(array('persediaan_display', 'pembelian_persediaan'));
		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		try {
			$result = $this->proses_generate_januari_2026_dari_master($emit);
			$result = array_merge($result, $this->generate_jasa_rekap_bulanan('2026-01'));
			$this->attach_generate_rekap_history($result, '2026-01');
			$this->db->db_debug = $db_debug;
			$emit(array_merge(array('type' => 'result', 'ok' => true), $result));
		} catch (Throwable $e) {
			$this->db->trans_rollback();
			$this->db->db_debug = $db_debug;
			log_message('error', 'Generate persediaan Januari 2026 dari master gagal: ' . $e->getMessage());
			$emit(array('type' => 'result', 'ok' => false, 'message' => $e->getMessage()));
		}
	}

	public function ajax_generate_januari_2026_penjualan_candidates()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));
		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Proses manual penjualan')),
			));
			return;
		}
		if (strtolower($this->input->method()) !== 'post'
			|| trim((string) $this->input->post('bulan', TRUE)) !== '2026-01') {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Pemilihan persediaan ini hanya berlaku untuk Januari 2026.'));
			return;
		}
		if (!$this->db->table_exists('tbl_penjualan') || !$this->db->table_exists('persediaan')) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Tabel penjualan atau persediaan tidak tersedia.'));
			return;
		}

		$id_penjualan = (int) $this->input->post('id_penjualan', TRUE);
		if ($id_penjualan <= 0) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'ID penjualan tidak valid.'));
			return;
		}
		$sale_query = $this->db->query(
			"SELECT * FROM `tbl_penjualan`
			 WHERE `id` = ? AND `tgl_jual` >= ? AND `tgl_jual` < ?
			   AND LOWER(COALESCE(`nama_barang`, '')) NOT LIKE '%jasa%'",
			array($id_penjualan, '2026-01-01', '2026-02-01')
		);
		if ($sale_query === false) {
			$error = $this->db->error();
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Gagal membaca tbl_penjualan: ' . (isset($error['message']) ? $error['message'] : 'query gagal.'),
			));
			return;
		}
		$sale = $sale_query->row();
		if (!$sale) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Penjualan tidak ditemukan pada Januari 2026.'));
			return;
		}
		if (function_exists('penjualan_row_is_jasa') && penjualan_row_is_jasa($sale)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Record jasa tidak dapat diproses ke persediaan barang.'));
			return;
		}
		$jumlah = $this->parse_angka_persediaan(isset($sale->jumlah) ? $sale->jumlah : 0);
		if ($jumlah <= 0) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Jumlah penjualan harus lebih dari 0.'));
			return;
		}

		$hpp = $this->parse_angka_persediaan(isset($sale->hpp_persediaan) ? $sale->hpp_persediaan : 0);
		if ($hpp <= 0) {
			$hpp = $this->parse_angka_persediaan(isset($sale->hpp) ? $sale->hpp : 0);
		}
		if ($hpp <= 0) {
			$hpp = $this->parse_angka_persediaan(isset($sale->hpp_refered_manual) ? $sale->hpp_refered_manual : 0);
		}
		if ($hpp <= 0) {
			$hpp = $this->parse_angka_persediaan(isset($sale->harga_satuan_referensi) ? $sale->harga_satuan_referensi : 0);
		}
		if ($hpp <= 0 && !empty($sale->uuid_persediaan)) {
			$uuid_query = $this->db->query(
				"SELECT `namabarang`, `satuan`, `hpp` FROM `persediaan`
				 WHERE `uuid_persediaan` = ? AND `tanggal_beli` >= ? AND `tanggal_beli` < ?
				 ORDER BY `id` ASC LIMIT 1",
				array(trim((string) $sale->uuid_persediaan), '2026-01-01', '2026-02-01')
			);
			if ($uuid_query === false) {
				$error = $this->db->error();
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => 'Gagal mencari HPP persediaan: ' . (isset($error['message']) ? $error['message'] : 'query gagal.'),
				));
				return;
			}
			$uuid_row = $uuid_query->row();
			if ($uuid_row
				&& strcasecmp(trim((string) $uuid_row->namabarang), trim((string) $sale->nama_barang)) === 0
				&& strcasecmp(trim((string) $uuid_row->satuan), trim((string) $sale->satuan)) === 0) {
				$hpp = $this->parse_angka_persediaan($uuid_row->hpp);
			}
		}

		$ctx = persediaan_gen_v2_penjualan_ctx('2026-01');
		if (empty($ctx['ok'])) {
			persediaan_ajax_json_output($this, $ctx);
			return;
		}
		$map = persediaan_gen_v2_build_map_persediaan_bulan_range($this, '2026-01-01', '2026-01-31');
		$sale_for_match = clone $sale;
		$sale_for_match->harga_satuan = $hpp;
		$result = persediaan_gen_v2_cari_persediaan_mirip_penjualan($this, $ctx, $sale_for_match, 50, $map);
		$used_all_rows = false;
		$candidates = isset($result['rows']) && is_array($result['rows']) ? $result['rows'] : array();
		if (empty($candidates) && !empty($map['by_id'])) {
			$used_all_rows = true;
			$candidates = array_values($map['by_id']);
			usort($candidates, function ($left, $right) {
				$name_compare = strcasecmp(
					isset($left->namabarang) ? (string) $left->namabarang : '',
					isset($right->namabarang) ? (string) $right->namabarang : ''
				);
				return $name_compare !== 0 ? $name_compare : ((int) $left->id - (int) $right->id);
			});
		}

		$rows = array();
		foreach ($candidates as $candidate) {
			if (is_object($candidate)) {
				$candidate = get_object_vars($candidate);
			}
			$candidate_id = isset($candidate['id']) ? (int) $candidate['id'] : 0;
			$candidate_inventory = isset($map['by_id'][$candidate_id]) ? $map['by_id'][$candidate_id] : null;
			$rows[] = array(
				'score' => isset($candidate['score']) ? (int) $candidate['score'] : 0,
				'id' => $candidate_id,
				'uuid_persediaan' => isset($candidate['uuid_persediaan']) ? (string) $candidate['uuid_persediaan'] : '',
				'namabarang' => isset($candidate['namabarang']) ? (string) $candidate['namabarang'] : '',
				'satuan' => isset($candidate['satuan']) ? (string) $candidate['satuan'] : '',
				'tanggal_beli' => isset($candidate['tanggal_beli'])
					? (string) $candidate['tanggal_beli']
					: ($candidate_inventory && isset($candidate_inventory->tanggal_beli) ? (string) $candidate_inventory->tanggal_beli : ''),
				'hpp' => $this->parse_angka_persediaan(isset($candidate['hpp']) ? $candidate['hpp'] : 0),
				'sa' => $this->parse_angka_persediaan(isset($candidate['sa']) ? $candidate['sa'] : 0),
				'beli' => $this->parse_angka_persediaan(isset($candidate['beli']) ? $candidate['beli'] : 0),
				'total_10' => $this->parse_angka_persediaan(isset($candidate['total_10']) ? $candidate['total_10'] : 0),
				'penjualan' => $this->parse_angka_persediaan(isset($candidate['penjualan']) ? $candidate['penjualan'] : 0),
			);
		}

		persediaan_ajax_json_output($this, array(
			'ok' => true,
			'rows' => $rows,
			'fallback_all' => $used_all_rows,
			'penjualan' => array(
				'id' => $id_penjualan,
				'nama_barang' => isset($sale->nama_barang) ? (string) $sale->nama_barang : '',
				'satuan' => isset($sale->satuan) ? (string) $sale->satuan : '',
				'tgl_jual' => isset($sale->tgl_jual) ? (string) $sale->tgl_jual : '',
				'hpp' => $hpp,
				'harga_satuan' => $this->parse_angka_persediaan(isset($sale->harga_satuan) ? $sale->harga_satuan : 0),
				'jumlah' => $jumlah,
				'unit' => isset($sale->unit) ? (string) $sale->unit : '',
			),
		));
	}

	public function ajax_generate_januari_2026_penjualan_apply()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));
		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Proses manual penjualan')),
			));
			return;
		}
		if (strtolower($this->input->method()) !== 'post'
			|| trim((string) $this->input->post('bulan', TRUE)) !== '2026-01') {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Proses manual ini hanya berlaku untuk Januari 2026.'));
			return;
		}

		$id_penjualan = (int) $this->input->post('id_penjualan', TRUE);
		$id_persediaan = (int) $this->input->post('id_persediaan', TRUE);
		$expected_penjualan_raw = trim((string) $this->input->post('expected_penjualan', TRUE));
		$expected_total_raw = trim((string) $this->input->post('expected_total_10', TRUE));
		if ($id_penjualan <= 0 || $id_persediaan <= 0
			|| $expected_penjualan_raw === '' || !is_numeric($expected_penjualan_raw)
			|| $expected_total_raw === '' || !is_numeric($expected_total_raw)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Data penjualan, persediaan, atau snapshot tidak valid. Muat ulang pilihan persediaan.'));
			return;
		}

		$sale_query = $this->db->query(
			"SELECT * FROM `tbl_penjualan`
			 WHERE `id` = ? AND `tgl_jual` >= ? AND `tgl_jual` < ?
			   AND LOWER(COALESCE(`nama_barang`, '')) NOT LIKE '%jasa%'",
			array($id_penjualan, '2026-01-01', '2026-02-01')
		);
		if ($sale_query === false) {
			$error = $this->db->error();
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Gagal membaca tbl_penjualan: ' . (isset($error['message']) ? $error['message'] : 'query gagal.'),
			));
			return;
		}
		$sale = $sale_query->row();
		if (!$sale) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Penjualan tidak ditemukan pada Januari 2026.'));
			return;
		}
		if ((function_exists('penjualan_row_is_jasa') && penjualan_row_is_jasa($sale))
			|| $this->parse_angka_persediaan(isset($sale->jumlah) ? $sale->jumlah : 0) <= 0) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Record jasa atau jumlah penjualan tidak valid.'));
			return;
		}

		$unit_text = isset($sale->unit) ? trim((string) $sale->unit) : '';
		$unit_column = $unit_text !== '' ? persediaan_resolve_unit_column_from_text($this, $unit_text) : null;
		if ($unit_column === null && function_exists('penjualan_resolve_kolom_persediaan_unit_dari_penjualan')) {
			$unit_column = penjualan_resolve_kolom_persediaan_unit_dari_penjualan($this, $sale, false);
		}
		$unit_columns = penjualan_persediaan_kolom_unit_existing($this);
		$unit_column = $unit_column !== null
			? persediaan_resolve_db_field_name($this, $unit_column, 'persediaan')
			: '';
		if ($unit_column === '' || !in_array($unit_column, $unit_columns, true)
			|| !$this->db->field_exists($unit_column, 'persediaan')) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Unit "' . $unit_text . '" belum dapat dipetakan ke kolom unit persediaan. Tidak ada perubahan yang dilakukan.',
			));
			return;
		}

		$qty = $this->parse_angka_persediaan($sale->jumlah);
		$expected_penjualan = $this->parse_angka_persediaan($expected_penjualan_raw);
		$expected_total = $this->parse_angka_persediaan($expected_total_raw);
		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		$response = array('ok' => false, 'message' => 'Proses manual gagal.');
		try {
			if (!$this->db->trans_begin()) {
				throw new Exception('Tidak dapat memulai transaksi pembaruan persediaan.');
			}
			$pers_query = $this->db->query(
				"SELECT * FROM `persediaan`
				 WHERE `id` = ? AND `tanggal_beli` >= ? AND `tanggal_beli` < ?
				 LIMIT 1 FOR UPDATE",
				array($id_persediaan, '2026-01-01', '2026-02-01')
			);
			if ($pers_query === false) {
				$error = $this->db->error();
				throw new Exception('Gagal membaca record persediaan: ' . (isset($error['message']) ? $error['message'] : 'query gagal.'));
			}
			$inventory = $pers_query->row();
			if (!$inventory) {
				throw new Exception('Record persediaan tidak ditemukan pada Januari 2026.');
			}

			$current_sales = $this->parse_angka_persediaan(isset($inventory->penjualan) ? $inventory->penjualan : 0);
			$current_total = $this->parse_angka_persediaan(isset($inventory->total_10) ? $inventory->total_10 : 0);
			if (abs($current_sales - $expected_penjualan) > 0.0001
				|| abs($current_total - $expected_total) > 0.0001) {
				throw new Exception('Persediaan berubah sejak daftar dimuat. Muat ulang daftar kandidat sebelum memproses ulang.');
			}
			if ($current_total + 0.0000001 < $qty) {
				throw new Exception(
					'Stok total_10 (' . $this->format_angka_persediaan($current_total)
					. ') kurang dari jumlah penjualan ('
					. $this->format_angka_persediaan($qty)
					. '). Penjualan tidak diproses agar saldo tidak minus.'
				);
			}

			$match_ref = persediaan_source_row_effective_match_ref($sale, array(
				'nama_keys' => array('nama_barang'),
				'hpp_keys' => array('hpp_persediaan', 'hpp', 'harga_satuan_referensi', 'harga_satuan'),
			));
			if (!persediaan_generate_identity_matches(
				$inventory,
				$match_ref['nama_barang'],
				$match_ref['hpp'],
				$match_ref['satuan']
			)) {
				throw new Exception('Nama barang, satuan, dan HPP penjualan tidak sama persis dengan persediaan terpilih.');
			}

			$penjualan_baru = $current_sales + $qty;
			$total_baru = $current_total - $qty;
			if ($total_baru < -0.0000001) {
				throw new Exception('Pemeriksaan stok gagal: jumlah penjualan akan membuat total_10 persediaan menjadi minus.');
			}
			if ($total_baru < 0) {
				$total_baru = 0;
			}
			$unit_baru = $this->parse_angka_persediaan(isset($inventory->{$unit_column}) ? $inventory->{$unit_column} : 0) + $qty;
			$data_update = array(
				'penjualan' => (int) round($penjualan_baru),
				'total_10' => $this->format_angka_persediaan($total_baru),
				$unit_column => $this->format_angka_persediaan($unit_baru),
			);
			if ($this->db->field_exists('nilai_persediaan', 'persediaan')) {
				$hpp_inventory = $this->parse_angka_persediaan(isset($inventory->hpp) ? $inventory->hpp : 0);
				$data_update['nilai_persediaan'] = $this->format_angka_persediaan($total_baru * $hpp_inventory);
			}
			if (!$this->db->where('id', $id_persediaan)->update('persediaan', $data_update)) {
				$error = $this->db->error();
				throw new Exception('Gagal memperbarui persediaan: ' . (isset($error['message']) ? $error['message'] : 'query gagal.'));
			}
			if ($this->db->trans_status() === false) {
				throw new Exception('Transaksi pembaruan persediaan gagal.');
			}
			$updated_query = $this->db->where('id', $id_persediaan)->limit(1)->get('persediaan');
			if (!$updated_query) {
				throw new Exception('Gagal memverifikasi hasil pembaruan persediaan.');
			}
			$updated_inventory = $updated_query->row_array();
			if (!$updated_inventory
				|| abs($this->parse_angka_persediaan($updated_inventory['penjualan']) - round($penjualan_baru)) > 0.0001
				|| abs($this->parse_angka_persediaan($updated_inventory['total_10']) - $total_baru) > 0.0001
				|| abs($this->parse_angka_persediaan(isset($updated_inventory[$unit_column]) ? $updated_inventory[$unit_column] : 0) - $unit_baru) > 0.0001) {
				throw new Exception('Verifikasi hasil pembaruan persediaan tidak sesuai.');
			}
			if (!$this->db->trans_commit()) {
				throw new Exception('Gagal menyimpan transaksi pembaruan persediaan.');
			}
			$response = array(
				'ok' => true,
				'message' => 'Penjualan id=' . $id_penjualan . ' diproses ke persediaan id=' . $id_persediaan
					. '. Hanya tabel persediaan yang diperbarui; tbl_penjualan dan tbl_pembelian tidak diubah.',
				'persediaan' => $this->generate_januari_2026_row_payload($updated_inventory, $unit_columns),
				'unit_columns' => $unit_columns,
				'unit_column' => $unit_column,
			);
		} catch (Throwable $e) {
			$this->db->trans_rollback();
			log_message('error', 'Proses manual penjualan Januari 2026 gagal: ' . $e->getMessage());
			$response = array('ok' => false, 'message' => $e->getMessage());
		}
		$this->db->db_debug = $db_debug;
		persediaan_ajax_json_output($this, $response);
	}

	private function proses_generate_januari_2026_dari_master($emit)
	{
		$master_table = 'persediaan_12_2025_master';
		foreach (array($master_table, 'persediaan', 'tbl_pembelian', 'tbl_penjualan', 'tbl_pembelian_pecah_satuan') as $table) {
			if (!$this->db->table_exists($table)) {
				throw new Exception('Tabel ' . $table . ' tidak tersedia; data persediaan Januari tidak diubah.');
			}
		}
		foreach (array('tanggal_beli', 'tgl_persediaan', 'tanggal') as $field) {
			if (!$this->db->field_exists($field, 'persediaan')) {
				throw new Exception('Kolom persediaan.' . $field . ' tidak tersedia.');
			}
		}
		foreach (array('namabarang', 'satuan', 'hpp', 'sa', 'beli', 'tuj', 'total_10', 'nilai_persediaan', 'uuid_persediaan', 'pecah_satuan') as $field) {
			if (!$this->db->field_exists($field, 'persediaan')) {
				throw new Exception('Kolom persediaan.' . $field . ' tidak tersedia.');
			}
		}

		$emit(array(
			'type' => 'progress', 'percent' => 3,
			'phase_label' => 'Tahap 1 dari 7 — Saldo awal Januari',
			'message' => 'Memeriksa master Desember 2025 dan data Januari yang akan diganti...',
			'processed' => 0, 'total' => 0,
		));
		$this->db->trans_begin();
		$master_rows = $this->db->query("SELECT * FROM `{$master_table}` ORDER BY `id` ASC");
		if ($master_rows === false) {
			throw new Exception('Gagal membaca master persediaan Desember 2025: ' . $this->db->error()['message']);
		}
		$master_rows = $master_rows->result();
		if (empty($master_rows)) {
			throw new Exception('Tabel master persediaan Desember 2025 kosong; data Januari tidak diubah.');
		}
		foreach ($master_rows as $master_row) {
			$master_stock = $this->parse_angka_persediaan(
				isset($master_row->total_10) ? $master_row->total_10 : 0
			);
			if ($master_stock < -0.0000001) {
				throw new Exception(
					'Generate Januari dihentikan: master Desember 2025 memiliki total_10 negatif '
					. '(id=' . (isset($master_row->id) ? (int) $master_row->id : 0)
					. ', total_10=' . $this->format_angka_persediaan($master_stock)
					. '). Perbaiki saldo sumber sebelum generate.'
				);
			}
		}

		$delete = $this->db->query(
			"DELETE FROM `persediaan`
			WHERE (`tanggal_beli` >= ? AND `tanggal_beli` < ?)
				OR (`tgl_persediaan` >= ? AND `tgl_persediaan` < ?)",
			array('2026-01-01', '2026-02-01', '2026-01-01', '2026-02-01')
		);
		if ($delete === false) {
			throw new Exception('Gagal menghapus persediaan Januari 2026: ' . $this->db->error()['message']);
		}
		$deleted = $this->db->affected_rows();
		$remaining_target_query = $this->db->query(
			"SELECT COUNT(*) AS `jml` FROM `persediaan`
			WHERE (`tanggal_beli` >= ? AND `tanggal_beli` < ?)
				OR (`tgl_persediaan` >= ? AND `tgl_persediaan` < ?)",
			array('2026-01-01', '2026-02-01', '2026-01-01', '2026-02-01')
		);
		if ($remaining_target_query === false) {
			throw new Exception('Gagal memverifikasi penghapusan data persediaan Januari 2026: '
				. $this->db->error()['message']);
		}
		$remaining_target_row = $remaining_target_query->row();
		if (!$remaining_target_row || (int) $remaining_target_row->jml !== 0) {
			throw new Exception('Data persediaan Januari 2026 belum kosong setelah penghapusan; proses dihentikan.');
		}
		$max_row = $this->db->query("SELECT COALESCE(MAX(`id`), 0) AS max_id FROM `persediaan`")->row();
		$next_id = $max_row ? ((int) $max_row->max_id + 1) : 1;
		$target_fields = $this->db->list_fields('persediaan');
		$field_lookup = array();
		foreach ($target_fields as $field) {
			$field_lookup[strtolower($field)] = $field;
		}
		$unit_columns = penjualan_persediaan_kolom_unit_existing($this);
		$inventory_by_id = array();
		$inventory_key_index = array();
		$inventory_uuid_index = array();
		$saldo_rows = array();

		foreach ($master_rows as $index => $source_row) {
			$source = get_object_vars($source_row);
			$insert = array();
			foreach ($target_fields as $field) {
				if ($field !== 'id' && array_key_exists($field, $source)) {
					$insert[$field] = $source[$field];
				}
			}
			$id = $next_id++;
			$insert['id'] = $id;
			$insert['tanggal_beli'] = '2026-01-01';
			$insert['tgl_persediaan'] = '2026-01-01';
			$insert['tanggal'] = '01/01/2026';
			$uuid_field = $field_lookup['uuid_persediaan'];
			$uuid = isset($insert[$uuid_field]) ? trim((string) $insert[$uuid_field]) : '';
			if ($uuid === '') {
				$uuid = $this->generate_buat_uuid_unik_persediaan('uuid_persediaan');
			}
			if ($uuid === '') {
				throw new Exception('Gagal membuat UUID untuk saldo awal Januari dari master id='
					. (isset($source['id']) ? (int) $source['id'] : '?') . '.');
			}
			$insert[$uuid_field] = $uuid;

			$sa = $this->parse_angka_persediaan(isset($source['total_10']) ? $source['total_10'] : 0);
			$hpp = $this->parse_angka_persediaan(isset($source['hpp']) ? $source['hpp'] : 0);
			$insert['sa'] = $this->format_angka_persediaan($sa);
			$insert['beli'] = '0';
			$insert['total_10'] = $this->format_angka_persediaan($sa);
			$insert['nilai_persediaan'] = $this->format_angka_persediaan($sa * $hpp);
			$insert['tuj'] = $this->format_angka_persediaan($sa);
			foreach (array('produksi', 'pecah_satuan_masuk', 'penjualan', 'pecah_satuan', 'bahan_produksi') as $field) {
				if (isset($field_lookup[$field])) {
					$insert[$field_lookup[$field]] = '0';
				}
			}
			foreach ($unit_columns as $field) {
				$insert[$field] = '0';
			}

			if (!$this->db->insert('persediaan', $insert)) {
				throw new Exception('Gagal menyalin record master id='
					. (isset($source['id']) ? (int) $source['id'] : '?') . ': ' . $this->db->error()['message']);
			}
			$record = $insert;
			$record['id'] = $id;
			$inventory_by_id[$id] = $record;
			$key = $this->generate_match_key_pembelian_nama_satuan_hpp_exact(
				isset($record['namabarang']) ? $record['namabarang'] : '',
				isset($record['satuan']) ? $record['satuan'] : '',
				isset($record['hpp']) ? $record['hpp'] : 0
			);
			if ($key !== '' && !isset($inventory_key_index[$key])) {
				$inventory_key_index[$key] = $id;
			}
			$uuid = strtolower(trim((string) (isset($record['uuid_persediaan']) ? $record['uuid_persediaan'] : '')));
			if ($uuid !== '') {
				if (!isset($inventory_uuid_index[$uuid])) {
					$inventory_uuid_index[$uuid] = array();
				}
				$inventory_uuid_index[$uuid][] = $id;
			}
			$saldo_rows[] = $this->generate_januari_2026_row_payload($record, $unit_columns);
			if (($index + 1) % 100 === 0 || $index + 1 === count($master_rows)) {
				$emit(array(
					'type' => 'progress', 'percent' => 10 + (int) floor(25 * (($index + 1) / count($master_rows))),
					'phase_label' => 'Tahap 1 dari 7 — Saldo awal Januari',
					'message' => 'Menyalin saldo awal dari persediaan_12_2025_master...',
					'processed' => $index + 1, 'total' => count($master_rows),
				));
			}
		}

		$purchase_query = $this->db->query(
			"SELECT * FROM `tbl_pembelian`
			 WHERE `tgl_po` >= ? AND `tgl_po` < ?
			 ORDER BY `tgl_po` ASC, `id` ASC",
			array('2026-01-01', '2026-02-01')
		);
		if ($purchase_query === false) {
			throw new Exception('Gagal membaca pembelian Januari 2026: ' . $this->db->error()['message']);
		}
		$purchase_rows_source = $purchase_query->result();
		$purchase_totals = array();
		$purchase_spop_by_id = array();
		$purchase_uuid_spop_by_id = array();
		$purchase_rows = array();
		$purchase_inserted = 0;
		$sum_purchase_quantity = 0.0;
		$sum_purchase_nominal = 0.0;
		$purchase_count = count($purchase_rows_source);
		$emit(array(
			'type' => 'progress', 'percent' => 38,
			'phase_label' => 'Tahap 2 dari 7 — Pembelian Januari',
			'message' => 'Mencocokkan pembelian berdasarkan nama barang, satuan, dan HPP...',
			'processed' => 0, 'total' => $purchase_count,
		));
		foreach ($purchase_rows_source as $index => $purchase) {
			$name = isset($purchase->uraian) ? trim((string) $purchase->uraian) : '';
			$unit = isset($purchase->satuan) ? trim((string) $purchase->satuan) : '';
			$qty = $this->parse_angka_persediaan(isset($purchase->jumlah) ? $purchase->jumlah : 0);
			$sum_purchase_quantity += $qty;
			$hpp = $this->parse_angka_persediaan(isset($purchase->harga_satuan) ? $purchase->harga_satuan : 0);
			$purchase_nominal = $qty * $hpp;
			$sum_purchase_nominal += $purchase_nominal;
			$key = $this->generate_match_key_pembelian_nama_satuan_hpp_exact($name, $unit, $hpp);
			$id = ($key !== '' && isset($inventory_key_index[$key])) ? (int) $inventory_key_index[$key] : 0;
			$inserted = false;
			if ($id === 0 && $key !== '' && $qty > 0) {
				$tgl_po = $this->normalize_tanggal_po_persediaan(isset($purchase->tgl_po) ? $purchase->tgl_po : '');
				if ($tgl_po === '') {
					throw new Exception('Tanggal PO pembelian id=' . (int) (isset($purchase->id) ? $purchase->id : 0) . ' tidak valid.');
				}
				$id = $next_id++;
				$insert = array(
					'id' => $id,
					'tanggal_beli' => $tgl_po,
					'tgl_persediaan' => $tgl_po,
					'tanggal' => date('d/m/Y', strtotime($tgl_po)),
					'namabarang' => $name,
					'satuan' => $unit,
					'hpp' => $this->format_angka_persediaan($hpp),
					'sa' => '0',
					'beli' => '0',
					'tuj' => '0',
					'total_10' => '0',
					'nilai_persediaan' => '0',
					'spop' => isset($purchase->spop) ? (string) $purchase->spop : '0',
				);
				if (isset($field_lookup['produksi'])) {
					$insert[$field_lookup['produksi']] = '0';
				}
				if (isset($field_lookup['pecah_satuan_masuk'])) {
					$insert[$field_lookup['pecah_satuan_masuk']] = '0';
				}
				if (isset($field_lookup['penjualan'])) {
					$insert[$field_lookup['penjualan']] = '0';
				}
				if (isset($field_lookup['pecah_satuan'])) {
					$insert[$field_lookup['pecah_satuan']] = '0';
				}
				if (isset($field_lookup['bahan_produksi'])) {
					$insert[$field_lookup['bahan_produksi']] = '0';
				}
				if (isset($field_lookup['kategori'])) {
					$insert[$field_lookup['kategori']] = 'barang';
				}
				foreach (array('uuid_persediaan', 'uuid_barang', 'uuid_spop', 'kode_barang') as $field) {
					if (isset($field_lookup[$field]) && isset($purchase->{$field}) && trim((string) $purchase->{$field}) !== '') {
						$insert[$field_lookup[$field]] = trim((string) $purchase->{$field});
					}
				}
				if (isset($field_lookup['uuid_persediaan_lama'])) {
					$insert[$field_lookup['uuid_persediaan_lama']] = 'gen_pembelian:' . (int) (isset($purchase->id) ? $purchase->id : 0);
				}
				foreach ($unit_columns as $field) {
					$insert[$field] = '0';
				}
				$insert = array_intersect_key($insert, array_flip($target_fields));
				if (!isset($insert[$field_lookup['uuid_persediaan']])) {
					$this->db->set($field_lookup['uuid_persediaan'], "REPLACE(UUID(), '-', '')", false);
				}
				if (!$this->db->insert('persediaan', $insert)) {
					throw new Exception('Gagal membuat persediaan dari pembelian id='
						. (int) (isset($purchase->id) ? $purchase->id : 0) . ': ' . $this->db->error()['message']);
				}
				if (!isset($insert[$field_lookup['uuid_persediaan']])) {
					$uuid_row = $this->db->select($field_lookup['uuid_persediaan'])
						->where('id', $id)->limit(1)->get('persediaan')->row_array();
					$insert[$field_lookup['uuid_persediaan']] = $uuid_row
						? (string) $uuid_row[$field_lookup['uuid_persediaan']]
						: '';
				}
				$inventory_by_id[$id] = $insert;
				$inventory_key_index[$key] = $id;
				$new_uuid = strtolower(trim((string) (isset($insert[$field_lookup['uuid_persediaan']])
					? $insert[$field_lookup['uuid_persediaan']] : '')));
				if ($new_uuid !== '') {
					if (!isset($inventory_uuid_index[$new_uuid])) {
						$inventory_uuid_index[$new_uuid] = array();
					}
					$inventory_uuid_index[$new_uuid][] = $id;
				}
				$purchase_inserted++;
				$inserted = true;
			}
			if ($id > 0) {
				if (!isset($purchase_totals[$id])) {
					$purchase_totals[$id] = 0.0;
				}
				$purchase_totals[$id] += $qty;
				if (isset($purchase->spop) && trim((string) $purchase->spop) !== '') {
					$purchase_spop_by_id[$id] = trim((string) $purchase->spop);
				}
				if (isset($purchase->uuid_spop) && trim((string) $purchase->uuid_spop) !== '') {
					$purchase_uuid_spop_by_id[$id] = trim((string) $purchase->uuid_spop);
				}
			}
			$purchase_rows[] = array(
				'id' => isset($purchase->id) ? (int) $purchase->id : 0,
				'tgl_po' => isset($purchase->tgl_po) ? (string) $purchase->tgl_po : '',
				'spop' => isset($purchase->spop) ? (string) $purchase->spop : '',
				'supplier_nama' => isset($purchase->supplier_nama) ? (string) $purchase->supplier_nama : '',
				'uraian' => $name,
				'jumlah' => $qty,
				'satuan' => $unit,
				'harga_satuan' => $hpp,
				'harga_total' => $purchase_nominal,
				'uuid_persediaan' => isset($purchase->uuid_persediaan) ? (string) $purchase->uuid_persediaan : '',
				'status' => $inserted ? 'INSERT BARU' : ($id > 0 ? 'COCOK' : 'TIDAK COCOK'),
				'id_persediaan' => $id,
			);
			if (($index + 1) % 100 === 0 || $index + 1 === $purchase_count) {
				$emit(array(
					'type' => 'progress', 'percent' => 38 + (int) floor(12 * (($index + 1) / max(1, $purchase_count))),
					'phase_label' => 'Tahap 2 dari 7 — Pembelian Januari',
					'message' => 'Membaca dan mencocokkan tbl_pembelian...',
					'processed' => $index + 1, 'total' => $purchase_count,
				));
			}
		}
		$sum_purchase_applied = array_sum($purchase_totals);
		if (abs($sum_purchase_quantity - $sum_purchase_applied) > 0.0001) {
			throw new Exception(
				'Total beli persediaan tidak sama dengan SUM(tbl_pembelian.jumlah). '
				. 'Sumber=' . $this->format_angka_persediaan($sum_purchase_quantity)
				. ', terpetakan=' . $this->format_angka_persediaan($sum_purchase_applied)
				. '. Perubahan dibatalkan; periksa pembelian yang nama, satuan, atau HPP-nya kosong.'
			);
		}
		$sum_purchase_applied_nominal = 0.0;
		foreach ($purchase_totals as $id => $qty) {
			$record = $inventory_by_id[$id];
			$sa = $this->parse_angka_persediaan(isset($record['sa']) ? $record['sa'] : 0);
			$hpp = $this->parse_angka_persediaan(isset($record['hpp']) ? $record['hpp'] : 0);
			$total = $sa + $qty;
			$sum_purchase_applied_nominal += $qty * $hpp;
			$values = array(
				'beli' => $this->format_angka_persediaan($qty),
				'total_10' => $this->format_angka_persediaan($total),
				'nilai_persediaan' => $this->format_angka_persediaan($total * $hpp),
				'tuj' => $this->format_angka_persediaan($total),
			);
			if (isset($purchase_spop_by_id[$id]) && isset($field_lookup['spop'])) {
				$values[$field_lookup['spop']] = $purchase_spop_by_id[$id];
			}
			if (isset($purchase_uuid_spop_by_id[$id]) && isset($field_lookup['uuid_spop'])) {
				$values[$field_lookup['uuid_spop']] = $purchase_uuid_spop_by_id[$id];
			}
			$this->db->where('id', (int) $id);
			if (!$this->db->update('persediaan', $values)) {
				throw new Exception('Gagal memperbarui beli persediaan id=' . (int) $id . ': ' . $this->db->error()['message']);
			}
			foreach ($values as $field => $value) {
				$inventory_by_id[$id][$field] = $value;
			}
		}
		if (abs($sum_purchase_nominal - $sum_purchase_applied_nominal) > 0.01) {
			throw new Exception(
				'Nominal beli persediaan tidak sama dengan SUM(tbl_pembelian.jumlah × harga_satuan). '
				. 'Sumber=' . $this->format_angka_persediaan($sum_purchase_nominal)
				. ', terpetakan=' . $this->format_angka_persediaan($sum_purchase_applied_nominal)
				. '. Perubahan dibatalkan; periksa HPP pada data persediaan.'
			);
		}
		$purchase_updated_rows = array();
		foreach ($inventory_by_id as $record) {
			$purchase_updated_rows[] = $this->generate_januari_2026_row_payload($record, $unit_columns);
		}
		$emit(array(
			'type' => 'progress', 'percent' => 52,
			'phase_label' => 'Tahap 3 dari 7 — Hasil pembelian',
			'message' => 'Nilai beli, total_10, dan nilai persediaan sudah diterapkan.',
			'processed' => count($purchase_totals), 'total' => count($purchase_totals),
		));

		if (!$this->db->table_exists('sys_unit_produk')) {
			throw new Exception('Tabel sys_unit_produk tidak tersedia; produksi Januari 2026 tidak dapat diproses.');
		}
		$production_total = persediaan_gen_v2_count_unit_produk_bulan($this, '2026-01-01', '2026-01-31');
		$emit(array(
			'type' => 'progress', 'percent' => 54,
			'phase_label' => 'Tahap 4 dari 7 — Data produksi Januari',
			'message' => 'Menerapkan hasil sys_unit_produk ke saldo awal atau membuat persediaan baru...',
			'processed' => 0, 'total' => $production_total,
		));
		$production_apply = $this->proses_generate_apply_produksi_unit_produk('2026-01');
		$production_rows = isset($production_apply['rows']) && is_array($production_apply['rows'])
			? $production_apply['rows']
			: array();
		$production_material_apply = array(
			'matched' => 0,
			'skipped' => 0,
			'flushed' => 0,
			'with_bahan' => 0,
		);
		$production_material_rows = array();
		if ($production_total > 0) {
			if (!$this->db->table_exists('sys_unit_produk_bahan')) {
				throw new Exception('Tabel sys_unit_produk_bahan tidak tersedia; bahan produksi tidak dapat diperiksa.');
			}
			$material_ctx = array(
				'bulan' => '2026-01',
				'tanggal_beli' => '2026-01-01',
				'tanggal_beli_target' => '2026-01-01',
				'tgl_awal' => '2026-01-01',
				'tgl_akhir' => '2026-01-31',
				'allow_negative_stock' => 1,
			);
			$production_material_apply = persediaan_generate_recalculate_reapply_produksi_bulan($this, $material_ctx);
			$production_material_rows = persediaan_gen_proses_produksi_load_bahan_rows(
				$this,
				$material_ctx['tgl_awal'],
				$material_ctx['tgl_akhir']
			);

			$production_uuid_by_id = array();
			foreach (persediaan_gen_v2_load_unit_produk_bulan_rows(
				$this,
				$material_ctx['tgl_awal'],
				$material_ctx['tgl_akhir']
			) as $production_source) {
				$source_id = isset($production_source->id) ? (int) $production_source->id : 0;
				$source_uuid = isset($production_source->uuid_persediaan)
					? trim((string) $production_source->uuid_persediaan)
					: '';
				if ($source_id > 0 && $source_uuid !== '') {
					$production_uuid_by_id[$source_id] = $source_uuid;
				}
			}

			$materials_by_production = array();
			foreach ($production_material_rows as $material_row) {
				$production_uuid = isset($material_row->uuid_persediaan)
					? trim((string) $material_row->uuid_persediaan)
					: '';
				if ($production_uuid === '') {
					continue;
				}
				if (!isset($materials_by_production[$production_uuid])) {
					$materials_by_production[$production_uuid] = array();
				}
				$quantity = isset($material_row->jumlah_bahan_num)
					? (float) $material_row->jumlah_bahan_num
					: $this->parse_angka_persediaan(isset($material_row->jumlah_bahan) ? $material_row->jumlah_bahan : 0);
				$material_status = $quantity <= 0
					? 'JUMLAH TIDAK VALID'
					: (!empty($material_row->match_persediaan) ? 'TERPROSES' : 'TIDAK COCOK');
				$materials_by_production[$production_uuid][] = array(
					'nama' => isset($material_row->nama_bahan_tampil) && trim((string) $material_row->nama_bahan_tampil) !== ''
						? (string) $material_row->nama_bahan_tampil
						: (isset($material_row->nama_barang_bahan) ? (string) $material_row->nama_barang_bahan : ''),
					'satuan' => isset($material_row->satuan_tampil) ? (string) $material_row->satuan_tampil : '',
					'jumlah' => $this->format_angka_persediaan($quantity),
					'status' => $material_status,
					'id_persediaan' => !empty($material_row->id_persediaan_bahan) ? (int) $material_row->id_persediaan_bahan : 0,
					'keterangan' => isset($material_row->alasan_persediaan) ? (string) $material_row->alasan_persediaan : '',
				);
			}
			$this->load->helper('pembelian_persediaan');

			foreach ($production_rows as &$production_row) {
				$source_id = isset($production_row['id_unit_produk']) ? (int) $production_row['id_unit_produk'] : 0;
				$source_uuid = isset($production_uuid_by_id[$source_id]) ? $production_uuid_by_id[$source_id] : '';
				$materials = $source_uuid !== '' && isset($materials_by_production[$source_uuid])
					? $materials_by_production[$source_uuid]
					: array();
				$material_summaries = array();
				foreach ($materials as $material) {
					$summary = $material['nama'] . ' ' . $material['jumlah']
						. ($material['satuan'] !== '' ? ' ' . $material['satuan'] : '')
						. ' - ' . $material['status'];
					if ($material['id_persediaan'] > 0) {
						$summary .= ' (Persediaan #' . $material['id_persediaan'] . ')';
					} elseif ($material['keterangan'] !== '') {
						$summary .= ' (' . $material['keterangan'] . ')';
					}
					$material_summaries[] = $summary;
				}
				$production_row['jumlah_bahan'] = count($materials);
				$production_row['pemeriksaan_bahan'] = empty($materials)
					? ($source_uuid === ''
						? 'UUID produk kosong; bahan tidak dapat dikaitkan ke record produksi ini.'
						: 'Tidak ada record bahan yang terhubung ke produksi ini.')
					: implode('; ', $material_summaries);
			}
			unset($production_row);
		}
		$emit(array(
			'type' => 'progress', 'percent' => 63,
			'phase_label' => 'Tahap 5 dari 7 — Hasil produksi dan bahan ke persediaan',
			'message' => 'Produksi diproses: ' . count($production_rows) . ' dari ' . $production_total
				. ' record; bahan diperiksa: ' . (int) $production_material_apply['matched']
				. ' cocok, ' . (int) $production_material_apply['skipped'] . ' belum terpetakan.',
			'processed' => count($production_rows), 'total' => $production_total,
		));

		$production_inventory_query = $this->db->query(
			"SELECT * FROM `persediaan`
			 WHERE `tanggal_beli` >= ? AND `tanggal_beli` < ?
			 ORDER BY `namabarang` ASC, `id` ASC",
			array('2026-01-01', '2026-02-01')
		);
		if ($production_inventory_query === false) {
			throw new Exception('Gagal membaca persediaan setelah proses produksi: ' . $this->db->error()['message']);
		}
		$inventory_by_id = array();
		$inventory_key_index = array();
		$inventory_uuid_index = array();
		$production_updated_rows = array();
		foreach ($production_inventory_query->result() as $production_inventory_row) {
			$record = get_object_vars($production_inventory_row);
			$id = isset($record['id']) ? (int) $record['id'] : 0;
			if ($id <= 0) {
				continue;
			}
			$inventory_by_id[$id] = $record;
			$key = $this->generate_match_key_nama_satuan_hpp(
				isset($record['namabarang']) ? $record['namabarang'] : '',
				isset($record['satuan']) ? $record['satuan'] : '',
				isset($record['hpp']) ? $record['hpp'] : 0
			);
			if ($key !== '' && !isset($inventory_key_index[$key])) {
				$inventory_key_index[$key] = $id;
			}
			$uuid = strtolower(trim((string) (isset($record['uuid_persediaan']) ? $record['uuid_persediaan'] : '')));
			if ($uuid !== '') {
				if (!isset($inventory_uuid_index[$uuid])) {
					$inventory_uuid_index[$uuid] = array();
				}
				$inventory_uuid_index[$uuid][] = $id;
			}
			$production_payload = $this->generate_januari_2026_row_payload($record, $unit_columns);
			$production_payload['pecah_satuan'] = $this->parse_angka_persediaan(
				isset($record['pecah_satuan']) ? $record['pecah_satuan'] : 0
			);
			$production_updated_rows[] = $production_payload;
		}

		$pecah_ctx = array(
			'tanggal_beli' => '2026-01-01',
			'tanggal_beli_target' => '2026-01-01',
			'tgl_awal' => '2026-01-01',
			'tgl_akhir' => '2026-01-31',
			'allow_negative_stock' => 1,
			'already_reset' => true,
			'require_source_match' => true,
			'read_only_sources' => true,
			'count_split_as_beli' => false,
		);
		$pecah_total = persediaan_gen_v2_count_pecah_satuan_bulan($this, '2026-01-01', '2026-01-31');
		$emit(array(
			'type' => 'progress', 'percent' => 65,
			'phase_label' => 'Tahap 6 dari 7 — Data pecah satuan Januari',
			'message' => 'Memproses pecah satuan dan memperbarui stok barang asal serta hasil pecahan...',
			'processed' => 0, 'total' => $pecah_total,
		));
		$pecah_apply = persediaan_generate_recalculate_reapply_pecah_satuan_bulan($this, $pecah_ctx);
		$pecah_source_rows = persediaan_gen_proses_pecah_satuan_load_rows($this, '2026-01');
		$pecah_applied_ids = array();
		$pecah_applied_rows = isset($pecah_apply['processed_rows']) && is_array($pecah_apply['processed_rows'])
			? $pecah_apply['processed_rows']
			: array();
		foreach (isset($pecah_apply['processed_ids']) && is_array($pecah_apply['processed_ids'])
			? $pecah_apply['processed_ids']
			: array() as $applied_id) {
			$pecah_applied_ids[(int) $applied_id] = true;
		}
		$pecah_skipped_reasons = isset($pecah_apply['skip_reasons']) && is_array($pecah_apply['skip_reasons'])
			? $pecah_apply['skip_reasons']
			: array();
		$pecah_rows = array();
		foreach ($pecah_source_rows as $pecah_source_row) {
			$pecah_id = isset($pecah_source_row->id) ? (int) $pecah_source_row->id : 0;
			$is_applied = isset($pecah_applied_ids[$pecah_id]);
			$pecah_qty = pecah_satuan_jumlah_pecah_efektif_dari_record($pecah_source_row);
			$source_date = isset($pecah_source_row->proses_input) && trim((string) $pecah_source_row->proses_input) !== ''
				? (string) $pecah_source_row->proses_input
				: (isset($pecah_source_row->tgl_po) ? (string) $pecah_source_row->tgl_po : '');
			$applied_row = isset($pecah_applied_rows[$pecah_id]) && is_array($pecah_applied_rows[$pecah_id])
				? $pecah_applied_rows[$pecah_id]
				: array();
			$pecah_rows[] = array(
				'id_pecah' => $pecah_id,
				'tgl_proses' => $source_date,
				'uraian' => isset($pecah_source_row->uraian) ? (string) $pecah_source_row->uraian : '',
				'satuan' => isset($pecah_source_row->satuan) ? (string) $pecah_source_row->satuan : '',
				'hpp' => $this->parse_angka_persediaan(isset($pecah_source_row->harga_satuan) ? $pecah_source_row->harga_satuan : 0),
				'jumlah_pecah' => $pecah_qty,
				'nama_barang_baru' => isset($pecah_source_row->nama_barang_baru) ? (string) $pecah_source_row->nama_barang_baru : '',
				'satuan_barang_baru' => isset($pecah_source_row->satuan_barang_baru) ? (string) $pecah_source_row->satuan_barang_baru : '',
				'hpp_barang_baru' => $this->parse_angka_persediaan(isset($pecah_source_row->harga_satuan_barang_baru) ? $pecah_source_row->harga_satuan_barang_baru : 0),
				'jumlah_barang_baru' => $this->parse_angka_persediaan(isset($pecah_source_row->jumlah_barang_baru) ? $pecah_source_row->jumlah_barang_baru : 0),
				'id_persediaan_sumber' => isset($applied_row['id_persediaan_sumber'])
					? (int) $applied_row['id_persediaan_sumber']
					: (isset($pecah_source_row->id_persediaan_sumber) ? (int) $pecah_source_row->id_persediaan_sumber : 0),
				'id_persediaan_target' => isset($applied_row['id_persediaan_target'])
					? (int) $applied_row['id_persediaan_target']
					: (isset($pecah_source_row->id_persediaan_target) ? (int) $pecah_source_row->id_persediaan_target : 0),
				'status' => $is_applied ? 'DIPROSES' : 'TIDAK DIPROSES',
				'keterangan' => $is_applied
					? 'Jumlah pecah dikurangi dari persediaan sumber dan jumlah hasil ditambahkan ke persediaan target.'
					: (isset($pecah_skipped_reasons[$pecah_id])
						? (string) $pecah_skipped_reasons[$pecah_id]
						: (isset($pecah_source_row->status_keterangan) ? (string) $pecah_source_row->status_keterangan : 'Tidak cocok dengan persediaan.')),
			);
		}
		$emit(array(
			'type' => 'progress', 'percent' => 67,
			'phase_label' => 'Tahap 6 dari 7 — Hasil pecah satuan ke persediaan',
			'message' => 'Pecah satuan diproses: ' . (int) (isset($pecah_apply['matched']) ? $pecah_apply['matched'] : 0)
				. ' berhasil, ' . (int) (isset($pecah_apply['skipped']) ? $pecah_apply['skipped'] : 0) . ' belum cocok/valid.',
			'processed' => (int) (isset($pecah_apply['matched']) ? $pecah_apply['matched'] : 0)
				+ (int) (isset($pecah_apply['skipped']) ? $pecah_apply['skipped'] : 0),
			'total' => $pecah_total,
		));

		$pecah_inventory_query = $this->db->query(
			"SELECT * FROM `persediaan`
			 WHERE `tanggal_beli` >= ? AND `tanggal_beli` < ?
			 ORDER BY `namabarang` ASC, `id` ASC",
			array('2026-01-01', '2026-02-01')
		);
		if ($pecah_inventory_query === false) {
			throw new Exception('Gagal membaca persediaan setelah proses pecah satuan: ' . $this->db->error()['message']);
		}
		$inventory_by_id = array();
		$inventory_key_index = array();
		$inventory_uuid_index = array();
		$pecah_updated_rows = array();
		foreach ($pecah_inventory_query->result() as $pecah_inventory_row) {
			$record = get_object_vars($pecah_inventory_row);
			$id = isset($record['id']) ? (int) $record['id'] : 0;
			if ($id <= 0) {
				continue;
			}
			$inventory_by_id[$id] = $record;
			$key = $this->generate_match_key_nama_satuan_hpp(
				isset($record['namabarang']) ? $record['namabarang'] : '',
				isset($record['satuan']) ? $record['satuan'] : '',
				isset($record['hpp']) ? $record['hpp'] : 0
			);
			if ($key !== '' && !isset($inventory_key_index[$key])) {
				$inventory_key_index[$key] = $id;
			}
			$uuid = strtolower(trim((string) (isset($record['uuid_persediaan']) ? $record['uuid_persediaan'] : '')));
			if ($uuid !== '') {
				if (!isset($inventory_uuid_index[$uuid])) {
					$inventory_uuid_index[$uuid] = array();
				}
				$inventory_uuid_index[$uuid][] = $id;
			}
			$pecah_payload = $this->generate_januari_2026_row_payload($record, $unit_columns);
			$pecah_payload['pecah_satuan'] = $this->parse_angka_persediaan(
				isset($record['pecah_satuan']) ? $record['pecah_satuan'] : 0
			);
			$pecah_updated_rows[] = $pecah_payload;
		}

		$sales_query = $this->db->query(
			"SELECT * FROM `tbl_penjualan`
			 WHERE `tgl_jual` >= ? AND `tgl_jual` < ?
			   AND LOWER(COALESCE(`nama_barang`, '')) NOT LIKE '%jasa%'
			 ORDER BY `tgl_jual` ASC, `id` ASC",
			array('2026-01-01', '2026-02-01')
		);
		if ($sales_query === false) {
			throw new Exception('Gagal membaca penjualan Januari 2026: ' . $this->db->error()['message']);
		}
		$sales_source_rows = $sales_query->result();
		$sales_rows = array();
		$sales_totals = array();
		$sales_count = count($sales_source_rows);
		$emit(array(
			'type' => 'progress', 'percent' => 68,
			'phase_label' => 'Tahap 7 dari 7 — Data penjualan Januari',
			'message' => 'Membaca tbl_penjualan dan mencocokkan persediaan...',
			'processed' => 0, 'total' => $sales_count,
		));
		foreach ($sales_source_rows as $index => $sale) {
			$name = isset($sale->nama_barang) ? trim((string) $sale->nama_barang) : '';
			$unit = isset($sale->satuan) ? trim((string) $sale->satuan) : '';
			$uuid = strtolower(trim((string) (isset($sale->uuid_persediaan) ? $sale->uuid_persediaan : '')));
			$hpp = $this->parse_angka_persediaan(isset($sale->hpp_persediaan) ? $sale->hpp_persediaan : 0);
			if ($hpp <= 0) {
				$hpp = $this->parse_angka_persediaan(isset($sale->hpp) ? $sale->hpp : 0);
			}
			if ($hpp <= 0) {
				$hpp = $this->parse_angka_persediaan(isset($sale->hpp_refered_manual) ? $sale->hpp_refered_manual : 0);
			}
			if ($hpp <= 0) {
				$hpp = $this->parse_angka_persediaan(isset($sale->harga_satuan_referensi) ? $sale->harga_satuan_referensi : 0);
			}
			$key = $this->generate_match_key_nama_satuan_hpp($name, $unit, $hpp);
			$id = ($key !== '' && isset($inventory_key_index[$key])) ? (int) $inventory_key_index[$key] : 0;
			$match_via = $id > 0 ? 'NAMA + SATUAN + HPP' : '';
			$uuid_match_issue = '';
			if ($id === 0 && $uuid !== '') {
				$sale_month = substr(trim((string) (isset($sale->tgl_jual) ? $sale->tgl_jual : '')), 0, 7);
				$month_valid = (bool) preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $sale_month);
				$uuid_candidates = isset($inventory_uuid_index[$uuid]) ? $inventory_uuid_index[$uuid] : array();
				$uuid_month_candidates = array();
				foreach ($uuid_candidates as $candidate_id) {
					$candidate_inventory = isset($inventory_by_id[$candidate_id]) ? $inventory_by_id[$candidate_id] : array();
					$inventory_month = substr(trim((string) (isset($candidate_inventory['tanggal_beli']) ? $candidate_inventory['tanggal_beli'] : '')), 0, 7);
					if ($month_valid && $inventory_month === $sale_month) {
						$uuid_month_candidates[] = (int) $candidate_id;
					}
				}
				if (count($uuid_month_candidates) === 1) {
					$id = $uuid_month_candidates[0];
					$match_via = 'UUID + BULAN/TAHUN';
				} elseif (count($uuid_month_candidates) > 1) {
					$uuid_match_issue = 'UUID persediaan duplikat pada bulan/tahun penjualan; perlu pemeriksaan manual.';
				} elseif (empty($uuid_candidates)) {
					$uuid_match_issue = 'UUID persediaan tidak ditemukan; perlu pemeriksaan manual.';
				} elseif (!$month_valid) {
					$uuid_match_issue = 'Tanggal jual tidak valid untuk mencocokkan bulan/tahun persediaan.';
				} else {
					$uuid_match_issue = 'UUID ditemukan, tetapi tanggal beli persediaan berbeda bulan/tahun dengan tanggal jual.';
				}
			} elseif ($id === 0) {
				$uuid_match_issue = 'UUID persediaan pada penjualan kosong; perlu pemeriksaan manual.';
			}
			$qty = $this->parse_angka_persediaan(isset($sale->jumlah) ? $sale->jumlah : 0);
			$is_jasa = function_exists('penjualan_row_is_jasa') && penjualan_row_is_jasa($sale);
			$unit_column = '';
			if (!$is_jasa) {
				$unit_text = isset($sale->unit) ? trim((string) $sale->unit) : '';
				$resolved = $unit_text !== ''
					? persediaan_resolve_unit_column_from_text($this, $unit_text)
					: null;
				if ($resolved === null && function_exists('penjualan_resolve_kolom_persediaan_unit_dari_penjualan')) {
					$resolved = penjualan_resolve_kolom_persediaan_unit_dari_penjualan($this, $sale, false);
				}
				if ($resolved !== null) {
					$resolved_field = persediaan_resolve_db_field_name($this, $resolved, 'persediaan');
					$resolved_key = strtolower((string) $resolved_field);
					if (isset($field_lookup[$resolved_key])
						&& in_array($field_lookup[$resolved_key], $unit_columns, true)) {
						$unit_column = $field_lookup[$resolved_key];
					}
				}
			}
			$status = $is_jasa ? 'JASA - TIDAK MENGUBAH PERSEDIAAN' : 'TIDAK COCOK';
			$available_stock = null;
			if (!$is_jasa && $id > 0 && $qty > 0 && $unit_column !== '') {
				$inventory_record = isset($inventory_by_id[$id]) ? $inventory_by_id[$id] : array();
				$stock_before_sales = $this->parse_angka_persediaan(
					isset($inventory_record['total_10']) ? $inventory_record['total_10'] : 0
				);
				$already_reserved = isset($sales_totals[$id]['qty']) ? (float) $sales_totals[$id]['qty'] : 0.0;
				$available_stock = $stock_before_sales - $already_reserved;
				if ($available_stock + 0.0000001 >= $qty) {
					if (!isset($sales_totals[$id])) {
						$sales_totals[$id] = array('qty' => 0.0, 'units' => array());
					}
					$sales_totals[$id]['qty'] += $qty;
					if (!isset($sales_totals[$id]['units'][$unit_column])) {
						$sales_totals[$id]['units'][$unit_column] = 0.0;
					}
					$sales_totals[$id]['units'][$unit_column] += $qty;
					$status = 'COCOK';
				} else {
					$status = 'STOK KURANG';
				}
			} elseif (!$is_jasa && $qty <= 0) {
				$status = 'JUMLAH KOSONG';
			} elseif (!$is_jasa && $id > 0) {
				$status = 'UNIT TIDAK TERPETAKAN';
			}
			$detail = '';
			if ($status === 'TIDAK COCOK') {
				$detail = $uuid_match_issue !== ''
					? 'Nama barang, satuan, dan HPP tidak cocok. ' . $uuid_match_issue
					: 'Nama barang, satuan, atau HPP tidak cocok dengan data persediaan.';
			} elseif ($status === 'JUMLAH KOSONG') {
				$detail = 'Jumlah penjualan harus lebih dari nol.';
			} elseif ($status === 'UNIT TIDAK TERPETAKAN') {
				$detail = 'Unit penjualan belum cocok dengan kolom unit persediaan.';
			} elseif ($status === 'STOK KURANG') {
				$match_detail = $match_via === 'NAMA + SATUAN + HPP'
					? 'Nama barang, satuan, dan HPP persis sama, tetapi '
					: 'Persediaan cocok melalui ' . $match_via . ', tetapi ';
				$detail = $match_detail . 'stok total_10 yang tersedia ('
					. $this->format_angka_persediaan($available_stock)
					. ') kurang dari jumlah penjualan ('
					. $this->format_angka_persediaan($qty)
					. '). Penjualan tidak diproses agar saldo tidak minus.';
			}
			$sales_rows[] = array(
				'id' => isset($sale->id) ? (int) $sale->id : 0,
				'tgl_jual' => isset($sale->tgl_jual) ? (string) $sale->tgl_jual : '',
				'nmrkirim' => isset($sale->nmrkirim) ? (string) $sale->nmrkirim : '',
				'konsumen_nama' => isset($sale->konsumen_nama) ? (string) $sale->konsumen_nama : '',
				'nama_barang' => $name,
				'jumlah' => $qty,
				'satuan' => $unit,
				'harga_satuan' => $this->parse_angka_persediaan(isset($sale->harga_satuan) ? $sale->harga_satuan : 0),
				'total_nominal' => $this->parse_angka_persediaan(isset($sale->total_nominal) ? $sale->total_nominal : 0),
				'unit' => isset($sale->unit) ? (string) $sale->unit : '',
				'uuid_persediaan' => isset($sale->uuid_persediaan) ? (string) $sale->uuid_persediaan : '',
				'hpp_persediaan' => $hpp,
				'unit_column' => $unit_column,
				'status' => $status,
				'match_via' => $match_via,
				'detail' => $detail,
				'id_persediaan' => $id,
			);
			if (($index + 1) % 100 === 0 || $index + 1 === $sales_count) {
				$emit(array(
					'type' => 'progress', 'percent' => 68 + (int) floor(12 * (($index + 1) / max(1, $sales_count))),
					'phase_label' => 'Tahap 7 dari 7 — Data penjualan Januari',
					'message' => 'Membaca dan mencocokkan tbl_penjualan...',
					'processed' => $index + 1, 'total' => $sales_count,
				));
			}
		}
		$emit(array(
			'type' => 'progress', 'percent' => 82,
			'phase_label' => 'Tahap 7 dari 7 — Update penjualan ke persediaan',
			'message' => 'Menerapkan jumlah penjualan dan masing-masing kolom unit...',
			'processed' => 0, 'total' => count($sales_totals),
		));
		foreach ($sales_totals as $id => $sale_total) {
			$record = $inventory_by_id[$id];
			$qty = $sale_total['qty'];
			$old_sales = $this->parse_angka_persediaan(isset($record['penjualan']) ? $record['penjualan'] : 0);
			$hpp = $this->parse_angka_persediaan(isset($record['hpp']) ? $record['hpp'] : 0);
			$total = $this->parse_angka_persediaan(isset($record['total_10']) ? $record['total_10'] : 0) - $qty;
			if ($total < -0.0001) {
				throw new Exception('Pemeriksaan stok penjualan gagal: jumlah penjualan akan membuat total_10 persediaan menjadi minus.');
			}
			if ($total < 0) {
				$total = 0;
			}
			$values = array(
				'penjualan' => (int) round($old_sales + $qty),
				'total_10' => $this->format_angka_persediaan($total),
				'nilai_persediaan' => $this->format_angka_persediaan($total * $hpp),
			);
			foreach ($sale_total['units'] as $field => $unit_qty) {
				$current = $this->parse_angka_persediaan(isset($record[$field]) ? $record[$field] : 0);
				$values[$field] = $this->format_angka_persediaan($current + $unit_qty);
			}
			$this->db->where('id', (int) $id);
			if (!$this->db->update('persediaan', $values)) {
				throw new Exception('Gagal memperbarui penjualan persediaan id=' . (int) $id . ': ' . $this->db->error()['message']);
			}
			foreach ($values as $field => $value) {
				$inventory_by_id[$id][$field] = $value;
			}
		}

		// Include every inventory record in the final tracking table.
		$final_inventory_query = $this->db->query(
			"SELECT * FROM `persediaan`
			WHERE `tgl_persediaan` >= ? AND `tgl_persediaan` < ?
			ORDER BY `namabarang` ASC, `id` ASC",
			array('2026-01-01', '2026-02-01')
		);
		if ($final_inventory_query === false) {
			throw new Exception('Gagal membaca saldo akhir Januari 2026 untuk dibawa ke bulan berikutnya: '
				. $this->db->error()['message']);
		}
		$sales_updated_rows = array();
		$carry_forward_count = 0;
		$carry_forward_total_10 = 0.0;
		$carry_forward_value = 0.0;
		foreach ($final_inventory_query->result() as $final_inventory_row) {
			$record = get_object_vars($final_inventory_row);
			$id = isset($record['id']) ? (int) $record['id'] : 0;
			$total_10 = $this->parse_angka_persediaan(
				isset($record['total_10']) ? $record['total_10'] : 0
			);
			$has_carry_forward_balance = abs($total_10) > 0.0000001;
			$sales_updated_rows[] = $this->generate_januari_2026_row_payload($record, $unit_columns);
			if ($has_carry_forward_balance) {
				$carry_forward_count++;
				$carry_forward_total_10 += $total_10;
				$carry_forward_value += $this->parse_angka_persediaan(
					isset($record['nilai_persediaan']) ? $record['nilai_persediaan'] : 0
				);
			}
		}
		if ($this->db->trans_status() === false) {
			throw new Exception('Transaksi generate Januari 2026 gagal; perubahan persediaan dibatalkan.');
		}
		$this->db->trans_commit();
		$emit(array(
			'type' => 'progress', 'percent' => 100,
			'phase_label' => 'Tahap 7 dari 7 — Menyelesaikan',
			'message' => 'Semua perubahan disimpan hanya pada tabel persediaan.',
			'processed' => count($sales_source_rows), 'total' => count($sales_source_rows),
		));

		$label_bulan = 'Januari 2026';
		return array(
			'bulan_target' => '2026-01',
			'bulan_target_label' => $label_bulan,
			'bulan_sumber' => '2025-12',
			'bulan_sumber_label' => 'Desember 2025',
			'saldo_rows' => $saldo_rows,
			'pembelian_rows' => $purchase_rows,
			'pembelian_updated_rows' => $purchase_updated_rows,
			'produksi_rows' => $production_rows,
			'produksi_updated_rows' => $production_updated_rows,
			'pecah_satuan_rows' => $pecah_rows,
			'pecah_satuan_updated_rows' => $pecah_updated_rows,
			'count_pecah_satuan' => count($pecah_source_rows),
			'count_pecah_satuan_applied' => (int) (isset($pecah_apply['matched']) ? $pecah_apply['matched'] : 0),
			'count_pecah_satuan_skipped' => (int) (isset($pecah_apply['skipped']) ? $pecah_apply['skipped'] : 0),
			'count_pecah_satuan_target_inserted' => (int) (isset($pecah_apply['target_insert']) ? $pecah_apply['target_insert'] : 0),
			'count_materials' => count($production_material_rows),
			'count_materials_applied' => (int) (isset($production_material_apply['matched']) ? $production_material_apply['matched'] : 0),
			'count_materials_unmatched' => (int) (isset($production_material_apply['skipped']) ? $production_material_apply['skipped'] : 0),
			'penjualan_rows' => $sales_rows,
			'penjualan_updated_rows' => $sales_updated_rows,
			'unit_columns' => $unit_columns,
			'count_deleted' => (int) $deleted,
			'count_copied' => count($saldo_rows),
			'count_purchases' => count($purchase_rows),
			'count_sales' => count(array_filter($sales_rows, function ($row) {
				return isset($row['status']) && $row['status'] === 'COCOK';
			})),
			'count_purchase_updated' => count($purchase_totals),
			'count_purchase_inserted' => $purchase_inserted,
			'sum_purchase_quantity' => $sum_purchase_quantity,
			'sum_purchase_applied_quantity' => $sum_purchase_applied,
			'sum_purchase_nominal' => $sum_purchase_nominal,
			'sum_purchase_applied_nominal' => $sum_purchase_applied_nominal,
			'purchase_totals_match' => abs($sum_purchase_quantity - $sum_purchase_applied) <= 0.0001
				&& abs($sum_purchase_nominal - $sum_purchase_applied_nominal) <= 0.01,
			'count_production' => count($production_rows),
			'count_production_inserted' => count(array_filter($production_rows, function ($row) {
				return isset($row['status']) && $row['status'] === 'INSERT';
			})),
			'count_production_updated' => count(array_filter($production_rows, function ($row) {
				return isset($row['status']) && $row['status'] === 'UPDATE';
			})),
			'count_production_skipped' => count(array_filter($production_rows, function ($row) {
				return isset($row['status']) && $row['status'] === 'SKIP';
			})),
			'count_sales_updated' => count($sales_totals),
			'count_purchase_unmatched' => count(array_filter($purchase_rows, function ($row) {
				return $row['status'] === 'TIDAK COCOK';
			})),
			'count_carry_forward' => $carry_forward_count,
			'carry_forward_total_10' => $carry_forward_total_10,
			'carry_forward_value' => $carry_forward_value,
			'count_sales_unmatched' => count(array_filter($sales_rows, function ($row) {
				return $row['status'] !== 'COCOK' && strpos($row['status'], 'JASA - ') !== 0;
			})),
			'read_only_sources' => true,
		);
	}

	private function generate_januari_2026_row_payload($record, $unit_columns)
	{
		$row = array(
			'id' => isset($record['id']) ? (int) $record['id'] : 0,
			'tanggal_beli' => isset($record['tanggal_beli']) ? (string) $record['tanggal_beli'] : '2026-01-01',
			'spop' => isset($record['spop']) ? (string) $record['spop'] : '',
			'namabarang' => isset($record['namabarang']) ? (string) $record['namabarang'] : '',
			'satuan' => isset($record['satuan']) ? (string) $record['satuan'] : '',
			'hpp' => $this->parse_angka_persediaan(isset($record['hpp']) ? $record['hpp'] : 0),
			'sa' => $this->parse_angka_persediaan(isset($record['sa']) ? $record['sa'] : 0),
			'beli' => $this->parse_angka_persediaan(isset($record['beli']) ? $record['beli'] : 0),
			'produksi' => $this->parse_angka_persediaan(isset($record['produksi']) ? $record['produksi'] : 0),
			'tuj' => $this->parse_angka_persediaan(isset($record['tuj']) ? $record['tuj'] : 0),
			'penjualan' => $this->parse_angka_persediaan(isset($record['penjualan']) ? $record['penjualan'] : 0),
			'pecah_satuan' => $this->parse_angka_persediaan(isset($record['pecah_satuan']) ? $record['pecah_satuan'] : 0),
			'pecah_satuan_masuk' => $this->parse_angka_persediaan(isset($record['pecah_satuan_masuk']) ? $record['pecah_satuan_masuk'] : 0),
			'bahan_produksi' => $this->parse_angka_persediaan(isset($record['bahan_produksi']) ? $record['bahan_produksi'] : 0),
			'total_10' => $this->parse_angka_persediaan(isset($record['total_10']) ? $record['total_10'] : 0),
			'nilai_persediaan' => $this->parse_angka_persediaan(isset($record['nilai_persediaan']) ? $record['nilai_persediaan'] : 0),
		);
		foreach ($unit_columns as $field) {
			$row[$field] = $this->parse_angka_persediaan(isset($record[$field]) ? $record[$field] : 0);
		}

		return $row;
	}

	public function ajax_generate_rekap_persediaan_bulanan()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '1024M');
		@ignore_user_abort(true);
		$this->output->set_header('Content-Type: application/x-ndjson; charset=utf-8');
		$this->output->set_header('Cache-Control: no-cache, no-store, must-revalidate');
		$this->output->set_header('X-Accel-Buffering: no');
		@ini_set('zlib.output_compression', '0');
		@ini_set('output_buffering', 'off');

		$emit = function ($event) {
			echo json_encode($event) . "\n";
			while (ob_get_level() > 0) {
				if (!@ob_end_flush()) {
					break;
				}
			}
			flush();
		};

		if (!$this->persediaan_user_can_generate()) {
			$emit(array(
				'type' => 'result',
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Generate Persediaan')),
			));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			$emit(array('type' => 'result', 'ok' => false, 'message' => 'Format bulan tidak valid. Gunakan YYYY-MM.'));
			return;
		}

		$this->load->helper('persediaan_display');
		$ts_target = strtotime($bulan . '-01');
		$tgl_mulai = date('Y-m-01', $ts_target);
		$tgl_berikutnya = date('Y-m-01', strtotime('+1 month', $ts_target));
		$ts_sumber = strtotime('-1 month', $ts_target);
		$tgl_sumber_mulai = date('Y-m-01', $ts_sumber);
		$nama_bulan = array(
			1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
			5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
			9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
		);
		$label_bulan = function ($timestamp) use ($nama_bulan) {
			return $nama_bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
		};
		$parse_number = function ($value) {
			return (float) persediaan_parse_angka($value);
		};
		$sum_field = function ($rows, $field) use ($parse_number) {
			$total = 0.0;
			foreach ($rows as $row) {
				$total += $parse_number(isset($row[$field]) ? $row[$field] : 0);
			}
			return $total;
		};

		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		try {
			$emit(array(
				'type' => 'progress',
				'percent' => 5,
				'phase_label' => 'Tahap 1 dari 3 — Saldo bulan sebelumnya',
				'message' => 'Membaca saldo akhir persediaan ' . $label_bulan($ts_sumber) . '...',
				'processed' => 0,
				'total' => 3,
			));
			$field_saldo_bulan = $bulan > '2026-01' ? 'tgl_persediaan' : 'tanggal_beli';
			$query_saldo = $this->db->query(
				"SELECT `id`, `tanggal_beli`, `tgl_persediaan`, `namabarang`, `satuan`, `hpp`,
					`sa`, `beli`, `tuj`, `penjualan`, `pecah_satuan`, `bahan_produksi`,
					`total_10`, `nilai_persediaan`
				FROM `persediaan`
				WHERE `{$field_saldo_bulan}` >= ? AND `{$field_saldo_bulan}` < ?
				AND CAST(REPLACE(REPLACE(TRIM(COALESCE(`total_10`, '0')), ',', ''), ' ', '') AS DECIMAL(20,4)) > 0
				ORDER BY `namabarang` ASC, `id` ASC",
				array($tgl_sumber_mulai, $tgl_mulai)
			);
			if ($query_saldo === false) {
				throw new Exception('Gagal membaca saldo persediaan bulan sebelumnya: ' . $this->db->error()['message']);
			}
			$rows_saldo = $query_saldo->result_array();
			$sum_saldo = array('sa' => 0.0, 'beli' => 0.0, 'tuj' => 0.0, 'total_10' => 0.0, 'nilai_persediaan' => 0.0);
			foreach ($rows_saldo as &$row) {
				$hpp = $parse_number(isset($row['hpp']) ? $row['hpp'] : 0);
				$total_10 = $parse_number(isset($row['total_10']) ? $row['total_10'] : 0);
				$row['hpp'] = $hpp;
				$row['sa'] = $total_10;
				$row['beli'] = 0;
				$row['tuj'] = 0;
				foreach (array('penjualan', 'pecah_satuan', 'bahan_produksi') as $field) {
					$row[$field] = 0;
				}
				$row['total_10'] = $total_10;
				$row['nilai_persediaan'] = $total_10 * $hpp;
				$row['saldo_akhir_hasil_cek'] = $total_10;
				$row['status_cek_saldo'] = 'SESUAI';
				$row['selisih_saldo_akhir'] = 0;
				foreach (array('sa', 'beli', 'tuj', 'total_10') as $field) {
					$sum_saldo[$field] += $row[$field];
				}
				$sum_saldo['nilai_persediaan'] += $row['nilai_persediaan'];
			}
			unset($row);
			$emit(array(
				'type' => 'progress', 'percent' => 34, 'phase_label' => 'Tahap 1 dari 3 — Saldo bulan sebelumnya',
				'message' => 'Saldo ' . $label_bulan($ts_sumber) . ' selesai dibaca.',
				'processed' => count($rows_saldo), 'total' => count($rows_saldo),
			));

			$emit(array(
				'type' => 'progress', 'percent' => 38,
				'phase_label' => 'Tahap 2 dari 3 — Rekap pembelian',
				'message' => 'Membaca tbl_pembelian bulan ' . $label_bulan($ts_target) . '...',
				'processed' => 0, 'total' => 3,
			));
			$query_pembelian = $this->db->query(
				"SELECT `id`, `tgl_po`, `spop`, `supplier_nama`, `uraian`, `jumlah`, `satuan`, `harga_satuan`, `harga_total`, `uuid_persediaan`
				FROM `tbl_pembelian`
				WHERE `tgl_po` >= ? AND `tgl_po` < ?
				ORDER BY `tgl_po` ASC, `id` ASC",
				array($tgl_mulai . ' 00:00:00', $tgl_berikutnya . ' 00:00:00')
			);
			if ($query_pembelian === false) {
				throw new Exception('Gagal membaca tbl_pembelian: ' . $this->db->error()['message']);
			}
			$rows_pembelian = $query_pembelian->result_array();
			foreach ($rows_pembelian as &$row) {
				foreach (array('jumlah', 'harga_satuan') as $field) {
					$row[$field] = $parse_number(isset($row[$field]) ? $row[$field] : 0);
				}
				$row['harga_total'] = $row['jumlah'] * $row['harga_satuan'];
			}
			unset($row);
			$totals_pembelian = array(
				'jumlah' => $sum_field($rows_pembelian, 'jumlah'),
				'harga_total' => $sum_field($rows_pembelian, 'harga_total'),
			);
			$emit(array(
				'type' => 'progress', 'percent' => 67,
				'phase_label' => 'Tahap 2 dari 3 — Rekap pembelian',
				'message' => 'Data pembelian selesai dibaca.',
				'processed' => count($rows_pembelian), 'total' => count($rows_pembelian),
			));

			$emit(array(
				'type' => 'progress', 'percent' => 71,
				'phase_label' => 'Tahap 3 dari 3 — Data penjualan',
				'message' => 'Membaca tbl_penjualan bulan ' . $label_bulan($ts_target) . '...',
				'processed' => 0, 'total' => 3,
			));
			$query_penjualan = $this->db->query(
				"SELECT `id`, `tgl_jual`, `nmrkirim`, `konsumen_nama`, `nama_barang`, `jumlah`, `satuan`, `harga_satuan`, `total_nominal`, `unit`, `uuid_persediaan`
				FROM `tbl_penjualan`
				WHERE `tgl_jual` >= ? AND `tgl_jual` < ?
				ORDER BY `tgl_jual` ASC, `id` ASC",
				array($tgl_mulai . ' 00:00:00', $tgl_berikutnya . ' 00:00:00')
			);
			if ($query_penjualan === false) {
				throw new Exception('Gagal membaca tbl_penjualan: ' . $this->db->error()['message']);
			}
			$rows_penjualan = $query_penjualan->result_array();
			$rows_penjualan = penjualan_filter_rows_bukan_jasa($rows_penjualan);
			foreach ($rows_penjualan as &$row) {
				foreach (array('jumlah', 'harga_satuan', 'total_nominal') as $field) {
					$row[$field] = $parse_number(isset($row[$field]) ? $row[$field] : 0);
				}
			}
			unset($row);
			$totals_penjualan = array(
				'jumlah' => $sum_field($rows_penjualan, 'jumlah'),
				'total_nominal' => $sum_field($rows_penjualan, 'total_nominal'),
			);
			$emit(array(
				'type' => 'progress', 'percent' => 95,
				'phase_label' => 'Tahap 3 dari 3 — Data penjualan',
				'message' => 'Data transaksi selesai dibaca. Menyiapkan proses Generate...',
				'processed' => count($rows_penjualan), 'total' => count($rows_penjualan),
			));

			$process_result = null;
			$unit_columns = array();
			$pembelian_updated_rows = array();
			$produksi_rows = array();
			$produksi_updated_rows = array();
			$pecah_satuan_rows = array();
			$pecah_satuan_updated_rows = array();
			$penjualan_updated_rows = array();
			if ($bulan !== '2026-01') {
				$emit(array(
					'type' => 'progress', 'percent' => 97,
					'phase_label' => 'Tahap 4 dari 4 — Generate persediaan',
					'message' => 'Menyiapkan saldo awal, membersihkan data target, dan memproses transaksi bulan target...',
					'processed' => 0, 'total' => 1,
				));
				$this->load->helper('pembelian_persediaan');
				persediaan_generate_schema_ensure_all($this);
				$process_result = $this->proses_generate_copy_bulan_sebelumnya($bulan, false);
				if (empty($process_result['ok'])) {
					throw new Exception(isset($process_result['message']) ? $process_result['message'] : 'Generate persediaan gagal.');
				}
				$pembelian_updated_rows = isset($process_result['pembelian_updated_rows'])
					? $process_result['pembelian_updated_rows']
					: array();
				$produksi_updated_rows = isset($process_result['produksi_updated_rows'])
					? $process_result['produksi_updated_rows']
					: array();
				$pecah_satuan_updated_rows = isset($process_result['pecah_satuan_updated_rows'])
					? $process_result['pecah_satuan_updated_rows']
					: array();
				$penjualan_updated_rows = isset($process_result['penjualan_updated_rows'])
					? $process_result['penjualan_updated_rows']
					: array();

				$unit_columns = persediaan_list_unit_columns($this);
				$target_query = $this->db->query(
					"SELECT * FROM `persediaan`
					WHERE `tgl_persediaan` >= ? AND `tgl_persediaan` < ?
					ORDER BY `id` ASC",
					array($tgl_mulai, $tgl_berikutnya)
				);
				if ($target_query === false) {
					throw new Exception('Gagal membaca hasil Generate persediaan bulan target: ' . $this->db->error()['message']);
				}
				$target_rows = $target_query->result_array();
				$target_rows_by_id = array();
				foreach ($target_rows as $row) {
					$target_rows_by_id[(int) $row['id']] = $row;
				}

				$produksi_rows = isset($process_result['produksi_rows']) ? $process_result['produksi_rows'] : array();
				$pecah_satuan_rows = isset($process_result['pecah_satuan_rows']) ? $process_result['pecah_satuan_rows'] : array();
				$purchase_status_by_id = array();
				foreach (array('pembelian_matched', 'pembelian_unmatched') as $purchase_key) {
					$purchase_entries = isset($process_result[$purchase_key]) ? $process_result[$purchase_key] : array();
					foreach ($purchase_entries as $entry) {
						$id_pembelian = isset($entry['id_pembelian']) ? (int) $entry['id_pembelian'] : 0;
						if ($id_pembelian > 0) {
							$purchase_status_by_id[$id_pembelian] = isset($entry['status']) ? $entry['status'] : '';
						}
					}
				}
				foreach ($rows_pembelian as &$row) {
					$id_pembelian = isset($row['id']) ? (int) $row['id'] : 0;
					if (isset($purchase_status_by_id[$id_pembelian])) {
						$row['status'] = $purchase_status_by_id[$id_pembelian];
					}
				}
				unset($row);

				$sales_status_by_id = array();
				foreach (array('penjualan_matched', 'penjualan_unmatched') as $sales_key) {
					$sales_entries = isset($process_result[$sales_key]) ? $process_result[$sales_key] : array();
					foreach ($sales_entries as $entry) {
						$id_penjualan = isset($entry['id_penjualan']) ? (int) $entry['id_penjualan'] : 0;
						if ($id_penjualan > 0) {
							$id_persediaan = isset($entry['id_persediaan']) ? (int) $entry['id_persediaan'] : 0;
							$inventory_row = isset($target_rows_by_id[$id_persediaan])
								? $target_rows_by_id[$id_persediaan]
								: array();
							$entry_status = isset($entry['status']) ? (string) $entry['status'] : '';
							if ($entry_status === '' && isset($entry['aksi']) && $entry['aksi'] === 'STOK_KURANG') {
								$entry_status = 'STOK KURANG';
							}
							$sales_status_by_id[$id_penjualan] = array(
								'status' => $sales_key === 'penjualan_matched'
									? 'COCOK'
									: ($entry_status !== '' ? $entry_status : 'TIDAK COCOK'),
								'detail' => isset($entry['keterangan']) ? $entry['keterangan'] : '',
								'unit_column' => isset($entry['kolom_unit']) ? $entry['kolom_unit'] : '',
								'hpp_persediaan' => isset($inventory_row['hpp']) ? $inventory_row['hpp'] : 0,
							);
						}
					}
				}
				foreach ($rows_penjualan as &$row) {
					$id_penjualan = isset($row['id']) ? (int) $row['id'] : 0;
					if (isset($sales_status_by_id[$id_penjualan])) {
						$row = array_merge($row, $sales_status_by_id[$id_penjualan]);
					}
				}
				unset($row);
			}

			$this->db->db_debug = $db_debug;
			$result = array(
				'ok' => true,
				'bulan_target' => $bulan,
				'bulan_target_label' => $label_bulan($ts_target),
				'bulan_sumber' => date('Y-m', $ts_sumber),
				'bulan_sumber_label' => $label_bulan($ts_sumber),
				'saldo_rows' => $rows_saldo,
				'saldo_totals' => $sum_saldo,
				'pembelian_rows' => $rows_pembelian,
				'pembelian_totals' => $totals_pembelian,
				'pembelian_updated_rows' => $pembelian_updated_rows,
				'produksi_rows' => $produksi_rows,
				'produksi_updated_rows' => $produksi_updated_rows,
				'pecah_satuan_rows' => $pecah_satuan_rows,
				'pecah_satuan_updated_rows' => $pecah_satuan_updated_rows,
				'penjualan_rows' => $rows_penjualan,
				'penjualan_totals' => $totals_penjualan,
				'penjualan_updated_rows' => $penjualan_updated_rows,
				'pembelian_saldo_negatif_rows' => $process_result
					? $process_result['pembelian_saldo_negatif_rows']
					: array(),
				'produksi_saldo_negatif_rows' => $process_result
					? $process_result['produksi_saldo_negatif_rows']
					: array(),
				'pecah_satuan_saldo_negatif_rows' => $process_result
					? $process_result['pecah_satuan_saldo_negatif_rows']
					: array(),
				'penjualan_saldo_negatif_rows' => $process_result
					? $process_result['penjualan_saldo_negatif_rows']
					: array(),
				'unit_columns' => $unit_columns,
				'generate_process' => $process_result ? $process_result['message'] : '',
				'count_copied' => $process_result ? (int) $process_result['copied'] : 0,
				'count_target_deleted' => $process_result ? (int) $process_result['deleted'] : 0,
				'saldo_awal_source_total_10' => $process_result ? $process_result['saldo_awal_source_total_10'] : 0,
				'saldo_awal_target_total_sa' => $process_result ? $process_result['saldo_awal_target_total_sa'] : 0,
				'saldo_awal_source_total_value' => $process_result ? $process_result['saldo_awal_source_total_value'] : 0,
				'saldo_awal_target_total_value' => $process_result ? $process_result['saldo_awal_target_total_value'] : 0,
				'saldo_awal_verified' => $process_result ? (bool) $process_result['saldo_awal_verified'] : false,
			);
			$result = array_merge($result, $this->generate_jasa_rekap_bulanan($bulan));
			$this->attach_generate_rekap_history($result, $bulan);
			$emit(array_merge(array('type' => 'result'), $result));
		} catch (Throwable $e) {
			$this->db->db_debug = $db_debug;
			log_message('error', 'Generate rekap persediaan ' . $bulan . ' gagal: ' . $e->getMessage());
			$emit(array('type' => 'result', 'ok' => false, 'message' => $e->getMessage()));
		}
	}

	/**
	 * AJAX: cek apakah bulan target sudah punya data persediaan (untuk tab Generate).
	 */
	public function ajax_cek_generate_persediaan_bulan()
	{
		$this->output->set_content_type('application/json');

		if (!$this->persediaan_user_can_generate()) {
			echo json_encode(array(
				'ok' => true,
				'can_generate' => false,
				'user_can_generate' => false,
				'sudah_ada_data' => false,
				'message' => $this->persediaan_restricted_access_message('Tombol Generate &amp; Recalculate'),
			));
			return;
		}

		$bulan_target = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan_target)) {
			echo json_encode(array(
				'ok' => false,
				'message' => 'Format bulan tidak valid. Gunakan YYYY-MM.',
			));
			return;
		}

		$ts_target = strtotime($bulan_target . '-01');
		if ($ts_target === false) {
			echo json_encode(array('ok' => false, 'message' => 'Bulan target tidak valid.'));
			return;
		}

		$tanggal_beli_target = date('Y-m-01', $ts_target);
		$tanggal_beli_sumber = date('Y-m-01', strtotime('-1 month', $ts_target));
		$bulan_sumber = date('Y-m', strtotime('-1 month', $ts_target));

		$this->load->helper('persediaan_stock_bulanan');
		if (!$this->db->field_exists('tgl_persediaan', 'persediaan')) {
			$this->output->set_status_header(500);
			echo json_encode(array('ok' => false, 'message' => 'Generate ulang membutuhkan kolom persediaan.tgl_persediaan.'));
			return;
		}
		$stock_meta = persediaan_stock_bulanan_month_meta($this, $bulan_target);
		$count_target = $stock_meta['count_target'];
		$count_sumber_all = $stock_meta['count_sumber_all'];
		$count_sumber = $stock_meta['count_sumber_layak'];
		$sudah_ada = ($count_target > 0);
		if ($this->db->field_exists('tgl_persediaan', 'persediaan')) {
			$tanggal_target_berikutnya = date('Y-m-01', strtotime('+1 month', strtotime($tanggal_beli_target)));
			$count_query = $this->db->query(
				"SELECT
					SUM(CASE WHEN `tgl_persediaan` >= ? AND `tgl_persediaan` < ? THEN 1 ELSE 0 END) AS count_target,
					SUM(CASE WHEN `tgl_persediaan` >= ? AND `tgl_persediaan` < ? THEN 1 ELSE 0 END) AS count_sumber_all,
					SUM(CASE WHEN `tgl_persediaan` >= ? AND `tgl_persediaan` < ?
						AND CAST(REPLACE(REPLACE(TRIM(COALESCE(`total_10`, '0')), ',', ''), ' ', '') AS DECIMAL(20,4)) > 0
						THEN 1 ELSE 0 END) AS count_sumber",
				array(
					$tanggal_beli_target, $tanggal_target_berikutnya,
					$tanggal_beli_sumber, $tanggal_beli_target,
					$tanggal_beli_sumber, $tanggal_beli_target,
				)
			);
			if ($count_query === false) {
				$this->output->set_status_header(500);
				echo json_encode(array('ok' => false, 'message' => 'Gagal memeriksa saldo bulan sebelumnya.'));
				return;
			}
			$counts = $count_query->row();
			$count_target = $counts ? (int) $counts->count_target : 0;
			$count_sumber_all = $counts ? (int) $counts->count_sumber_all : 0;
			$count_sumber = $counts ? (int) $counts->count_sumber : 0;
			$sudah_ada = ($count_target > 0);
		}
		$tgl_awal = $tanggal_beli_target;
		$tgl_akhir = date('Y-m-t', $ts_target);
		$this->load->helper('pembelian_persediaan');
		$count_pembelian_barang = persediaan_gen_v2_count_pembelian_bulan($this, 'tbl_pembelian', $tgl_awal, $tgl_akhir);
		$count_pembelian_jasa = persediaan_gen_v2_count_pembelian_bulan($this, 'tbl_pembelian_jasa', $tgl_awal, $tgl_akhir);
		$show_pembelian_proses_view = ($count_target > 0 || $count_pembelian_barang > 0 || $count_pembelian_jasa > 0);
		$count_unit_produk = persediaan_gen_v2_count_unit_produk_bulan($this, $tgl_awal, $tgl_akhir);
		$show_produksi_proses_view = ($count_target > 0 || $count_unit_produk > 0);
		$count_penjualan = persediaan_gen_v2_count_penjualan_bulan($this, $tgl_awal, $tgl_akhir);
		$show_penjualan_proses_view = ($count_target > 0 || $count_penjualan > 0);
		$count_pecah_satuan = persediaan_gen_v2_count_pecah_satuan_bulan($this, $tgl_awal, $tgl_akhir);
		$count_produksi_bahan = 0;
		if ($this->db->table_exists('sys_unit_produk_bahan')) {
			$row_bahan = $this->db->query(
				"SELECT COUNT(*) AS jml FROM `sys_unit_produk_bahan`
				WHERE `tgl_transaksi` IS NOT NULL AND `tgl_transaksi` <> '0000-00-00'
				AND DATE(`tgl_transaksi`) >= ? AND DATE(`tgl_transaksi`) <= ?",
				array($tgl_awal, $tgl_akhir)
			)->row();
			$count_produksi_bahan = $row_bahan ? (int) $row_bahan->jml : 0;
		}
		$can_generate = ($count_sumber_all > 0 || $count_pembelian_barang > 0
			|| $count_unit_produk > 0 || $count_produksi_bahan > 0
			|| $count_pecah_satuan > 0 || $count_penjualan > 0);

		$message = '';
		if ($count_sumber_all === 0 && $count_pembelian_barang === 0
			&& $count_unit_produk === 0 && $count_produksi_bahan === 0
			&& $count_pecah_satuan === 0 && $count_penjualan === 0) {
			$message = 'Tidak ada record persediaan sumber bulan '
				. date('m/Y', strtotime($bulan_sumber . '-01')) . ' maupun transaksi sumber pada bulan target.';
		} elseif ($count_sumber === 0) {
			$message = 'Tidak ada saldo positif dari bulan sebelumnya untuk disalin; persediaan bulan target akan dibangun dari transaksi sumber yang tersedia. '
				. 'Pembelian: <strong>' . $count_pembelian_barang . '</strong>, produksi: <strong>' . $count_unit_produk
				. '</strong>, bahan produksi: <strong>' . $count_produksi_bahan . '</strong>, pecah satuan: <strong>'
				. $count_pecah_satuan . '</strong>, penjualan: <strong>' . $count_penjualan . '</strong>.';
		} elseif ($sudah_ada) {
			$message = 'Data target (' . $count_target . ' record) akan dihapus dan dibangun ulang dari saldo bulan sebelumnya yang <code>total_10 &gt; 0</code> '
				. '(' . $count_sumber . ' record), lalu diproses dari pembelian, produksi, bahan produksi, pecah satuan, dan penjualan bulan yang sama.';
		} else {
			$message = 'Siap Generate: salin <strong>' . $count_sumber . '</strong> record dengan <code>total_10 &gt; 0</code> '
				. 'dari bulan sebelumnya, lalu bangun ulang persediaan dari pembelian, produksi, bahan produksi, pecah satuan, dan penjualan bulan target.';
		}

		echo json_encode(array(
			'ok' => true,
			'bulan_target' => $bulan_target,
			'bulan_sumber' => $bulan_sumber,
			'tanggal_beli_target' => $tanggal_beli_target,
			'tanggal_beli_sumber' => $tanggal_beli_sumber,
			'count_target' => $count_target,
			'count_sumber' => $count_sumber,
			'count_sumber_all' => $count_sumber_all,
			'count_sumber_skip_total10' => max(0, $count_sumber_all - $count_sumber),
			'sudah_ada_data' => $sudah_ada,
			'show_proses_view' => ($count_target > 0 && $count_sumber > 0),
			'show_pembelian_proses_view' => $show_pembelian_proses_view,
			'count_pembelian_barang' => $count_pembelian_barang,
			'count_pembelian_jasa' => $count_pembelian_jasa,
			'show_produksi_proses_view' => $show_produksi_proses_view,
			'count_unit_produk' => $count_unit_produk,
			'show_penjualan_proses_view' => $show_penjualan_proses_view,
			'count_penjualan' => $count_penjualan,
			'count_produksi_bahan' => $count_produksi_bahan,
			'count_pecah_satuan' => $count_pecah_satuan,
			'can_generate' => $can_generate,
			'can_recalc_only' => false,
			'user_can_generate' => true,
			'url_generate' => site_url('Persediaan/ajax_generate_stock_bulanan'),
			'message' => $message,
		));
	}

	private function generate_jasa_rekap_bulanan($bulan)
	{
		$start = $bulan . '-01';
		$end = date('Y-m-01', strtotime('+1 month', strtotime($start)));
		$groups = array();
		$sales_groups = array();
		$purchase_keys = array();
		$messages = array();

		if (!$this->db->table_exists('tbl_pembelian_jasa')) {
			$messages[] = 'Tabel tbl_pembelian_jasa tidak ditemukan.';
		} else {
			$purchases = $this->db->query(
				"SELECT `uraian`, `satuan`, `konsumen`, `supplier_nama`, `jumlah`, `harga_satuan`
				 FROM `tbl_pembelian_jasa`
				 WHERE `tgl_po` >= ? AND `tgl_po` < ?
				 ORDER BY `uraian`, `satuan`, `konsumen`, `supplier_nama`, `id`",
				array($start, $end)
			)->result();

			foreach ($purchases as $purchase) {
				$name = (string) $purchase->uraian;
				$unit = (string) $purchase->konsumen;
				$satuan = (string) $purchase->satuan;
				$key = serialize(array($name, $satuan, $unit));
				$purchase_keys[$key] = true;
				if (!isset($groups[$key])) {
					$groups[$key] = array(
						'nama' => $name,
						'satuan' => $satuan,
						'supplier' => array(),
						'unit' => $unit,
						'konsumen' => array(),
						'jumlah_beli' => 0,
						'nilai_beli' => 0,
						'jumlah_jual' => 0,
						'nilai_jual' => 0,
					);
				}
				$supplier = (string) $purchase->supplier_nama;
				$groups[$key]['supplier'][$supplier] = $supplier;
				$quantity = persediaan_parse_angka($purchase->jumlah);
				$price = persediaan_parse_angka($purchase->harga_satuan);
				$groups[$key]['jumlah_beli'] += $quantity;
				$groups[$key]['nilai_beli'] += $quantity * $price;
			}
		}

		if (!$this->db->table_exists('tbl_penjualan')
			|| !$this->db->field_exists('barang_jasa', 'tbl_penjualan')) {
			$messages[] = 'Data penjualan jasa tidak tersedia (tabel atau kolom barang_jasa tidak ditemukan).';
		} else {
			$sales = $this->db->query(
				"SELECT `nama_barang`, `satuan`, `unit`, `konsumen_nama`, `jumlah`, `harga_satuan`
				 FROM `tbl_penjualan`
				 WHERE `tgl_jual` >= ? AND `tgl_jual` < ? AND `barang_jasa` = 'jasa'
				 ORDER BY `nama_barang`, `satuan`, `unit`, `konsumen_nama`, `id`",
				array($start, $end)
			)->result();

			foreach ($sales as $sale) {
				$name = (string) $sale->nama_barang;
				$unit = (string) $sale->unit;
				$satuan = (string) $sale->satuan;
				$key = serialize(array($name, $satuan, $unit));
				if (!isset($sales_groups[$key])) {
					$sales_groups[$key] = array(
						'nama' => $name,
						'satuan' => $satuan,
						'supplier' => array(),
						'unit' => $unit,
						'konsumen' => array(),
						'jumlah_jual' => 0,
						'nilai_jual' => 0,
					);
				}
				$consumer = (string) $sale->konsumen_nama;
				$sales_groups[$key]['konsumen'][$consumer] = $consumer;
				$quantity = persediaan_parse_angka($sale->jumlah);
				$price = persediaan_parse_angka($sale->harga_satuan);
				$sales_groups[$key]['jumlah_jual'] += $quantity;
				$sales_groups[$key]['nilai_jual'] += $quantity * $price;
			}
		}

		foreach ($sales_groups as $key => $sale_group) {
			if (!isset($groups[$key])) {
				$groups[$key] = array(
					'nama' => $sale_group['nama'],
					'satuan' => $sale_group['satuan'],
					'supplier' => array(),
					'unit' => $sale_group['unit'],
					'konsumen' => array(),
					'jumlah_beli' => 0,
					'nilai_beli' => 0,
					'jumlah_jual' => 0,
					'nilai_jual' => 0,
				);
			}
			$groups[$key]['konsumen'] = $sale_group['konsumen'];
			$groups[$key]['jumlah_jual'] = $sale_group['jumlah_jual'];
			$groups[$key]['nilai_jual'] = $sale_group['nilai_jual'];
		}

		$rows = array();
		$unmatched_sales = array();
		foreach ($groups as $key => $group) {
			$group['harga_beli'] = $group['jumlah_beli'] != 0
				? $group['nilai_beli'] / $group['jumlah_beli']
				: 0;
			$group['harga_jual'] = $group['jumlah_jual'] != 0
				? $group['nilai_jual'] / $group['jumlah_jual']
				: 0;
			$group['supplier'] = implode(', ', array_values($group['supplier']));
			$group['konsumen'] = implode(', ', array_values($group['konsumen']));
			$group['selisih'] = abs($group['jumlah_beli'] - $group['jumlah_jual']) >= 0.00001;
			$rows[] = $group;

			if (isset($sales_groups[$key]) && !isset($purchase_keys[$key])) {
				$unmatched_sales[] = $group;
			}
		}

		usort($rows, function ($left, $right) {
			$cmp = strcmp($left['nama'], $right['nama']);
			if ($cmp !== 0) {
				return $cmp;
			}
			$cmp = strcmp($left['satuan'], $right['satuan']);
			return $cmp !== 0 ? $cmp : strcmp($left['unit'], $right['unit']);
		});

		return array(
			'jasa_rekap_rows' => $rows,
			'jasa_unmatched_rows' => $unmatched_sales,
			'jasa_source_message' => implode(' ', $messages),
		);
	}

	/**
	 * Generate snapshot stok bulanan: copy stock bulan sebelumnya, lalu sinkronkan tbl_pembelian.
	 */
	public function ajax_generate_stock_bulanan()
	{
		@set_time_limit(0);
		@ini_set('max_execution_time', '0');
		$this->output->set_header('Content-Type: application/x-ndjson; charset=utf-8');
		$this->output->set_header('Cache-Control: no-cache, no-store, must-revalidate');
		$this->output->set_header('X-Accel-Buffering: no');
		@ini_set('zlib.output_compression', '0');
		@ini_set('output_buffering', 'off');
		$emit = function ($event) {
			echo json_encode($event) . "\n";
			while (ob_get_level() > 0) {
				if (!@ob_end_flush()) {
					break;
				}
			}
			flush();
		};

		if (!$this->persediaan_user_can_generate()) {
			$emit(array(
				'type' => 'result',
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Generate Persediaan')),
			));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			$emit(array('type' => 'result', 'ok' => false, 'message' => 'Format bulan tidak valid. Gunakan YYYY-MM.'));
			return;
		}

		$this->load->helper(array('persediaan_display', 'persediaan_stock_bulanan', 'pembelian_persediaan'));
		if (!$this->db->field_exists('tgl_persediaan', 'persediaan')) {
			$emit(array(
				'type' => 'result',
				'ok' => false,
				'message' => 'Generate ulang membutuhkan kolom persediaan.tgl_persediaan untuk menghapus target bulan dengan aman.',
			));
			return;
		}
		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		try {
			$emit(array(
				'type' => 'progress',
				'phase' => 'copy',
				'phase_label' => 'Tahap 1 dari 2 — Salin persediaan_stock_bulanan',
				'message' => 'Menyiapkan data bulan ' . $bulan . '...',
				'processed' => 0,
				'total' => 0,
				'percent' => 0,
				'record' => '',
			));
			$result = persediaan_stock_bulanan_generate($this, $bulan, function ($progress) use ($emit) {
				$progress['type'] = 'progress';
				$emit($progress);
			});

			$persediaan_sync = array(
				'ok' => true,
				'message' => 'Sinkronisasi tabel persediaan utama tidak dijalankan.',
			);
			$v2_generation_info_rows = array();
			$v2_generation_info_keys = array();
			$v2_source_audit_items = array(
				'items_pembelian' => array('sumber' => 'tbl_pembelian', 'seen' => array(), 'included' => array()),
				'items_produksi' => array('sumber' => 'sys_unit_produk', 'seen' => array(), 'included' => array()),
				'items_pecah_satuan' => array('sumber' => 'tbl_pembelian_pecah_satuan', 'seen' => array(), 'included' => array()),
				'items_penjualan' => array('sumber' => 'tbl_penjualan', 'seen' => array(), 'included' => array()),
			);
			$collect_generation_info = function ($batch_result) use (&$v2_generation_info_rows, &$v2_generation_info_keys, &$v2_source_audit_items) {
				$source_by_key = array(
					'items_verifikasi_pembelian' => 'tbl_pembelian',
					'items_verifikasi_penjualan' => 'tbl_penjualan',
					'items_pembelian' => 'tbl_pembelian',
					'items_produksi' => 'sys_unit_produk',
					'items_produksi_bahan' => 'sys_unit_produk_bahan',
					'items_pecah_satuan' => 'tbl_pembelian_pecah_satuan',
					'items_penjualan' => 'tbl_penjualan',
				);
				$issue_actions = array(
					'SKIP',
					'TIDAK_COCOK',
					'TIDAK COCOK',
					'GAGAL',
					'GAGAL_UPDATE',
					'GAGAL_VERIFIKASI_UPDATE',
					'STOK_KURANG',
					'UPDATE_PECAH_TANPA_TARGET',
					'ORPHAN',
				);
				foreach ($source_by_key as $items_key => $default_source) {
					if (empty($batch_result[$items_key]) || !is_array($batch_result[$items_key])) {
						continue;
					}
					foreach ($batch_result[$items_key] as $item) {
						if (!is_array($item)) {
							continue;
						}
						$action = strtoupper(trim((string) (isset($item['aksi']) ? $item['aksi'] : '')));
						$category = strtolower(trim((string) (isset($item['kategori']) ? $item['kategori'] : '')));
						$source = isset($item['tabel']) && trim((string) $item['tabel']) !== ''
							? (string) $item['tabel']
							: $default_source;
						$id = '';
						foreach (array('id_pembelian', 'id_penjualan', 'id_unit_produk', 'id_produksi_bahan', 'id_bahan', 'id_pecah_satuan', 'id_pecah', 'id') as $id_key) {
							if (isset($item[$id_key]) && $item[$id_key] !== '') {
								$id = (string) $item[$id_key];
								break;
							}
						}
						if (isset($v2_source_audit_items[$items_key]) && $id !== '') {
							$v2_source_audit_items[$items_key]['seen'][$id] = true;
							$is_included = false;
							if (in_array($items_key, array('items_pembelian', 'items_produksi'), true)) {
								$is_included = in_array($action, array('INSERT', 'UPDATE'), true)
									|| ($action === 'SKIP' && !empty($item['id_persediaan']));
							} elseif ($items_key === 'items_pecah_satuan') {
								$is_included = $action === 'UPDATE_PECAH'
									&& !empty($item['id_persediaan_sumber'])
									&& !empty($item['id_persediaan_target']);
							} elseif ($items_key === 'items_penjualan') {
								$is_included = $category === 'masuk' && !empty($item['id_persediaan']);
							}
							if ($is_included) {
								$linked_ids = $items_key === 'items_pecah_satuan'
									? array((int) $item['id_persediaan_sumber'], (int) $item['id_persediaan_target'])
									: array((int) $item['id_persediaan']);
								$v2_source_audit_items[$items_key]['included'][$id] = $linked_ids;
							}
						}
						$is_already_included = in_array($items_key, array('items_pembelian', 'items_produksi'), true)
							&& $action === 'SKIP'
							&& !empty($item['id_persediaan']);
						if ($is_already_included) {
							continue;
						}
						if (!in_array($action, $issue_actions, true)
							&& !in_array($category, array('manual', 'tidak_masuk', 'skip'), true)) {
							continue;
						}
						$status = $action !== '' ? $action : strtoupper($category);
						$detail = '';
						foreach (array('keterangan', 'detail_masalah', 'alasan', 'status_keterangan') as $detail_key) {
							if (isset($item[$detail_key]) && trim((string) $item[$detail_key]) !== '') {
								$detail = trim((string) $item[$detail_key]);
								break;
							}
						}
						$unique_key = $source . '|' . $id . '|' . $status . '|' . $detail;
						if (isset($v2_generation_info_keys[$unique_key])) {
							continue;
						}
						$v2_generation_info_keys[$unique_key] = true;
						$v2_generation_info_rows[] = array(
							'sumber' => $source,
							'id_sumber' => $id,
							'tanggal' => isset($item['tgl_po']) ? (string) $item['tgl_po']
								: (isset($item['tgl_jual']) ? (string) $item['tgl_jual']
									: (isset($item['tgl_transaksi']) ? (string) $item['tgl_transaksi'] : '')),
							'nama_barang' => isset($item['uraian']) ? (string) $item['uraian']
								: (isset($item['nama_barang']) ? (string) $item['nama_barang']
									: (isset($item['namabarang']) ? (string) $item['namabarang']
										: (isset($item['nama_barang_bahan']) ? (string) $item['nama_barang_bahan'] : ''))),
							'satuan' => isset($item['satuan']) ? (string) $item['satuan']
								: (isset($item['satuan_bahan']) ? (string) $item['satuan_bahan'] : ''),
							'hpp' => isset($item['harga_satuan']) ? $item['harga_satuan']
								: (isset($item['harga_satuan_bahan']) ? $item['harga_satuan_bahan']
									: (isset($item['hpp']) ? $item['hpp'] : 0)),
							'spop' => isset($item['spop']) ? (string) $item['spop']
								: (isset($item['spop_tampil']) ? (string) $item['spop_tampil'] : ''),
							'jumlah' => isset($item['jumlah']) ? $item['jumlah']
								: (isset($item['jumlah_bahan']) ? $item['jumlah_bahan']
									: (isset($item['jumlah_produksi']) ? $item['jumlah_produksi']
										: (isset($item['jumlah_penjualan']) ? $item['jumlah_penjualan']
											: (isset($item['jumlah_pecah']) ? $item['jumlah_pecah']
												: (isset($item['jumlah_barang_baru']) ? $item['jumlah_barang_baru']
														: (isset($item['sa']) ? $item['sa'] : 0)))))),
							'status' => $status,
							'keterangan' => $detail,
						);
					}
				}
			};
			try {
				$sync_offset = 0;
				$sync_start = true;
				$sync_iteration = 0;
				do {
					$persediaan_sync = persediaan_generate_v2_batch($this, $bulan, $sync_offset, 200, $sync_start, true, true);
					$sync_start = false;
					$collect_generation_info($persediaan_sync);
					if (empty($persediaan_sync['ok']) || !empty($persediaan_sync['done'])) {
						break;
					}
					$sync_offset = !empty($persediaan_sync['phase_changed'])
						? 0
						: max(0, (int) (isset($persediaan_sync['offset_selesai']) ? $persediaan_sync['offset_selesai'] : 0));
					$sync_iteration++;
					$emit(array(
						'type' => 'progress',
						'phase' => isset($persediaan_sync['phase']) ? $persediaan_sync['phase'] : 'recalculate',
						'phase_label' => isset($persediaan_sync['progress_label']) ? $persediaan_sync['progress_label'] : 'Sinkronisasi persediaan utama',
						'message' => isset($persediaan_sync['pesan']) ? $persediaan_sync['pesan'] : 'Melanjutkan recalculate persediaan utama.',
						'processed' => (int) $sync_offset,
						'total' => (int) (isset($persediaan_sync['total_phase']) ? $persediaan_sync['total_phase'] : 0),
						'percent' => 0,
						'record' => '',
					));
					if ($sync_iteration >= 10000) {
						$persediaan_sync = array(
							'ok' => false,
						'done' => false,
						'message' => 'Recalculate persediaan belum selesai setelah 10.000 batch; proses dihentikan agar tidak berulang tanpa akhir.',
						'phase' => isset($persediaan_sync['phase']) ? $persediaan_sync['phase'] : '',
					);
						break;
					}
				} while (true);
				if (!empty($persediaan_sync['ok']) && !empty($persediaan_sync['done'])) {
					$persediaan_sync['message'] = 'Sinkronisasi tabel persediaan utama selesai.';
				} elseif (!empty($persediaan_sync['message'])) {
					$persediaan_sync['message'] = $persediaan_sync['message'];
				}
			} catch (Throwable $e) {
				$persediaan_sync = array(
					'ok' => false,
					'message' => 'Sinkronisasi tabel persediaan utama gagal: ' . $e->getMessage(),
				);
			}

			$produksi_bahan = isset($result['produksi_bahan']) && is_array($result['produksi_bahan'])
				? $result['produksi_bahan']
				: array();
			$is_live_recalculate_done = !empty($persediaan_sync['ok']) && !empty($persediaan_sync['done']);
			$snapshot_processed_ids = array();
		foreach (isset($produksi_bahan['rows']) && is_array($produksi_bahan['rows']) ? $produksi_bahan['rows'] : array() as $row_processed) {
				$id_bahan = isset($row_processed['id_bahan']) ? (int) $row_processed['id_bahan'] : 0;
				if ($id_bahan > 0) {
					$snapshot_processed_ids[$id_bahan] = $row_processed;
				}
			}

			$rows_bahan_proses = array();
			$rows_bahan_tidak_terproses = array();
			if (function_exists('persediaan_gen_proses_produksi_load_bahan_rows')) {
				$tgl_awal_bahan = date('Y-m-01', strtotime($bulan . '-01'));
				$tgl_akhir_bahan = date('Y-m-t', strtotime($bulan . '-01'));
				$rows_bahan = persediaan_gen_proses_produksi_load_bahan_rows($this, $tgl_awal_bahan, $tgl_akhir_bahan);
				foreach ($rows_bahan as $row_bahan) {
					$id_bahan = isset($row_bahan->id) ? (int) $row_bahan->id : 0;
					$stock_row = isset($snapshot_processed_ids[$id_bahan]) ? $snapshot_processed_ids[$id_bahan] : null;
					$row_data = array(
						'id_bahan' => $id_bahan,
						'tgl_transaksi' => isset($row_bahan->tgl_transaksi) ? (string) $row_bahan->tgl_transaksi : '',
						'nama_barang_bahan' => isset($row_bahan->nama_barang_bahan) ? (string) $row_bahan->nama_barang_bahan : '',
						'satuan_bahan' => isset($row_bahan->satuan_bahan) ? (string) $row_bahan->satuan_bahan : '',
						'jumlah_bahan' => isset($row_bahan->jumlah_bahan) ? (string) $row_bahan->jumlah_bahan : '0',
						'uuid_persediaan' => isset($row_bahan->uuid_persediaan_bahan_tampil) ? (string) $row_bahan->uuid_persediaan_bahan_tampil : '',
						'id_persediaan' => isset($row_bahan->id_persediaan_bahan) ? (int) $row_bahan->id_persediaan_bahan : 0,
						'namabarang_persediaan' => isset($row_bahan->namabarang_persediaan) ? (string) $row_bahan->namabarang_persediaan : '',
						'metode_pencocokan_persediaan' => isset($row_bahan->metode_pencocokan_persediaan) ? (string) $row_bahan->metode_pencocokan_persediaan : '',
						'alasan_persediaan' => isset($row_bahan->alasan_persediaan) ? (string) $row_bahan->alasan_persediaan : '',
						'status_persediaan' => $is_live_recalculate_done
							? (isset($row_bahan->status_persediaan) ? (string) $row_bahan->status_persediaan : 'UUID TIDAK DITEMUKAN')
							: 'BATCH RECALCULATE BELUM SELESAI',
						'bahan_produksi_persediaan' => isset($row_bahan->persediaan_bahan_produksi) ? $row_bahan->persediaan_bahan_produksi : 0,
						'total_10_persediaan' => isset($row_bahan->persediaan_total_10) ? $row_bahan->persediaan_total_10 : 0,
						'id_stock_bulanan' => isset($row_bahan->id_stock_bulanan) ? (int) $row_bahan->id_stock_bulanan : 0,
						'namabarang_stock_bulanan' => isset($row_bahan->namabarang_stock_bulanan) ? (string) $row_bahan->namabarang_stock_bulanan : '',
						'metode_pencocokan_stock_bulanan' => isset($row_bahan->metode_pencocokan_stock_bulanan) ? (string) $row_bahan->metode_pencocokan_stock_bulanan : '',
						'alasan_stock_bulanan' => isset($row_bahan->alasan_stock_bulanan) ? (string) $row_bahan->alasan_stock_bulanan : '',
						'status_stock_bulanan' => isset($row_bahan->status_stock_bulanan) ? (string) $row_bahan->status_stock_bulanan : 'UUID TIDAK DITEMUKAN',
						'bahan_produksi_stock_bulanan' => isset($row_bahan->stock_bulanan_bahan_produksi) ? $row_bahan->stock_bulanan_bahan_produksi : 0,
						'total_10_stock_bulanan' => isset($row_bahan->stock_bulanan_total_10) ? $row_bahan->stock_bulanan_total_10 : 0,
						'status_snapshot_proses' => $stock_row ? 'TERPROSES' : 'BELUM TERPROSES',
						'keterangan' => '',
					);
					$purchase_match = !empty($row_bahan->id_pembelian_referensi) ? array(
						'id' => (int) $row_bahan->id_pembelian_referensi,
						'tgl_po' => isset($row_bahan->tgl_pembelian_referensi) ? (string) $row_bahan->tgl_pembelian_referensi : '',
						'uuid_persediaan' => isset($row_bahan->uuid_pembelian_referensi) ? (string) $row_bahan->uuid_pembelian_referensi : '',
					) : null;
					$row_data['id_pembelian_referensi'] = $purchase_match ? $purchase_match['id'] : 0;
					$row_data['tgl_pembelian_referensi'] = $purchase_match ? $purchase_match['tgl_po'] : '';
					$row_data['uuid_pembelian_referensi'] = $purchase_match ? $purchase_match['uuid_persediaan'] : '';
					$row_data['metode_pencocokan'] = !empty($row_bahan->metode_pencocokan_persediaan)
						? (string) $row_bahan->metode_pencocokan_persediaan
						: (isset($row_bahan->metode_pencocokan_stock_bulanan) ? (string) $row_bahan->metode_pencocokan_stock_bulanan : '');
					$live_done = $is_live_recalculate_done && !empty($row_bahan->id_persediaan_bahan);
					$snapshot_done = !empty($stock_row);
					if ($live_done && $snapshot_done) {
						$row_data['keterangan'] = $row_data['metode_pencocokan'] === 'PEMBELIAN_NAMA_TANGGAL'
							? 'Dipetakan melalui pembelian sebelumnya id=' . $row_data['id_pembelian_referensi']
								. ' tanggal ' . substr($row_data['tgl_pembelian_referensi'], 0, 10)
							: 'UUID bahan cocok; hasil produksi tersedia pada kedua tabel stock.';
						$rows_bahan_proses[] = $row_data;
					} else {
						$reasons = array();
						if (empty($row_data['uuid_persediaan'])) {
							$reasons[] = 'UUID persediaan bahan kosong';
						}
						if (!$live_done) {
							$reasons[] = $is_live_recalculate_done
								? (isset($row_bahan->alasan_persediaan) && trim((string) $row_bahan->alasan_persediaan) !== ''
									? (string) $row_bahan->alasan_persediaan
									: 'UUID/pembelian sebelumnya tidak dapat dipetakan ke persediaan')
								: 'batch recalculate persediaan belum selesai';
						}
						if (!$snapshot_done) {
							$reasons[] = isset($row_bahan->alasan_stock_bulanan) && trim((string) $row_bahan->alasan_stock_bulanan) !== ''
								? (string) $row_bahan->alasan_stock_bulanan
								: (isset($row_bahan->jumlah_bahan_num) && (float) $row_bahan->jumlah_bahan_num <= 0
									? 'jumlah_bahan <= 0, tidak ada pengurangan stock snapshot'
									: 'UUID/pembelian sebelumnya tidak dapat dipetakan ke persediaan_stock_bulanan');
						}
						$row_data['keterangan'] = implode('; ', $reasons);
						$rows_bahan_tidak_terproses[] = $row_data;
					}
				}
			}
			$result['rows_bahan_proses'] = $rows_bahan_proses;
			$result['rows_bahan_tidak_terproses'] = $rows_bahan_tidak_terproses;
			$result['generation_info_rows'] = array_merge(
				isset($result['generation_info_rows']) && is_array($result['generation_info_rows'])
					? $result['generation_info_rows']
					: array(),
				$v2_generation_info_rows
			);

			$bulan_awal_audit = date('Y-m-01', strtotime($bulan . '-01'));
			$bulan_akhir_audit = date('Y-m-t', strtotime($bulan . '-01'));
			$source_audit_specs = array(
				'items_pembelian' => array(
					'tabel' => 'tbl_pembelian',
					'where' => "`tgl_po` IS NOT NULL AND `tgl_po` <> '0000-00-00' AND `tgl_po` >= ? AND `tgl_po` <= ?",
					'params' => array($bulan_awal_audit . ' 00:00:00', $bulan_akhir_audit . ' 23:59:59'),
				),
				'items_penjualan' => array(
					'tabel' => 'tbl_penjualan',
					'where' => "`tgl_jual` IS NOT NULL AND `tgl_jual` <> '0000-00-00' AND DATE(`tgl_jual`) >= ? AND DATE(`tgl_jual`) <= ?",
					'params' => array($bulan_awal_audit, $bulan_akhir_audit),
				),
				'items_produksi' => array(
					'tabel' => 'sys_unit_produk',
					'where' => "`tgl_transaksi` IS NOT NULL AND `tgl_transaksi` <> '0000-00-00' AND `tgl_transaksi` >= ? AND `tgl_transaksi` <= ?",
					'params' => array($bulan_awal_audit . ' 00:00:00', $bulan_akhir_audit . ' 23:59:59'),
				),
				'items_pecah_satuan' => array(
					'tabel' => 'tbl_pembelian_pecah_satuan',
					'where' => "DATE(COALESCE(NULLIF(TRIM(`proses_input`), ''), `tgl_po`)) >= ? AND DATE(COALESCE(NULLIF(TRIM(`proses_input`), ''), `tgl_po`)) <= ?",
					'params' => array($bulan_awal_audit, $bulan_akhir_audit),
				),
			);
			$source_audit = array();
			$source_audit_ok = true;
			$existing_source_info = array();
			foreach ($result['generation_info_rows'] as $info_row) {
				$info_source = isset($info_row['sumber']) ? (string) $info_row['sumber'] : '';
				$info_id = isset($info_row['id_sumber']) ? (string) $info_row['id_sumber'] : '';
				if ($info_source !== '' && $info_id !== '') {
					$existing_source_info[$info_source . '|' . $info_id] = true;
				}
			}
			foreach ($v2_generation_info_rows as $info_row) {
				$info_source = isset($info_row['sumber']) ? (string) $info_row['sumber'] : '';
				$info_id = isset($info_row['id_sumber']) ? (string) $info_row['id_sumber'] : '';
				if ($info_source !== '' && $info_id !== '') {
					$existing_source_info[$info_source . '|' . $info_id] = true;
				}
			}
			foreach ($source_audit_specs as $items_key => $spec) {
				$source_table = $spec['tabel'];
				$audit_error = '';
				$source_ids_loaded = false;
				$source_ids = array();
				if (!$this->db->table_exists($source_table)) {
					$audit_error = 'Tabel sumber tidak ditemukan.';
				} else {
					$id_query = $this->db->query(
						'SELECT `id` FROM `' . $source_table . '` WHERE ' . $spec['where'] . ' ORDER BY `id` ASC',
						$spec['params']
					);
					if ($id_query === false) {
						$db_error = $this->db->error();
						$audit_error = !empty($db_error['message']) ? $db_error['message'] : 'Gagal membaca daftar ID sumber.';
					} else {
						$source_ids_loaded = true;
						foreach ($id_query->result_array() as $id_row) {
							$source_ids[(string) $id_row['id']] = true;
						}
					}
				}

				$tracked = isset($v2_source_audit_items[$items_key]) ? $v2_source_audit_items[$items_key] : array(
					'seen' => array(),
					'included' => array(),
				);
				$inventory_ids = array();
				foreach ($tracked['included'] as $linked_ids) {
					foreach ((array) $linked_ids as $linked_id) {
						$linked_id = (int) $linked_id;
						if ($linked_id > 0) {
							$inventory_ids[$linked_id] = $linked_id;
						}
					}
				}
				$valid_inventory_ids = array();
				$inventory_check_ok = empty($inventory_ids);
				if ($audit_error === '' && !empty($inventory_ids)) {
					$inventory_query = $this->db
						->select('id')
						->where_in('id', array_values($inventory_ids))
						->where('tgl_persediaan >=', $bulan_awal_audit)
						->where('tgl_persediaan <', date('Y-m-01', strtotime('+1 month', strtotime($bulan_awal_audit))))
						->get('persediaan');
					if ($inventory_query === false) {
						$db_error = $this->db->error();
						$audit_error = !empty($db_error['message']) ? $db_error['message'] : 'Gagal memverifikasi target record pada tabel persediaan.';
					} else {
						$inventory_check_ok = true;
						foreach ($inventory_query->result_array() as $inventory_row) {
							$valid_inventory_ids[(int) $inventory_row['id']] = true;
						}
					}
				}
				$invalid_links = array();
				if ($inventory_check_ok) {
					foreach ($tracked['included'] as $source_id => $linked_ids) {
						foreach ((array) $linked_ids as $linked_id) {
							if (empty($valid_inventory_ids[(int) $linked_id])) {
								$invalid_links[(string) $source_id] = 'MISSING';
								unset($tracked['included'][$source_id]);
								break;
							}
						}
					}
				} elseif ($audit_error !== '') {
					foreach ($tracked['included'] as $source_id => $linked_ids) {
						$invalid_links[(string) $source_id] = 'CHECK_FAILED';
						unset($tracked['included'][$source_id]);
					}
				}
				$checked_ids = array_intersect_key($tracked['seen'], $source_ids);
				$included_ids = array_intersect_key($tracked['included'], $source_ids);
				$not_included_ids = array_diff_key($source_ids, $included_ids);
				$missing_from_batches = array_diff_key($source_ids, $tracked['seen']);

				if ($source_ids_loaded) {
					$source_name = $source_table;
					$needs_details = array();
					foreach ($not_included_ids as $source_id => $unused) {
						$info_key = $source_name . '|' . $source_id;
						if (!isset($existing_source_info[$info_key])) {
							$needs_details[] = (int) $source_id;
						}
					}
					if (!empty($needs_details)) {
						$detail_query = $this->db->where_in('id', $needs_details)->get($source_table);
						if ($detail_query === false) {
							$db_error = $this->db->error();
							$audit_error = !empty($db_error['message']) ? $db_error['message'] : 'Gagal membaca detail record sumber yang belum masuk.';
						} else {
							foreach ($detail_query->result_array() as $source_row) {
								$source_id = (string) $source_row['id'];
								$was_checked = isset($tracked['seen'][$source_id]);
								$invalid_target = isset($invalid_links[$source_id]) ? $invalid_links[$source_id] : '';
								$is_purchase_service = $source_table === 'tbl_pembelian'
									&& stripos(isset($source_row['uraian']) ? (string) $source_row['uraian'] : '', 'jasa') !== false;
								$is_sales_service = $source_table === 'tbl_penjualan'
									&& function_exists('penjualan_row_is_jasa')
									&& penjualan_row_is_jasa((object) $source_row);
								$result['generation_info_rows'][] = array(
									'sumber' => $source_name,
									'id_sumber' => $source_id,
									'tanggal' => isset($source_row['tgl_po']) ? $source_row['tgl_po']
										: (isset($source_row['tgl_jual']) ? $source_row['tgl_jual']
											: (isset($source_row['tgl_transaksi']) ? $source_row['tgl_transaksi']
												: (isset($source_row['proses_input']) ? $source_row['proses_input'] : ''))),
									'nama_barang' => isset($source_row['uraian']) ? $source_row['uraian']
										: (isset($source_row['nama_barang']) ? $source_row['nama_barang']
											: (isset($source_row['namabarang']) ? $source_row['namabarang']
												: (isset($source_row['nama_barang_baru']) ? $source_row['nama_barang_baru'] : ''))),
									'satuan' => isset($source_row['satuan']) ? $source_row['satuan'] : '',
									'hpp' => isset($source_row['harga_satuan']) ? $source_row['harga_satuan']
										: (isset($source_row['hpp']) ? $source_row['hpp'] : 0),
									'spop' => $source_table === 'sys_unit_produk'
										? persediaan_gen_v2_resolve_spop_unit_produk_row($this, (object) $source_row)
										: (isset($source_row['spop']) ? (string) $source_row['spop']
											: (isset($source_row['spop_sumber']) ? (string) $source_row['spop_sumber']
												: (isset($source_row['spop_barang_baru']) ? (string) $source_row['spop_barang_baru'] : ''))),
									'jumlah' => isset($source_row['jumlah']) ? $source_row['jumlah']
										: (isset($source_row['jumlah_produksi']) ? $source_row['jumlah_produksi']
											: (isset($source_row['jumlah_pecah']) ? $source_row['jumlah_pecah']
												: (isset($source_row['jumlah_barang_baru']) ? $source_row['jumlah_barang_baru']
													: (isset($source_row['sa']) ? $source_row['sa'] : 0)))),
									'status' => ($is_purchase_service || $is_sales_service)
										? 'JASA - DI LUAR PERSEDIAAN BARANG'
										: ($invalid_target === 'CHECK_FAILED'
											? 'TARGET PERSEDIAAN TIDAK DAPAT DIVERIFIKASI'
											: ($invalid_target === 'MISSING'
											? 'TARGET PERSEDIAAN TIDAK DITEMUKAN'
											: ($was_checked ? 'TIDAK MASUK' : 'TIDAK TERKONFIRMASI'))),
									'keterangan' => $is_purchase_service
										? 'Record pembelian jasa tidak diproses ke persediaan barang.'
										: ($is_sales_service
											? 'Record penjualan jasa tidak diproses ke persediaan barang.'
											: ($invalid_target === 'CHECK_FAILED'
												? 'Verifikasi ID persediaan gagal: ' . $audit_error
												: ($invalid_target === 'MISSING'
												? 'ID persediaan hasil proses tidak ditemukan pada tabel persediaan bulan target.'
												: ($was_checked
													? 'Record sudah diperiksa saat Generate tetapi tidak dikonfirmasi masuk ke persediaan.'
													: 'Record sumber ditemukan pada periode ini tetapi tidak tercatat pada batch Generate.')))),
								);
								$existing_source_info[$source_name . '|' . $source_id] = true;
							}
						}
					}
				}

				if ($audit_error !== '') {
					$source_audit_ok = false;
					log_message('error', 'Audit sumber Generate Persediaan gagal untuk ' . $source_table . ' bulan ' . $bulan . ': ' . $audit_error);
					$result['generation_info_rows'][] = array(
						'sumber' => $source_table,
						'id_sumber' => '',
						'tanggal' => $bulan,
						'nama_barang' => '',
						'satuan' => '',
						'hpp' => 0,
						'jumlah' => 0,
						'status' => 'GAGAL AUDIT',
						'keterangan' => $audit_error,
					);
				}
				$source_complete = $audit_error === ''
					&& count($checked_ids) === count($source_ids)
					&& count($included_ids) === count($source_ids);
				if (!$source_complete) {
					$source_audit_ok = false;
				}
				$source_audit[] = array(
					'sumber' => $source_table,
					'total_sumber' => count($source_ids),
					'terperiksa' => count($checked_ids),
					'masuk_persediaan' => count($included_ids),
					'belum_masuk' => count($not_included_ids),
					'tidak_tercatat_batch' => count($missing_from_batches),
					'status' => $source_complete ? 'LENGKAP' : ($audit_error !== '' ? 'GAGAL AUDIT' : 'PERLU PEMERIKSAAN'),
					'keterangan' => $audit_error,
				);
			}
			$source_audit_sync_ok = !empty($persediaan_sync['ok']) && !empty($persediaan_sync['done']);
			$source_audit_message = $source_audit_sync_ok
				? ''
				: ('Sinkronisasi persediaan belum selesai: '
					. (isset($persediaan_sync['message']) ? (string) $persediaan_sync['message'] : 'status proses tidak tersedia.'));
			if (!$source_audit_sync_ok) {
				$source_audit_ok = false;
			}
			$result['source_audit'] = $source_audit;
			$result['source_audit_ok'] = $source_audit_ok;
			$result['source_audit_message'] = $source_audit_message;

			$jasa_rekap = $this->generate_jasa_rekap_bulanan($bulan);
			$result = array_merge($result, $jasa_rekap);
			$result['bulan_target_label'] = date('m/Y', strtotime($bulan . '-01'));
			$result['bulan_sumber_label'] = date('m/Y', strtotime($result['bulan_sumber'] . '-01'));
			$result['persediaan_sync'] = $persediaan_sync;
			$result['persediaan_sync_ok'] = !empty($persediaan_sync['ok']) && !empty($persediaan_sync['done']);
			$result['persediaan_sync_message'] = isset($persediaan_sync['message']) ? $persediaan_sync['message'] : '';
			$result['html'] = $this->load->view(
				'anekadharma/persediaan/_generate_stock_bulanan_result',
				$result,
				true
			);
			$tracking_report = persediaan_generate_tracking_report_load($this, $bulan);
			$result['html'] .= $this->load->view('anekadharma/persediaan/_generate_tracking_summary', array(
				'tracking_report' => $tracking_report,
				'tracking_month_label' => date('m/Y', strtotime($bulan . '-01')),
			), true);
			$this->db->db_debug = $db_debug;
			$emit(array(
				'type' => 'result',
				'ok' => true,
				'html' => $result['html'],
				'bulan_target' => $bulan,
				'count_copied' => $result['count_copied'],
				'count_deleted' => $result['count_deleted'],
				'count_purchases' => $result['count_purchases'],
				'count_purchase_updated' => $result['count_purchase_updated'],
				'count_purchase_inserted' => $result['count_purchase_inserted'],
				'persediaan_sync_ok' => $result['persediaan_sync_ok'],
				'persediaan_sync_message' => $result['persediaan_sync_message'],
				'count_bahan_proses' => count($rows_bahan_proses),
				'count_bahan_tidak_terproses' => count($rows_bahan_tidak_terproses),
			));
		} catch (Throwable $e) {
			$this->db->db_debug = $db_debug;
			$emit(array(
				'type' => 'result',
				'ok' => false,
				'message' => 'Generate stok bulanan gagal: ' . $e->getMessage(),
			));
		}
	}

	/**
	 * AJAX: analisa sebelum generate (duplikat uuid_barang, estimasi insert/update).
	 */
	public function ajax_analisa_generate_persediaan_bulan()
	{
		$this->output->set_content_type('application/json');

		if (!$this->persediaan_user_can_generate()) {
			echo json_encode(array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Analisa generate'),
			));
			return;
		}

		$bulan_target = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan_target)) {
			echo json_encode(array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$ctx = $this->get_generate_persediaan_context($bulan_target);
		if (!$ctx['ok']) {
			echo json_encode(array('ok' => false, 'message' => $ctx['message']));
			return;
		}

		$analisa = $this->analisa_generate_persediaan_bulan($ctx);
		$analisa['ok'] = true;
		$analisa['bulan_target'] = $ctx['bulan_target'];
		$analisa['bulan_sumber'] = date('Y-m', strtotime($ctx['tanggal_beli_sumber']));
		$analisa['tanggal_beli_target'] = $ctx['tanggal_beli_target'];
		$analisa['tanggal_beli_sumber'] = $ctx['tanggal_beli_sumber'];
		$analisa['bulan_target_label'] = date('m/Y', strtotime($ctx['tanggal_beli_target']));
		$analisa['bulan_sumber_label'] = date('m/Y', strtotime($ctx['tanggal_beli_sumber']));
		$analisa['url_generate'] = site_url('Persediaan/GENERATE_PERSEDIAN_BULAN/' . $ctx['bulan_target']);

		echo json_encode($analisa);
	}

	/**
	 * Simulasi & statistik duplikat uuid_barang sebelum generate.
	 */
	private function analisa_generate_persediaan_bulan($ctx)
	{
		$this->load->helper('pembelian_persediaan');
		$tanggal_beli_target = $ctx['tanggal_beli_target'];
		$tanggal_beli_sumber = $ctx['tanggal_beli_sumber'];

		$total_sumber = (int) $ctx['total_sumber'];
		$total_target = $this->persediaan_count_barang_by_tanggal_beli($tanggal_beli_target);

		$row_dup_uuid = $this->db->query(
			"SELECT TRIM(COALESCE(p.`uuid_barang`, '')) AS uuid_barang,
				COUNT(*) AS jumlah
			FROM `persediaan` AS p
			WHERE p.`tanggal_beli` = ?"
				. persediaan_generate_sql_filter_barang($this, 'p') . "
			AND TRIM(COALESCE(p.`uuid_barang`, '')) <> ''
			GROUP BY TRIM(COALESCE(p.`uuid_barang`, ''))
			HAVING COUNT(*) > 1
			ORDER BY jumlah DESC, uuid_barang ASC",
			array($tanggal_beli_sumber)
		)->result();

		$grup_duplikat_uuid_barang = count($row_dup_uuid);
		$baris_duplikat_uuid_barang = 0;
		$daftar_duplikat = array();
		foreach ($row_dup_uuid as $d) {
			$extra = (int) $d->jumlah - 1;
			$baris_duplikat_uuid_barang += $extra;
			if (count($daftar_duplikat) < 15) {
				$daftar_duplikat[] = array(
					'uuid_barang' => $d->uuid_barang,
					'jumlah' => (int) $d->jumlah,
					'baris_tambahan' => $extra,
				);
			}
		}

		$row_dup_uuid_target = $this->db->query(
			"SELECT TRIM(COALESCE(p.`uuid_barang`, '')) AS uuid_barang,
				COUNT(*) AS jumlah
			FROM `persediaan` AS p
			WHERE p.`tanggal_beli` = ?"
				. persediaan_generate_sql_filter_barang($this, 'p') . "
			AND TRIM(COALESCE(p.`uuid_barang`, '')) <> ''
			GROUP BY TRIM(COALESCE(p.`uuid_barang`, ''))
			HAVING COUNT(*) > 1
			ORDER BY jumlah DESC",
			array($tanggal_beli_target)
		)->result();

		$grup_duplikat_uuid_target = count($row_dup_uuid_target);
		$baris_duplikat_uuid_target = 0;
		foreach ($row_dup_uuid_target as $d) {
			$baris_duplikat_uuid_target += ((int) $d->jumlah - 1);
		}

		$rows_sumber = $this->db->query(
			"SELECT * FROM `persediaan` AS p WHERE p.`tanggal_beli`=?"
				. persediaan_generate_sql_filter_barang($this, 'p') . " ORDER BY p.`id` ASC",
			array($tanggal_beli_sumber)
		)->result();

		$estimasi_kosong_uuid = 0;
		foreach ($rows_sumber as $row) {
			if (trim((string) $row->uuid_barang) === '') {
				$estimasi_kosong_uuid++;
			}
		}

		$estimasi_insert = $total_sumber;
		$estimasi_update = 0;

		$penjelasan = 'Semua ' . $total_sumber . ' record bulan sumber (total_10 &gt;= 1) akan di-<strong>INSERT/UPDATE</strong> ke bulan target. '
			. 'Baris dengan total_10 &lt; 1, kosong, atau "-" tidak disalin. Baris target sa=0 &amp; beli=0 &amp; total_10=0 dihapus. '
			. 'Disalin: <strong>uuid_barang, namabarang, satuan, hpp</strong>; '
			. '<strong>sa</strong> dan <strong>total_10</strong> = saldo akhir bulan sumber (nilai field total_10). '
			. '<strong>beli</strong> dan <strong>penjualan</strong> = 0 (diisi lewat proses pembelian/penjualan).';
		if ($total_target > 0) {
			$penjelasan .= ' Saat ini bulan target sudah ada <strong>' . $total_target . ' record</strong> — akan diganti saat generate.';
		}

		$analisa_uuid_kosong = $this->analisa_uuid_barang_kosong_generate($ctx);
		if ($analisa_uuid_kosong['total_kosong_sumber'] > 0) {
			$penjelasan .= ' <strong>' . $analisa_uuid_kosong['total_kosong_sumber']
				. ' record</strong> tanpa <code>uuid_barang</code> di bulan sumber akan diberi <strong>uuid baru unik</strong> '
				. '(berbeda tiap baris) otomatis sebelum disalin ke bulan target.';
		}

		return array(
			'total_sumber' => $total_sumber,
			'total_target' => $total_target,
			'estimasi_insert' => $estimasi_insert,
			'estimasi_update' => $estimasi_update,
			'estimasi_duplikat_sumber' => 0,
			'estimasi_kosong_uuid_barang' => $estimasi_kosong_uuid,
			'estimasi_tidak_insert_baru' => 0,
			'selisih_sumber_minus_insert' => 0,
			'estimasi_total_target_setelah' => $total_sumber,
			'akan_reset_bulan_target' => true,
			'grup_duplikat_uuid_barang_sumber' => $grup_duplikat_uuid_barang,
			'baris_duplikat_uuid_barang_sumber' => $baris_duplikat_uuid_barang,
			'grup_duplikat_uuid_barang_target' => $grup_duplikat_uuid_target,
			'baris_duplikat_uuid_barang_target' => $baris_duplikat_uuid_target,
			'daftar_duplikat_uuid_barang' => $daftar_duplikat,
			'uuid_barang_kosong' => $analisa_uuid_kosong,
			'penjelasan' => $penjelasan,
			'perlu_konfirmasi' => (
				$grup_duplikat_uuid_barang > 0
				|| $total_target > 0
				|| $analisa_uuid_kosong['total_kosong_sumber'] > 0
			),
		);
	}

	/**
	 * AJAX: tambah record persediaan manual (nama, satuan, hpp) untuk bulan terpilih.
	 */
	public function ajax_tambah_persediaan()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=UTF-8');

		$this->load->helper('pembelian_persediaan');

		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = trim((string) $this->input->get('bulan_persediaan', TRUE));
		}
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			echo json_encode(array(
				'ok' => false,
				'success' => false,
				'message' => 'Format bulan tidak valid. Pilih bulan di filter Data Persediaan.',
			));
			return;
		}

		$namabarang = pembelian_normalize_nama_barang($this->input->post('namabarang', TRUE));
		$satuan = trim((string) $this->input->post('satuan', TRUE));
		$hpp_raw = trim((string) $this->input->post('harga_satuan', TRUE));
		$hpp = preg_replace('/[^0-9]/', '', str_replace('.', '', $hpp_raw));
		if ($hpp === '') {
			$hpp = '0';
		}

		if ($namabarang === '') {
			echo json_encode(array(
				'ok' => false,
				'success' => false,
				'message' => 'Nama barang / jasa wajib diisi.',
			));
			return;
		}

		if ($satuan === '') {
			echo json_encode(array(
				'ok' => false,
				'success' => false,
				'message' => 'Satuan wajib diisi.',
			));
			return;
		}

		$tanggal_beli = $this->get_tanggal_rekap_dari_bulan($bulan);
		$bulan_label = date('m/Y', strtotime($tanggal_beli));
		$tanggal_po_cek = date('j-n-Y', strtotime($tanggal_beli));

		$existing = pembelian_find_barang_by_nama($this, $namabarang, $tanggal_po_cek);
		if ($existing) {
			echo json_encode(array(
				'ok' => false,
				'success' => false,
				'duplicate' => true,
				'message' => 'Nama barang / jasa sudah ada di persediaan bulan ' . $bulan_label . '.',
			));
			return;
		}

		$uuid_barang_baru = str_replace('-', '', $this->db->query("SELECT REPLACE(UUID(),'-','') AS u")->row()->u);

		$data_persediaan = array(
			'tanggal' => date('Y-m-d H:i:s'),
			'tanggal_beli' => $tanggal_beli,
			'uuid_barang' => $uuid_barang_baru,
			'kode' => '',
			'namabarang' => $namabarang,
			'satuan' => $satuan,
			'hpp' => $hpp,
			'sa' => 0,
			'beli' => 0,
			'total_10' => 0,
			'nilai_persediaan' => 0,
		);

		$id_persediaan = $this->Persediaan_model->insert_produk_baru($data_persediaan);

		if (!$id_persediaan) {
			echo json_encode(array(
				'ok' => false,
				'success' => false,
				'message' => 'Gagal menyimpan data persediaan.',
			));
			return;
		}

		echo json_encode(array(
			'ok' => true,
			'success' => true,
			'message' => 'Persediaan berhasil ditambahkan untuk bulan ' . $bulan_label
				. ' (tanggal beli: ' . $tanggal_beli . ').',
			'id' => (int) $id_persediaan,
			'bulan' => $bulan,
			'tanggal_beli' => $tanggal_beli,
		));
	}

	/**
	 * AJAX: ambil satu record persediaan jasa untuk form ubah.
	 */
	public function ajax_get_persediaan_jasa()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=UTF-8');
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		$id = (int) $this->input->post('id', TRUE);
		if ($id <= 0) {
			$id = (int) $this->input->get('id', TRUE);
		}
		if ($id <= 0) {
			echo json_encode(array('ok' => false, 'message' => 'ID persediaan tidak valid.'));
			return;
		}

		$row = $this->Persediaan_model->get_by_id($id);
		if (!$row) {
			echo json_encode(array('ok' => false, 'message' => 'Data persediaan tidak ditemukan.'));
			return;
		}

		if (!persediaan_row_is_kategori_jasa($row)) {
			echo json_encode(array('ok' => false, 'message' => 'Record bukan kategori jasa.'));
			return;
		}

		echo json_encode(array(
			'ok' => true,
			'data' => array(
				'id' => (int) $row->id,
				'namabarang' => isset($row->namabarang) ? $row->namabarang : '',
				'satuan' => isset($row->satuan) ? $row->satuan : '',
				'hpp' => isset($row->hpp) ? $row->hpp : '',
				'sa' => isset($row->sa) ? $row->sa : '',
				'spop' => isset($row->spop) ? $row->spop : '',
				'beli' => isset($row->beli) ? $row->beli : '',
				'tuj' => isset($row->tuj) ? $row->tuj : '',
				'total_10' => isset($row->total_10) ? $row->total_10 : '',
				'nilai_persediaan' => isset($row->nilai_persediaan) ? $row->nilai_persediaan : '',
				'tanggal_beli' => isset($row->tanggal_beli) ? $row->tanggal_beli : '',
			),
		));
	}

	/**
	 * AJAX: ubah record persediaan jasa (field terbatas).
	 */
	public function ajax_update_persediaan_jasa()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=UTF-8');
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		$id = (int) $this->input->post('id', TRUE);
		if ($id <= 0) {
			echo json_encode(array('ok' => false, 'message' => 'ID persediaan tidak valid.'));
			return;
		}

		$row = $this->Persediaan_model->get_by_id($id);
		if (!$row) {
			echo json_encode(array('ok' => false, 'message' => 'Data persediaan tidak ditemukan.'));
			return;
		}

		if (!persediaan_row_is_kategori_jasa($row)) {
			echo json_encode(array('ok' => false, 'message' => 'Record bukan kategori jasa.'));
			return;
		}

		$namabarang = pembelian_normalize_nama_barang($this->input->post('namabarang', TRUE));
		$satuan = trim((string) $this->input->post('satuan', TRUE));
		if ($namabarang === '') {
			echo json_encode(array('ok' => false, 'message' => 'Nama jasa wajib diisi.'));
			return;
		}
		if ($satuan === '') {
			echo json_encode(array('ok' => false, 'message' => 'Satuan wajib diisi.'));
			return;
		}

		$fields_num = array('hpp', 'sa', 'beli', 'tuj', 'total_10', 'nilai_persediaan');
		$update = array(
			'namabarang' => $namabarang,
			'satuan' => $satuan,
			'spop' => trim((string) $this->input->post('spop', TRUE)),
		);

		foreach ($fields_num as $field) {
			$raw = trim((string) $this->input->post($field, TRUE));
			if ($raw === '' || $raw === '-') {
				$update[$field] = '0';
				continue;
			}
			if (in_array($field, array('hpp', 'nilai_persediaan'), true)) {
				$clean = preg_replace('/[^0-9]/', '', str_replace('.', '', $raw));
				$update[$field] = $clean !== '' ? $clean : '0';
			} else {
				$val = (int) floor(persediaan_parse_angka($raw));
				$update[$field] = (string) max(0, $val);
			}
		}

		if ($this->db->field_exists('kategori', 'persediaan')) {
			$update['kategori'] = 'jasa';
		}

		$this->db->where('id', $id);
		if (!$this->db->update('persediaan', $update)) {
			echo json_encode(array('ok' => false, 'message' => 'Gagal mengubah data persediaan.'));
			return;
		}

		echo json_encode(array(
			'ok' => true,
			'success' => true,
			'message' => 'Data jasa berhasil diubah.',
			'id' => $id,
			'namabarang' => $namabarang,
		));
	}

	/**
	 * AJAX: hapus record persediaan jasa.
	 */
	public function ajax_hapus_persediaan_jasa()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=UTF-8');
		$this->load->helper('pembelian_persediaan');

		$id = (int) $this->input->post('id', TRUE);
		if ($id <= 0) {
			echo json_encode(array('ok' => false, 'message' => 'ID persediaan tidak valid.'));
			return;
		}

		$row = $this->Persediaan_model->get_by_id($id);
		if (!$row) {
			echo json_encode(array('ok' => false, 'message' => 'Data persediaan tidak ditemukan.'));
			return;
		}

		if (!persediaan_row_is_kategori_jasa($row)) {
			echo json_encode(array('ok' => false, 'message' => 'Record bukan kategori jasa.'));
			return;
		}

		if (!$this->Persediaan_model->delete($id)) {
			echo json_encode(array('ok' => false, 'message' => 'Gagal menghapus data persediaan.'));
			return;
		}

		echo json_encode(array(
			'ok' => true,
			'success' => true,
			'message' => 'Data jasa berhasil dihapus.',
			'id' => $id,
		));
	}

	/**
	 * AJAX: arsipkan record persediaan (tab Verifikasi) ke persediaan_hapus.
	 */
	public function ajax_hapus_persediaan_verifikasi()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=UTF-8');
		if (!$this->persediaan_user_can_generate()) {
			$this->output->set_status_header(403);
			echo json_encode(array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Verifikasi Data'),
			));
			return;
		}
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		$id = (int) $this->input->post('id', TRUE);
		if ($id <= 0) {
			echo json_encode(array('ok' => false, 'message' => 'ID persediaan tidak valid.'));
			return;
		}

		$alasan = trim((string) $this->input->post('alasan', TRUE));
		if ($alasan === '') {
			$alasan = 'Hapus dari tab Verifikasi Data — tanpa sumber stok (SA=0, Beli=0)';
		}

		$row = $this->Persediaan_model->get_by_id($id);
		if (!$row) {
			echo json_encode(array('ok' => false, 'message' => 'Data persediaan tidak ditemukan.'));
			return;
		}

		$result = persediaan_hapus_move_by_id($this, $id, $alasan, $this->persediaan_current_user_email());
		echo json_encode($result);
	}

	private function get_rekap_total_steps()
	{
		return 7 + count($this->get_rekap_breakdown_config());
	}

	private function parse_bulan_rekap_input()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = trim((string) $this->input->get('bulan_persediaan', TRUE));
		}
		if ($bulan === '') {
			$bulan = date('Y-m');
		}
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			return array('ok' => false, 'message' => 'Format bulan tidak valid.');
		}
		return array('ok' => true, 'bulan' => $bulan);
	}

	/**
	 * AJAX: muat data rekap (tanpa rekalkulasi).
	 */
	public function ajax_rekap_bulan()
	{
		$this->load->helper(array('persediaan_display', 'pembelian_persediaan'));
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				persediaan_ajax_json_output($this, $parsed);
				return;
			}

			$bulan = $parsed['bulan'];
			$hasil_rekap = persediaan_rekap_run_silent_db($this, function () use ($bulan) {
				return $this->get_persediaan_rekap_rows($bulan);
			});

			persediaan_ajax_json_output($this, array(
				'ok' => true,
				'bulan' => $bulan,
				'tanggal_rekap' => $this->get_tanggal_rekap_dari_bulan($bulan),
				'items' => $hasil_rekap['items'],
				'total_detail' => $hasil_rekap['total_detail'],
				'total_detail_tampil' => $hasil_rekap['total_detail_tampil'],
			));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat rekap: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat rekap: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX: baca rekap penjualan barang per unit yang disimpan saat Generate.
	 */
	public function ajax_rekap_penjualan_per_unit()
	{
		$this->load->helper(array('persediaan_display', 'pembelian_persediaan'));
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				persediaan_ajax_json_output($this, $parsed);
				return;
			}

			$bulan = $parsed['bulan'];
			if (!$this->db->table_exists('tbl_penjualan_per_unit')) {
				persediaan_ajax_json_output($this, array(
					'ok' => true,
					'bulan' => $bulan,
					'rows' => array(),
					'grand_total' => 0,
					'grand_total_tampil' => '0,00',
					'message' => 'Belum ada rekap penjualan per unit. Jalankan Generate Persediaan terlebih dahulu.',
				));
				return;
			}

			$rows = $this->db
				->select('unit, kolom_persediaan, total_penjualan')
				->where('bulan', $bulan)
				->order_by('unit', 'ASC')
				->get('tbl_penjualan_per_unit')
				->result();
			$items = array();
			$grand_total = 0.0;
			foreach ($rows as $row) {
				$total = (float) $row->total_penjualan;
				$grand_total += $total;
				$items[] = array(
					'unit' => $row->unit,
					'kolom_persediaan' => $row->kolom_persediaan,
					'total_penjualan' => $total,
					'total_penjualan_tampil' => number_format($total, 2, ',', '.'),
				);
			}

			persediaan_ajax_json_output($this, array(
				'ok' => true,
				'bulan' => $bulan,
				'rows' => $items,
				'grand_total' => round($grand_total, 2),
				'grand_total_tampil' => number_format($grand_total, 2, ',', '.'),
			));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat rekap penjualan per unit: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat rekap penjualan per unit: ' . $e->getMessage()));
		}
	}

	public function ajax_rekap_bulan_serverside()
	{
		$this->load->helper(array('persediaan_display', 'pembelian_persediaan'));
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				$this->datatables_json_output(array(
					'draw' => 0,
					'recordsTotal' => 0,
					'recordsFiltered' => 0,
					'data' => array(),
					'ok' => false,
					'message' => isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.',
				));
				return;
			}

			$bulan = $parsed['bulan'];
			$hasil_rekap = persediaan_rekap_run_silent_db($this, function () use ($bulan) {
				return $this->get_persediaan_rekap_rows($bulan);
			});
			$rows = isset($hasil_rekap['items']) && is_array($hasil_rekap['items']) ? $hasil_rekap['items'] : array();
			$request = $this->get_datatables_request(0);
			$filtered = $this->datatables_slice_rows(
				$rows,
				array('nomor', 'deskripsi', 'nominal_tampil'),
				array(
					0 => array('field' => 'nomor', 'numeric' => true),
					1 => array('field' => 'deskripsi', 'numeric' => false),
					2 => array('field' => 'nominal', 'numeric' => true),
				),
				$request
			);

			$this->datatables_json_output(array(
				'draw' => $request['draw'],
				'recordsTotal' => $filtered['recordsTotal'],
				'recordsFiltered' => $filtered['recordsFiltered'],
				'data' => array_values($filtered['rows']),
				'ok' => true,
				'bulan' => $bulan,
				'tanggal_rekap' => $this->get_tanggal_rekap_dari_bulan($bulan),
				'total_detail' => isset($hasil_rekap['total_detail']) ? $hasil_rekap['total_detail'] : 0,
				'total_detail_tampil' => isset($hasil_rekap['total_detail_tampil']) ? $hasil_rekap['total_detail_tampil'] : '0',
			));
		} catch (Exception $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat rekap: ' . $e->getMessage()));
		} catch (Throwable $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat rekap: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX: satu langkah rekalkulasi rekap (step 1–21) untuk progress bar.
	 */
	public function ajax_rekap_sync_step()
	{
		$this->load->helper(array('persediaan_display', 'pembelian_persediaan'));
		$step_post = (int) $this->input->post('step', TRUE);
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				persediaan_ajax_json_output($this, $parsed);
				return;
			}

			$total_steps = $this->get_rekap_total_steps();
			if ($step_post < 1 || $step_post > $total_steps) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Langkah rekalkulasi tidak valid.'));
				return;
			}

			$hasil = persediaan_rekap_run_silent_db($this, function () use ($parsed, $step_post) {
				return $this->sync_persediaan_rekap_step($parsed['bulan'], $step_post);
			});
			persediaan_ajax_json_output($this, $hasil);
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Rekalkulasi rekap gagal: ' . $e->getMessage(),
				'step' => $step_post,
			));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Rekalkulasi rekap gagal: ' . $e->getMessage(),
				'step' => $step_post,
			));
		}
	}

	/**
	 * Parse bulan → tanggal awal & akhir bulan untuk filter detail.
	 */
	private function get_bulan_date_range($bulan)
	{
		$tgl_awal = $bulan . '-01';
		$ts = strtotime($tgl_awal);
		if ($ts === false) {
			$tgl_awal = date('Y-m-01');
			$ts = strtotime($tgl_awal);
		}
		$tgl_akhir = date('Y-m-t', $ts);
		$tgl_awal_next = date('Y-m-01', strtotime('+1 month', $ts));
		return array('awal' => $tgl_awal, 'akhir' => $tgl_akhir, 'awal_next' => $tgl_awal_next);
	}

	private function get_persediaan_uuid_lookup_by_bulan($bulan)
	{
		$lookup = array();
		if (!$this->db->table_exists('persediaan') || !$this->db->field_exists('uuid_persediaan', 'persediaan')) {
			return $lookup;
		}

		$rows = $this->db->query(
			"SELECT TRIM(COALESCE(`uuid_persediaan`, '')) AS `uuid_persediaan`
			 FROM `persediaan`
			 WHERE LEFT(COALESCE(`tanggal_beli`, ''), 7) = ?
			   AND TRIM(COALESCE(`uuid_persediaan`, '')) <> ''",
			array($bulan)
		)->result_array();

		foreach ($rows as $row) {
			$uuid = strtolower(trim((string) (isset($row['uuid_persediaan']) ? $row['uuid_persediaan'] : '')));
			if ($uuid !== '') {
				$lookup[$uuid] = true;
			}
		}

		return $lookup;
	}

	private function get_datatables_request($default_order_col = 0)
	{
		$draw = (int) $this->input->post('draw', TRUE);
		$start = max(0, (int) $this->input->post('start', TRUE));
		$length = (int) $this->input->post('length', TRUE);
		if ($length < 0) {
			$length = 0;
		}
		$search = $this->input->post('search', TRUE);
		$search_value = '';
		if (is_array($search) && isset($search['value'])) {
			$search_value = trim((string) $search['value']);
		} else {
			$search_value = trim((string) $search);
		}
		$order = $this->input->post('order', TRUE);
		$order_col = $default_order_col;
		$order_dir = 'asc';
		if (is_array($order) && isset($order[0])) {
			$order0 = $order[0];
			if (isset($order0['column'])) {
				$order_col = (int) $order0['column'];
			}
			if (isset($order0['dir']) && strtolower((string) $order0['dir']) === 'desc') {
				$order_dir = 'desc';
			}
		}
		return array(
			'draw' => $draw,
			'start' => $start,
			'length' => $length,
			'search' => $search_value,
			'order_col' => $order_col,
			'order_dir' => $order_dir,
		);
	}

	private function datatables_row_matches_search($row, $search, $fields)
	{
		if ($search === '') {
			return true;
		}
		$haystack = array();
		foreach ($fields as $field) {
			if (is_array($field)) {
				$field_name = isset($field['field']) ? $field['field'] : '';
			} else {
				$field_name = (string) $field;
			}
			if ($field_name === '') {
				continue;
			}
			$value = isset($row[$field_name]) ? $row[$field_name] : '';
			$haystack[] = strtolower((string) $value);
		}
		return strpos(implode(' ', $haystack), strtolower($search)) !== false;
	}

	private function datatables_sort_rows(array $rows, $order_map, $order_col, $order_dir)
	{
		if (!isset($order_map[$order_col])) {
			$order_col = 0;
		}
		$sort_cfg = $order_map[$order_col];
		usort($rows, function ($a, $b) use ($sort_cfg, $order_dir) {
			$field = isset($sort_cfg['field']) ? $sort_cfg['field'] : '';
			$numeric = !empty($sort_cfg['numeric']);
			$va = isset($a[$field]) ? $a[$field] : '';
			$vb = isset($b[$field]) ? $b[$field] : '';
			if ($numeric) {
				$va = (float) $va;
				$vb = (float) $vb;
			} else {
				$va = strtolower((string) $va);
				$vb = strtolower((string) $vb);
			}
			if ($va == $vb) {
				return 0;
			}
			$result = ($va < $vb) ? -1 : 1;
			return ($order_dir === 'desc') ? -$result : $result;
		});
		return $rows;
	}

	private function datatables_slice_rows(array $rows, array $search_fields, array $order_map, array $request)
	{
		$records_total = count($rows);
		$filtered = array();
		foreach ($rows as $row) {
			if ($this->datatables_row_matches_search($row, $request['search'], $search_fields)) {
				$filtered[] = $row;
			}
		}
		$records_filtered = count($filtered);
		$filtered = $this->datatables_sort_rows($filtered, $order_map, $request['order_col'], $request['order_dir']);
		if ($request['length'] > 0) {
			$filtered = array_slice($filtered, $request['start'], $request['length']);
		}
		return array(
			'recordsTotal' => $records_total,
			'recordsFiltered' => $records_filtered,
			'rows' => $filtered,
		);
	}

	private function datatables_json_output(array $payload)
	{
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($payload);
		exit();
	}

	/**
	 * AJAX: detail produksi (sys_unit_produk) untuk bulan terpilih.
	 */
	public function ajax_rekap_detail_produksi()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				persediaan_ajax_json_output($this, $parsed);
				return;
			}
			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);

			if (!$this->db->table_exists('sys_unit_produk')) {
				persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => array(), 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$has_uuid_persediaan = $this->db->field_exists('uuid_persediaan', 'sys_unit_produk');
			$persediaan_uuid_lookup = $this->get_persediaan_uuid_lookup_by_bulan($bulan);
			$select_uuid = $has_uuid_persediaan ? ', `uuid_persediaan`' : '';

			$rows = $this->db->query(
				"SELECT `tgl_transaksi`, `kode_unit`, `nama_unit`, `nama_barang`, `jumlah_produksi`, `satuan`, `harga_satuan`" . $select_uuid . "
				 FROM `sys_unit_produk`
				 WHERE `tgl_transaksi` >= ? AND `tgl_transaksi` < ?
				 ORDER BY `tgl_transaksi` ASC, `nama_unit` ASC, `nama_barang` ASC",
				array($range['awal'], $range['awal_next'])
			)->result();

			$out = array();
			$no = 1;
			$grand_total = 0;
			foreach ($rows as $r) {
				$qty   = persediaan_parse_angka(isset($r->jumlah_produksi) ? $r->jumlah_produksi : 0);
				$harga = persediaan_parse_angka(isset($r->harga_satuan) ? $r->harga_satuan : 0);
				$total = $qty * $harga;
				$grand_total += $total;
				$uuid_persediaan = $has_uuid_persediaan ? trim((string) (isset($r->uuid_persediaan) ? $r->uuid_persediaan : '')) : '';
				$uuid_key = strtolower($uuid_persediaan);
				$sudah_tersimpan = ($uuid_key !== '' && isset($persediaan_uuid_lookup[$uuid_key]));
				$status_html = $sudah_tersimpan
					? '<span class="badge badge-success">Sudah tersimpan</span>'
					: '<button type="button" class="btn btn-warning btn-xs btn-belum-tersimpan-persediaan" data-uuid-persediaan="' . htmlspecialchars($uuid_persediaan, ENT_QUOTES, 'UTF-8') . '">Belum tersimpan di data persediaan</button>';
				$out[] = array(
					'no' => $no++,
					'tgl' => isset($r->tgl_transaksi) ? $r->tgl_transaksi : '',
					'status_persediaan' => $sudah_tersimpan ? 'Sudah tersimpan' : 'Belum tersimpan di data persediaan',
					'status_persediaan_html' => $status_html,
					'uuid_persediaan' => $uuid_persediaan,
					'kode_unit' => isset($r->kode_unit) ? $r->kode_unit : '',
					'nama_unit' => isset($r->nama_unit) ? $r->nama_unit : '',
					'nama_barang' => isset($r->nama_barang) ? $r->nama_barang : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($r->satuan) ? $r->satuan : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
				);
			}
			persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => $out, 'grand_total' => $grand_total, 'grand_total_tampil' => number_format($grand_total, 0, ',', '.')));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail produksi: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail produksi: ' . $e->getMessage()));
		}
	}

	public function ajax_rekap_detail_produksi_serverside()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				$this->datatables_json_output(array(
					'draw' => 0,
					'recordsTotal' => 0,
					'recordsFiltered' => 0,
					'data' => array(),
					'ok' => false,
					'message' => isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.',
				));
				return;
			}

			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);
			if (!$this->db->table_exists('sys_unit_produk')) {
				$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => true, 'bulan' => $bulan, 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$has_uuid_persediaan = $this->db->field_exists('uuid_persediaan', 'sys_unit_produk');
			$persediaan_uuid_lookup = $this->get_persediaan_uuid_lookup_by_bulan($bulan);
			$select_uuid = $has_uuid_persediaan ? ', `uuid_persediaan`' : '';

			$rows = $this->db->query(
				"SELECT `tgl_transaksi`, `kode_unit`, `nama_unit`, `nama_barang`, `jumlah_produksi`, `satuan`, `harga_satuan`" . $select_uuid . "
				 FROM `sys_unit_produk`
				 WHERE `tgl_transaksi` >= ? AND `tgl_transaksi` < ?
				 ORDER BY `tgl_transaksi` ASC, `nama_unit` ASC, `nama_barang` ASC",
				array($range['awal'], $range['awal_next'])
			)->result_array();

			$mapped = array();
			$grand_total = 0;
			foreach ($rows as $idx => $row) {
				$qty = persediaan_parse_angka(isset($row['jumlah_produksi']) ? $row['jumlah_produksi'] : 0);
				$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
				$total = $qty * $harga;
				$uuid_persediaan = $has_uuid_persediaan ? trim((string) (isset($row['uuid_persediaan']) ? $row['uuid_persediaan'] : '')) : '';
				$uuid_key = strtolower($uuid_persediaan);
				$sudah_tersimpan = ($uuid_key !== '' && isset($persediaan_uuid_lookup[$uuid_key]));
				$status_html = $sudah_tersimpan
					? '<span class="badge badge-success">Sudah tersimpan</span>'
					: '<button type="button" class="btn btn-warning btn-xs btn-belum-tersimpan-persediaan" data-uuid-persediaan="' . htmlspecialchars($uuid_persediaan, ENT_QUOTES, 'UTF-8') . '">Belum tersimpan di data persediaan</button>';
				$grand_total += $total;
				$mapped[] = array(
					'no' => $idx + 1,
					'status_persediaan' => $sudah_tersimpan ? 'Sudah tersimpan' : 'Belum tersimpan di data persediaan',
					'status_persediaan_html' => $status_html,
					'uuid_persediaan' => $uuid_persediaan,
					'tgl' => isset($row['tgl_transaksi']) ? $row['tgl_transaksi'] : '',
					'kode_unit' => isset($row['kode_unit']) ? $row['kode_unit'] : '',
					'nama_unit' => isset($row['nama_unit']) ? $row['nama_unit'] : '',
					'nama_barang' => isset($row['nama_barang']) ? $row['nama_barang'] : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($row['satuan']) ? $row['satuan'] : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
				);
			}

			$request = $this->get_datatables_request(1);
			$filtered = $this->datatables_slice_rows(
				$mapped,
				array('status_persediaan', 'tgl', 'nama_unit', 'nama_barang', 'jumlah_tampil', 'satuan', 'harga_satuan_tampil', 'total_tampil'),
				array(
					0 => array('field' => 'no', 'numeric' => true),
					1 => array('field' => 'status_persediaan', 'numeric' => false),
					2 => array('field' => 'tgl', 'numeric' => false),
					3 => array('field' => 'nama_unit', 'numeric' => false),
					4 => array('field' => 'nama_barang', 'numeric' => false),
					5 => array('field' => 'jumlah', 'numeric' => true),
					6 => array('field' => 'satuan', 'numeric' => false),
					7 => array('field' => 'harga_satuan', 'numeric' => true),
					8 => array('field' => 'total', 'numeric' => true),
				),
				$request
			);

			$this->datatables_json_output(array(
				'draw' => $request['draw'],
				'recordsTotal' => $filtered['recordsTotal'],
				'recordsFiltered' => $filtered['recordsFiltered'],
				'data' => array_values($filtered['rows']),
				'ok' => true,
				'bulan' => $bulan,
				'grand_total' => $grand_total,
				'grand_total_tampil' => number_format($grand_total, 0, ',', '.'),
			));
		} catch (Exception $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail produksi: ' . $e->getMessage()));
		} catch (Throwable $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail produksi: ' . $e->getMessage()));
		}
	}

	public function excel_rekap_detail_produksi()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		$this->load->helper('persediaan_display');
		$parsed = $this->parse_bulan_rekap_input();
		if (!$parsed['ok']) {
			show_error(isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.', 400);
			return;
		}

		$bulan = $parsed['bulan'];
		$range = $this->get_bulan_date_range($bulan);
		$rows = array();
		$grand_total = 0;
		if ($this->db->table_exists('sys_unit_produk')) {
			$rows = $this->db->query(
				"SELECT `tgl_transaksi`, `kode_unit`, `nama_unit`, `nama_barang`, `jumlah_produksi`, `satuan`, `harga_satuan`
				 FROM `sys_unit_produk`
				 WHERE `tgl_transaksi` >= ? AND `tgl_transaksi` < ?
				 ORDER BY `tgl_transaksi` ASC, `nama_unit` ASC, `nama_barang` ASC",
				array($range['awal'], $range['awal_next'])
			)->result_array();
		}

		$waktu_klik = date('Y-m-d_H-i-s');
		$namaFile = 'Detail_Produksi_Persediaan_' . $bulan . '_' . $waktu_klik . '.xls';
		header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $namaFile . '"');
		header('Pragma: no-cache');
		header('Expires: 0');

		echo '<html><head><meta charset="UTF-8"><style>';
		echo 'body{font-family:Arial,sans-serif;font-size:12px;color:#222;}';
		echo 'table{border-collapse:collapse;width:100%;margin-top:10px;}';
		echo 'th,td{border:1px solid #c9d2dc;padding:6px 8px;vertical-align:top;}';
		echo 'th{background:#0d6efd;color:#fff;font-weight:bold;text-align:center;}';
		echo 'tr:nth-child(even) td{background:#f8fbff;}';
		echo '.text-right{text-align:right;}';
		echo '.title{font-size:16px;font-weight:bold;margin-bottom:4px;}';
		echo '.subtitle{color:#555;margin-bottom:8px;}';
		echo '.total-row td{font-weight:bold;background:#eef4ff;}';
		echo '</style></head><body>';
		echo '<div class="title">Detail Produksi Persediaan</div>';
		echo '<div class="subtitle">Bulan: ' . htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8') . '</div>';
		echo '<table>';
		echo '<thead><tr>';
		echo '<th>No</th><th>Tanggal</th><th>Nama Unit</th><th>Nama Barang</th><th class="text-right">Jumlah</th><th>Satuan</th><th class="text-right">Harga Satuan</th><th class="text-right">Total</th>';
		echo '</tr></thead><tbody>';
		$no = 0;
		foreach ($rows as $row) {
			$qty = persediaan_parse_angka(isset($row['jumlah_produksi']) ? $row['jumlah_produksi'] : 0);
			$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
			$total = $qty * $harga;
			$grand_total += $total;
			$no++;
			echo '<tr>';
			echo '<td>' . $no . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['tgl_transaksi']) ? $row['tgl_transaksi'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['nama_unit']) ? $row['nama_unit'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['nama_barang']) ? $row['nama_barang'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($qty, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['satuan']) ? $row['satuan'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($harga, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '</tr>';
		}
		echo '</tbody>';
		echo '<tfoot><tr class="total-row">';
		echo '<td colspan="7" class="text-right">Grand Total</td>';
		echo '<td class="text-right">' . htmlspecialchars(number_format($grand_total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
		echo '</tr></tfoot>';
		echo '</table>';
		echo '</body></html>';
		exit();
	}

	/**
	 * AJAX: detail pecah satuan (tbl_pembelian_pecah_satuan) untuk bulan terpilih.
	 */
	public function ajax_rekap_detail_pecah_satuan()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				persediaan_ajax_json_output($this, $parsed);
				return;
			}
			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);

			if (!$this->db->table_exists('tbl_pembelian_pecah_satuan')) {
				persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => array(), 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$rows = $this->db->query(
				"SELECT `tgl_po`, `spop`, `uraian`, `jumlah`, `satuan`, `harga_satuan`, `nama_barang_baru`, `satuan_barang_baru`, `harga_satuan_barang_baru`, `supplier_nama`
				 FROM `tbl_pembelian_pecah_satuan`
				 WHERE `tgl_po` BETWEEN ? AND ?
				 ORDER BY `tgl_po` ASC, `spop` ASC, `id` ASC",
				array($range['awal'], $range['akhir'])
			)->result();

			$out = array();
			$no = 1;
			$grand_total = 0;
			foreach ($rows as $r) {
				$qty   = persediaan_parse_angka(isset($r->jumlah) ? $r->jumlah : 0);
				$harga = persediaan_parse_angka(isset($r->harga_satuan) ? $r->harga_satuan : 0);
				$total = $qty * $harga;
				$grand_total += $total;
				$out[] = array(
					'no' => $no++,
					'tgl' => isset($r->tgl_po) ? $r->tgl_po : '',
					'spop' => isset($r->spop) ? $r->spop : '',
					'uraian' => isset($r->uraian) ? $r->uraian : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($r->satuan) ? $r->satuan : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
					'nama_barang_baru' => isset($r->nama_barang_baru) ? $r->nama_barang_baru : '',
					'satuan_barang_baru' => isset($r->satuan_barang_baru) ? $r->satuan_barang_baru : '',
					'harga_satuan_barang_baru' => number_format(persediaan_parse_angka(isset($r->harga_satuan_barang_baru) ? $r->harga_satuan_barang_baru : 0), 0, ',', '.'),
					'supplier_nama' => isset($r->supplier_nama) ? $r->supplier_nama : '',
				);
			}
			persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => $out, 'grand_total' => $grand_total, 'grand_total_tampil' => number_format($grand_total, 0, ',', '.')));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail pecah satuan: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail pecah satuan: ' . $e->getMessage()));
		}
	}

	public function ajax_rekap_detail_pecah_satuan_serverside()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				$this->datatables_json_output(array(
					'draw' => 0,
					'recordsTotal' => 0,
					'recordsFiltered' => 0,
					'data' => array(),
					'ok' => false,
					'message' => isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.',
				));
				return;
			}

			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);
			if (!$this->db->table_exists('tbl_pembelian_pecah_satuan')) {
				$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => true, 'bulan' => $bulan, 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$rows = $this->db->query(
				"SELECT `tgl_po`, `spop`, `uraian`, `jumlah`, `satuan`, `harga_satuan`, `nama_barang_baru`, `satuan_barang_baru`, `harga_satuan_barang_baru`, `supplier_nama`
				 FROM `tbl_pembelian_pecah_satuan`
				 WHERE `tgl_po` BETWEEN ? AND ?
				 ORDER BY `tgl_po` ASC, `spop` ASC, `id` ASC",
				array($range['awal'], $range['akhir'])
			)->result_array();

			$mapped = array();
			$grand_total = 0;
			foreach ($rows as $idx => $row) {
				$qty = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
				$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
				$total = $qty * $harga;
				$harga_baru = persediaan_parse_angka(isset($row['harga_satuan_barang_baru']) ? $row['harga_satuan_barang_baru'] : 0);
				$grand_total += $total;
				$mapped[] = array(
					'no' => $idx + 1,
					'tgl' => isset($row['tgl_po']) ? $row['tgl_po'] : '',
					'spop' => isset($row['spop']) ? $row['spop'] : '',
					'uraian' => isset($row['uraian']) ? $row['uraian'] : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($row['satuan']) ? $row['satuan'] : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
					'nama_barang_baru' => isset($row['nama_barang_baru']) ? $row['nama_barang_baru'] : '',
					'satuan_barang_baru' => isset($row['satuan_barang_baru']) ? $row['satuan_barang_baru'] : '',
					'harga_satuan_barang_baru' => $harga_baru,
					'harga_satuan_barang_baru_tampil' => number_format($harga_baru, 0, ',', '.'),
				);
			}

			$request = $this->get_datatables_request(1);
			$filtered = $this->datatables_slice_rows(
				$mapped,
				array('tgl', 'spop', 'uraian', 'jumlah_tampil', 'satuan', 'harga_satuan_tampil', 'total_tampil', 'nama_barang_baru', 'satuan_barang_baru', 'harga_satuan_barang_baru_tampil'),
				array(
					0 => array('field' => 'no', 'numeric' => true),
					1 => array('field' => 'tgl', 'numeric' => false),
					2 => array('field' => 'spop', 'numeric' => false),
					3 => array('field' => 'uraian', 'numeric' => false),
					4 => array('field' => 'jumlah', 'numeric' => true),
					5 => array('field' => 'satuan', 'numeric' => false),
					6 => array('field' => 'harga_satuan', 'numeric' => true),
					7 => array('field' => 'total', 'numeric' => true),
					8 => array('field' => 'nama_barang_baru', 'numeric' => false),
					9 => array('field' => 'satuan_barang_baru', 'numeric' => false),
					10 => array('field' => 'harga_satuan_barang_baru', 'numeric' => true),
				),
				$request
			);

			$this->datatables_json_output(array(
				'draw' => $request['draw'],
				'recordsTotal' => $filtered['recordsTotal'],
				'recordsFiltered' => $filtered['recordsFiltered'],
				'data' => array_values($filtered['rows']),
				'ok' => true,
				'bulan' => $bulan,
				'grand_total' => $grand_total,
				'grand_total_tampil' => number_format($grand_total, 0, ',', '.'),
			));
		} catch (Exception $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail pecah satuan: ' . $e->getMessage()));
		} catch (Throwable $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail pecah satuan: ' . $e->getMessage()));
		}
	}

	public function excel_rekap_detail_pecah_satuan()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		$this->load->helper('persediaan_display');
		$parsed = $this->parse_bulan_rekap_input();
		if (!$parsed['ok']) {
			show_error(isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.', 400);
			return;
		}

		$bulan = $parsed['bulan'];
		$range = $this->get_bulan_date_range($bulan);
		$rows = array();
		$grand_total = 0;
		if ($this->db->table_exists('tbl_pembelian_pecah_satuan')) {
			$rows = $this->db->query(
				"SELECT `tgl_po`, `spop`, `uraian`, `jumlah`, `satuan`, `harga_satuan`, `nama_barang_baru`, `satuan_barang_baru`, `harga_satuan_barang_baru`
				 FROM `tbl_pembelian_pecah_satuan`
				 WHERE `tgl_po` BETWEEN ? AND ?
				 ORDER BY `tgl_po` ASC, `spop` ASC, `id` ASC",
				array($range['awal'], $range['akhir'])
			)->result_array();
		}

		$waktu_klik = date('Y-m-d_H-i-s');
		$namaFile = 'Detail_Pecah_Satuan_Persediaan_' . $bulan . '_' . $waktu_klik . '.xls';
		header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $namaFile . '"');
		header('Pragma: no-cache');
		header('Expires: 0');

		echo '<html><head><meta charset="UTF-8"><style>';
		echo 'body{font-family:Arial,sans-serif;font-size:12px;color:#222;}';
		echo 'table{border-collapse:collapse;width:100%;margin-top:10px;}';
		echo 'th,td{border:1px solid #c9d2dc;padding:6px 8px;vertical-align:top;}';
		echo 'th{background:#198754;color:#fff;font-weight:bold;text-align:center;}';
		echo 'tr:nth-child(even) td{background:#f6fffa;}';
		echo '.text-right{text-align:right;}';
		echo '.title{font-size:16px;font-weight:bold;margin-bottom:4px;}';
		echo '.subtitle{color:#555;margin-bottom:8px;}';
		echo '.total-row td{font-weight:bold;background:#e9f8f0;}';
		echo '</style></head><body>';
		echo '<div class="title">Detail Pecah Satuan Persediaan</div>';
		echo '<div class="subtitle">Bulan: ' . htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8') . '</div>';
		echo '<table>';
		echo '<thead><tr>';
		echo '<th>No</th><th>Tanggal</th><th>SPOP</th><th>Uraian Asal</th><th class="text-right">Jumlah</th><th>Satuan</th><th class="text-right">HPP</th><th class="text-right">Total</th><th>Barang Baru</th><th>Satuan Baru</th><th class="text-right">HPP Baru</th>';
		echo '</tr></thead><tbody>';
		$no = 0;
		foreach ($rows as $row) {
			$qty = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
			$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
			$total = $qty * $harga;
			$harga_baru = persediaan_parse_angka(isset($row['harga_satuan_barang_baru']) ? $row['harga_satuan_barang_baru'] : 0);
			$grand_total += $total;
			$no++;
			echo '<tr>';
			echo '<td>' . $no . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['tgl_po']) ? $row['tgl_po'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['spop']) ? $row['spop'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['uraian']) ? $row['uraian'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($qty, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['satuan']) ? $row['satuan'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($harga, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['nama_barang_baru']) ? $row['nama_barang_baru'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['satuan_barang_baru']) ? $row['satuan_barang_baru'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($harga_baru, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '</tr>';
		}
		echo '</tbody>';
		echo '<tfoot><tr class="total-row">';
		echo '<td colspan="7" class="text-right">Grand Total</td>';
		echo '<td class="text-right">' . htmlspecialchars(number_format($grand_total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
		echo '<td colspan="3"></td>';
		echo '</tr></tfoot>';
		echo '</table>';
		echo '</body></html>';
		exit();
	}

	/**
	 * AJAX: detail pembelian barang (tbl_pembelian) untuk bulan terpilih.
	 */
	public function ajax_rekap_detail_pembelian_barang()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				persediaan_ajax_json_output($this, $parsed);
				return;
			}
			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);

			if (!$this->db->table_exists('tbl_pembelian')) {
				persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => array(), 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$rows = $this->db->query(
				"SELECT `tgl_po`, `spop`, `uraian`, `jumlah`, `satuan`, `harga_satuan`, `supplier_nama`, `konsumen`
				 FROM `tbl_pembelian`
				 WHERE `tgl_po` BETWEEN ? AND ?
				 ORDER BY `tgl_po` ASC, `spop` ASC, `id` ASC",
				array($range['awal'], $range['akhir'])
			)->result();

			$out = array();
			$no = 1;
			$grand_total = 0;
			foreach ($rows as $r) {
				$qty   = persediaan_parse_angka(isset($r->jumlah) ? $r->jumlah : 0);
				$harga = persediaan_parse_angka(isset($r->harga_satuan) ? $r->harga_satuan : 0);
				$total = $qty * $harga;
				$grand_total += $total;
				$out[] = array(
					'no' => $no++,
					'tgl' => isset($r->tgl_po) ? $r->tgl_po : '',
					'spop' => isset($r->spop) ? $r->spop : '',
					'uraian' => isset($r->uraian) ? $r->uraian : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($r->satuan) ? $r->satuan : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
					'supplier_nama' => isset($r->supplier_nama) ? $r->supplier_nama : '',
					'konsumen' => isset($r->konsumen) ? $r->konsumen : '',
				);
			}
			persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => $out, 'grand_total' => $grand_total, 'grand_total_tampil' => number_format($grand_total, 0, ',', '.')));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail pembelian barang: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail pembelian barang: ' . $e->getMessage()));
		}
	}

	public function ajax_rekap_detail_pembelian_barang_serverside()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				$this->datatables_json_output(array(
					'draw' => 0,
					'recordsTotal' => 0,
					'recordsFiltered' => 0,
					'data' => array(),
					'ok' => false,
					'message' => isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.',
				));
				return;
			}

			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);
			if (!$this->db->table_exists('tbl_pembelian')) {
				$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => true, 'bulan' => $bulan, 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$rows = $this->db->query(
				"SELECT `tgl_po`, `spop`, `uraian`, `jumlah`, `satuan`, `harga_satuan`, `supplier_nama`, `konsumen`
				 FROM `tbl_pembelian`
				 WHERE `tgl_po` BETWEEN ? AND ?
				 ORDER BY `tgl_po` ASC, `spop` ASC, `id` ASC",
				array($range['awal'], $range['akhir'])
			)->result_array();

			$mapped = array();
			$grand_total = 0;
			foreach ($rows as $idx => $row) {
				$qty = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
				$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
				$total = $qty * $harga;
				$grand_total += $total;
				$mapped[] = array(
					'no' => $idx + 1,
					'tgl' => isset($row['tgl_po']) ? $row['tgl_po'] : '',
					'spop' => isset($row['spop']) ? $row['spop'] : '',
					'uraian' => isset($row['uraian']) ? $row['uraian'] : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($row['satuan']) ? $row['satuan'] : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
					'supplier_nama' => isset($row['supplier_nama']) ? $row['supplier_nama'] : '',
					'konsumen' => isset($row['konsumen']) ? $row['konsumen'] : '',
				);
			}

			$request = $this->get_datatables_request(1);
			$filtered = $this->datatables_slice_rows(
				$mapped,
				array('tgl', 'spop', 'uraian', 'jumlah_tampil', 'satuan', 'harga_satuan_tampil', 'total_tampil', 'supplier_nama', 'konsumen'),
				array(
					0 => array('field' => 'no', 'numeric' => true),
					1 => array('field' => 'tgl', 'numeric' => false),
					2 => array('field' => 'spop', 'numeric' => false),
					3 => array('field' => 'uraian', 'numeric' => false),
					4 => array('field' => 'jumlah', 'numeric' => true),
					5 => array('field' => 'satuan', 'numeric' => false),
					6 => array('field' => 'harga_satuan', 'numeric' => true),
					7 => array('field' => 'total', 'numeric' => true),
					8 => array('field' => 'supplier_nama', 'numeric' => false),
					9 => array('field' => 'konsumen', 'numeric' => false),
				),
				$request
			);

			$this->datatables_json_output(array(
				'draw' => $request['draw'],
				'recordsTotal' => $filtered['recordsTotal'],
				'recordsFiltered' => $filtered['recordsFiltered'],
				'data' => array_values($filtered['rows']),
				'ok' => true,
				'bulan' => $bulan,
				'grand_total' => $grand_total,
				'grand_total_tampil' => number_format($grand_total, 0, ',', '.'),
			));
		} catch (Exception $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail pembelian barang: ' . $e->getMessage()));
		} catch (Throwable $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail pembelian barang: ' . $e->getMessage()));
		}
	}

	public function excel_rekap_detail_pembelian_barang()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		$this->load->helper('persediaan_display');
		$parsed = $this->parse_bulan_rekap_input();
		if (!$parsed['ok']) {
			show_error(isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.', 400);
			return;
		}

		$bulan = $parsed['bulan'];
		$range = $this->get_bulan_date_range($bulan);
		$rows = array();
		$grand_total = 0;
		if ($this->db->table_exists('tbl_pembelian')) {
			$rows = $this->db->query(
				"SELECT `tgl_po`, `spop`, `uraian`, `jumlah`, `satuan`, `harga_satuan`, `supplier_nama`, `konsumen`
				 FROM `tbl_pembelian`
				 WHERE `tgl_po` BETWEEN ? AND ?
				 ORDER BY `tgl_po` ASC, `spop` ASC, `id` ASC",
				array($range['awal'], $range['akhir'])
			)->result_array();
		}

		$waktu_klik = date('Y-m-d_H-i-s');
		$namaFile = 'Detail_Pembelian_Barang_Persediaan_' . $bulan . '_' . $waktu_klik . '.xls';
		header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $namaFile . '"');
		header('Pragma: no-cache');
		header('Expires: 0');

		echo '<html><head><meta charset="UTF-8"><style>';
		echo 'body{font-family:Arial,sans-serif;font-size:12px;color:#222;}';
		echo 'table{border-collapse:collapse;width:100%;margin-top:10px;}';
		echo 'th,td{border:1px solid #c9d2dc;padding:6px 8px;vertical-align:top;}';
		echo 'th{background:#0d6efd;color:#fff;font-weight:bold;text-align:center;}';
		echo 'tr:nth-child(even) td{background:#f8fbff;}';
		echo '.text-right{text-align:right;}';
		echo '.title{font-size:16px;font-weight:bold;margin-bottom:4px;}';
		echo '.subtitle{color:#555;margin-bottom:8px;}';
		echo '.total-row td{font-weight:bold;background:#eef4ff;}';
		echo '</style></head><body>';
		echo '<div class="title">Detail Pembelian Barang Persediaan</div>';
		echo '<div class="subtitle">Bulan: ' . htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8') . '</div>';
		echo '<table>';
		echo '<thead><tr>';
		echo '<th>No</th><th>Tanggal</th><th>SPOP</th><th>Uraian</th><th class="text-right">Jumlah</th><th>Satuan</th><th class="text-right">Harga Satuan</th><th class="text-right">Total</th><th>Supplier</th><th>Konsumen/Unit</th>';
		echo '</tr></thead><tbody>';
		$no = 0;
		foreach ($rows as $row) {
			$qty = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
			$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
			$total = $qty * $harga;
			$grand_total += $total;
			$no++;
			echo '<tr>';
			echo '<td>' . $no . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['tgl_po']) ? $row['tgl_po'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['spop']) ? $row['spop'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['uraian']) ? $row['uraian'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($qty, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['satuan']) ? $row['satuan'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($harga, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['supplier_nama']) ? $row['supplier_nama'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['konsumen']) ? $row['konsumen'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '</tr>';
		}
		echo '</tbody>';
		echo '<tfoot><tr class="total-row">';
		echo '<td colspan="7" class="text-right">Grand Total</td>';
		echo '<td class="text-right">' . htmlspecialchars(number_format($grand_total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
		echo '<td colspan="2"></td>';
		echo '</tr></tfoot>';
		echo '</table>';
		echo '</body></html>';
		exit();
	}

	/**
	 * AJAX: rekap pembelian barang per bulan untuk tahun yang dipilih di tab Generate.
	 */
	public function ajax_generate_rekap_pembelian_bulanan()
	{
		$request = array(
			'draw' => max(0, (int) $this->input->get_post('draw', TRUE)),
			'recordsTotal' => 0,
			'recordsFiltered' => 0,
			'data' => array(),
			'ok' => false,
		);

		if (!$this->persediaan_user_can_generate()) {
			set_status_header(403);
			$request['message'] = 'Akses ditolak. Hanya untuk admin.';
			$this->datatables_json_output($request);
			return;
		}

		$tahun = trim((string) $this->input->get_post('tahun', TRUE));
		if (!preg_match('/^\d{4}$/', $tahun) || (int) $tahun < 1000) {
			set_status_header(400);
			$request['message'] = 'Tahun rekap tidak valid.';
			$this->datatables_json_output($request);
			return;
		}

		try {
			$rows = $this->get_rekap_pembelian_barang_bulanan_rows($tahun);
			$totals = array(
				'total_jumlah_pembelian' => 0.0,
				'total_jumlah_persediaan' => 0.0,
				'selisih_jumlah' => 0.0,
				'total_nominal_pembelian' => 0.0,
				'total_nominal_persediaan' => 0.0,
				'selisih_nominal' => 0.0,
			);
			$data = array();

			foreach ($rows as $row) {
				$item = array(
					'bulan_tahun' => isset($row['bulan_tahun']) ? (string) $row['bulan_tahun'] : '',
					'bulan_ke' => (int) (isset($row['bulan_ke']) ? $row['bulan_ke'] : 0),
				);
				foreach ($totals as $field => $unused) {
					$item[$field] = (float) (isset($row[$field]) ? $row[$field] : 0);
					$item[$field . '_tampil'] = $this->format_rekap_pembelian_bulanan_angka($item[$field]);
					$totals[$field] += $item[$field];
				}
				$data[] = $item;
			}

			$request['recordsTotal'] = count($data);
			$request['recordsFiltered'] = count($data);
			$request['data'] = $data;
			$request['ok'] = true;
			$request['tahun'] = $tahun;
			foreach ($totals as $field => $value) {
				$request['grand_' . $field . '_tampil'] = $this->format_rekap_pembelian_bulanan_angka($value);
			}
			$request['periode'] = $tahun . '-01-01 s.d. sebelum ' . $tahun . '-12-01';
			$this->datatables_json_output($request);
		} catch (Exception $e) {
			set_status_header(500);
			$request['message'] = 'Gagal memuat rekonsiliasi pembelian: ' . $e->getMessage();
			$this->datatables_json_output($request);
		} catch (Throwable $e) {
			set_status_header(500);
			$request['message'] = 'Gagal memuat rekonsiliasi pembelian: ' . $e->getMessage();
			$this->datatables_json_output($request);
		}
	}

	public function ajax_generate_rekap_pembelian_barang_total()
	{
		$request = array(
			'draw' => max(0, (int) $this->input->get_post('draw', TRUE)),
			'recordsTotal' => 0,
			'recordsFiltered' => 0,
			'data' => array(),
			'ok' => false,
		);

		if (!$this->persediaan_user_can_generate()) {
			set_status_header(403);
			$request['message'] = 'Akses ditolak. Hanya untuk admin.';
			$this->datatables_json_output($request);
			return;
		}

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan) || (int) substr($bulan, 0, 4) < 1000) {
			set_status_header(400);
			$request['message'] = 'Bulan rekap tidak valid.';
			$this->datatables_json_output($request);
			return;
		}

		try {
			$row = $this->get_rekap_pembelian_barang_bulan_row($bulan);
			$item = array(
				'periode' => $bulan,
			);
			foreach (array(
				'total_jumlah_pembelian',
				'total_jumlah_persediaan',
				'selisih_jumlah',
				'total_nominal_pembelian',
				'total_nominal_persediaan',
				'selisih_nominal',
			) as $field) {
				$item[$field] = (float) (isset($row[$field]) ? $row[$field] : 0);
				$item[$field . '_tampil'] = $this->format_rekap_pembelian_bulanan_angka($item[$field]);
			}

			$request['recordsTotal'] = 1;
			$request['recordsFiltered'] = 1;
			$request['data'] = array($item);
			$request['ok'] = true;
			$request['bulan'] = $bulan;
			$request['periode'] = $item['periode'];
			$this->datatables_json_output($request);
		} catch (Exception $e) {
			set_status_header(500);
			$request['message'] = 'Gagal memuat total rekonsiliasi pembelian barang: ' . $e->getMessage();
			$this->datatables_json_output($request);
		} catch (Throwable $e) {
			set_status_header(500);
			$request['message'] = 'Gagal memuat total rekonsiliasi pembelian barang: ' . $e->getMessage();
			$this->datatables_json_output($request);
		}
	}

	public function excel_generate_rekap_pembelian_bulanan()
	{
		if (!$this->persediaan_user_can_generate()) {
			show_error('Akses ditolak. Hanya untuk admin.', 403);
			return;
		}

		$tahun = trim((string) $this->input->get_post('tahun', TRUE));
		if (!preg_match('/^\d{4}$/', $tahun) || (int) $tahun < 1000) {
			show_error('Tahun rekap tidak valid.', 400);
			return;
		}

		try {
			$rows = $this->get_rekap_pembelian_barang_bulanan_rows($tahun);
		} catch (Exception $e) {
			show_error('Gagal menyiapkan Excel rekap pembelian bulanan: ' . $e->getMessage(), 500);
			return;
		} catch (Throwable $e) {
			show_error('Gagal menyiapkan Excel rekap pembelian bulanan: ' . $e->getMessage(), 500);
			return;
		}

		$totals = array(
			'total_jumlah_pembelian' => 0.0,
			'total_jumlah_persediaan' => 0.0,
			'selisih_jumlah' => 0.0,
			'total_nominal_pembelian' => 0.0,
			'total_nominal_persediaan' => 0.0,
			'selisih_nominal' => 0.0,
		);
		foreach ($rows as $row) {
			foreach ($totals as $field => $unused) {
				$totals[$field] += (float) (isset($row[$field]) ? $row[$field] : 0);
			}
		}

		$nama_file = 'Rekap_Pembelian_Bulanan_' . $tahun . '_' . date('Y-m-d_H-i-s') . '.xls';
		header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $nama_file . '"');
		header('Pragma: no-cache');
		header('Expires: 0');

		echo '<html><head><meta charset="UTF-8"><style>';
		echo 'body{font-family:Arial,sans-serif;font-size:12px;color:#222;}';
		echo 'table{border-collapse:collapse;width:100%;margin-top:10px;}';
		echo 'th,td{border:1px solid #c9d2dc;padding:6px 8px;vertical-align:top;}';
		echo 'th{background:#198754;color:#fff;font-weight:bold;text-align:center;}';
		echo '.text-right{text-align:right;}';
		echo '.title{font-size:16px;font-weight:bold;margin-bottom:4px;}';
		echo '.subtitle{color:#555;margin-bottom:8px;}';
		echo '.total-row td{font-weight:bold;background:#eef4ff;}';
		echo '</style></head><body>';
		echo '<div class="title">Rekonsiliasi Pembelian tbl_pembelian dan persediaan</div>';
		echo '<div class="subtitle">Tahun: ' . htmlspecialchars($tahun, ENT_QUOTES, 'UTF-8')
			. ' | Periode: Januari sampai November | Pembelian jasa dikecualikan pada kedua tabel</div>';
		echo '<table><thead><tr>';
		echo '<th>Bulan-Tahun</th><th>Bulan Ke</th><th>Jumlah tbl_pembelian</th><th>Jumlah persediaan</th><th>Selisih jumlah</th><th>Nominal tbl_pembelian</th><th>Nominal persediaan</th><th>Selisih nominal</th>';
		echo '</tr></thead><tbody>';
		foreach ($rows as $row) {
			echo '<tr>';
			echo '<td>' . htmlspecialchars(isset($row['bulan_tahun']) ? (string) $row['bulan_tahun'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . (int) (isset($row['bulan_ke']) ? $row['bulan_ke'] : 0) . '</td>';
			foreach (array('total_jumlah_pembelian', 'total_jumlah_persediaan', 'selisih_jumlah', 'total_nominal_pembelian', 'total_nominal_persediaan', 'selisih_nominal') as $field) {
				echo '<td class="text-right">' . htmlspecialchars($this->format_rekap_pembelian_bulanan_angka(isset($row[$field]) ? $row[$field] : 0), ENT_QUOTES, 'UTF-8') . '</td>';
			}
			echo '</tr>';
		}
		if (empty($rows)) {
			echo '<tr><td colspan="8" style="text-align:center;">Tidak ada data pada periode ini.</td></tr>';
		}
		echo '</tbody><tfoot><tr class="total-row">';
		echo '<td colspan="2" class="text-right">Grand Total</td>';
		foreach ($totals as $value) {
			echo '<td class="text-right">' . htmlspecialchars($this->format_rekap_pembelian_bulanan_angka($value), ENT_QUOTES, 'UTF-8') . '</td>';
		}
		echo '</tr></tfoot></table></body></html>';
		exit();
	}

	public function excel_generate_rekap_pembelian_barang_total()
	{
		if (!$this->persediaan_user_can_generate()) {
			show_error('Akses ditolak. Hanya untuk admin.', 403);
			return;
		}

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan) || (int) substr($bulan, 0, 4) < 1000) {
			show_error('Bulan rekap tidak valid.', 400);
			return;
		}

		try {
			$row = $this->get_rekap_pembelian_barang_bulan_row($bulan);
		} catch (Exception $e) {
			show_error('Gagal menyiapkan Excel total rekonsiliasi pembelian barang: ' . $e->getMessage(), 500);
			return;
		} catch (Throwable $e) {
			show_error('Gagal menyiapkan Excel total rekonsiliasi pembelian barang: ' . $e->getMessage(), 500);
			return;
		}

		$nama_file = 'Rekonsiliasi_Pembelian_Barang_' . $bulan . '_' . date('Y-m-d_H-i-s') . '.xls';
		header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $nama_file . '"');
		header('Pragma: no-cache');
		header('Expires: 0');

		echo '<html><head><meta charset="UTF-8"><style>';
		echo 'body{font-family:Arial,sans-serif;font-size:12px;color:#222;}';
		echo 'table{border-collapse:collapse;width:100%;margin-top:10px;}';
		echo 'th,td{border:1px solid #c9d2dc;padding:6px 8px;vertical-align:top;}';
		echo 'th{background:#198754;color:#fff;font-weight:bold;text-align:center;}';
		echo '.text-right{text-align:right;}';
		echo '.title{font-size:16px;font-weight:bold;margin-bottom:4px;}';
		echo '.subtitle{color:#555;margin-bottom:8px;}';
		echo '</style></head><body>';
		echo '<div class="title">Rekonsiliasi Pembelian Barang tbl_pembelian dan persediaan</div>';
		echo '<div class="subtitle">Periode: ' . htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8')
			. ' | Pembelian jasa dikecualikan pada kedua tabel</div>';
		echo '<table><thead><tr>';
		echo '<th>Periode</th><th>Jumlah tbl_pembelian</th><th>Jumlah persediaan</th><th>Selisih jumlah</th><th>Nominal tbl_pembelian</th><th>Nominal persediaan</th><th>Selisih nominal</th>';
		echo '</tr></thead><tbody><tr>';
		echo '<td>' . htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8') . '</td>';
		foreach (array(
			'total_jumlah_pembelian',
			'total_jumlah_persediaan',
			'selisih_jumlah',
			'total_nominal_pembelian',
			'total_nominal_persediaan',
			'selisih_nominal',
		) as $field) {
			echo '<td class="text-right">' . htmlspecialchars(
				$this->format_rekap_pembelian_bulanan_angka(isset($row[$field]) ? $row[$field] : 0),
				ENT_QUOTES,
				'UTF-8'
			) . '</td>';
		}
		echo '</tr></tbody></table></body></html>';
		exit();
	}

	private function get_rekap_pembelian_barang_bulanan_rows($tahun)
	{
		if (!$this->db->table_exists('tbl_pembelian')) {
			throw new RuntimeException('Tabel tbl_pembelian tidak tersedia.');
		}
		if (!$this->db->table_exists('persediaan')) {
			throw new RuntimeException('Tabel persediaan tidak tersedia.');
		}
		foreach (array('namabarang', 'beli', 'hpp') as $field) {
			if (!$this->db->field_exists($field, 'persediaan')) {
				throw new RuntimeException('Kolom persediaan.' . $field . ' tidak tersedia.');
			}
		}
		$persediaan_tanggal_field = $this->db->field_exists('tgl_persediaan', 'persediaan')
			? 'tgl_persediaan'
			: 'tanggal_beli';
		if (!$this->db->field_exists($persediaan_tanggal_field, 'persediaan')) {
			throw new RuntimeException('Kolom tanggal periode persediaan tidak tersedia.');
		}

		$tgl_awal = $tahun . '-01-01';
		$tgl_akhir = $tahun . '-12-01';
		$pembelian_query = $this->db->query(
			"SELECT DATE_FORMAT(`tgl_po`, '%Y-%m') AS `bulan_tahun`,
				MONTH(`tgl_po`) AS `bulan_ke`,
				COALESCE(SUM(`jumlah`), 0) AS `total_jumlah_pembelian`,
				COALESCE(SUM(`jumlah` * `harga_satuan`), 0) AS `total_nominal_pembelian`
			 FROM `tbl_pembelian`
			 WHERE `tgl_po` >= ? AND `tgl_po` < ?
			   AND (LOWER(`uraian`) NOT LIKE ? OR `uraian` IS NULL)
			 GROUP BY DATE_FORMAT(`tgl_po`, '%Y-%m'), MONTH(`tgl_po`)
			 ORDER BY `bulan_tahun` ASC",
			array($tgl_awal, $tgl_akhir, '%jasa%')
		);
		if ($pembelian_query === false) {
			$error = $this->db->error();
			throw new RuntimeException(!empty($error['message']) ? $error['message'] : 'Query rekap pembelian gagal.');
		}
		$persediaan_where = $this->db->field_exists('kategori', 'persediaan')
			? " AND (`kategori` IS NULL OR LOWER(TRIM(`kategori`)) <> 'jasa')"
			: '';
		$persediaan_query = $this->db->query(
			"SELECT DATE_FORMAT(`{$persediaan_tanggal_field}`, '%Y-%m') AS `bulan_tahun`,
				MONTH(`{$persediaan_tanggal_field}`) AS `bulan_ke`,
				COALESCE(SUM(`beli`), 0) AS `total_jumlah_persediaan`,
				COALESCE(SUM(`beli` * `hpp`), 0) AS `total_nominal_persediaan`
			 FROM `persediaan`
			 WHERE `{$persediaan_tanggal_field}` >= ? AND `{$persediaan_tanggal_field}` < ?
			   AND (LOWER(`namabarang`) NOT LIKE ? OR `namabarang` IS NULL){$persediaan_where}
			 GROUP BY DATE_FORMAT(`{$persediaan_tanggal_field}`, '%Y-%m'), MONTH(`{$persediaan_tanggal_field}`)
			 ORDER BY `bulan_tahun` ASC",
			array($tgl_awal, $tgl_akhir, '%jasa%')
		);
		if ($persediaan_query === false) {
			$error = $this->db->error();
			throw new RuntimeException(!empty($error['message']) ? $error['message'] : 'Query rekap persediaan gagal.');
		}

		$pembelian_by_month = array();
		foreach ($pembelian_query->result_array() as $row) {
			$pembelian_by_month[$row['bulan_tahun']] = $row;
		}
		$persediaan_by_month = array();
		foreach ($persediaan_query->result_array() as $row) {
			$persediaan_by_month[$row['bulan_tahun']] = $row;
		}

		$rows = array();
		for ($month = 1; $month <= 11; $month++) {
			$bulan_tahun = sprintf('%04d-%02d', (int) $tahun, $month);
			$pembelian = isset($pembelian_by_month[$bulan_tahun]) ? $pembelian_by_month[$bulan_tahun] : array();
			$persediaan = isset($persediaan_by_month[$bulan_tahun]) ? $persediaan_by_month[$bulan_tahun] : array();
			$jumlah_pembelian = (float) (isset($pembelian['total_jumlah_pembelian']) ? $pembelian['total_jumlah_pembelian'] : 0);
			$jumlah_persediaan = (float) (isset($persediaan['total_jumlah_persediaan']) ? $persediaan['total_jumlah_persediaan'] : 0);
			$nominal_pembelian = (float) (isset($pembelian['total_nominal_pembelian']) ? $pembelian['total_nominal_pembelian'] : 0);
			$nominal_persediaan = (float) (isset($persediaan['total_nominal_persediaan']) ? $persediaan['total_nominal_persediaan'] : 0);
			$rows[] = array(
				'bulan_tahun' => $bulan_tahun,
				'bulan_ke' => $month,
				'total_jumlah_pembelian' => $jumlah_pembelian,
				'total_jumlah_persediaan' => $jumlah_persediaan,
				'selisih_jumlah' => $jumlah_pembelian - $jumlah_persediaan,
				'total_nominal_pembelian' => $nominal_pembelian,
				'total_nominal_persediaan' => $nominal_persediaan,
				'selisih_nominal' => $nominal_pembelian - $nominal_persediaan,
			);
		}

		return $rows;
	}

	private function get_rekap_pembelian_barang_bulan_row($bulan)
	{
		if (!$this->db->table_exists('tbl_pembelian')) {
			throw new RuntimeException('Tabel tbl_pembelian tidak tersedia.');
		}
		if (!$this->db->table_exists('persediaan')) {
			throw new RuntimeException('Tabel persediaan tidak tersedia.');
		}
		foreach (array('tgl_po', 'uraian', 'jumlah', 'harga_satuan') as $field) {
			if (!$this->db->field_exists($field, 'tbl_pembelian')) {
				throw new RuntimeException('Kolom tbl_pembelian.' . $field . ' tidak tersedia.');
			}
		}
		foreach (array('namabarang', 'beli', 'hpp') as $field) {
			if (!$this->db->field_exists($field, 'persediaan')) {
				throw new RuntimeException('Kolom persediaan.' . $field . ' tidak tersedia.');
			}
		}
		$persediaan_tanggal_field = $this->db->field_exists('tgl_persediaan', 'persediaan')
			? 'tgl_persediaan'
			: 'tanggal_beli';
		if (!$this->db->field_exists($persediaan_tanggal_field, 'persediaan')) {
			throw new RuntimeException('Kolom tanggal periode persediaan tidak tersedia.');
		}

		$tgl_awal = $bulan . '-01';
		$ts_bulan = strtotime($tgl_awal);
		if ($ts_bulan === false) {
			throw new RuntimeException('Bulan rekap tidak valid.');
		}
		$tgl_akhir = date('Y-m-d', strtotime('+1 month', $ts_bulan));
		$persediaan_where = $this->db->field_exists('kategori', 'persediaan')
			? " AND (`kategori` IS NULL OR LOWER(TRIM(`kategori`)) <> 'jasa')"
			: '';
		$query = $this->db->query(
			"SELECT
				p.`total_jumlah_pembelian`,
				s.`total_jumlah_persediaan`,
				(p.`total_jumlah_pembelian` - s.`total_jumlah_persediaan`) AS `selisih_jumlah`,
				p.`total_nominal_pembelian`,
				s.`total_nominal_persediaan`,
				(p.`total_nominal_pembelian` - s.`total_nominal_persediaan`) AS `selisih_nominal`
			FROM (
				SELECT
					COALESCE(SUM(`jumlah`), 0) AS `total_jumlah_pembelian`,
					COALESCE(SUM(`jumlah` * `harga_satuan`), 0) AS `total_nominal_pembelian`
				FROM `tbl_pembelian`
				WHERE `tgl_po` >= ? AND `tgl_po` < ?
				  AND (LOWER(`uraian`) NOT LIKE ? OR `uraian` IS NULL)
			) p
			CROSS JOIN (
				SELECT
					COALESCE(SUM(`beli`), 0) AS `total_jumlah_persediaan`,
					COALESCE(SUM(`beli` * `hpp`), 0) AS `total_nominal_persediaan`
				FROM `persediaan`
				WHERE `{$persediaan_tanggal_field}` >= ? AND `{$persediaan_tanggal_field}` < ?
				  AND (LOWER(`namabarang`) NOT LIKE ? OR `namabarang` IS NULL){$persediaan_where}
			) s",
			array($tgl_awal, $tgl_akhir, '%jasa%', $tgl_awal, $tgl_akhir, '%jasa%')
		);
		if ($query === false) {
			$error = $this->db->error();
			throw new RuntimeException(!empty($error['message']) ? $error['message'] : 'Query total rekonsiliasi pembelian gagal.');
		}
		$row = $query->row_array();
		if (!is_array($row)) {
			throw new RuntimeException('Query total rekonsiliasi pembelian tidak menghasilkan baris.');
		}

		return $row;
	}

	private function format_rekap_pembelian_bulanan_angka($value)
	{
		$formatted = number_format((float) $value, 4, ',', '.');
		return rtrim(rtrim($formatted, '0'), ',');
	}

	/**
	 * AJAX: detail pembelian jasa (tbl_pembelian_jasa) untuk bulan terpilih.
	 */
	public function ajax_rekap_detail_pembelian_jasa()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				persediaan_ajax_json_output($this, $parsed);
				return;
			}
			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);

			if (!$this->db->table_exists('tbl_pembelian_jasa')) {
				persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => array(), 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$rows = $this->db->query(
				"SELECT `tgl_po`, `spop`, `uraian`, `jumlah`, `satuan`, `harga_satuan`, `supplier_nama`, `konsumen`
				 FROM `tbl_pembelian_jasa`
				 WHERE `tgl_po` BETWEEN ? AND ?
				 ORDER BY `tgl_po` ASC, `spop` ASC, `id` ASC",
				array($range['awal'], $range['akhir'])
			)->result();

			$out = array();
			$no = 1;
			$grand_total = 0;
			foreach ($rows as $r) {
				$qty   = persediaan_parse_angka(isset($r->jumlah) ? $r->jumlah : 0);
				$harga = persediaan_parse_angka(isset($r->harga_satuan) ? $r->harga_satuan : 0);
				$total = $qty * $harga;
				$grand_total += $total;
				$out[] = array(
					'no' => $no++,
					'tgl' => isset($r->tgl_po) ? $r->tgl_po : '',
					'spop' => isset($r->spop) ? $r->spop : '',
					'uraian' => isset($r->uraian) ? $r->uraian : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($r->satuan) ? $r->satuan : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
					'supplier_nama' => isset($r->supplier_nama) ? $r->supplier_nama : '',
					'konsumen' => isset($r->konsumen) ? $r->konsumen : '',
				);
			}
			persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => $out, 'grand_total' => $grand_total, 'grand_total_tampil' => number_format($grand_total, 0, ',', '.')));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail pembelian jasa: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail pembelian jasa: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX: detail penjualan barang (tbl_penjualan WHERE barang_jasa != 'jasa') untuk bulan terpilih.
	 */
	public function ajax_rekap_detail_penjualan_barang()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				persediaan_ajax_json_output($this, $parsed);
				return;
			}
			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);

			if (!$this->db->table_exists('tbl_penjualan')) {
				persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => array(), 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$kolom_barang_jasa = $this->db->field_exists('barang_jasa', 'tbl_penjualan');
			if ($kolom_barang_jasa) {
				$rows = $this->db->query(
					"SELECT `tgl_jual`, `nmrkirim`, `nama_barang`, `jumlah`, `satuan`, `harga_satuan`, `konsumen_nama`
					 FROM `tbl_penjualan`
					 WHERE `tgl_jual` BETWEEN ? AND ? AND (`barang_jasa` IS NULL OR `barang_jasa` <> 'jasa')
					 ORDER BY `tgl_jual` ASC, `nmrkirim` ASC, `id` ASC",
					array($range['awal'], $range['akhir'])
				)->result();
			} else {
				$rows = $this->db->query(
					"SELECT `tgl_jual`, `nmrkirim`, `nama_barang`, `jumlah`, `satuan`, `harga_satuan`, `konsumen_nama`
					 FROM `tbl_penjualan`
					 WHERE `tgl_jual` BETWEEN ? AND ?
					 ORDER BY `tgl_jual` ASC, `nmrkirim` ASC, `id` ASC",
					array($range['awal'], $range['akhir'])
				)->result();
			}

			$out = array();
			$no = 1;
			$grand_total = 0;
			foreach ($rows as $r) {
				$qty   = persediaan_parse_angka(isset($r->jumlah) ? $r->jumlah : 0);
				$harga = persediaan_parse_angka(isset($r->harga_satuan) ? $r->harga_satuan : 0);
				$total = $qty * $harga;
				$grand_total += $total;
				$out[] = array(
					'no' => $no++,
					'tgl' => isset($r->tgl_jual) ? $r->tgl_jual : '',
					'nmrkirim' => isset($r->nmrkirim) ? $r->nmrkirim : '',
					'nama_barang' => isset($r->nama_barang) ? $r->nama_barang : '',
					'konsumen_nama' => isset($r->konsumen_nama) ? $r->konsumen_nama : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($r->satuan) ? $r->satuan : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
				);
			}
			persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => $out, 'grand_total' => $grand_total, 'grand_total_tampil' => number_format($grand_total, 0, ',', '.')));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail penjualan barang: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail penjualan barang: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX: detail penjualan jasa (tbl_penjualan WHERE barang_jasa = 'jasa') untuk bulan terpilih.
	 */
	public function ajax_rekap_detail_penjualan_jasa()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				persediaan_ajax_json_output($this, $parsed);
				return;
			}
			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);

			if (!$this->db->table_exists('tbl_penjualan')) {
				persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => array(), 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$kolom_barang_jasa = $this->db->field_exists('barang_jasa', 'tbl_penjualan');
			if ($kolom_barang_jasa) {
				$rows = $this->db->query(
					"SELECT `tgl_jual`, `nmrkirim`, `nama_barang`, `jumlah`, `satuan`, `harga_satuan`, `konsumen_nama`
					 FROM `tbl_penjualan`
					 WHERE `tgl_jual` BETWEEN ? AND ? AND `barang_jasa` = 'jasa'
					 ORDER BY `tgl_jual` ASC, `nmrkirim` ASC, `id` ASC",
					array($range['awal'], $range['akhir'])
				)->result();
			} else {
				$rows = array();
			}

			$out = array();
			$no = 1;
			$grand_total = 0;
			foreach ($rows as $r) {
				$qty   = persediaan_parse_angka(isset($r->jumlah) ? $r->jumlah : 0);
				$harga = persediaan_parse_angka(isset($r->harga_satuan) ? $r->harga_satuan : 0);
				$total = $qty * $harga;
				$grand_total += $total;
				$out[] = array(
					'no' => $no++,
					'tgl' => isset($r->tgl_jual) ? $r->tgl_jual : '',
					'nmrkirim' => isset($r->nmrkirim) ? $r->nmrkirim : '',
					'nama_barang' => isset($r->nama_barang) ? $r->nama_barang : '',
					'konsumen_nama' => isset($r->konsumen_nama) ? $r->konsumen_nama : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($r->satuan) ? $r->satuan : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
				);
			}
			persediaan_ajax_json_output($this, array('ok' => true, 'bulan' => $bulan, 'rows' => $out, 'grand_total' => $grand_total, 'grand_total_tampil' => number_format($grand_total, 0, ',', '.')));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail penjualan jasa: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memuat detail penjualan jasa: ' . $e->getMessage()));
		}
	}

	public function ajax_rekap_detail_pembelian_jasa_serverside()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				$this->datatables_json_output(array(
					'draw' => 0,
					'recordsTotal' => 0,
					'recordsFiltered' => 0,
					'data' => array(),
					'ok' => false,
					'message' => isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.',
				));
				return;
			}

			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);
			if (!$this->db->table_exists('tbl_pembelian_jasa')) {
				$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => true, 'bulan' => $bulan, 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$rows = $this->db->query(
				"SELECT `tgl_po`, `spop`, `uraian`, `jumlah`, `satuan`, `harga_satuan`, `supplier_nama`, `konsumen`
				 FROM `tbl_pembelian_jasa`
				 WHERE `tgl_po` BETWEEN ? AND ?
				 ORDER BY `tgl_po` ASC, `spop` ASC, `id` ASC",
				array($range['awal'], $range['akhir'])
			)->result_array();

			$mapped = array();
			$grand_total = 0;
			foreach ($rows as $idx => $row) {
				$qty = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
				$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
				$total = $qty * $harga;
				$grand_total += $total;
				$mapped[] = array(
					'no' => $idx + 1,
					'tgl' => isset($row['tgl_po']) ? $row['tgl_po'] : '',
					'spop' => isset($row['spop']) ? $row['spop'] : '',
					'uraian' => isset($row['uraian']) ? $row['uraian'] : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($row['satuan']) ? $row['satuan'] : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
					'supplier_nama' => isset($row['supplier_nama']) ? $row['supplier_nama'] : '',
					'konsumen' => isset($row['konsumen']) ? $row['konsumen'] : '',
				);
			}

			$request = $this->get_datatables_request(1);
			$filtered = $this->datatables_slice_rows(
				$mapped,
				array('tgl', 'spop', 'uraian', 'jumlah_tampil', 'satuan', 'harga_satuan_tampil', 'total_tampil', 'supplier_nama', 'konsumen'),
				array(
					0 => array('field' => 'no', 'numeric' => true),
					1 => array('field' => 'tgl', 'numeric' => false),
					2 => array('field' => 'spop', 'numeric' => false),
					3 => array('field' => 'uraian', 'numeric' => false),
					4 => array('field' => 'jumlah', 'numeric' => true),
					5 => array('field' => 'satuan', 'numeric' => false),
					6 => array('field' => 'harga_satuan', 'numeric' => true),
					7 => array('field' => 'total', 'numeric' => true),
					8 => array('field' => 'supplier_nama', 'numeric' => false),
					9 => array('field' => 'konsumen', 'numeric' => false),
				),
				$request
			);

			$this->datatables_json_output(array(
				'draw' => $request['draw'],
				'recordsTotal' => $filtered['recordsTotal'],
				'recordsFiltered' => $filtered['recordsFiltered'],
				'data' => array_values($filtered['rows']),
				'ok' => true,
				'bulan' => $bulan,
				'grand_total' => $grand_total,
				'grand_total_tampil' => number_format($grand_total, 0, ',', '.'),
			));
		} catch (Exception $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail pembelian jasa: ' . $e->getMessage()));
		} catch (Throwable $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail pembelian jasa: ' . $e->getMessage()));
		}
	}

	public function excel_rekap_detail_pembelian_jasa()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		$this->load->helper('persediaan_display');
		$parsed = $this->parse_bulan_rekap_input();
		if (!$parsed['ok']) {
			show_error(isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.', 400);
			return;
		}

		$bulan = $parsed['bulan'];
		$range = $this->get_bulan_date_range($bulan);
		$rows = array();
		$grand_total = 0;
		if ($this->db->table_exists('tbl_pembelian_jasa')) {
			$rows = $this->db->query(
				"SELECT `tgl_po`, `spop`, `uraian`, `jumlah`, `satuan`, `harga_satuan`, `supplier_nama`, `konsumen`
				 FROM `tbl_pembelian_jasa`
				 WHERE `tgl_po` BETWEEN ? AND ?
				 ORDER BY `tgl_po` ASC, `spop` ASC, `id` ASC",
				array($range['awal'], $range['akhir'])
			)->result_array();
		}

		$waktu_klik = date('Y-m-d_H-i-s');
		$namaFile = 'Detail_Pembelian_Jasa_Persediaan_' . $bulan . '_' . $waktu_klik . '.xls';
		header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $namaFile . '"');
		header('Pragma: no-cache');
		header('Expires: 0');

		echo '<html><head><meta charset="UTF-8"><style>';
		echo 'body{font-family:Arial,sans-serif;font-size:12px;color:#222;}';
		echo 'table{border-collapse:collapse;width:100%;margin-top:10px;}';
		echo 'th,td{border:1px solid #c9d2dc;padding:6px 8px;vertical-align:top;}';
		echo 'th{background:#0d6efd;color:#fff;font-weight:bold;text-align:center;}';
		echo 'tr:nth-child(even) td{background:#f8fbff;}';
		echo '.text-right{text-align:right;}';
		echo '.title{font-size:16px;font-weight:bold;margin-bottom:4px;}';
		echo '.subtitle{color:#555;margin-bottom:8px;}';
		echo '.total-row td{font-weight:bold;background:#eef4ff;}';
		echo '</style></head><body>';
		echo '<div class="title">Detail Pembelian Jasa Persediaan</div>';
		echo '<div class="subtitle">Bulan: ' . htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8') . '</div>';
		echo '<table>';
		echo '<thead><tr>';
		echo '<th>No</th><th>Tanggal</th><th>SPOP</th><th>Uraian</th><th class="text-right">Jumlah</th><th>Satuan</th><th class="text-right">Harga Satuan</th><th class="text-right">Total</th><th>Supplier</th><th>Konsumen/Unit</th>';
		echo '</tr></thead><tbody>';
		$no = 0;
		foreach ($rows as $row) {
			$qty = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
			$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
			$total = $qty * $harga;
			$grand_total += $total;
			$no++;
			echo '<tr>';
			echo '<td>' . $no . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['tgl_po']) ? $row['tgl_po'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['spop']) ? $row['spop'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['uraian']) ? $row['uraian'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($qty, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['satuan']) ? $row['satuan'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($harga, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['supplier_nama']) ? $row['supplier_nama'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['konsumen']) ? $row['konsumen'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '</tr>';
		}
		echo '</tbody>';
		echo '<tfoot><tr class="total-row">';
		echo '<td colspan="7" class="text-right">Grand Total</td>';
		echo '<td class="text-right">' . htmlspecialchars(number_format($grand_total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
		echo '<td colspan="2"></td>';
		echo '</tr></tfoot>';
		echo '</table>';
		echo '</body></html>';
		exit();
	}

	public function ajax_rekap_detail_penjualan_barang_serverside()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				$this->datatables_json_output(array(
					'draw' => 0,
					'recordsTotal' => 0,
					'recordsFiltered' => 0,
					'data' => array(),
					'ok' => false,
					'message' => isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.',
				));
				return;
			}

			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);
			if (!$this->db->table_exists('tbl_penjualan')) {
				$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => true, 'bulan' => $bulan, 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$kolom_barang_jasa = $this->db->field_exists('barang_jasa', 'tbl_penjualan');
			if ($kolom_barang_jasa) {
				$rows = $this->db->query(
					"SELECT `tgl_jual`, `nmrkirim`, `nama_barang`, `jumlah`, `satuan`, `harga_satuan`, `konsumen_nama`
					 FROM `tbl_penjualan`
					 WHERE `tgl_jual` BETWEEN ? AND ? AND (`barang_jasa` IS NULL OR `barang_jasa` <> 'jasa')
					 ORDER BY `tgl_jual` ASC, `nmrkirim` ASC, `id` ASC",
					array($range['awal'], $range['akhir'])
				)->result_array();
			} else {
				$rows = $this->db->query(
					"SELECT `tgl_jual`, `nmrkirim`, `nama_barang`, `jumlah`, `satuan`, `harga_satuan`, `konsumen_nama`
					 FROM `tbl_penjualan`
					 WHERE `tgl_jual` BETWEEN ? AND ?
					 ORDER BY `tgl_jual` ASC, `nmrkirim` ASC, `id` ASC",
					array($range['awal'], $range['akhir'])
				)->result_array();
			}

			$mapped = array();
			$grand_total = 0;
			foreach ($rows as $idx => $row) {
				$qty = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
				$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
				$total = $qty * $harga;
				$grand_total += $total;
				$mapped[] = array(
					'no' => $idx + 1,
					'tgl' => isset($row['tgl_jual']) ? $row['tgl_jual'] : '',
					'nmrkirim' => isset($row['nmrkirim']) ? $row['nmrkirim'] : '',
					'nama_barang' => isset($row['nama_barang']) ? $row['nama_barang'] : '',
					'konsumen_nama' => isset($row['konsumen_nama']) ? $row['konsumen_nama'] : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($row['satuan']) ? $row['satuan'] : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
				);
			}

			$request = $this->get_datatables_request(1);
			$filtered = $this->datatables_slice_rows(
				$mapped,
				array('tgl', 'nmrkirim', 'nama_barang', 'konsumen_nama', 'jumlah_tampil', 'satuan', 'harga_satuan_tampil', 'total_tampil'),
				array(
					0 => array('field' => 'no', 'numeric' => true),
					1 => array('field' => 'tgl', 'numeric' => false),
					2 => array('field' => 'nmrkirim', 'numeric' => false),
					3 => array('field' => 'nama_barang', 'numeric' => false),
					4 => array('field' => 'konsumen_nama', 'numeric' => false),
					5 => array('field' => 'jumlah', 'numeric' => true),
					6 => array('field' => 'satuan', 'numeric' => false),
					7 => array('field' => 'harga_satuan', 'numeric' => true),
					8 => array('field' => 'total', 'numeric' => true),
				),
				$request
			);

			$this->datatables_json_output(array(
				'draw' => $request['draw'],
				'recordsTotal' => $filtered['recordsTotal'],
				'recordsFiltered' => $filtered['recordsFiltered'],
				'data' => array_values($filtered['rows']),
				'ok' => true,
				'bulan' => $bulan,
				'grand_total' => $grand_total,
				'grand_total_tampil' => number_format($grand_total, 0, ',', '.'),
			));
		} catch (Exception $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail penjualan barang: ' . $e->getMessage()));
		} catch (Throwable $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail penjualan barang: ' . $e->getMessage()));
		}
	}

	public function excel_rekap_detail_penjualan_barang()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		$this->load->helper('persediaan_display');
		$parsed = $this->parse_bulan_rekap_input();
		if (!$parsed['ok']) {
			show_error(isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.', 400);
			return;
		}

		$bulan = $parsed['bulan'];
		$range = $this->get_bulan_date_range($bulan);
		$rows = array();
		$grand_total = 0;
		if ($this->db->table_exists('tbl_penjualan')) {
			$kolom_barang_jasa = $this->db->field_exists('barang_jasa', 'tbl_penjualan');
			if ($kolom_barang_jasa) {
				$rows = $this->db->query(
					"SELECT `tgl_jual`, `nmrkirim`, `nama_barang`, `jumlah`, `satuan`, `harga_satuan`, `konsumen_nama`
					 FROM `tbl_penjualan`
					 WHERE `tgl_jual` BETWEEN ? AND ? AND (`barang_jasa` IS NULL OR `barang_jasa` <> 'jasa')
					 ORDER BY `tgl_jual` ASC, `nmrkirim` ASC, `id` ASC",
					array($range['awal'], $range['akhir'])
				)->result_array();
			} else {
				$rows = $this->db->query(
					"SELECT `tgl_jual`, `nmrkirim`, `nama_barang`, `jumlah`, `satuan`, `harga_satuan`, `konsumen_nama`
					 FROM `tbl_penjualan`
					 WHERE `tgl_jual` BETWEEN ? AND ?
					 ORDER BY `tgl_jual` ASC, `nmrkirim` ASC, `id` ASC",
					array($range['awal'], $range['akhir'])
				)->result_array();
			}
		}

		$waktu_klik = date('Y-m-d_H-i-s');
		$namaFile = 'Detail_Penjualan_Barang_Persediaan_' . $bulan . '_' . $waktu_klik . '.xls';
		header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $namaFile . '"');
		header('Pragma: no-cache');
		header('Expires: 0');

		echo '<html><head><meta charset="UTF-8"><style>';
		echo 'body{font-family:Arial,sans-serif;font-size:12px;color:#222;}';
		echo 'table{border-collapse:collapse;width:100%;margin-top:10px;}';
		echo 'th,td{border:1px solid #c9d2dc;padding:6px 8px;vertical-align:top;}';
		echo 'th{background:#0d6efd;color:#fff;font-weight:bold;text-align:center;}';
		echo 'tr:nth-child(even) td{background:#f8fbff;}';
		echo '.text-right{text-align:right;}';
		echo '.title{font-size:16px;font-weight:bold;margin-bottom:4px;}';
		echo '.subtitle{color:#555;margin-bottom:8px;}';
		echo '.total-row td{font-weight:bold;background:#eef4ff;}';
		echo '</style></head><body>';
		echo '<div class="title">Detail Penjualan Barang Persediaan</div>';
		echo '<div class="subtitle">Bulan: ' . htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8') . '</div>';
		echo '<table>';
		echo '<thead><tr>';
		echo '<th>No</th><th>Tanggal</th><th>No. Kirim</th><th>Nama Barang</th><th>Konsumen</th><th class="text-right">Jumlah</th><th>Satuan</th><th class="text-right">Harga Satuan</th><th class="text-right">Total</th>';
		echo '</tr></thead><tbody>';
		$no = 0;
		foreach ($rows as $row) {
			$qty = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
			$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
			$total = $qty * $harga;
			$grand_total += $total;
			$no++;
			echo '<tr>';
			echo '<td>' . $no . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['tgl_jual']) ? $row['tgl_jual'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['nmrkirim']) ? $row['nmrkirim'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['nama_barang']) ? $row['nama_barang'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['konsumen_nama']) ? $row['konsumen_nama'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($qty, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['satuan']) ? $row['satuan'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($harga, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '</tr>';
		}
		echo '</tbody>';
		echo '<tfoot><tr class="total-row">';
		echo '<td colspan="8" class="text-right">Grand Total</td>';
		echo '<td class="text-right">' . htmlspecialchars(number_format($grand_total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
		echo '</tr></tfoot>';
		echo '</table>';
		echo '</body></html>';
		exit();
	}

	public function ajax_rekap_detail_penjualan_jasa_serverside()
	{
		$this->load->helper('persediaan_display');
		try {
			$parsed = $this->parse_bulan_rekap_input();
			if (!$parsed['ok']) {
				$this->datatables_json_output(array(
					'draw' => 0,
					'recordsTotal' => 0,
					'recordsFiltered' => 0,
					'data' => array(),
					'ok' => false,
					'message' => isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.',
				));
				return;
			}

			$bulan = $parsed['bulan'];
			$range = $this->get_bulan_date_range($bulan);
			if (!$this->db->table_exists('tbl_penjualan')) {
				$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => true, 'bulan' => $bulan, 'grand_total' => 0, 'grand_total_tampil' => '0'));
				return;
			}

			$kolom_barang_jasa = $this->db->field_exists('barang_jasa', 'tbl_penjualan');
			if ($kolom_barang_jasa) {
				$rows = $this->db->query(
					"SELECT `tgl_jual`, `nmrkirim`, `nama_barang`, `jumlah`, `satuan`, `harga_satuan`, `konsumen_nama`
					 FROM `tbl_penjualan`
					 WHERE `tgl_jual` BETWEEN ? AND ? AND `barang_jasa` = 'jasa'
					 ORDER BY `tgl_jual` ASC, `nmrkirim` ASC, `id` ASC",
					array($range['awal'], $range['akhir'])
				)->result_array();
			} else {
				$rows = array();
			}

			$mapped = array();
			$grand_total = 0;
			foreach ($rows as $idx => $row) {
				$qty = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
				$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
				$total = $qty * $harga;
				$grand_total += $total;
				$mapped[] = array(
					'no' => $idx + 1,
					'tgl' => isset($row['tgl_jual']) ? $row['tgl_jual'] : '',
					'nmrkirim' => isset($row['nmrkirim']) ? $row['nmrkirim'] : '',
					'nama_barang' => isset($row['nama_barang']) ? $row['nama_barang'] : '',
					'konsumen_nama' => isset($row['konsumen_nama']) ? $row['konsumen_nama'] : '',
					'jumlah' => $qty,
					'jumlah_tampil' => number_format($qty, 0, ',', '.'),
					'satuan' => isset($row['satuan']) ? $row['satuan'] : '',
					'harga_satuan' => $harga,
					'harga_satuan_tampil' => number_format($harga, 0, ',', '.'),
					'total' => $total,
					'total_tampil' => number_format($total, 0, ',', '.'),
				);
			}

			$request = $this->get_datatables_request(1);
			$filtered = $this->datatables_slice_rows(
				$mapped,
				array('tgl', 'nmrkirim', 'nama_barang', 'konsumen_nama', 'jumlah_tampil', 'satuan', 'harga_satuan_tampil', 'total_tampil'),
				array(
					0 => array('field' => 'no', 'numeric' => true),
					1 => array('field' => 'tgl', 'numeric' => false),
					2 => array('field' => 'nmrkirim', 'numeric' => false),
					3 => array('field' => 'nama_barang', 'numeric' => false),
					4 => array('field' => 'konsumen_nama', 'numeric' => false),
					5 => array('field' => 'jumlah', 'numeric' => true),
					6 => array('field' => 'satuan', 'numeric' => false),
					7 => array('field' => 'harga_satuan', 'numeric' => true),
					8 => array('field' => 'total', 'numeric' => true),
				),
				$request
			);

			$this->datatables_json_output(array(
				'draw' => $request['draw'],
				'recordsTotal' => $filtered['recordsTotal'],
				'recordsFiltered' => $filtered['recordsFiltered'],
				'data' => array_values($filtered['rows']),
				'ok' => true,
				'bulan' => $bulan,
				'grand_total' => $grand_total,
				'grand_total_tampil' => number_format($grand_total, 0, ',', '.'),
			));
		} catch (Exception $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail penjualan jasa: ' . $e->getMessage()));
		} catch (Throwable $e) {
			$this->datatables_json_output(array('draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => array(), 'ok' => false, 'message' => 'Gagal memuat detail penjualan jasa: ' . $e->getMessage()));
		}
	}

	public function excel_rekap_detail_penjualan_jasa()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		$this->load->helper('persediaan_display');
		$parsed = $this->parse_bulan_rekap_input();
		if (!$parsed['ok']) {
			show_error(isset($parsed['message']) ? $parsed['message'] : 'Bulan rekap tidak valid.', 400);
			return;
		}

		$bulan = $parsed['bulan'];
		$range = $this->get_bulan_date_range($bulan);
		$rows = array();
		$grand_total = 0;
		if ($this->db->table_exists('tbl_penjualan') && $this->db->field_exists('barang_jasa', 'tbl_penjualan')) {
			$rows = $this->db->query(
				"SELECT `tgl_jual`, `nmrkirim`, `nama_barang`, `jumlah`, `satuan`, `harga_satuan`, `konsumen_nama`
				 FROM `tbl_penjualan`
				 WHERE `tgl_jual` BETWEEN ? AND ? AND `barang_jasa` = 'jasa'
				 ORDER BY `tgl_jual` ASC, `nmrkirim` ASC, `id` ASC",
				array($range['awal'], $range['akhir'])
			)->result_array();
		}

		$waktu_klik = date('Y-m-d_H-i-s');
		$namaFile = 'Detail_Penjualan_Jasa_Persediaan_' . $bulan . '_' . $waktu_klik . '.xls';
		header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $namaFile . '"');
		header('Pragma: no-cache');
		header('Expires: 0');

		echo '<html><head><meta charset="UTF-8"><style>';
		echo 'body{font-family:Arial,sans-serif;font-size:12px;color:#222;}';
		echo 'table{border-collapse:collapse;width:100%;margin-top:10px;}';
		echo 'th,td{border:1px solid #c9d2dc;padding:6px 8px;vertical-align:top;}';
		echo 'th{background:#0d6efd;color:#fff;font-weight:bold;text-align:center;}';
		echo 'tr:nth-child(even) td{background:#f8fbff;}';
		echo '.text-right{text-align:right;}';
		echo '.title{font-size:16px;font-weight:bold;margin-bottom:4px;}';
		echo '.subtitle{color:#555;margin-bottom:8px;}';
		echo '.total-row td{font-weight:bold;background:#eef4ff;}';
		echo '</style></head><body>';
		echo '<div class="title">Detail Penjualan Jasa Persediaan</div>';
		echo '<div class="subtitle">Bulan: ' . htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8') . '</div>';
		echo '<table>';
		echo '<thead><tr>';
		echo '<th>No</th><th>Tanggal</th><th>No. Kirim</th><th>Nama Barang/Jasa</th><th>Konsumen</th><th class="text-right">Jumlah</th><th>Satuan</th><th class="text-right">Harga Satuan</th><th class="text-right">Total</th>';
		echo '</tr></thead><tbody>';
		$no = 0;
		foreach ($rows as $row) {
			$qty = persediaan_parse_angka(isset($row['jumlah']) ? $row['jumlah'] : 0);
			$harga = persediaan_parse_angka(isset($row['harga_satuan']) ? $row['harga_satuan'] : 0);
			$total = $qty * $harga;
			$grand_total += $total;
			$no++;
			echo '<tr>';
			echo '<td>' . $no . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['tgl_jual']) ? $row['tgl_jual'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['nmrkirim']) ? $row['nmrkirim'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['nama_barang']) ? $row['nama_barang'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['konsumen_nama']) ? $row['konsumen_nama'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($qty, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td>' . htmlspecialchars(isset($row['satuan']) ? $row['satuan'] : '', ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($harga, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '<td class="text-right">' . htmlspecialchars(number_format($total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
			echo '</tr>';
		}
		echo '</tbody>';
		echo '<tfoot><tr class="total-row">';
		echo '<td colspan="8" class="text-right">Grand Total</td>';
		echo '<td class="text-right">' . htmlspecialchars(number_format($grand_total, 0, ',', '.'), ENT_QUOTES, 'UTF-8') . '</td>';
		echo '</tr></tfoot>';
		echo '</table>';
		echo '</body></html>';
		exit();
	}

	private function get_tanggal_rekap_dari_bulan($bulan)
	{
		$ts = strtotime($bulan . '-01');
		if ($ts === false) {
			return date('Y-m-01');
		}
		return date('Y-m-01', $ts);
	}

	private function get_urutan_nama_rekap()
	{
		$utama = array(
			'Sediaan Awal',
			'Pembelian PU',
			'Pembelian Cetak',
			'Pembelian Grafikita',
			'TUJ',
			'Sediaan Akhir',
			'BPP',
		);
		foreach ($this->get_rekap_breakdown_config() as $cfg) {
			$utama[] = $cfg['nama'];
		}
		return $utama;
	}

	/**
	 * Record 8–21: nama tampilan + kolom persediaan (jumlah kolom bulan terpilih).
	 */
	private function get_rekap_breakdown_config()
	{
		return array(
			array('nama' => '(Cetak)', 'kolom' => 'cetak'),
			array('nama' => '(Cetak Grafikita)', 'kolom' => 'grafikita'),
			array('nama' => '(Sekret)', 'kolom' => 'sekret'),
			array('nama' => '(medis)', 'kolom' => 'medis'),
			array('nama' => '(PPBMP )', 'kolom' => 'ppbmp'),
			array('nama' => '(Dinas & Umum )', 'kolom' => 'dinas_umum'),
			array('nama' => '( Rsud )', 'kolom' => 'atk_rsud'),
			array('nama' => '( Siiplah&Bosda)', 'kolom' => 'siiplah_bosda'),
			array('nama' => '(Alat dan Bahan KBS)', 'kolom' => 'ppbmp_kbs'),
			array('nama' => '(KBS PPBMP)', 'kolom' => 'ppbmp_kbs'),
			array('nama' => '(Sembako)', 'kolom' => 'sembako'),
			array('nama' => '(P.samya) FC', 'kolom' => 'fc_psamya'),
			array('nama' => '(Gose) FC', 'kolom' => 'fc_gose'),
			array('nama' => '(Manding) FC', 'kolom' => 'fc_manding'),
		);
	}

	private function get_persediaan_rekap_rows($bulan)
	{
		$this->load->helper('persediaan_display');
		if (!$this->db->table_exists('persediaan_rekap_view')) {
			throw new Exception('Tabel persediaan_rekap_view tidak ditemukan di database.');
		}

		$tanggal_rekap = $this->get_tanggal_rekap_dari_bulan($bulan);
		$urutan = $this->get_urutan_nama_rekap();
		$order_sql = implode(',', array_map(function ($n) {
			return $this->db->escape($n);
		}, $urutan));

		$list = persediaan_rekap_db_query(
			$this,
			"SELECT `nama_rekap`, `nominal` FROM `persediaan_rekap_view`
			WHERE `tanggal_rekap`=?
			ORDER BY FIELD(`nama_rekap`, " . $order_sql . "), `id` ASC",
			array($tanggal_rekap)
		)->result();

		$nama_breakdown = array();
		foreach ($this->get_rekap_breakdown_config() as $cfg) {
			$nama_breakdown[] = $cfg['nama'];
		}

		$items = array();
		$no = 1;
		$total_detail = 0;
		foreach ($list as $row) {
			$nominal_angka = persediaan_parse_angka($row->nominal);
			if (in_array($row->nama_rekap, $nama_breakdown, true)) {
				$total_detail += $nominal_angka;
			}
			$items[] = array(
				'nomor' => $no++,
				'deskripsi' => $row->nama_rekap,
				'nominal' => $nominal_angka,
				'nominal_tampil' => number_format($nominal_angka, 0, ',', '.'),
				'is_breakdown' => in_array($row->nama_rekap, $nama_breakdown, true),
			);
		}

		return array(
			'items' => $items,
			'total_detail' => $total_detail,
			'total_detail_tampil' => number_format($total_detail, 0, ',', '.'),
		);
	}

	/**
	 * Jumlah Σ(kolom) untuk semua record persediaan pada tanggal_beli tertentu.
	 */
	private function sum_persediaan_kolom($tanggal_beli, $nama_kolom)
	{
		$this->load->helper('persediaan_display');
		$db_col = persediaan_resolve_db_field_name($this, $nama_kolom);
		if (!$this->db->field_exists($db_col, 'persediaan')) {
			return 0;
		}

		$rows = persediaan_rekap_db_query(
			$this,
			"SELECT `" . $db_col . "` AS val FROM `persediaan` WHERE `tanggal_beli`=?",
			array($tanggal_beli)
		)->result();

		$total = 0;
		foreach ($rows as $r) {
			$total += persediaan_parse_angka($r->val);
		}
		return $total;
	}

	private function tally_rekap_upsert(&$insert_count, &$update_count, $aksi)
	{
		if ($aksi === 'insert') {
			$insert_count++;
		} elseif ($aksi === 'update') {
			$update_count++;
		}
	}

	/**
	 * Jumlah Σ(kolom × hpp) untuk semua record persediaan pada tanggal_beli tertentu.
	 */
	private function sum_persediaan_kolom_kali_hpp($tanggal_beli, $nama_kolom)
	{
		$this->load->helper('persediaan_display');
		$db_col = persediaan_resolve_db_field_name($this, $nama_kolom);
		if (!$this->db->field_exists($db_col, 'persediaan')) {
			return 0;
		}

		$rows = persediaan_rekap_db_query(
			$this,
			"SELECT `" . $db_col . "` AS val, `hpp` FROM `persediaan` WHERE `tanggal_beli`=?",
			array($tanggal_beli)
		)->result();

		$total = 0;
		foreach ($rows as $r) {
			$total += persediaan_parse_angka($r->val) * persediaan_parse_angka($r->hpp);
		}
		return $total;
	}

	/**
	 * Total nilai_persediaan bulan terpilih (Σ nilai_persediaan × hpp per record).
	 */
	private function sum_persediaan_nilai_kali_hpp($tanggal_beli)
	{
		$this->load->helper('persediaan_display');
		if (!$this->db->field_exists('nilai_persediaan', 'persediaan')) {
			return 0;
		}
		$rows = persediaan_rekap_db_query(
			$this,
			"SELECT `nilai_persediaan`, `hpp` FROM `persediaan` WHERE `tanggal_beli`=?",
			array($tanggal_beli)
		)->result();

		$total = 0;
		foreach ($rows as $r) {
			$total += persediaan_parse_angka($r->nilai_persediaan) * persediaan_parse_angka($r->hpp);
		}
		return $total;
	}

	/**
	 * Total nilai_persediaan bulan terpilih (tanpa dikali hpp lagi).
	 */
	private function sum_persediaan_nilai_persediaan($tanggal_beli)
	{
		$this->load->helper('persediaan_display');
		if (!$this->db->field_exists('nilai_persediaan', 'persediaan')) {
			return 0;
		}
		$rows = persediaan_rekap_db_query(
			$this,
			"SELECT `nilai_persediaan` FROM `persediaan` WHERE `tanggal_beli`=?",
			array($tanggal_beli)
		)->result();

		$total = 0;
		foreach ($rows as $r) {
			$total += persediaan_parse_angka($r->nilai_persediaan);
		}
		return $total;
	}

	private function upsert_persediaan_rekap_baris($tanggal_rekap, $nama_rekap, $nominal, $keterangan, &$next_id)
	{
		$this->load->helper('persediaan_display');

		if (!$this->db->table_exists('persediaan_rekap_view')) {
			throw new Exception('Tabel persediaan_rekap_view tidak ditemukan di database server.');
		}

		$view_fields = persediaan_rekap_view_list_fields($this);

		$existing = persediaan_rekap_db_query(
			$this,
			"SELECT `id` FROM `persediaan_rekap_view` WHERE `tanggal_rekap`=? AND `nama_rekap`=? LIMIT 1",
			array($tanggal_rekap, $nama_rekap)
		)->row();

		$nominal_tampil = $this->format_angka_persediaan($nominal);

		if ($existing) {
			$upd = array('nominal' => $nominal_tampil);
			if (in_array('keterangan', $view_fields, true)) {
				$upd['keterangan'] = $keterangan;
			}
			$this->db->where('id', (int) $existing->id);
			if (!$this->db->update('persediaan_rekap_view', $upd)) {
				throw new Exception(persediaan_rekap_db_error_message($this, 'Update baris rekap "' . $nama_rekap . '" gagal'));
			}
			return 'update';
		}

		$data_insert = array(
			'tanggal_rekap' => $tanggal_rekap,
			'nama_rekap' => $nama_rekap,
			'nominal' => $nominal_tampil,
		);
		if (in_array('keterangan', $view_fields, true)) {
			$data_insert['keterangan'] = $keterangan;
		}

		if (!persediaan_rekap_view_uses_auto_increment_id($this) && in_array('id', $view_fields, true)) {
			$data_insert['id'] = $next_id++;
		}

		$uuid_col = persediaan_rekap_view_uuid_column($this);
		if ($uuid_col) {
			$this->db->set($uuid_col, "REPLACE(UUID(),'-','')", false);
		}

		if (!$this->db->insert('persediaan_rekap_view', $data_insert)) {
			throw new Exception(persediaan_rekap_db_error_message($this, 'Insert baris rekap "' . $nama_rekap . '" gagal'));
		}
		return 'insert';
	}

	private function get_next_id_persediaan_rekap_view()
	{
		$this->load->helper('persediaan_display');
		if (persediaan_rekap_view_uses_auto_increment_id($this)) {
			return 0;
		}
		$row_max = persediaan_rekap_db_query($this, "SELECT MAX(`id`) AS max_id FROM `persediaan_rekap_view`")->row();
		return $row_max && $row_max->max_id ? ((int) $row_max->max_id + 1) : 1;
	}

	private function get_nominal_rekap_baris($tanggal_rekap, $nama_rekap)
	{
		$this->load->helper('persediaan_display');
		$row = persediaan_rekap_db_query(
			$this,
			"SELECT `nominal` FROM `persediaan_rekap_view` WHERE `tanggal_rekap`=? AND `nama_rekap`=? LIMIT 1",
			array($tanggal_rekap, $nama_rekap)
		)->row();
		if (!$row) {
			return 0;
		}
		return persediaan_parse_angka($row->nominal);
	}

	/**
	 * Satu langkah rekalkulasi rekap (untuk progress AJAX).
	 */
	private function sync_persediaan_rekap_step($bulan, $step)
	{
		$this->load->helper('persediaan_display');

		$tanggal_rekap = $this->get_tanggal_rekap_dari_bulan($bulan);
		$tanggal_beli_bulan_ini = $tanggal_rekap;
		$tanggal_beli_bulan_lalu = date('Y-m-01', strtotime('-1 month', strtotime($tanggal_rekap)));
		$next_id = $this->get_next_id_persediaan_rekap_view();
		$total_steps = $this->get_rekap_total_steps();

		$nominal = 0;
		$nama_rekap = '';
		$keterangan = '';
		$info_proses = '';

		if ($step === 1) {
			$nama_rekap = 'Sediaan Awal';
			$nominal = $this->sum_persediaan_nilai_persediaan($tanggal_beli_bulan_lalu);
			$keterangan = 'Rekalkulasi: total nilai_persediaan bulan ' . $tanggal_beli_bulan_lalu;
			$info_proses = 'Menghitung total nilai persediaan bulan sebelumnya';
		} elseif ($step === 2) {
			$nama_rekap = 'Pembelian PU';
			$nominal = $this->sum_persediaan_kolom_kali_hpp($tanggal_beli_bulan_ini, 'dinas_umum');
			$keterangan = 'Rekalkulasi: sum(dinas_umum * hpp) bulan ' . $tanggal_beli_bulan_ini;
			$info_proses = 'Menghitung sum(dinas_umum × hpp)';
		} elseif ($step === 3) {
			$nama_rekap = 'Pembelian Cetak';
			$nominal = $this->sum_persediaan_kolom_kali_hpp($tanggal_beli_bulan_ini, 'cetak');
			$keterangan = 'Rekalkulasi: sum(cetak * hpp) bulan ' . $tanggal_beli_bulan_ini;
			$info_proses = 'Menghitung sum(cetak × hpp)';
		} elseif ($step === 4) {
			$nama_rekap = 'Pembelian Grafikita';
			$nominal = $this->sum_persediaan_kolom_kali_hpp($tanggal_beli_bulan_ini, 'grafikita');
			$keterangan = 'Rekalkulasi: sum(grafikita * hpp) bulan ' . $tanggal_beli_bulan_ini;
			$info_proses = 'Menghitung sum(grafikita × hpp)';
		} elseif ($step === 5) {
			$nama_rekap = 'TUJ';
			$sa = $this->get_nominal_rekap_baris($tanggal_rekap, 'Sediaan Awal');
			$pu = $this->get_nominal_rekap_baris($tanggal_rekap, 'Pembelian PU');
			$cetak = $this->get_nominal_rekap_baris($tanggal_rekap, 'Pembelian Cetak');
			$graf = $this->get_nominal_rekap_baris($tanggal_rekap, 'Pembelian Grafikita');
			$nominal = $sa + $cetak + $pu + $graf;
			$keterangan = 'Rekalkulasi: Sediaan Awal + Pembelian Cetak + Pembelian PU + Pembelian Grafikita';
			$info_proses = 'Menjumlahkan Sediaan Awal + Pembelian Cetak + PU + Grafikita';
		} elseif ($step === 6) {
			$nama_rekap = 'Sediaan Akhir';
			$nominal = $this->sum_persediaan_nilai_persediaan($tanggal_beli_bulan_ini);
			$keterangan = 'Rekalkulasi: total nilai_persediaan bulan ' . $tanggal_beli_bulan_ini;
			$info_proses = 'Menghitung total nilai persediaan bulan terpilih';
		} elseif ($step === 7) {
			$nama_rekap = 'BPP';
			$tuj = $this->get_nominal_rekap_baris($tanggal_rekap, 'TUJ');
			$akhir = $this->get_nominal_rekap_baris($tanggal_rekap, 'Sediaan Akhir');
			$nominal = $tuj - $akhir;
			$keterangan = 'Rekalkulasi: TUJ - Sediaan Akhir';
			$info_proses = 'Menghitung TUJ dikurangi Sediaan Akhir';
		} else {
			$idx = $step - 8;
			$breakdown = $this->get_rekap_breakdown_config();
			if (!isset($breakdown[$idx])) {
				return array('ok' => false, 'message' => 'Langkah rekalkulasi tidak ditemukan.');
			}
			$cfg = $breakdown[$idx];
			$nama_rekap = $cfg['nama'];
			$nominal = $this->sum_persediaan_kolom($tanggal_beli_bulan_ini, $cfg['kolom']);
			$db_kolom = persediaan_resolve_db_field_name($this, $cfg['kolom']);
			$keterangan = 'Rekalkulasi: sum(' . $db_kolom . ') bulan ' . $tanggal_beli_bulan_ini;
			$info_proses = 'Menghitung sum(' . $db_kolom . ')';
		}

		$aksi = $this->upsert_persediaan_rekap_baris($tanggal_rekap, $nama_rekap, $nominal, $keterangan, $next_id);

		return array(
			'ok' => true,
			'bulan' => $bulan,
			'tanggal_rekap' => $tanggal_rekap,
			'step' => $step,
			'total_steps' => $total_steps,
			'nama_rekap' => $nama_rekap,
			'nominal' => $nominal,
			'nominal_tampil' => number_format($nominal, 0, ',', '.'),
			'aksi' => $aksi,
			'info_proses' => $info_proses,
			'message' => 'Record ' . $step . '/' . $total_steps . ': ' . $nama_rekap . ' — ' . ($aksi === 'insert' ? 'ditambahkan' : 'diperbarui'),
			'done' => ($step >= $total_steps),
		);
	}

	/**
	 * Rekalkulasi rekap penuh (semua langkah).
	 */
	private function sync_persediaan_rekap_data($bulan)
	{
		$insert_count = 0;
		$update_count = 0;
		$total_steps = $this->get_rekap_total_steps();

		for ($step = 1; $step <= $total_steps; $step++) {
			$hasil = $this->sync_persediaan_rekap_step($bulan, $step);
			if (empty($hasil['ok'])) {
				continue;
			}
			if (isset($hasil['aksi']) && $hasil['aksi'] === 'insert') {
				$insert_count++;
			} elseif (isset($hasil['aksi']) && $hasil['aksi'] === 'update') {
				$update_count++;
			}
		}

		$hasil_rekap = $this->get_persediaan_rekap_rows($bulan);

		return array(
			'insert' => $insert_count,
			'update' => $update_count,
			'total_detail' => $hasil_rekap['total_detail'],
		);
	}

	public function cetak_pdf()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = date('Y-m');
		}
		$Persediaan = $this->get_persediaan_by_bulan($bulan);

		$this->load->helper('persediaan_display');

		$data = array(
			'persediaan_data' => $Persediaan,
			'start' => 0,
			'bulan_persediaan_selected' => $bulan,
		);

		@ini_set('memory_limit', '1024M');
		@set_time_limit(300);
		$this->load->library('pdf');
		$this->pdf->setPaper('A3', 'landscape');
		$waktu_klik = date('Y-m-d_H-i-s');
		$this->pdf->filename = 'Persediaan_' . $bulan . '_' . $waktu_klik . '.pdf';
		$this->pdf->load_view('anekadharma/persediaan/persediaan_pdf', $data);
	}

	public function ajax_analisa_recalculate_persediaan()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('Analisa Generate Persediaan'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}

			$analisa = persediaan_recalculate_full_analisa($this, $bulan);
			persediaan_ajax_json_output($this, $analisa);
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX batch recalculate pembelian (beli) + penjualan → persediaan (tab Recalculate).
	 */
	public function ajax_recalculate_persediaan_batch()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '512M');
		@ignore_user_abort(true);

		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('Recalculate Persediaan'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}

			$offset = max(0, (int) $this->input->get_post('offset', TRUE));
			$limit = (int) $this->input->get_post('limit', TRUE);
			$start = ($this->input->get_post('start', TRUE) === '1');
			if ($limit < 1 || $limit > 100) {
				$limit = 40;
			}

			$db_debug = $this->db->db_debug;
			$this->db->db_debug = false;

			$result = persediaan_recalculate_full_batch($this, $bulan, $offset, $limit, $start);

			$this->db->db_debug = $db_debug;

			persediaan_ajax_json_output($this, $result);
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX batch: Generate dari bulan sebelumnya + recalculate beli dari pembelian (tab Generate).
	 */
	public function ajax_generate_recalculate_batch()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '1024M');
		@ignore_user_abort(true);

		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('Generate &amp; Recalculate'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}

			$offset = max(0, (int) $this->input->get_post('offset', TRUE));
			$limit = persediaan_generate_recalculate_normalize_batch_limit(
				(int) $this->input->get_post('limit', TRUE)
			);
			$start = ($this->input->get_post('start', TRUE) === '1');

			if ($start) {
				persediaan_generate_schema_ensure_all($this);
			}

			$db_debug = $this->db->db_debug;
			$this->db->db_debug = false;

			$result = persediaan_generate_recalculate_batch($this, $bulan, $offset, $limit, $start);
			$result = persediaan_generate_recalculate_batch_compact_items($result, true);

			$this->db->db_debug = $db_debug;

			persediaan_ajax_json_output($this, $result);
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	/**
	 * Read-only preview jumlah persediaan sebelum mode Copy Saja.
	 */
	public function ajax_generate_copy_only_januari_2026_preview()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Preview Copy Persediaan Januari 2026'),
			));
			return;
		}

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		persediaan_ajax_json_output($this, persediaan_generate_copy_only_januari_2026_preview($this, $bulan));
	}

	/**
	 * Salin saldo Desember 2025 ke Januari 2026 saja; hentikan sebelum transaksi lain.
	 */
	public function ajax_generate_copy_only_januari_2026()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '1024M');

		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Copy persediaan Januari 2026'),
			));
			return;
		}

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if ($bulan !== '2026-01') {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Mode copy saja ini hanya berlaku untuk Januari 2026.',
			));
			return;
		}

		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		try {
			$result = persediaan_generate_copy_only_januari_2026($this, $bulan);
			$this->db->db_debug = $db_debug;
			persediaan_ajax_json_output($this, $result);
		} catch (Exception $e) {
			$this->db->db_debug = $db_debug;
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Gagal menyalin persediaan Januari 2026: ' . $e->getMessage(),
			));
		} catch (Throwable $e) {
			$this->db->db_debug = $db_debug;
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Gagal menyalin persediaan Januari 2026: ' . $e->getMessage(),
			));
		}
	}

	/**
	 * Fase awal Generate & Recalculate (untuk verifikasi):
	 * 1) hapus persediaan bulan/tahun terpilih berdasarkan tgl_persediaan
	 * 2) copy saldo total_10 > 0 dari bulan sebelumnya ke bulan target
	 * 3) kembalikan data bulan sebelumnya untuk DataTable
	 */
	public function ajax_generate_copy_bulan_sebelumnya()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '1024M');
		@ignore_user_abort(true);

		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('Generate &amp; Recalculate'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => 'Format bulan tidak valid (YYYY-MM).',
				));
				return;
			}

			persediaan_generate_schema_ensure_all($this);

			$db_debug = $this->db->db_debug;
			$this->db->db_debug = false;
			$result = $this->proses_generate_copy_bulan_sebelumnya($bulan);
			$this->db->db_debug = $db_debug;

			persediaan_ajax_json_output($this, $result);
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	public function ajax_generate_penjualan_referensi_list()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Referensi penjualan'),
			));
			return;
		}

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$ts = strtotime($bulan . '-01');
		if ($ts === false) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Bulan tidak valid.'));
			return;
		}

		$rows = persediaan_referensi_penjualan_load_rows_bulan($this, $bulan);

		$out = array();
		foreach ($rows as $r) {
			$out[] = persediaan_referensi_penjualan_row_payload($r);
		}

		persediaan_ajax_json_output($this, array(
			'ok' => true,
			'rows' => $out,
			'count' => count($out),
			'bulan' => $bulan,
		));
	}

	public function ajax_generate_penjualan_refered()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Referensi penjualan'),
			));
			return;
		}

		if (strtolower($this->input->method()) !== 'post') {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$id_penjualan = (int) $this->input->post('id_penjualan', TRUE);
		$id_persediaan = (int) $this->input->post('id_persediaan', TRUE);
		$result = persediaan_gen_v2_apply_penjualan_ke_persediaan($this, $bulan, $id_penjualan, $id_persediaan);
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * Hapus bulan target, lalu copy saldo total_10 dari bulan sebelumnya.
	 *
	 * Khusus target Januari 2026 (sumber Desember 2025 = data dasar):
	 * - TIDAK menghitung ulang total_10 dengan rumus saldo awal + stok masuk - stok keluar
	 * - Copy paste apa adanya jika total_10 > 0
	 * - tanggal_beli dan tanggal pada record baru tetap mengikuti data sumber
	 * - hanya tgl_persediaan yang berubah menjadi tanggal 1 bulan target
	 *
	 * Untuk target setelah Januari 2026, saldo akhir sumber diverifikasi dengan rumus
	 * sa + beli + produksi + pecah_satuan_masuk - penjualan - pecah_satuan - bahan_produksi.
	 */
	private function proses_generate_copy_bulan_sebelumnya($bulan_target, $save_history = true)
	{
		$ts_target = strtotime($bulan_target . '-01');
		if ($ts_target === false) {
			return array('ok' => false, 'message' => 'Bulan target tidak valid.');
		}

		$tanggal_beli_target = date('Y-m-01', $ts_target);
		$tahun_target = (int) date('Y', $ts_target);
		$bulan_target_num = (int) date('m', $ts_target);
		$ts_sumber = strtotime('-1 month', $ts_target);
		$tanggal_beli_sumber = date('Y-m-01', $ts_sumber);
		$tahun_sumber = (int) date('Y', $ts_sumber);
		$bulan_sumber_num = (int) date('m', $ts_sumber);
		$bulan_sumber_key = date('Y-m', $ts_sumber);
		$tanggal_tampil_target = date('d/m/Y', $ts_target);

		// Mode data dasar: generate Januari 2026 dari Desember 2025
		$is_mode_data_dasar_des2025 = ($bulan_target === '2026-01');

		$nama_bulan = array(
			1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
			5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
			9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
		);
		$label_sumber = (isset($nama_bulan[$bulan_sumber_num]) ? $nama_bulan[$bulan_sumber_num] : $bulan_sumber_num)
			. ' ' . $tahun_sumber;
		$label_target = (isset($nama_bulan[$bulan_target_num]) ? $nama_bulan[$bulan_target_num] : $bulan_target_num)
			. ' ' . $tahun_target;

		$fields = $this->db->list_fields('persediaan');
		$has_tgl_persediaan = in_array('tgl_persediaan', $fields, true);
		if (!$has_tgl_persediaan && !$is_mode_data_dasar_des2025) {
			return array('ok' => false, 'message' => 'Kolom persediaan.tgl_persediaan tidak tersedia.');
		}

		if ($is_mode_data_dasar_des2025) {
			$query_sumber = $this->db->query(
				"SELECT * FROM `persediaan`
				WHERE `tanggal_beli` >= ? AND `tanggal_beli` < ?
				ORDER BY `id` ASC",
				array($tanggal_beli_sumber, date('Y-m-01', strtotime('+1 month', $ts_sumber)))
			);
		} else {
			$query_sumber = $this->db->query(
				"SELECT * FROM `persediaan`
				WHERE `tgl_persediaan` >= ? AND `tgl_persediaan` < ?
				ORDER BY `id` ASC",
				array($tanggal_beli_sumber, $tanggal_beli_target)
			);
		}
		if ($query_sumber === false) {
			$error = $this->db->error();
			throw new Exception('Gagal membaca persediaan bulan sebelumnya: '
				. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
		}
		$rows_sumber = $query_sumber->result();

		if (empty($rows_sumber)) {
			return array(
				'ok' => false,
				'message' => 'Tidak ada data persediaan di bulan sebelumnya (' . $label_sumber . ').',
				'deleted' => 0,
				'bulan_target' => $bulan_target,
				'bulan_sumber' => $bulan_sumber_key,
				'label_sumber' => $label_sumber,
				'label_target' => $label_target,
				'mode_data_dasar' => $is_mode_data_dasar_des2025,
				'rows' => array(),
			);
		}

		$deleted = 0;
		if (!$this->db->trans_begin()) {
			throw new Exception('Gagal memulai transaksi untuk menyiapkan saldo awal.');
		}
		try {
			$deleted = $this->generate_hapus_persediaan_bulan_tahun($tahun_target, $bulan_target_num);
		} catch (Throwable $e) {
			$this->db->trans_rollback();
			throw $e;
		}

		$query_max = $this->db->query("SELECT MAX(`id`) AS max_id FROM `persediaan`");
		if ($query_max === false) {
			$this->db->trans_rollback();
			$error = $this->db->error();
			throw new Exception('Gagal menentukan ID persediaan berikutnya: '
				. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
		}
		$row_max = $query_max->row();
		$next_id = ($row_max && $row_max->max_id) ? ((int) $row_max->max_id + 1) : 1;
		$unit_columns = function_exists('persediaan_list_unit_columns')
			? persediaan_list_unit_columns($this)
			: array();

		$updated_total10 = 0;
		$copied = 0;
		$skipped = 0;
		$saldo_awal_source_total_10 = 0.0;
		$saldo_awal_source_total_value = 0.0;
		$saldo_awal_expected_by_id = array();
		$rows_preview = array();
		$no = 0;

		foreach ($rows_sumber as $row) {
			$total_10_db = $this->parse_angka_persediaan(isset($row->total_10) ? $row->total_10 : 0);
			$ket_fix = '';
			$sa = $this->parse_angka_persediaan(isset($row->sa) ? $row->sa : 0);
			$beli = $this->parse_angka_persediaan(isset($row->beli) ? $row->beli : 0);
			$produksi = $this->parse_angka_persediaan(isset($row->produksi) ? $row->produksi : 0);
			$pecah_satuan_masuk = $this->parse_angka_persediaan(isset($row->pecah_satuan_masuk) ? $row->pecah_satuan_masuk : 0);
			$penjualan = $this->parse_angka_persediaan(isset($row->penjualan) ? $row->penjualan : 0);
			$pecah_satuan = $this->parse_angka_persediaan(isset($row->pecah_satuan) ? $row->pecah_satuan : 0);
			$bahan_produksi = $this->parse_angka_persediaan(isset($row->bahan_produksi) ? $row->bahan_produksi : 0);
			$total_10_hitung = $is_mode_data_dasar_des2025
				? $total_10_db
				: $sa + $beli + $produksi + $pecah_satuan_masuk - ($penjualan + $pecah_satuan + $bahan_produksi);
			$total_10_final = $total_10_db;
			$selisih_saldo_akhir = $total_10_db - $total_10_hitung;
			if ($is_mode_data_dasar_des2025) {
				$ket_fix = 'Saldo akhir bulan sumber sebagai data dasar.';
			} else {
				$ket_fix = abs($selisih_saldo_akhir) <= 0.0001
					? 'Saldo akhir bulan sumber sesuai hasil perhitungan.'
					: 'Saldo akhir bulan sumber berbeda dari hasil perhitungan.';
			}

			$no++;
			$will_copy = ($total_10_db > 0.0);
			$rows_preview[] = array(
				'no' => $no,
				'id' => isset($row->id) ? (int) $row->id : 0,
				'uuid_persediaan' => isset($row->uuid_persediaan) ? (string) $row->uuid_persediaan : '',
				'namabarang' => isset($row->namabarang) ? (string) $row->namabarang : '',
				'satuan' => isset($row->satuan) ? (string) $row->satuan : '',
				'hpp' => isset($row->hpp) ? (string) $row->hpp : '',
				'spop' => isset($row->spop) ? (string) $row->spop : '',
				'sa' => isset($row->sa) ? (string) $row->sa : '0',
				'beli' => isset($row->beli) ? (string) $row->beli : '0',
				'penjualan' => isset($row->penjualan) ? (string) $row->penjualan : '0',
				'pecah_satuan' => isset($row->pecah_satuan) ? (string) $row->pecah_satuan : '0',
				'bahan_produksi' => isset($row->bahan_produksi) ? (string) $row->bahan_produksi : '0',
				'total_10_lama' => $this->format_angka_persediaan($total_10_db),
				'total_10_hitung' => $this->format_angka_persediaan($total_10_hitung),
				'total_10' => $this->format_angka_persediaan($total_10_final),
				'nilai_persediaan' => $this->format_angka_persediaan(
					$total_10_db * $this->parse_angka_persediaan(isset($row->hpp) ? $row->hpp : 0)
				),
				'saldo_akhir_hasil_cek' => $this->format_angka_persediaan($total_10_hitung),
				'status_cek_saldo' => $is_mode_data_dasar_des2025
					? 'DATA DASAR'
					: (abs($selisih_saldo_akhir) <= 0.0001 ? 'SESUAI' : 'SELISIH'),
				'selisih_saldo_akhir' => $this->format_angka_persediaan($selisih_saldo_akhir),
				'tgl_persediaan' => isset($row->tgl_persediaan) ? (string) $row->tgl_persediaan : '',
				'tanggal_beli' => isset($row->tanggal_beli) ? (string) $row->tanggal_beli : '',
				'status_copy' => $will_copy ? 'COPIED' : 'SKIP',
				'keterangan' => $ket_fix,
			);

			// Hanya saldo positif yang menjadi saldo awal bulan target.
			if (!$will_copy) {
				$skipped++;
				continue;
			}
			$saldo_awal_source_total_10 += $total_10_db;
			$expected_value = $total_10_db
				* $this->parse_angka_persediaan(isset($row->hpp) ? $row->hpp : 0);
			$saldo_awal_source_total_value += $expected_value;

			$data_insert = array();
			foreach ($fields as $field) {
				if ($field === 'id') {
					continue;
				}
				$data_insert[$field] = isset($row->$field) ? $row->$field : null;
			}

			$data_insert['id'] = $next_id++;
			$data_insert['sa'] = $this->format_angka_persediaan($total_10_db);
			$data_insert['beli'] = 0;
			$data_insert['tuj'] = 0;
			$data_insert['total_10'] = $this->format_angka_persediaan($total_10_db);
			$data_insert['nilai_persediaan'] = $this->format_angka_persediaan(
				$total_10_db * $this->parse_angka_persediaan(isset($row->hpp) ? $row->hpp : 0)
			);
			foreach (array('produksi', 'pecah_satuan_masuk', 'penjualan', 'pecah_satuan', 'bahan_produksi') as $field) {
				if (in_array($field, $fields, true)) {
					$data_insert[$field] = 0;
				}
			}
			foreach ($unit_columns as $field) {
				if (in_array($field, $fields, true)) {
					$data_insert[$field] = 0;
				}
			}
			if ($has_tgl_persediaan) {
				$data_insert['tgl_persediaan'] = $tanggal_beli_target;
			}

			try {
				$insert_ok = $this->db->insert('persediaan', $data_insert);
			} catch (Throwable $e) {
				$this->db->trans_rollback();
				throw $e;
			}
			if (!$insert_ok) {
				$db_err = $this->db->error();
				$pesan_db = isset($db_err['message']) ? trim((string) $db_err['message']) : 'Gagal insert persediaan.';
				$this->db->trans_rollback();
				throw new Exception($pesan_db . ' (sumber id=' . (isset($row->id) ? $row->id : '?') . ')');
			}
			$saldo_awal_expected_by_id[(int) $data_insert['id']] = array(
				'total_10' => $total_10_db,
				'nilai_persediaan' => $expected_value,
			);
			$copied++;
		}
		$target_opening_query = $this->db->query(
			"SELECT * FROM `persediaan`
			WHERE `tgl_persediaan` >= ? AND `tgl_persediaan` < ?
			ORDER BY `id` ASC",
			array($tanggal_beli_target, date('Y-m-01', strtotime('+1 month', $ts_target)))
		);
		if ($target_opening_query === false) {
			$this->db->trans_rollback();
			$error = $this->db->error();
			throw new Exception('Gagal memverifikasi hasil saldo awal: '
				. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
		}
		$saldo_awal_target_total_sa = 0.0;
		$saldo_awal_target_total_value = 0.0;
		$saldo_awal_verified_count = 0;
		$saldo_awal_mismatch = false;
		$movement_fields = array('beli', 'tuj', 'produksi', 'pecah_satuan_masuk', 'penjualan', 'pecah_satuan', 'bahan_produksi');
		foreach ($unit_columns as $field) {
			$movement_fields[] = $field;
		}
		foreach ($target_opening_query->result() as $target_opening_row) {
			$target_id = (int) $target_opening_row->id;
			if (!array_key_exists($target_id, $saldo_awal_expected_by_id)) {
				$saldo_awal_mismatch = true;
				break;
			}
			$expected_opening = $saldo_awal_expected_by_id[$target_id];
			$target_sa = $this->parse_angka_persediaan($target_opening_row->sa);
			$target_total_10 = $this->parse_angka_persediaan($target_opening_row->total_10);
			$target_value = $this->parse_angka_persediaan(
				isset($target_opening_row->nilai_persediaan) ? $target_opening_row->nilai_persediaan : 0
			);
			$movement_not_zero = false;
			foreach (array_unique($movement_fields) as $field) {
				if (property_exists($target_opening_row, $field)
					&& abs($this->parse_angka_persediaan($target_opening_row->{$field})) > 0.0001) {
					$movement_not_zero = true;
					break;
				}
			}
			if (abs($target_sa - $expected_opening['total_10']) > 0.0001
				|| abs($target_total_10 - $expected_opening['total_10']) > 0.0001
				|| abs($target_value - $expected_opening['nilai_persediaan']) > 0.0001
				|| $movement_not_zero) {
				$saldo_awal_mismatch = true;
				break;
			}
			$saldo_awal_target_total_sa += $target_sa;
			$saldo_awal_target_total_value += $target_value;
			$saldo_awal_verified_count++;
		}
		$saldo_awal_verified = !$saldo_awal_mismatch
			&& $saldo_awal_verified_count === $copied
			&& abs($saldo_awal_source_total_10 - $saldo_awal_target_total_sa) <= 0.0001
			&& abs($saldo_awal_source_total_value - $saldo_awal_target_total_value) <= 0.0001;
		if (!$saldo_awal_verified) {
			$this->db->trans_rollback();
			throw new Exception('Verifikasi saldo awal gagal: SA, total_10, dan nilai_persediaan target harus sesuai saldo sumber; seluruh pergerakan harus 0.');
		}
		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			throw new Exception('Gagal menyalin saldo awal bulan sebelumnya ke persediaan.');
		}
		if (!$this->db->trans_commit()) {
			throw new Exception('Gagal menyimpan transaksi saldo awal ke persediaan.');
		}

		$mode_msg = $is_mode_data_dasar_des2025
			? 'Mode data dasar DES 2025→JAN 2026 (copy apa adanya, tanpa rumus). '
			: 'Saldo awal disalin dari total_10 bulan sebelumnya tanpa mengubah sumber. ';

		$draft_saved = $this->simpan_persediaan_draft_bulan_referensi(
			$bulan_target,
			$bulan_sumber_key,
			$rows_sumber,
			$rows_preview
		);

		$saldo_awal_updated_rows = $this->generate_persediaan_snapshot_bulan($tanggal_beli_target);
		$pembelian_apply = $this->proses_generate_apply_pembelian_ke_beli($bulan_target);
		$this->generate_persediaan_recalculate_total_10_bulan($tanggal_beli_target, 'pembelian');
		$pembelian_updated_rows = $this->generate_persediaan_snapshot_bulan($tanggal_beli_target);
		$pembelian_saldo_negatif_rows = $this->generate_persediaan_build_saldo_negatif_rows(
			$saldo_awal_updated_rows,
			$pembelian_updated_rows,
			isset($pembelian_apply['matched']) ? $pembelian_apply['matched'] : array(),
			'Pembelian'
		);
		$produksi_apply = $this->proses_generate_apply_produksi_unit_produk($bulan_target);
		$bahan_apply = $this->proses_generate_apply_bahan_produksi($bulan_target);
		$this->generate_persediaan_recalculate_total_10_bulan($tanggal_beli_target, 'produksi');
		$produksi_updated_rows = $this->generate_persediaan_snapshot_bulan($tanggal_beli_target);
		$produksi_saldo_negatif_rows = $this->generate_persediaan_build_saldo_negatif_rows(
			$pembelian_updated_rows,
			$produksi_updated_rows,
			isset($bahan_apply['rows']) ? $bahan_apply['rows'] : array(),
			'Bahan produksi'
		);
		$pecah_apply = $this->proses_generate_apply_pecah_satuan($bulan_target);
		$this->generate_persediaan_recalculate_total_10_bulan($tanggal_beli_target, 'pecah_satuan');
		$pecah_satuan_updated_rows = $this->generate_persediaan_snapshot_bulan($tanggal_beli_target);
		$pecah_satuan_saldo_negatif_rows = $this->generate_persediaan_build_saldo_negatif_rows(
			$produksi_updated_rows,
			$pecah_satuan_updated_rows,
			isset($pecah_apply['rows']) ? $pecah_apply['rows'] : array(),
			'Pecah satuan'
		);
		$penjualan_apply = $this->proses_generate_apply_penjualan($bulan_target);
		$this->generate_persediaan_recalculate_total_10_bulan($tanggal_beli_target, 'final');
		$penjualan_updated_rows = $this->generate_persediaan_snapshot_bulan($tanggal_beli_target);
		$penjualan_saldo_negatif_rows = $this->generate_persediaan_build_saldo_negatif_rows(
			$pecah_satuan_updated_rows,
			$penjualan_updated_rows,
			isset($penjualan_apply['matched']) ? $penjualan_apply['matched'] : array(),
			'Penjualan'
		);

		$rekon = $this->rekon_nilai_persediaan_sumber_vs_target(
			$tahun_sumber,
			$bulan_sumber_num,
			$tahun_target,
			$bulan_target_num,
			$is_mode_data_dasar_des2025
		);
		if (!empty($rekon['masalah']) && is_array($rekon['masalah']) && count($rekon['masalah']) > 300) {
			$rekon['masalah'] = array_slice($rekon['masalah'], 0, 300);
			$rekon['masalah_truncated'] = true;
		}

		$rekon_ok = !empty($rekon['ok']);
		$msg_rekon = '';
		if ($rekon_ok) {
			$msg_rekon = ' Rekon nilai_persediaan: SAMA (sumber '
				. $this->format_angka_persediaan(isset($rekon['sum_nilai_sumber']) ? $rekon['sum_nilai_sumber'] : 0)
				. ' = target '
				. $this->format_angka_persediaan(isset($rekon['sum_nilai_target']) ? $rekon['sum_nilai_target'] : 0)
				. ').';
		} else {
			$msg_rekon = ' PERINGATAN REKON: nilai_persediaan BERBEDA. Selisih '
				. $this->format_angka_persediaan(isset($rekon['selisih_nilai']) ? $rekon['selisih_nilai'] : 0)
				. ' | sumber='
				. $this->format_angka_persediaan(isset($rekon['sum_nilai_sumber']) ? $rekon['sum_nilai_sumber'] : 0)
				. ' | target='
				. $this->format_angka_persediaan(isset($rekon['sum_nilai_target']) ? $rekon['sum_nilai_target'] : 0)
				. ' | baris bermasalah='
				. (isset($rekon['count_masalah']) ? (int) $rekon['count_masalah'] : 0)
				. '.';
		}

		$msg_beli = ' Pembelian: cocok='
			. (int) (isset($pembelian_apply['matched_count']) ? $pembelian_apply['matched_count'] : 0)
			. ' (fase1='
			. (int) (isset($pembelian_apply['matched_fase1']) ? $pembelian_apply['matched_fase1'] : 0)
			. ', fase2 sync uuid='
			. (int) (isset($pembelian_apply['matched_fase2']) ? $pembelian_apply['matched_fase2'] : 0)
			. ', fase3 insert='
			. (int) (isset($pembelian_apply['inserted_fase3']) ? $pembelian_apply['inserted_fase3'] : 0)
			. '), update beli='
			. (int) (isset($pembelian_apply['updated_beli']) ? $pembelian_apply['updated_beli'] : 0)
			. ', total_10 diperbarui sesuai saldo awal dan pergerakan='
			. (int) (isset($pembelian_apply['updated_total10_beli']) ? $pembelian_apply['updated_total10_beli'] : 0)
			. ', uuid disamakan='
			. (int) (isset($pembelian_apply['uuid_synced']) ? $pembelian_apply['uuid_synced'] : 0)
			. ', belum ada='
			. (int) (isset($pembelian_apply['unmatched_count']) ? $pembelian_apply['unmatched_count'] : 0)
			. ', tidak diproses=' . (int) (isset($pembelian_apply['unresolved_count']) ? $pembelian_apply['unresolved_count'] : 0)
			. ', duplikat produksi yang dihitung lewat sys_unit_produk='
			. (int) (isset($pembelian_apply['duplicate_production_count']) ? $pembelian_apply['duplicate_production_count'] : 0)
			. '.';

		$msg_produksi = ' Produksi: insert='
			. (int) (isset($produksi_apply['inserted']) ? $produksi_apply['inserted'] : 0)
			. ', skip='
			. (int) (isset($produksi_apply['skipped']) ? $produksi_apply['skipped'] : 0)
			. ', total record sys_unit_produk='
			. (int) (isset($produksi_apply['total_sumber']) ? $produksi_apply['total_sumber'] : 0)
			. '. Bahan produksi: update='
			. (int) (isset($bahan_apply['updated']) ? $bahan_apply['updated'] : 0)
			. ', unmatched='
			. (int) (isset($bahan_apply['unmatched_count']) ? $bahan_apply['unmatched_count'] : 0)
			. '. Pecah satuan: update='
			. (int) (isset($pecah_apply['updated']) ? $pecah_apply['updated'] : 0)
			. ', unmatched='
			. (int) (isset($pecah_apply['unmatched_count']) ? $pecah_apply['unmatched_count'] : 0)
			. '. Penjualan: terproses='
			. (int) (isset($penjualan_apply['matched_count']) ? $penjualan_apply['matched_count'] : 0)
			. ', belum terproses='
			. (int) (isset($penjualan_apply['unmatched_count']) ? $penjualan_apply['unmatched_count'] : 0)
			. ', update persediaan='
			. (int) (isset($penjualan_apply['updated']) ? $penjualan_apply['updated'] : 0)
			. '.';

		$pembelian_matched = isset($pembelian_apply['matched']) ? $pembelian_apply['matched'] : array();
		$pembelian_unmatched = isset($pembelian_apply['unmatched']) ? $pembelian_apply['unmatched'] : array();
		$pembelian_unresolved = isset($pembelian_apply['unresolved_rows']) ? $pembelian_apply['unresolved_rows'] : array();
		$production_purchase_duplicates = isset($pembelian_apply['duplicate_production_rows'])
			? $pembelian_apply['duplicate_production_rows']
			: array();
		$pembelian_apply['unresolved_count'] = count($pembelian_unresolved);
		$pembelian_apply['duplicate_production_count'] = count($production_purchase_duplicates);
		$generation_info_rows = array_merge($pembelian_unresolved, $production_purchase_duplicates);
		foreach (isset($produksi_apply['rows']) ? $produksi_apply['rows'] : array() as $row) {
			if (isset($row['status']) && $row['status'] === 'SKIP') {
				$generation_info_rows[] = array(
					'sumber' => 'sys_unit_produk',
					'id_sumber' => isset($row['id_unit_produk']) ? $row['id_unit_produk'] : '',
					'tanggal' => isset($row['tgl_transaksi']) ? $row['tgl_transaksi'] : '',
					'nama_barang' => isset($row['namabarang']) ? $row['namabarang'] : '',
					'satuan' => isset($row['satuan']) ? $row['satuan'] : '',
					'jumlah' => isset($row['jumlah_produksi']) ? $row['jumlah_produksi'] : '',
					'hpp' => isset($row['hpp']) ? $row['hpp'] : '',
					'spop' => isset($row['spop']) ? $row['spop'] : '',
					'status' => 'TIDAK DIPROSES',
					'keterangan' => isset($row['keterangan']) ? $row['keterangan'] : '',
				);
			}
		}
		foreach (isset($bahan_apply['rows']) ? $bahan_apply['rows'] : array() as $row) {
			if (isset($row['status']) && $row['status'] === 'UNMATCHED') {
				$generation_info_rows[] = array(
					'sumber' => 'sys_unit_produk_bahan',
					'id_sumber' => isset($row['id_bahan']) ? $row['id_bahan'] : '',
					'tanggal' => isset($row['tgl_transaksi']) ? $row['tgl_transaksi'] : '',
					'nama_barang' => isset($row['nama_barang_bahan']) ? $row['nama_barang_bahan'] : '',
					'satuan' => isset($row['satuan_bahan']) ? $row['satuan_bahan'] : '',
					'jumlah' => isset($row['jumlah_bahan']) ? $row['jumlah_bahan'] : '',
					'hpp' => isset($row['hpp']) ? $row['hpp'] : '',
					'spop' => isset($row['spop']) ? $row['spop'] : '',
					'status' => 'TIDAK DIPROSES',
					'keterangan' => isset($row['keterangan']) ? $row['keterangan'] : '',
				);
			}
		}
		foreach (isset($pecah_apply['rows']) ? $pecah_apply['rows'] : array() as $row) {
			if (isset($row['status']) && $row['status'] === 'UNMATCHED') {
				$generation_info_rows[] = array(
					'sumber' => 'tbl_pembelian_pecah_satuan',
					'id_sumber' => isset($row['id_pecah']) ? $row['id_pecah'] : '',
					'tanggal' => isset($row['tgl_po']) ? $row['tgl_po'] : '',
					'nama_barang' => isset($row['uraian']) ? $row['uraian'] : '',
					'satuan' => isset($row['satuan']) ? $row['satuan'] : '',
					'jumlah' => isset($row['jumlah']) ? $row['jumlah'] : '',
					'hpp' => isset($row['hpp']) ? $row['hpp'] : '',
					'spop' => isset($row['spop']) ? $row['spop'] : '',
					'status' => 'TIDAK DIPROSES',
					'keterangan' => isset($row['keterangan']) ? $row['keterangan'] : '',
				);
			}
		}
		foreach (isset($penjualan_apply['unmatched']) ? $penjualan_apply['unmatched'] : array() as $row) {
			$generation_info_rows[] = array(
				'sumber' => 'tbl_penjualan',
				'id_sumber' => isset($row['id_penjualan']) ? $row['id_penjualan'] : '',
				'tanggal' => isset($row['tgl_jual']) ? $row['tgl_jual'] : '',
				'nama_barang' => isset($row['nama_barang']) ? $row['nama_barang'] : '',
				'satuan' => isset($row['satuan']) ? $row['satuan'] : '',
				'jumlah' => isset($row['jumlah']) ? $row['jumlah'] : '',
				'hpp' => isset($row['match_hpp']) ? $row['match_hpp'] : '',
				'spop' => isset($row['spop']) ? $row['spop'] : '',
				'status' => isset($row['status']) ? $row['status'] : 'TIDAK DIPROSES',
				'keterangan' => isset($row['keterangan']) ? $row['keterangan'] : '',
			);
		}
		foreach ($generation_info_rows as $info_index => $info_row) {
			$generation_info_rows[$info_index]['no'] = $info_index + 1;
		}
		unset($pembelian_apply['unresolved_rows'], $pembelian_apply['duplicate_production_rows']);
		if (isset($pembelian_apply['matched'])) {
			unset($pembelian_apply['matched']);
		}
		if (isset($pembelian_apply['unmatched'])) {
			unset($pembelian_apply['unmatched']);
		}

		$penjualan_matched = isset($penjualan_apply['matched']) ? $penjualan_apply['matched'] : array();
		$penjualan_unmatched = isset($penjualan_apply['unmatched']) ? $penjualan_apply['unmatched'] : array();
		if (isset($penjualan_apply['matched'])) {
			unset($penjualan_apply['matched']);
		}
		if (isset($penjualan_apply['unmatched'])) {
			unset($penjualan_apply['unmatched']);
		}

		$result = array(
			'ok' => true,
			'rekon_ok' => $rekon_ok,
			'message' => $mode_msg . 'Fase copy selesai. Hapus target: ' . $deleted
				. ', koreksi total_10: ' . $updated_total10
				. ', copy: ' . $copied
				. ', skip (total_10<=0): ' . $skipped
				. ', verifikasi saldo awal: sumber total_10 '
				. $this->format_angka_persediaan($saldo_awal_source_total_10)
				. ' = target SA '
				. $this->format_angka_persediaan($saldo_awal_target_total_sa)
				. ', nilai_persediaan sumber '
				. $this->format_angka_persediaan($saldo_awal_source_total_value)
				. ' = target '
				. $this->format_angka_persediaan($saldo_awal_target_total_value)
				. ' (SAMA), history draft: ' . (int) $draft_saved . '.'
				. $msg_beli
				. $msg_produksi
				. $msg_rekon,
			'deleted' => $deleted,
			'updated_total10' => $updated_total10,
			'copied' => $copied,
			'skipped' => $skipped,
			'saldo_awal_source_total_10' => $saldo_awal_source_total_10,
			'saldo_awal_target_total_sa' => $saldo_awal_target_total_sa,
			'saldo_awal_source_total_value' => $saldo_awal_source_total_value,
			'saldo_awal_target_total_value' => $saldo_awal_target_total_value,
			'saldo_awal_verified' => $saldo_awal_verified,
			'draft_saved' => (int) $draft_saved,
			'total_sumber' => count($rows_sumber),
			'bulan_target' => $bulan_target,
			'bulan_sumber' => $bulan_sumber_key,
			'label_sumber' => $label_sumber,
			'label_target' => $label_target,
			'tanggal_beli_target' => $tanggal_beli_target,
			'tanggal_beli_sumber' => $tanggal_beli_sumber,
			'mode_data_dasar' => $is_mode_data_dasar_des2025,
			'rekon' => $rekon,
			'rows' => $rows_preview,
			'pembelian_apply' => $pembelian_apply,
			'pembelian_matched' => $pembelian_matched,
			'pembelian_unmatched' => $pembelian_unmatched,
			'generation_info_rows' => $generation_info_rows,
			'produksi_apply' => $produksi_apply,
			'produksi_rows' => isset($produksi_apply['rows']) ? $produksi_apply['rows'] : array(),
			'produksi_updated_rows' => $produksi_updated_rows,
			'bahan_produksi_apply' => $bahan_apply,
			'bahan_produksi_rows' => isset($bahan_apply['rows']) ? $bahan_apply['rows'] : array(),
			'pecah_satuan_apply' => $pecah_apply,
			'pecah_satuan_rows' => isset($pecah_apply['rows']) ? $pecah_apply['rows'] : array(),
			'pecah_satuan_updated_rows' => $pecah_satuan_updated_rows,
			'pembelian_saldo_negatif_rows' => $pembelian_saldo_negatif_rows,
			'produksi_saldo_negatif_rows' => $produksi_saldo_negatif_rows,
			'pecah_satuan_saldo_negatif_rows' => $pecah_satuan_saldo_negatif_rows,
			'penjualan_saldo_negatif_rows' => $penjualan_saldo_negatif_rows,
			'saldo_negatif_report_version' => 1,
			'penjualan_apply' => $penjualan_apply,
			'penjualan_matched' => $penjualan_matched,
			'penjualan_unmatched' => $penjualan_unmatched,
			'pembelian_updated_rows' => $pembelian_updated_rows,
			'penjualan_updated_rows' => $penjualan_updated_rows,
		);

		$history_id = 0;
		$save_meta = array();
		if ($save_history) {
			try {
				$history_id = persediaan_history_generate_save_v2_snapshot($this, $bulan_target, $result, $save_meta);
			} catch (Throwable $eSaveHist) {
				log_message('error', 'save_v2_snapshot: ' . $eSaveHist->getMessage());
				$history_id = 0;
				$save_meta = array('message' => $eSaveHist->getMessage());
			}
		}
		if ($history_id > 0) {
			$result['history_id'] = $history_id;
			$result['history_saved'] = true;
			$result['history_source'] = 'database';
			if (!empty($save_meta['id_generate_run'])) {
				$result['id_generate_run'] = (int) $save_meta['id_generate_run'];
			}
			if (!empty($save_meta['row_counts']) && is_array($save_meta['row_counts'])) {
				$result['generate_row_counts'] = $save_meta['row_counts'];
			}
		} elseif ($save_history) {
			$result['history_saved'] = false;
			$result['history_save_message'] = !empty($save_meta['message'])
				? $save_meta['message']
				: 'Snapshot history tidak tersimpan ke database. Hubungi admin atau coba generate ulang.';
		} else {
			$result['history_saved'] = false;
		}

		return $result;
	}

	private function generate_persediaan_snapshot_bulan($tanggal_beli_target)
	{
		$ts = strtotime((string) $tanggal_beli_target);
		if ($ts === false) {
			throw new Exception('Tanggal target snapshot persediaan tidak valid.');
		}

		$tanggal_akhir = date('Y-m-01', strtotime('+1 month', $ts));
		$fields = array(
			'id', 'tanggal_beli', 'namabarang', 'satuan', 'hpp', 'sa', 'total_10',
		);
		foreach (array(
			'tgl_persediaan', 'uuid_persediaan', 'uuid_spop', 'spop', 'beli', 'produksi', 'pecah_satuan_masuk',
			'penjualan', 'pecah_satuan', 'bahan_produksi', 'nilai_persediaan',
		) as $optional_field) {
			if ($this->db->field_exists($optional_field, 'persediaan')) {
				$fields[] = $optional_field;
			}
		}
		foreach (persediaan_list_unit_columns($this) as $field) {
			if ($this->db->field_exists($field, 'persediaan')) {
				$fields[] = $field;
			}
		}
		$fields = array_values(array_unique($fields));
		$select_fields = array();
		foreach ($fields as $field) {
			$select_fields[] = '`' . str_replace('`', '``', $field) . '`';
		}
		$query = $this->db->query(
			'SELECT ' . implode(', ', $select_fields) . ' FROM `persediaan`
			 WHERE `tgl_persediaan` >= ? AND `tgl_persediaan` < ?
			 ORDER BY `id` ASC',
			array(date('Y-m-01', $ts), $tanggal_akhir)
		);
		if ($query === false) {
			$error = $this->db->error();
			throw new Exception('Gagal membaca snapshot persediaan fase: '
				. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
		}

		return $query->result_array();
	}

	private function generate_persediaan_recalculate_total_10_bulan($tanggal_beli_target, $fase)
	{
		$phase_order = array('pembelian', 'produksi', 'pecah_satuan', 'final');
		if (!in_array($fase, $phase_order, true)) {
			throw new Exception('Fase perhitungan total_10 tidak valid.');
		}

		$ts = strtotime((string) $tanggal_beli_target);
		if ($ts === false) {
			throw new Exception('Tanggal target perhitungan total_10 tidak valid.');
		}
		$tanggal_mulai = date('Y-m-01', $ts);
		$tanggal_berikutnya = date('Y-m-01', strtotime('+1 month', $ts));
		$query = $this->db->query(
			"SELECT * FROM `persediaan`
			 WHERE `tgl_persediaan` >= ? AND `tgl_persediaan` < ?
			 ORDER BY `id` ASC",
			array($tanggal_mulai, $tanggal_berikutnya)
		);
		if ($query === false) {
			$error = $this->db->error();
			throw new Exception('Gagal membaca data untuk perhitungan total_10: '
				. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
		}

		foreach ($query->result() as $row) {
			$total_10 = $this->parse_angka_persediaan(isset($row->sa) ? $row->sa : 0)
				+ $this->parse_angka_persediaan(isset($row->beli) ? $row->beli : 0);
			if ($fase !== 'pembelian') {
				$total_10 += $this->parse_angka_persediaan(isset($row->produksi) ? $row->produksi : 0)
					+ $this->parse_angka_persediaan(isset($row->pecah_satuan_masuk) ? $row->pecah_satuan_masuk : 0)
					- $this->parse_angka_persediaan(isset($row->bahan_produksi) ? $row->bahan_produksi : 0);
			}
			if ($fase === 'pecah_satuan' || $fase === 'final') {
				$total_10 -= $this->parse_angka_persediaan(isset($row->pecah_satuan) ? $row->pecah_satuan : 0);
			}
			if ($fase === 'final') {
				$total_10 -= $this->parse_angka_persediaan(isset($row->penjualan) ? $row->penjualan : 0);
			}

			$update = array(
				'total_10' => $this->format_angka_persediaan($total_10),
			);
			if ($this->db->field_exists('tuj', 'persediaan')) {
				$update['tuj'] = $this->format_angka_persediaan($total_10);
			}
			if ($this->db->field_exists('nilai_persediaan', 'persediaan')) {
				$hpp = $this->parse_angka_persediaan(isset($row->hpp) ? $row->hpp : 0);
				$update['nilai_persediaan'] = $this->format_angka_persediaan($total_10 * $hpp);
			}
			$this->db->where('id', (int) $row->id);
			if (!$this->db->update('persediaan', $update)) {
				$error = $this->db->error();
				throw new Exception('Gagal menyimpan total_10 persediaan id=' . (int) $row->id . ': '
					. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
			}
		}

		return true;
	}

	private function generate_persediaan_target_bulan_filter($tanggal_mulai, $tanggal_berikutnya)
	{
		if ($this->db->field_exists('tgl_persediaan', 'persediaan')) {
			return array(
				'where' => "(`tgl_persediaan` >= ? AND `tgl_persediaan` < ?)
					OR ((`tgl_persediaan` IS NULL OR `tgl_persediaan` = '' OR `tgl_persediaan` = '0000-00-00')
						AND `tanggal_beli` >= ? AND `tanggal_beli` < ?)",
				'params' => array($tanggal_mulai, $tanggal_berikutnya, $tanggal_mulai, $tanggal_berikutnya),
			);
		}

		return array(
			'where' => "`tanggal_beli` >= ? AND `tanggal_beli` < ?",
			'params' => array($tanggal_mulai, $tanggal_berikutnya),
		);
	}

	private function generate_persediaan_build_saldo_negatif_rows($rows_sebelum, $rows_sesudah, $transaksi_rows, $fase)
	{
		$sebelum_by_id = array();
		foreach ($rows_sebelum as $row) {
			$sebelum_by_id[(int) $row['id']] = $row;
		}

		$transaksi_by_persediaan = array();
		foreach ($transaksi_rows as $row) {
			$id_persediaan = isset($row['id_persediaan']) ? (int) $row['id_persediaan'] : 0;
			if ($id_persediaan < 1) {
				continue;
			}
			if (!isset($transaksi_by_persediaan[$id_persediaan])) {
				$transaksi_by_persediaan[$id_persediaan] = array();
			}
			$transaksi_by_persediaan[$id_persediaan][] = $row;
		}

		$hasil = array();
		foreach ($rows_sesudah as $row_sesudah) {
			$id_persediaan = (int) $row_sesudah['id'];
			$total_sesudah = $this->parse_angka_persediaan($row_sesudah['total_10']);
			$row_sebelum = isset($sebelum_by_id[$id_persediaan])
				? $sebelum_by_id[$id_persediaan]
				: array('total_10' => 0);
			$total_sebelum = $this->parse_angka_persediaan($row_sebelum['total_10']);

			if ($total_sesudah >= 0 || $total_sebelum < 0) {
				continue;
			}

			$transaksi = isset($transaksi_by_persediaan[$id_persediaan])
				? $transaksi_by_persediaan[$id_persediaan]
				: array(array('keterangan' => 'Transaksi tidak terpetakan pada data fase ini.'));
			$total_transaksi = 0.0;
			foreach ($transaksi as $detail) {
				$jumlah = isset($detail['jumlah_bahan'])
					? $detail['jumlah_bahan']
					: (isset($detail['jumlah_pecah'])
						? $detail['jumlah_pecah']
						: (isset($detail['jumlah']) ? $detail['jumlah'] : 0));
				$total_transaksi += $this->parse_angka_persediaan($jumlah);
			}

			foreach ($transaksi as $detail) {
				$jumlah = isset($detail['jumlah_bahan'])
					? $detail['jumlah_bahan']
					: (isset($detail['jumlah_pecah'])
						? $detail['jumlah_pecah']
						: (isset($detail['jumlah']) ? $detail['jumlah'] : 0));
				$hasil[] = array(
					'fase' => $fase,
					'id_persediaan' => $id_persediaan,
					'uuid_persediaan' => isset($row_sesudah['uuid_persediaan']) ? $row_sesudah['uuid_persediaan'] : '',
					'namabarang' => isset($row_sesudah['namabarang']) ? $row_sesudah['namabarang'] : '',
					'satuan' => isset($row_sesudah['satuan']) ? $row_sesudah['satuan'] : '',
					'hpp' => $this->parse_angka_persediaan($row_sesudah['hpp']),
					'spop' => isset($row_sesudah['spop']) ? (string) $row_sesudah['spop'] : '',
					'saldo_sebelum' => $total_sebelum,
					'jumlah_transaksi_total' => $total_transaksi,
					'jumlah_transaksi' => $this->parse_angka_persediaan($jumlah),
					'id_transaksi' => $this->generate_saldo_negatif_first_value(
						$detail,
						array('id_penjualan', 'id_bahan', 'id_pecah', 'id_unit_produk', 'id')
					),
					'tanggal_transaksi' => $this->generate_saldo_negatif_first_value(
						$detail,
						array('tgl_jual', 'tgl_transaksi', 'tgl_po')
					),
					'referensi' => $this->generate_saldo_negatif_first_value(
						$detail,
						array('nmrkirim', 'nmrpesan', 'nama_unit')
					),
					'nama_transaksi' => $this->generate_saldo_negatif_first_value(
						$detail,
						array('nama_barang', 'nama_barang_bahan', 'uraian')
					),
					'unit_transaksi' => $this->generate_saldo_negatif_first_value(
						$detail,
						array('unit', 'satuan_bahan', 'satuan')
					),
					'total_10_sesudah' => $total_sesudah,
					'kekurangan_stok' => abs($total_sesudah),
					'kelebihan_transaksi' => max(0, $total_transaksi - max(0, $total_sebelum)),
					'keterangan_transaksi' => isset($detail['keterangan'])
						? (string) $detail['keterangan']
						: '',
				);
			}
		}

		return $hasil;
	}

	private function generate_saldo_negatif_first_value($row, $fields)
	{
		foreach ($fields as $field) {
			if (isset($row[$field]) && trim((string) $row[$field]) !== '') {
				return $row[$field];
			}
		}

		return '';
	}

	/**
	 * Setelah copy: isi field beli di persediaan target hanya dari tbl_pembelian (barang).
	 *
	 * Fase 1 — match uuid + nama + satuan + HPP + tanggal_beli=tgl_po
	 *           → beli = SUM(jumlah), total_10 = sa+beli, tanggal_beli=tgl_po, tgl_persediaan=tgl 1
	 * Fase 2 — sisa unmatched: cocokkan nama+satuan+HPP+tanggal_beli=tgl_po (SA ada), sync uuid
	 * Fase 3 — sisa unmatched: INSERT record persediaan baru (beli=jumlah, tanggal_beli=tgl_po)
	 *           → datatable "belum ada" harus 0
	 */
	private function proses_generate_apply_pembelian_ke_beli($bulan_target)
	{
		$ts = strtotime($bulan_target . '-01');
		if ($ts === false) {
			return array(
				'ok' => false,
				'matched' => array(),
				'unmatched' => array(),
				'matched_count' => 0,
				'unmatched_count' => 0,
				'updated_beli' => 0,
				'reset_beli' => 0,
				'total_pembelian' => 0,
				'uuid_synced' => 0,
				'matched_fase1' => 0,
				'matched_fase2' => 0,
				'inserted_fase3' => 0,
				'sum_jumlah_pembelian' => 0,
				'sum_beli_persediaan' => 0,
				'sum_nominal_pembelian' => 0,
				'sum_nominal_beli_persediaan' => 0,
				'total_beli_ok' => false,
				'total_nominal_beli_ok' => false,
				'unresolved_rows' => array(),
				'duplicate_production_rows' => array(),
				'unresolved_count' => 0,
				'duplicate_production_count' => 0,
			);
		}

		$tahun = (int) date('Y', $ts);
		$bulan = (int) date('m', $ts);
		$tgl_awal = date('Y-m-01', $ts);
		$tgl_akhir = date('Y-m-t', $ts);
		$tanggal_tampil_bulan = date('d/m/Y', $ts);
		$has_tgl_persediaan = $this->db->field_exists('tgl_persediaan', 'persediaan');
		$has_tanggal = $this->db->field_exists('tanggal', 'persediaan');
		$has_uuid_barang_persediaan = $this->db->field_exists('uuid_barang', 'persediaan');
		$tgl_berikutnya = date('Y-m-01', strtotime('+1 month', $ts));
		$target_filter = $this->generate_persediaan_target_bulan_filter($tgl_awal, $tgl_berikutnya);

		$persediaan_rows = $this->db->query(
			"SELECT `id`, `uuid_persediaan`"
				. ($has_uuid_barang_persediaan ? ", `uuid_barang`" : ", '' AS `uuid_barang`")
				. ", `namabarang`, `satuan`, `hpp`, `beli`, `sa`, `tanggal_beli`
				" . ($has_tgl_persediaan ? ', `tgl_persediaan`' : '') . "
			 FROM `persediaan`
			 WHERE " . $target_filter['where'] . "
			 ORDER BY `id` ASC",
			$target_filter['params']
		)->result();

		$index = array();
		$index_nama = array();
		$index_nama_with_sa = array();
		$index_uuid_persediaan = array();
		$index_uuid_barang = array();
		$by_id = array();
		foreach ($persediaan_rows as $p) {
			$pid = (int) $p->id;
			$by_id[$pid] = $p;
			$tanggal_beli_key = $this->normalize_tanggal_po_persediaan(
				isset($p->tanggal_beli) ? $p->tanggal_beli : ''
			);
			$uuid_persediaan_key = strtolower(trim((string) $p->uuid_persediaan));
			if ($uuid_persediaan_key !== '' && !isset($index_uuid_persediaan[$uuid_persediaan_key])) {
				$index_uuid_persediaan[$uuid_persediaan_key] = $pid;
			}
			$uuid_barang_key = strtolower(trim((string) $p->uuid_barang));
			if ($uuid_barang_key !== '' && !isset($index_uuid_barang[$uuid_barang_key])) {
				$index_uuid_barang[$uuid_barang_key] = $pid;
			}

			$key = $this->generate_match_key_pembelian_persediaan_exact(
				isset($p->uuid_persediaan) ? $p->uuid_persediaan : '',
				isset($p->namabarang) ? $p->namabarang : '',
				isset($p->satuan) ? $p->satuan : '',
				isset($p->hpp) ? $p->hpp : ''
			);
			if ($key !== '' && $tanggal_beli_key !== '') {
				$key .= '|' . $tanggal_beli_key;
				if (!isset($index[$key])) {
					$index[$key] = $pid;
				}
			}

			$key3 = $this->generate_match_key_pembelian_nama_satuan_hpp_exact(
				isset($p->namabarang) ? $p->namabarang : '',
				isset($p->satuan) ? $p->satuan : '',
				isset($p->hpp) ? $p->hpp : ''
			);
			if ($key3 === '' || $tanggal_beli_key === '') {
				continue;
			}
			$key3 .= '|' . $tanggal_beli_key;
			if (!isset($index_nama[$key3])) {
				$index_nama[$key3] = $pid;
			}
			$sa_val = $this->parse_angka_persediaan(isset($p->sa) ? $p->sa : 0);
			if ($sa_val > 0 && !isset($index_nama_with_sa[$key3])) {
				$index_nama_with_sa[$key3] = $pid;
			}
		}

		$purchase_rows_by_table = array();
		$unresolved_purchase_rows = array();
		$duplicate_production_purchase_rows = array();
		$production_duplicate_counts = array();
		if ($this->db->table_exists('sys_unit_produk')) {
			$production_rows = $this->db->query(
				"SELECT `tgl_transaksi`, `nama_barang`, `jumlah_produksi`, `satuan`, `harga_satuan`
				 FROM `sys_unit_produk`
				 WHERE `tgl_transaksi` IS NOT NULL AND `tgl_transaksi` <> '0000-00-00'
				   AND DATE(`tgl_transaksi`) >= ? AND DATE(`tgl_transaksi`) <= ?",
				array($tgl_awal, $tgl_akhir)
			);
			if ($production_rows === false) {
				$error = $this->db->error();
				throw new Exception('Gagal membaca sumber produksi untuk pemeriksaan duplikasi: '
					. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
			}
			foreach ($production_rows->result() as $production_row) {
				$key = $this->generate_match_key_production_source(
					$production_row->tgl_transaksi,
					$production_row->nama_barang,
					$production_row->satuan,
					$production_row->harga_satuan,
					$production_row->jumlah_produksi
				);
				if ($key !== '') {
					$production_duplicate_counts[$key] = isset($production_duplicate_counts[$key])
						? $production_duplicate_counts[$key] + 1
						: 1;
				}
			}
		}
		$has_sys_nama_barang = $this->db->table_exists('sys_nama_barang')
			&& $this->db->field_exists('uuid_barang', 'sys_nama_barang')
			&& $this->db->field_exists('nama_barang', 'sys_nama_barang');
		$has_sys_nama_barang_satuan = $has_sys_nama_barang
			&& $this->db->field_exists('satuan', 'sys_nama_barang');
		$has_sys_nama_barang_id = $has_sys_nama_barang
			&& $this->db->field_exists('id', 'sys_nama_barang');
		$has_kode_barang_persediaan = $this->db->field_exists('kode_barang', 'persediaan');
		$has_kode_persediaan = $this->db->field_exists('kode', 'persediaan');
		foreach (array('tbl_pembelian') as $tabel) {
			if (!$this->db->table_exists($tabel)) {
				continue;
			}

			$has_uuid = $this->db->field_exists('uuid_persediaan', $tabel);
			$select_uuid = $has_uuid
				? "TRIM(COALESCE(pb.`uuid_persediaan`, '')) AS uuid_persediaan"
				: "'' AS uuid_persediaan";
			$has_uuid_barang = $this->db->field_exists('uuid_barang', $tabel);
			$select_uuid_barang = $has_uuid_barang
				? "TRIM(COALESCE(pb.`uuid_barang`, '')) AS uuid_barang"
				: "'' AS uuid_barang";
			$has_uuid_spop = $this->db->field_exists('uuid_spop', $tabel);
			$select_uuid_spop = $has_uuid_spop
				? "TRIM(COALESCE(pb.`uuid_spop`, '')) AS uuid_spop"
				: "'' AS uuid_spop";
			$manual_reference_fields = array(
				'uuid_persediaan_refered_manual',
				'nama_barang_refered_manual',
				'satuan_refered_manual',
				'hpp_refered_manual',
			);
			$select_manual_reference = array();
			foreach ($manual_reference_fields as $field) {
				$select_manual_reference[] = $this->db->field_exists($field, $tabel)
					? "TRIM(COALESCE(pb.`{$field}`, '')) AS `{$field}`"
					: "'' AS `{$field}`";
			}
			$has_kategori = $this->db->field_exists('kategori', $tabel);
			$select_kategori = $has_kategori
				? "TRIM(COALESCE(pb.`kategori`, '')) AS kategori"
				: "'Barang' AS kategori";
			$has_purchase_stock_id = $this->db->field_exists('id_persediaan_barang', $tabel);
			$join_reference_stock = $has_purchase_stock_id
				? 'LEFT JOIN `persediaan` AS `p_ref` ON `p_ref`.`id` = pb.`id_persediaan_barang`'
				: '';
			$select_reference_uuid_barang = $has_uuid_barang_persediaan
				? "COALESCE(p_ref.`uuid_barang`, '')"
				: "''";
			$select_reference_kode_barang = $has_kode_barang_persediaan
				? "COALESCE(p_ref.`kode_barang`, '')"
				: "''";
			$select_reference_kode = $has_kode_persediaan
				? "COALESCE(p_ref.`kode`, '')"
				: "''";
			$select_reference_stock = $has_purchase_stock_id
				? "COALESCE(pb.`id_persediaan_barang`, 0) AS id_persediaan_barang,
					COALESCE(p_ref.`namabarang`, '') AS ref_namabarang,
					COALESCE(p_ref.`satuan`, '') AS ref_satuan,
					COALESCE(p_ref.`hpp`, '') AS ref_hpp,
					COALESCE(p_ref.`uuid_persediaan`, '') AS ref_uuid_persediaan,
					{$select_reference_uuid_barang} AS ref_uuid_barang,
					{$select_reference_kode_barang} AS ref_kode_barang,
					{$select_reference_kode} AS ref_kode"
				: "0 AS id_persediaan_barang, '' AS ref_namabarang, '' AS ref_satuan,
					'' AS ref_hpp, '' AS ref_uuid_persediaan, '' AS ref_uuid_barang,
					'' AS ref_kode_barang, '' AS ref_kode";

			$master_uuid_parts = array();
			if ($has_uuid_barang) {
				$master_uuid_parts[] = "NULLIF(TRIM(pb.`uuid_barang`), '')";
			}
			if ($has_purchase_stock_id && $has_uuid_barang_persediaan) {
				$master_uuid_parts[] = "NULLIF(TRIM(p_ref.`uuid_barang`), '')";
			}
			$master_uuid_sql = !empty($master_uuid_parts)
				? 'COALESCE(' . implode(', ', $master_uuid_parts) . ')'
				: 'NULL';
			$master_order_sql = $has_sys_nama_barang_id ? ' ORDER BY m.`id` DESC' : '';
			$select_master_name = $has_sys_nama_barang
				? "(SELECT m.`nama_barang` FROM `sys_nama_barang` AS `m`
					WHERE m.`uuid_barang` = {$master_uuid_sql}
					{$master_order_sql} LIMIT 1)"
				: "''";
			$select_master_satuan = $has_sys_nama_barang_satuan
				? "(SELECT m.`satuan` FROM `sys_nama_barang` AS `m`
					WHERE m.`uuid_barang` = {$master_uuid_sql}
					{$master_order_sql} LIMIT 1)"
				: "''";
			$select_master_barang = $has_sys_nama_barang
				? "CASE WHEN TRIM(COALESCE(pb.`uraian`, '')) = '' THEN {$select_master_name} ELSE '' END AS master_namabarang,
					CASE WHEN TRIM(COALESCE(pb.`satuan`, '')) = '' THEN {$select_master_satuan} ELSE '' END AS master_satuan"
				: "'' AS master_namabarang, '' AS master_satuan";

			$purchase_query = $this->db->query(
				"SELECT pb.`id`, pb.`tgl_po`, pb.`spop`, pb.`uraian`, pb.`jumlah`, pb.`satuan`,
					pb.`harga_satuan`, pb.`harga_total`, pb.`supplier_nama`, pb.`kode_barang`,
					pb.`konsumen`, pb.`statuslu`, pb.`nmrfakturkwitansi`,
					{$select_uuid}, {$select_uuid_barang}, {$select_uuid_spop}, {$select_kategori},
					" . implode(', ', $select_manual_reference) . ",
					{$select_reference_stock}, {$select_master_barang}
				 FROM `{$tabel}` AS `pb`
				 {$join_reference_stock}
				 WHERE pb.`tgl_po` IS NOT NULL AND pb.`tgl_po` <> '0000-00-00'
				   AND DATE(pb.`tgl_po`) >= ? AND DATE(pb.`tgl_po`) <= ?
				 ORDER BY pb.`tgl_po` ASC, pb.`spop` ASC, pb.`id` ASC",
				array($tgl_awal, $tgl_akhir)
			);
			if ($purchase_query === false) {
				$error = $this->db->error();
				throw new Exception('Gagal membaca data pembelian bulan target: '
					. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
			}

			$rows = $purchase_query->result();
			$processable_rows = array();
			foreach ($rows as $purchase_row) {
				$uuid = trim((string) $purchase_row->uuid_persediaan);
				$uuid_barang = trim((string) $purchase_row->uuid_barang);
				$manual_uuid = trim((string) $purchase_row->uuid_persediaan_refered_manual);
				$manual_name = trim((string) $purchase_row->nama_barang_refered_manual);
				$manual_satuan = trim((string) $purchase_row->satuan_refered_manual);
				$manual_hpp = trim((string) $purchase_row->hpp_refered_manual);
				$ref_uuid = trim((string) $purchase_row->ref_uuid_persediaan);
				$ref_uuid_barang = trim((string) $purchase_row->ref_uuid_barang);
				$uraian = trim((string) $purchase_row->uraian);
				$satuan = trim((string) $purchase_row->satuan);
				$kode_barang = trim((string) $purchase_row->kode_barang);
				$harga = $purchase_row->harga_satuan;
				$target_fallback = null;

				if ($uuid === '' && $manual_uuid !== '') {
					$uuid = $manual_uuid;
				}
				if ($uuid === '' && $ref_uuid !== '') {
					$uuid = $ref_uuid;
				}
				if ($uuid_barang === '' && $ref_uuid_barang !== '') {
					$uuid_barang = $ref_uuid_barang;
				}

				$target_uuid_key = strtolower($uuid);
				$target_barang_key = strtolower($uuid_barang);
				if ($target_uuid_key !== '' && isset($index_uuid_persediaan[$target_uuid_key])) {
					$target_fallback = $by_id[$index_uuid_persediaan[$target_uuid_key]];
				} elseif ($target_barang_key !== '' && isset($index_uuid_barang[$target_barang_key])) {
					$target_fallback = $by_id[$index_uuid_barang[$target_barang_key]];
				}

				if ($uraian === '') {
					$uraian = $manual_name;
					if ($uraian === '') {
						$uraian = trim((string) $purchase_row->ref_namabarang);
					}
					if ($uraian === '') {
						$uraian = trim((string) $purchase_row->master_namabarang);
					}
					if ($uraian === '' && $target_fallback) {
						$uraian = trim((string) $target_fallback->namabarang);
					}
				}
				if ($satuan === '') {
					$satuan = $manual_satuan;
					if ($satuan === '') {
						$satuan = trim((string) $purchase_row->ref_satuan);
					}
					if ($satuan === '') {
						$satuan = trim((string) $purchase_row->master_satuan);
					}
					if ($satuan === '' && $target_fallback) {
						$satuan = trim((string) $target_fallback->satuan);
					}
				}
				if ($this->parse_angka_persediaan($harga) <= 0) {
					$harga = $manual_hpp;
					if ($this->parse_angka_persediaan($harga) <= 0) {
						$harga = $purchase_row->ref_hpp;
					}
					if ($this->parse_angka_persediaan($harga) <= 0 && $target_fallback) {
						$harga = $target_fallback->hpp;
					}
				}
				if ($uuid === '' && $target_fallback) {
					$uuid = trim((string) $target_fallback->uuid_persediaan);
				}
				if ($kode_barang === '') {
					$kode_barang = trim((string) $purchase_row->ref_kode_barang);
					if ($kode_barang === '') {
						$kode_barang = trim((string) $purchase_row->ref_kode);
					}
				}

				$purchase_row->uuid_persediaan = $uuid;
				$purchase_row->uuid_barang = $uuid_barang;
				$purchase_row->uraian = $uraian;
				$purchase_row->satuan = $satuan;
				$purchase_row->kode_barang = $kode_barang;
				$purchase_row->harga_satuan = $harga;

				if ($uraian === '' || $satuan === '') {
					$reason = 'Nama barang atau satuan kosong dan tidak dapat dipetakan dari referensi persediaan.';
					$unresolved_purchase_rows[] = array(
						'sumber' => $tabel,
						'id_sumber' => (int) $purchase_row->id,
						'tanggal' => (string) $purchase_row->tgl_po,
						'nama_barang' => $uraian,
						'satuan' => $satuan,
						'jumlah' => $this->format_angka_persediaan($purchase_row->jumlah),
						'hpp' => $this->format_angka_persediaan($harga),
						'status' => 'TIDAK DIPROSES',
						'keterangan' => $reason
							. ' id_persediaan_barang=' . (int) $purchase_row->id_persediaan_barang
							. ', uuid_persediaan=' . ($uuid !== '' ? $uuid : 'kosong')
							. ', uuid_barang=' . ($uuid_barang !== '' ? $uuid_barang : 'kosong') . '.',
					);
					continue;
				}

				$production_key = $this->generate_match_key_production_source(
					$purchase_row->tgl_po,
					$uraian,
					$satuan,
					$harga,
					$purchase_row->jumlah
				);
				if (strtolower(trim((string) $purchase_row->spop)) === 'produksi'
					&& $production_key !== ''
					&& !empty($production_duplicate_counts[$production_key])) {
					$production_duplicate_counts[$production_key]--;
					$duplicate_production_purchase_rows[] = array(
						'sumber' => $tabel,
						'id_sumber' => (int) $purchase_row->id,
						'tanggal' => (string) $purchase_row->tgl_po,
						'nama_barang' => $uraian,
						'satuan' => $satuan,
						'jumlah' => $this->format_angka_persediaan($purchase_row->jumlah),
						'hpp' => $this->format_angka_persediaan($harga),
						'status' => 'DUPLIKAT PRODUKSI',
						'keterangan' => 'Record tbl_pembelian spop=produksi sama dengan sys_unit_produk; stok masuk diterapkan satu kali melalui sys_unit_produk.',
					);
					continue;
				}

				$processable_rows[] = $purchase_row;
			}
			$purchase_rows_by_table[$tabel] = $processable_rows;
		}

		// Pastikan tgl_persediaan = tanggal 1 bulan target pada record hasil copy
		if ($has_tgl_persediaan && !empty($persediaan_rows)) {
			$this->db->query(
				"UPDATE `persediaan`
				 SET `tgl_persediaan` = ?
				 WHERE (`tgl_persediaan` IS NULL OR `tgl_persediaan` = '' OR `tgl_persediaan` = '0000-00-00')
				   AND `tanggal_beli` >= ? AND `tanggal_beli` < ?",
				array($tgl_awal, $tgl_awal, $tgl_berikutnya)
			);
		}

		// Reset beli target dulu (beli bulan ini = dari pembelian), lalu isi dari match.
		$reset_beli = 0;
		if (!empty($persediaan_rows)) {
			$this->db->query(
				"UPDATE `persediaan` SET `beli` = '0' WHERE " . $target_filter['where'],
				$target_filter['params']
			);
			$reset_beli = count($persediaan_rows);
		}

		$agg_beli = array();
		$agg_tgl_po = array();
		$agg_spop = array();
		$agg_uuid_spop = array();
		$matched = array();
		$unmatched = array();
		$total_pembelian = 0;
		$sum_jumlah_pembelian = 0.0;
		$sum_nominal_pembelian = 0.0;
		$sum_nominal_beli_persediaan = 0.0;
		$no_m = 0;
		$matched_fase1 = 0;

		foreach (array('tbl_pembelian') as $tabel) {
			if (!isset($purchase_rows_by_table[$tabel])) {
				continue;
			}
			$rows = $purchase_rows_by_table[$tabel];

			foreach ($rows as $r) {
				$total_pembelian++;
				$uuid = isset($r->uuid_persediaan) ? trim((string) $r->uuid_persediaan) : '';
				$uraian = isset($r->uraian) ? trim((string) $r->uraian) : '';
				$satuan = isset($r->satuan) ? trim((string) $r->satuan) : '';
				$harga = isset($r->harga_satuan) ? $r->harga_satuan : 0;
				$jumlah = $this->parse_angka_persediaan(isset($r->jumlah) ? $r->jumlah : 0);
				$sum_jumlah_pembelian += $jumlah;
				$harga_n = $this->parse_angka_persediaan($harga);
				$harga_total = $jumlah * $harga_n;
				$sum_nominal_pembelian += $harga_total;
				$tgl_po_norm = $this->normalize_tanggal_po_persediaan(isset($r->tgl_po) ? $r->tgl_po : '');

				$key = $this->generate_match_key_pembelian_persediaan_exact($uuid, $uraian, $satuan, $harga);
				if ($key !== '' && $tgl_po_norm !== '') {
					$key .= '|' . $tgl_po_norm;
				}
				$base = array(
					'sumber_tabel' => $tabel,
					'id_pembelian' => isset($r->id) ? (int) $r->id : 0,
					'tgl_po' => isset($r->tgl_po) ? (string) $r->tgl_po : '',
					'tgl_po_norm' => $tgl_po_norm,
					'spop' => isset($r->spop) ? (string) $r->spop : '',
					'kategori' => isset($r->kategori) ? (string) $r->kategori : '',
					'nmrfakturkwitansi' => isset($r->nmrfakturkwitansi) ? (string) $r->nmrfakturkwitansi : '',
					'supplier_nama' => isset($r->supplier_nama) ? (string) $r->supplier_nama : '',
					'kode_barang' => isset($r->kode_barang) ? (string) $r->kode_barang : '',
					'uraian' => $uraian,
					'jumlah' => $this->format_angka_persediaan($jumlah),
					'satuan' => $satuan,
					'konsumen' => isset($r->konsumen) ? (string) $r->konsumen : '',
					'harga_satuan' => isset($r->harga_satuan) ? (string) $r->harga_satuan : '',
					'harga_total' => $this->format_angka_persediaan($harga_total),
					'statuslu' => isset($r->statuslu) ? (string) $r->statuslu : '',
					'uuid_persediaan' => $uuid,
					'uuid_barang' => isset($r->uuid_barang) ? trim((string) $r->uuid_barang) : '',
					'uuid_spop' => isset($r->uuid_spop) ? trim((string) $r->uuid_spop) : '',
				);

				if ($key !== '' && isset($index[$key])) {
					$pid = (int) $index[$key];
					if (!isset($agg_beli[$pid])) {
						$agg_beli[$pid] = 0.0;
					}
					$agg_beli[$pid] += $jumlah;
					if ($tgl_po_norm !== '') {
						$agg_tgl_po[$pid] = $tgl_po_norm;
					}
					if (trim((string) $base['spop']) !== '') {
						$agg_spop[$pid] = trim((string) $base['spop']);
					}
					if (trim((string) $base['uuid_spop']) !== '') {
						$agg_uuid_spop[$pid] = trim((string) $base['uuid_spop']);
					}

					$no_m++;
					$matched_fase1++;
					$pers = isset($by_id[$pid]) ? $by_id[$pid] : null;
					$base['no'] = $no_m;
					$base['status'] = 'MATCH';
					$base['match_fase'] = 1;
					$base['id_persediaan'] = $pid;
					$base['namabarang_persediaan'] = $pers ? (string) $pers->namabarang : '';
					$base['hpp_persediaan'] = $pers ? (string) $pers->hpp : '';
					$base['beli_baru'] = $this->format_angka_persediaan($agg_beli[$pid]);
					$base['keterangan'] = 'Cocok uuid+nama+satuan+hpp dan tanggal_beli=tgl_po.';
					$matched[] = $base;
				} else {
					$base['no'] = 0;
					$base['status'] = 'BELUM ADA';
					$base['match_fase'] = 0;
					$base['id_persediaan'] = 0;
					$base['namabarang_persediaan'] = '';
					$base['hpp_persediaan'] = '';
					$base['beli_baru'] = '';
					$base['keterangan'] = ($uuid === '')
						? 'uuid_persediaan kosong / tidak cocok dengan uuid+nama+satuan+hpp persediaan'
						: 'uuid+uraian+satuan+harga_satuan tidak cocok dengan record persediaan target';
					$unmatched[] = $base;
				}
			}
		}

		// Fase 2: unmatched → cocokkan nama+satuan+HPP+tanggal beli, prioritas SA>0
		$uuid_synced = 0;
		$matched_fase2 = 0;
		$still_unmatched = array();

		foreach ($unmatched as $urow) {
			$uuid = isset($urow['uuid_persediaan']) ? trim((string) $urow['uuid_persediaan']) : '';
			$uraian = isset($urow['uraian']) ? trim((string) $urow['uraian']) : '';
			$satuan = isset($urow['satuan']) ? trim((string) $urow['satuan']) : '';
			$harga = isset($urow['harga_satuan']) ? $urow['harga_satuan'] : 0;
			$jumlah = $this->parse_angka_persediaan(isset($urow['jumlah']) ? $urow['jumlah'] : 0);
			$tgl_po_norm = isset($urow['tgl_po_norm']) ? trim((string) $urow['tgl_po_norm']) : '';
			if ($tgl_po_norm === '') {
				$tgl_po_norm = $this->normalize_tanggal_po_persediaan(isset($urow['tgl_po']) ? $urow['tgl_po'] : '');
			}
			$key3 = $this->generate_match_key_pembelian_nama_satuan_hpp_exact($uraian, $satuan, $harga);
			if ($key3 !== '' && $tgl_po_norm !== '') {
				$key3 .= '|' . $tgl_po_norm;
			}

			$pid = 0;
			if ($key3 !== '') {
				if (isset($index_nama_with_sa[$key3])) {
					$pid = (int) $index_nama_with_sa[$key3];
				} elseif (isset($index_nama[$key3])) {
					$pid = (int) $index_nama[$key3];
				}
			}

			if ($pid > 0) {
				$pers = isset($by_id[$pid]) ? $by_id[$pid] : null;
				$uuid_lama = $pers ? trim((string) $pers->uuid_persediaan) : '';
				if ($uuid === '') {
					$uuid = $uuid_lama;
				}
				$uuid_conflict_id = ($uuid !== '' && isset($index_uuid_persediaan[strtolower($uuid)]))
					? (int) $index_uuid_persediaan[strtolower($uuid)]
					: 0;

				if ($uuid_conflict_id > 0 && $uuid_conflict_id !== $pid) {
					if ($uuid_lama === '' && $this->db->field_exists('uuid_persediaan', 'persediaan')) {
						$this->db->set('uuid_persediaan', "replace(uuid(),'-','')", FALSE);
						$uuid_generated = $this->db->where('id', $pid)->update('persediaan');
						if (!$uuid_generated) {
							$error = $this->db->error();
							throw new Exception('Gagal membuat UUID unik untuk lot pembelian: '
								. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
						}
						$row_uuid = $this->db->select('uuid_persediaan')->where('id', $pid)->limit(1)->get('persediaan')->row();
						$uuid_lama = $row_uuid ? trim((string) $row_uuid->uuid_persediaan) : '';
					}
					$uuid = $uuid_lama;
				} elseif ($uuid !== '' && strtolower($uuid_lama) !== strtolower($uuid)) {
					$this->db->where('id', $pid);
					$uuid_updated = $this->db->update('persediaan', array('uuid_persediaan' => $uuid));
					if (!$uuid_updated) {
						$error = $this->db->error();
						throw new Exception('Gagal menyamakan UUID lot pembelian: '
							. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
					}
					$uuid_synced++;
					if ($pers) {
						$pers->uuid_persediaan = $uuid;
						$by_id[$pid] = $pers;
					}
				}
				if ($uuid !== '') {
					$index_uuid_persediaan[strtolower($uuid)] = $pid;
					$urow['uuid_persediaan'] = $uuid;
					if ($pers) {
						$pers->uuid_persediaan = $uuid;
						$by_id[$pid] = $pers;
					}
				}

				$key_baru = $this->generate_match_key_pembelian_persediaan_exact($uuid, $uraian, $satuan, $harga);
				if ($key_baru !== '' && $tgl_po_norm !== '') {
					$key_baru .= '|' . $tgl_po_norm;
				}
				if ($key_baru !== '' && $uuid !== '') {
					$index[$key_baru] = $pid;
				}

				if (!isset($agg_beli[$pid])) {
					$agg_beli[$pid] = 0.0;
				}
				$agg_beli[$pid] += $jumlah;
				if ($tgl_po_norm !== '') {
					$agg_tgl_po[$pid] = $tgl_po_norm;
				}
				if (trim((string) $urow['spop']) !== '') {
					$agg_spop[$pid] = trim((string) $urow['spop']);
				}
				if (trim((string) $urow['uuid_spop']) !== '') {
					$agg_uuid_spop[$pid] = trim((string) $urow['uuid_spop']);
				}

				$no_m++;
				$matched_fase2++;
				$urow['no'] = $no_m;
				$urow['status'] = 'MATCH_SYNC_UUID';
				$urow['match_fase'] = 2;
				$urow['id_persediaan'] = $pid;
				$urow['namabarang_persediaan'] = $pers ? (string) $pers->namabarang : $uraian;
				$urow['hpp_persediaan'] = $pers ? (string) $pers->hpp : (string) $harga;
				$urow['beli_baru'] = $this->format_angka_persediaan($agg_beli[$pid]);
				$urow['uuid_persediaan_lama'] = $uuid_lama;
				$urow['keterangan'] = 'Fase2: cocok nama+satuan+hpp dan tanggal_beli=tgl_po; uuid disamakan.';
				$matched[] = $urow;
			} else {
				$still_unmatched[] = $urow;
			}
		}

		// Apply beli + total_10 + tanggal pada record match fase1/2
		$updated_beli = 0;
		$updated_total10 = 0;
		foreach ($agg_beli as $pid => $sum_jumlah) {
			$beli_tampil = $this->format_angka_persediaan($sum_jumlah);
			$pers = isset($by_id[$pid]) ? $by_id[$pid] : null;
			$sa_val = $pers
				? $this->parse_angka_persediaan(isset($pers->sa) ? $pers->sa : 0)
				: 0.0;
			if (!$pers) {
				$row_fresh = $this->db->select('sa')->where('id', (int) $pid)->limit(1)->get('persediaan')->row();
				if ($row_fresh) {
					$sa_val = $this->parse_angka_persediaan(isset($row_fresh->sa) ? $row_fresh->sa : 0);
				}
			}
			$hpp_beli = $this->parse_angka_persediaan($pers && isset($pers->hpp) ? $pers->hpp : 0);
			$sum_nominal_beli_persediaan += (float) $sum_jumlah * $hpp_beli;
			$total_10_baru = $sa_val + (float) $sum_jumlah;
			$total_10_tampil = $this->format_angka_persediaan($total_10_baru);

			$data_upd = array(
				'beli' => $beli_tampil,
				'total_10' => $total_10_tampil,
			);
			if ($has_tgl_persediaan) {
				$data_upd['tgl_persediaan'] = $tgl_awal;
			}
			if (!empty($agg_tgl_po[$pid])) {
				$data_upd['tanggal_beli'] = $agg_tgl_po[$pid];
				if ($has_tanggal) {
					$data_upd['tanggal'] = date('d/m/Y', strtotime($agg_tgl_po[$pid]));
				}
			} elseif ($has_tanggal) {
				$data_upd['tanggal'] = $tanggal_tampil_bulan;
			}
			if (isset($agg_spop[$pid]) && $this->db->field_exists('spop', 'persediaan')) {
				$data_upd['spop'] = $agg_spop[$pid];
			}
			if (isset($agg_uuid_spop[$pid]) && $this->db->field_exists('uuid_spop', 'persediaan')) {
				$data_upd['uuid_spop'] = $agg_uuid_spop[$pid];
			}

			$this->db->where('id', (int) $pid);
			$this->db->update('persediaan', $data_upd);
			$updated_beli++;
			$updated_total10++;

			foreach ($matched as $mi => $mrow) {
				if ((int) $mrow['id_persediaan'] === (int) $pid) {
					$matched[$mi]['beli_baru'] = $beli_tampil;
					$matched[$mi]['total_10_baru'] = $total_10_tampil;
					$matched[$mi]['sa'] = $this->format_angka_persediaan($sa_val);
					$matched[$mi]['tanggal_beli_baru'] = isset($data_upd['tanggal_beli']) ? $data_upd['tanggal_beli'] : '';
					$matched[$mi]['tgl_persediaan_baru'] = $tgl_awal;
				}
			}
		}

		// Fase 3: insert record baru dari sisa unmatched → datatable "belum ada" jadi 0
		$inserted_fase3 = 0;
		$row_max = $this->db->query("SELECT MAX(`id`) AS max_id FROM `persediaan`")->row();
		$next_id = ($row_max && $row_max->max_id) ? ((int) $row_max->max_id + 1) : 1;
		$unmatched = array();

		foreach ($still_unmatched as $urow) {
			$uraian = isset($urow['uraian']) ? trim((string) $urow['uraian']) : '';
			$satuan = isset($urow['satuan']) ? trim((string) $urow['satuan']) : '';
			$jumlah = $this->parse_angka_persediaan(isset($urow['jumlah']) ? $urow['jumlah'] : 0);
			$harga = isset($urow['harga_satuan']) ? $urow['harga_satuan'] : 0;
			$hpp_n = $this->parse_angka_persediaan($harga);
			$uuid = isset($urow['uuid_persediaan']) ? trim((string) $urow['uuid_persediaan']) : '';
			$tgl_po_norm = isset($urow['tgl_po_norm']) ? trim((string) $urow['tgl_po_norm']) : '';
			if ($tgl_po_norm === '') {
				$tgl_po_norm = $this->normalize_tanggal_po_persediaan(isset($urow['tgl_po']) ? $urow['tgl_po'] : '');
			}
			if ($tgl_po_norm === '') {
				$tgl_po_norm = $tgl_awal;
			}
			if ($uuid !== '' && isset($index_uuid_persediaan[strtolower($uuid)])) {
				$uuid = '';
			}

			if ($uraian === '' || $satuan === '' || $jumlah <= 0) {
				$urow['no'] = count($unmatched) + 1;
				$urow['status'] = 'BELUM ADA';
				$urow['keterangan'] = 'Skip insert: uraian/satuan kosong atau jumlah <= 0';
				$unmatched[] = $urow;
				continue;
			}

			$beli_tampil = $this->format_angka_persediaan($jumlah);
			$total_10_tampil = $beli_tampil; // sa=0 untuk record baru
			$nilai_tampil = $this->format_angka_persediaan($jumlah * $hpp_n);
			$kategori = (isset($urow['sumber_tabel']) && $urow['sumber_tabel'] === 'tbl_pembelian_jasa')
				? 'jasa'
				: 'barang';

			$new_id = $next_id++;
			$data_insert = array(
				'id' => $new_id,
				'tanggal_beli' => $tgl_po_norm,
				'namabarang' => $uraian,
				'satuan' => $satuan,
				'hpp' => $this->format_angka_persediaan($hpp_n),
				'sa' => '0',
				'beli' => $beli_tampil,
				'penjualan' => 0,
				'pecah_satuan' => 0,
				'bahan_produksi' => 0,
				'total_10' => $total_10_tampil,
				'nilai_persediaan' => $nilai_tampil,
				'tuj' => $total_10_tampil,
				'spop' => isset($urow['spop']) ? (string) $urow['spop'] : '0',
			);
			if ($uuid !== '' && $this->db->field_exists('uuid_persediaan', 'persediaan')) {
				$data_insert['uuid_persediaan'] = $uuid;
			}
			if (!empty($urow['uuid_spop']) && $this->db->field_exists('uuid_spop', 'persediaan')) {
				$data_insert['uuid_spop'] = (string) $urow['uuid_spop'];
			}
			if ($has_tgl_persediaan) {
				$data_insert['tgl_persediaan'] = $tgl_awal;
			}
			if ($has_tanggal) {
				$data_insert['tanggal'] = date('d/m/Y', strtotime($tgl_po_norm));
			}
			if ($this->db->field_exists('kategori', 'persediaan')) {
				$data_insert['kategori'] = $kategori;
			}
			if ($this->db->field_exists('kode_barang', 'persediaan') && !empty($urow['kode_barang'])) {
				$data_insert['kode_barang'] = (string) $urow['kode_barang'];
			}
			if ($this->db->field_exists('uuid_barang', 'persediaan') && !empty($urow['uuid_barang'])) {
				$data_insert['uuid_barang'] = (string) $urow['uuid_barang'];
			}
			if ($this->db->field_exists('uuid_spop', 'persediaan') && !empty($urow['uuid_spop'])) {
				$data_insert['uuid_spop'] = (string) $urow['uuid_spop'];
			}
			if ($this->db->field_exists('uuid_persediaan_lama', 'persediaan')) {
				$data_insert['uuid_persediaan_lama'] = 'gen_pembelian:' . (int) (isset($urow['id_pembelian']) ? $urow['id_pembelian'] : 0);
			}

			$db_debug = $this->db->db_debug;
			$this->db->db_debug = false;
			if ($uuid !== '' && $this->db->field_exists('uuid_persediaan', 'persediaan')) {
				$data_insert['uuid_persediaan'] = $uuid;
				$insert_ok = $this->db->insert('persediaan', $data_insert);
			} else {
				if ($this->db->field_exists('uuid_persediaan', 'persediaan')) {
					unset($data_insert['uuid_persediaan']);
				}
				$this->db->set('uuid_persediaan', "replace(uuid(),'-','')", FALSE);
				$insert_ok = $this->db->insert('persediaan', $data_insert);
			}
			$this->db->db_debug = $db_debug;

			if (!$insert_ok) {
				$db_err = $this->db->error();
				$urow['no'] = count($unmatched) + 1;
				$urow['status'] = 'BELUM ADA';
				$urow['keterangan'] = 'Gagal insert: ' . (isset($db_err['message']) ? $db_err['message'] : 'error DB');
				$unmatched[] = $urow;
				continue;
			}

			if ($uuid === '' && $this->db->field_exists('uuid_persediaan', 'persediaan')) {
				$row_uuid = $this->db->select('uuid_persediaan')->where('id', $new_id)->limit(1)->get('persediaan')->row();
				$uuid = $row_uuid ? trim((string) $row_uuid->uuid_persediaan) : '';
			}
			if ($uuid !== '') {
				$index_uuid_persediaan[strtolower($uuid)] = $new_id;
			}

			$inserted_fase3++;
			$updated_beli++;
			$sum_nominal_beli_persediaan += $jumlah * $hpp_n;
			$no_m++;
			$urow['no'] = $no_m;
			$urow['status'] = 'INSERT_BARU';
			$urow['match_fase'] = 3;
			$urow['id_persediaan'] = $new_id;
			$urow['uuid_persediaan'] = $uuid;
			$urow['namabarang_persediaan'] = $uraian;
			$urow['hpp_persediaan'] = $this->format_angka_persediaan($hpp_n);
			$urow['beli_baru'] = $beli_tampil;
			$urow['total_10_baru'] = $total_10_tampil;
			$urow['sa'] = '0';
			$urow['tanggal_beli_baru'] = $tgl_po_norm;
			$urow['tgl_persediaan_baru'] = $tgl_awal;
			$urow['keterangan'] = 'Fase3: tidak ada record dengan tanggal_beli yang sama; dibuat record lot baru dengan tanggal_beli=tgl_po dan tgl_persediaan=tgl 1 bulan.';
			$matched[] = $urow;
		}

		foreach ($matched as $mi => $mrow) {
			$matched[$mi]['no'] = $mi + 1;
		}

		// Verifikasi total beli persediaan (bulan target via tgl_persediaan/tanggal_beli) = total jumlah pembelian
		$row_sum_beli = $this->db->query(
			"SELECT COALESCE(SUM(CAST(REPLACE(REPLACE(TRIM(COALESCE(`beli`,'0')), ',', ''), ' ', '') AS DECIMAL(20,4))), 0) AS total_beli
			 FROM `persediaan` WHERE " . $target_filter['where'],
			$target_filter['params']
		)->row();
		$sum_beli_persediaan = $row_sum_beli ? (float) $row_sum_beli->total_beli : 0.0;
		$total_beli_ok = abs($sum_beli_persediaan - $sum_jumlah_pembelian) < 0.0001;
		$total_nominal_beli_ok = abs($sum_nominal_beli_persediaan - $sum_nominal_pembelian) < 0.01;

		return array(
			'ok' => true,
			'matched' => $matched,
			'unmatched' => $unmatched,
			'matched_count' => count($matched),
			'unmatched_count' => count($unmatched),
			'updated_beli' => $updated_beli,
			'updated_total10_beli' => $updated_total10,
			'reset_beli' => $reset_beli,
			'total_pembelian' => $total_pembelian,
			'uuid_synced' => $uuid_synced,
			'matched_fase1' => $matched_fase1,
			'matched_fase2' => $matched_fase2,
			'inserted_fase3' => $inserted_fase3,
			'sum_jumlah_pembelian' => $sum_jumlah_pembelian,
			'sum_beli_persediaan' => $sum_beli_persediaan,
			'sum_nominal_pembelian' => $sum_nominal_pembelian,
			'sum_nominal_beli_persediaan' => $sum_nominal_beli_persediaan,
			'total_beli_ok' => $total_beli_ok,
			'total_nominal_beli_ok' => $total_nominal_beli_ok,
			'unresolved_rows' => $unresolved_purchase_rows,
			'duplicate_production_rows' => $duplicate_production_purchase_rows,
			'unresolved_count' => count($unresolved_purchase_rows),
			'duplicate_production_count' => count($duplicate_production_purchase_rows),
			'tgl_awal' => $tgl_awal,
			'tgl_akhir' => $tgl_akhir,
		);
	}

	/**
	 * Normalisasi tgl_po → Y-m-d.
	 */
	private function normalize_tanggal_po_persediaan($tgl_po)
	{
		$t = trim((string) $tgl_po);
		if ($t === '' || $t === '0000-00-00' || $t === '0000-00-00 00:00:00') {
			return '';
		}
		$ts = strtotime($t);
		if ($ts === false) {
			return '';
		}
		return date('Y-m-d', $ts);
	}

	private function generate_match_key_pembelian_nama_satuan_hpp_exact($nama, $satuan, $hpp)
	{
		$nama = trim((string) $nama);
		$satuan = trim((string) $satuan);
		if ($nama === '' || $satuan === '') {
			return '';
		}

		return serialize(array(
			$nama,
			$satuan,
			number_format($this->parse_angka_persediaan($hpp), 4, '.', ''),
		));
	}

	private function generate_match_key_pembelian_persediaan_exact($uuid, $nama, $satuan, $hpp)
	{
		$uuid = strtolower(trim((string) $uuid));
		$key = $this->generate_match_key_pembelian_nama_satuan_hpp_exact($nama, $satuan, $hpp);
		if ($uuid === '' || $key === '') {
			return '';
		}

		return $uuid . '|' . $key;
	}

	/**
	 * Kunci match pembelian ↔ persediaan: uuid_persediaan + nama + satuan + hpp (angka).
	 */
	private function generate_match_key_pembelian_persediaan($uuid, $nama, $satuan, $hpp)
	{
		$uuid = strtolower(trim((string) $uuid));
		$nama = strtolower(trim((string) $nama));
		$satuan = strtolower(trim((string) $satuan));
		if ($uuid === '' || $nama === '' || $satuan === '') {
			return '';
		}
		$hpp_n = $this->parse_angka_persediaan($hpp);
		return $uuid . '|' . $nama . '|' . $satuan . '|' . number_format($hpp_n, 4, '.', '');
	}

	/**
	 * Kunci match sekunder: nama/uraian + satuan + hpp (tanpa uuid).
	 */
	private function generate_match_key_nama_satuan_hpp($nama, $satuan, $hpp)
	{
		$nama = trim((string) $nama);
		$satuan = trim((string) $satuan);
		if (function_exists('mb_strtolower')) {
			$nama = mb_strtolower($nama, 'UTF-8');
			$satuan = mb_strtolower($satuan, 'UTF-8');
		} else {
			$nama = strtolower($nama);
			$satuan = strtolower($satuan);
		}
		if ($nama === '' || $satuan === '') {
			return '';
		}
		$hpp_n = $this->parse_angka_persediaan($hpp);
		return $nama . '|' . $satuan . '|' . number_format($hpp_n, 4, '.', '');
	}

	private function generate_match_key_production_source($tanggal, $nama, $satuan, $hpp, $jumlah)
	{
		$tanggal = $this->normalize_tanggal_po_persediaan($tanggal);
		$identity = $this->generate_match_key_nama_satuan_hpp($nama, $satuan, $hpp);
		$jumlah = $this->parse_angka_persediaan($jumlah);
		if ($tanggal === '' || $identity === '' || $jumlah <= 0) {
			return '';
		}

		return $tanggal . '|' . $identity . '|' . number_format($jumlah, 4, '.', '');
	}

	/**
	 * Terapkan produk jadi dari sys_unit_produk ke persediaan bulan target.
	 * Cocokkan stok berdasarkan UUID lalu nama, satuan, dan HPP; tambahkan ke SA jika cocok.
	 */
	private function proses_generate_apply_produksi_unit_produk($bulan_target)
	{
		persediaan_generate_recalculate_ensure_movement_columns($this);

		$ts = strtotime($bulan_target . '-01');
		if ($ts === false) {
			return array(
				'ok' => false,
				'rows' => array(),
				'inserted' => 0,
				'skipped' => 0,
				'total_sumber' => 0,
			);
		}

		if (!$this->db->table_exists('sys_unit_produk')) {
			return array(
				'ok' => false,
				'message' => 'Tabel sys_unit_produk tidak tersedia.',
				'rows' => array(),
				'inserted' => 0,
				'skipped' => 0,
				'total_sumber' => 0,
			);
		}
		$this->load->helper('pembelian_persediaan');

		$tgl_awal = date('Y-m-01', $ts);
		$tgl_akhir = date('Y-m-t', $ts);
		$target_filter = $this->generate_persediaan_target_bulan_filter(
			$tgl_awal,
			date('Y-m-01', strtotime('+1 month', $ts))
		);
		$has_tgl_persediaan = $this->db->field_exists('tgl_persediaan', 'persediaan');
		$has_tanggal = $this->db->field_exists('tanggal', 'persediaan');
		$has_uuid_barang = $this->db->field_exists('uuid_barang', 'persediaan');
		$has_kode_barang = $this->db->field_exists('kode_barang', 'persediaan');
		$has_kategori = $this->db->field_exists('kategori', 'persediaan');

		$select_uuid_p = $this->db->field_exists('uuid_persediaan', 'sys_unit_produk')
			? 'TRIM(COALESCE(`uuid_persediaan`, \'\')) AS uuid_persediaan'
			: '\'\' AS uuid_persediaan';
		$select_uuid_prod = $this->db->field_exists('uuid_produk', 'sys_unit_produk')
			? 'TRIM(COALESCE(`uuid_produk`, \'\')) AS uuid_produk'
			: '\'\' AS uuid_produk';
		$select_kode = $this->db->field_exists('kode_barang', 'sys_unit_produk')
			? 'TRIM(COALESCE(`kode_barang`, \'\')) AS kode_barang'
			: '\'\' AS kode_barang';
		$select_nama_unit = $this->db->field_exists('nama_unit', 'sys_unit_produk')
			? 'TRIM(COALESCE(`nama_unit`, \'\')) AS nama_unit'
			: '\'\' AS nama_unit';

		$sumber_query = $this->db->query(
			"SELECT `id`, `tgl_transaksi`, `nama_barang`, `jumlah_produksi`, `satuan`, `harga_satuan`,
				{$select_uuid_p}, {$select_uuid_prod}, {$select_kode}, {$select_nama_unit}
			 FROM `sys_unit_produk`
			 WHERE `tgl_transaksi` IS NOT NULL AND `tgl_transaksi` <> '0000-00-00'
			   AND DATE(`tgl_transaksi`) >= ? AND DATE(`tgl_transaksi`) <= ?
			 ORDER BY `tgl_transaksi` ASC, `id` ASC",
			array($tgl_awal, $tgl_akhir)
		);
		if ($sumber_query === false) {
			throw new Exception('Gagal membaca data sys_unit_produk: ' . $this->db->error()['message']);
		}
		$sumber_rows = $sumber_query->result();

		$inventory_query = $this->db->query(
			"SELECT * FROM `persediaan`
			 WHERE " . $target_filter['where'] . "
			 ORDER BY `id` ASC",
			$target_filter['params']
		);
		if ($inventory_query === false) {
			throw new Exception('Gagal membaca persediaan bulan target sebelum produksi: ' . $this->db->error()['message']);
		}
		$inventory_by_id = array();
		$inventory_by_uuid = array();
		$inventory_by_identity = array();
		foreach ($inventory_query->result() as $inventory_row) {
			$record = get_object_vars($inventory_row);
			$inventory_id = isset($record['id']) ? (int) $record['id'] : 0;
			if ($inventory_id <= 0) {
				continue;
			}
			$inventory_by_id[$inventory_id] = $record;
			$identity = $this->generate_match_key_nama_satuan_hpp(
				isset($record['namabarang']) ? $record['namabarang'] : '',
				isset($record['satuan']) ? $record['satuan'] : '',
				isset($record['hpp']) ? $record['hpp'] : 0
			);
			if ($identity !== '' && !isset($inventory_by_identity[$identity])) {
				$inventory_by_identity[$identity] = $inventory_id;
			}
			$inventory_uuid = strtolower(trim((string) (isset($record['uuid_persediaan']) ? $record['uuid_persediaan'] : '')));
			if ($inventory_uuid !== '') {
				if (!isset($inventory_by_uuid[$inventory_uuid])) {
					$inventory_by_uuid[$inventory_uuid] = array();
				}
				$inventory_by_uuid[$inventory_uuid][] = $inventory_id;
			}
		}

		$row_max = $this->db->query("SELECT MAX(`id`) AS max_id FROM `persediaan`")->row();
		$next_id = ($row_max && $row_max->max_id) ? ((int) $row_max->max_id + 1) : 1;

		$inserted = 0;
		$updated = 0;
		$skipped = 0;
		$rows_out = array();
		$no = 0;

		foreach ($sumber_rows as $r) {
			$nama = isset($r->nama_barang) ? trim((string) $r->nama_barang) : '';
			$satuan = isset($r->satuan) ? trim((string) $r->satuan) : '';
			$sa = $this->parse_angka_persediaan(isset($r->jumlah_produksi) ? $r->jumlah_produksi : 0);
			$hpp = $this->parse_angka_persediaan(isset($r->harga_satuan) ? $r->harga_satuan : 0);
			$tgl_beli = $this->normalize_tanggal_po_persediaan(isset($r->tgl_transaksi) ? $r->tgl_transaksi : '');
			$spop_tampil = persediaan_gen_v2_resolve_spop_unit_produk_row($this, $r);
			if ($tgl_beli === '') {
				$tgl_beli = $tgl_awal;
			}

			if ($nama === '' || $satuan === '' || $sa <= 0) {
				$skipped++;
				$no++;
				$rows_out[] = array(
					'no' => $no,
					'id_unit_produk' => isset($r->id) ? (int) $r->id : 0,
					'tgl_transaksi' => isset($r->tgl_transaksi) ? (string) $r->tgl_transaksi : '',
					'kode_barang' => isset($r->kode_barang) ? (string) $r->kode_barang : '',
					'namabarang' => $nama,
					'satuan' => $satuan,
					'hpp' => $this->format_angka_persediaan($hpp),
					'spop' => $spop_tampil,
					'jumlah_produksi' => $this->format_angka_persediaan($sa),
					'status' => 'SKIP',
					'id_persediaan' => '',
					'sa_lama' => '',
					'sa_baru' => '',
					'total_10_lama' => '',
					'total_10_baru' => '',
					'keterangan' => $nama === '' ? 'nama_barang kosong'
						: ($satuan === '' ? 'satuan kosong' : 'jumlah_produksi harus lebih dari 0'),
				);
				continue;
			}

			// Sesuaikan panjang kolom DB (namabarang varchar(109), satuan varchar(5))
			if (function_exists('mb_substr')) {
				$nama = mb_substr($nama, 0, 109);
				$satuan = mb_substr($satuan, 0, 5);
			} else {
				$nama = substr($nama, 0, 109);
				$satuan = substr($satuan, 0, 5);
			}

			$total_10 = $sa;
			$nilai = $total_10 * $hpp;
			$uuid = isset($r->uuid_persediaan) ? trim((string) $r->uuid_persediaan) : '';
			$uuid_barang = isset($r->uuid_produk) ? trim((string) $r->uuid_produk) : '';
			$sa_t = $this->format_angka_persediaan($sa);
			$total_t = $this->format_angka_persediaan($total_10);
			$nilai_t = $this->format_angka_persediaan($nilai);
			$hpp_t = $this->format_angka_persediaan($hpp);
			$identity = $this->generate_match_key_nama_satuan_hpp($nama, $satuan, $hpp_t);
			$inventory_id = 0;
			$uuid_key = strtolower($uuid);
			if ($uuid_key !== '' && isset($inventory_by_uuid[$uuid_key])) {
				foreach ($inventory_by_uuid[$uuid_key] as $candidate_id) {
					$candidate = isset($inventory_by_id[$candidate_id]) ? $inventory_by_id[$candidate_id] : null;
					if (!$candidate) {
						continue;
					}
					$candidate_identity = $this->generate_match_key_nama_satuan_hpp(
						isset($candidate['namabarang']) ? $candidate['namabarang'] : '',
						isset($candidate['satuan']) ? $candidate['satuan'] : '',
						isset($candidate['hpp']) ? $candidate['hpp'] : 0
					);
					if ($identity !== '' && $identity === $candidate_identity) {
						$inventory_id = (int) $candidate_id;
						break;
					}
				}
			}
			if ($inventory_id <= 0 && $identity !== '' && isset($inventory_by_identity[$identity])) {
				$inventory_id = (int) $inventory_by_identity[$identity];
			}

			if ($inventory_id > 0 && isset($inventory_by_id[$inventory_id])) {
				$inventory = $inventory_by_id[$inventory_id];
				$sa_lama = $this->parse_angka_persediaan(isset($inventory['sa']) ? $inventory['sa'] : 0);
				$total_lama = $this->parse_angka_persediaan(isset($inventory['total_10']) ? $inventory['total_10'] : 0);
				$hpp_inventory = $this->parse_angka_persediaan(isset($inventory['hpp']) ? $inventory['hpp'] : $hpp);
				$produksi_lama = $this->parse_angka_persediaan(isset($inventory['produksi']) ? $inventory['produksi'] : 0);
				$produksi_baru = $produksi_lama + $sa;
				$sa_baru = $sa_lama;
				$total_baru = $total_lama + $sa;
				$nilai_baru = $total_baru * $hpp_inventory;
				$data_update = array(
					'produksi' => $this->format_angka_persediaan($produksi_baru),
					'total_10' => $this->format_angka_persediaan($total_baru),
					'nilai_persediaan' => $this->format_angka_persediaan($nilai_baru),
				);
				if ($this->db->field_exists('tuj', 'persediaan')) {
					$data_update['tuj'] = $this->format_angka_persediaan($total_baru);
				}
				$this->db->where('id', $inventory_id);
				if (!$this->db->update('persediaan', $data_update)) {
					$db_err = $this->db->error();
					throw new Exception('Gagal memperbarui persediaan id=' . $inventory_id . ' dari produksi: '
						. (isset($db_err['message']) ? $db_err['message'] : 'kesalahan database.'));
				}
				foreach ($data_update as $field => $value) {
					$inventory_by_id[$inventory_id][$field] = $value;
				}
				$updated++;
				$no++;
				$rows_out[] = array(
					'no' => $no,
					'id_persediaan' => $inventory_id,
					'id_unit_produk' => isset($r->id) ? (int) $r->id : 0,
					'tgl_transaksi' => isset($r->tgl_transaksi) ? (string) $r->tgl_transaksi : '',
					'tanggal_beli' => $tgl_beli,
					'uuid_persediaan' => isset($inventory['uuid_persediaan']) ? (string) $inventory['uuid_persediaan'] : $uuid,
					'uuid_barang' => $uuid_barang,
					'kode_barang' => isset($r->kode_barang) ? (string) $r->kode_barang : '',
					'namabarang' => $nama,
					'satuan' => $satuan,
					'hpp' => $this->format_angka_persediaan($hpp_inventory),
					'spop' => trim((string) (isset($inventory['spop']) ? $inventory['spop'] : '')) !== ''
						? (string) $inventory['spop']
						: $spop_tampil,
					'jumlah_produksi' => $sa_t,
					'sa_lama' => $this->format_angka_persediaan($sa_lama),
					'sa_baru' => $this->format_angka_persediaan($sa_baru),
					'total_10_lama' => $this->format_angka_persediaan($total_lama),
					'total_10_baru' => $this->format_angka_persediaan($total_baru),
					'status' => 'UPDATE',
					'keterangan' => 'Hasil produksi ditambahkan ke kolom produksi dan Total 10; SA tetap.',
				);
				continue;
			}

			if ($uuid_key !== '' && isset($inventory_by_uuid[$uuid_key])) {
				$uuid = '';
			}

			$new_id = $next_id++;
			$data_insert = array(
				'id' => $new_id,
				'tanggal_beli' => $tgl_beli,
				'namabarang' => $nama,
				'satuan' => $satuan,
				'hpp' => $hpp_t,
				'sa' => '0',
				'produksi' => $sa_t,
				'beli' => '0',
				'penjualan' => 0,
				'pecah_satuan_masuk' => 0,
				'pecah_satuan' => 0,
				'bahan_produksi' => 0,
				'total_10' => $total_t,
				'nilai_persediaan' => $nilai_t,
				'tuj' => $total_t,
				'spop' => $spop_tampil,
			);
			if ($has_tgl_persediaan) {
				$data_insert['tgl_persediaan'] = $tgl_awal;
			}
			if ($has_tanggal) {
				$data_insert['tanggal'] = date('d/m/Y', strtotime($tgl_beli));
			}
			if ($has_uuid_barang && $uuid_barang !== '') {
				$data_insert['uuid_barang'] = $uuid_barang;
			}
			if ($has_kode_barang) {
				$data_insert['kode_barang'] = isset($r->kode_barang) && trim((string) $r->kode_barang) !== ''
					? trim((string) $r->kode_barang)
					: 'produksi';
			}
			if ($has_kategori) {
				$data_insert['kategori'] = 'barang';
			}
			if ($this->db->field_exists('uuid_persediaan_lama', 'persediaan')) {
				$data_insert['uuid_persediaan_lama'] = 'gen_produksi:' . (int) (isset($r->id) ? $r->id : 0);
			}

			$db_debug = $this->db->db_debug;
			$this->db->db_debug = false;
			if ($uuid !== '' && $this->db->field_exists('uuid_persediaan', 'persediaan')) {
				$data_insert['uuid_persediaan'] = $uuid;
				$insert_ok = $this->db->insert('persediaan', $data_insert);
			} else {
				if ($this->db->field_exists('uuid_persediaan', 'persediaan')) {
					unset($data_insert['uuid_persediaan']);
				}
				$this->db->set('uuid_persediaan', "replace(uuid(),'-','')", FALSE);
				$insert_ok = $this->db->insert('persediaan', $data_insert);
			}
			$this->db->db_debug = $db_debug;

			if (!$insert_ok) {
				$db_err = $this->db->error();
				throw new Exception('Gagal memasukkan persediaan dari produksi id='
					. (int) (isset($r->id) ? $r->id : 0) . ': '
					. (isset($db_err['message']) ? $db_err['message'] : 'kesalahan database.'));
			}

			if ($uuid === '' && $this->db->field_exists('uuid_persediaan', 'persediaan')) {
				$row_uuid = $this->db->select('uuid_persediaan')->where('id', $new_id)->limit(1)->get('persediaan')->row();
				$uuid = $row_uuid ? trim((string) $row_uuid->uuid_persediaan) : '';
			}

			$inserted++;
			$no++;
			$new_inventory = array_merge($data_insert, array('id' => $new_id, 'uuid_persediaan' => $uuid));
			$inventory_by_id[$new_id] = $new_inventory;
			if ($identity !== '' && !isset($inventory_by_identity[$identity])) {
				$inventory_by_identity[$identity] = $new_id;
			}
			if ($uuid !== '') {
				$new_uuid_key = strtolower($uuid);
				if (!isset($inventory_by_uuid[$new_uuid_key])) {
					$inventory_by_uuid[$new_uuid_key] = array();
				}
				$inventory_by_uuid[$new_uuid_key][] = $new_id;
			}
			$rows_out[] = array(
				'no' => $no,
				'id_persediaan' => $new_id,
				'id_unit_produk' => isset($r->id) ? (int) $r->id : 0,
				'tgl_transaksi' => isset($r->tgl_transaksi) ? (string) $r->tgl_transaksi : '',
				'kode_barang' => isset($r->kode_barang) ? (string) $r->kode_barang : '',
				'tanggal_beli' => $tgl_beli,
				'uuid_persediaan' => $uuid,
				'uuid_barang' => $uuid_barang,
				'namabarang' => $nama,
				'satuan' => $satuan,
				'hpp' => $hpp_t,
				'spop' => $spop_tampil,
				'sa' => $sa_t,
				'jumlah_produksi' => $sa_t,
				'sa_lama' => '0',
				'sa_baru' => '0',
				'total_10_lama' => '0',
				'total_10_baru' => $total_t,
				'total_10' => $total_t,
				'nilai_persediaan' => $nilai_t,
				'nama_unit' => isset($r->nama_unit) ? (string) $r->nama_unit : '',
				'status' => 'INSERT',
				'keterangan' => 'Produksi → persediaan baru (SA=0, produksi=jumlah_produksi, total_10=produksi)',
			);
		}

		return array(
			'ok' => true,
			'rows' => $rows_out,
			'inserted' => $inserted,
			'updated' => $updated,
			'skipped' => $skipped,
			'total_sumber' => count($sumber_rows),
			'tgl_awal' => $tgl_awal,
			'tgl_akhir' => $tgl_akhir,
		);
	}

	/**
	 * Update bahan_produksi dari sys_unit_produk_bahan (bulan target).
	 * Match uuid_persediaan → bahan_produksi = SUM(jumlah_bahan), total_10 = total_10 - SUM(jumlah_bahan).
	 */
	private function proses_generate_apply_bahan_produksi($bulan_target)
	{
		$ts = strtotime($bulan_target . '-01');
		if ($ts === false) {
			return array(
				'ok' => false,
				'rows' => array(),
				'updated' => 0,
				'unmatched_count' => 0,
				'total_sumber' => 0,
			);
		}

		if (!$this->db->table_exists('sys_unit_produk_bahan')) {
			return array(
				'ok' => false,
				'message' => 'Tabel sys_unit_produk_bahan tidak tersedia.',
				'rows' => array(),
				'updated' => 0,
				'unmatched_count' => 0,
				'total_sumber' => 0,
			);
		}

		$tahun = (int) date('Y', $ts);
		$bulan = (int) date('n', $ts);
		$tgl_awal = date('Y-m-01', $ts);
		$tgl_akhir = date('Y-m-t', $ts);
		$target_filter = $this->generate_persediaan_target_bulan_filter(
			$tgl_awal,
			date('Y-m-01', strtotime('+1 month', $ts))
		);
		$select_spop_sumber = $this->db->field_exists('spop', 'sys_unit_produk_bahan')
			? ', `spop`'
			: ", '' AS `spop`";

		$sumber_rows = $this->db->query(
			"SELECT `id`, `tgl_transaksi`, `uuid_persediaan`, `nama_barang_bahan`, `jumlah_bahan`,
				`satuan_bahan`, `harga_satuan_bahan`, `nama_unit`, `kode_barang_bahan`{$select_spop_sumber}
			 FROM `sys_unit_produk_bahan`
			 WHERE `tgl_transaksi` IS NOT NULL AND `tgl_transaksi` <> '0000-00-00'
			   AND DATE(`tgl_transaksi`) >= ? AND DATE(`tgl_transaksi`) <= ?
			 ORDER BY `tgl_transaksi` ASC, `id` ASC",
			array($tgl_awal, $tgl_akhir)
		)->result();

		// Index persediaan target bulan by uuid
		$pers_rows = $this->db->query(
			"SELECT `id`, `uuid_persediaan`, `namabarang`, `satuan`, `hpp`, `spop`, `total_10`, `bahan_produksi`
			 FROM `persediaan`
			 WHERE " . $target_filter['where'],
			$target_filter['params']
		)->result();
		$by_uuid = array();
		foreach ($pers_rows as $prow) {
			$u = trim((string) (isset($prow->uuid_persediaan) ? $prow->uuid_persediaan : ''));
			if ($u === '') {
				continue;
			}
			if (!isset($by_uuid[$u])) {
				$by_uuid[$u] = array();
			}
			$by_uuid[$u][] = $prow;
		}

		// Aggregate jumlah_bahan per uuid_persediaan
		$agg = array(); // uuid => sum jumlah
		$detail_by_uuid = array();
		foreach ($sumber_rows as $r) {
			$uuid = isset($r->uuid_persediaan) ? trim((string) $r->uuid_persediaan) : '';
			$jumlah = $this->parse_angka_persediaan(isset($r->jumlah_bahan) ? $r->jumlah_bahan : 0);
			if ($uuid === '' || $jumlah <= 0) {
				continue;
			}
			if (!isset($agg[$uuid])) {
				$agg[$uuid] = 0.0;
				$detail_by_uuid[$uuid] = array();
			}
			$agg[$uuid] += $jumlah;
			$detail_by_uuid[$uuid][] = $r;
		}

		$updated = 0;
		$rows_out = array();
		$unmatched = 0;
		$no = 0;

		foreach ($agg as $uuid => $sum_jumlah) {
			$pers = null;
			if (isset($by_uuid[$uuid]) && count($by_uuid[$uuid]) > 0) {
				$pers = $by_uuid[$uuid][0];
			}

			$details = isset($detail_by_uuid[$uuid]) ? $detail_by_uuid[$uuid] : array();
			$total_lama = 0.0;
			$total_baru = 0.0;
			$bahan_t = '';
			$total_t = '';
			if ($pers) {
				$total_lama = $this->parse_angka_persediaan(isset($pers->total_10) ? $pers->total_10 : 0);
				$total_baru = $total_lama - $sum_jumlah;
				$bahan_t = $this->format_angka_persediaan($sum_jumlah);
				$total_t = $this->format_angka_persediaan($total_baru);
				$this->db->where('id', (int) $pers->id);
				$this->db->update('persediaan', array(
					'bahan_produksi' => $sum_jumlah,
					'total_10' => $total_t,
				));
				$updated++;
			}

			foreach ($details as $r) {
				$no++;
				$jumlah_row = $this->parse_angka_persediaan(isset($r->jumlah_bahan) ? $r->jumlah_bahan : 0);
				if (!$pers) {
					$unmatched++;
					$rows_out[] = array(
						'no' => $no,
						'id_bahan' => isset($r->id) ? (int) $r->id : 0,
						'tgl_transaksi' => isset($r->tgl_transaksi) ? (string) $r->tgl_transaksi : '',
						'nama_barang_bahan' => isset($r->nama_barang_bahan) ? (string) $r->nama_barang_bahan : '',
						'satuan_bahan' => isset($r->satuan_bahan) ? (string) $r->satuan_bahan : '',
						'hpp' => $this->format_angka_persediaan(isset($r->harga_satuan_bahan) ? $r->harga_satuan_bahan : 0),
						'spop' => isset($r->spop) ? (string) $r->spop : '',
						'jumlah_bahan' => $this->format_angka_persediaan($jumlah_row),
						'uuid_persediaan' => $uuid,
						'id_persediaan' => '',
						'namabarang' => '',
						'bahan_produksi' => '',
						'total_10_lama' => '',
						'total_10' => '',
						'status' => 'UNMATCHED',
						'keterangan' => 'uuid_persediaan tidak ditemukan di persediaan bulan target',
					);
					continue;
				}

				$rows_out[] = array(
					'no' => $no,
					'id_bahan' => isset($r->id) ? (int) $r->id : 0,
					'tgl_transaksi' => isset($r->tgl_transaksi) ? (string) $r->tgl_transaksi : '',
					'nama_barang_bahan' => isset($r->nama_barang_bahan) ? (string) $r->nama_barang_bahan : '',
					'satuan_bahan' => isset($r->satuan_bahan) ? (string) $r->satuan_bahan : '',
					'hpp' => $this->format_angka_persediaan(isset($pers->hpp) ? $pers->hpp : 0),
					'spop' => trim((string) (isset($pers->spop) ? $pers->spop : '')) !== ''
						? (string) $pers->spop
						: (isset($r->spop) ? (string) $r->spop : ''),
					'jumlah_bahan' => $this->format_angka_persediaan($jumlah_row),
					'uuid_persediaan' => $uuid,
					'id_persediaan' => (int) $pers->id,
					'namabarang' => isset($pers->namabarang) ? (string) $pers->namabarang : '',
					'bahan_produksi' => $bahan_t,
					'total_10_lama' => $this->format_angka_persediaan($total_lama),
					'total_10' => $total_t,
					'status' => 'UPDATED',
					'keterangan' => 'bahan_produksi=SUM(jumlah_bahan), total_10=total_10-SUM(jumlah_bahan)',
				);
			}
		}

		return array(
			'ok' => true,
			'rows' => $rows_out,
			'updated' => $updated,
			'unmatched_count' => $unmatched,
			'total_sumber' => count($sumber_rows),
			'tgl_awal' => $tgl_awal,
			'tgl_akhir' => $tgl_akhir,
		);
	}

	/**
	 * Update pecah_satuan dari tbl_pembelian_pecah_satuan (bulan target).
	 * Match uuid_persediaan → pecah_satuan = SUM(jumlah), total_10 = total_10 - SUM(jumlah).
	 */
	private function proses_generate_apply_pecah_satuan($bulan_target)
	{
		$ts = strtotime($bulan_target . '-01');
		if ($ts === false) {
			return array(
				'ok' => false,
				'rows' => array(),
				'updated' => 0,
				'inserted' => 0,
				'unmatched_count' => 0,
				'total_sumber' => 0,
			);
		}

		if (!$this->db->table_exists('tbl_pembelian_pecah_satuan')) {
			return array(
				'ok' => false,
				'message' => 'Tabel tbl_pembelian_pecah_satuan tidak tersedia.',
				'rows' => array(),
				'updated' => 0,
				'inserted' => 0,
				'unmatched_count' => 0,
				'total_sumber' => 0,
			);
		}

		persediaan_generate_recalculate_ensure_movement_columns($this);

		$tgl_awal = date('Y-m-01', $ts);
		$tgl_akhir = date('Y-m-t', $ts);
		$target_filter = $this->generate_persediaan_target_bulan_filter(
			$tgl_awal,
			date('Y-m-01', strtotime('+1 month', $ts))
		);
		$sumber_query = $this->db->query(
			"SELECT * FROM `tbl_pembelian_pecah_satuan`
			 WHERE `tgl_po` IS NOT NULL AND `tgl_po` <> '0000-00-00'
			   AND DATE(`tgl_po`) >= ? AND DATE(`tgl_po`) <= ?
			 ORDER BY `tgl_po` ASC, `id` ASC",
			array($tgl_awal, $tgl_akhir)
		);
		if ($sumber_query === false) {
			$error = $this->db->error();
			throw new Exception('Gagal membaca data pecah satuan: '
				. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
		}
		$sumber_rows = $sumber_query->result();

		$persediaan_query = $this->db->query(
			"SELECT * FROM `persediaan`
			 WHERE " . $target_filter['where'] . "
			 ORDER BY `id` ASC",
			$target_filter['params']
		);
		if ($persediaan_query === false) {
			$error = $this->db->error();
			throw new Exception('Gagal membaca persediaan bulan target untuk pecah satuan: '
				. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
		}
		$pers_rows = $persediaan_query->result();

		$inventory_by_id = array();
		$by_uuid = array();
		$by_identity = array();
		foreach ($pers_rows as $prow) {
			$pid = (int) $prow->id;
			$inventory_by_id[$pid] = get_object_vars($prow);
			$uuid_key = strtolower(trim((string) (isset($prow->uuid_persediaan) ? $prow->uuid_persediaan : '')));
			if ($uuid_key !== '') {
				if (!isset($by_uuid[$uuid_key])) {
					$by_uuid[$uuid_key] = array();
				}
				$by_uuid[$uuid_key][] = $pid;
			}
			$identity = $this->generate_match_key_nama_satuan_hpp(
				isset($prow->namabarang) ? $prow->namabarang : '',
				isset($prow->satuan) ? $prow->satuan : '',
				isset($prow->hpp) ? $prow->hpp : 0
			);
			if ($identity !== '') {
				if (!isset($by_identity[$identity])) {
					$by_identity[$identity] = array();
				}
				$by_identity[$identity][] = $pid;
			}
		}

		$row_max = $this->db->query("SELECT MAX(`id`) AS max_id FROM `persediaan`")->row();
		$next_id = ($row_max && $row_max->max_id) ? ((int) $row_max->max_id + 1) : 1;
		$has_tgl_persediaan = $this->db->field_exists('tgl_persediaan', 'persediaan');
		$has_tanggal = $this->db->field_exists('tanggal', 'persediaan');
		$has_uuid = $this->db->field_exists('uuid_persediaan', 'persediaan');
		$has_uuid_barang = $this->db->field_exists('uuid_barang', 'persediaan');
		$has_kode_barang = $this->db->field_exists('kode_barang', 'persediaan');

		$find_inventory = function ($uuid, $nama, $satuan, $hpp) use (&$by_uuid, &$by_identity, &$inventory_by_id) {
			$identity = $this->generate_match_key_nama_satuan_hpp($nama, $satuan, $hpp);
			$uuid_key = strtolower(trim((string) $uuid));
			if ($identity === '') {
				return 0;
			}
			if ($uuid_key !== '' && isset($by_uuid[$uuid_key])) {
				foreach ($by_uuid[$uuid_key] as $candidate_id) {
					$candidate = isset($inventory_by_id[$candidate_id]) ? $inventory_by_id[$candidate_id] : array();
					$candidate_identity = $this->generate_match_key_nama_satuan_hpp(
						isset($candidate['namabarang']) ? $candidate['namabarang'] : '',
						isset($candidate['satuan']) ? $candidate['satuan'] : '',
						isset($candidate['hpp']) ? $candidate['hpp'] : 0
					);
					if ($candidate_identity === $identity) {
						return (int) $candidate_id;
					}
				}
			}
			if (isset($by_identity[$identity]) && !empty($by_identity[$identity])) {
				return (int) $by_identity[$identity][0];
			}
			return 0;
		};

		$updated = 0;
		$inserted = 0;
		$rows_out = array();
		$unmatched = 0;
		$no = 0;

		foreach ($sumber_rows as $r) {
			$no++;
			$uuid_sumber = isset($r->uuid_persediaan) ? trim((string) $r->uuid_persediaan) : '';
			$nama_sumber = isset($r->uraian) ? trim((string) $r->uraian) : '';
			$satuan_sumber = isset($r->satuan) ? trim((string) $r->satuan) : '';
			$hpp_sumber = isset($r->harga_satuan) ? $r->harga_satuan : 0;
			$jumlah_sumber = $this->parse_angka_persediaan(isset($r->jumlah) ? $r->jumlah : 0);
			$uuid_hasil = isset($r->uuid_persediaan_baru) ? trim((string) $r->uuid_persediaan_baru) : '';
			$nama_hasil = isset($r->nama_barang_baru) ? trim((string) $r->nama_barang_baru) : '';
			$satuan_hasil = isset($r->satuan_barang_baru) ? trim((string) $r->satuan_barang_baru) : '';
			$hpp_hasil = isset($r->harga_satuan_barang_baru) ? $r->harga_satuan_barang_baru : 0;
			$jumlah_hasil = $this->parse_angka_persediaan(
				isset($r->jumlah_barang_baru) ? $r->jumlah_barang_baru : 0
			);
			$tanggal_beli_sumber = $this->normalize_tanggal_po_persediaan(
				isset($r->tgl_po) ? $r->tgl_po : ''
			);

			$id_sumber = $find_inventory($uuid_sumber, $nama_sumber, $satuan_sumber, $hpp_sumber);
			$reason = '';
			if ($jumlah_sumber <= 0 || $jumlah_hasil <= 0) {
				$reason = 'Jumlah barang sumber dan hasil pecah harus lebih dari 0.';
			} elseif ($nama_sumber === '' || $satuan_sumber === '' || $nama_hasil === '' || $satuan_hasil === '') {
				$reason = 'Nama dan satuan barang sumber maupun hasil pecah wajib tersedia.';
			} elseif ($this->parse_angka_persediaan($hpp_sumber) <= 0 || $this->parse_angka_persediaan($hpp_hasil) <= 0) {
				$reason = 'HPP barang sumber dan hasil pecah wajib lebih dari 0.';
			} elseif ($tanggal_beli_sumber === '') {
				$reason = 'Tanggal transaksi pecah satuan tidak valid.';
			} elseif ($id_sumber <= 0) {
				$reason = 'Barang sumber tidak ditemukan berdasarkan UUID atau nama, satuan, dan HPP pada saldo hasil rebuild.';
			}

			if ($reason !== '') {
				$unmatched++;
				$rows_out[] = array(
					'no' => $no,
					'id_pecah' => isset($r->id) ? (int) $r->id : 0,
					'tgl_po' => isset($r->tgl_po) ? (string) $r->tgl_po : '',
					'uraian' => $nama_sumber,
					'satuan' => $satuan_sumber,
					'hpp' => $this->format_angka_persediaan($hpp_sumber),
					'jumlah' => $this->format_angka_persediaan($jumlah_sumber),
					'nama_barang_baru' => $nama_hasil,
					'satuan_barang_baru' => $satuan_hasil,
					'jumlah_barang_baru' => $this->format_angka_persediaan($jumlah_hasil),
					'spop' => isset($r->spop) ? (string) $r->spop : '',
					'uuid_persediaan' => $uuid_sumber,
					'id_persediaan' => '',
					'status' => 'UNMATCHED',
					'keterangan' => $reason,
				);
				continue;
			}

			$id_hasil = $find_inventory($uuid_hasil, $nama_hasil, $satuan_hasil, $hpp_hasil);
			$hasil_baru = false;
			if ($id_hasil <= 0) {
				$nama_insert = function_exists('mb_substr') ? mb_substr($nama_hasil, 0, 109) : substr($nama_hasil, 0, 109);
				$satuan_insert = function_exists('mb_substr') ? mb_substr($satuan_hasil, 0, 5) : substr($satuan_hasil, 0, 5);
				$hpp_hasil_n = $this->parse_angka_persediaan($hpp_hasil);
				$nilai_hasil = $jumlah_hasil * $hpp_hasil_n;
				$data_insert = array(
					'id' => $next_id++,
					'tanggal_beli' => $tanggal_beli_sumber,
					'namabarang' => $nama_insert,
					'satuan' => $satuan_insert,
					'hpp' => $this->format_angka_persediaan($hpp_hasil_n),
					'sa' => 0,
					'beli' => 0,
					'produksi' => 0,
					'pecah_satuan_masuk' => $this->format_angka_persediaan($jumlah_hasil),
					'penjualan' => 0,
					'pecah_satuan' => 0,
					'bahan_produksi' => 0,
					'total_10' => $this->format_angka_persediaan($jumlah_hasil),
					'nilai_persediaan' => $this->format_angka_persediaan($nilai_hasil),
					'tuj' => $this->format_angka_persediaan($jumlah_hasil),
					'spop' => 'pecahsatuan',
				);
				if ($has_tgl_persediaan) {
					$data_insert['tgl_persediaan'] = $tgl_awal;
				}
				if ($has_tanggal) {
					$data_insert['tanggal'] = date('d/m/Y', strtotime($tanggal_beli_sumber));
				}
				if ($has_uuid_barang && isset($r->uuid_barang_baru) && trim((string) $r->uuid_barang_baru) !== '') {
					$data_insert['uuid_barang'] = trim((string) $r->uuid_barang_baru);
				}
				if ($has_kode_barang && isset($r->kode_barang_baru) && trim((string) $r->kode_barang_baru) !== '') {
					$data_insert['kode_barang'] = trim((string) $r->kode_barang_baru);
				}
				$uuid_collision = $uuid_hasil !== '' && isset($by_uuid[strtolower($uuid_hasil)]);
				$db_debug = $this->db->db_debug;
				$this->db->db_debug = false;
				if ($has_uuid && $uuid_hasil !== '' && !$uuid_collision) {
					$data_insert['uuid_persediaan'] = $uuid_hasil;
					$insert_ok = $this->db->insert('persediaan', $data_insert);
				} elseif ($has_uuid) {
					$this->db->set('uuid_persediaan', "replace(uuid(),'-','')", FALSE);
					$insert_ok = $this->db->insert('persediaan', $data_insert);
				} else {
					$insert_ok = $this->db->insert('persediaan', $data_insert);
				}
				$this->db->db_debug = $db_debug;
				if (!$insert_ok) {
					$error = $this->db->error();
					throw new Exception('Gagal membuat barang hasil pecah satuan id='
						. (isset($r->id) ? (int) $r->id : 0) . ': '
						. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
				}
				$id_hasil = (int) $data_insert['id'];
				if ($has_uuid) {
					if (empty($data_insert['uuid_persediaan'])) {
						$uuid_row = $this->db->select('uuid_persediaan')->where('id', $id_hasil)->limit(1)->get('persediaan')->row();
						$uuid_hasil = $uuid_row ? trim((string) $uuid_row->uuid_persediaan) : '';
					}
					$data_insert['uuid_persediaan'] = $uuid_hasil;
				} else {
					$uuid_hasil = '';
				}
				$inventory_by_id[$id_hasil] = $data_insert;
				if ($uuid_hasil !== '') {
					$key_uuid_hasil = strtolower($uuid_hasil);
					$by_uuid[$key_uuid_hasil] = isset($by_uuid[$key_uuid_hasil])
						? $by_uuid[$key_uuid_hasil]
						: array();
					$by_uuid[$key_uuid_hasil][] = $id_hasil;
				}
				$identity_hasil = $this->generate_match_key_nama_satuan_hpp($nama_insert, $satuan_insert, $hpp_hasil_n);
				if ($identity_hasil !== '') {
					$by_identity[$identity_hasil] = isset($by_identity[$identity_hasil])
						? $by_identity[$identity_hasil]
						: array();
					$by_identity[$identity_hasil][] = $id_hasil;
				}
				$hasil_baru = true;
				$inserted++;
			} else {
				$hasil = $inventory_by_id[$id_hasil];
				$qty_existing = $this->parse_angka_persediaan(
					isset($hasil['pecah_satuan_masuk']) ? $hasil['pecah_satuan_masuk'] : 0
				);
				$total_existing = $this->parse_angka_persediaan(
					isset($hasil['total_10']) ? $hasil['total_10'] : 0
				);
				$hpp_existing = $this->parse_angka_persediaan(isset($hasil['hpp']) ? $hasil['hpp'] : $hpp_hasil);
				$qty_hasil_baru = $qty_existing + $jumlah_hasil;
				$total_hasil_baru = $total_existing + $jumlah_hasil;
				$data_update_hasil = array(
					'pecah_satuan_masuk' => $this->format_angka_persediaan($qty_hasil_baru),
					'total_10' => $this->format_angka_persediaan($total_hasil_baru),
					'nilai_persediaan' => $this->format_angka_persediaan($total_hasil_baru * $hpp_existing),
				);
				if ($this->db->field_exists('tuj', 'persediaan')) {
					$data_update_hasil['tuj'] = $this->format_angka_persediaan($total_hasil_baru);
				}
				$this->db->where('id', $id_hasil);
				if (!$this->db->update('persediaan', $data_update_hasil)) {
					$error = $this->db->error();
					throw new Exception('Gagal memperbarui barang hasil pecah satuan id='
						. (isset($r->id) ? (int) $r->id : 0) . ': '
						. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
				}
				$inventory_by_id[$id_hasil] = array_merge($hasil, $data_update_hasil);
			}

			$sumber = $inventory_by_id[$id_sumber];
			$total_sumber_lama = $this->parse_angka_persediaan(
				isset($sumber['total_10']) ? $sumber['total_10'] : 0
			);
			$pecah_satuan_lama = $this->parse_angka_persediaan(
				isset($sumber['pecah_satuan']) ? $sumber['pecah_satuan'] : 0
			);
			$total_sumber_baru = $total_sumber_lama - $jumlah_sumber;
			$pecah_satuan_baru = $pecah_satuan_lama + $jumlah_sumber;
			$hpp_sumber_n = $this->parse_angka_persediaan(isset($sumber['hpp']) ? $sumber['hpp'] : $hpp_sumber);
			$data_update_sumber = array(
				'pecah_satuan' => $this->format_angka_persediaan($pecah_satuan_baru),
				'total_10' => $this->format_angka_persediaan($total_sumber_baru),
				'nilai_persediaan' => $this->format_angka_persediaan($total_sumber_baru * $hpp_sumber_n),
			);
			if ($this->db->field_exists('tuj', 'persediaan')) {
				$data_update_sumber['tuj'] = $this->format_angka_persediaan($total_sumber_baru);
			}
			$this->db->where('id', $id_sumber);
			if (!$this->db->update('persediaan', $data_update_sumber)) {
				$error = $this->db->error();
				throw new Exception('Gagal memperbarui barang sumber pecah satuan id='
					. (isset($r->id) ? (int) $r->id : 0) . ': '
					. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
			}
			$inventory_by_id[$id_sumber] = array_merge($sumber, $data_update_sumber);
			$updated++;
			$rows_out[] = array(
				'no' => $no,
				'id_pecah' => isset($r->id) ? (int) $r->id : 0,
				'tgl_po' => isset($r->tgl_po) ? (string) $r->tgl_po : '',
				'uraian' => $nama_sumber,
				'satuan' => $satuan_sumber,
				'hpp' => $this->format_angka_persediaan($hpp_sumber),
				'jumlah' => $this->format_angka_persediaan($jumlah_sumber),
				'pecah_satuan' => $this->format_angka_persediaan($pecah_satuan_baru),
				'total_10' => $this->format_angka_persediaan($total_sumber_baru),
				'nama_barang_baru' => $nama_hasil,
				'satuan_barang_baru' => $satuan_hasil,
				'jumlah_barang_baru' => $this->format_angka_persediaan($jumlah_hasil),
				'id_persediaan_baru' => $id_hasil,
				'status' => $hasil_baru ? 'INSERTED OUTPUT' : 'UPDATED',
				'spop' => isset($r->spop) ? (string) $r->spop : '',
				'uuid_persediaan' => $uuid_sumber,
				'id_persediaan' => $id_sumber,
				'keterangan' => 'Barang sumber dikurangi sesuai jumlah; barang hasil ditambahkan ke pecah_satuan_masuk dan total_10.',
			);
		}

		return array(
			'ok' => true,
			'rows' => $rows_out,
			'updated' => $updated,
			'inserted' => $inserted,
			'unmatched_count' => $unmatched,
			'total_sumber' => count($sumber_rows),
			'tgl_awal' => $tgl_awal,
			'tgl_akhir' => $tgl_akhir,
		);
	}

	/**
	 * Update penjualan dari tbl_penjualan (bulan target via tgl_jual).
	 * Match uuid_persediaan → jumlah ke kolom unit (konsumen_nama/unit),
	 * penjualan = penjualan + jumlah, total_10 = total_10 - jumlah.
	 */
	private function proses_generate_apply_penjualan($bulan_target)
	{
		$ts = strtotime($bulan_target . '-01');
		if ($ts === false) {
			return array(
				'ok' => false,
				'matched' => array(),
				'unmatched' => array(),
				'matched_count' => 0,
				'unmatched_count' => 0,
				'updated' => 0,
				'total_sumber' => 0,
			);
		}

		if (!$this->db->table_exists('tbl_penjualan')) {
			return array(
				'ok' => false,
				'message' => 'Tabel tbl_penjualan tidak tersedia.',
				'matched' => array(),
				'unmatched' => array(),
				'matched_count' => 0,
				'unmatched_count' => 0,
				'updated' => 0,
				'total_sumber' => 0,
			);
		}

		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		$tahun = (int) date('Y', $ts);
		$bulan = (int) date('n', $ts);
		$tgl_awal = date('Y-m-01', $ts);
		$tgl_akhir = date('Y-m-t', $ts);
		$target_filter = $this->generate_persediaan_target_bulan_filter(
			$tgl_awal,
			date('Y-m-01', strtotime('+1 month', $ts))
		);

		$barang_sql = penjualan_sql_where_hanya_barang($this, 'tbl_penjualan');
		$optional_match_fields = array(
			'id_persediaan_barang',
			'uuid_persediaan_refered_manual',
			'nama_barang_refered_manual',
			'satuan_refered_manual',
			'hpp_refered_manual',
			'spop',
			'spop_persediaan',
			'hpp_persediaan',
			'hpp',
			'harga_satuan_referensi',
		);
		$select_match_fields = array();
		foreach ($optional_match_fields as $field) {
			if ($this->db->field_exists($field, 'tbl_penjualan')) {
				$select_match_fields[] = '`' . $field . '`';
			}
		}
		$select_match_sql = empty($select_match_fields)
			? ''
			: ', ' . implode(', ', $select_match_fields);
		$sumber_rows = $this->db->query(
			"SELECT `id`, `tgl_jual`, `uuid_persediaan`, `uuid_unit`, `unit`, `uuid_konsumen`,
				`konsumen_nama`, `nama_barang`, `jumlah`, `satuan`, `nmrkirim`, `nmrpesan`,
				`barang_jasa`, `kode_barang`, `harga_satuan`, `verified_persediaan`{$select_match_sql}
			 FROM `tbl_penjualan`
			 WHERE `tgl_jual` IS NOT NULL AND `tgl_jual` <> '0000-00-00'
			   AND DATE(`tgl_jual`) >= ? AND DATE(`tgl_jual`) <= ?
			   AND {$barang_sql}
			 ORDER BY `tgl_jual` ASC, `id` ASC",
			array($tgl_awal, $tgl_akhir)
		)->result();
		$sumber_rows = penjualan_filter_rows_bukan_jasa($sumber_rows);

		$pers_rows = $this->db->query(
			"SELECT * FROM `persediaan`
			 WHERE " . $target_filter['where'],
			$target_filter['params']
		)->result();
		$by_uuid = array();
		$by_id = array();
		$by_nama_satuan = array();
		foreach ($pers_rows as $prow) {
			$by_id[(int) $prow->id] = $prow;
			$u = trim((string) (isset($prow->uuid_persediaan) ? $prow->uuid_persediaan : ''));
			if ($u !== '') {
				if (!isset($by_uuid[$u])) {
					$by_uuid[$u] = array();
				}
				$by_uuid[$u][] = $prow;
			}
			$ns = $this->generate_nama_satuan_key(
				isset($prow->namabarang) ? $prow->namabarang : '',
				isset($prow->satuan) ? $prow->satuan : ''
			);
			if ($ns !== '') {
				if (!isset($by_nama_satuan[$ns])) {
					$by_nama_satuan[$ns] = array();
				}
				$by_nama_satuan[$ns][] = $prow;
			}
		}

		$agg = array();
		$matched = array();
		$pending = array();
		$reserved_stock_by_id = array();
		$no_m = 0;

		foreach ($sumber_rows as $r) {
			$match_ref = persediaan_source_row_effective_match_ref($r, array(
				'nama_keys' => array('nama_barang'),
				'hpp_keys' => array('hpp_persediaan', 'hpp', 'harga_satuan_referensi', 'harga_satuan'),
			));
			$uuid = isset($match_ref['uuid_persediaan']) ? trim((string) $match_ref['uuid_persediaan']) : '';
			$match_name = isset($match_ref['nama_barang']) ? (string) $match_ref['nama_barang'] : '';
			$match_unit = isset($match_ref['satuan']) ? (string) $match_ref['satuan'] : '';
			$match_hpp = isset($match_ref['hpp']) ? $match_ref['hpp'] : 0;
			$jumlah = $this->parse_angka_persediaan(isset($r->jumlah) ? $r->jumlah : 0);
			$konsumen = isset($r->konsumen_nama) ? trim((string) $r->konsumen_nama) : '';
			$kolom_unit = $this->generate_resolve_kolom_unit_dari_penjualan($r);

			$base = array(
				'tgl_jual' => isset($r->tgl_jual) ? (string) $r->tgl_jual : '',
				'nmrkirim' => isset($r->nmrkirim) ? (string) $r->nmrkirim : '',
				'nmrpesan' => isset($r->nmrpesan) ? (string) $r->nmrpesan : '',
				'nama_barang' => isset($r->nama_barang) ? (string) $r->nama_barang : '',
				'satuan' => isset($r->satuan) ? (string) $r->satuan : '',
				'jumlah' => $this->format_angka_persediaan($jumlah),
				'harga_satuan' => isset($r->harga_satuan) ? $this->format_angka_persediaan($r->harga_satuan) : '0',
				'match_nama_barang' => $match_name,
				'match_satuan' => $match_unit,
				'match_hpp' => $this->format_angka_persediaan($match_hpp),
				'spop' => isset($r->spop_persediaan) && trim((string) $r->spop_persediaan) !== ''
					? (string) $r->spop_persediaan
					: (isset($r->spop) ? (string) $r->spop : ''),
				'konsumen_nama' => $konsumen,
				'unit' => isset($r->unit) ? (string) $r->unit : '',
				'kolom_unit' => $kolom_unit ? $kolom_unit : '',
				'uuid_persediaan' => $uuid,
				'id_penjualan' => isset($r->id) ? (int) $r->id : 0,
			);

			$pers = null;
			$id_persediaan_ref = isset($r->id_persediaan_barang) ? (int) $r->id_persediaan_barang : 0;
			if ($id_persediaan_ref > 0 && isset($by_id[$id_persediaan_ref])) {
				$id_uuid = trim((string) (isset($by_id[$id_persediaan_ref]->uuid_persediaan)
					? $by_id[$id_persediaan_ref]->uuid_persediaan
					: ''));
				if ($uuid === '' || $id_uuid === $uuid) {
					$pers = $by_id[$id_persediaan_ref];
				}
			}
			if ($uuid !== '' && isset($by_uuid[$uuid]) && count($by_uuid[$uuid]) > 0) {
				$pers = $pers ?: $by_uuid[$uuid][0];
			}
			if ($pers && $jumlah > 0 && $uuid === '' && !persediaan_generate_identity_matches(
				$pers,
				$match_name,
				$match_hpp,
				$match_unit
			)) {
				$base['keterangan'] = 'UUID persediaan ditemukan, tetapi nama barang, satuan, atau HPP tidak sama persis; penjualan perlu pemeriksaan manual.';
				$pers = null;
			}

			if (!$pers || $jumlah <= 0) {
				if ($jumlah <= 0) {
					$base['keterangan'] = 'jumlah <= 0';
				} elseif (empty($base['keterangan'])) {
					$base['keterangan'] = ($uuid === '')
						? 'uuid_persediaan kosong'
						: 'uuid_persediaan tidak ditemukan di persediaan bulan target';
				}
				$pending[] = $base;
				continue;
			}

			$base['match_hpp'] = $this->format_angka_persediaan(isset($pers->hpp) ? $pers->hpp : $match_hpp);
			$base['spop'] = trim((string) (isset($pers->spop) ? $pers->spop : '')) !== ''
				? (string) $pers->spop
				: $base['spop'];
			if (persediaan_row_tanpa_sumber_stok_masuk($pers)) {
				$base['keterangan'] = 'Lewati update penjualan: persediaan tidak memiliki sumber stok masuk — verifikasi manual di tab penjualan';
				$pending[] = $base;
				continue;
			}

			$pid = (int) $pers->id;
			$stock_before_sales = $this->parse_angka_persediaan(
				isset($pers->total_10) ? $pers->total_10 : 0
			);
			$already_reserved = isset($reserved_stock_by_id[$pid])
				? $reserved_stock_by_id[$pid]
				: 0.0;
			$available_stock = $stock_before_sales - $already_reserved;
			if ($available_stock + 0.0000001 < $jumlah) {
				$base['status'] = 'STOK KURANG';
				$base['id_persediaan'] = $pid;
				$base['total_10_tersedia'] = $this->format_angka_persediaan($available_stock);
				$base['keterangan'] = 'Record penjualan cocok ke persediaan, tetapi stok total_10 yang tersedia ('
					. $this->format_angka_persediaan($available_stock)
					. ') kurang dari jumlah penjualan ('
					. $this->format_angka_persediaan($jumlah)
					. '). Penjualan tidak diproses agar saldo tidak minus.';
				$pending[] = $base;
				continue;
			}
			$reserved_stock_by_id[$pid] = $already_reserved + $jumlah;
			if (!isset($agg[$pid])) {
				$agg[$pid] = array(
					'jumlah' => 0.0,
					'units' => array(),
					'penjualan_lama' => $this->parse_angka_persediaan(isset($pers->penjualan) ? $pers->penjualan : 0),
					'total_10_lama' => $this->parse_angka_persediaan(isset($pers->total_10) ? $pers->total_10 : 0),
				);
			}
			$agg[$pid]['jumlah'] += $jumlah;
			if ($kolom_unit !== '' && $this->db->field_exists($kolom_unit, 'persediaan')) {
				if (!isset($agg[$pid]['units'][$kolom_unit])) {
					$agg[$pid]['units'][$kolom_unit] = $this->parse_angka_persediaan(
						isset($pers->{$kolom_unit}) ? $pers->{$kolom_unit} : 0
					);
				}
				$agg[$pid]['units'][$kolom_unit] += $jumlah;
			}

			$no_m++;
			$base['no'] = $no_m;
			$base['status'] = 'UPDATED';
			$base['id_persediaan'] = $pid;
			$base['namabarang'] = isset($pers->namabarang) ? (string) $pers->namabarang : '';
			$base['keterangan'] = $kolom_unit !== ''
				? 'jumlah → ' . $kolom_unit . '; penjualan+=jumlah; total_10-=jumlah'
				: 'penjualan+=jumlah; total_10-=jumlah (kolom unit tidak terpetakan)';
			$matched[] = $base;
		}

		$updated = 0;
		foreach ($agg as $pid => $info) {
			$pers = isset($by_id[$pid]) ? $by_id[$pid] : null;
			if (!$pers) {
				continue;
			}
			if (persediaan_row_tanpa_sumber_stok_masuk($pers)) {
				continue;
			}
			$penjualan_baru = $info['penjualan_lama'] + $info['jumlah'];
			$total_baru = $info['total_10_lama'] - $info['jumlah'];
			if ($total_baru < -0.0000001) {
				throw new Exception('Pemeriksaan stok gagal: penjualan akan membuat total_10 persediaan id=' . (int) $pid . ' menjadi minus.');
			}
			if ($total_baru < 0) {
				$total_baru = 0;
			}
			$data_upd = array(
				'penjualan' => (int) round($penjualan_baru),
				'total_10' => $this->format_angka_persediaan($total_baru),
			);
			foreach ($info['units'] as $kolom => $nilai) {
				$nilai_t = (abs($nilai - round($nilai)) < 0.0001)
					? (string) (int) round($nilai)
					: $this->format_angka_persediaan($nilai);
				$data_upd[$kolom] = $nilai_t;
			}
			$this->db->where('id', (int) $pid);
			$this->db->update('persediaan', $data_upd);
			$updated++;

			foreach ($matched as $mi => $mrow) {
				if ((int) $mrow['id_persediaan'] === (int) $pid) {
					$matched[$mi]['penjualan'] = $this->format_angka_persediaan($penjualan_baru);
					$matched[$mi]['total_10'] = $this->format_angka_persediaan($total_baru);
					$matched[$mi]['nilai_kolom'] = isset($mrow['kolom_unit']) && $mrow['kolom_unit'] !== ''
						&& isset($info['units'][$mrow['kolom_unit']])
						? $this->format_angka_persediaan($info['units'][$mrow['kolom_unit']])
						: '';
				}
			}
		}

		$unmatched = array();
		$no_u = 0;
		foreach ($pending as $base) {
			$jumlah = $this->parse_angka_persediaan(isset($base['jumlah']) ? $base['jumlah'] : 0);
			$kolom_unit = isset($base['kolom_unit']) ? (string) $base['kolom_unit'] : '';
			if (isset($base['status']) && $base['status'] === 'STOK KURANG') {
				$no_u++;
				$base['no'] = $no_u;
				$base['penjualan'] = '';
				$base['total_10'] = isset($base['total_10_tersedia']) ? $base['total_10_tersedia'] : '';
				$unmatched[] = $base;
				continue;
			}
			if ($jumlah <= 0) {
				$no_u++;
				$base['no'] = $no_u;
				$base['status'] = 'UNMATCHED';
				$base['id_persediaan'] = '';
				$base['penjualan'] = '';
				$base['total_10'] = '';
				$unmatched[] = $base;
				continue;
			}

			$ns = $this->generate_nama_satuan_key(
				isset($base['match_nama_barang']) ? $base['match_nama_barang'] : '',
				isset($base['match_satuan']) ? $base['match_satuan'] : ''
			);
			$pers_candidates = array();
			if ($ns !== '' && isset($by_nama_satuan[$ns]) && count($by_nama_satuan[$ns]) > 0) {
				$pers_candidates = persediaan_generate_identity_filter_candidates(
					$by_nama_satuan[$ns],
					isset($base['match_nama_barang']) ? $base['match_nama_barang'] : '',
					isset($base['match_hpp']) ? $base['match_hpp'] : 0,
					isset($base['match_satuan']) ? $base['match_satuan'] : ''
				);
			}

			if (empty($pers_candidates)) {
				$no_u++;
				$base['no'] = $no_u;
				$base['status'] = 'TIDAK COCOK';
				$base['id_persediaan'] = '';
				$base['penjualan'] = '';
				$base['total_10'] = '';
				$base['keterangan'] = (isset($base['keterangan']) ? $base['keterangan'] . ' ' : '')
					. 'Tidak ditemukan persediaan dengan nama barang, satuan, dan HPP yang sama persis.';
				$unmatched[] = $base;
				continue;
			}

			$applied = null;
			$pers = null;
			$insufficient_stock = null;
			$apply_error = '';
			foreach ($pers_candidates as $candidate) {
				$candidate_apply = $this->generate_apply_penjualan_qty_ke_persediaan_row(
					(int) $candidate->id,
					$jumlah,
					$kolom_unit
				);
				if ($candidate_apply && empty($candidate_apply['insufficient_stock'])) {
					$applied = $candidate_apply;
					$pers = $candidate;
					break;
				}
				if (!empty($candidate_apply['insufficient_stock'])
					&& ($insufficient_stock === null
						|| $this->parse_angka_persediaan($candidate_apply['total_10']) > $this->parse_angka_persediaan($insufficient_stock['total_10']))) {
					$insufficient_stock = $candidate_apply;
					$pers = $candidate;
				} elseif (!empty($candidate_apply['update_error'])) {
					$apply_error = isset($candidate_apply['message']) ? (string) $candidate_apply['message'] : '';
				}
			}
			if (!$applied) {
				$no_u++;
				$base['no'] = $no_u;
				$base['status'] = $insufficient_stock ? 'STOK KURANG' : 'TIDAK COCOK';
				$base['id_persediaan'] = $insufficient_stock && !empty($insufficient_stock['id_persediaan'])
					? (int) $insufficient_stock['id_persediaan']
					: '';
				if ($insufficient_stock) {
					$base['keterangan'] = isset($insufficient_stock['message'])
						? $insufficient_stock['message']
						: 'Stok total_10 kurang dari jumlah penjualan; penjualan tidak diproses.';
				} else {
					$base['keterangan'] = $apply_error !== ''
						? 'Gagal memperbarui persediaan: ' . $apply_error
						: 'Persediaan yang cocok tidak dapat diperbarui; penjualan belum diproses.';
				}
				$unmatched[] = $base;
				continue;
			}

			$updated++;
			$no_m++;
			$base['no'] = $no_m;
			$base['status'] = 'UPDATED';
			$base['id_persediaan'] = (int) $applied['id_persediaan'];
			$base['penjualan'] = $applied['penjualan'];
			$base['total_10'] = $applied['total_10'];
			$base['namabarang'] = isset($pers->namabarang) ? (string) $pers->namabarang : '';
			$base['keterangan'] = 'match nama_barang+satuan; jumlah → ' . ($kolom_unit !== '' ? $kolom_unit : 'tanpa kolom unit')
				. '; penjualan+=jumlah; total_10-=jumlah';
			$matched[] = $base;
		}

		return array(
			'ok' => true,
			'matched' => $matched,
			'unmatched' => $unmatched,
			'matched_count' => count($matched),
			'unmatched_count' => count($unmatched),
			'updated' => $updated,
			'total_sumber' => count($sumber_rows),
			'tgl_awal' => $tgl_awal,
			'tgl_akhir' => $tgl_akhir,
		);
	}

	private function generate_nama_satuan_key($nama, $satuan)
	{
		$n = strtolower(preg_replace('/\s+/', ' ', trim((string) $nama)));
		$s = strtolower(preg_replace('/\s+/', ' ', trim((string) $satuan)));
		if ($n === '' || $s === '') {
			return '';
		}
		return $n . '|' . $s;
	}

	/**
	 * Jumlah penjualan ke kolom unit (konsumen), penjualan+=jumlah, total_10-=jumlah (stok keluar).
	 */
	private function generate_apply_penjualan_qty_ke_persediaan_row($id_persediaan, $jumlah, $kolom_unit)
	{
		$id_persediaan = (int) $id_persediaan;
		$pers = $this->db->where('id', $id_persediaan)->limit(1)->get('persediaan')->row();
		if (!$pers) {
			return null;
		}
		$this->load->helper('persediaan_display');
		if (persediaan_row_tanpa_sumber_stok_masuk($pers)) {
			return null;
		}
		$jumlah = (float) $jumlah;
		if ($jumlah <= 0) {
			return null;
		}
		$penjualan_baru = $this->parse_angka_persediaan(isset($pers->penjualan) ? $pers->penjualan : 0) + $jumlah;
		$total_lama = $this->parse_angka_persediaan(isset($pers->total_10) ? $pers->total_10 : 0);
		if ($total_lama + 0.0000001 < $jumlah) {
			return array(
				'insufficient_stock' => true,
				'id_persediaan' => $id_persediaan,
				'total_10' => $this->format_angka_persediaan($total_lama),
				'message' => 'Stok total_10 yang tersedia (' . $this->format_angka_persediaan($total_lama)
					. ') kurang dari jumlah penjualan (' . $this->format_angka_persediaan($jumlah)
					. '). Penjualan tidak diproses agar saldo tidak minus.',
			);
		}
		$total_baru = $total_lama - $jumlah;
		if ($total_baru < 0) {
			$total_baru = 0;
		}
		$data_upd = array(
			'penjualan' => (int) round($penjualan_baru),
			'total_10' => $this->format_angka_persediaan($total_baru),
		);
		$kolom_unit = trim((string) $kolom_unit);
		if ($kolom_unit !== '' && $this->db->field_exists($kolom_unit, 'persediaan')) {
			$nilai = $this->parse_angka_persediaan(isset($pers->{$kolom_unit}) ? $pers->{$kolom_unit} : 0) + $jumlah;
			$data_upd[$kolom_unit] = (abs($nilai - round($nilai)) < 0.0001)
				? (string) (int) round($nilai)
				: $this->format_angka_persediaan($nilai);
		}
		$this->db->where('id', $id_persediaan);
		if (!$this->db->update('persediaan', $data_upd)) {
			$error = $this->db->error();
			return array(
				'update_error' => true,
				'message' => !empty($error['message']) ? $error['message'] : 'Gagal memperbarui persediaan.',
			);
		}

		return array(
			'id_persediaan' => $id_persediaan,
			'penjualan' => $this->format_angka_persediaan($penjualan_baru),
			'total_10' => $this->format_angka_persediaan($total_baru),
			'kolom_unit' => $kolom_unit,
		);
	}

	/**
	 * Petakan unit/konsumen penjualan ke nama kolom persediaan.
	 */
	private function generate_resolve_kolom_unit_dari_penjualan($row_penjualan)
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));
		$kolom = penjualan_resolve_kolom_persediaan_unit_dari_penjualan($this, $row_penjualan, true);
		if ($kolom) {
			return persediaan_resolve_db_field_name($this, $kolom);
		}

		$kelompok = '';
		$uuid_k = isset($row_penjualan->uuid_konsumen) ? trim((string) $row_penjualan->uuid_konsumen) : '';
		$nama_k = isset($row_penjualan->konsumen_nama) ? trim((string) $row_penjualan->konsumen_nama) : '';
		if ($this->db->table_exists('sys_konsumen')) {
			if ($uuid_k !== '') {
				$row_k = $this->db->select('kelompok_dipersediaan')
					->where('uuid_konsumen', $uuid_k)
					->limit(1)
					->get('sys_konsumen')
					->row();
				if ($row_k && isset($row_k->kelompok_dipersediaan)) {
					$kelompok = trim((string) $row_k->kelompok_dipersediaan);
				}
			}
			if ($kelompok === '' && $nama_k !== '') {
				$row_k = $this->db->query(
					"SELECT `kelompok_dipersediaan` FROM `sys_konsumen`
					 WHERE LOWER(TRIM(COALESCE(`nama_konsumen`, ''))) = LOWER(?)
					 LIMIT 1",
					array($nama_k)
				)->row();
				if ($row_k && isset($row_k->kelompok_dipersediaan)) {
					$kelompok = trim((string) $row_k->kelompok_dipersediaan);
				}
			}
		}

		foreach (array($kelompok, $nama_k) as $txt) {
			if ($txt === '') {
				continue;
			}
			$kolom_txt = persediaan_resolve_unit_column_from_text($this, $txt);
			if ($kolom_txt) {
				return persediaan_resolve_db_field_name($this, $kolom_txt);
			}
		}

		return '';
	}

	/**
	 * Rekonsiliasi saldo pembukaan sumber vs target setelah generate.
	 * Mode data dasar: bandingkan record sumber dengan total_10 positif terhadap target.
	 */
	private function rekon_nilai_persediaan_sumber_vs_target(
		$tahun_sumber,
		$bulan_sumber,
		$tahun_target,
		$bulan_target,
		$only_total10_gt0 = true
	) {
		$tahun_sumber = (int) $tahun_sumber;
		$bulan_sumber = (int) $bulan_sumber;
		$tahun_target = (int) $tahun_target;
		$bulan_target = (int) $bulan_target;

		$tanggal_sumber = sprintf('%04d-%02d-01', $tahun_sumber, $bulan_sumber);
		$tanggal_sumber_berikutnya = date('Y-m-01', strtotime('+1 month', strtotime($tanggal_sumber)));
		$tanggal_target = sprintf('%04d-%02d-01', $tahun_target, $bulan_target);
		$tanggal_target_berikutnya = date('Y-m-01', strtotime('+1 month', strtotime($tanggal_target)));
		$filter_sumber = $this->generate_persediaan_target_bulan_filter(
			$tanggal_sumber,
			$tanggal_sumber_berikutnya
		);
		$filter_target = $this->generate_persediaan_target_bulan_filter(
			$tanggal_target,
			$tanggal_target_berikutnya
		);
		$sql_filter_t10 = $only_total10_gt0
			? " AND CAST(REPLACE(REPLACE(TRIM(COALESCE(`total_10`,'0')), ',', ''), ' ', '') AS DECIMAL(20,4)) > 0"
			: '';

		$sumber = $this->db->query(
			"SELECT * FROM `persediaan`
			WHERE (" . $filter_sumber['where'] . ")" . $sql_filter_t10 . "
			ORDER BY `id` ASC",
			$filter_sumber['params']
		)->result();

		$target = $this->db->query(
			"SELECT * FROM `persediaan`
			WHERE " . $filter_target['where'] . "
			ORDER BY `id` ASC",
			$filter_target['params']
		)->result();

		$sum_nilai_sumber = 0.0;
		$sum_nilai_target = 0.0;
		$sum_t10_sumber = 0.0;
		$sum_t10_target = 0.0;

		$target_by_uuid = array();
		$target_used = array();
		foreach ($target as $trow) {
			$sum_nilai_target += $this->parse_angka_persediaan(isset($trow->nilai_persediaan) ? $trow->nilai_persediaan : 0);
			$sum_t10_target += $this->parse_angka_persediaan(isset($trow->total_10) ? $trow->total_10 : 0);
			$uuid = trim((string) (isset($trow->uuid_persediaan) ? $trow->uuid_persediaan : ''));
			$key = $uuid !== ''
				? 'u:' . $uuid
				: 'n:' . strtolower(trim((string) (isset($trow->namabarang) ? $trow->namabarang : '')))
					. '|' . strtolower(trim((string) (isset($trow->satuan) ? $trow->satuan : '')))
					. '|' . $this->parse_angka_persediaan(isset($trow->hpp) ? $trow->hpp : 0)
					. '|' . trim((string) (isset($trow->spop) ? $trow->spop : ''));
			if (!isset($target_by_uuid[$key])) {
				$target_by_uuid[$key] = array();
			}
			$target_by_uuid[$key][] = $trow;
		}

		$masalah = array();
		$no = 0;
		foreach ($sumber as $srow) {
			$nilai_s = $this->parse_angka_persediaan(isset($srow->nilai_persediaan) ? $srow->nilai_persediaan : 0);
			$t10_s = $this->parse_angka_persediaan(isset($srow->total_10) ? $srow->total_10 : 0);
			$sum_nilai_sumber += $nilai_s;
			$sum_t10_sumber += $t10_s;

			$uuid = trim((string) (isset($srow->uuid_persediaan) ? $srow->uuid_persediaan : ''));
			$key = $uuid !== ''
				? 'u:' . $uuid
				: 'n:' . strtolower(trim((string) (isset($srow->namabarang) ? $srow->namabarang : '')))
					. '|' . strtolower(trim((string) (isset($srow->satuan) ? $srow->satuan : '')))
					. '|' . $this->parse_angka_persediaan(isset($srow->hpp) ? $srow->hpp : 0)
					. '|' . trim((string) (isset($srow->spop) ? $srow->spop : ''));

			$trow = null;
			if (isset($target_by_uuid[$key]) && count($target_by_uuid[$key]) > 0) {
				$trow = array_shift($target_by_uuid[$key]);
				$target_used[(int) $trow->id] = true;
			}

			$masalah_tipe = array();
			$nilai_t = 0.0;
			$t10_t = 0.0;
			$id_target = 0;

			if (!$trow) {
				$masalah_tipe[] = 'TIDAK_ADA_DI_TARGET';
			} else {
				$id_target = (int) $trow->id;
				$nilai_t = $this->parse_angka_persediaan(isset($trow->nilai_persediaan) ? $trow->nilai_persediaan : 0);
				$t10_t = $this->parse_angka_persediaan(isset($trow->total_10) ? $trow->total_10 : 0);
				if (abs($nilai_s - $nilai_t) > 0.0001) {
					$masalah_tipe[] = 'NILAI_PERSEDIAAN_BEDA';
				}
				if (abs($t10_s - $t10_t) > 0.0001) {
					$masalah_tipe[] = 'TOTAL_10_BEDA';
				}
			}

			if (!empty($masalah_tipe)) {
				$no++;
				$masalah[] = array(
					'no' => $no,
					'id_sumber' => isset($srow->id) ? (int) $srow->id : 0,
					'id_target' => $id_target,
					'uuid_persediaan' => $uuid,
					'namabarang' => isset($srow->namabarang) ? (string) $srow->namabarang : '',
					'satuan' => isset($srow->satuan) ? (string) $srow->satuan : '',
					'hpp' => isset($srow->hpp) ? (string) $srow->hpp : '',
					'spop' => isset($trow->spop) && trim((string) $trow->spop) !== ''
						? (string) $trow->spop
						: (isset($srow->spop) ? (string) $srow->spop : ''),
					'total_10_sumber' => $this->format_angka_persediaan($t10_s),
					'total_10_target' => $this->format_angka_persediaan($t10_t),
					'nilai_sumber' => $this->format_angka_persediaan($nilai_s),
					'nilai_target' => $this->format_angka_persediaan($nilai_t),
					'selisih_nilai' => $this->format_angka_persediaan($nilai_t - $nilai_s),
					'selisih_total_10' => $this->format_angka_persediaan($t10_t - $t10_s),
					'masalah' => implode(', ', $masalah_tipe),
				);
			}
		}

		// Target ekstra yang tidak punya pasangan sumber
		foreach ($target as $trow) {
			$id_t = isset($trow->id) ? (int) $trow->id : 0;
			if (isset($target_used[$id_t])) {
				continue;
			}
			$no++;
			$nilai_t = $this->parse_angka_persediaan(isset($trow->nilai_persediaan) ? $trow->nilai_persediaan : 0);
			$t10_t = $this->parse_angka_persediaan(isset($trow->total_10) ? $trow->total_10 : 0);
			$masalah[] = array(
				'no' => $no,
				'id_sumber' => 0,
				'id_target' => $id_t,
				'uuid_persediaan' => isset($trow->uuid_persediaan) ? (string) $trow->uuid_persediaan : '',
				'namabarang' => isset($trow->namabarang) ? (string) $trow->namabarang : '',
				'satuan' => isset($trow->satuan) ? (string) $trow->satuan : '',
				'hpp' => isset($trow->hpp) ? (string) $trow->hpp : '',
				'spop' => isset($trow->spop) ? (string) $trow->spop : '',
				'total_10_sumber' => '0',
				'total_10_target' => $this->format_angka_persediaan($t10_t),
				'nilai_sumber' => '0',
				'nilai_target' => $this->format_angka_persediaan($nilai_t),
				'selisih_nilai' => $this->format_angka_persediaan($nilai_t),
				'selisih_total_10' => $this->format_angka_persediaan($t10_t),
				'masalah' => 'EXTRA_DI_TARGET',
			);
		}

		$selisih_nilai = $sum_nilai_target - $sum_nilai_sumber;
		$selisih_t10 = $sum_t10_target - $sum_t10_sumber;
		$ok = (abs($selisih_nilai) <= 0.0001)
			&& (abs($selisih_t10) <= 0.0001)
			&& (count($masalah) === 0)
			&& (count($sumber) === count($target));

		return array(
			'ok' => $ok,
			'count_sumber' => count($sumber),
			'count_target' => count($target),
			'sum_nilai_sumber' => $sum_nilai_sumber,
			'sum_nilai_target' => $sum_nilai_target,
			'selisih_nilai' => $selisih_nilai,
			'sum_total10_sumber' => $sum_t10_sumber,
			'sum_total10_target' => $sum_t10_target,
			'selisih_total10' => $selisih_t10,
			'count_masalah' => count($masalah),
			'masalah' => $masalah,
		);
	}

	/**
	 * Pastikan tabel history draft referensi ada.
	 */
	private function ensure_persediaan_draft_bulan_referensi_table()
	{
		if ($this->db->table_exists('persediaan_draft_bulan_referensi')) {
			return true;
		}

		$sql_file = FCPATH . 'database/sql/persediaan_draft_bulan_referensi.sql';
		if (is_file($sql_file)) {
			$sql = @file_get_contents($sql_file);
			if (is_string($sql) && trim($sql) !== '') {
				$this->db->query($sql);
			}
		}

		return $this->db->table_exists('persediaan_draft_bulan_referensi');
	}

	/**
	 * Simpan snapshot bulan sebelumnya ke history draft (replace per bulan_target).
	 */
	private function simpan_persediaan_draft_bulan_referensi($bulan_target, $bulan_sumber, $rows_sumber, $rows_preview)
	{
		if (!$this->ensure_persediaan_draft_bulan_referensi_table()) {
			return 0;
		}

		$bulan_target = trim((string) $bulan_target);
		$bulan_sumber = trim((string) $bulan_sumber);
		if ($bulan_target === '' || !preg_match('/^\d{4}-\d{2}$/', $bulan_target)) {
			return 0;
		}

		$status_by_id = array();
		if (is_array($rows_preview)) {
			foreach ($rows_preview as $prev) {
				$id_src = isset($prev['id']) ? (int) $prev['id'] : 0;
				if ($id_src > 0) {
					$status_by_id[$id_src] = isset($prev['status_copy']) ? (string) $prev['status_copy'] : '';
				}
			}
		}

		$this->db->where('bulan_target', $bulan_target);
		$this->db->delete('persediaan_draft_bulan_referensi');

		$draft_fields = $this->db->list_fields('persediaan_draft_bulan_referensi');
		$skip_fields = array('id', 'id_sumber', 'bulan_target', 'bulan_sumber', 'status_copy', 'created_at');
		$saved = 0;
		$now = date('Y-m-d H:i:s');

		foreach ($rows_sumber as $row) {
			$id_sumber = isset($row->id) ? (int) $row->id : 0;
			$total_10 = $this->parse_angka_persediaan(isset($row->total_10) ? $row->total_10 : 0);
			// History referensi menyimpan semua saldo sumber yang bukan nol.
			if ($total_10 == 0.0) {
				continue;
			}

			$data = array(
				'id_sumber' => $id_sumber,
				'bulan_target' => $bulan_target,
				'bulan_sumber' => $bulan_sumber,
				'status_copy' => isset($status_by_id[$id_sumber]) ? $status_by_id[$id_sumber] : 'COPIED',
				'created_at' => $now,
			);

			foreach ($draft_fields as $field) {
				if (in_array($field, $skip_fields, true)) {
					continue;
				}
				$data[$field] = isset($row->$field) ? $row->$field : null;
			}

			if ($this->db->insert('persediaan_draft_bulan_referensi', $data)) {
				$saved++;
			}
		}

		return $saved;
	}

	/**
	 * Ambil history draft referensi untuk bulan target yang sedang dilihat di tab Persediaan.
	 */
	private function get_persediaan_draft_bulan_referensi_by_target($bulan_target)
	{
		$bulan_target = trim((string) $bulan_target);
		if ($bulan_target === '' || !preg_match('/^\d{4}-\d{2}$/', $bulan_target)) {
			return array();
		}
		if (!$this->ensure_persediaan_draft_bulan_referensi_table()) {
			return array();
		}

		return $this->db->query(
			"SELECT * FROM `persediaan_draft_bulan_referensi`
			WHERE `bulan_target` = ?
			ORDER BY `id` ASC",
			array($bulan_target)
		)->result();
	}

	/**
	 * Label bulan sumber dari draft terbaru untuk bulan target.
	 */
	private function get_persediaan_draft_bulan_referensi_sumber_label($bulan_target)
	{
		$bulan_target = trim((string) $bulan_target);
		if ($bulan_target === '' || !preg_match('/^\d{4}-\d{2}$/', $bulan_target)) {
			return '';
		}
		if (!$this->ensure_persediaan_draft_bulan_referensi_table()) {
			return '';
		}

		$row = $this->db->query(
			"SELECT `bulan_sumber` FROM `persediaan_draft_bulan_referensi`
			WHERE `bulan_target` = ?
			ORDER BY `id` DESC
			LIMIT 1",
			array($bulan_target)
		)->row();

		if (!$row || empty($row->bulan_sumber)) {
			$ts = strtotime($bulan_target . '-01');
			return ($ts !== false) ? date('Y-m', strtotime('-1 month', $ts)) : '';
		}

		return (string) $row->bulan_sumber;
	}

	/**
	 * Hapus semua record persediaan untuk bulan target berdasarkan tgl_persediaan.
	 */
	private function generate_hapus_persediaan_bulan_tahun($tahun, $bulan)
	{
		$tahun = (int) $tahun;
		$bulan = (int) $bulan;
		if ($tahun < 2000 || $bulan < 1 || $bulan > 12) {
			return 0;
		}
		if (!$this->db->field_exists('tgl_persediaan', 'persediaan')) {
			throw new Exception('Kolom persediaan.tgl_persediaan wajib tersedia untuk menghapus target Generate.');
		}
		$tanggal_mulai = sprintf('%04d-%02d-01', $tahun, $bulan);
		$tanggal_berikutnya = date('Y-m-01', strtotime('+1 month', strtotime($tanggal_mulai)));

		$count_query = $this->db->query(
			"SELECT COUNT(*) AS jml FROM `persediaan`
			WHERE `tgl_persediaan` >= ? AND `tgl_persediaan` < ?",
			array($tanggal_mulai, $tanggal_berikutnya)
		);
		if ($count_query === false) {
			$error = $this->db->error();
			throw new Exception('Gagal memeriksa data bulan target: '
				. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
		}
		$row_cnt = $count_query->row();
		$count = $row_cnt ? (int) $row_cnt->jml : 0;
		if ($count > 0) {
			if (!$this->db->query(
				"DELETE FROM `persediaan`
				WHERE `tgl_persediaan` >= ? AND `tgl_persediaan` < ?",
				array($tanggal_mulai, $tanggal_berikutnya)
			)) {
				$error = $this->db->error();
				throw new Exception(!empty($error['message']) ? $error['message'] : 'Gagal menghapus data bulan target.');
			}
		}

		$remaining_query = $this->db->query(
			"SELECT COUNT(*) AS jml FROM `persediaan`
			WHERE `tgl_persediaan` >= ? AND `tgl_persediaan` < ?",
			array($tanggal_mulai, $tanggal_berikutnya)
		);
		if ($remaining_query === false) {
			$error = $this->db->error();
			throw new Exception('Gagal memverifikasi penghapusan data bulan target: '
				. (!empty($error['message']) ? $error['message'] : 'kesalahan database.'));
		}
		$row_remaining = $remaining_query->row();
		if ($row_remaining && (int) $row_remaining->jml > 0) {
			throw new Exception('Data target masih tersisa setelah proses penghapusan; Generate dibatalkan.');
		}
		return $count;
	}

	/**
	 * AJAX: tampilan box Persediaan Proses Generate (datatable lengkap bulan sumber & target).
	 */
	public function ajax_generate_proses_persediaan_view()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('Generate Persediaan'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}

			$package = persediaan_generate_proses_package($this, $bulan);
			if (empty($package['ok'])) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => isset($package['message']) ? $package['message'] : 'Gagal memuat data proses generate.',
				));
				return;
			}

			$html = $this->load->view(
				'anekadharma/persediaan/_generate_proses_persediaan_box',
				$package,
				true
			);

			persediaan_ajax_json_output($this, array(
				'ok' => true,
				'html' => $html,
				'rekap' => isset($package['rekap']) ? $package['rekap'] : array(),
				'bulan_target_label' => isset($package['bulan_target_label']) ? $package['bulan_target_label'] : '',
				'bulan_sumber_label' => isset($package['bulan_sumber_label']) ? $package['bulan_sumber_label'] : '',
			));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX: tampilan box Proses Pembelian (verifikasi + datatable tbl_pembelian / jasa).
	 */
	public function ajax_generate_proses_pembelian_view()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('Generate Persediaan'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}

			$package = persediaan_generate_proses_pembelian_package($this, $bulan);
			if (empty($package['ok'])) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => isset($package['message']) ? $package['message'] : 'Gagal memuat data proses pembelian.',
				));
				return;
			}

			$html = $this->load->view(
				'anekadharma/persediaan/_generate_proses_pembelian_box',
				$package,
				true
			);

			persediaan_ajax_json_output($this, array(
				'ok' => true,
				'html' => $html,
				'rekap' => isset($package['rekap']) ? $package['rekap'] : array(),
				'bulan_target_label' => isset($package['bulan_target_label']) ? $package['bulan_target_label'] : '',
			));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX: tampilan box Proses Produksi (verifikasi + datatable sys_unit_produk).
	 */
	public function ajax_generate_proses_produksi_view()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('Generate Persediaan'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}

			$package = persediaan_generate_proses_produksi_package($this, $bulan);
			if (empty($package['ok'])) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => isset($package['message']) ? $package['message'] : 'Gagal memuat data proses produksi.',
				));
				return;
			}

			$html = $this->load->view(
				'anekadharma/persediaan/_generate_proses_produksi_box',
				$package,
				true
			);

			persediaan_ajax_json_output($this, array(
				'ok' => true,
				'html' => $html,
				'rekap' => isset($package['rekap']) ? $package['rekap'] : array(),
				'bulan_target_label' => isset($package['bulan_target_label']) ? $package['bulan_target_label'] : '',
			));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX: tampilan box Proses Pecah Satuan (verifikasi + datatable tbl_pembelian_pecah_satuan).
	 */
	public function ajax_generate_proses_pecah_satuan_view()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('Generate Persediaan'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}

			$package = persediaan_generate_proses_pecah_satuan_package($this, $bulan);
			if (empty($package['ok'])) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => isset($package['message']) ? $package['message'] : 'Gagal memuat data proses pecah satuan.',
				));
				return;
			}

			$html = $this->load->view(
				'anekadharma/persediaan/_generate_proses_pecah_satuan_box',
				$package,
				true
			);

			persediaan_ajax_json_output($this, array(
				'ok' => true,
				'html' => $html,
				'rekap' => isset($package['rekap']) ? $package['rekap'] : array(),
				'bulan_target_label' => isset($package['bulan_target_label']) ? $package['bulan_target_label'] : '',
			));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX: tampilan box Proses Penjualan (verifikasi + datatable tbl_penjualan).
	 */
	public function ajax_generate_proses_penjualan_view()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('Generate Persediaan'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}

			$package = persediaan_generate_proses_penjualan_package($this, $bulan);
			if (empty($package['ok'])) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => isset($package['message']) ? $package['message'] : 'Gagal memuat data proses penjualan.',
				));
				return;
			}

			$html = $this->load->view(
				'anekadharma/persediaan/_generate_proses_penjualan_box',
				$package,
				true
			);

			persediaan_ajax_json_output($this, array(
				'ok' => true,
				'html' => $html,
				'rekap' => isset($package['rekap']) ? $package['rekap'] : array(),
				'bulan_target_label' => isset($package['bulan_target_label']) ? $package['bulan_target_label'] : '',
			));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX: cari record persediaan mirip untuk solusi penjualan gagal.
	 */
	public function ajax_gen_penjualan_cari_persediaan_mirip()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));
		// is_login() in the controller constructor protects this read-only/manual workflow.
		if (strtolower($this->input->method()) !== 'post') {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$id_penjualan = (int) $this->input->post('id_penjualan', TRUE);
		if ($id_penjualan <= 0) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'ID penjualan tidak valid.'));
			return;
		}

		$ctx = persediaan_gen_v2_penjualan_ctx($bulan);
		if (empty($ctx['ok'])) {
			persediaan_ajax_json_output($this, $ctx);
			return;
		}

		$tgl_akhir_exclusive = date('Y-m-d', strtotime('+1 month', strtotime($ctx['tgl_awal'])));
		$sale_query = $this->db->query(
			"SELECT * FROM `tbl_penjualan`
			 WHERE `id` = ? AND `tgl_jual` >= ? AND `tgl_jual` < ?
			   AND LOWER(COALESCE(`nama_barang`, '')) NOT LIKE '%jasa%'",
			array($id_penjualan, $ctx['tgl_awal'], $tgl_akhir_exclusive)
		);
		if ($sale_query === false) {
			$error = $this->db->error();
			log_message('error', 'Gagal membaca penjualan untuk kandidat manual persediaan: ' . (isset($error['message']) ? $error['message'] : 'query gagal.'));
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal membaca data penjualan.'));
			return;
		}
		$row_pen = $sale_query->row();
		if (!$row_pen) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Record penjualan bukan barang atau tidak ditemukan pada bulan terpilih.'));
			return;
		}
		if (function_exists('penjualan_row_is_jasa') && penjualan_row_is_jasa($row_pen)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Record jasa tidak dapat diproses ke persediaan barang.'));
			return;
		}
		if (persediaan_recalculate_parse_jumlah_penjualan(isset($row_pen->jumlah) ? $row_pen->jumlah : 0) <= 0) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Jumlah penjualan harus lebih dari 0.'));
			return;
		}

		$persediaan_query = $this->db->query(
			"SELECT * FROM `persediaan` AS p
			WHERE p.`tanggal_beli` >= ? AND p.`tanggal_beli` < ?"
				. persediaan_generate_sql_filter_barang($this, 'p') . "
			ORDER BY p.`id` ASC",
			array($ctx['tgl_awal'], $tgl_akhir_exclusive)
		);
		if ($persediaan_query === false) {
			$error = $this->db->error();
			log_message('error', 'Gagal membaca kandidat persediaan manual: ' . (isset($error['message']) ? $error['message'] : 'query gagal.'));
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal membaca kandidat persediaan.'));
			return;
		}
		$map = array('by_id' => $persediaan_query->result());
		$result = persediaan_gen_v2_cari_persediaan_mirip_penjualan($this, $ctx, $row_pen, 25, $map);
		$result['penjualan'] = array(
			'id' => (int) $row_pen->id,
			'nama_barang' => isset($row_pen->nama_barang) ? (string) $row_pen->nama_barang : '',
			'satuan' => isset($row_pen->satuan) ? (string) $row_pen->satuan : '',
			'hpp' => isset($row_pen->harga_satuan) ? $row_pen->harga_satuan : '',
			'jumlah' => isset($row_pen->jumlah) ? $row_pen->jumlah : '',
			'unit' => isset($row_pen->unit) ? (string) $row_pen->unit : '',
		);
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * AJAX: proses penjualan ke record persediaan terpilih (tombol Solusi).
	 */
	public function ajax_gen_penjualan_apply_persediaan()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (strtolower($this->input->method()) !== 'post') {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$id_penjualan = (int) $this->input->post('id_penjualan', TRUE);
		$id_persediaan = (int) $this->input->post('id_persediaan', TRUE);
		$ctx = persediaan_gen_v2_penjualan_ctx($bulan);
		if (empty($ctx['ok'])) {
			persediaan_ajax_json_output($this, $ctx);
			return;
		}
		$tgl_akhir_exclusive = date('Y-m-d', strtotime('+1 month', strtotime($ctx['tgl_awal'])));
		$sale_query = $this->db->query(
			"SELECT `id` FROM `tbl_penjualan`
			 WHERE `id` = ? AND `tgl_jual` >= ? AND `tgl_jual` < ?
			   AND LOWER(COALESCE(`nama_barang`, '')) NOT LIKE '%jasa%'",
			array($id_penjualan, $ctx['tgl_awal'], $tgl_akhir_exclusive)
		);
		if ($sale_query === false) {
			$error = $this->db->error();
			log_message('error', 'Gagal memvalidasi penjualan untuk proses manual persediaan: ' . (isset($error['message']) ? $error['message'] : 'query gagal.'));
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Gagal memvalidasi data penjualan.'));
			return;
		}
		$sale = $sale_query->row();
		if (!$sale) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Record penjualan bukan barang atau tidak ditemukan pada bulan terpilih.'));
			return;
		}
		$result = persediaan_gen_v2_apply_penjualan_ke_persediaan($this, $bulan, $id_penjualan, $id_persediaan);
		if (!empty($result['ok'])) {
			$inventory_query = $this->db->where('id', $id_persediaan)->limit(1)->get('persediaan');
			$inventory = $inventory_query ? $inventory_query->row_array() : array();
			if (!$inventory) {
				log_message('error', 'Manual penjualan berhasil tetapi persediaan tidak ditemukan saat menyusun respons. id=' . $id_persediaan);
				$result['message'] .= ' Proses tersimpan, tetapi data hasil tidak dapat dimuat; muat ulang halaman.';
			} else {
				$result['inventory_row'] = $inventory;
				$result['unit_columns'] = persediaan_list_unit_columns($this);
			}
		}
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * AJAX: cari persediaan sumber untuk proses manual record pecah satuan gagal.
	 */
	public function ajax_gen_pecah_cari_persediaan_sumber()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Solusi pecah satuan'),
			));
			return;
		}

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$id_pecah_satuan = (int) $this->input->get_post('id_pecah_satuan', TRUE);
		if ($id_pecah_satuan <= 0) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'ID pecah satuan tidak valid.'));
			return;
		}

		$result = persediaan_gen_v2_pecah_satuan_cari_persediaan_sumber($this, $bulan, $id_pecah_satuan, 60);
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * AJAX: proses manual 1 record pecah satuan gagal.
	 */
	public function ajax_gen_pecah_proses_record()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Proses record pecah satuan'),
			));
			return;
		}

		if (strtolower($this->input->method()) !== 'post') {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$id_pecah_satuan = (int) $this->input->post('id_pecah_satuan', TRUE);
		$id_persediaan_sumber = (int) $this->input->post('id_persediaan_sumber', TRUE);
		$result = persediaan_gen_v2_pecah_satuan_proses_record($this, $bulan, $id_pecah_satuan, $id_persediaan_sumber);
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * AJAX: penyesuaian pecah satuan dari modal penjualan gagal.
	 */
	public function ajax_gen_penjualan_penyesuaian_pecah()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Penyesuaian pecah satuan'),
			));
			return;
		}

		if (strtolower($this->input->method()) !== 'post') {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$payload = array(
			'id_penjualan' => $this->input->post('id_penjualan', TRUE),
			'id_persediaan_sumber' => $this->input->post('id_persediaan_sumber', TRUE),
			'jumlah_pecah' => $this->input->post('jumlah_pecah', TRUE),
			'jumlah_barang_baru' => $this->input->post('jumlah_barang_baru', TRUE),
			'nama_barang_baru' => $this->input->post('nama_barang_baru', TRUE),
			'satuan_barang_baru' => $this->input->post('satuan_barang_baru', TRUE),
			'harga_satuan_barang_baru' => $this->input->post('harga_satuan_barang_baru', TRUE),
		);
		$result = persediaan_gen_v2_penyesuaian_pecah_satuan_dari_penjualan($this, $bulan, $payload);
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * AJAX: penyesuaian produksi dari modal penjualan gagal.
	 */
	public function ajax_gen_penjualan_penyesuaian_produksi()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Penyesuaian produksi'),
			));
			return;
		}

		if (strtolower($this->input->method()) !== 'post') {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$payload = array(
			'id_penjualan' => $this->input->post('id_penjualan', TRUE),
			'id_persediaan' => $this->input->post('id_persediaan', TRUE),
			'jumlah_produksi' => $this->input->post('jumlah_produksi', TRUE),
		);
		$result = persediaan_gen_v2_penyesuaian_produksi_dari_penjualan($this, $bulan, $payload);
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * AJAX: tampilan box verifikasi persediaan lengkap (setelah copy + pembelian + produksi + penjualan).
	 */
	public function ajax_generate_proses_persediaan_full_view()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('Generate Persediaan'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}

			$package = persediaan_generate_proses_persediaan_full_package($this, $bulan);
			if (empty($package['ok'])) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => isset($package['message']) ? $package['message'] : 'Gagal memuat verifikasi persediaan lengkap.',
				));
				return;
			}

			$tab_rows = $this->get_persediaan_by_bulan($bulan);
			$package['rows_target_barang'] = persediaan_filter_rows_by_kategori_tab($tab_rows, false);
			$package['rows_target_jasa'] = persediaan_filter_rows_by_kategori_tab($tab_rows, true);
			$package['count_target_all'] = is_array($tab_rows) ? count($tab_rows) : 0;

			$html = $this->load->view(
				'anekadharma/persediaan/_generate_proses_persediaan_full_box',
				$package,
				true
			);

			persediaan_ajax_json_output($this, array(
				'ok' => true,
				'html' => $html,
				'rekap' => isset($package['rekap']) ? $package['rekap'] : array(),
				'bulan_target_label' => isset($package['bulan_target_label']) ? $package['bulan_target_label'] : '',
				'bulan_sumber_label' => isset($package['bulan_sumber_label']) ? $package['bulan_sumber_label'] : '',
			));
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	/**
	 * Export Excel datatable box verifikasi proses generate (copy / pembelian / produksi / penjualan / lengkap).
	 */
	public function excel_generate_proses()
	{
		$this->load->helper(array('exportexcel', 'pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			show_error(strip_tags($this->persediaan_restricted_access_message('Export Excel verifikasi proses')), 403);
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		}
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			show_error('Format bulan tidak valid (YYYY-MM).', 400);
			return;
		}

		$jenis = trim((string) $this->input->post('jenis', TRUE));
		$allowed = array_keys(persediaan_gen_proses_excel_jenis_definitions());
		if ($jenis === '' || !in_array($jenis, $allowed, true)) {
			show_error('Jenis export tidak valid.', 400);
			return;
		}

		$namaFile = 'Verifikasi_Proses_' . $bulan . '_' . $jenis . '_' . date('Y-m-d_H-i-s') . '.xlsx';
		excel_prepare_download($namaFile);
		persediaan_gen_proses_export_excel_output($this, $bulan, $jenis);
		exit();
	}

	/**
	 * AJAX: muat history Generate & Recalculate terakhir untuk bulan target (tab Generate).
	 */
	public function ajax_load_gen_recalc_history()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		try {
			if (!$this->persediaan_user_can_generate()) {
				persediaan_ajax_json_output($this, array(
					'ok' => false,
					'message' => $this->persediaan_restricted_access_message('History generate'),
				));
				return;
			}

			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}

			$result = persediaan_gen_recalc_history_load($this, $bulan);
			persediaan_ajax_json_output($this, $result);
		} catch (Exception $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		} catch (Throwable $e) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Error: ' . $e->getMessage()));
		}
	}

	/**
	 * AJAX: muat tabel ringkasan hasil generate, termasuk produksi dari sys_unit_produk.
	 */
	public function ajax_gen_recalc_summary_tables()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Ringkasan generate'),
			));
			return;
		}

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$result = persediaan_gen_recalc_summary_tables_load($this, $bulan);
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * AJAX: muat tabel tambahan hasil generate (SPOP pembelian + penjualan berhasil/gagal + uuid orphan).
	 */
	public function ajax_gen_recalc_extra_tables()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Tabel tambahan generate'),
			));
			return;
		}

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$ctx = persediaan_gen_recalc_ctx_from_bulan($bulan);
		if (!$ctx) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Bulan tidak valid.'));
			return;
		}

		$decode_json = function ($key) {
			$raw = $this->input->get_post($key, FALSE);
			if ($raw === null || $raw === '') {
				return array();
			}
			if (is_array($raw)) {
				return $raw;
			}
			$parsed = json_decode((string) $raw, true);
			return is_array($parsed) ? $parsed : array();
		};

		$batch_items = array(
			'items_pembelian' => $decode_json('items_pembelian'),
			'items_pembelian_update' => $decode_json('items_pembelian_update'),
			'items_pembelian_baru' => $decode_json('items_pembelian_baru'),
			'items_penjualan' => $decode_json('items_penjualan'),
			'items_penjualan_update' => $decode_json('items_penjualan_update'),
		);

		$extra = persediaan_gen_recalc_build_result_extra_tables($this, $ctx, $batch_items);
		persediaan_ajax_json_output($this, array_merge(array('ok' => true, 'bulan' => $bulan), $extra));
	}

	/**
	 * AJAX: preview data persediaan untuk baris Gagal Generate atau Recalculate.
	 */
	public function ajax_gen_recalc_gagal_preview_persediaan()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Preview gagal ke persediaan'),
			));
			return;
		}

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$params = array(
			'fase' => $this->input->get_post('fase', TRUE),
			'aksi' => $this->input->get_post('aksi', TRUE),
			'tabel' => $this->input->get_post('tabel', TRUE),
			'id_sumber' => $this->input->get_post('id_sumber', TRUE),
			'id_target' => $this->input->get_post('id_target', TRUE),
			'namabarang' => $this->input->get_post('namabarang', TRUE),
			'satuan' => $this->input->get_post('satuan', TRUE),
			'hpp' => $this->input->get_post('hpp', TRUE),
			'spop' => $this->input->get_post('spop', TRUE),
			'jumlah' => $this->input->get_post('jumlah', TRUE),
			'keterangan' => $this->input->get_post('keterangan', TRUE),
		);

		$result = persediaan_gen_recalc_gagal_preview_persediaan($this, $bulan, $params);
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * AJAX: simpan manual ke tabel persediaan dari baris Gagal Generate atau Recalculate.
	 */
	public function ajax_gen_recalc_gagal_save_persediaan()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Simpan gagal ke persediaan'),
			));
			return;
		}

		if (strtolower($this->input->method()) !== 'post') {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$fields_raw = $this->input->post('fields', FALSE);
		$fields = is_array($fields_raw) ? $fields_raw : json_decode((string) $fields_raw, true);
		if (!is_array($fields)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Data field persediaan tidak valid.'));
			return;
		}

		$meta_raw = $this->input->post('meta', FALSE);
		$meta = is_array($meta_raw) ? $meta_raw : json_decode((string) $meta_raw, true);
		if (!is_array($meta)) {
			$meta = array();
		}

		$result = persediaan_gen_recalc_gagal_save_persediaan_manual($this, $bulan, $fields, $meta);
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * AJAX: sinkronkan snapshot tabel gagal dari browser ke history server.
	 */
	public function ajax_gen_recalc_sync_gagal_snapshot()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Sinkron gagal generate'),
			));
			return;
		}

		if (strtolower($this->input->method()) !== 'post') {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$decode_list = function ($key) {
			$raw = $this->input->post($key, FALSE);
			if (is_array($raw)) {
				return $raw;
			}
			$parsed = json_decode((string) $raw, true);
			return is_array($parsed) ? $parsed : array();
		};

		$gagal = $decode_list('gagal_generate_recalculate');
		$gagal_ins = $decode_list('gagal_insert_persediaan');

		if (empty($gagal) && empty($gagal_ins)) {
			persediaan_ajax_json_output($this, array('ok' => true, 'message' => 'Tidak ada data gagal untuk disinkronkan.'));
			return;
		}

		if (!persediaan_gen_recalc_table_exists($this)) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Tabel history belum tersedia.'));
			return;
		}

		$log = persediaan_gen_recalc_history_get_log($this, $bulan);
		if (!$log) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'History proses untuk bulan ini belum ditemukan.'));
			return;
		}

		$hist_nomor = persediaan_gen_recalc_hist_nomor_init();
		$data = array(
			'gagal_generate_recalculate' => $gagal,
			'gagal_insert_persediaan' => $gagal_ins,
		);
		persediaan_gen_recalc_history_save_gagal_snapshots($this, (int) $log->id, $hist_nomor, $data);

		persediaan_ajax_json_output($this, array(
			'ok' => true,
			'message' => 'Snapshot gagal berhasil disinkronkan.',
			'gagal_count' => count($gagal),
			'gagal_insert_count' => count($gagal_ins),
		));
	}

	/**
	 * AJAX: daftar history generate (semua bulan, atau filter 1 bulan).
	 * Param: scope=all (default) | bulan=YYYY-MM
	 */
	public function ajax_list_history_generate()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('History generate'),
			));
			return;
		}

		$scope = strtolower(trim((string) $this->input->get_post('scope', TRUE)));
		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		// Default: tampilkan SEMUA bulan agar Jan–Agu terlihat sekaligus
		if ($scope === '' || $scope === 'all' || $bulan === '' || strtolower($bulan) === 'all') {
			$bulan_filter = null;
			$scope = 'all';
		} elseif (preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			$bulan_filter = $bulan;
			$scope = 'bulan';
		} else {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM) atau scope=all.'));
			return;
		}

		$list = persediaan_history_generate_list($this, $bulan_filter, 300);
		$tables_ready = persediaan_history_generate_table_exists($this, true);
		$tables_created = $tables_ready;
		$count_by_bulan = persediaan_history_generate_count_by_bulan($this);
		$history_ids = array();

		foreach ($list as $row) {
			$history_ids[] = (int) $row->id;
		}
		$v2_flags = persediaan_history_generate_v2_flags_for_ids($this, $history_ids);
		$items = array();
		foreach ($list as $row) {
			$hid = (int) $row->id;
			$items[] = array(
				'id' => $hid,
				'bulan_target' => $row->bulan_target,
				'bulan_target_label' => persediaan_history_generate_bulan_label($row->bulan_target),
				'tanggal_klik_generate' => $row->tanggal_klik_generate,
				'tanggal_selesai' => $row->tanggal_selesai,
				'reset_deleted_count' => (int) $row->reset_deleted_count,
				'target_kosong_verified' => (int) $row->target_kosong_verified,
				'generate_insert' => (int) $row->generate_insert,
				'generate_update' => (int) $row->generate_update,
				'pembelian_update' => (int) $row->pembelian_update,
				'pembelian_insert' => (int) $row->pembelian_insert,
				'pembelian_gagal' => (int) $row->pembelian_gagal,
				'total_pembelian' => (int) $row->total_pembelian,
				'status' => $row->status,
				'fase_terakhir' => $row->fase_terakhir,
				'nama_user' => isset($row->nama_user) ? $row->nama_user : '',
				'has_v2_snapshot' => !empty($v2_flags[$hid]),
			);
		}

		$bulan_aktif = preg_match('/^\d{4}-\d{2}$/', $bulan) ? $bulan : '';
		persediaan_ajax_json_output($this, array(
			'ok' => true,
			'scope' => $scope,
			'bulan' => $bulan_aktif,
			'bulan_label' => $bulan_aktif !== '' ? persediaan_history_generate_bulan_label($bulan_aktif) : '',
			'count_by_bulan' => $count_by_bulan,
			'bulan_tersedia' => array_keys($count_by_bulan),
			'tables_ready' => $tables_ready,
			'tables_created' => $tables_created,
			'items' => $items,
			'total' => count($items),
			'snapshot_source' => 'database',
			'message' => !$tables_ready
				? 'Tabel history generate belum tersedia di database. Refresh halaman Persediaan — tabel akan dibuat otomatis oleh aplikasi.'
				: (count($items) > 0 ? '' : 'Belum ada history generate. Jalankan Generate & Recalculate per bulan agar tersimpan.'),
		));
	}

	/**
	 * AJAX: muat snapshot history generate by id (rekap + datatable proses).
	 */
	public function ajax_load_history_generate()
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('History generate'),
			));
			return;
		}

		@ini_set('memory_limit', '512M');
		@set_time_limit(300);

		generate_hasil_datatable_ensure_tables($this);

		$id = (int) $this->input->get_post('id', TRUE);
		if ($id < 1) {
			persediaan_ajax_json_output($this, array('ok' => false, 'message' => 'ID history tidak valid.'));
			return;
		}

		$result = persediaan_history_generate_load($this, $id);
		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * Export Excel tabel ringkasan generate (persediaan_bulan_lalu|pembelian_barang|...|penjualan).
	 */
	public function excel_gen_recalc_summary()
	{
		$this->load->helper(array('exportexcel', 'pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			show_error(strip_tags($this->persediaan_restricted_access_message('Export Excel ringkasan generate')), 403);
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			show_error('Format bulan tidak valid (YYYY-MM).', 400);
			return;
		}

		$jenis = trim((string) $this->input->post('jenis', TRUE));
		$allowed = array_keys(persediaan_gen_recalc_summary_jenis_definitions());
		if ($jenis === '' || !in_array($jenis, $allowed, true)) {
			show_error('Jenis export tidak valid.', 400);
			return;
		}

		$namaFile = 'Ringkasan_Generate_' . $bulan . '_' . $jenis . '_' . date('Y-m-d_H-i-s') . '.xlsx';
		excel_prepare_download($namaFile);
		persediaan_gen_recalc_summary_export_excel_output($this, $bulan, $jenis);
		exit();
	}

	/**
	 * Export Excel hasil Generate & Recalculate (per jenis tabel atau semua sheet).
	 * POST: bulan (YYYY-MM), jenis (opsional: persediaan_all|generate_update|...| kosong = semua)
	 */
	public function excel_gen_recalc()
	{
		$this->load->helper(array('exportexcel', 'pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			show_error(strip_tags($this->persediaan_restricted_access_message('Export Excel generate')), 403);
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		}
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			show_error('Format bulan tidak valid (YYYY-MM).', 400);
			return;
		}

		$jenis = trim((string) $this->input->post('jenis', TRUE));
		$allowed = array_keys(persediaan_gen_recalc_jenis_definitions());
		if ($jenis !== '' && !in_array($jenis, $allowed, true)) {
			show_error('Jenis export tidak valid.', 400);
			return;
		}

		$suffix = ($jenis !== '') ? '_' . $jenis : '_Semua';
		$namaFile = 'Generate_Recalculate_' . $bulan . $suffix . '_' . date('Y-m-d_H-i-s') . '.xlsx';
		excel_prepare_download($namaFile);
		$inline_raw = $this->input->post('gen_recalc_data', false);
		persediaan_gen_recalc_export_excel_output(
			$this,
			$bulan,
			$jenis !== '' ? $jenis : null,
			$inline_raw
		);
		exit();
	}

	/**
	 * Export Excel rekonsiliasi transaksi (persediaan + pembelian + penjualan + produksi + pecah satuan).
	 */
	public function excel_rekonsiliasi_transaksi()
	{
		$this->load->helper(array('exportexcel', 'pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			show_error(strip_tags($this->persediaan_restricted_access_message('Export Excel rekonsiliasi transaksi')), 403);
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		}
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			show_error('Format bulan tidak valid (YYYY-MM).', 400);
			return;
		}

		$namaFile = 'Rekonsiliasi_Transaksi_' . $bulan . '_' . date('Y-m-d_H-i-s') . '.xlsx';
		excel_prepare_download($namaFile);
		persediaan_export_rekonsiliasi_transaksi_excel_output($this, $bulan);
		exit();
	}

	/**
	 * Export Excel multi-sheet untuk tab Recalculate (persediaan, pembelian, pembelian jasa, penjualan).
	 */
	public function excel_recalculate()
	{
		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		}
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			show_error('Format bulan tidak valid (YYYY-MM).', 400);
			return;
		}

		$this->load->helper(array('exportexcel', 'persediaan_display', 'pembelian_persediaan'));

		$namaFile = 'Recalculate_Persediaan_' . $bulan . '_' . date('Y-m-d_H-i-s') . '.xlsx';
		excel_prepare_download($namaFile);
		persediaan_export_recalculate_excel_output($this, $bulan);
		exit();
	}

	/**
	 * AJAX: import file CSV manual → tabel database baru (tab Compare Data Manual — Online).
	 */
	public function ajax_compare_import_csv()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '512M');
		$this->load->helper('pembelian_persediaan');

		if (!$this->persediaan_user_can_compare()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Import CSV compare')),
			));
			return;
		}

		if (empty($_FILES['csv_file']) || !is_uploaded_file($_FILES['csv_file']['tmp_name'])) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih file CSV terlebih dahulu.',
			));
			return;
		}

		$original_name = trim((string) $_FILES['csv_file']['name']);
		$ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
		if (!in_array($ext, array('csv', 'xlsx'), true)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'File harus berformat .csv atau .xlsx',
			));
			return;
		}

		$bulan = $this->_compare_tabel_bulan_from_post();
		$temp_csv = '';
		$import_path = $_FILES['csv_file']['tmp_name'];
		if ($ext === 'xlsx') {
			$converted = persediaan_compare_convert_xlsx_to_csv($_FILES['csv_file']['tmp_name'], $original_name);
			if (empty($converted['ok'])) {
				persediaan_ajax_json_output($this, $converted);
				return;
			}
			$temp_csv = $converted['filepath'];
			$import_path = $temp_csv;
		}

		$result = persediaan_compare_import_csv_to_db($this, $import_path, $original_name, $bulan);
		if ($temp_csv !== '' && is_file($temp_csv)) {
			@unlink($temp_csv);
		}

		persediaan_ajax_json_output($this, $result);
	}

	/**
	 * AJAX: preview data tabel hasil import CSV (tab Compare Data Manual — Online).
	 */
	public function ajax_compare_tabel_preview()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '512M');
		$this->load->helper('pembelian_persediaan');

		if (!$this->persediaan_user_can_compare()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Preview tabel compare')),
			));
			return;
		}

		$table = trim((string) $this->input->post('tabel', TRUE));
		if ($table === '') {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Nama tabel belum dipilih.',
			));
			return;
		}

		$limit = (int) $this->input->post('limit', TRUE);
		persediaan_ajax_json_output($this, persediaan_compare_preview_table_data($this, $table, $limit));
	}

	/**
	 * AJAX: insert data tabel hasil import CSV compare ke tabel persediaan.
	 */
	public function ajax_compare_insert_to_persediaan()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '512M');
		$this->load->helper('pembelian_persediaan');

		if (!$this->persediaan_user_can_compare()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Insert compare ke persediaan')),
			));
			return;
		}

		$table = trim((string) $this->input->post('tabel', TRUE));
		if ($table === '') {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Nama tabel belum dipilih.',
			));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = $this->_compare_tabel_bulan_from_post();
		}

		persediaan_ajax_json_output($this, persediaan_compare_insert_table_to_persediaan($this, $table, $bulan));
	}

	/**
	 * AJAX: insert satu baris dari tabel manual hasil compare ke persediaan.
	 */
	public function ajax_compare_insert_row_to_persediaan()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '512M');
		$this->load->helper('pembelian_persediaan');

		if (!$this->persediaan_user_can_compare()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Insert baris compare ke persediaan')),
			));
			return;
		}

		$table = trim((string) $this->input->post('tabel', TRUE));
		$bulan = trim((string) $this->input->post('bulan', TRUE));
		$row_token = trim((string) $this->input->post('row_token', TRUE));

		if ($table === '' || !persediaan_compare_is_valid_table_name($table)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Nama tabel manual tidak valid.',
			));
			return;
		}
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih bulan dan tahun yang valid.',
			));
			return;
		}
		if (!preg_match('/^[a-f0-9]{64}$/', $row_token)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Identitas baris manual tidak valid.',
			));
			return;
		}
		if (!in_array($table, persediaan_compare_list_db_tables($this), true)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Tabel manual tidak ditemukan.',
			));
			return;
		}

		persediaan_ajax_json_output(
			$this,
			persediaan_compare_insert_table_to_persediaan($this, $table, $bulan, $row_token)
		);
	}

	/**
	 * AJAX: insert satu baris pembelian manual yang belum ada di persediaan.
	 */
	public function ajax_compare_insert_pembelian_to_persediaan()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '512M');
		$this->load->helper('pembelian_persediaan');

		if (!$this->persediaan_user_can_compare()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Insert pembelian compare ke persediaan')),
			));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		$row_token = trim((string) $this->input->post('row_token', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih bulan dan tahun yang valid.',
			));
			return;
		}
		if (!preg_match('/^[a-f0-9]{64}$/', $row_token)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Identitas baris pembelian tidak valid.',
			));
			return;
		}

		persediaan_ajax_json_output(
			$this,
			persediaan_compare_insert_pembelian_to_persediaan($this, $bulan, $row_token)
		);
	}

	/**
	 * AJAX: cek struktur tabel untuk tombol insert ke persediaan (combobox DB tab Compare).
	 */
	public function ajax_compare_check_insert_persediaan_eligible()
	{
		$this->load->helper('pembelian_persediaan');

		if (!$this->persediaan_user_can_compare()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Compare')),
			));
			return;
		}

		$table = trim((string) $this->input->post('tabel', TRUE));
		if ($table === '') {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'eligible' => false,
				'message' => 'Nama tabel belum dipilih.',
			));
			return;
		}

		persediaan_ajax_json_output($this, persediaan_compare_table_eligible_insert_persediaan_fields($this, $table));
	}

	/**
	 * AJAX: daftar semua tabel database untuk Compare Tabel.
	 */
	public function ajax_compare_tabel_list()
	{
		$this->load->helper('pembelian_persediaan');

		if (!$this->persediaan_user_can_compare()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Compare')),
			));
			return;
		}

		persediaan_ajax_json_output($this, array(
			'ok' => true,
			'tables' => persediaan_compare_list_db_tables($this),
		));
	}

	/**
	 * AJAX: bandingkan persediaan bulan terpilih vs tabel manual.
	 */
	public function ajax_compare_tabel_run()
	{
		$this->load->helper('pembelian_persediaan');

		if (!$this->persediaan_user_can_compare()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Compare')),
			));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = $this->_compare_tabel_bulan_from_post();
		}
		$table = trim((string) $this->input->post('tabel', TRUE));

		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih bulan dan tahun yang valid.',
			));
			return;
		}

		if ($table === '') {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih tabel yang akan dibandingkan.',
			));
			return;
		}

		$tables = persediaan_compare_list_db_tables($this);
		if (!in_array($table, $tables, true)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Tabel tidak valid atau tidak ditemukan.',
			));
			return;
		}

		$history_table_ready = persediaan_compare_history_ensure_table($this);
		$sales_table_ready = persediaan_compare_penjualan_ensure_table($this);
		$result = persediaan_compare_run($this, $bulan, $table);
		if (!empty($result['ok'])) {
			$history = $history_table_ready
				? persediaan_compare_history_save($this, $result)
				: array('ok' => false, 'message' => 'Tabel history compare tidak dapat dibuat atau diakses.');
			$result['history_saved'] = !empty($history['ok']);
			$result['history_id'] = !empty($history['id']) ? (int) $history['id'] : 0;
			if (empty($history['ok'])) {
				$result['history_message'] = isset($history['message'])
					? $history['message']
					: 'History compare gagal disimpan.';
			}

			if ($this->input->post('defer_sales', TRUE) === '1' && !empty($history['id']) && $sales_table_ready) {
				$result['sales_pending'] = true;
			} else {
				$sales = $sales_table_ready
					? persediaan_compare_penjualan_save(
						$this,
						$result,
						!empty($history['id']) ? $history['id'] : null
					)
					: array('ok' => false, 'message' => 'Tabel compare_penjualan tidak dapat dibuat atau diakses.');
				$result['sales_saved'] = !empty($sales['ok']);
				$result['sales_saved_rows'] = isset($sales['saved_rows']) ? (int) $sales['saved_rows'] : 0;
				if (empty($sales['ok'])) {
					$result['sales_message'] = isset($sales['message'])
						? $sales['message']
						: 'Data compare penjualan gagal disimpan.';
				}
			}
		}

		persediaan_ajax_json_output($this, $result);
	}

	public function ajax_compare_penjualan_save()
	{
		$this->load->helper('pembelian_persediaan');
		if (!$this->persediaan_user_can_compare()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Compare Penjualan')),
			));
			return;
		}

		$history_id = (int) $this->input->post('history_id', TRUE);
		$history = persediaan_compare_history_load_by_id($this, $history_id);
		if (empty($history['ok']) || empty($history['found'])) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => isset($history['message']) ? $history['message'] : 'History persediaan tidak ditemukan untuk compare penjualan.',
			));
			return;
		}
		if (!persediaan_compare_penjualan_ensure_table($this)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Tabel compare_penjualan tidak dapat dibuat atau diakses.',
			));
			return;
		}

		$sales = persediaan_compare_penjualan_save($this, $history, $history_id);
		persediaan_ajax_json_output($this, array(
			'ok' => !empty($sales['ok']),
			'saved_rows' => isset($sales['saved_rows']) ? (int) $sales['saved_rows'] : 0,
			'message' => isset($sales['message']) ? $sales['message'] : '',
		));
	}

	/**
	 * AJAX: baca hasil compare terakhir yang sudah tersimpan untuk bulan terpilih.
	 */
	public function ajax_compare_history_load()
	{
		$this->load->helper('pembelian_persediaan');

		if (!$this->persediaan_user_can_view_compare_results()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Cek Data')),
			));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih bulan dan tahun yang valid.',
			));
			return;
		}

		persediaan_ajax_json_output($this, persediaan_compare_history_load($this, $bulan));
	}

	/**
	 * AJAX: baca snapshot Generate yang dipilih, atau yang terakhir, untuk bulan terpilih.
	 */
	private function _cek_data_pembelian_history_compare($bulan, array $history_rows)
	{
		$unavailable = array(
			'available' => false,
			'message' => 'Data pembelian sumber tidak dapat dibandingkan.',
			'difference_count' => 0,
			'differences' => array(),
		);
		$ts_bulan = strtotime($bulan . '-01');
		if ($ts_bulan === false || !$this->db->table_exists('tbl_pembelian')) {
			$unavailable['message'] = 'Tabel tbl_pembelian tidak tersedia untuk dibandingkan.';
			return $unavailable;
		}

		$tgl_awal = date('Y-m-01 00:00:00', $ts_bulan);
		$tgl_akhir = date('Y-m-t 23:59:59', $ts_bulan);
		$query = $this->db->query(
			"SELECT `id`, `tgl_po`, `spop`, `supplier_nama`, `uraian`, `jumlah`, `satuan`, `harga_satuan`
			FROM `tbl_pembelian`
			WHERE `tgl_po` BETWEEN ? AND ?
			ORDER BY `tgl_po`, `spop`, `id`",
			array($tgl_awal, $tgl_akhir)
		);
		if ($query === false) {
			$error = $this->db->error();
			$unavailable['message'] = 'Gagal membaca data tbl_pembelian: '
				. (!empty($error['message']) ? $error['message'] : 'query gagal.');
			log_message('error', 'Cek Data Generate gagal membaca tbl_pembelian bulan ' . $bulan . ': ' . $unavailable['message']);
			return $unavailable;
		}

		$source_rows = $query->result_array();
		$history_by_id = array();
		$source_by_id = array();
		$history_qty = 0.0;
		$history_amount = 0.0;
		$source_qty = 0.0;
		$source_amount = 0.0;
		$differences = array();
		$get_value = function ($row, $key, $default = '') {
			if (is_array($row) && array_key_exists($key, $row)) {
				return $row[$key];
			}
			if (is_object($row) && isset($row->$key)) {
				return $row->$key;
			}
			return $default;
		};
		$number = function ($value) {
			return persediaan_parse_angka($value);
		};
		$add_difference = function ($status, $history, $source, $field_names) use ($get_value, $number) {
			$history_qty = $get_value($history, 'jumlah', '');
			$source_qty = $get_value($source, 'jumlah', '');
			$history_price = $get_value($history, 'harga_satuan', '');
			$source_price = $get_value($source, 'harga_satuan', '');
			$history_total = $get_value($history, 'harga_total', '');
			$source_total = $source === null
				? ''
				: $number($source_qty) * $number($source_price);
			$history_id = (int) $get_value($history, 'id', 0);
			if ($history_id < 1) {
				$history_id = $get_value($history, 'id_pembelian', '');
			}
			$source_id = $get_value($source, 'id', '');

			return array(
				'status' => $status,
				'id' => $history_id !== '' ? $history_id : $source_id,
				'field_diff' => implode(', ', $field_names),
				'tgl_po_history' => $get_value($history, 'tgl_po', ''),
				'tgl_po_pembelian' => $get_value($source, 'tgl_po', ''),
				'spop_history' => $get_value($history, 'spop', ''),
				'spop_pembelian' => $get_value($source, 'spop', ''),
				'supplier_history' => $get_value($history, 'supplier_nama', ''),
				'supplier_pembelian' => $get_value($source, 'supplier_nama', ''),
				'uraian_history' => $get_value($history, 'uraian', ''),
				'uraian_pembelian' => $get_value($source, 'uraian', ''),
				'jumlah_history' => $history_qty,
				'jumlah_pembelian' => $source_qty,
				'satuan_history' => $get_value($history, 'satuan', ''),
				'satuan_pembelian' => $get_value($source, 'satuan', ''),
				'harga_satuan_history' => $history_price,
				'harga_satuan_pembelian' => $source_price,
				'harga_total_history' => $history_total,
				'harga_total_pembelian' => $source_total,
			);
		};

		foreach ($history_rows as $row) {
			$id = (int) $get_value($row, 'id', 0);
			if ($id < 1) {
				$id = (int) $get_value($row, 'id_pembelian', 0);
			}
			$history_qty += $number($get_value($row, 'jumlah', 0));
			$history_amount += $number($get_value($row, 'harga_total', 0));
			if ($id < 1) {
				$differences[] = $add_difference('ID tidak tersedia di history', $row, null, array('ID'));
				continue;
			}
			$history_by_id[$id] = $row;
		}

		foreach ($source_rows as $row) {
			$id = (int) $get_value($row, 'id', 0);
			$source_by_id[$id] = $row;
			$qty = $number($get_value($row, 'jumlah', 0));
			$price = $number($get_value($row, 'harga_satuan', 0));
			$source_qty += $qty;
			$source_amount += $qty * $price;
		}

		$labels = array(
			'tgl_po' => 'Tanggal',
			'spop' => 'SPOP',
			'supplier_nama' => 'Supplier',
			'uraian' => 'Uraian',
			'jumlah' => 'Jumlah',
			'satuan' => 'Satuan',
			'harga_satuan' => 'Harga satuan',
			'harga_total' => 'Harga total',
		);
		foreach ($history_by_id as $id => $history) {
			if (!isset($source_by_id[$id])) {
				$differences[] = $add_difference('Hanya di history Generate', $history, null, array('Record'));
				continue;
			}
			$source = $source_by_id[$id];
			$field_differences = array();
			foreach ($labels as $field => $label) {
				$history_value = $get_value($history, $field, '');
				if ($field === 'harga_total') {
					$history_value = $number($history_value);
					$source_value = $number($get_value($source, 'jumlah', 0))
						* $number($get_value($source, 'harga_satuan', 0));
					$is_different = round($history_value, 2) !== round($source_value, 2);
				} elseif (in_array($field, array('jumlah', 'harga_satuan'), true)) {
					$source_value = $number($get_value($source, $field, 0));
					$is_different = abs($number($history_value) - $source_value) > 0.00000001;
				} else {
					$source_value = trim((string) $get_value($source, $field, ''));
					$is_different = trim((string) $history_value) !== $source_value;
				}
				if ($is_different) {
					$field_differences[] = $label;
				}
			}
			if (!empty($field_differences)) {
				$differences[] = $add_difference('Nilai record berbeda', $history, $source, $field_differences);
			}
		}

		foreach ($source_by_id as $id => $source) {
			if (!isset($history_by_id[$id])) {
				$differences[] = $add_difference('Hanya di tbl_pembelian', null, $source, array('Record'));
			}
		}

		return array(
			'available' => true,
			'message' => '',
			'history_count' => count($history_rows),
			'source_count' => count($source_rows),
			'history_qty' => $history_qty,
			'source_qty' => $source_qty,
			'history_amount' => $history_amount,
			'source_amount' => $source_amount,
			'difference_count' => count($differences),
			'differences' => $differences,
		);
	}

	public function ajax_cek_data_generate_load()
	{
		// Read-only snapshot access is shared with authenticated users of the Penjualan page.
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih bulan dan tahun yang valid.',
			));
			return;
		}

		@ini_set('memory_limit', '512M');
		if (!persediaan_history_generate_ensure_tables($this)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Tabel riwayat Generate tidak tersedia. Periksa konfigurasi database dan log aplikasi.',
			));
			return;
		}

		$history = persediaan_history_generate_list($this, $bulan, 500);
		$history_options = array();
		$selected_history = null;
		$requested_history_id = (int) $this->input->post('history_id', TRUE);
		$urutan = 0;
		foreach ($history as $row) {
			if (strtolower(trim((string) $row->status)) !== 'selesai') {
				continue;
			}

			$urutan++;
			$option = array(
				'id' => (int) $row->id,
				'urutan' => $urutan,
				'tanggal_generate' => $row->tanggal_klik_generate,
				'tanggal_selesai' => $row->tanggal_selesai,
				'nama_user' => isset($row->nama_user) ? $row->nama_user : '',
			);
			$history_options[] = $option;
			if ($requested_history_id > 0 && (int) $row->id === $requested_history_id) {
				$selected_history = $row;
			}
			if ($requested_history_id < 1 && $selected_history === null) {
				$selected_history = $row;
			}
		}

		$table_labels = array(
			'summary' => persediaan_history_generate_rekap_jenis_definitions(),
			'process' => array(),
			'verify' => array(),
		);
		foreach (persediaan_gen_recalc_jenis_definitions() as $key => $definition) {
			$table_labels['process'][$key] = isset($definition['sheet']) ? $definition['sheet'] : $key;
		}
		foreach (generate_hasil_datatable_definitions() as $key => $definition) {
			$table_labels['verify'][$key] = isset($definition['label']) ? $definition['label'] : $key;
		}

		if ($requested_history_id > 0 && $selected_history === null) {
			persediaan_ajax_json_output($this, array(
				'ok' => true,
				'found' => false,
				'bulan' => $bulan,
				'history_options' => $history_options,
				'message' => 'Riwayat Generate yang dipilih tidak ditemukan untuk bulan ' . $bulan . '.',
			));
			return;
		}

		if ($selected_history) {
			$result = persediaan_history_generate_load($this, (int) $selected_history->id, true);
			$result['found'] = !empty($result['ok']);
			$result['history_options'] = $history_options;
			$result['selected_history_id'] = (int) $selected_history->id;
			$result['selected_history_order'] = 0;
			foreach ($history_options as $option) {
				if ((int) $option['id'] === (int) $selected_history->id) {
					$result['selected_history_order'] = (int) $option['urutan'];
					break;
				}
			}
			$rekap_data = array();
			$summary_tables = isset($result['summary_tables']) && is_array($result['summary_tables'])
				? $result['summary_tables']
				: array();
			$meta_rows = isset($summary_tables['generate_rekap_meta']) ? $summary_tables['generate_rekap_meta'] : array();
			if (!empty($meta_rows[0]) && is_array($meta_rows[0])) {
				foreach ($summary_tables as $history_key => $table_rows) {
					if (strpos((string) $history_key, 'generate_rekap_') !== 0
						|| substr((string) $history_key, -5) !== '_rows'
						|| !is_array($table_rows)) {
						continue;
					}
					$table_key = substr((string) $history_key, strlen('generate_rekap_'));
					$rekap_data[$table_key] = $table_rows;
				}
				$rekap_data = array_merge($meta_rows[0], $rekap_data);
				$rekap_data['pembelian_compare'] = $this->_cek_data_pembelian_history_compare(
					$bulan,
					isset($rekap_data['pembelian_rows']) && is_array($rekap_data['pembelian_rows'])
						? $rekap_data['pembelian_rows']
						: array()
				);
				$result = array(
					'ok' => true,
					'found' => true,
					'bulan' => $bulan,
					'history_id' => (int) $selected_history->id,
					'selected_history_id' => (int) $selected_history->id,
					'selected_history_order' => $result['selected_history_order'],
					'history_options' => $history_options,
					'snapshot_source' => 'generate_rekap_history',
					'header' => $result['header'],
					'rekap_data' => $rekap_data,
					'message' => 'Snapshot Generate Persediaan dimuat dari history Generate.',
				);
				persediaan_ajax_json_output($this, $result);
				return;
			}
			$result['table_labels'] = $table_labels;
			persediaan_ajax_json_output($this, $result);
			return;
		}

		persediaan_ajax_json_output($this, array(
			'ok' => true,
			'found' => false,
			'bulan' => $bulan,
			'history_options' => $history_options,
			'message' => 'Belum ada snapshot Generate untuk bulan ' . $bulan
				. '.',
		));
	}

	public function ajax_compare_sales_unit_options()
	{
		$this->load->helper('pembelian_persediaan');
		if (!$this->persediaan_user_can_view_compare_results()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Rekap Compare Penjualan per Unit')),
			));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		$consumer = trim((string) $this->input->post('konsumen_nama', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih bulan dan tahun yang valid.',
			));
			return;
		}
		persediaan_ajax_json_output($this, persediaan_compare_sales_unit_options($this, $bulan, $consumer));
	}

	public function ajax_compare_sales_unit_load()
	{
		$this->load->helper('pembelian_persediaan');
		if (!$this->persediaan_user_can_view_compare_results()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => strip_tags($this->persediaan_restricted_access_message('Rekap Compare Penjualan per Unit')),
			));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		$uuid = trim((string) $this->input->post('uuid_unit', TRUE));
		$consumer = trim((string) $this->input->post('konsumen_nama', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih bulan dan tahun yang valid.',
			));
			return;
		}

		persediaan_ajax_json_output($this, persediaan_compare_sales_unit_load($this, $bulan, $uuid, $consumer));
	}

	public function excel_compare_sales_unit()
	{
		$this->load->helper(array('exportexcel', 'pembelian_persediaan', 'persediaan_display'));
		if (!$this->persediaan_user_can_view_compare_results()) {
			show_error(strip_tags($this->persediaan_restricted_access_message('Export Excel Compare Penjualan per Unit')), 403);
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		$uuid = trim((string) $this->input->post('uuid_unit', TRUE));
		$consumer = trim((string) $this->input->post('konsumen_nama', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			show_error('Pilih bulan dan tahun yang valid.', 400);
			return;
		}

		$result = persediaan_compare_sales_unit_load($this, $bulan, $uuid, $consumer);
		if (empty($result['ok'])) {
			show_error(isset($result['message']) ? $result['message'] : 'Data compare penjualan gagal dibaca.', 500);
			return;
		}
		if (empty($result['found'])) {
			show_error('Belum ada hasil compare tersimpan untuk bulan ' . $bulan . '.', 404);
			return;
		}
		if (empty($result['rows'])) {
			show_error('Tidak ada data penjualan untuk diekspor pada pilihan ini.', 404);
			return;
		}

		$safe_unit = preg_replace('/[^A-Za-z0-9_-]/', '_', $result['unit']['nama']);
		$safe_consumer = $consumer !== '' ? '_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $consumer) : '';
		$filename = 'Cek_Data_Penjualan_' . $bulan . '_' . $safe_unit . $safe_consumer . '_' . date('Y-m-d_H-i-s') . '.xls';
		excel_prepare_download($filename);
		persediaan_compare_sales_unit_export_excel_output($this, $result);
		exit();
	}

	/**
	 * Export Excel dari snapshot compare terakhir yang tersimpan.
	 */
	public function excel_compare_history()
	{
		$this->load->helper(array('exportexcel', 'pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_view_compare_results()) {
			show_error(strip_tags($this->persediaan_restricted_access_message('Export Excel Cek Data')), 403);
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
			show_error('Format bulan tidak valid (YYYY-MM).', 400);
			return;
		}

		$history = persediaan_compare_history_load($this, $bulan);
		if (empty($history['ok'])) {
			show_error(isset($history['message']) ? $history['message'] : 'History compare tidak dapat dibaca.', 500);
			return;
		}
		if (empty($history['found'])) {
			show_error('Belum ada hasil compare tersimpan untuk bulan ' . $bulan . '.', 404);
			return;
		}

		$table = $history['table'];
		$safe_table = preg_replace('/[^A-Za-z0-9_-]/', '_', $table);
		$namaFile = 'Cek_Data_Compare_' . $bulan . '_vs_' . $safe_table . '_' . date('Y-m-d_H-i-s') . '.xls';
		excel_prepare_download($namaFile);
		persediaan_compare_export_excel_output($this, $bulan, $table, 'detail', $history);
		exit();
	}

	/**
	 * Export Excel hasil compare persediaan vs tabel manual.
	 */
	public function excel_compare_tabel()
	{
		$this->load->helper(array('exportexcel', 'pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_compare()) {
			show_error(strip_tags($this->persediaan_restricted_access_message('Export Excel compare')), 403);
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = $this->_compare_tabel_bulan_from_post();
		}
		$table = trim((string) $this->input->post('tabel', TRUE));

		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			show_error('Format bulan tidak valid (YYYY-MM).', 400);
			return;
		}
		if ($table === '' || !persediaan_compare_is_valid_table_name($table)) {
			show_error('Tabel tidak valid.', 400);
			return;
		}

		$tables = persediaan_compare_list_db_tables($this);
		if (!in_array($table, $tables, true)) {
			show_error('Tabel tidak ditemukan.', 404);
			return;
		}

		$jenis = trim((string) $this->input->post('jenis', TRUE));
		$allowed = array_keys(persediaan_compare_jenis_definitions());
		if ($jenis === '' || !in_array($jenis, $allowed, true)) {
			show_error('Jenis export compare tidak valid.', 400);
			return;
		}

		$defs = persediaan_compare_jenis_definitions();
		$suffix = isset($defs[$jenis]['file_suffix']) ? $defs[$jenis]['file_suffix'] : $jenis;
		$namaFile = 'Compare_' . $suffix . '_' . $bulan . '_vs_' . $table . '_' . date('Y-m-d_H-i-s') . '.xlsx';
		excel_prepare_download($namaFile);
		persediaan_compare_export_excel_output($this, $bulan, $table, $jenis);
		exit();
	}

	/**
	 * Export Excel ALL — manual + persediaan + pembelian + penjualan + produksi + pecah satuan (tab Compare).
	 */
	public function excel_compare_tabel_all()
	{
		@set_time_limit(600);
		@ini_set('memory_limit', '512M');

		$this->load->helper(array('exportexcel', 'pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_compare()) {
			show_error(strip_tags($this->persediaan_restricted_access_message('Export Excel ALL compare')), 403);
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = $this->_compare_tabel_bulan_from_post();
		}
		$table = trim((string) $this->input->post('tabel', TRUE));

		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			show_error('Format bulan tidak valid (YYYY-MM).', 400);
			return;
		}
		if ($table === '' || !persediaan_compare_is_valid_table_name($table)) {
			show_error('Tabel tidak valid.', 400);
			return;
		}

		$tables = persediaan_compare_list_db_tables($this);
		if (!in_array($table, $tables, true)) {
			show_error('Tabel tidak ditemukan.', 404);
			return;
		}

		$namaFile = 'Compare_Excel_ALL_' . $bulan . '_vs_' . $table . '_' . date('Y-m-d_H-i-s') . '.xlsx';
		excel_prepare_download($namaFile);
		persediaan_compare_export_excel_all_output($this, $bulan, $table);
		exit();
	}

	private function _compare_tabel_bulan_from_post()
	{
		$bulan_num = (int) $this->input->post('bulan_num', TRUE);
		$tahun = (int) $this->input->post('tahun', TRUE);
		if ($bulan_num >= 1 && $bulan_num <= 12 && $tahun >= 2000) {
			return $tahun . '-' . str_pad((string) $bulan_num, 2, '0', STR_PAD_LEFT);
		}
		return '';
	}

	public function recalculate_data_persediaan($bulan = '')
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '1024M');
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		$bulan = trim((string) $bulan);
		if ($bulan === '') {
			$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		}
		if ($bulan === '' && $this->input->post('bulan_persediaan')) {
			$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		}

		if ($this->input->get('ajax') === '1') {
			header('Content-Type: application/json; charset=UTF-8');
			if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
				echo json_encode(array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
				return;
			}
			$offset = max(0, (int) $this->input->get('offset'));
			$limit = (int) $this->input->get('limit');
			if ($limit < 1 || $limit > 100) {
				$limit = 50;
			}
			echo json_encode(persediaan_recalculate_penjualan_batch($this, $bulan, $offset, $limit));
			return;
		}

		if (preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			$ctx = persediaan_recalculate_penjualan_context($this, $bulan);
			if (!$ctx['ok']) {
				header('Content-Type: text/html; charset=UTF-8');
				echo '<!doctype html><html><head><meta charset="utf-8"><title>Recalculate Persediaan</title></head><body>';
				echo '<p style="color:red;">' . htmlspecialchars($ctx['message']) . '</p>';
				echo '<p><a href="' . site_url('Persediaan/recalculate_data_persediaan') . '">Kembali</a></p>';
				echo '</body></html>';
				return;
			}

			$this->session->unset_userdata('recalc_penj_reset_' . $bulan);
			$this->session->unset_userdata('recalc_penj_stats_' . $bulan);

			$data_view = array(
				'bulan' => $ctx['bulan'],
				'bulan_label' => $ctx['bulan_label'],
				'tanggal_beli' => $ctx['tanggal_beli'],
				'tgl_awal' => $ctx['tgl_awal'],
				'tgl_akhir' => $ctx['tgl_akhir'],
				'total_persediaan' => $ctx['total_persediaan'],
				'total_penjualan' => $ctx['total_penjualan'],
				'ajax_url' => site_url('Persediaan/recalculate_data_persediaan/' . $ctx['bulan']),
			);
			$this->load->view('anekadharma/persediaan/recalculate_persediaan_penjualan_process', $data_view);
			return;
		}

		$bulan_default = date('Y-m');
		if ($this->input->post('bulan_persediaan')) {
			$bulan_default = trim((string) $this->input->post('bulan_persediaan', TRUE));
		}

		header('Content-Type: text/html; charset=UTF-8');
		echo '<!doctype html><html><head><meta charset="utf-8"><title>Recalculate Penjualan → Persediaan</title>';
		echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"></head><body class="p-4">';
		echo '<div class="container" style="max-width:720px;">';
		echo '<h3>Recalculate Data Persediaan dari Penjualan</h3>';
		echo '<p>Membaca <strong>tbl_penjualan</strong> bulan terpilih, lalu mengisi ulang kolom <strong>penjualan</strong> '
			. 'dan kolom <strong>unit</strong> (sekret, cetak, medis, …) di tabel <strong>persediaan</strong>.</p>';
		echo '<ul class="small text-muted">';
		echo '<li>Cocokkan barang: <code>id_persediaan_barang</code> → <code>uuid_persediaan</code> → <code>uuid_barang</code> → nama+satuan+hpp</li>';
		echo '<li>Harus cocok <strong>satuan</strong> dan <strong>harga_satuan</strong> (penjualan) = <strong>hpp</strong> (persediaan)</li>';
		echo '<li>Unit penjualan (<code>uuid_unit</code>) → kolom unit persediaan via <code>sys_unit</code></li>';
		echo '<li>Semua kolom penjualan/unit bulan tersebut di-reset ke 0 dulu, lalu dihitung ulang</li>';
		echo '</ul>';
		echo '<form method="post" action="' . site_url('Persediaan/recalculate_data_persediaan') . '">';
		echo '<div class="form-group"><label>Bulan / Tahun</label>';
		echo '<input type="month" name="bulan_persediaan" class="form-control" style="max-width:220px;" value="' . htmlspecialchars($bulan_default) . '" required></div>';
		echo '<button type="submit" class="btn btn-primary">Mulai Recalculate</button> ';
		echo '<a href="' . site_url('persediaan') . '" class="btn btn-secondary">Kembali</a>';
		echo '</form></div></body></html>';
	}

	/**
	 * Generate data persediaan bulan baru dari salinan bulan sebelumnya.
	 * Contoh: GENERATE_PERSEDIAN_BULAN/2026-01 => copy dari tanggal_beli 2025-12-01 ke 2026-01-01
	 * Salin dari bulan sumber: uuid_barang, namabarang, satuan, hpp.
	 * Baru: uuid_persediaan, id (auto increment), tanggal_beli = tgl 1 bulan target.
	 * sa = total_10 (nilai field total_10 bulan sumber); total_10 = sa (sama saat generate).
	 * beli, penjualan, distribusi unit = 0 — diisi/ dihitung ulang di Recalculate (pembelian & penjualan).
	 * Field lain (gudang, spop, kode, dll.) = 0/kosong, tidak disalin dari bulan sumber.
	 * Satu record sumber = satu INSERT ke bulan target.
	 * Tampilan: SweetAlert animasi 5 record terakhir, lalu tabel lengkap di halaman.
	 * AJAX batch: ?ajax=1&offset=0&limit=25
	 */
	public function GENERATE_PERSEDIAN_BULAN($bulan_target = '')
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '1024M');

		if (!$this->persediaan_user_can_generate()) {
			header('Content-Type: text/html; charset=UTF-8');
			echo '<!doctype html><html><head><meta charset="utf-8"><title>Akses ditolak</title></head><body>';
			echo '<p style="color:red;">' . htmlspecialchars(strip_tags($this->persediaan_restricted_access_message('Generate persediaan'))) . '</p>';
			echo '<p><a href="' . site_url('persediaan') . '">Kembali ke Data Persediaan</a></p>';
			echo '</body></html>';
			return;
		}

		$bulan_target = trim((string) $bulan_target);
		$ctx = $this->get_generate_persediaan_context($bulan_target);

		if ($this->input->get('ajax') === '1') {
			header('Content-Type: application/json; charset=UTF-8');
			if (!$ctx['ok']) {
				echo json_encode(array('ok' => false, 'message' => $ctx['message']));
				return;
			}
			$offset = max(0, (int) $this->input->get('offset'));
			$limit = (int) $this->input->get('limit');
			if ($limit < 1 || $limit > 100) {
				$limit = 25;
			}
			try {
				$result = $this->generate_persediaan_bulan_batch($ctx, $offset, $limit);
				echo json_encode($result);
			} catch (Exception $e) {
				echo json_encode(array(
					'ok' => false,
					'message' => 'Generate gagal: ' . $e->getMessage(),
				));
			}
			return;
		}

		if (!$ctx['ok']) {
			header('Content-Type: text/html; charset=UTF-8');
			echo '<!doctype html><html><head><meta charset="utf-8"><title>Generate Persediaan Bulan</title></head><body>';
			echo '<p style="color:red;">' . htmlspecialchars($ctx['message']) . '</p>';
			echo '<p>Contoh: <a href="' . site_url('Persediaan/GENERATE_PERSEDIAN_BULAN/2026-01') . '">'
				. site_url('Persediaan/GENERATE_PERSEDIAN_BULAN/2026-01') . '</a></p>';
			echo '</body></html>';
			return;
		}

		// Setiap buka halaman generate = proses baru (reset target + salin ulang dari awal)
		$this->session->unset_userdata('gen_pers_' . $ctx['bulan_target']);
		$this->session->unset_userdata('gen_pers_dedup_' . $ctx['bulan_target']);
		$this->session->unset_userdata('gen_pers_reset_' . $ctx['bulan_target']);
		$this->session->unset_userdata('gen_pers_fixuuid_' . $ctx['bulan_target']);

		$data_view = array(
			'bulan_target' => $ctx['bulan_target'],
			'tanggal_beli_target' => $ctx['tanggal_beli_target'],
			'tanggal_beli_sumber' => $ctx['tanggal_beli_sumber'],
			'total_sumber' => $ctx['total_sumber'],
			'ajax_url' => site_url('Persediaan/GENERATE_PERSEDIAN_BULAN/' . $ctx['bulan_target']),
		);
		$this->load->view('anekadharma/persediaan/generate_persediaan_bulan_process', $data_view);
	}

	private function get_generate_persediaan_context($bulan_target)
	{
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan_target)) {
			return array('ok' => false, 'message' => 'Format bulan tidak valid. Gunakan YYYY-MM (contoh: 2026-01).');
		}

		$ts_target = strtotime($bulan_target . '-01');
		if ($ts_target === false) {
			return array('ok' => false, 'message' => 'Bulan target tidak valid.');
		}

		$tanggal_beli_target = date('Y-m-01', $ts_target);
		$tanggal_beli_sumber = date('Y-m-01', strtotime('-1 month', $ts_target));
		$tanggal_tampilan_target = date('d/m/Y', $ts_target);

		$total_sumber_all = $this->persediaan_count_barang_by_tanggal_beli($tanggal_beli_sumber);
		$total_sumber = $this->persediaan_count_sumber_layak_generate($tanggal_beli_sumber);
		$total_target = $this->persediaan_count_by_tanggal_beli($tanggal_beli_target);

		if ($total_sumber_all === 0) {
			return array(
				'ok' => false,
				'message' => 'Tidak ada data barang sumber untuk tanggal_beli = ' . $tanggal_beli_sumber,
			);
		}

		return array(
			'ok' => true,
			'bulan_target' => $bulan_target,
			'tanggal_beli_target' => $tanggal_beli_target,
			'tanggal_beli_sumber' => $tanggal_beli_sumber,
			'tanggal_tampilan_target' => $tanggal_tampilan_target,
			'tgl_po_awal' => $tanggal_beli_target,
			'tgl_po_akhir' => date('Y-m-t', $ts_target),
			'total_sumber' => $total_sumber,
			'total_sumber_all' => $total_sumber_all,
			'total_target' => $total_target,
		);
	}

	private function generate_persediaan_bulan_batch($ctx, $offset, $limit)
	{
		if (!$this->persediaan_user_can_generate()) {
			return array('ok' => false, 'message' => strip_tags($this->persediaan_restricted_access_message('Generate persediaan')));
		}

		$total_sumber = $ctx['total_sumber'];
		$total_sumber_all = isset($ctx['total_sumber_all']) ? (int) $ctx['total_sumber_all'] : $total_sumber;
		$tanggal_beli_target = $ctx['tanggal_beli_target'];
		$tanggal_beli_sumber = $ctx['tanggal_beli_sumber'];
		$tanggal_tampilan_target = $ctx['tanggal_tampilan_target'];

		$session_key = 'gen_pers_' . $ctx['bulan_target'];
		$fixuuid_session_key = 'gen_pers_fixuuid_' . $ctx['bulan_target'];
		$dedup_session_key = 'gen_pers_dedup_' . $ctx['bulan_target'];
		$reset_session_key = 'gen_pers_reset_' . $ctx['bulan_target'];
		$state = $this->session->userdata($session_key);
		$fixuuid_info = null;
		$dedup_info = null;
		$reset_info = null;

		if ($offset === 0 || !is_array($state)) {
			$row_max = $this->db->query("SELECT MAX(`id`) AS max_id FROM `persediaan`")->row();
			$state = array(
				'next_id' => $row_max && $row_max->max_id ? ((int) $row_max->max_id + 1) : 1,
				'total_insert' => 0,
				'total_update' => 0,
				'total_skip' => 0,
				'fixuuid' => null,
				'dedup' => null,
				'reset_target' => null,
			);

			if (!$this->session->userdata($fixuuid_session_key)) {
				$fixuuid_info = $this->generate_perbaiki_uuid_barang_kosong_sumber($ctx);
				$state['fixuuid'] = $fixuuid_info;
				$this->session->set_userdata($fixuuid_session_key, 1);
			}

			if (!$this->session->userdata($dedup_session_key)) {
				$dedup_info = $this->generate_perbaiki_duplikat_uuid_barang_sumber($ctx);
				$state['dedup'] = $dedup_info;
				$this->session->set_userdata($dedup_session_key, 1);
			}

			if (!$this->session->userdata($reset_session_key)) {
				$reset_info = array(
					'tanggal_beli' => $tanggal_beli_target,
					'dihapus' => $this->generate_kosongkan_bulan_target($tanggal_beli_target),
				);
				$state['reset_target'] = $reset_info;
				$this->session->set_userdata($reset_session_key, 1);
			}
		}

		$this->load->helper('pembelian_persediaan');
		$sql_batch = "SELECT * FROM `persediaan` AS p WHERE p.`tanggal_beli`=?"
			. persediaan_generate_sql_filter_barang($this, 'p')
			. " ORDER BY `id` ASC LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
		$list_batch = $this->db->query($sql_batch, array($tanggal_beli_sumber))->result();

		$next_id = (int) $state['next_id'];
		$batch_items = array();
		$batch_insert = 0;
		$batch_update = 0;
		$batch_skip = 0;

		foreach ($list_batch as $row) {
			$item = $this->proses_satu_record_generate_persediaan($row, $ctx, $next_id);
			if ($item['aksi'] === 'SKIP') {
				$batch_skip++;
				continue;
			}
			$batch_items[] = $item;

			if ($item['aksi'] === 'INSERT') {
				$batch_insert++;
			} elseif ($item['aksi'] === 'UPDATE') {
				$batch_update++;
			}
		}

		$offset_selesai = $offset + count($list_batch);
		$done = ($total_sumber_all === 0 || $offset_selesai >= $total_sumber_all);

		$state['next_id'] = $next_id;
		$state['total_insert'] += $batch_insert;
		$state['total_update'] += $batch_update;
		$state['total_skip'] += $batch_skip;

		$last_five = count($batch_items) > 5
			? array_slice($batch_items, -5)
			: $batch_items;

		$summary = null;
		if ($done) {
			$summary = array(
				'bulan_target' => $ctx['bulan_target'],
				'tanggal_beli_target' => $ctx['tanggal_beli_target'],
				'tanggal_beli_sumber' => $ctx['tanggal_beli_sumber'],
				'total_sumber' => $total_sumber,
				'total_insert' => (int) $state['total_insert'],
				'total_update' => (int) $state['total_update'],
				'total_skip' => (int) $state['total_skip'],
				'fixuuid' => isset($state['fixuuid']) ? $state['fixuuid'] : null,
				'dedup' => isset($state['dedup']) ? $state['dedup'] : null,
				'reset_target' => isset($state['reset_target']) ? $state['reset_target'] : null,
				'total_target_akhir' => $this->persediaan_count_by_tanggal_beli($tanggal_beli_target),
				'uuid_kosong_target_akhir' => $this->persediaan_count_uuid_barang_kosong($tanggal_beli_target),
			);
			$this->session->unset_userdata($session_key);
			$this->session->unset_userdata($fixuuid_session_key);
			$this->session->unset_userdata($dedup_session_key);
			$this->session->unset_userdata($reset_session_key);
		} else {
			$this->session->set_userdata($session_key, $state);
		}

		return array(
			'ok' => true,
			'done' => $done,
			'offset_selesai' => $offset_selesai,
			'total_sumber' => $total_sumber,
			'batch_insert' => $batch_insert,
			'batch_update' => $batch_update,
			'batch_skip' => $batch_skip,
			'fixuuid' => ($offset === 0 && $fixuuid_info !== null) ? $fixuuid_info : null,
			'dedup' => ($offset === 0 && $dedup_info !== null) ? $dedup_info : null,
			'reset_target' => ($offset === 0 && $reset_info !== null) ? $reset_info : null,
			'items' => $batch_items,
			'last_five' => $last_five,
			'summary' => $summary,
		);
	}

	/**
	 * UUID baru yang belum dipakai di seluruh tabel persediaan.
	 */
	private function generate_buat_uuid_unik_persediaan($kolom)
	{
		$kolom = ($kolom === 'uuid_barang') ? 'uuid_barang' : 'uuid_persediaan';
		$max_try = 30;

		for ($i = 0; $i < $max_try; $i++) {
			$row = $this->db->query('SELECT REPLACE(UUID(), \'-\', \'\') AS u')->row();
			$uuid = $row ? trim((string) $row->u) : '';
			if ($uuid === '') {
				continue;
			}

			$cek = $this->db->query(
				"SELECT `id` FROM `persediaan` WHERE TRIM(COALESCE(`{$kolom}`, '')) = ? LIMIT 1",
				array($uuid)
			)->row();

			if (!$cek) {
				return $uuid;
			}
		}

		return str_replace('.', '', uniqid('', true)) . dechex(mt_rand(0, 0xffffff));
	}

	/**
	 * Cocokkan baris persediaan dengan pembelian/jasa (namabarang=uraian, satuan, hpp) di rentang tgl_po.
	 */
	private function generate_row_cocok_pembelian_bulan($row, $tgl_awal, $tgl_akhir)
	{
		$nama = trim((string) $row->namabarang);
		$satuan = trim((string) $row->satuan);
		$hpp = trim((string) $row->hpp);
		$uuid_barang = trim((string) $row->uuid_barang);
		$uuid_persediaan = trim((string) $row->uuid_persediaan);

		if ($nama === '' || $satuan === '') {
			return false;
		}

		if ($this->generate_hitung_pembelian_barang_bulan(
			'tbl_pembelian',
			$tgl_awal,
			$tgl_akhir,
			$nama,
			$satuan,
			$hpp,
			$uuid_barang,
			$uuid_persediaan
		) > 0) {
			return true;
		}

		return $this->generate_hitung_pembelian_barang_bulan(
			'tbl_pembelian_jasa',
			$tgl_awal,
			$tgl_akhir,
			$nama,
			$satuan,
			$hpp,
			$uuid_barang,
			$uuid_persediaan
		) > 0;
	}

	private function generate_hitung_pembelian_barang_bulan(
		$tabel,
		$tgl_awal,
		$tgl_akhir,
		$nama,
		$satuan,
		$hpp,
		$uuid_barang,
		$uuid_persediaan
	) {
		if (!$this->db->table_exists($tabel)) {
			return 0;
		}

		$params = array($tgl_awal, $tgl_akhir, $nama, $satuan, $hpp);
		$link = array();

		if ($uuid_barang !== '') {
			$link[] = 'TRIM(COALESCE(`uuid_barang`, \'\')) = ?';
			$params[] = $uuid_barang;
		}
		if ($uuid_persediaan !== '') {
			$link[] = 'TRIM(COALESCE(`uuid_persediaan`, \'\')) = ?';
			$params[] = $uuid_persediaan;
		}

		$link_sql = !empty($link) ? ' AND (' . implode(' OR ', $link) . ')' : '';

		$sql = "SELECT COUNT(*) AS jml FROM `{$tabel}`
			WHERE `tgl_po` IS NOT NULL AND `tgl_po` <> '0000-00-00'
			AND DATE(`tgl_po`) >= ? AND DATE(`tgl_po`) <= ?
			AND TRIM(COALESCE(`uraian`, '')) = ?
			AND TRIM(COALESCE(`satuan`, '')) = ?
			AND CAST(REPLACE(TRIM(`harga_satuan`), ',', '') AS DECIMAL(18,2)) = CAST(REPLACE(?, ',', '') AS DECIMAL(18,2))"
			. $link_sql;

		$row = $this->db->query($sql, $params)->row();
		if ($row && (int) $row->jml > 0) {
			return (int) $row->jml;
		}

		// Tanpa syarat uuid — hanya nama, satuan, hpp
		$sql2 = "SELECT COUNT(*) AS jml FROM `{$tabel}`
			WHERE `tgl_po` IS NOT NULL AND `tgl_po` <> '0000-00-00'
			AND DATE(`tgl_po`) >= ? AND DATE(`tgl_po`) <= ?
			AND TRIM(COALESCE(`uraian`, '')) = ?
			AND TRIM(COALESCE(`satuan`, '')) = ?
			AND CAST(REPLACE(TRIM(`harga_satuan`), ',', '') AS DECIMAL(18,2)) = CAST(REPLACE(?, ',', '') AS DECIMAL(18,2))";

		$row2 = $this->db->query($sql2, array($tgl_awal, $tgl_akhir, $nama, $satuan, $hpp))->row();
		return $row2 ? (int) $row2->jml : 0;
	}

	/**
	 * Perbaiki uuid_barang ganda di bulan sumber: yang cocok pembelian (nama+satuan+hpp) tetap;
	 * sisanya dapat uuid_barang & uuid_persediaan baru (unik di persediaan).
	 */
	private function generate_perbaiki_duplikat_uuid_barang_sumber($ctx)
	{
		$this->load->helper('pembelian_persediaan');
		$tanggal_beli_sumber = $ctx['tanggal_beli_sumber'];
		$tgl_awal = $ctx['tanggal_beli_sumber'];
		$tgl_akhir_sumber = date('Y-m-t', strtotime($tanggal_beli_sumber));
		$tgl_akhir = isset($ctx['tgl_po_akhir']) ? $ctx['tgl_po_akhir'] : $tgl_akhir_sumber;

		$grup_rows = $this->db->query(
			"SELECT TRIM(COALESCE(p.`uuid_barang`, '')) AS uuid_barang
			FROM `persediaan` AS p
			WHERE p.`tanggal_beli` = ?"
				. persediaan_generate_sql_filter_barang($this, 'p') . "
			AND TRIM(COALESCE(p.`uuid_barang`, '')) <> ''
			GROUP BY TRIM(COALESCE(p.`uuid_barang`, ''))
			HAVING COUNT(*) > 1",
			array($tanggal_beli_sumber)
		)->result();

		$hasil = array(
			'grup_duplikat' => count($grup_rows),
			'record_diperbaiki' => 0,
			'record_tetap' => 0,
			'detail' => array(),
		);

		foreach ($grup_rows as $g) {
			$uuid_barang_lama = trim((string) $g->uuid_barang);
			$list = $this->db->query(
				"SELECT * FROM `persediaan` AS p
				WHERE p.`tanggal_beli` = ?"
					. persediaan_generate_sql_filter_barang($this, 'p') . "
				AND TRIM(COALESCE(p.`uuid_barang`, '')) = ?
				ORDER BY `id` ASC",
				array($tanggal_beli_sumber, $uuid_barang_lama)
			)->result();

			if (count($list) < 2) {
				continue;
			}

			$keeper_id = null;
			foreach ($list as $row) {
				if ($this->generate_row_cocok_pembelian_bulan($row, $tgl_awal, $tgl_akhir)) {
					$keeper_id = (int) $row->id;
					break;
				}
			}
			if ($keeper_id === null) {
				$keeper_id = (int) $list[0]->id;
			}

			foreach ($list as $row) {
				if ((int) $row->id === $keeper_id) {
					$hasil['record_tetap']++;
					continue;
				}

				$new_uuid_barang = $this->generate_buat_uuid_unik_persediaan('uuid_barang');
				$new_uuid_persediaan = $this->generate_buat_uuid_unik_persediaan('uuid_persediaan');

				$this->db->where('id', (int) $row->id);
				$this->db->update('persediaan', array(
					'uuid_barang' => $new_uuid_barang,
					'uuid_persediaan' => $new_uuid_persediaan,
				));

				$hasil['record_diperbaiki']++;
				if (count($hasil['detail']) < 20) {
					$hasil['detail'][] = array(
						'id' => (int) $row->id,
						'namabarang' => $row->namabarang,
						'uuid_barang_lama' => $uuid_barang_lama,
						'uuid_barang_baru' => $new_uuid_barang,
						'uuid_persediaan_baru' => $new_uuid_persediaan,
					);
				}
			}
		}

		$hasil['pesan'] = 'Perbaikan uuid_barang ganda: ' . $hasil['grup_duplikat'] . ' grup, '
			. $hasil['record_diperbaiki'] . ' record diubah (uuid baru), '
			. $hasil['record_tetap'] . ' record tetap (cocok pembelian/jasa: nama+satuan+hpp).';

		return $hasil;
	}

	/**
	 * Analisa record bulan sumber yang uuid_barang kosong + penyebab (sebelum klik generate).
	 */
	private function analisa_uuid_barang_kosong_generate($ctx)
	{
		$this->load->helper('pembelian_persediaan');
		$tanggal_beli_sumber = $ctx['tanggal_beli_sumber'];
		$rows = $this->db->query(
			"SELECT p.`id`,p.`namabarang`,p.`satuan`,p.`hpp`,p.`kode_barang`,p.`kode`,p.`uuid_persediaan`
			FROM `persediaan` AS p
			WHERE p.`tanggal_beli` = ?"
				. persediaan_generate_sql_filter_barang($this, 'p') . "
			AND TRIM(COALESCE(p.`uuid_barang`, '')) = ''
			ORDER BY p.`id` ASC",
			array($tanggal_beli_sumber)
		)->result();

		$rekap_map = array();
		$daftar_sample = array();

		foreach ($rows as $row) {
			$diag = $this->diagnosa_penyebab_uuid_barang_kosong($row, $ctx);
			$kode = $diag['kode'];
			if (!isset($rekap_map[$kode])) {
				$rekap_map[$kode] = array(
					'kode' => $kode,
					'label' => $diag['label'],
					'jumlah' => 0,
					'saran' => $diag['saran'],
				);
			}
			$rekap_map[$kode]['jumlah']++;

			if (count($daftar_sample) < 25) {
				$daftar_sample[] = array(
					'id' => (int) $row->id,
					'namabarang' => trim((string) $row->namabarang),
					'satuan' => trim((string) $row->satuan),
					'hpp' => trim((string) $row->hpp),
					'kode_barang' => trim((string) $row->kode_barang),
					'penyebab_kode' => $kode,
					'penyebab' => $diag['label'],
					'detail' => $diag['detail'],
					'saran' => $diag['saran'],
				);
			}
		}

		$rekap_penyebab = array_values($rekap_map);
		usort($rekap_penyebab, function ($a, $b) {
			return $b['jumlah'] - $a['jumlah'];
		});

		$total = count($rows);
		$penjelasan = ($total === 0)
			? 'Semua record bulan sumber sudah memiliki uuid_barang.'
			: 'Ditemukan ' . $total . ' record tanpa uuid_barang. Saat generate, masing-masing akan mendapat uuid_barang baru yang unik di bulan sumber, lalu disalin ke bulan target.';

		return array(
			'total_kosong_sumber' => $total,
			'rekap_penyebab' => $rekap_penyebab,
			'daftar_sample' => $daftar_sample,
			'penjelasan' => $penjelasan,
			'akan_perbaiki_otomatis' => ($total > 0),
		);
	}

	/**
	 * Penyebab uuid_barang kosong pada satu baris persediaan bulan sumber.
	 */
	private function diagnosa_penyebab_uuid_barang_kosong($row, $ctx)
	{
		$nama = trim((string) $row->namabarang);
		$satuan = trim((string) $row->satuan);
		$kode_barang = trim((string) $row->kode_barang);
		$tgl_awal = isset($ctx['tanggal_beli_sumber']) ? $ctx['tanggal_beli_sumber'] : '';
		$tgl_akhir = isset($ctx['tgl_po_akhir'])
			? $ctx['tgl_po_akhir']
			: date('Y-m-t', strtotime(isset($ctx['tanggal_beli_target']) ? $ctx['tanggal_beli_target'] : $tgl_awal));

		if ($nama === '') {
			return array(
				'kode' => 'nama_kosong',
				'label' => 'Nama barang kosong',
				'detail' => 'Field namabarang kosong sehingga tidak bisa dicocokkan ke master barang (sys_nama_barang).',
				'saran' => 'Lengkapi nama barang di persediaan bulan sumber, lalu generate ulang.',
			);
		}

		$master = $this->generate_cari_master_sys_nama_barang($nama, $satuan);
		if (!$master) {
			return array(
				'kode' => 'master_tidak_ditemukan',
				'label' => 'Tidak ada di master (sys_nama_barang)',
				'detail' => 'Nama "' . $nama . '"' . ($satuan !== '' ? ' / satuan ' . $satuan : '') . ' tidak ditemukan di tabel sys_nama_barang.',
				'saran' => 'Tambahkan barang ke master sys_nama_barang atau biarkan generate membuat uuid_barang baru otomatis.',
			);
		}

		$uuid_master = trim((string) $master->uuid_barang);
		if ($uuid_master === '') {
			return array(
				'kode' => 'master_tanpa_uuid',
				'label' => 'Master ada, uuid_barang master kosong',
				'detail' => 'Record master sys_nama_barang untuk "' . $nama . '" ada tetapi kolom uuid_barang di master masih kosong.',
				'saran' => 'Isi uuid_barang di sys_nama_barang, atau generate akan membuat uuid baru untuk baris persediaan ini.',
			);
		}

		$uuid_pembelian = $this->generate_cari_uuid_barang_dari_pembelian_row($row, $tgl_awal, $tgl_akhir);
		if ($uuid_pembelian !== '') {
			return array(
				'kode' => 'pembelian_punya_uuid',
				'label' => 'Pembelian sudah punya uuid, persediaan kosong',
				'detail' => 'Di tbl_pembelian/jasa ditemukan uuid_barang=' . $uuid_pembelian
					. ' untuk barang ini, tetapi persediaan bulan sumber belum terisi.',
				'saran' => 'Generate akan membuat uuid_barang baru unik (tidak menyalin dari pembelian agar tiap baris persediaan unik).',
			);
		}

		if ($kode_barang === '') {
			return array(
				'kode' => 'import_manual',
				'label' => 'Input manual / import (kode_barang kosong)',
				'detail' => 'kode_barang kosong; umum pada data import CSV atau input manual tanpa sinkron master.',
				'saran' => 'Jalankan sinkron dari sys_nama_barang (menu refresh) atau lanjutkan generate (uuid baru otomatis).',
			);
		}

		return array(
			'kode' => 'belum_sinkron',
			'label' => 'Belum disinkronkan ke persediaan',
			'detail' => 'Master sys_nama_barang punya uuid_barang, tetapi baris persediaan bulan sumber belum di-update (belum sinkron).',
			'saran' => 'Generate akan membuat uuid_barang baru unik per baris sebelum disalin.',
		);
	}

	private function generate_cari_master_sys_nama_barang($nama, $satuan = '')
	{
		if (!$this->db->table_exists('sys_nama_barang')) {
			return null;
		}

		$row = $this->db->query(
			"SELECT `uuid_barang`,`kode_barang`,`nama_barang`,`satuan`
			FROM `sys_nama_barang`
			WHERE TRIM(COALESCE(`nama_barang`, '')) = ?
			LIMIT 1",
			array($nama)
		)->row();

		if ($row) {
			return $row;
		}

		if ($satuan === '') {
			return null;
		}

		return $this->db->query(
			"SELECT `uuid_barang`,`kode_barang`,`nama_barang`,`satuan`
			FROM `sys_nama_barang`
			WHERE TRIM(COALESCE(`nama_barang`, '')) = ?
			AND TRIM(COALESCE(`satuan`, '')) = ?
			LIMIT 1",
			array($nama, $satuan)
		)->row();
	}

	private function generate_cari_uuid_barang_dari_pembelian_row($row, $tgl_awal, $tgl_akhir)
	{
		$nama = trim((string) $row->namabarang);
		$satuan = trim((string) $row->satuan);
		$hpp = trim((string) $row->hpp);
		if ($nama === '' || $satuan === '') {
			return '';
		}

		foreach (array('tbl_pembelian', 'tbl_pembelian_jasa') as $tabel) {
			if (!$this->db->table_exists($tabel)) {
				continue;
			}

			$sql = "SELECT TRIM(COALESCE(`uuid_barang`, '')) AS uuid_barang
				FROM `{$tabel}`
				WHERE STR_TO_DATE(`tgl_po`, '%e-%c-%Y') BETWEEN ? AND ?
				AND TRIM(COALESCE(`uraian`, '')) = ?
				AND TRIM(COALESCE(`satuan`, '')) = ?
				AND CAST(REPLACE(TRIM(`harga_satuan`), ',', '') AS DECIMAL(18,2)) = CAST(REPLACE(?, ',', '') AS DECIMAL(18,2))
				AND TRIM(COALESCE(`uuid_barang`, '')) <> ''
				ORDER BY `id` DESC
				LIMIT 1";
			$found = $this->db->query($sql, array($tgl_awal, $tgl_akhir, $nama, $satuan, $hpp))->row();
			if ($found && trim((string) $found->uuid_barang) !== '') {
				return trim((string) $found->uuid_barang);
			}
		}

		return '';
	}

	/**
	 * Isi uuid_barang kosong di bulan sumber — tiap baris dapat uuid unik sebelum disalin.
	 */
	private function generate_perbaiki_uuid_barang_kosong_sumber($ctx)
	{
		$this->load->helper('pembelian_persediaan');
		$tanggal_beli_sumber = $ctx['tanggal_beli_sumber'];
		$rows = $this->db->query(
			"SELECT p.`id`,p.`namabarang`,p.`satuan`,p.`hpp`,p.`kode_barang`,p.`kode`,p.`uuid_persediaan`
			FROM `persediaan` AS p
			WHERE p.`tanggal_beli` = ?"
				. persediaan_generate_sql_filter_barang($this, 'p') . "
			AND TRIM(COALESCE(p.`uuid_barang`, '')) = ''
			ORDER BY `id` ASC",
			array($tanggal_beli_sumber)
		)->result();

		$hasil = array(
			'record_kosong' => count($rows),
			'record_diperbaiki' => 0,
			'rekap_penyebab' => array(),
			'detail' => array(),
			'pesan' => '',
		);

		$rekap_map = array();

		foreach ($rows as $row) {
			$diag = $this->diagnosa_penyebab_uuid_barang_kosong($row, $ctx);
			$kode_penyebab = $diag['kode'];
			if (!isset($rekap_map[$kode_penyebab])) {
				$rekap_map[$kode_penyebab] = array(
					'kode' => $kode_penyebab,
					'label' => $diag['label'],
					'jumlah' => 0,
				);
			}
			$rekap_map[$kode_penyebab]['jumlah']++;

			$uuid_baru = $this->generate_buat_uuid_unik_persediaan('uuid_barang');
			$update = array('uuid_barang' => $uuid_baru);

			$master = $this->generate_cari_master_sys_nama_barang(
				trim((string) $row->namabarang),
				trim((string) $row->satuan)
			);
			if ($master && trim((string) $row->kode_barang) === '') {
				$kode_master = trim((string) $master->kode_barang);
				if ($kode_master !== '') {
					$update['kode_barang'] = $kode_master;
				}
			}

			$this->db->where('id', (int) $row->id);
			$this->db->update('persediaan', $update);
			$hasil['record_diperbaiki']++;

			if (count($hasil['detail']) < 25) {
				$hasil['detail'][] = array(
					'id' => (int) $row->id,
					'namabarang' => trim((string) $row->namabarang),
					'satuan' => trim((string) $row->satuan),
					'hpp' => trim((string) $row->hpp),
					'penyebab' => $diag['label'],
					'penyebab_kode' => $kode_penyebab,
					'uuid_barang_baru' => $uuid_baru,
				);
			}
		}

		$hasil['rekap_penyebab'] = array_values($rekap_map);
		usort($hasil['rekap_penyebab'], function ($a, $b) {
			return $b['jumlah'] - $a['jumlah'];
		});

		$hasil['pesan'] = 'Perbaikan uuid_barang kosong (bulan sumber): '
			. $hasil['record_kosong'] . ' record ditemukan, '
			. $hasil['record_diperbaiki'] . ' record diberi uuid_barang baru (unik per baris).';

		return $hasil;
	}

	/**
	 * Kosongkan semua persediaan bulan target sebelum salin ulang (agar jumlah = bulan sumber).
	 */
	private function generate_kosongkan_bulan_target($tanggal_beli_target)
	{
		$this->load->helper('pembelian_persediaan');
		$count = $this->persediaan_count_barang_by_tanggal_beli($tanggal_beli_target);
		if ($count > 0) {
			$this->db->query(
				"DELETE p FROM `persediaan` AS p
				WHERE p.`tanggal_beli` = ?"
					. persediaan_generate_sql_filter_barang($this, 'p'),
				array($tanggal_beli_target)
			);
		}

		return (int) $count;
	}

	/**
	 * @deprecated Tidak dipakai — generate selalu INSERT semua baris sumber.
	 */
	private function generate_cari_persediaan_target($tanggal_beli_target, $row)
	{
		$uuid_persediaan = trim((string) $row->uuid_persediaan);
		$nama = trim((string) $row->namabarang);
		$satuan = trim((string) $row->satuan);
		$hpp = trim((string) $row->hpp);

		if ($uuid_persediaan !== '') {
			$found = $this->db->query(
				"SELECT * FROM `persediaan`
				WHERE `tanggal_beli` = ?
				AND (
					TRIM(COALESCE(`uuid_persediaan`, '')) = ?
					OR TRIM(COALESCE(`uuid_persediaan_lama`, '')) = ?
				)
				LIMIT 1",
				array($tanggal_beli_target, $uuid_persediaan, $uuid_persediaan)
			)->row();
			if ($found) {
				return $found;
			}
		}

		if ($nama !== '' && $satuan !== '') {
			return $this->db->query(
				"SELECT * FROM `persediaan`
				WHERE `tanggal_beli` = ?
				AND TRIM(`namabarang`) = ?
				AND TRIM(`satuan`) = ?
				AND CAST(REPLACE(TRIM(`hpp`), ',', '') AS DECIMAL(18,2)) = CAST(REPLACE(?, ',', '') AS DECIMAL(18,2))
				LIMIT 1",
				array($tanggal_beli_target, $nama, $satuan, $hpp)
			)->row();
		}

		return null;
	}

	/**
	 * Hitung beli dari tbl_pembelian / tbl_pembelian_jasa (uuid di pembelian tidak menghalangi copy).
	 */
	private function generate_hitung_beli_dari_pembelian_for_row($row, $tgl_awal, $tgl_akhir)
	{
		$uuid_barang = trim((string) $row->uuid_barang);
		$uuid_persediaan = trim((string) $row->uuid_persediaan);
		$nama = trim((string) $row->namabarang);

		$jumlah = 0;
		if ($uuid_persediaan !== '') {
			$jumlah = $this->generate_sum_jumlah_pembelian_by_uuid_persediaan($tgl_awal, $tgl_akhir, $uuid_persediaan);
		}

		if ($jumlah <= 0 && $uuid_barang !== '') {
			$jumlah = $this->generate_sum_jumlah_tbl_pembelian_bulan(
				$tgl_awal,
				$tgl_akhir,
				$uuid_barang,
				$uuid_persediaan,
				$nama
			);
		}

		if ($jumlah <= 0 && $uuid_barang !== '') {
			$jumlah = $this->generate_sum_jumlah_tbl_pembelian_jasa_bulan($tgl_awal, $tgl_akhir, $uuid_barang);
		}

		if ($jumlah <= 0 && $uuid_persediaan !== '' && $this->db->field_exists('uuid_persediaan', 'tbl_pembelian_jasa')) {
			$jumlah = $this->generate_sum_jumlah_pembelian_jasa_by_uuid_persediaan($tgl_awal, $tgl_akhir, $uuid_persediaan);
		}

		return max(0, (int) $jumlah);
	}

	/**
	 * Total jumlah pembelian barang (tbl_pembelian) di bulan target.
	 */
	private function generate_sum_jumlah_tbl_pembelian_bulan($tgl_awal, $tgl_akhir, $uuid_barang, $uuid_persediaan, $nama_barang)
	{
		if (!$this->db->table_exists('tbl_pembelian')) {
			return 0;
		}

		$uuid_barang = trim((string) $uuid_barang);
		$uuid_persediaan = trim((string) $uuid_persediaan);
		$nama_barang = trim((string) $nama_barang);
		$parts = array();
		$params = array($tgl_awal, $tgl_akhir);

		if ($uuid_barang !== '') {
			$parts[] = 'TRIM(COALESCE(`uuid_barang`,\'\')) = ?';
			$params[] = $uuid_barang;
		}
		if ($uuid_persediaan !== '') {
			$parts[] = 'TRIM(COALESCE(`uuid_persediaan`,\'\')) = ?';
			$params[] = $uuid_persediaan;
		}
		if ($nama_barang !== '') {
			$parts[] = 'TRIM(COALESCE(`uraian`,\'\')) = ?';
			$params[] = $nama_barang;
		}

		if (empty($parts)) {
			return 0;
		}

		$sql = 'SELECT COALESCE(SUM(CAST(`jumlah` AS SIGNED)), 0) AS jml FROM `tbl_pembelian`
			WHERE `tgl_po` IS NOT NULL AND `tgl_po` <> \'0000-00-00\'
			AND DATE(`tgl_po`) >= ? AND DATE(`tgl_po`) <= ?
			AND (' . implode(' OR ', $parts) . ')';

		$row = $this->db->query($sql, $params)->row();
		return $row ? (int) $row->jml : 0;
	}

	/**
	 * Total jumlah pembelian jasa (tbl_pembelian_jasa) di bulan target — by uuid_barang.
	 */
	private function generate_sum_jumlah_tbl_pembelian_jasa_bulan($tgl_awal, $tgl_akhir, $uuid_barang)
	{
		$uuid_barang = trim((string) $uuid_barang);
		if ($uuid_barang === '' || !$this->db->table_exists('tbl_pembelian_jasa')) {
			return 0;
		}

		$sql = 'SELECT COALESCE(SUM(CAST(`jumlah` AS SIGNED)), 0) AS jml FROM `tbl_pembelian_jasa`
			WHERE `tgl_po` IS NOT NULL AND `tgl_po` <> \'0000-00-00\'
			AND DATE(`tgl_po`) >= ? AND DATE(`tgl_po`) <= ?
			AND TRIM(COALESCE(`uuid_barang`,\'\')) = ?';

		$row = $this->db->query($sql, array($tgl_awal, $tgl_akhir, $uuid_barang))->row();
		return $row ? (int) $row->jml : 0;
	}

	/**
	 * Total jumlah pembelian barang by uuid_persediaan (tbl_pembelian) di bulan target.
	 */
	private function generate_sum_jumlah_pembelian_by_uuid_persediaan($tgl_awal, $tgl_akhir, $uuid_persediaan)
	{
		$uuid_persediaan = trim((string) $uuid_persediaan);
		if ($uuid_persediaan === '' || !$this->db->table_exists('tbl_pembelian')) {
			return 0;
		}

		$sql = 'SELECT COALESCE(SUM(CAST(`jumlah` AS SIGNED)), 0) AS jml FROM `tbl_pembelian`
			WHERE `tgl_po` IS NOT NULL AND `tgl_po` <> \'0000-00-00\'
			AND DATE(`tgl_po`) >= ? AND DATE(`tgl_po`) <= ?
			AND TRIM(COALESCE(`uuid_persediaan`,\'\')) = ?';

		$row = $this->db->query($sql, array($tgl_awal, $tgl_akhir, $uuid_persediaan))->row();
		return $row ? (int) $row->jml : 0;
	}

	/**
	 * Total jumlah pembelian jasa by uuid_persediaan (tbl_pembelian_jasa) di bulan target.
	 */
	private function generate_sum_jumlah_pembelian_jasa_by_uuid_persediaan($tgl_awal, $tgl_akhir, $uuid_persediaan)
	{
		$uuid_persediaan = trim((string) $uuid_persediaan);
		if ($uuid_persediaan === '' || !$this->db->table_exists('tbl_pembelian_jasa')) {
			return 0;
		}

		if (!$this->db->field_exists('uuid_persediaan', 'tbl_pembelian_jasa')) {
			return 0;
		}

		$sql = 'SELECT COALESCE(SUM(CAST(`jumlah` AS SIGNED)), 0) AS jml FROM `tbl_pembelian_jasa`
			WHERE `tgl_po` IS NOT NULL AND `tgl_po` <> \'0000-00-00\'
			AND DATE(`tgl_po`) >= ? AND DATE(`tgl_po`) <= ?
			AND TRIM(COALESCE(`uuid_persediaan`,\'\')) = ?';

		$row = $this->db->query($sql, array($tgl_awal, $tgl_akhir, $uuid_persediaan))->row();
		return $row ? (int) $row->jml : 0;
	}

	/**
	 * Saldo awal generate disalin dari nilai total_10 bulan sumber per baris.
	 */
	private function generate_hitung_sa_dari_bulan_sumber($row)
	{
		$this->load->helper('pembelian_persediaan');
		return persediaan_generate_recalculate_hitung_sa_dari_sumber($row);
	}

	/**
	 * Update beli / total_10 / nilai_persediaan / tuj (SA tetap) pada record persediaan bulan target.
	 */
	private function generate_update_persediaan_beli($existing, $beli_angka, $keterangan_extra = '')
	{
		$beli_angka = max(0, (int) $beli_angka);
		$sa_angka = $this->parse_angka_persediaan($existing->sa);
		$hpp_angka = $this->parse_angka_persediaan($existing->hpp);
		$beli_lama = max(0, (int) floor($this->parse_angka_persediaan($existing->beli)));
		$beli_baru = $beli_lama + $beli_angka;
		$total_10_lama = max(0, (int) floor($this->parse_angka_persediaan($existing->total_10)));
		$total_10_baru = $total_10_lama + $beli_angka;
		$nilai_persediaan_baru = $total_10_baru * $hpp_angka;

		$sa_tampil = $this->format_angka_persediaan($sa_angka);
		$beli_tampil = $this->format_angka_persediaan($beli_baru);
		$total_10_tampil = $this->format_angka_persediaan($total_10_baru);
		$nilai_persediaan_tampil = $this->format_angka_persediaan($nilai_persediaan_baru);
		$tuj_tampil = $total_10_tampil;

		$this->db->where('id', (int) $existing->id);
		$this->db->update('persediaan', array(
			'beli' => $beli_tampil,
			'total_10' => $total_10_tampil,
			'nilai_persediaan' => $nilai_persediaan_tampil,
			'tuj' => $tuj_tampil,
		));

		$keterangan = 'UPDATE beli dari pembelian/generate'
			. ($keterangan_extra !== '' ? ' | ' . $keterangan_extra : '')
			. ' | sa=' . $sa_tampil . ' (tetap)'
			. ' | beli=' . $beli_tampil
			. ' | total_10=' . $total_10_tampil . ' (total_10+' . $beli_angka . ')'
			. ' | nilai_persediaan=' . $nilai_persediaan_tampil;

		return array(
			'aksi' => 'UPDATE',
			'id' => (int) $existing->id,
			'uuid_persediaan' => $existing->uuid_persediaan,
			'namabarang' => $existing->namabarang,
			'satuan' => $existing->satuan,
			'hpp' => $existing->hpp,
			'sa' => $sa_tampil,
			'beli' => $beli_tampil,
			'total_10' => $total_10_tampil,
			'nilai_persediaan' => $nilai_persediaan_tampil,
			'tuj' => $tuj_tampil,
			'keterangan' => $keterangan,
		);
	}

	private function proses_satu_record_generate_persediaan($row, $ctx, &$next_id)
	{
		$this->load->helper('persediaan_display');

		$tanggal_beli_target = $ctx['tanggal_beli_target'];
		$tanggal_tampilan_target = $ctx['tanggal_tampilan_target'];

		$nama = trim((string) $row->namabarang);
		$satuan = trim((string) $row->satuan);
		$hpp = trim((string) $row->hpp);
		$uuid_barang = trim((string) $row->uuid_barang);

		// Saldo awal bulan baru dari record sumber; total_10 target = sa saat generate.
		$this->load->helper('pembelian_persediaan');
		if (!persediaan_generate_recalculate_sumber_layak_generate($row)) {
			return array(
				'aksi' => 'SKIP',
				'id' => isset($row->id) ? (int) $row->id : 0,
				'namabarang' => $nama,
				'satuan' => $satuan,
				'hpp' => $hpp,
				'total_10' => isset($row->total_10) ? $row->total_10 : '',
				'keterangan' => 'Lewati: total_10 = 0 / kosong / "-" di bulan sumber — tidak di-copy ke bulan target',
			);
		}

		$total_10_sumber = $this->generate_hitung_sa_dari_bulan_sumber($row);
		$sa_baru = $total_10_sumber;
		$beli_angka = 0;
		$total_10_baru = $sa_baru;
		$hpp_angka = $this->parse_angka_persediaan($hpp);
		$nilai_persediaan_baru = $total_10_baru * $hpp_angka;
		$kategori_sumber = persediaan_generate_recalculate_resolve_kategori_sumber($this, $row);

		$sa_tampil = $this->format_angka_persediaan($sa_baru);
		$beli_tampil = $this->format_angka_persediaan($beli_angka);
		$total_10_tampil = $this->format_angka_persediaan($total_10_baru);
		$nilai_persediaan_tampil = $this->format_angka_persediaan($nilai_persediaan_baru);
		$tuj_tampil = '0';

		$id_baru = $next_id++;
		$data_insert = array(
			'id' => $id_baru,
			'uuid_persediaan_lama' => '',
			'uuid_spop' => '',
			'uuid_gudang' => '',
			'nama_gudang' => '',
			'uuid_barang' => $uuid_barang,
			'kode_barang' => '',
			'tanggal_beli' => $tanggal_beli_target,
			'tanggal' => $tanggal_tampilan_target,
			'kode' => '',
			'kategori' => ($kategori_sumber !== '' && $this->db->field_exists('kategori', 'persediaan')) ? $kategori_sumber : '',
			'namabarang' => $nama,
			'satuan' => $satuan,
			'hpp' => $hpp,
			'sa' => $sa_tampil,
			'spop' => isset($row->spop) ? trim((string) $row->spop) : '0',
			'beli' => $beli_tampil,
			'tuj' => $tuj_tampil,
		);
		$data_insert = array_merge($data_insert, persediaan_generate_distribusi_nol_fields());
		$data_insert['total_10'] = $total_10_tampil;
		$data_insert['nilai_persediaan'] = $nilai_persediaan_tampil;
		$data_insert['penjualan'] = '0';
		$data_insert['pecah_satuan'] = '0';
		$data_insert['bahan_produksi'] = '0';

		$this->db->set('uuid_persediaan', "replace(uuid(),'-','')", FALSE);
		if (!$this->db->insert('persediaan', $data_insert)) {
			$db_err = $this->db->error();
			$pesan_db = isset($db_err['message']) ? trim((string) $db_err['message']) : 'Gagal insert persediaan.';
			throw new Exception($pesan_db);
		}

		$new_row = $this->db->query(
			"SELECT `id`,`uuid_persediaan` FROM `persediaan` WHERE `id`=? LIMIT 1",
			array($id_baru)
		)->row();

		$keterangan = 'uuid baru: ' . ($new_row ? $new_row->uuid_persediaan : '')
			. ' | salin: uuid_barang, namabarang, satuan, hpp'
			. ' | sa=' . $sa_tampil . ' & total_10=' . $total_10_tampil
			. ' (salin total_10 sumber ' . $this->format_angka_persediaan($total_10_sumber) . ')'
			. ' | beli=0, penjualan=0 (recalculate nanti)'
			. ' | nilai_persediaan=' . $nilai_persediaan_tampil
			. ' | field lain=0/kosong';

		return array(
			'aksi' => 'INSERT',
			'id' => $id_baru,
			'uuid_persediaan' => $new_row ? $new_row->uuid_persediaan : '',
			'namabarang' => $nama,
			'satuan' => $satuan,
			'hpp' => $hpp,
			'sa' => $sa_tampil,
			'beli' => $beli_tampil,
			'total_10' => $total_10_tampil,
			'nilai_persediaan' => $nilai_persediaan_tampil,
			'tuj' => $tuj_tampil,
			'keterangan' => $keterangan,
		);
	}

	private function parse_angka_persediaan($value)
	{
		$v = trim((string) $value);
		if ($v === '' || $v === '-') {
			return 0;
		}
		$v = str_replace(',', '', $v);
		$v = preg_replace('/[^0-9.\-]/', '', $v);
		if ($v === '' || $v === '-') {
			return 0;
		}
		return (float) $v;
	}

	private function format_angka_persediaan($value)
	{
		if ($value === '' || $value === null) {
			return '0';
		}
		if (is_numeric($value) && floor((float) $value) == (float) $value) {
			return (string) (int) $value;
		}
		return (string) $value;
	}

	private function persediaan_count_by_tanggal_beli($tanggal_beli)
	{
		$row_cnt = $this->db->query(
			"SELECT COUNT(*) AS jml FROM `persediaan` WHERE `tanggal_beli`=?",
			array($tanggal_beli)
		)->row();

		return $row_cnt ? (int) $row_cnt->jml : 0;
	}

	/**
	 * Jumlah record bulan sumber yang layak di-generate (total_10 >= 1).
	 */
	private function persediaan_count_sumber_layak_generate($tanggal_beli_sumber)
	{
		$this->load->helper('pembelian_persediaan');
		$row_cnt = $this->db->query(
			"SELECT COUNT(*) AS jml FROM `persediaan` AS p WHERE p.`tanggal_beli` = ?"
				. persediaan_generate_sql_filter_barang($this, 'p')
				. persediaan_generate_recalculate_sql_filter_total10_positif(),
			array($tanggal_beli_sumber)
		)->row();

		return $row_cnt ? (int) $row_cnt->jml : 0;
	}

	private function persediaan_count_barang_by_tanggal_beli($tanggal_beli)
	{
		$this->load->helper('pembelian_persediaan');
		$row_cnt = $this->db->query(
			"SELECT COUNT(*) AS jml FROM `persediaan` AS p WHERE p.`tanggal_beli` = ?"
				. persediaan_generate_sql_filter_barang($this, 'p'),
			array($tanggal_beli)
		)->row();

		return $row_cnt ? (int) $row_cnt->jml : 0;
	}

	private function persediaan_count_uuid_barang_kosong($tanggal_beli)
	{
		$row_cnt = $this->db->query(
			"SELECT COUNT(*) AS jml FROM `persediaan`
			WHERE `tanggal_beli` = ?
			AND TRIM(COALESCE(`uuid_barang`, '')) = ''",
			array($tanggal_beli)
		)->row();

		return $row_cnt ? (int) $row_cnt->jml : 0;
	}

	private function persediaan_field_exists($field_name)
	{
		static $fields_cache = null;
		if ($fields_cache === null) {
			$fields_cache = array_map('strtolower', (array) $this->db->list_fields('persediaan'));
		}
		return in_array(strtolower((string) $field_name), $fields_cache, true);
	}

	private function persediaan_select_sql_column($field_name, $alias = null)
	{
		$alias = $alias === null ? $field_name : $alias;
		$quoted_alias = '`' . str_replace('`', '``', $alias) . '`';
		if (!$this->persediaan_field_exists($field_name)) {
			return "'' AS " . $quoted_alias;
		}

		$quoted_column = '`' . str_replace('`', '``', $field_name) . '`';
		return 'MAX(' . $quoted_column . ') AS ' . $quoted_alias;
	}

	private function persediaan_aggregate_sql_column($field_name, $alias = null)
	{
		$alias = $alias === null ? $field_name : $alias;
		$quoted_alias = '`' . str_replace('`', '``', $alias) . '`';
		$column_name = $field_name;
		if ($field_name === 'sekret' && !$this->persediaan_field_exists('sekret') && $this->persediaan_field_exists('Sekretariat')) {
			$column_name = 'Sekretariat';
		} elseif ($field_name === 'cetak' && !$this->persediaan_field_exists('cetak') && $this->persediaan_field_exists('CETAK')) {
			$column_name = 'CETAK';
		} elseif ($field_name === 'grafikita' && !$this->persediaan_field_exists('grafikita') && $this->persediaan_field_exists('GRAFIKITA')) {
			$column_name = 'GRAFIKITA';
		}
		if (!$this->persediaan_field_exists($column_name)) {
			return '0 AS ' . $quoted_alias;
		}
		$quoted_column = '`' . str_replace('`', '``', $column_name) . '`';
		return 'SUM(COALESCE(' . $quoted_column . ', 0)) AS ' . $quoted_alias;
	}

	private function get_persediaan_by_bulan($bulan)
	{
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));
		$bulan = trim((string) $bulan);
		$rows = array();

		if ($bulan === '') {
			$rows = $this->Persediaan_model->get_all();
		} else {
			$ts = strtotime($bulan . '-01');
			if ($ts === false) {
				$rows = array();
			} else {
				$bulan_key = date('Y-m', $ts);
				$select_parts = array(
					'MIN(`id`) AS `id`',
					$this->persediaan_select_sql_column('uuid_persediaan'),
					$this->persediaan_select_sql_column('uuid_spop'),
					$this->persediaan_select_sql_column('uuid_gudang'),
					$this->persediaan_select_sql_column('nama_gudang'),
					$this->persediaan_select_sql_column('uuid_barang'),
					$this->persediaan_select_sql_column('kode_barang'),
					$this->persediaan_select_sql_column('tanggal_beli'),
					$this->persediaan_select_sql_column('tanggal'),
					$this->persediaan_select_sql_column('kode'),
					$this->persediaan_select_sql_column('kategori'),
					$this->persediaan_select_sql_column('tuj'),
					$this->persediaan_select_sql_column('tgl_keluar'),
					'`namabarang`',
					'`satuan`',
					'`hpp`',
					'`spop`',
					$this->persediaan_aggregate_sql_column('sa'),
					$this->persediaan_aggregate_sql_column('beli'),
					$this->persediaan_aggregate_sql_column('sekret', 'sekret'),
					$this->persediaan_aggregate_sql_column('cetak', 'cetak'),
					$this->persediaan_aggregate_sql_column('grafikita', 'grafikita'),
					$this->persediaan_aggregate_sql_column('dinas_umum', 'dinas_umum'),
					$this->persediaan_aggregate_sql_column('atk_rsud', 'atk_rsud'),
					$this->persediaan_aggregate_sql_column('ppbmp_kbs', 'ppbmp_kbs'),
					$this->persediaan_aggregate_sql_column('kbs', 'kbs'),
					$this->persediaan_aggregate_sql_column('ppbmp', 'ppbmp'),
					$this->persediaan_aggregate_sql_column('medis', 'medis'),
					$this->persediaan_aggregate_sql_column('siiplah_bosda', 'siiplah_bosda'),
					$this->persediaan_aggregate_sql_column('sembako', 'sembako'),
					$this->persediaan_aggregate_sql_column('fc_gose', 'fc_gose'),
					$this->persediaan_aggregate_sql_column('fc_manding', 'fc_manding'),
					$this->persediaan_aggregate_sql_column('fc_psamya', 'fc_psamya'),
					$this->persediaan_aggregate_sql_column('total_10', 'total_10'),
					$this->persediaan_aggregate_sql_column('nilai_persediaan', 'nilai_persediaan'),
					$this->persediaan_aggregate_sql_column('penjualan', 'penjualan'),
					$this->persediaan_aggregate_sql_column('pecah_satuan', 'pecah_satuan'),
					$this->persediaan_aggregate_sql_column('bahan_produksi', 'bahan_produksi')
				);
				$sql = "SELECT " . implode(",\n\t\t\t\t\t\t", $select_parts) . "
					FROM `persediaan`
					WHERE LEFT(COALESCE(`tanggal_beli`, ''), 7) = ?
					GROUP BY `spop`, `namabarang`, `satuan`, `hpp`
					ORDER BY `namabarang` ASC, `spop` ASC";
				$rows = $this->db->query($sql, array($bulan_key))->result();
			}
		}

		$rows = persediaan_export_sort_rows_by_namabarang($rows, 'namabarang');

		return persediaan_filter_rows_tab_data($rows);
	}

	private function get_persediaan_stock_rows_by_bulan($bulan, $want_jasa = false)
	{
		$jasa_conditions = array("LOWER(COALESCE(`namabarang`, '')) LIKE '%jasa%'");
		if ($this->persediaan_field_exists('kategori')) {
			$jasa_conditions[] = "LOWER(TRIM(COALESCE(`kategori`, ''))) = 'jasa'";
		}
		$jasa_condition = '(' . implode(' OR ', $jasa_conditions) . ')';
		$tab_condition = $want_jasa ? $jasa_condition : 'NOT ' . $jasa_condition;

		$query = $this->db->query(
			"SELECT *
			 FROM `persediaan`
			 WHERE LEFT(COALESCE(`tanggal_beli`, ''), 7) = ?
			   AND " . $tab_condition . "
			 ORDER BY `namabarang` ASC, `id` ASC",
			array($bulan)
		);
		if ($query === false) {
			$error = $this->db->error();
			throw new RuntimeException(isset($error['message']) ? $error['message'] : 'Gagal mengambil stok persediaan bulan terpilih.');
		}

		return $query->result();
	}

	/**
	 * Baris persediaan sama persis dengan tab Data (Barang/Jasa): GROUP BY spop+nama+satuan+hpp.
	 */
	public function get_persediaan_tab_rows_for_bulan($bulan)
	{
		return $this->get_persediaan_by_bulan($bulan);
	}

	public function json()
	{
		header('Content-Type: application/json');
		echo $this->Persediaan_model->json();
	}

	public function read($id)
	{
		$row = $this->Persediaan_model->get_by_id($id);
		if ($row) {
			$data = array(
				'id' => $row->id,
				'tanggal' => $row->tanggal,
				'kode' => $row->kode,
				'namabarang' => $row->namabarang,
				'satuan' => $row->satuan,
				'hpp' => $row->hpp,
				'sa' => $row->sa,
				'spop' => $row->spop,
				'beli' => $row->beli,
				'tuj' => $row->tuj,
				'tgl_keluar' => $row->tgl_keluar,
				'sekret' => $row->sekret,
				'cetak' => $row->cetak,
				'grafikita' => $row->grafikita,
				'dinas_umum' => $row->dinas_umum,
				'atk_rsud' => $row->atk_rsud,
				'ppbmp_kbs' => $row->ppbmp_kbs,
				'kbs' => $row->kbs,
				'ppbmp' => $row->ppbmp,
				'medis' => $row->medis,
				'siiplah_bosda' => $row->siiplah_bosda,
				'sembako' => $row->sembako,
				'fc_gose' => $row->fc_gose,
				'fc_manding' => $row->fc_manding,
				'fc_psamya' => $row->fc_psamya,
				'total_10' => $row->total_10,
				'nilai_persediaan' => $row->nilai_persediaan,
			);
			$this->load->view('persediaan/persediaan_read', $data);
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('persediaan'));
		}
	}

	public function create()
	{
		$data = array(
			'button' => 'Create',
			'action' => site_url('persediaan/create_action'),
			'id' => set_value('id'),
			'tanggal' => set_value('tanggal'),
			'kode' => set_value('kode'),
			'namabarang' => set_value('namabarang'),
			'satuan' => set_value('satuan'),
			'hpp' => set_value('hpp'),
			'sa' => set_value('sa'),
			'spop' => set_value('spop'),
			'beli' => set_value('beli'),
			'tuj' => set_value('tuj'),
			'tgl_keluar' => set_value('tgl_keluar'),
			'sekret' => set_value('sekret'),
			'cetak' => set_value('cetak'),
			'grafikita' => set_value('grafikita'),
			'dinas_umum' => set_value('dinas_umum'),
			'atk_rsud' => set_value('atk_rsud'),
			'ppbmp_kbs' => set_value('ppbmp_kbs'),
			'kbs' => set_value('kbs'),
			'ppbmp' => set_value('ppbmp'),
			'medis' => set_value('medis'),
			'siiplah_bosda' => set_value('siiplah_bosda'),
			'sembako' => set_value('sembako'),
			'fc_gose' => set_value('fc_gose'),
			'fc_manding' => set_value('fc_manding'),
			'fc_psamya' => set_value('fc_psamya'),
			'total_10' => set_value('total_10'),
			'nilai_persediaan' => set_value('nilai_persediaan'),
		);
		$this->load->view('persediaan/persediaan_form', $data);
	}

	public function create_action()
	{
		$this->_rules();

		if ($this->form_validation->run() == FALSE) {
			$this->create();
		} else {
			$data = array(
				'id' => $this->input->post('id', TRUE),
				'tanggal' => $this->input->post('tanggal', TRUE),
				'kode' => $this->input->post('kode', TRUE),
				'namabarang' => $this->input->post('namabarang', TRUE),
				'satuan' => $this->input->post('satuan', TRUE),
				'hpp' => $this->input->post('hpp', TRUE),
				'sa' => $this->input->post('sa', TRUE),
				'spop' => $this->input->post('spop', TRUE),
				'beli' => $this->input->post('beli', TRUE),
				'tuj' => $this->input->post('tuj', TRUE),
				'tgl_keluar' => $this->input->post('tgl_keluar', TRUE),
				'sekret' => $this->input->post('sekret', TRUE),
				'cetak' => $this->input->post('cetak', TRUE),
				'grafikita' => $this->input->post('grafikita', TRUE),
				'dinas_umum' => $this->input->post('dinas_umum', TRUE),
				'atk_rsud' => $this->input->post('atk_rsud', TRUE),
				'ppbmp_kbs' => $this->input->post('ppbmp_kbs', TRUE),
				'kbs' => $this->input->post('kbs', TRUE),
				'ppbmp' => $this->input->post('ppbmp', TRUE),
				'medis' => $this->input->post('medis', TRUE),
				'siiplah_bosda' => $this->input->post('siiplah_bosda', TRUE),
				'sembako' => $this->input->post('sembako', TRUE),
				'fc_gose' => $this->input->post('fc_gose', TRUE),
				'fc_manding' => $this->input->post('fc_manding', TRUE),
				'fc_psamya' => $this->input->post('fc_psamya', TRUE),
				'total_10' => $this->input->post('total_10', TRUE),
				'nilai_persediaan' => $this->input->post('nilai_persediaan', TRUE),
			);

			$this->Persediaan_model->insert($data);
			$this->session->set_flashdata('message', 'Create Record Success');
			redirect(site_url('persediaan'));
		}
	}

	public function update($id)
	{
		$row = $this->Persediaan_model->get_by_id($id);

		if ($row) {
			$data = array(
				'button' => 'Update',
				'action' => site_url('persediaan/update_action'),
				'id' => set_value('id', $row->id),
				'tanggal' => set_value('tanggal', $row->tanggal),
				'kode' => set_value('kode', $row->kode),
				'namabarang' => set_value('namabarang', $row->namabarang),
				'satuan' => set_value('satuan', $row->satuan),
				'hpp' => set_value('hpp', $row->hpp),
				'sa' => set_value('sa', $row->sa),
				'spop' => set_value('spop', $row->spop),
				'beli' => set_value('beli', $row->beli),
				'tuj' => set_value('tuj', $row->tuj),
				'tgl_keluar' => set_value('tgl_keluar', $row->tgl_keluar),
				'sekret' => set_value('sekret', $row->sekret),
				'cetak' => set_value('cetak', $row->cetak),
				'grafikita' => set_value('grafikita', $row->grafikita),
				'dinas_umum' => set_value('dinas_umum', $row->dinas_umum),
				'atk_rsud' => set_value('atk_rsud', $row->atk_rsud),
				'ppbmp_kbs' => set_value('ppbmp_kbs', $row->ppbmp_kbs),
				'kbs' => set_value('kbs', $row->kbs),
				'ppbmp' => set_value('ppbmp', $row->ppbmp),
				'medis' => set_value('medis', $row->medis),
				'siiplah_bosda' => set_value('siiplah_bosda', $row->siiplah_bosda),
				'sembako' => set_value('sembako', $row->sembako),
				'fc_gose' => set_value('fc_gose', $row->fc_gose),
				'fc_manding' => set_value('fc_manding', $row->fc_manding),
				'fc_psamya' => set_value('fc_psamya', $row->fc_psamya),
				'total_10' => set_value('total_10', $row->total_10),
				'nilai_persediaan' => set_value('nilai_persediaan', $row->nilai_persediaan),
			);
			$this->load->view('persediaan/persediaan_form', $data);
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('persediaan'));
		}
	}

	public function update_action()
	{
		$this->_rules();

		if ($this->form_validation->run() == FALSE) {
			$this->update($this->input->post('', TRUE));
		} else {
			$data = array(
				'id' => $this->input->post('id', TRUE),
				'tanggal' => $this->input->post('tanggal', TRUE),
				'kode' => $this->input->post('kode', TRUE),
				'namabarang' => $this->input->post('namabarang', TRUE),
				'satuan' => $this->input->post('satuan', TRUE),
				'hpp' => $this->input->post('hpp', TRUE),
				'sa' => $this->input->post('sa', TRUE),
				'spop' => $this->input->post('spop', TRUE),
				'beli' => $this->input->post('beli', TRUE),
				'tuj' => $this->input->post('tuj', TRUE),
				'tgl_keluar' => $this->input->post('tgl_keluar', TRUE),
				'sekret' => $this->input->post('sekret', TRUE),
				'cetak' => $this->input->post('cetak', TRUE),
				'grafikita' => $this->input->post('grafikita', TRUE),
				'dinas_umum' => $this->input->post('dinas_umum', TRUE),
				'atk_rsud' => $this->input->post('atk_rsud', TRUE),
				'ppbmp_kbs' => $this->input->post('ppbmp_kbs', TRUE),
				'kbs' => $this->input->post('kbs', TRUE),
				'ppbmp' => $this->input->post('ppbmp', TRUE),
				'medis' => $this->input->post('medis', TRUE),
				'siiplah_bosda' => $this->input->post('siiplah_bosda', TRUE),
				'sembako' => $this->input->post('sembako', TRUE),
				'fc_gose' => $this->input->post('fc_gose', TRUE),
				'fc_manding' => $this->input->post('fc_manding', TRUE),
				'fc_psamya' => $this->input->post('fc_psamya', TRUE),
				'total_10' => $this->input->post('total_10', TRUE),
				'nilai_persediaan' => $this->input->post('nilai_persediaan', TRUE),
			);

			$this->Persediaan_model->update($this->input->post('', TRUE), $data);
			$this->session->set_flashdata('message', 'Update Record Success');
			redirect(site_url('persediaan'));
		}
	}

	public function delete($id)
	{
		$row = $this->Persediaan_model->get_by_id($id);

		if ($row) {
			$this->Persediaan_model->delete($id);
			$this->session->set_flashdata('message', 'Delete Record Success');
			redirect(site_url('persediaan'));
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('persediaan'));
		}
	}

	public function _rules()
	{
		$this->form_validation->set_rules('id', 'id', 'trim|required');
		$this->form_validation->set_rules('tanggal', 'tanggal', 'trim|required');
		$this->form_validation->set_rules('kode', 'kode', 'trim|required');
		$this->form_validation->set_rules('namabarang', 'namabarang', 'trim|required');
		$this->form_validation->set_rules('satuan', 'satuan', 'trim|required');
		$this->form_validation->set_rules('hpp', 'hpp', 'trim|required');
		$this->form_validation->set_rules('sa', 'sa', 'trim|required');
		$this->form_validation->set_rules('spop', 'spop', 'trim|required');
		$this->form_validation->set_rules('beli', 'beli', 'trim|required');
		$this->form_validation->set_rules('tuj', 'tuj', 'trim|required');
		$this->form_validation->set_rules('tgl_keluar', 'tgl keluar', 'trim|required');
		$this->form_validation->set_rules('sekret', 'sekret', 'trim|required');
		$this->form_validation->set_rules('cetak', 'cetak', 'trim|required');
		$this->form_validation->set_rules('grafikita', 'grafikita', 'trim|required');
		$this->form_validation->set_rules('dinas_umum', 'dinas umum', 'trim|required');
		$this->form_validation->set_rules('atk_rsud', 'atk rsud', 'trim|required');
		$this->form_validation->set_rules('ppbmp_kbs', 'ppbmp kbs', 'trim|required');
		$this->form_validation->set_rules('kbs', 'kbs', 'trim|required');
		$this->form_validation->set_rules('ppbmp', 'ppbmp', 'trim|required');
		$this->form_validation->set_rules('medis', 'medis', 'trim|required');
		$this->form_validation->set_rules('siiplah_bosda', 'siiplah bosda', 'trim|required');
		$this->form_validation->set_rules('sembako', 'sembako', 'trim|required');
		$this->form_validation->set_rules('fc_gose', 'fc gose', 'trim|required');
		$this->form_validation->set_rules('fc_manding', 'fc manding', 'trim|required');
		$this->form_validation->set_rules('fc_psamya', 'fc psamya', 'trim|required');
		$this->form_validation->set_rules('total_10', 'total 10', 'trim|required');
		$this->form_validation->set_rules('nilai_persediaan', 'nilai persediaan', 'trim|required');

		$this->form_validation->set_rules('', '', 'trim');
		$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
	}

	public function excel_rekap()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		$this->load->helper(array('exportexcel', 'persediaan_display'));
		$hasil_rekap = $this->get_persediaan_rekap_rows($bulan);

		$bagian_bulan = ($bulan !== '') ? $bulan : 'semua';
		$waktu_klik = date('Y-m-d_H-i-s');
		$waktu_cetak_tampil = date('d/m/Y H:i:s');
		$namaFile = 'Rekap_Persediaan_' . $bagian_bulan . '_' . $waktu_klik . '.xlsx';

		excel_prepare_download($namaFile);
		xlsBOF();

		xlsWriteLabelBold14(0, 0, 'di cetak pada : ' . $waktu_cetak_tampil);
		xlsWriteLabelBold14(1, 0, 'REKAP PERSEDIAAN — Bulan: ' . $bagian_bulan);

		$tablehead = 3;
		$tablebody = 4;
		xlsWriteLabel($tablehead, 0, 'Nomor');
		xlsWriteLabel($tablehead, 1, 'Deskripsi');
		xlsWriteLabel($tablehead, 2, 'Nominal', 'right');

		$row = $tablebody;
		foreach ($hasil_rekap['items'] as $it) {
			xlsWriteLabel($row, 0, (string) $it['nomor']);
			xlsWriteLabel($row, 1, (string) $it['deskripsi']);
			xlsWriteLabel($row, 2, (string) $it['nominal_tampil'], 'right');
			$row++;
		}

		xlsWriteLabel($row, 0, '');
		xlsWriteLabel($row, 1, 'Total (baris 8–21)', 'right');
		xlsWriteLabel($row, 2, (string) $hasil_rekap['total_detail_tampil'], 'right');

		xlsEOF();
		exit();
	}

	public function excel()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		$filter = strtolower(trim((string) $this->input->post('filter_kategori', TRUE)));
		$this->load->helper(array('exportexcel', 'persediaan_display', 'pembelian_persediaan'));
		$Persediaan = $this->get_persediaan_by_bulan($bulan);

		if ($filter === 'jasa') {
			$Persediaan = persediaan_filter_rows_for_data_tab($Persediaan, true);
		} elseif ($filter === 'barang') {
			$Persediaan = persediaan_filter_rows_for_data_tab($Persediaan, false);
		} else {
			$filter = 'semua';
		}

		persediaan_export_excel_tab_data_output($this, $bulan, $Persediaan, $filter);
		exit();
	}

	/**
	 * Export Excel tab persediaan_draft_bulan_referensi (bulan sebelumnya).
	 * Pakai nilai_persediaan & total_10 tersimpan (sama seperti DataTable draft).
	 */
	public function excel_draft_bulan_referensi()
	{
		if (!$this->persediaan_user_can_generate()) {
			show_error($this->persediaan_restricted_access_message('Export draft persediaan'), 403);
			return;
		}

		$bulan_target = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan_target === '' || !preg_match('/^\d{4}-\d{2}$/', $bulan_target)) {
			$bulan_target = date('Y-m');
		}

		$this->load->helper(array('exportexcel', 'persediaan_display'));

		$rows = $this->get_persediaan_draft_bulan_referensi_by_target($bulan_target);
		$bulan_sumber = $this->get_persediaan_draft_bulan_referensi_sumber_label($bulan_target);
		if ($bulan_sumber === '' || !preg_match('/^\d{4}-\d{2}$/', $bulan_sumber)) {
			$ts = strtotime($bulan_target . '-01');
			$bulan_sumber = ($ts !== false) ? date('Y-m', strtotime('-1 month', $ts)) : $bulan_target;
		}

		$label_sumber = date('m/Y', strtotime($bulan_sumber . '-01'));
		$label_target = date('m/Y', strtotime($bulan_target . '-01'));
		$title = 'PERSEDIAAN DRAFT BULAN REFERENSI (BULAN SEBELUMNYA) — Sumber '
			. $label_sumber . ' untuk Target ' . $label_target;

		persediaan_export_excel_tab_data_output(
			$this,
			$bulan_sumber,
			$rows,
			'draft_referensi',
			true,
			$title,
			true
		);
		exit();
	}

	public function word()
	{
		header("Content-type: application/vnd.ms-word");
		header("Content-Disposition: attachment;Filename=persediaan.doc");

		$data = array(
			'persediaan_data' => $this->Persediaan_model->get_all(),
			'start' => 0
		);

		$this->load->view('persediaan/persediaan_doc', $data);
	}

	// ---------- AJAX modul Pembelian (create) — sumber data tabel persediaan ----------

	public function pembelian_modal_form()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		$data = array(
			'button' => 'Simpan',
			'action' => site_url('persediaan/create_action_ajax'),
			'id' => set_value('id'),
			'kode_barang' => set_value('kode_barang'),
			'nama_barang' => set_value('nama_barang'),
			'satuan' => set_value('satuan'),
			'keterangan' => set_value('keterangan'),
			'kategori' => set_value('kategori'),
			'kategori_barang_options' => $this->_get_kategori_barang_options_pembelian(),
		);

		$this->load->view('anekadharma/sys_nama_barang/sys_nama_barang_form_pembelian_modal', $data);
	}

	public function list_barang_combobox_modal_ajax()
	{
		$this->load->helper('pembelian_persediaan');

		$rows = pembelian_get_barang_combobox_modal_rows($this);
		foreach ($rows as $row) {
			$row->label_barang = pembelian_format_barang_combobox_label(
				isset($row->nama_barang) ? $row->nama_barang : '',
				isset($row->satuan) ? $row->satuan : '',
				isset($row->harga_satuan) ? $row->harga_satuan : ''
			);
		}

		header('Content-Type: application/json');
		echo json_encode(array(
			'success' => true,
			'data' => $rows,
			'total' => count($rows),
		));
	}

	public function cek_nama_barang_persediaan_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json');

		$nama_barang = trim((string) $this->input->get_post('nama_barang', TRUE));
		if ($nama_barang === '') {
			echo json_encode(array(
				'success' => false,
				'message' => 'Nama barang wajib diisi.'
			));
			return;
		}

		$this->load->helper('pembelian_persediaan');

		$tanggal_po = trim((string) $this->input->get_post('tanggal_po', TRUE));
		if ($tanggal_po !== '') {
			$tgl = pembelian_sync_filter_bulan_from_tanggal_po($this, $tanggal_po);
		} else {
			$tgl = pembelian_get_filter_tanggal($this);
		}

		$nama_norm = pembelian_normalize_nama_barang($nama_barang);
		$di_bulan = pembelian_find_barang_by_nama($this, $nama_norm, $tanggal_po !== '' ? $tanggal_po : null);
		$semua_bulan = pembelian_find_barang_referensi_persediaan($this, $nama_norm);

		$rows = array();
		$bulan_pilih = $tgl['bulan_label'];
		foreach ($semua_bulan as $row) {
			$rows[] = array(
				'id' => isset($row->id) ? (int) $row->id : 0,
				'uuid_barang' => isset($row->uuid_barang) ? $row->uuid_barang : '',
				'kode_barang' => isset($row->kode_barang) ? $row->kode_barang : '',
				'nama_barang' => isset($row->nama_barang) ? $row->nama_barang : '',
				'satuan' => isset($row->satuan) ? $row->satuan : '',
				'harga_satuan' => isset($row->harga_satuan) ? $row->harga_satuan : '',
				'tanggal_beli' => isset($row->tanggal_beli) ? $row->tanggal_beli : '',
				'bulan_label' => isset($row->bulan_label) ? $row->bulan_label : '',
			);
		}

		$rows_lain_bulan = array();
		foreach ($rows as $r) {
			if (!isset($r['bulan_label']) || $r['bulan_label'] !== $bulan_pilih) {
				$rows_lain_bulan[] = $r;
			}
		}

		$exists_in_month = ($di_bulan !== null);
		if (!$exists_in_month && count($rows) > 0 && count($rows_lain_bulan) === 0) {
			$exists_in_month = true;
		}

		$rows_tampil = $rows_lain_bulan;
		$show_referensi_modal = (!$exists_in_month && count($rows_tampil) > 0);

		echo json_encode(array(
			'success' => true,
			'exists_in_month' => $exists_in_month,
			'exists_in_system' => (count($rows) > 0),
			'show_referensi_modal' => $show_referensi_modal,
			'bulan_label' => $tgl['bulan_label'],
			'data_in_month' => $di_bulan ? array(
				'id' => isset($di_bulan->id) ? (int) $di_bulan->id : 0,
				'uuid_barang' => $di_bulan->uuid_barang,
				'kode_barang' => isset($di_bulan->kode_barang) ? $di_bulan->kode_barang : '',
				'nama_barang' => $di_bulan->nama_barang,
				'satuan' => $di_bulan->satuan,
				'harga_satuan' => $di_bulan->harga_satuan,
				'tanggal_beli' => isset($di_bulan->tanggal_beli) ? $di_bulan->tanggal_beli : '',
			) : null,
			'data' => $rows_tampil,
			'total_referensi' => count($rows_tampil),
			'message' => ($exists_in_month)
				? 'Nama barang sudah ada di persediaan bulan ' . $tgl['bulan_label'] . '.'
				: (($show_referensi_modal)
					? 'Nama barang sudah ada di sistem (bulan lain). Pilih dan gunakan salah satu referensi di daftar, atau lanjutkan isian manual.'
					: 'Nama barang belum ada di sistem (bulan ' . $tgl['bulan_label'] . ').'),
		));
	}

	public function create_action_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json');

		$this->load->helper('pembelian_persediaan');

		$tanggal_po = trim((string) $this->input->post('tanggal_po', TRUE));
		if ($tanggal_po === '') {
			echo json_encode(array(
				'success' => false,
				'message' => 'Silakan pilih Tgl PO di halaman pembelian terlebih dahulu (datepicker tanggal PO).'
			));
			return;
		}

		if (pembelian_parse_tanggal_po($tanggal_po) === false) {
			echo json_encode(array(
				'success' => false,
				'message' => 'Format Tgl PO tidak valid. Silakan pilih tanggal dari datepicker.'
			));
			return;
		}

		$tgl = pembelian_sync_filter_bulan_from_tanggal_po($this, $tanggal_po);

		$nama_barang = pembelian_normalize_nama_barang($this->input->post('nama_barang', TRUE));
		$kategori = trim((string) $this->input->post('kategori', TRUE));
		$kode_barang = pembelian_kode_barang_opsional($nama_barang, $this->input->post('kode_barang', TRUE));

		if ($nama_barang === '') {
			echo json_encode(array(
				'success' => false,
				'message' => 'Nama barang wajib diisi.'
			));
			return;
		}

		$uuid_barang_baru = str_replace('-', '', $this->db->query("SELECT REPLACE(UUID(),'-','') AS u")->row()->u);
		$hpp_raw = trim((string) $this->input->post('harga_satuan', TRUE));
		$hpp_baru = preg_replace('/[^0-9]/', '', str_replace('.', '', $hpp_raw));
		if ($hpp_baru === '') {
			$hpp_baru = '0';
		}

		$data_persediaan = array(
			'tanggal' => date('Y-m-d H:i:s'),
			'tanggal_beli' => $tgl['awal_bulan'],
			'uuid_barang' => $uuid_barang_baru,
			'kode' => $kode_barang,
			'namabarang' => $nama_barang,
			'satuan' => $this->input->post('satuan', TRUE),
			'hpp' => $hpp_baru !== '' ? $hpp_baru : 0,
			'sa' => 0,
			'beli' => 0,
			'total_10' => 0,
			'nilai_persediaan' => 0,
		);
		if ($kategori !== '' && $this->db->field_exists('kategori', 'persediaan')) {
			$data_persediaan['kategori'] = $kategori;
		}

		$id_persediaan = $this->Persediaan_model->insert_produk_baru($data_persediaan);
		$row_persediaan = $this->Persediaan_model->get_by_id($id_persediaan);

		$row = (object) array(
			'uuid_barang' => $row_persediaan && !empty($row_persediaan->uuid_barang) ? $row_persediaan->uuid_barang : ($row_persediaan ? $row_persediaan->uuid_persediaan : $uuid_barang_baru),
			'kode_barang' => $kode_barang,
			'nama_barang' => $nama_barang,
			'satuan' => $this->input->post('satuan', TRUE),
			'kategori' => $kategori,
			'harga_satuan' => $hpp_baru,
		);

		echo json_encode(array(
			'success' => true,
			'message' => 'Barang berhasil ditambahkan ke persediaan bulan ' . $tgl['bulan_label']
				. ' (tanggal beli: ' . $tgl['awal_bulan'] . ').',
			'bulan_label' => $tgl['bulan_label'],
			'tanggal_beli' => $tgl['awal_bulan'],
			'data' => $row
		));
	}

	public function add_kategori_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json');

		$kategori = trim((string) $this->input->post('kategori', TRUE));
		if ($kategori === '') {
			echo json_encode(array('success' => false, 'message' => 'Kategori wajib diisi.'));
			return;
		}

		$existing = $this->_find_kategori_existing_pembelian($kategori);
		if ($existing) {
			$kategoriTersimpan = isset($existing->kategori) ? trim($existing->kategori) : $kategori;
			echo json_encode(array(
				'success' => false,
				'exists' => true,
				'duplicate' => true,
				'message' => 'Kategori sudah ada di sistem, silahkan digunakan.',
				'data' => array('kategori' => $kategoriTersimpan)
			));
			return;
		}

		if ($this->db->table_exists('sys_kategori_barang')) {
			$this->db->set('uuid_kategori', "replace(uuid(),'-','')", FALSE);
			$this->db->set('kategori', $kategori);
			$this->db->insert('sys_kategori_barang');
			$id = $this->db->insert_id();
			$newRow = $this->db->select('id, uuid_kategori, kategori')->where('id', $id)->get('sys_kategori_barang')->row();
			echo json_encode(array(
				'success' => true,
				'message' => 'Kategori berhasil disimpan dan siap digunakan.',
				'data' => array(
					'kategori' => $newRow ? $newRow->kategori : $kategori,
					'uuid_kategori' => $newRow && isset($newRow->uuid_kategori) ? $newRow->uuid_kategori : null
				)
			));
			return;
		}

		if ($this->db->field_exists('kategori', 'persediaan')) {
			echo json_encode(array(
				'success' => true,
				'message' => 'Kategori siap digunakan. Simpan data barang untuk menyimpan ke persediaan.',
				'data' => array('kategori' => $kategori)
			));
			return;
		}

		echo json_encode(array('success' => false, 'message' => 'Tabel kategori tidak tersedia di sistem.'));
	}

	private function _get_kategori_barang_options_pembelian()
	{
		if ($this->db->table_exists('sys_kategori_barang')) {
			return $this->db->select('id, uuid_kategori, kategori')
				->from('sys_kategori_barang')
				->where('TRIM(kategori) <>', '')
				->order_by('kategori', 'ASC')
				->get()
				->result();
		}
		if ($this->db->field_exists('kategori', 'persediaan')) {
			return $this->db->query(
				"SELECT `kategori` FROM `persediaan` WHERE `kategori` IS NOT NULL AND TRIM(`kategori`) <> '' GROUP BY `kategori` ORDER BY `kategori` ASC"
			)->result();
		}

		return array();
	}

	private function _find_kategori_existing_pembelian($kategori)
	{
		$kategoriKey = strtolower(trim($kategori));
		if ($kategoriKey === '') {
			return null;
		}

		if ($this->db->table_exists('sys_kategori_barang')) {
			$row = $this->db->query(
				"SELECT `id`, `uuid_kategori`, `kategori` FROM `sys_kategori_barang` WHERE TRIM(`kategori`) <> '' AND LOWER(TRIM(`kategori`)) = ? LIMIT 1",
				array($kategoriKey)
			)->row();
			if ($row) {
				return $row;
			}
		}

		if ($this->db->field_exists('kategori', 'persediaan')) {
			$row = $this->db->query(
				"SELECT `kategori` FROM `persediaan` WHERE TRIM(`kategori`) <> '' AND LOWER(TRIM(`kategori`)) = ? LIMIT 1",
				array($kategoriKey)
			)->row();
			if ($row) {
				return $row;
			}
		}

		return null;
	}

	/**
	 * Jalankan migrasi index database untuk mempercepat proses Generate & Recalculate.
	 * Akses: https://anekadharma.my.id/index.php/persediaan/migrasi_index
	 */
	public function migrasi_index()
	{
		@set_time_limit(300);
		@ini_set('memory_limit', '256M');

		if (!$this->persediaan_user_can_generate()) {
			show_error('Akses ditolak. Hanya untuk admin.', 403);
			return;
		}

		$this->load->helper('persediaan_perbaikan_indexes');
		$result = persediaan_perbaikan_tambah_indexes($this);

		header('Content-Type: text/html; charset=UTF-8');
		echo '<!doctype html><html><head><meta charset="utf-8"><title>Migrasi Index Database</title>';
		echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">';
		echo '</head><body class="p-4"><div class="container" style="max-width:720px;">';
		echo '<h3>Migrasi Index Database Persediaan</h3>';
		echo '<div class="alert alert-info">';
		echo '<strong>' . (int) $result['added'] . '</strong> index baru ditambahkan dari <strong>' . (int) $result['total'] . '</strong> total.';
		echo '</div>';

		if (!empty($result['errors'])) {
			echo '<div class="alert alert-warning"><ul>';
			foreach ($result['errors'] as $e) {
				echo '<li>' . htmlspecialchars($e) . '</li>';
			}
			echo '</ul></div>';
		}

		echo '<a href="' . site_url('persediaan') . '" class="btn btn-primary">Kembali ke Persediaan</a>';
		echo '</div></body></html>';
	}

	/**
	 * AJAX: perbaiki batch penjualan yang stuck dengan limit lebih kecil.
	 */
	public function ajax_generate_v2_batch_patch()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '1024M');
		@ignore_user_abort(true);

		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (!$this->persediaan_user_can_generate()) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => $this->persediaan_restricted_access_message('Generate batch'),
			));
			return;
		}

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Format bulan tidak valid (YYYY-MM).',
			));
			return;
		}

		$offset = max(0, (int) $this->input->get_post('offset', TRUE));
		$limit = (int) $this->input->get_post('limit', TRUE);
		if ($limit < 1 || $limit > 200) {
			$limit = 20; // Limit lebih kecil untuk mencegah timeout
		}
		$start = ($this->input->get_post('start', TRUE) === '1');

		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;

		try {
			$result = persediaan_generate_v2_batch($this, $bulan, $offset, $limit, $start);

			// Tambahkan info eksekusi
			if (!isset($result['execution_info'])) {
				$result['execution_info'] = array(
					'limit' => $limit,
					'offset' => $offset,
					'batch_limit_small' => true,
				);
			}

			$this->db->db_debug = $db_debug;
			persediaan_ajax_json_output($this, $result);
		} catch (Exception $e) {
			$this->db->db_debug = $db_debug;
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Error: ' . $e->getMessage(),
			));
		} catch (Throwable $e) {
			$this->db->db_debug = $db_debug;
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Error: ' . $e->getMessage(),
			));
		}
	}
}

/* End of file Persediaan.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2024-10-23 04:04:45 */
/* http://harviacode.com */