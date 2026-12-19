<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Tbl_pembelian extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		is_login();
		$this->load->model(array('Tbl_pembelian_model', 'Tbl_penjualan_model', 'Tbl_pembelian_pengajuan_bayar_model', 'User_model', 'Sys_bank_model', 'Sys_status_transaksi_model', 'Tbl_penjualan_pembayaran_model', 'Tbl_pembelian_pecah_satuan_model', 'Sys_kode_akun_model', 'Sys_unit_model', 'Persediaan_model', 'Tbl_kas_kecil_model', 'Buku_besar_model', 'Tbl_penjualan_accounting_pembayaran_model', 'Tbl_penjualan_accounting_model'));
		$this->load->library('form_validation');
		$this->load->library('datatables');
		$this->load->library('Pdf');
		$this->load->helper(array('nominal'));
	}


	public function update_uuidpersediaan_pembelian()
	{



		// LOOP TABEL PEMBELIAN
		foreach ($this->Tbl_pembelian_model->get_all() as $list_data) {

			// Cek uuid_persediaan berdasarkan uuid_spop dan uuid_barang , kemudian update field uuid_persediaan tbl_pembelian dari tabel persediaan

			echo $list_data->id;
			echo " , ";
			echo $list_data->uuid_barang;
			echo " , ";
			echo $list_data->uraian;
			echo " , ";
			echo "<br/>";
			echo "<br/>";

			$Data_persediaan = $this->Persediaan_model->get_by_uuidspop_uuid_barang($list_data->uuid_spop, $list_data->uuid_barang);
			print_r($Data_persediaan);
			print_r("<br/>");
			print_r("<br/>");
			echo $Data_persediaan->id;
			echo " , ";
			echo $Data_persediaan->uuid_persediaan;
			echo " , ";

			// Update field uuid_persediaan dan id_persediaan di tabel tbl_pembelian

			$data = array(
				'uuid_persediaan' => $Data_persediaan->uuid_persediaan,
				'id_persediaan_barang' => $Data_persediaan->id,
			);

			$this->Tbl_pembelian_model->update($list_data->id, $data);


			print_r("<br/>");
			print_r("<br/>");
			print_r("<br/>");

			// if ($list_data->id == 3) {
			// 	die;
			// }
		}
	}

	public function index_BU()
	{
		$this->load->view('anekadharma/tbl_pembelian/tbl_pembelian_list');
	}


	public function json()
	{
		header('Content-Type: application/json');
		echo $this->Tbl_pembelian_model->json();
	}

	public function index()
	{
		list($Get_date_awal, $Get_date_akhir, $disp_awal, $disp_akhir) = $this->_resolve_pembelian_filter_dates();
		$Tbl_pembelian = $this->_get_pembelian_between($Get_date_awal, $Get_date_akhir);
		$this->_set_filter_session_pembelian($Get_date_awal, $Get_date_akhir, $Tbl_pembelian, $disp_awal, $disp_akhir);

		$data = $this->_pembelian_list_data_payload($Tbl_pembelian, $Get_date_awal, $Get_date_akhir);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list', $data);
	}


	public function cari_between_date()
	{
		if (strtoupper($this->input->server('REQUEST_METHOD')) === 'POST') {
			$tgl_awal_raw = $this->input->post('tgl_awal', TRUE);
			$tgl_akhir_raw = $this->input->post('tgl_akhir', TRUE);
			if (!empty($tgl_awal_raw) && !empty($tgl_akhir_raw)) {
				$qs = '?tgl_awal=' . rawurlencode($tgl_awal_raw) . '&tgl_akhir=' . rawurlencode($tgl_akhir_raw);
				redirect(site_url('tbl_pembelian/cari_between_date' . $qs));
				return;
			}
		}

		$tgl_awal_get = $this->input->get('tgl_awal', TRUE);
		$tgl_akhir_get = $this->input->get('tgl_akhir', TRUE);
		if (empty($tgl_awal_get) || empty($tgl_akhir_get)) {
			$disp_awal = $this->session->userdata('filter_tbl_pembelian_tgl_awal_display');
			$disp_akhir = $this->session->userdata('filter_tbl_pembelian_tgl_akhir_display');
			if (!empty($disp_awal) && !empty($disp_akhir)) {
				$qs = '?tgl_awal=' . rawurlencode($disp_awal) . '&tgl_akhir=' . rawurlencode($disp_akhir);
				redirect(site_url('tbl_pembelian/cari_between_date' . $qs));
				return;
			}
		}

		list($Get_date_awal, $Get_date_akhir, $disp_awal, $disp_akhir) = $this->_resolve_pembelian_filter_dates();
		$Tbl_pembelian = $this->_get_pembelian_between($Get_date_awal, $Get_date_akhir);
		$this->_set_filter_session_pembelian($Get_date_awal, $Get_date_akhir, $Tbl_pembelian, $disp_awal, $disp_akhir);

		$data = $this->_pembelian_list_data_payload($Tbl_pembelian, $Get_date_awal, $Get_date_akhir);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list', $data);
	}

	private function _pembelian_user_can_view_verifikasi()
	{
		$email = strtolower(trim((string) $this->session->userdata('sess_email_user')));
		return $email === 'iwanesia.id@gmail.com';
	}

	private function _get_pembelian_active_tab($can_view_verifikasi, $can_scan = false)
	{
		$allowed = array('tab-pembelian-data');
		if (!$can_view_verifikasi) {
			if ($can_scan) {
				$allowed[] = 'tab-kode-barang';
			}
		} else {
			$allowed[] = 'tab-pembelian-verifikasi';
			$allowed[] = 'tab-kode-barang';
		}
		$tab = trim((string) $this->input->get_post('pembelian_active_tab', TRUE));
		if ($tab === '' || !in_array($tab, $allowed, true)) {
			$tab = trim((string) $this->session->userdata('filter_tbl_pembelian_active_tab'));
		}
		if ($tab === '' || !in_array($tab, $allowed, true)) {
			$tab = 'tab-pembelian-data';
		}
		$this->session->set_userdata('filter_tbl_pembelian_active_tab', $tab);
		return $tab;
	}

	private function _pembelian_list_data_payload($Tbl_pembelian_data, $Get_date_awal, $Get_date_akhir)
	{
		$can_view_verifikasi = $this->_pembelian_user_can_view_verifikasi();
		$belum_display = array();
		$manual_display = array();
		$otomatis_display = array();
		$sync_info = array();

		if ($can_view_verifikasi) {
			$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));
			tbl_pembelian_ensure_refered_manual_audit_columns($this, 'tbl_pembelian');

			$sync_info = tbl_pembelian_sync_verified_persediaan_range($this, $Get_date_awal, $Get_date_akhir, 'tbl_pembelian');
			$Tbl_pembelian_data = $this->_get_pembelian_between($Get_date_awal, $Get_date_akhir);

			$belum = tbl_penjualan_filter_belum_verified_persediaan($Tbl_pembelian_data);
			$manual = tbl_penjualan_filter_manual_verified_persediaan($Tbl_pembelian_data);
			$otomatis = tbl_penjualan_filter_auto_verified_persediaan($Tbl_pembelian_data);

			$belum_display = tbl_pembelian_enrich_belum_persediaan_display_rows($this, $belum, $Get_date_awal, $Get_date_akhir, 'tbl_pembelian');
			$manual_display = tbl_pembelian_enrich_verified_persediaan_display_rows($manual, 'manual');
			$otomatis_display = tbl_pembelian_enrich_verified_persediaan_display_rows($otomatis, 'auto');
		}

		$bulan_referensi = '';
		$ts_bulan = strtotime($Get_date_awal);
		if ($ts_bulan !== false) {
			$bulan_referensi = date('Y-m', $ts_bulan);
		}

		$rekap_kode_barang = array(
			'jumlah_sudah_kode' => 0,
			'jumlah_belum_kode' => 0,
			'total_record' => 0,
			'last_calculated_at' => '',
		);
		try {
			$this->_ensure_rekap_kode_barang_table();
			$rekap_row = $this->db->select(
				'jumlah_sudah_kode, jumlah_belum_kode, total_record, last_calculated_at'
			)->where('id', 1)->limit(1)->get('rekap_kode_barang')->row();
			if ($rekap_row) {
				$rekap_kode_barang = array(
					'jumlah_sudah_kode' => (int) $rekap_row->jumlah_sudah_kode,
					'jumlah_belum_kode' => (int) $rekap_row->jumlah_belum_kode,
					'total_record' => (int) $rekap_row->total_record,
					'last_calculated_at' => (string) $rekap_row->last_calculated_at,
				);
			}
		} catch (Throwable $e) {
			log_message('error', 'Ringkasan kode barang gagal dimuat: ' . $e->getMessage());
		}

		return array(
			'Tbl_pembelian_data' => $Tbl_pembelian_data,
			'Tbl_pembelian_data_belum_persediaan' => $belum_display,
			'Tbl_pembelian_data_persediaan_manual' => $manual_display,
			'Tbl_pembelian_data_persediaan_otomatis' => $otomatis_display,
			'pembelian_can_view_verifikasi' => $can_view_verifikasi,
			'pembelian_count_belum_persediaan' => count($belum_display),
			'pembelian_count_persediaan_manual' => count($manual_display),
			'pembelian_count_persediaan_otomatis' => count($otomatis_display),
			'pembelian_verified_sync' => $sync_info,
			'pembelian_bulan_referensi' => $bulan_referensi,
			'pembelian_tabel_referensi' => 'tbl_pembelian',
			'pembelian_want_jasa_referensi' => false,
			'url_pembelian_referensi_list' => site_url('Tbl_pembelian/ajax_pembelian_referensi_persediaan_list'),
			'url_pembelian_referensi_apply' => site_url('Tbl_pembelian/ajax_pembelian_referensi_persediaan_apply'),
			'rekap_kode_barang' => $rekap_kode_barang,
			'pembelian_active_tab' => $this->_get_pembelian_active_tab($can_view_verifikasi, $this->_pembelian_user_can_scan()),
			'date_awal' => $Get_date_awal,
			'date_akhir' => $Get_date_akhir,
			'start' => 0,
		);
	}

	public function ajax_pembelian_referensi_persediaan_list()
	{
		$this->output->set_content_type('application/json');
		if (!$this->_pembelian_user_can_view_verifikasi()) {
			$this->output->set_status_header(403);
			echo json_encode(array('ok' => false, 'message' => 'Data Verifikasi hanya tersedia untuk iwanesia.id@gmail.com.'));
			return;
		}
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			echo json_encode(array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$want_jasa = ((string) $this->input->get_post('want_jasa', TRUE) === '1');
		$rows = persediaan_referensi_penjualan_load_rows_bulan($this, $bulan, $want_jasa);
		$out = array();
		foreach ($rows as $r) {
			$out[] = persediaan_referensi_penjualan_row_payload($r);
		}

		echo json_encode(array(
			'ok' => true,
			'rows' => $out,
			'count' => count($out),
			'bulan' => $bulan,
		));
	}

	public function ajax_pembelian_referensi_persediaan_apply()
	{
		$this->output->set_content_type('application/json');
		if (!$this->_pembelian_user_can_view_verifikasi()) {
			$this->output->set_status_header(403);
			echo json_encode(array('ok' => false, 'message' => 'Data Verifikasi hanya tersedia untuk iwanesia.id@gmail.com.'));
			return;
		}
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (strtolower($this->input->method()) !== 'post') {
			echo json_encode(array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		$id_pembelian = (int) $this->input->post('id_pembelian', TRUE);
		$id_persediaan = (int) $this->input->post('id_persediaan', TRUE);
		$jumlah = trim((string) $this->input->post('jumlah', TRUE));
		$force = ((string) $this->input->post('force', TRUE) === '1');
		$tabel = tbl_pembelian_resolve_table($this->input->post('tabel', TRUE));

		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			echo json_encode(array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$result = persediaan_gen_v2_referensi_pembelian_update_persediaan_only(
			$this,
			$bulan,
			$id_pembelian,
			$id_persediaan,
			$tabel,
			($jumlah === '' ? null : $jumlah),
			$force
		);
		echo json_encode($result);
	}

	private function _set_filter_session_pembelian($date_awal, $date_akhir, $rows = null, $tgl_awal_display = null, $tgl_akhir_display = null)
	{
		$this->session->set_userdata('filter_tbl_pembelian_date_awal', $date_awal);
		$this->session->set_userdata('filter_tbl_pembelian_date_akhir', $date_akhir);
		if ($tgl_awal_display !== null && $tgl_akhir_display !== null) {
			$this->session->set_userdata('filter_tbl_pembelian_tgl_awal_display', $tgl_awal_display);
			$this->session->set_userdata('filter_tbl_pembelian_tgl_akhir_display', $tgl_akhir_display);
		}
		if ($rows !== null) {
			$this->session->set_userdata('filter_tbl_pembelian_ids', $this->_collect_row_ids($rows));
		}
	}

	/**
	 * @return array [sql_awal, sql_akhir, tampil_awal, tampil_akhir]
	 */
	private function _resolve_pembelian_filter_dates()
	{
		$tgl_awal_in = $this->input->get_post('tgl_awal', TRUE);
		$tgl_akhir_in = $this->input->get_post('tgl_akhir', TRUE);
		if (!empty($tgl_awal_in) && !empty($tgl_akhir_in)) {
			list($awal, $akhir) = $this->_parse_cari_between_dates($tgl_awal_in, $tgl_akhir_in);
			$this->_set_filter_session_pembelian($awal, $akhir, null, $tgl_awal_in, $tgl_akhir_in);
			return array($awal, $akhir, $tgl_awal_in, $tgl_akhir_in);
		}

		$awal = $this->session->userdata('filter_tbl_pembelian_date_awal');
		$akhir = $this->session->userdata('filter_tbl_pembelian_date_akhir');
		$disp_awal = $this->session->userdata('filter_tbl_pembelian_tgl_awal_display');
		$disp_akhir = $this->session->userdata('filter_tbl_pembelian_tgl_akhir_display');
		if ($awal && $akhir) {
			if (!$disp_awal) {
				$disp_awal = date('d-m-Y', strtotime($awal));
				$disp_akhir = date('d-m-Y', strtotime($akhir));
			}
			return array($awal, $akhir, $disp_awal, $disp_akhir);
		}

		$awal = date('Y-m-01 00:00:00');
		$akhir = date('Y-m-t 23:59:59');
		$disp_awal = date('d-m-Y', strtotime($awal));
		$disp_akhir = date('d-m-Y', strtotime($akhir));
		$this->_set_filter_session_pembelian($awal, $akhir, null, $disp_awal, $disp_akhir);
		return array($awal, $akhir, $disp_awal, $disp_akhir);
	}

	private function _get_pembelian_between($date_awal, $date_akhir)
	{
		if ($this->db->field_exists('kategori', 'persediaan')) {
			$kategori_sql = "(SELECT p.kategori FROM persediaan p WHERE
				(COALESCE(tbl_pembelian.id_persediaan_barang, 0) > 0 AND p.id = tbl_pembelian.id_persediaan_barang)
				OR (COALESCE(tbl_pembelian.id_persediaan_barang, 0) = 0 AND TRIM(COALESCE(tbl_pembelian.uuid_persediaan, '')) <> '' AND p.uuid_persediaan = tbl_pembelian.uuid_persediaan)
				OR (COALESCE(tbl_pembelian.id_persediaan_barang, 0) = 0 AND TRIM(COALESCE(tbl_pembelian.uuid_persediaan, '')) = '' AND TRIM(COALESCE(tbl_pembelian.uuid_barang, '')) <> '' AND p.uuid_barang = tbl_pembelian.uuid_barang)
				ORDER BY CASE WHEN p.id = tbl_pembelian.id_persediaan_barang THEN 0 ELSE 1 END, p.id DESC
				LIMIT 1) AS kategori";
		} else {
			$kategori_sql = "'' AS kategori";
		}

		$sql = "SELECT tbl_pembelian.*, {$kategori_sql}
			FROM `tbl_pembelian`
			WHERE `tgl_po` BETWEEN '$date_awal' AND '$date_akhir'
			ORDER BY `tgl_po`, `spop`, `id`";
		return $this->db->query($sql)->result();
	}

	/**
	 * Data barang/jasa dari persediaan (filter bulan sesuai datepicker list pembelian).
	 */
	private function _get_barang_dari_persediaan($uuid_barang)
	{
		$this->load->helper('pembelian_persediaan');
		return pembelian_get_barang_by_uuid($this, $uuid_barang);
	}

	private function _ensure_filter_bulan_pembelian_session()
	{
		if (!$this->session->userdata('filter_tbl_pembelian_date_awal')) {
			$this->_set_filter_session_pembelian(date('Y-m-01 00:00:00'), date('Y-m-t 23:59:59'), null);
		}
	}

	private function _collect_row_ids($rows)
	{
		$ids = array();
		foreach ($rows as $row) {
			if (isset($row->id)) {
				$ids[] = (int) $row->id;
			}
		}
		return $ids;
	}

	private function _parse_cari_between_dates($tgl_awal_input, $tgl_akhir_input)
	{
		$this->load->helper('pembelian_persediaan');

		$ts_awal = pembelian_parse_tanggal_po($tgl_awal_input);
		if ($ts_awal === false) {
			$ts_awal = strtotime(str_replace('/', '-', trim((string) $tgl_awal_input)));
		}

		$ts_akhir = pembelian_parse_tanggal_po($tgl_akhir_input);
		if ($ts_akhir === false) {
			$ts_akhir = strtotime(str_replace('/', '-', trim((string) $tgl_akhir_input)));
		}

		if ($ts_awal === false || date('Y', $ts_awal) < 2020) {
			$Get_date_awal = date('Y-m-d 00:00:00', strtotime('-1 day'));
		} else {
			$Get_date_awal = date('Y-m-d 00:00:00', $ts_awal);
		}

		if ($ts_akhir === false || date('Y', $ts_akhir) < 2020) {
			$Get_date_akhir = date('Y-m-d 23:59:59');
		} else {
			$Get_date_akhir = date('Y-m-d 23:59:59', $ts_akhir);
		}

		return array($Get_date_awal, $Get_date_akhir);
	}

	private function _parse_decimal_db($val)
	{
		$s = trim((string) $val);
		if ($s === '') {
			return 0;
		}
		$s = preg_replace('/\s+/', '', $s);
		if (strpos($s, ',') !== false && strpos($s, '.') !== false) {
			$s = str_replace('.', '', $s);
			$s = str_replace(',', '.', $s);
		} elseif (strpos($s, ',') !== false) {
			$s = str_replace(',', '.', $s);
		}
		$s = preg_replace('/[^0-9\.\-]/', '', $s);
		if ($s === '' || $s === '-' || $s === '.') {
			return 0;
		}
		return (float) $s;
	}

	private function _parse_qty_db($val)
	{
		$qty = $this->_parse_decimal_db($val);
		if ($qty < 0) {
			$qty = 0;
		}
		return $qty;
	}

	private function _build_persediaan_from_pembelian_row($row)
	{
		$jumlah = $this->_parse_qty_db(isset($row->jumlah) ? $row->jumlah : 0);
		$hpp = $this->_parse_decimal_db(isset($row->harga_satuan) ? $row->harga_satuan : 0);
		$nilai = $jumlah * $hpp;
		$tsPo = strtotime((string) (isset($row->tgl_po) ? $row->tgl_po : ''));
		$tanggalTransaksi = $tsPo ? date('Y-m-d', $tsPo) : date('Y-m-d');
		$tanggalBeli = $tsPo ? date('Y-m-01', $tsPo) : date('Y-m-01');

		$data = array(
			'tanggal' => $tanggalTransaksi,
			'tanggal_beli' => $tanggalBeli,
			'uuid_barang' => isset($row->uuid_barang) ? $row->uuid_barang : '',
			'namabarang' => isset($row->uraian) ? $row->uraian : '',
			'satuan' => isset($row->satuan) ? $row->satuan : '',
			'hpp' => $hpp,
			'sa' => $jumlah,
			'uuid_spop' => isset($row->uuid_spop) ? $row->uuid_spop : '',
			'spop' => isset($row->spop) ? $row->spop : '',
			'beli' => $jumlah,
			'total_10' => $jumlah,
			'nilai_persediaan' => $nilai,
		);

		$kode_barang = trim((string) (isset($row->kode_barang) ? $row->kode_barang : ''));
		if ($kode_barang !== '' && $this->db->field_exists('kode', 'persediaan')) {
			$data['kode'] = $kode_barang;
		}

		return $data;
	}

	private function _sum_total_beli_by_link($id_persediaan, $uuid_persediaan)
	{
		$id_persediaan = (int) $id_persediaan;
		$uuid_persediaan = trim((string) $uuid_persediaan);

		if ($id_persediaan <= 0 && $uuid_persediaan === '') {
			return 0;
		}

		$this->db->select('jumlah');
		$this->db->from('tbl_pembelian');
		if ($id_persediaan > 0 && $uuid_persediaan !== '') {
			$this->db->group_start();
			$this->db->where('id_persediaan_barang', $id_persediaan);
			$this->db->or_where('uuid_persediaan', $uuid_persediaan);
			$this->db->group_end();
		} elseif ($id_persediaan > 0) {
			$this->db->where('id_persediaan_barang', $id_persediaan);
		} else {
			$this->db->where('uuid_persediaan', $uuid_persediaan);
		}

		$rows = $this->db->get()->result();
		$total = 0;
		foreach ($rows as $r) {
			$total += $this->_parse_qty_db(isset($r->jumlah) ? $r->jumlah : 0);
		}

		return $total;
	}

	private function _sync_persediaan_for_pembelian_id($id_pembelian)
	{
		$id_pembelian = (int) $id_pembelian;
		if ($id_pembelian <= 0) {
			return false;
		}

		$row = $this->Tbl_pembelian_model->get_by_id($id_pembelian);
		if (!$row) {
			return false;
		}

		$data_persediaan = $this->_build_persediaan_from_pembelian_row($row);
		$id_persediaan = isset($row->id_persediaan_barang) ? (int) $row->id_persediaan_barang : 0;

		if ($id_persediaan > 0) {
			$existing = $this->Persediaan_model->get_by_id($id_persediaan);
			if ($existing) {
				$uuid_persediaan = isset($existing->uuid_persediaan) ? (string) $existing->uuid_persediaan : '';
				if ($uuid_persediaan === '') {
					$uuid_persediaan = isset($row->uuid_persediaan) ? (string) $row->uuid_persediaan : '';
				}
				$total_beli = $this->_sum_total_beli_by_link($id_persediaan, $uuid_persediaan);
				if ($total_beli > 0) {
					$data_persediaan['beli'] = $total_beli;
				}
				$this->Persediaan_model->update($id_persediaan, $data_persediaan);
				if ($uuid_persediaan !== '') {
					$this->Tbl_pembelian_model->update($id_pembelian, array(
						'id_persediaan_barang' => $id_persediaan,
						'uuid_persediaan' => $uuid_persediaan,
					));
				}
				return true;
			}
		}

		$new_id_persediaan = $this->Persediaan_model->insert_produk_baru($data_persediaan);
		$new_uuid_persediaan = '';
		if ($new_id_persediaan > 0) {
			$new_row = $this->Persediaan_model->get_by_id($new_id_persediaan);
			if ($new_row && !empty($new_row->uuid_persediaan)) {
				$new_uuid_persediaan = (string) $new_row->uuid_persediaan;
			}
			$total_beli = $this->_sum_total_beli_by_link($new_id_persediaan, $new_uuid_persediaan);
			if ($total_beli > 0) {
				$this->Persediaan_model->update($new_id_persediaan, array('beli' => $total_beli));
			}
		}

		$this->Tbl_pembelian_model->update($id_pembelian, array(
			'id_persediaan_barang' => $new_id_persediaan,
			'uuid_persediaan' => $new_uuid_persediaan,
		));

		return ($new_id_persediaan > 0);
	}

	private function _delete_linked_persediaan_by_pembelian_row($row)
	{
		if (!$row) {
			return;
		}

		$id_persediaan = isset($row->id_persediaan_barang) ? (int) $row->id_persediaan_barang : 0;
		if ($id_persediaan > 0) {
			$this->Persediaan_model->delete($id_persediaan);
			return;
		}

		$uuid_persediaan = isset($row->uuid_persediaan) ? trim((string) $row->uuid_persediaan) : '';
		if ($uuid_persediaan !== '') {
			$pers = $this->Persediaan_model->get_by_uuid_persediaan($uuid_persediaan);
			if ($pers && isset($pers->id)) {
				$this->Persediaan_model->delete((int) $pers->id);
			}
		}
	}

	private function _get_pembelian_rows_for_excel_by_ids(array $ids, $preserve_request_order = false)
	{
		$ids = array_values(array_filter(array_map('intval', $ids)));
		if (empty($ids)) {
			return array();
		}

		$this->db->from('tbl_pembelian');
		$this->db->where_in('id', $ids);
		$rows = $this->db->get()->result();

		if (!$preserve_request_order) {
			usort($rows, function ($a, $b) {
				$c = strcmp((string) $a->tgl_po, (string) $b->tgl_po);
				if ($c !== 0) {
					return $c;
				}
				$c = strcmp((string) $a->spop, (string) $b->spop);
				if ($c !== 0) {
					return $c;
				}
				return (int) $a->id - (int) $b->id;
			});
			return $rows;
		}

		$map = array();
		foreach ($rows as $row) {
			$map[(int) $row->id] = $row;
		}

		$ordered = array();
		foreach ($ids as $id) {
			if (isset($map[$id])) {
				$ordered[] = $map[$id];
			}
		}

		return $ordered;
	}

	private function _get_pembelian_rows_for_excel($Get_date_awal, $Get_date_akhir)
	{
		$sql = 'SELECT * FROM `tbl_pembelian` WHERE `tgl_po` BETWEEN '
			. $this->db->escape($Get_date_awal) . ' AND '
			. $this->db->escape($Get_date_akhir)
			. ' ORDER BY `tgl_po`,`spop`,`id`';

		return $this->db->query($sql)->result();
	}


	public function stock($uuid_gudang = null)
	{
		unset($uuid_gudang);
		$data = $this->_get_stock_persediaan_view_data();
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/stock/adminlte310_stock_barang', $data);
	}

	/**
	 * Data tampilan stock persediaan per bulan (sama logika filter dengan tab Persediaan).
	 */
	private function _get_stock_persediaan_view_data()
	{
		$this->load->helper(array('persediaan_display', 'pembelian_persediaan'));

		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = trim((string) $this->input->get('bulan_persediaan', TRUE));
		}
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		return array(
			'Persediaan_data' => $this->_get_persediaan_by_bulan_stock($bulan),
			'action_cari' => site_url('Tbl_pembelian/stock'),
			'bulan_persediaan_selected' => $bulan,
			'url_excel_stock' => site_url('Tbl_pembelian/excel_stock'),
		);
	}

	private function _get_persediaan_by_bulan_stock($bulan)
	{
		$bulan = trim((string) $bulan);
		if ($bulan === '') {
			$rows = persediaan_export_sort_rows_by_namabarang($this->Persediaan_model->get_all(), 'namabarang');
			return $this->_filter_stock_persediaan_rows($rows);
		}

		$ts = strtotime($bulan . '-01');
		if ($ts === false) {
			$rows = persediaan_export_sort_rows_by_namabarang(
				$this->Persediaan_model->get_by_year_month($bulan),
				'namabarang'
			);
			return $this->_filter_stock_persediaan_rows($rows);
		}

		$tanggal_beli = date('Y-m-01', $ts);
		$rows = $this->db->query(
			"SELECT * FROM `persediaan` WHERE `tanggal_beli`=? ORDER BY `namabarang` ASC, `id` ASC",
			array($tanggal_beli)
		)->result();

		if (count($rows) > 0) {
			return $this->_filter_stock_persediaan_rows(
				persediaan_export_sort_rows_by_namabarang($rows, 'namabarang')
			);
		}

		return $this->_filter_stock_persediaan_rows(
			persediaan_export_sort_rows_by_namabarang(
				$this->Persediaan_model->get_by_year_month($bulan),
				'namabarang'
			)
		);
	}

	/**
	 * Stock: tampilkan baris jika sa, beli, atau total_10 ada nilai (> 0).
	 */
	private function _stock_persediaan_row_layak_tampil($row)
	{
		$sa = persediaan_parse_angka(isset($row->sa) ? $row->sa : 0);
		$beli = persediaan_parse_angka(isset($row->beli) ? $row->beli : 0);
		$total_10 = persediaan_parse_angka(isset($row->total_10) ? $row->total_10 : 0);

		return ($sa > 0 || $beli > 0 || $total_10 > 0);
	}

	private function _filter_stock_persediaan_rows($rows)
	{
		if (!is_array($rows) || count($rows) === 0) {
			return array();
		}

		$filtered = array();
		foreach ($rows as $row) {
			if ($this->_stock_persediaan_row_layak_tampil($row)) {
				$filtered[] = $row;
			}
		}

		return $filtered;
	}

	public function excel_stock()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = trim((string) $this->input->get('bulan_persediaan', TRUE));
		}
		if ($bulan === '') {
			$bulan = date('Y-m');
		}

		$this->load->helper(array('exportexcel', 'persediaan_display', 'pembelian_persediaan'));
		$Persediaan = $this->_get_persediaan_by_bulan_stock($bulan);

		$bagian_bulan = ($bulan !== '') ? $bulan : 'semua';
		$waktu_klik = date('Y-m-d_H-i-s');
		$waktu_cetak_tampil = date('d/m/Y H:i:s');
		$namaFile = 'Stock_Persediaan_' . $bagian_bulan . '_' . $waktu_klik . '.xlsx';
		$tablehead = 1;
		$tablebody = 2;
		$nourut = 1;
		$total_total_10 = 0;
		$total_nilai_persediaan = 0;
		$totals_nominal_unit = array();
		foreach (persediaan_list_unit_columns($this) as $uf_excel) {
			$totals_nominal_unit[$uf_excel] = 0;
		}

		excel_prepare_download($namaFile);
		xlsBOF();

		$col_types = persediaan_stock_export_column_types($this);

		xlsWriteLabelBold14(0, 0, 'Stock Persediaan — dicetak pada : ' . $waktu_cetak_tampil);

		$kolomhead = 0;
		foreach (persediaan_stock_export_headers($this) as $header) {
			xlsWriteLabel($tablehead, $kolomhead++, $header);
		}

		foreach ($Persediaan as $data) {
			$total_total_10 += persediaan_hitung_total_10_kalkulasi($data);
			$total_nilai_persediaan += persediaan_hitung_nilai_persediaan_stock_row($data);
			foreach (persediaan_list_unit_columns($this) as $uf_excel) {
				$totals_nominal_unit[$uf_excel] += persediaan_hitung_kolom_nominal_row($data, $uf_excel);
			}
			$cells = persediaan_stock_export_row_cells($data, $nourut, $bulan, $this);
			$kolombody = 0;
			foreach ($cells as $cell) {
				persediaan_export_write_cell($tablebody, $kolombody++, $cell, $col_types);
			}
			$tablebody++;
			$nourut++;
		}

		$footer_cells = persediaan_stock_export_footer_cells($total_total_10, $total_nilai_persediaan, $totals_nominal_unit, $this);
		$kolomfoot = 0;
		foreach ($footer_cells as $cell) {
			persediaan_export_write_cell($tablebody, $kolomfoot++, $cell, $col_types);
		}

		xlsEOF();
		exit();
	}

	public function create_pembayaran($uuid_spop = null, $from_pembelian_page = null)
	{

		$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		if (!$row_per_uuid_spop) {
			$this->load->model('Tbl_pembelian_jasa_model');
			if ($this->Tbl_pembelian_jasa_model->get_by_uuid_spop($uuid_spop)) {
				redirect(site_url('tbl_pembelian_jasa/create_pembayaran/' . $uuid_spop));
				return;
			}
			$this->session->set_flashdata('message', 'Data detail pembelian sudah kosong atau tidak ditemukan.');
			redirect(site_url('tbl_pembelian'));
			return;
		}
		$RESULT_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop_ALL_result($uuid_spop);

		$data = array(
			'data_ALL_per_SPOP' => $RESULT_per_uuid_spop,
			'button' => 'Simpan',
			'action' => site_url('tbl_pembelian/create_pembayaran_action/' . $uuid_spop),
			'id' => set_value('id'),
			'tgl_po' => $row_per_uuid_spop->tgl_po,
			// 'nmrsj' => $row_per_uuid_spop->nmrsj,
			'nmrfakturkwitansi' => $row_per_uuid_spop->nmrfakturkwitansi,
			// 'nmrbpb' => $row_per_uuid_spop->nmrbpb,
			'uuid_spop' => $row_per_uuid_spop->uuid_spop,
			'spop' => $row_per_uuid_spop->spop,
			'supplier_kode' => $row_per_uuid_spop->supplier_kode,
			'supplier_nama' => $row_per_uuid_spop->supplier_nama,
			// 'uraian' => $row_per_uuid_spop->uraian,
			// 'jumlah' => $row_per_uuid_spop->jumlah,
			// 'satuan' => $row_per_uuid_spop->satuan,
			'uuid_konsumen' => $row_per_uuid_spop->uuid_konsumen,
			'konsumen' => $row_per_uuid_spop->konsumen,
			// 'harga_satuan' => $row_per_uuid_spop->harga_satuan,
			// 'harga_total' => $row_per_uuid_spop->harga_total,
			'statuslu' => $row_per_uuid_spop->statuslu,
			'kas_bank' => $row_per_uuid_spop->kas_bank,
			// 'tgl_bayar' => $row_per_uuid_spop->tgl_bayar,
			// 'id_usr' => $row_per_uuid_spop->,

		);

		// print_r($data);
		// die;


		// $this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_form_spop_pengajuan_bayar', $data);


		// direktur
		$id_user_level = 999;
		$row_per_direktur = $this->User_model->get_by_id_user_level($id_user_level);

		// kabagkeuangan
		$id_user_level = 888;
		$row_per_kabagkeuangan = $this->User_model->get_by_id_user_level($id_user_level);

		// kasirpembelian
		$id_user_level = 777;
		$row_per_kasirpembelian = $this->User_model->get_by_id_user_level($id_user_level);


		// open form pengajuan INPUT
		$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		if (!$row_per_uuid_spop) {
			$this->session->set_flashdata('message', 'Data detail pembelian sudah kosong atau tidak ditemukan.');
			redirect(site_url('tbl_pembelian'));
			return;
		}
		$RESULT_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop_ALL_result($uuid_spop);


		$RESULT_get_total_nominal_per_spop = $this->Tbl_pembelian_model->get_total_nominal_per_spop($uuid_spop);

		// JUMLAH NOMINAL PEMBELIAN
		$x_total = 0;
		foreach ($RESULT_get_total_nominal_per_spop as $list_data) {
			$x_total = $x_total + $list_data->total_pembelian;
		}

		if ($from_pembelian_page) {
			$from_pembelian_page = "Pembelian";
		} else {
			$from_pembelian_page = "BukanPembelian";
		}


		// JUMLAH NOMINAL SUDAH TERBAYAR : DARI TRANSFER DAN KAS KECIL
		// PEMBAYARAN TRANSFER PER UID_SPOP
		$this->db->where('uuid_spop', $uuid_spop);
		$Query_data_pengajuan_bayar_by_uuid_spop = $this->db->get('tbl_pembelian_pengajuan_bayar');
		$Get_data_TERBAYAR_VIA_TRANSFER_by_uuid_spop = $Query_data_pengajuan_bayar_by_uuid_spop->result();


		// $start_TRANSFER = 0;
		$uuid_SPOP_TRANSFER = 0;
		foreach ($Get_data_TERBAYAR_VIA_TRANSFER_by_uuid_spop as $list_data_TRANSFER) {
			// if ($start_TRANSFER > 0) {
			// 	echo "<br/>";
			// }

			// echo number_format($list_data_TRANSFER->nominal_pengajuan, 2, ',', '.');

			$uuid_SPOP_TRANSFER = $uuid_SPOP_TRANSFER + $list_data_TRANSFER->nominal_pengajuan;
			// $TOTAL_BAYAR_TRANSFER = $TOTAL_BAYAR_TRANSFER + $list_data_TRANSFER->nominal_pengajuan;

			// ++$start_TRANSFER;
		}



		// PEMBAYARAN KAS PER UUID_SPOP

		$this->db->where('uuid_spop', $uuid_spop);
		$Query_data_KAS_KECIL_by_uuid_spop = $this->db->get('tbl_kas_kecil');
		$Get_data_TERBAYAR_VIA_KAS_ECIL_by_uuid_spop = $Query_data_KAS_KECIL_by_uuid_spop->result();

		// $start_KAS_KECIL = 0;
		$UUID_SPOP_KAS_KECIL = 0;
		foreach ($Get_data_TERBAYAR_VIA_KAS_ECIL_by_uuid_spop as $list_data_KAS_KECIL) {
			// if ($start_KAS_KECIL > 0) {
			// 	echo "<br/>";
			// }

			// echo number_format($list_data_KAS_KECIL->kredit, 2, ',', '.');

			$UUID_SPOP_KAS_KECIL = $UUID_SPOP_KAS_KECIL + $list_data_KAS_KECIL->kredit;
			// $TOTAL_BAYAR_KAS_KECIL = $TOTAL_BAYAR_KAS_KECIL + $list_data_KAS_KECIL->kredit;

			// ++$start_KAS_KECIL;
		}

		$Total_Nominal_Sisa_Tagihan = $x_total - ($uuid_SPOP_TRANSFER + $UUID_SPOP_KAS_KECIL);

		// print_r($Total_Nominal_Sisa_Tagihan);
		// die;

		$data = array(
			'data_ALL_per_SPOP' => $RESULT_per_uuid_spop,
			'button' => 'Simpan',
			'action' => site_url('tbl_pembelian/create_pembayaran_action/' . $uuid_spop),
			'id' => set_value('id'),
			'tgl_po' => $row_per_uuid_spop->tgl_po,
			'nmrfakturkwitansi' => $row_per_uuid_spop->nmrfakturkwitansi,
			'uuid_spop' => $row_per_uuid_spop->uuid_spop,
			'spop' => $row_per_uuid_spop->spop,
			'nominal_pengajuan' => $Total_Nominal_Sisa_Tagihan,
			// 'nominal_pengajuan' => preg_replace("/[^0-9]/", "", $x_total),
			// 'nominal_pengajuan' => str_replace(",", ".", str_replace(".", "", $x_total)),
			'tgl_permohonan' => date('Y-m-d'),
			'nomor_permohonan' => '',
			'keterangan' => '',
			'tgl_jatuh_tempo' => '',
			'uuid_bank' => '',
			'nama_bank' => '',
			'nomor_rekening' => '',
			'atas_nama_rekening' => '',
			'nomor_bkk' => '',
			'tgl_nomor_bkk' => '',
			'uuid_bank_bkk' => '',
			'nama_bank_bkk' => '',
			'nomor_rekening_bkk' => '',
			'atas_nama_rekening_bkk' => '',
			'nomor_cek_giro' => '',
			'uuid_account_unit' => '',
			'account' => '',
			'supplier_kode' => $row_per_uuid_spop->supplier_kode,
			'supplier_nama' => $row_per_uuid_spop->supplier_nama,
			'uuid_konsumen' => $row_per_uuid_spop->uuid_konsumen,
			'konsumen' => $row_per_uuid_spop->konsumen,
			'statuslu' => $row_per_uuid_spop->statuslu,
			'kas_bank' => $row_per_uuid_spop->kas_bank,
			'nama_direktur' => ($row_per_direktur ? $row_per_direktur->full_name : ''),
			'nama_kabagkeuangan' => ($row_per_kabagkeuangan ? $row_per_kabagkeuangan->full_name : ''),
			'nama_kasirpemebelian' => ($row_per_kasirpembelian ? $row_per_kasirpembelian->full_name : ''),
			'from_pembelian_page' => $from_pembelian_page,
		);

		// print_r($data);

		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_cetak_pengajuan_pembayaran', $data);
	}

	public function create_pembayaran_action($uuid_spop = null)
	{

		// print_r($uuid_spop);
		// print_r("<br/>");
		// print_r($this->input->post('tgl_pembayaran', TRUE));
		// print_r("<br/>");

		// print_r($this->input->post('tgl_nomor_bkk', TRUE));
		// print_r("<br/>");

		// print_r($this->input->post('uuid_bank_bkk', TRUE));
		// print_r("<br/>");

		// print_r($this->input->post('nomor_rekening_bkk', TRUE));
		// print_r("<br/>");

		// print_r($this->input->post('atas_nama_rekening_bkk', TRUE));
		// print_r("<br/>");

		// print_r($this->input->post('uuid_unit', TRUE));

		// die;


		$row_per_uuid_bank = $this->Sys_bank_model->get_by_uuid_bank($this->input->post('uuid_bank', TRUE));


		if (date("Y", strtotime($this->input->post('tgl_permohonan', TRUE))) < 2020) {
			$date_tgl_permohonan = date("Y-m-d H:i:s");
		} else {
			$date_tgl_permohonan = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_permohonan', TRUE)));
		}


		if (date("Y", strtotime($this->input->post('tgl_nomor_bkk', TRUE))) < 2020) {
			$date_tgl_nomor_bkk = date("Y-m-d H:i:s");
		} else {
			$date_tgl_nomor_bkk = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_nomor_bkk', TRUE)));
		}

		if (date("Y", strtotime($this->input->post('tgl_jatuh_tempo', TRUE))) < 2020) {
			$date_tgl_jatuh_tempo = date("Y-m-d H:i:s");
		} else {
			$date_tgl_jatuh_tempo = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_jatuh_tempo', TRUE)));
		}

		if (date("Y", strtotime($this->input->post('tgl_nomor_bkk', TRUE))) < 2020) {
			$date_tgl_nomor_bkk = date("Y-m-d H:i:s");
		} else {
			$date_tgl_nomor_bkk = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_nomor_bkk', TRUE)));
		}

		$get_uuid_unit = $this->input->post('uuid_unit', TRUE);
		$data_unit = $this->Sys_unit_model->get_by_uuid_unit($get_uuid_unit);
		$data_nama_unit = $data_unit->nama_unit;

		// print_r(preg_replace("/[^0-9]/", "", $this->input->post('jumlah_nominal', TRUE)));
		// print_r("<br/>");
		// print_r($this->input->post('jumlah_nominal', TRUE));

		// print_r("<br/>");
		// print_r(number_format($this->input->post('jumlah_nominal', TRUE), 2, ',', '.') );

		// print_r("<br/>");
		// print_r(str_replace('.', '', $this->input->post('jumlah_nominal', TRUE)) );

		// die;

		$data = array(
			'uuid_spop' => $uuid_spop,
			'date_input' => date("Y-m-d H:i:s"),
			'tgl_pengajuan' => date("Y-m-d H:i:s"),
			'supplier_nama' => $this->input->post('supplier_nama', TRUE),


			// 'nominal_pengajuan' => preg_replace("/[^0-9]/", "", $this->input->post('jumlah_nominal', TRUE)),
			'nominal_pengajuan' => str_replace('.', '', $this->input->post('jumlah_nominal', TRUE)),
			'nomor_permohonan' => $this->input->post('nomor_permohonan', TRUE),
			'jumlah_nominal' => str_replace('.', '', $this->input->post('jumlah_nominal', TRUE)),

			'tgl_permohonan' => $date_tgl_permohonan,
			'tgl_pembayaran' => $date_tgl_permohonan,

			'terbilang' => $this->input->post('terbilang', TRUE),
			'keterangan' => $this->input->post('keterangan', TRUE),
			'tgl_jatuh_tempo' => $date_tgl_jatuh_tempo,
			'nomor_faktur' => $this->input->post('nomor_faktur', TRUE),
			'uuid_bank' => $this->input->post('uuid_bank', TRUE),

			// ditransfer ke rekening supplier
			'nama_bank' => ($row_per_uuid_bank ? $row_per_uuid_bank->nama_bank : ''),
			'nomor_rekening' => $this->input->post('nomor_rekening', TRUE),
			'atas_nama_rekening' => $this->input->post('atas_nama_rekening', TRUE),

			'nomor_bkk' => $this->input->post('nomor_bkk', TRUE),
			'tgl_nomor_bkk' => $date_tgl_nomor_bkk,

			// rekening sumber pembayaran BKK
			'uuid_bank_bkk' => $this->input->post('uuid_bank_bkk', TRUE),
			'nomor_rekening_bkk' => $this->input->post('nomor_rekening_bkk', TRUE),
			'atas_nama_rekening_bkk' => $this->input->post('atas_nama_rekening_bkk', TRUE),


			'kas_checkbox' => $this->input->post('kas_checkbox', TRUE),

			'uuid_account_unit' => $this->input->post('uuid_unit', TRUE),
			'account' => $data_nama_unit,

			'nomor_cek_giro' => $this->input->post('nomor_cek_giro', TRUE),
			'nama_direktur' => $this->input->post('nama_direktur', TRUE),
			'nama_kabagkeuangan' => $this->input->post('nama_kabagkeuangan', TRUE),
			'nama_kasirpemebelian' => $this->input->post('nama_kasirpemebelian', TRUE),
		);



		$uuid_pengajuan_bayar_terproses = $this->Tbl_pembelian_pengajuan_bayar_model->insert($data);

		// print_r("uuid_pengajuan_bayar_terproses : ");
		// print_r($uuid_pengajuan_bayar_terproses);
		// die;

		// UPDATE TABEL PEMBELIAN : Jika nominal pembayaran = jumlah tagihan maka  statuslu ==> Lunas
		// $data_status = $this->Sys_status_transaksi_model->get_by_uuid_status_transaksi($this->input->post('uuid_status_transaksi', TRUE));

		// CEK TAGIHAN DAN CEK JUMLAH PEMBAYARAN

		$this->db->where('uuid_spop', $uuid_spop);
		$Get_data_pembayaran_pembelian = $this->db->get('tbl_pembelian_pengajuan_bayar');

		// print_r($Get_data_pembayaran_pembelian);
		// print_r("<br/>");
		// print_r("<br/>");

		if ($Get_data_pembayaran_pembelian->num_rows() > 0) {

			// $RowArray_data_kas_Kecil = $Get_data_kas_Kecil->row_array();
			// $get_id = $RowArray_data_kas_Kecil['id'];

			$sql_pembayaran = "SELECT `uuid_spop`, sum(`nominal_pengajuan`) as total_sudah_terbayar FROM `tbl_pembelian_pengajuan_bayar` WHERE `uuid_spop`='$uuid_spop' GROUP by `uuid_spop`";

			$Data_Pembayaran_uuid_spop = $this->db->query($sql_pembayaran)->row();


			// print_r($Data_Pembayaran_uuid_spop);
			// print_r("<br/>");

			// print_r($Data_Pembayaran_uuid_spop->total_sudah_terbayar);
			// print_r("<br/>");

			// GET TAGIHAN DI TABEL PEMBELIAN

			$sql_data_pembelian = "SELECT `uuid_spop`,`spop`,`jumlah`,`harga_satuan` FROM `tbl_pembelian` WHERE `uuid_spop`='$uuid_spop'";
			$jumlah_tagihan_total = 0;
			foreach ($this->db->query($sql_data_pembelian)->result() as $list_data) {
				// print_r($list_data->jumlah);
				// print_r("<br/>");
				// print_r($list_data->harga_satuan);
				// print_r("<br/>");
				$jumlah_tagihan_total = $jumlah_tagihan_total + ($list_data->jumlah * $list_data->harga_satuan);

				// print_r($jumlah_tagihan_total);
				// print_r("<br/>");
				// print_r("<br/>");
			}

			if ($Data_Pembayaran_uuid_spop->total_sudah_terbayar >= $jumlah_tagihan_total) {
				$data = array(
					'statuslu' => "L",
				);

				$this->Tbl_pembelian_model->update_statuslu_per_spop($uuid_spop, $data);
			}
		}

		// print_r($Data_Pembayaran_uuid_spop->total_sudah_terbayar);
		// print_r("<br/>");
		// print_r($jumlah_tagihan_total);
		// print_r("<br/>");
		// die;

		redirect(site_url('tbl_pembelian/success_pengajuan/' . $uuid_pengajuan_bayar_terproses));
	}

	public function success_pengajuan($uuid_pengajuan_bayar_terproses)
	{

		$row_per_uuid_pengajuan_bayar_terproses = $this->Tbl_pembelian_pengajuan_bayar_model->get_by_uuid_pengajuan_bayar($uuid_pengajuan_bayar_terproses);

		// print_r($row_per_uuid_pengajuan_bayar_terproses);

		// if ($row_per_uuid_pengajuan_bayar_terproses->uuid_bank_bkk) {
		// 	print_r("ada bank");
		// } else {
		// 	print_r("tidak ada bank");
		// }
		// print_r("<br/>");

		$uuid_spop = $row_per_uuid_pengajuan_bayar_terproses->uuid_spop;

		$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		if (!$row_per_uuid_spop) {
			$this->session->set_flashdata('message', 'Data detail pembelian sudah kosong atau tidak ditemukan.');
			redirect(site_url('tbl_pembelian'));
			return;
		}
		$RESULT_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop_ALL_result($uuid_spop);

		$row_per_uuid_bank_bkk = $this->Sys_bank_model->get_by_uuid_bank($row_per_uuid_pengajuan_bayar_terproses->uuid_bank_bkk);
		$nama_bank_bkk = ($row_per_uuid_bank_bkk ? $row_per_uuid_bank_bkk->nama_bank : '');

		// die;

		// print_r($row_per_uuid_pengajuan_bayar_terproses->nominal_pengajuan);

		$data = array(
			'data_ALL_per_SPOP' => $RESULT_per_uuid_spop,
			'button' => 'Simpan',
			'action' => site_url('tbl_pembelian/create_pembayaran_action/' . $uuid_spop),
			'id' => set_value('id'),
			'tgl_po' => $row_per_uuid_spop->tgl_po,
			'nmrfakturkwitansi' => $row_per_uuid_spop->nmrfakturkwitansi,
			'uuid_spop' => $row_per_uuid_spop->uuid_spop,
			'spop' => $row_per_uuid_spop->spop,
			'supplier_kode' => $row_per_uuid_spop->supplier_kode,
			'supplier_nama' => $row_per_uuid_spop->supplier_nama,
			'uuid_konsumen' => $row_per_uuid_spop->uuid_konsumen,
			'konsumen' => $row_per_uuid_spop->konsumen,
			'statuslu' => $row_per_uuid_spop->statuslu,
			'kas_bank' => $row_per_uuid_spop->kas_bank,

			'uuid_pengajuan_bayar_terproses' => $uuid_pengajuan_bayar_terproses,


			'tgl_pengajuan' => $row_per_uuid_pengajuan_bayar_terproses->tgl_pengajuan,
			'supplier_nama' => $row_per_uuid_pengajuan_bayar_terproses->supplier_nama,
			'nominal_pengajuan' => $row_per_uuid_pengajuan_bayar_terproses->nominal_pengajuan,
			'nomor_permohonan' => $row_per_uuid_pengajuan_bayar_terproses->nomor_permohonan,
			'jumlah_nominal' => $row_per_uuid_pengajuan_bayar_terproses->jumlah_nominal,
			'tgl_permohonan' => $row_per_uuid_pengajuan_bayar_terproses->tgl_permohonan,
			'terbilang' => $row_per_uuid_pengajuan_bayar_terproses->terbilang,
			'keterangan' => $row_per_uuid_pengajuan_bayar_terproses->keterangan,
			'tgl_jatuh_tempo' => $row_per_uuid_pengajuan_bayar_terproses->tgl_jatuh_tempo,
			'nomor_faktur' => $row_per_uuid_pengajuan_bayar_terproses->nomor_faktur,
			'nama_bank' => $row_per_uuid_pengajuan_bayar_terproses->nama_bank,
			'nomor_rekening' => $row_per_uuid_pengajuan_bayar_terproses->nomor_rekening,
			'atas_nama_rekening' => $row_per_uuid_pengajuan_bayar_terproses->atas_nama_rekening,
			'nomor_bkk' => $row_per_uuid_pengajuan_bayar_terproses->nomor_bkk,
			'tgl_nomor_bkk' => $row_per_uuid_pengajuan_bayar_terproses->tgl_nomor_bkk,
			'bank_checkbox' => $row_per_uuid_pengajuan_bayar_terproses->bank_checkbox,
			'kas_checkbox' => $row_per_uuid_pengajuan_bayar_terproses->kas_checkbox,
			'account' => $row_per_uuid_pengajuan_bayar_terproses->account,
			'nomor_cek_giro' => $row_per_uuid_pengajuan_bayar_terproses->nomor_cek_giro,
			'nama_direktur' => $row_per_uuid_pengajuan_bayar_terproses->nama_direktur,
			'nama_kabagkeuangan' => $row_per_uuid_pengajuan_bayar_terproses->nama_kabagkeuangan,
			'nama_kasirpemebelian' => $row_per_uuid_pengajuan_bayar_terproses->nama_kasirpemebelian,
			'uuid_bank_bkk' => $row_per_uuid_pengajuan_bayar_terproses->uuid_bank_bkk,
			'nama_bank_bkk' => $nama_bank_bkk,
			'nomor_rekening_bkk' => $row_per_uuid_pengajuan_bayar_terproses->nomor_rekening_bkk,
			'atas_nama_rekening_bkk' => $row_per_uuid_pengajuan_bayar_terproses->atas_nama_rekening_bkk,

		);

		// print_r($data);
		// die;

		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_cetak_pengajuan_pembayaran_view', $data);
	}


	public function cetak_pengajuan_bayar_per_spop($uuid_pengajuan_bayar_terproses = null)
	{



		$row_per_uuid_pengajuan_bayar_terproses = $this->Tbl_pembelian_pengajuan_bayar_model->get_by_uuid_pengajuan_bayar($uuid_pengajuan_bayar_terproses);

		$uuid_spop = $row_per_uuid_pengajuan_bayar_terproses->uuid_spop;

		$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		$RESULT_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop_ALL_result($uuid_spop);

		$row_per_uuid_bank_bkk = $this->Sys_bank_model->get_by_uuid_bank($row_per_uuid_pengajuan_bayar_terproses->uuid_bank_bkk);
		$nama_bank_bkk = ($row_per_uuid_bank_bkk ? $row_per_uuid_bank_bkk->nama_bank : '');

		// die;


		// 2.a. PERSIAPAN LIBRARY
		$this->load->library('PdfGenerator');

		// 2.b. PERSIAPAN DATA

		$data = array(
			'data_ALL_per_SPOP' => $RESULT_per_uuid_spop,
			'button' => 'Simpan',
			'action' => site_url('tbl_pembelian/create_pembayaran_action/' . $uuid_spop),
			'id' => set_value('id'),
			'tgl_po' => $row_per_uuid_spop->tgl_po,
			'nmrfakturkwitansi' => $row_per_uuid_spop->nmrfakturkwitansi,
			'uuid_spop' => $row_per_uuid_spop->uuid_spop,
			'spop' => $row_per_uuid_spop->spop,
			'supplier_kode' => $row_per_uuid_spop->supplier_kode,
			'supplier_nama' => $row_per_uuid_spop->supplier_nama,
			'uuid_konsumen' => $row_per_uuid_spop->uuid_konsumen,
			'konsumen' => $row_per_uuid_spop->konsumen,
			'statuslu' => $row_per_uuid_spop->statuslu,
			'kas_bank' => $row_per_uuid_spop->kas_bank,


			'tgl_pengajuan' => $row_per_uuid_pengajuan_bayar_terproses->tgl_pengajuan,
			'supplier_nama' => $row_per_uuid_pengajuan_bayar_terproses->supplier_nama,
			'nominal_pengajuan' => $row_per_uuid_pengajuan_bayar_terproses->nominal_pengajuan,
			'nomor_permohonan' => $row_per_uuid_pengajuan_bayar_terproses->nomor_permohonan,
			'jumlah_nominal' => $row_per_uuid_pengajuan_bayar_terproses->jumlah_nominal,
			'tgl_permohonan' => $row_per_uuid_pengajuan_bayar_terproses->tgl_permohonan,
			'terbilang' => $row_per_uuid_pengajuan_bayar_terproses->terbilang,
			'keterangan' => $row_per_uuid_pengajuan_bayar_terproses->keterangan,
			'tgl_jatuh_tempo' => $row_per_uuid_pengajuan_bayar_terproses->tgl_jatuh_tempo,
			'nomor_faktur' => $row_per_uuid_pengajuan_bayar_terproses->nomor_faktur,
			'nama_bank' => $row_per_uuid_pengajuan_bayar_terproses->nama_bank,
			'nomor_rekening' => $row_per_uuid_pengajuan_bayar_terproses->nomor_rekening,
			'atas_nama_rekening' => $row_per_uuid_pengajuan_bayar_terproses->atas_nama_rekening,
			'nomor_bkk' => $row_per_uuid_pengajuan_bayar_terproses->nomor_bkk,
			'tgl_nomor_bkk' => $row_per_uuid_pengajuan_bayar_terproses->tgl_nomor_bkk,
			'bank_checkbox' => $row_per_uuid_pengajuan_bayar_terproses->bank_checkbox,
			'kas_checkbox' => $row_per_uuid_pengajuan_bayar_terproses->kas_checkbox,
			'account' => $row_per_uuid_pengajuan_bayar_terproses->account,
			'nomor_cek_giro' => $row_per_uuid_pengajuan_bayar_terproses->nomor_cek_giro,
			'nama_direktur' => $row_per_uuid_pengajuan_bayar_terproses->nama_direktur,
			'nama_kabagkeuangan' => $row_per_uuid_pengajuan_bayar_terproses->nama_kabagkeuangan,
			'nama_kasirpemebelian' => $row_per_uuid_pengajuan_bayar_terproses->nama_kasirpemebelian,
			'uuid_bank_bkk' => $row_per_uuid_pengajuan_bayar_terproses->uuid_bank_bkk,
			'nama_bank_bkk' => $nama_bank_bkk,
			'nomor_rekening_bkk' => $row_per_uuid_pengajuan_bayar_terproses->nomor_rekening_bkk,
			'atas_nama_rekening_bkk' => $row_per_uuid_pengajuan_bayar_terproses->atas_nama_rekening_bkk,

		);


		// 2.C. MENAMPILKAN FILE DATA
		// $data = array_merge($data);
		$html = $this->load->view('anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_cetak_pengajuan_pembayaran_print.php', $data, true);

		// 2.d. CONVERT TAMPILAN FILE DATA MENJADI FILE PDF
		$this->pdf->loadHtml($html);
		$this->pdf->render();

		$this->pdf->stream("NOTA_PENJUALAN.pdf", array("Attachment" => 0));
	}


	public function pembayaran()
	{
		// Data pembayaran KE supplier
		// $Data_supplier_tagihan = $this->Tbl_pembelian_model->supplier_tagihan();
		// $Data_supplier_tagihan = $this->Tbl_pembelian_pengajuan_bayar_model->get_all();


		$sql = "SELECT tbl_pembelian_a.uuid_spop as uuid_spop, 
        tbl_pembelian_a.spop as spop,
        tbl_pembelian_a.jumlah as jumlah,
        tbl_pembelian_a.harga_satuan as harga_satuan,
        sum(tbl_pembelian_a.harga_total) as total_pembelian,
        tbl_pembelian_a.supplier_nama as supplier_nama,
        tbl_pembelian_pengajuan_bayar_a.uuid_pengajuan_bayar as uuid_pengajuan_bayar,
        tbl_pembelian_pengajuan_bayar_a.nominal_pengajuan as nominal_pengajuan


        FROM tbl_pembelian tbl_pembelian_a 
		
		left join   tbl_pembelian_pengajuan_bayar  tbl_pembelian_pengajuan_bayar_a ON  tbl_pembelian_pengajuan_bayar_a.uuid_spop = tbl_pembelian_a.uuid_spop

		group by tbl_pembelian_a.uuid_spop,tbl_pembelian_pengajuan_bayar_a.uuid_pengajuan_bayar
        ";

		// return $this->db->query($sql)->result();

		// print_r($this->db->query($sql)->result());


		$Data_supplier_tagihan = $this->db->query($sql)->result();


		$Data_konsumen_tagihan = $this->Tbl_penjualan_model->konsumen_tagihan();
		// print_r($Data_konsumen_tagihan);
		// die;

		$data = array(
			'Data_supplier_tagihan' => $Data_supplier_tagihan,
			'Data_konsumen_tagihan' => $Data_konsumen_tagihan,
		);

		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/pembayaran/adminlte310_pembayaran_list', $data);
	}


	public function pembayaran_ke_supplier()
	{
		// Data pembayaran KE supplier
		// $Data_supplier_tagihan = $this->Tbl_pembelian_model->supplier_tagihan();
		// $Data_supplier_tagihan = $this->Tbl_pembelian_pengajuan_bayar_model->get_all();

		$sql = "SELECT 
		tbl_pembelian_a.id as id, 
		tbl_pembelian_a.uuid_spop as uuid_spop, 
        tbl_pembelian_a.tgl_po as tgl_po,
        tbl_pembelian_a.spop as spop,
        tbl_pembelian_a.jumlah as jumlah,
        tbl_pembelian_a.harga_satuan as harga_satuan,
        sum(tbl_pembelian_a.harga_total) as total_pembelian,
        tbl_pembelian_a.supplier_nama as supplier_nama,
        tbl_pembelian_a.statuslu as statuslu,
        -- tbl_pembelian_pengajuan_bayar_a.uuid_pengajuan_bayar as uuid_pengajuan_bayar,
        -- tbl_pembelian_pengajuan_bayar_a.nominal_pengajuan as nominal_pengajuan
		tbl_pembelian_a.kas_bank as kas_bank
        FROM tbl_pembelian tbl_pembelian_a 
		-- left join   tbl_pembelian_pengajuan_bayar  tbl_pembelian_pengajuan_bayar_a ON  tbl_pembelian_pengajuan_bayar_a.uuid_spop = tbl_pembelian_a.uuid_spop
		group by tbl_pembelian_a.uuid_spop
		order by tbl_pembelian_a.tgl_po asc
        ";
		// return $this->db->query($sql)->result();
		// print_r($this->db->query($sql)->result());

		$Data_supplier_tagihan = $this->db->query($sql)->result();


		// $Data_konsumen_tagihan = $this->Tbl_penjualan_model->konsumen_tagihan();
		// print_r($Data_konsumen_tagihan);
		// die;

		$data = array(
			'Data_supplier_tagihan' => $Data_supplier_tagihan,
			// 'Data_konsumen_tagihan' => $Data_konsumen_tagihan,
		);

		// print_r($data);


		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/pembayaran/adminlte310_pembayaran_list_ke_supplier', $data);
	}


	// public function update_pembayaran_ke_supplier($id_data = null)
	// {
	// 	print_r("update_pembayaran_ke_supplier");
	// 	print_r("<br/>");
	// 	print_r($id_data);


	// 	die;

	// 	return ('pembayaran_ke_supplier');
	// }


	// public function update_pembayaran_ke_supplier_action($id_data = null)
	// {
	// 	print_r("update_pembayaran_ke_supplier_action");
	// 	die;
	// }

	public function update_pembayaran_ke_supplier_action($id_data = null)
	{


		$row_per_uuid_bank = $this->Sys_bank_model->get_by_uuid_bank($this->input->post('uuid_bank', TRUE));

		if (date("Y", strtotime($this->input->post('tgl_pembayaran', TRUE))) < 2020) {
			$date_tgl_permohonan = date("Y-m-d H:i:s");
		} else {
			$date_tgl_permohonan = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_pembayaran', TRUE)));
		}


		if (date("Y", strtotime($this->input->post('tgl_nomor_bkk', TRUE))) < 2020) {
			$date_tgl_nomor_bkk = date("Y-m-d H:i:s");
		} else {
			$date_tgl_nomor_bkk = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_nomor_bkk', TRUE)));
		}

		if (date("Y", strtotime($this->input->post('tgl_jatuh_tempo', TRUE))) < 2020) {
			$date_tgl_jatuh_tempo = date("Y-m-d H:i:s");
		} else {
			$date_tgl_jatuh_tempo = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_jatuh_tempo', TRUE)));
		}

		if (date("Y", strtotime($this->input->post('tgl_nomor_bkk', TRUE))) < 2020) {
			$date_tgl_nomor_bkk = date("Y-m-d H:i:s");
		} else {
			$date_tgl_nomor_bkk = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_nomor_bkk', TRUE)));
		}

		$get_uuid_unit = $this->input->post('uuid_unit', TRUE);
		$data_unit = $this->Sys_unit_model->get_by_uuid_unit($get_uuid_unit);
		$data_nama_unit = $data_unit->nama_unit;

		// print_r(preg_replace("/[^0-9]/", "", $this->input->post('jumlah_nominal', TRUE)));
		// print_r("<br/>");
		// print_r($this->input->post('jumlah_nominal', TRUE));

		// print_r("<br/>");
		// print_r(number_format($this->input->post('jumlah_nominal', TRUE), 2, ',', '.') );

		// print_r("<br/>");
		// print_r(str_replace('.', '', $this->input->post('jumlah_nominal', TRUE)) );

		// die;


		// $this->db->where('id', $id_data);
		// 	$Query_data_pengajuan_bayar_by_id = $this->db->get('tbl_pembelian_pengajuan_bayar')->row();


		$data = array(
			// 'uuid_spop' => $uuid_spop,
			'date_input' => date("Y-m-d H:i:s"),
			'tgl_pengajuan' => date("Y-m-d H:i:s"),
			'supplier_nama' => $this->input->post('supplier_nama', TRUE),

			'nominal_pengajuan' => str_replace('.', '', $this->input->post('jumlah_nominal', TRUE)),
			'nomor_permohonan' => $this->input->post('nomor_permohonan', TRUE),
			'jumlah_nominal' => str_replace('.', '', $this->input->post('jumlah_nominal', TRUE)),

			'tgl_permohonan' => $date_tgl_permohonan,
			'tgl_pembayaran' => $date_tgl_permohonan,

			'terbilang' => $this->input->post('terbilang', TRUE),
			'keterangan' => $this->input->post('keterangan', TRUE),
			'tgl_jatuh_tempo' => $date_tgl_jatuh_tempo,
			'nomor_faktur' => $this->input->post('nomor_faktur', TRUE),
			'uuid_bank' => $this->input->post('uuid_bank', TRUE),

			// ditransfer ke rekening supplier
			'nama_bank' => ($row_per_uuid_bank ? $row_per_uuid_bank->nama_bank : ''),
			'nomor_rekening' => $this->input->post('nomor_rekening', TRUE),
			'atas_nama_rekening' => $this->input->post('atas_nama_rekening', TRUE),

			'nomor_bkk' => $this->input->post('nomor_bkk', TRUE),
			'tgl_nomor_bkk' => $date_tgl_nomor_bkk,

			// rekening sumber pembayaran BKK
			'uuid_bank_bkk' => $this->input->post('uuid_bank_bkk', TRUE),
			'nomor_rekening_bkk' => $this->input->post('nomor_rekening_bkk', TRUE),
			'atas_nama_rekening_bkk' => $this->input->post('atas_nama_rekening_bkk', TRUE),


			'kas_checkbox' => $this->input->post('kas_checkbox', TRUE),

			'uuid_account_unit' => $this->input->post('uuid_unit', TRUE),
			'account' => $data_nama_unit,

			'nomor_cek_giro' => $this->input->post('nomor_cek_giro', TRUE),
			'nama_direktur' => $this->input->post('nama_direktur', TRUE),
			'nama_kabagkeuangan' => $this->input->post('nama_kabagkeuangan', TRUE),
			'nama_kasirpemebelian' => $this->input->post('nama_kasirpemebelian', TRUE),
		);



		$uuid_pengajuan_bayar_terproses = $this->Tbl_pembelian_pengajuan_bayar_model->update($id_data, $data);

		// print_r("uuid_pengajuan_bayar_terproses : ");
		// print_r($uuid_pengajuan_bayar_terproses);
		// die;

		// UPDATE TABEL PEMBELIAN : Jika nominal pembayaran = jumlah tagihan maka  statuslu ==> Lunas
		// $data_status = $this->Sys_status_transaksi_model->get_by_uuid_status_transaksi($this->input->post('uuid_status_transaksi', TRUE));

		// CEK TAGIHAN DAN CEK JUMLAH PEMBAYARAN

		$this->db->where('id', $id_data);
		$Get_data_pembayaran_pembelian = $this->db->get('tbl_pembelian_pengajuan_bayar');

		// print_r($Get_data_pembayaran_pembelian);
		// print_r("<br/>");
		// print_r("<br/>");

		if ($Get_data_pembayaran_pembelian->num_rows() > 0) {

			// $RowArray_data_kas_Kecil = $Get_data_kas_Kecil->row_array();
			// $get_id = $RowArray_data_kas_Kecil['id'];

			$sql_pembayaran = "SELECT `uuid_spop`, sum(`nominal_pengajuan`) as total_sudah_terbayar FROM `tbl_pembelian_pengajuan_bayar` WHERE `id`='$id_data' GROUP by `uuid_spop`";

			$Data_Pembayaran_uuid_spop = $this->db->query($sql_pembayaran)->row();


			// print_r($Data_Pembayaran_uuid_spop);
			// print_r("<br/>");

			// print_r($Data_Pembayaran_uuid_spop->total_sudah_terbayar);
			// print_r("<br/>");

			// GET TAGIHAN DI TABEL PEMBELIAN

			$sql_data_pembelian = "SELECT `uuid_spop`,`spop`,`jumlah`,`harga_satuan` FROM `tbl_pembelian` WHERE `uuid_spop`='$uuid_spop'";
			$jumlah_tagihan_total = 0;
			foreach ($this->db->query($sql_data_pembelian)->result() as $list_data) {
				// print_r($list_data->jumlah);
				// print_r("<br/>");
				// print_r($list_data->harga_satuan);
				// print_r("<br/>");
				$jumlah_tagihan_total = $jumlah_tagihan_total + ($list_data->jumlah * $list_data->harga_satuan);

				// print_r($jumlah_tagihan_total);
				// print_r("<br/>");
				// print_r("<br/>");
			}

			if ($Data_Pembayaran_uuid_spop->total_sudah_terbayar >= $jumlah_tagihan_total) {
				$data = array(
					'statuslu' => "L",
				);

				$this->Tbl_pembelian_model->update_statuslu_per_spop($uuid_spop, $data);
			}
		}

		// print_r($Data_Pembayaran_uuid_spop->total_sudah_terbayar);
		// print_r("<br/>");
		// print_r($jumlah_tagihan_total);
		// print_r("<br/>");
		// die;

		redirect(site_url('tbl_pembelian/success_pengajuan/' . $uuid_pengajuan_bayar_terproses));
	}


	// public function update_pembayaran_ke_supplier($uuid_spop = null, $from_pembelian_page = null)
	public function update_pembayaran_ke_supplier($id_data = null)
	{

		// direktur
		$id_user_level = 999;
		$row_per_direktur = $this->User_model->get_by_id_user_level($id_user_level);

		// kabagkeuangan
		$id_user_level = 888;
		$row_per_kabagkeuangan = $this->User_model->get_by_id_user_level($id_user_level);

		// kasirpembelian
		$id_user_level = 777;
		$row_per_kasirpembelian = $this->User_model->get_by_id_user_level($id_user_level);

		// print_r("update_pembayaran_ke_supplier");
		// print_r("<br/>");
		// print_r($id_data);
		// print_r("<br/>");

		// PEMBAYARAN TRANSFER PER UID_SPOP
		$this->db->where('id', $id_data);
		$Query_data_pengajuan_bayar_by_id = $this->db->get('tbl_pembelian_pengajuan_bayar')->row();
		// $Get_data_TERBAYAR_VIA_TRANSFER_by_uuid_spop = $Query_data_pengajuan_bayar_by_uuid_spop->row();

		// print_r($Query_data_pengajuan_bayar_by_id);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");


		$row_per_uuid_bank = $this->Sys_bank_model->get_by_uuid_bank($Query_data_pengajuan_bayar_by_id->uuid_bank_bkk);

		$GET_NAMA_BANK_BKK = ($row_per_uuid_bank ? $row_per_uuid_bank->nama_bank : '');
		// print_r($GET_NAMA_BANK_BKK);

		// print_r("<br/>");
		// print_r("<br/>");

		// GET DATA MASTER PEMBELIAN UNTUK MENDAPATKAN DATA UMUM PEMBELIAN
		$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($Query_data_pengajuan_bayar_by_id->uuid_spop);

		// print_r($row_per_uuid_spop);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r($row_per_uuid_spop->uuid_supplier);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");


		// $RESULT_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop_ALL_result($uuid_spop);

		$from_pembelian_page = "BukanPembelian";
		$UPDATE_PROSES = "UPDATE_PROSES";
		// die;

		$data = array(
			'data_ALL_per_SPOP' => $RESULT_per_uuid_spop,
			'button' => 'Update',
			'action' => site_url('tbl_pembelian/update_pembayaran_ke_supplier_action/' . $id_data),
			'id' => $Query_data_pengajuan_bayar_by_id->id,
			'tgl_po' => $row_per_uuid_spop->tgl_po,
			'tgl_permohonan' => $Query_data_pengajuan_bayar_by_id->tgl_permohonan,
			'tgl_jatuh_tempo' => $Query_data_pengajuan_bayar_by_id->tgl_jatuh_tempo,
			'tgl_nomor_bkk' => $Query_data_pengajuan_bayar_by_id->tgl_nomor_bkk,


			'nmrfakturkwitansi' => $Query_data_pengajuan_bayar_by_id->nomor_faktur,
			'uuid_spop' => $row_per_uuid_spop->uuid_spop,
			'spop' => $row_per_uuid_spop->spop,
			'nominal_pengajuan' => $Query_data_pengajuan_bayar_by_id->nominal_pengajuan,
			// 'nominal_pengajuan' => preg_replace("/[^0-9]/", "", $x_total),
			// 'nominal_pengajuan' => str_replace(",", ".", str_replace(".", "", $x_total)),
			'supplier_uuid' => $row_per_uuid_spop->uuid_supplier,
			'supplier_kode' => $row_per_uuid_spop->supplier_kode,
			'supplier_nama' => $Query_data_pengajuan_bayar_by_id->supplier_nama,
			'uuid_konsumen' => $Query_data_pengajuan_bayar_by_id->uuid_konsumen,
			'konsumen' => $Query_data_pengajuan_bayar_by_id->konsumen,
			'statuslu' => $Query_data_pengajuan_bayar_by_id->statuslu,

			'uuid_bank' => $Query_data_pengajuan_bayar_by_id->uuid_bank,
			'nama_bank' => $Query_data_pengajuan_bayar_by_id->nama_bank,
			'nomor_rekening' => $Query_data_pengajuan_bayar_by_id->nomor_rekening,
			'atas_nama_rekening' => $Query_data_pengajuan_bayar_by_id->atas_nama_rekening,

			'kas_bank' => $Query_data_pengajuan_bayar_by_id->uuid_bank,

			'uuid_bank_bkk' => $Query_data_pengajuan_bayar_by_id->uuid_bank_bkk,
			'nama_bank_bkk' => $GET_NAMA_BANK_BKK,
			'nomor_rekening_bkk' => $Query_data_pengajuan_bayar_by_id->nomor_rekening_bkk,
			'atas_nama_rekening_bkk' => $Query_data_pengajuan_bayar_by_id->atas_nama_rekening_bkk,

			'nama_direktur' => $Query_data_pengajuan_bayar_by_id->nama_direktur,
			'nama_kabagkeuangan' => $Query_data_pengajuan_bayar_by_id->nama_kabagkeuangan,
			'nama_kasirpemebelian' => $Query_data_pengajuan_bayar_by_id->nama_kasirpemebelian,

			'nomor_permohonan' => $Query_data_pengajuan_bayar_by_id->nomor_permohonan,
			'keterangan' => $Query_data_pengajuan_bayar_by_id->keterangan,
			'nomor_bkk' => $Query_data_pengajuan_bayar_by_id->nomor_bkk,
			'nomor_rekening' => $Query_data_pengajuan_bayar_by_id->nomor_rekening,
			'atas_nama_rekening' => $Query_data_pengajuan_bayar_by_id->atas_nama_rekening,
			'nomor_cek_giro' => $Query_data_pengajuan_bayar_by_id->nomor_cek_giro,

			'uuid_account_unit' => $Query_data_pengajuan_bayar_by_id->uuid_account_unit,
			'account' => $Query_data_pengajuan_bayar_by_id->account,



			'from_pembelian_page' => $from_pembelian_page,
			'UPDATE_DATA' => $UPDATE_PROSES,


		);

		// print_r($data);

		// die;

		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_cetak_pengajuan_pembayaran', $data);
	}


	// public function delete_pembayaran_dari_supplier($id_data = null)
	// {
	// 	print_r("PROCESSING delete_pembayaran_dari_supplier");
	// 	print_r("<br/>");
	// 	// print_r($id_data);
	// 	die;
	// }

	public function delete_pembayaran_dari_supplier($id_data)
	{
		$row = $this->Tbl_pembelian_pengajuan_bayar_model->get_by_id($id_data);

		// print_r($row);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");
		// die;

		if ($row) {
			$this->Tbl_pembelian_pengajuan_bayar_model->delete($id_data);
			$this->session->set_flashdata('message', 'Delete Record Success');
			redirect(site_url('Tbl_pembelian/pembayaran_ke_supplier'));
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('Tbl_pembelian/pembayaran_ke_supplier'));
		}
	}


	public function pembayaran_ke_supplier_test()
	{
		// Data pembayaran KE supplier
		// $Data_supplier_tagihan = $this->Tbl_pembelian_model->supplier_tagihan();
		// $Data_supplier_tagihan = $this->Tbl_pembelian_pengajuan_bayar_model->get_all();


		$sql = "SELECT tbl_pembelian_a.uuid_spop as uuid_spop, 
        tbl_pembelian_a.tgl_po as tgl_po,
        tbl_pembelian_a.spop as spop,
        tbl_pembelian_a.jumlah as jumlah,
        tbl_pembelian_a.harga_satuan as harga_satuan,
        sum(tbl_pembelian_a.harga_total) as total_pembelian,
        tbl_pembelian_a.supplier_nama as supplier_nama,
        tbl_pembelian_a.statuslu as statuslu,
        
        -- tbl_pembelian_pengajuan_bayar_a.uuid_pengajuan_bayar as uuid_pengajuan_bayar,
        -- tbl_pembelian_pengajuan_bayar_a.nominal_pengajuan as nominal_pengajuan

		tbl_pembelian_a.kas_bank as kas_bank

        FROM tbl_pembelian tbl_pembelian_a 
		
		-- left join   tbl_pembelian_pengajuan_bayar  tbl_pembelian_pengajuan_bayar_a ON  tbl_pembelian_pengajuan_bayar_a.uuid_spop = tbl_pembelian_a.uuid_spop

		group by tbl_pembelian_a.uuid_spop

		order by tbl_pembelian_a.tgl_po asc
        ";

		// return $this->db->query($sql)->result();

		// print_r($this->db->query($sql)->result());


		$Data_supplier_tagihan = $this->db->query($sql)->result();


		// $Data_konsumen_tagihan = $this->Tbl_penjualan_model->konsumen_tagihan();
		// print_r($Data_konsumen_tagihan);
		// die;

		$data = array(
			'Data_supplier_tagihan' => $Data_supplier_tagihan,
			// 'Data_konsumen_tagihan' => $Data_konsumen_tagihan,
		);

		print_r($data);


		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/pembayaran/adminlte310_pembayaran_list_ke_supplier', $data);
	}



	public function pembayaran_dari_konsumen()
	{

		$sql = "SELECT SUM(tbl_penjualan_a.jumlah * tbl_penjualan_a.harga_satuan) as total_belanja, 
		tbl_penjualan_a.uuid_konsumen as uuid_konsumen, 
		tbl_penjualan_a.konsumen_nama as nama_konsumen

		-- tbl_penjualan_pembayaran_b.tgl_bayar as tgl_bayar,		
		-- tbl_penjualan_pembayaran_b.nmr_bukti_bayar as nmr_bukti_bayar,
		-- tbl_penjualan_pembayaran_b.nominal_bayar as nominal_bayar
		
		FROM tbl_penjualan tbl_penjualan_a

		-- left join   tbl_penjualan_pembayaran  tbl_penjualan_pembayaran_b ON  tbl_penjualan_pembayaran_b.uuid_konsumen = tbl_penjualan_a.uuid_konsumen
		
		-- WHERE uuid_konsumen
		GROUP BY tbl_penjualan_a.uuid_konsumen";

		$Data_konsumen_tagihan = $this->db->query($sql)->result();

		$data = array(
			// 'Data_supplier_tagihan' => $Data_supplier_tagihan,
			'Data_konsumen_tagihan' => $Data_konsumen_tagihan,
		);
		// print_r($data);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/pembayaran/adminlte310_pembayaran_list_dari_konsumen', $data);
	}


	public function tagihan_per_uuid_konsumen($uuid_konsumen = null)
	{

		// RIWAYAT TRANSAKSI PENJUALAN
		$bayar_text = "bayar";
		$proses_text = "proses";
		// or `proses_bayar`<>'proses' or `proses_bayar`<>'$bayar_text'
		$sql = "SELECT * FROM `tbl_penjualan` WHERE `uuid_konsumen`='$uuid_konsumen' and `proses_bayar` <> '$proses_text' and `proses_bayar` <> '$bayar_text' ";
		$Data_konsumen_tagihan = $this->db->query($sql)->result();

		// RIWAYAT PEMBAYARAN
		$sql = "SELECT * FROM `tbl_penjualan_pembayaran` WHERE `uuid_konsumen`='$uuid_konsumen'";
		$Data_konsumen_pembayaran = $this->db->query($sql)->result();

		// RIWAYAT TRANSAKSI PENJUALAN
		$sql = "SELECT * FROM `tbl_penjualan` WHERE `uuid_konsumen`='$uuid_konsumen' and `proses_bayar`='proses'";

		$Data_konsumen_proses_bayar = $this->db->query($sql)->result();

		// DATA KONSUMEN
		// $sql = "SELECT kode_konsumen,nama_konsumen,nmr_kontak_konsumen,alamat_konsumen FROM sys_konsumen WHERE uuid_konsumen='$uuid_konsumen'";

		// $Data_konsumen = $this->db->query($sql)->row();



		// RIWAYAT PENJUALAN ACCOUNTING
		$bayar_text = "bayar";
		$proses_text = "proses";
		// $sql = "SELECT * FROM ` tbl_penjualan_accounting` WHERE `uuid_konsumen`='$uuid_konsumen' and `proses_bayar` <> '$proses_text' or `proses_bayar` <> '$bayar_text' ";
		$sql = "SELECT SUM( tbl_penjualan_accounting.jumlah *  tbl_penjualan_accounting.harga_satuan) as total_belanja_accounting FROM `tbl_penjualan_accounting` WHERE `uuid_konsumen`='$uuid_konsumen' and (`proses_bayar` <> '$proses_text' or `proses_bayar` <> '$bayar_text') ";
		// $Data_konsumen_tagihan_accounting = $this->db->query($sql)->num_rows();

		if ($this->db->query($sql)->num_rows() > 0) {
			$GET_Data_konsumen_tagihan_accounting = $this->db->query($sql)->row()->total_belanja_accounting;
		} else {
			$GET_Data_konsumen_tagihan_accounting = 0;
		}

		// RIWAYAT PEMBAYARAN PENJUALAN ACCOUNTING

		$this->db->where('uuid_konsumen', $uuid_konsumen);
		$sys_konsumen_data = $this->db->get('sys_konsumen');

		// Default fallback agar aman saat UUID tidak ditemukan di sys_konsumen maupun sys_unit.
		$get_kode_konsumen = '';
		$get_nama_konsumen = (string) $uuid_konsumen;
		$get_nomor_kontak_konsumen = '';
		$get_alamat_konsumen = '';
		$Data_konsumen = null;

		if ($sys_konsumen_data->num_rows() > 0) {
			$sql_uuid_konsumen = "SELECT * FROM `sys_konsumen` WHERE `uuid_konsumen`='$uuid_konsumen'";
			$row_konsumen = $this->db->query($sql_uuid_konsumen)->row();
			if ($row_konsumen) {
				$get_kode_konsumen = isset($row_konsumen->kode_konsumen) ? $row_konsumen->kode_konsumen : '';
				$get_nama_konsumen = isset($row_konsumen->nama_konsumen) ? $row_konsumen->nama_konsumen : $get_nama_konsumen;
				$get_nomor_kontak_konsumen = isset($row_konsumen->nmr_kontak_konsumen) ? $row_konsumen->nmr_kontak_konsumen : '';
				$get_alamat_konsumen = isset($row_konsumen->alamat_konsumen) ? $row_konsumen->alamat_konsumen : '';
				$Data_konsumen = $row_konsumen;
			}
		} else {
			$sql_uuid_konsumen = "SELECT * FROM `sys_unit` WHERE `uuid_unit`='$uuid_konsumen'";
			$row_unit = $this->db->query($sql_uuid_konsumen)->row();
			if ($row_unit) {
				$get_kode_konsumen = isset($row_unit->kode_unit) ? $row_unit->kode_unit : '';
				$get_nama_konsumen = isset($row_unit->nama_unit) ? $row_unit->nama_unit : $get_nama_konsumen;
				$get_nomor_kontak_konsumen = isset($row_unit->keterangan) ? $row_unit->keterangan : '';
				$get_alamat_konsumen = isset($row_unit->keterangan) ? $row_unit->keterangan : '';
				$Data_konsumen = $row_unit;
			}
		}

		$data = array(
			'button' => 'Simpan',
			'action_nominal' => site_url('tbl_pembelian/create_pembayaran_per_uuid_konsumen_by_nominal_action/' . $uuid_konsumen),
			'action_pertransaksi' => site_url('tbl_pembelian/create_pembayaran_per_uuid_konsumen_by_transaksi_action/' . $uuid_konsumen),
			'nominal_bayar_input' => set_value('nominal_bayar_input'),

			'Data_konsumen_proses_bayar' => $Data_konsumen_proses_bayar,
			'Data_konsumen_tagihan' => $Data_konsumen_tagihan,
			'Data_konsumen_pembayaran' => $Data_konsumen_pembayaran,
			'GET_Data_konsumen_tagihan_accounting' => $GET_Data_konsumen_tagihan_accounting,

			'kode_konsumen' => $get_kode_konsumen,
			'nama_konsumen' => $get_nama_konsumen,
			'nmr_kontak_konsumen' => $get_nomor_kontak_konsumen,
			'alamat_konsumen' => $get_alamat_konsumen,
			'uuid_konsumen' => $uuid_konsumen,
		);


		// print_r($Data_konsumen_tagihan);

		// Script modal Edit Penjualan harus di footer (setelah jQuery), bukan di body view.
		$this->template->set('page_footer_scripts', $this->load->view(
			'anekadharma/pembayaran/partials/tagihan_edit_penjualan_script',
			array('uuid_konsumen' => $uuid_konsumen),
			TRUE
		));

		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/pembayaran/adminlte310_pembayaran_form_per_uuid_konsumen', $data);
	}


	public function create_pembayaran_per_uuid_konsumen_by_nominal_action($uuid_konsumen = null)
	{

		$get_data_kode_akun = $this->Sys_kode_akun_model->get_by_uuid_kode_akun($this->input->post('uuid_kode_akun_nominal', TRUE));

		$data = array(
			'tgl_input' => date("Y-m-d H:i:s"),
			'tgl_bayar' => date("Y-m-d H:i:s", strtotime($this->input->post('tanggal_bayar_input', TRUE))),
			'nominal_bayar' => preg_replace("/[^0-9]/", "", $this->input->post('nominal_bayar_input', TRUE)),
			'nmr_bukti_bayar' => $this->input->post('nomor_bayar_input', TRUE),
			'uuid_konsumen' => $uuid_konsumen,
			'uuid_kode_akun' => $get_data_kode_akun->uuid_kode_akun,
			'kode_akun' => $get_data_kode_akun->kode_akun,
			'nama_akun' => $get_data_kode_akun->nama_akun,
		);

		$this->Tbl_penjualan_pembayaran_model->insert($data);

		redirect(site_url('tbl_pembelian/pembayaran_dari_konsumen'));
	}

	public function create_pembayaran_per_uuid_konsumen_by_transaksi_action($uuid_konsumen = null)
	{

		// print_r($uuid_konsumen);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");

		$get_data_kode_akun = $this->Sys_kode_akun_model->get_by_uuid_kode_akun($this->input->post('uuid_kode_akun', TRUE));

		// PENJUALAN - hanya proses record yang sudah dipilih (klik Pilih Bayar)
		$sql = "select * from `tbl_penjualan` where `uuid_konsumen`='$uuid_konsumen' and `proses_bayar`='proses'";

		foreach ($this->db->query($sql)->result() as $list_data) {

			// print_r($list_data);
			// die;
			// Copy record dari tbl_penjualan ke tbl_penjualan_bayar
			$data = array(
				'tgl_input' => date("Y-m-d H:i:s"),
				'tgl_bayar' => date("Y-m-d H:i:s", strtotime($this->input->post('tanggal_bayar_input', TRUE))),
				// 'nominal_bayar' => preg_replace("/[^0-9]/", "", $this->input->post('nominal_bayar_input', TRUE)),
				'nmr_bukti_bayar' => $this->input->post('nomor_bayar_input_per_transaksi', TRUE),
				'uuid_konsumen' => $uuid_konsumen,
				// ALL FIELD FROM tbl_penjualan

				// 'tgl_bayar' => $list_data->tgl_bayar,
				'nominal_bayar' => $list_data->jumlah * $list_data->harga_satuan,
				// 'nmr_bukti_bayar' => $list_data->nmr_bukti_bayar,
				'uuid_penjualan' => $list_data->uuid_penjualan,
				'uuid_barang' => $list_data->uuid_barang,
				'tgl_input' => $list_data->tgl_input,
				'tgl_jual' => $list_data->tgl_jual,
				'nmrpesan' => $list_data->nmrpesan,
				'nmrkirim' => $list_data->nmrkirim,
				'konsumen_id' => $list_data->konsumen_id,
				'konsumen_nama' => $list_data->konsumen_nama,
				'kode_barang' => $list_data->kode_barang,
				'nama_barang' => $list_data->nama_barang,
				'uuid_unit' => $list_data->uuid_unit,
				'unit' => $list_data->unit,
				'satuan' => $list_data->satuan,
				'harga_satuan' => $list_data->harga_satuan,
				'jumlah' => $list_data->jumlah,
				'total_nominal' => $list_data->total_nominal,
				'umpphpsl22' => $list_data->umpphpsl22,
				'piutang' => $list_data->piutang,
				'penjualandpp' => $list_data->penjualandpp,
				'utangppn' => $list_data->utangppn,
				'uuid_kode_akun' => $get_data_kode_akun->uuid_kode_akun,
				'kode_akun' => $get_data_kode_akun->kode_akun,
				'nama_akun' => $get_data_kode_akun->nama_akun,

			);

			$this->Tbl_penjualan_pembayaran_model->insert($data);

			// Refresh / update data tbl_penjualan = update proses_bayar=bayar ,tgl-input, tgl_bayar dan nomor bukti bayar
			$data = array(
				'proses_bayar' => "bayar",
				'tgl_bayar_input' => date("Y-m-d H:i:s"),
				'tgl_bayar' => date("Y-m-d H:i:s", strtotime($this->input->post('tanggal_bayar_input', TRUE))),
				'nmr_bukti_bayar' => $this->input->post('nomor_bayar_input_per_transaksi', TRUE),
			);

			$this->Tbl_penjualan_model->update($list_data->id, $data);
		}
		// END OF PENJUALAN

		// PENJUALAN ACCOUNTING - hanya proses record yang sudah dipilih
		$sql = "select * from `tbl_penjualan_accounting` where `uuid_konsumen`='$uuid_konsumen' and `proses_bayar`='proses'";

		foreach ($this->db->query($sql)->result() as $list_data) {

			// Copy record dari tbl_penjualan_accounting ke tbl_penjualan_accounting_pembayaran
			$data = array(
				'tgl_input' => date("Y-m-d H:i:s"),
				'tgl_bayar' => date("Y-m-d H:i:s", strtotime($this->input->post('tanggal_bayar_input', TRUE))),
				// 'nominal_bayar' => preg_replace("/[^0-9]/", "", $this->input->post('nominal_bayar_input', TRUE)),
				'nmr_bukti_bayar' => $this->input->post('nomor_bayar_input_per_transaksi', TRUE),
				'uuid_konsumen' => $uuid_konsumen,
				// ALL FIELD FROM tbl_penjualan

				// 'tgl_bayar' => $list_data->tgl_bayar,
				'nominal_bayar' => $list_data->jumlah * $list_data->harga_satuan,
				// 'nmr_bukti_bayar' => $list_data->nmr_bukti_bayar,
				'uuid_penjualan' => $list_data->uuid_penjualan,
				'uuid_barang' => $list_data->uuid_barang,
				'tgl_input' => $list_data->tgl_input,
				'tgl_jual' => $list_data->tgl_jual,
				'nmrpesan' => $list_data->nmrpesan,
				'nmrkirim' => $list_data->nmrkirim,
				'konsumen_id' => $list_data->konsumen_id,
				'konsumen_nama' => $list_data->konsumen_nama,
				'kode_barang' => $list_data->kode_barang,
				'nama_barang' => $list_data->nama_barang,
				'uuid_unit' => $list_data->uuid_unit,
				'unit' => $list_data->unit,
				'satuan' => $list_data->satuan,
				'harga_satuan' => $list_data->harga_satuan,
				'jumlah' => $list_data->jumlah,
				'total_nominal' => $list_data->total_nominal,
				'umpphpsl22' => $list_data->umpphpsl22,
				'piutang' => $list_data->piutang,
				'penjualandpp' => $list_data->penjualandpp,
				'utangppn' => $list_data->utangppn,
				'uuid_kode_akun' => $get_data_kode_akun->uuid_kode_akun,
				'kode_akun' => $get_data_kode_akun->kode_akun,
				'nama_akun' => $get_data_kode_akun->nama_akun,

			);

			$this->Tbl_penjualan_accounting_pembayaran_model->insert($data);

			// Refresh / update data tbl_penjualan_accounting = update proses_bayar=bayar ,tgl-input, tgl_bayar dan nomor bukti bayar
			$data = array(
				'proses_bayar' => "bayar",
				'tgl_bayar_input' => date("Y-m-d H:i:s"),
				'tgl_bayar' => date("Y-m-d H:i:s", strtotime($this->input->post('tanggal_bayar_input', TRUE))),
				'nmr_bukti_bayar' => $this->input->post('nomor_bayar_input_per_transaksi', TRUE),
			);

			$this->Tbl_penjualan_accounting_model->update($list_data->id, $data);
		}
		// END OF PENJUALAN ACCOUNTING

		redirect(site_url('tbl_pembelian/tagihan_per_uuid_konsumen/' . $uuid_konsumen));
	}



	public function pilih_proses_bayar_pertransaksi($uuid_konsumen_selected = null, $uuid_penjualan_proses_selected = null)
	{
		$uuid_konsumen_selected = trim((string) $uuid_konsumen_selected);
		$uuid_penjualan_proses_selected = trim((string) $uuid_penjualan_proses_selected);

		if ($uuid_konsumen_selected === '' || $uuid_penjualan_proses_selected === '') {
			redirect(site_url('tbl_pembelian/pembayaran_dari_konsumen'));
			return;
		}

		// Ambil semua baris dokumen yang sama (uuid_penjualan / no pesan + no kirim)
		$rows = $this->_tagihan_fetch_penjualan_group('', $uuid_penjualan_proses_selected);
		$ids = array();

		if (!empty($rows)) {
			foreach ($rows as $r) {
				$proses = strtolower(trim((string) (isset($r->proses_bayar) ? $r->proses_bayar : '')));
				// Jangan sentuh yang sudah lunas
				if ($proses === 'bayar') {
					continue;
				}
				$ids[] = (int) $r->id;
			}
		} else {
			// Fallback: hanya baris yang diklik
			$seed = $this->db->where('uuid_penjualan_proses', $uuid_penjualan_proses_selected)->get('tbl_penjualan')->row();
			if (!empty($seed) && (int) $seed->id > 0) {
				$proses = strtolower(trim((string) (isset($seed->proses_bayar) ? $seed->proses_bayar : '')));
				if ($proses !== 'bayar') {
					$ids[] = (int) $seed->id;
				}
			}
		}

		$ids = array_values(array_unique(array_filter($ids)));
		if (!empty($ids)) {
			$this->db->where_in('id', $ids);
			$this->db->where('proses_bayar <>', 'bayar');
			$this->db->update('tbl_penjualan', array('proses_bayar' => 'proses'));
		}

		redirect(site_url('tbl_pembelian/tagihan_per_uuid_konsumen/' . $uuid_konsumen_selected));
	}

	public function batal_proses_bayar_pertransaksi($uuid_konsumen_selected = null, $uuid_penjualan_proses_selected = null)
	{
		$uuid_konsumen_selected = trim((string) $uuid_konsumen_selected);
		$uuid_penjualan_proses_selected = trim((string) $uuid_penjualan_proses_selected);

		if ($uuid_konsumen_selected === '' || $uuid_penjualan_proses_selected === '') {
			redirect(site_url('tbl_pembelian/pembayaran_dari_konsumen'));
			return;
		}

		// Batalkan seluruh grup dokumen (no pesan + no kirim / uuid_penjualan)
		$rows = $this->_tagihan_fetch_penjualan_group('', $uuid_penjualan_proses_selected);
		$ids = array();

		if (!empty($rows)) {
			foreach ($rows as $r) {
				$proses = strtolower(trim((string) (isset($r->proses_bayar) ? $r->proses_bayar : '')));
				if ($proses === 'proses') {
					$ids[] = (int) $r->id;
				}
			}
		} else {
			$seed = $this->db->where('uuid_penjualan_proses', $uuid_penjualan_proses_selected)->get('tbl_penjualan')->row();
			if (!empty($seed) && (int) $seed->id > 0) {
				$ids[] = (int) $seed->id;
			}
		}

		$ids = array_values(array_unique(array_filter($ids)));
		if (!empty($ids)) {
			$this->db->where_in('id', $ids);
			$this->db->where('proses_bayar', 'proses');
			$this->db->update('tbl_penjualan', array('proses_bayar' => 'belum_bayar'));
		}

		redirect(site_url('tbl_pembelian/tagihan_per_uuid_konsumen/' . $uuid_konsumen_selected));
	}

	/**
	 * Parse angka format Indonesia: 8.000,45 → 8000.45 ; 8000,45 → 8000.45
	 */
	private function _tagihan_parse_angka($value)
	{
		$value = trim((string) $value);
		if ($value === '') {
			return 0.0;
		}
		$value = str_replace(' ', '', $value);
		if (strpos($value, ',') !== false) {
			// Format ID: titik = ribuan, koma = desimal
			$value = str_replace('.', '', $value);
			$value = str_replace(',', '.', $value);
		} else {
			// Hanya titik: jika 1 titik dan digit belakang <= 2 anggap desimal, selain itu ribuan
			$parts = explode('.', $value);
			if (count($parts) > 2) {
				$value = str_replace('.', '', $value);
			} elseif (count($parts) === 2 && strlen($parts[1]) > 2) {
				$value = str_replace('.', '', $value);
			}
		}
		$value = preg_replace('/[^0-9.\-]/', '', $value);
		return is_numeric($value) ? (float) $value : 0.0;
	}

	/**
	 * Format nominal: tampilkan desimal jika ada pecahan.
	 */
	private function _tagihan_fmt_nominal($angka, $force_decimals = null)
	{
		$angka = (float) $angka;
		if ($force_decimals !== null) {
			return number_format($angka, (int) $force_decimals, ',', '.');
		}
		if (abs($angka - round($angka)) < 0.0000001) {
			return number_format($angka, 0, ',', '.');
		}
		return number_format($angka, 2, ',', '.');
	}

	/**
	 * Ambil semua baris penjualan satu grup dokumen:
	 * - uuid_penjualan yang sama, ATAU
	 * - nomor pesan + nomor kirim + konsumen yang sama.
	 */
	private function _tagihan_fetch_penjualan_group($uuid_penjualan = '', $uuid_penjualan_proses = '', $uuid_konsumen = '', $nmrpesan = '', $nmrkirim = '')
	{
		$uuid_penjualan = trim((string) $uuid_penjualan);
		$uuid_penjualan_proses = trim((string) $uuid_penjualan_proses);
		$uuid_konsumen = trim((string) $uuid_konsumen);
		$nmrpesan = trim((string) $nmrpesan);
		$nmrkirim = trim((string) $nmrkirim);

		$seed = null;
		if ($uuid_penjualan_proses !== '') {
			$seed = $this->db->where('uuid_penjualan_proses', $uuid_penjualan_proses)->get('tbl_penjualan')->row();
		}
		if (empty($seed) && $uuid_penjualan !== '') {
			$seed = $this->db->where('uuid_penjualan', $uuid_penjualan)->order_by('id', 'ASC')->limit(1)->get('tbl_penjualan')->row();
		}

		if (!empty($seed)) {
			if ($uuid_penjualan === '' && !empty($seed->uuid_penjualan)) {
				$uuid_penjualan = trim((string) $seed->uuid_penjualan);
			}
			if ($uuid_konsumen === '' && !empty($seed->uuid_konsumen)) {
				$uuid_konsumen = trim((string) $seed->uuid_konsumen);
			}
			if ($nmrpesan === '' && !empty($seed->nmrpesan)) {
				$nmrpesan = trim((string) $seed->nmrpesan);
			}
			if ($nmrkirim === '' && !empty($seed->nmrkirim)) {
				$nmrkirim = trim((string) $seed->nmrkirim);
			}
		}

		$this->db->group_start();
		if ($uuid_penjualan !== '') {
			$this->db->where('uuid_penjualan', $uuid_penjualan);
		} elseif ($uuid_penjualan_proses !== '') {
			$this->db->where('uuid_penjualan_proses', $uuid_penjualan_proses);
		} else {
			$this->db->where('1 = 0', null, false);
		}

		// Perluas ke semua baris dokumen yang sama (no pesan + no kirim + konsumen)
		if ($uuid_konsumen !== '' && ($nmrpesan !== '' || $nmrkirim !== '')) {
			$this->db->or_group_start();
			$this->db->where('uuid_konsumen', $uuid_konsumen);
			if ($nmrpesan !== '') {
				$this->db->where('nmrpesan', $nmrpesan);
			}
			if ($nmrkirim !== '') {
				$this->db->where('nmrkirim', $nmrkirim);
			}
			$this->db->group_end();
		}
		$this->db->group_end();
		$this->db->order_by('id', 'ASC');
		$rows = $this->db->get('tbl_penjualan')->result();

		if (empty($rows) && $uuid_penjualan_proses !== '') {
			$this->db->where('uuid_penjualan_proses', $uuid_penjualan_proses);
			$this->db->order_by('id', 'ASC');
			$rows = $this->db->get('tbl_penjualan')->result();
		}

		return is_array($rows) ? $rows : array();
	}

	/**
	 * Hitung total nominal grup penjualan (uuid_penjualan / nmrpesan+nmrkirim).
	 */
	private function _tagihan_sum_penjualan_group($uuid_penjualan = '', $uuid_konsumen = '', $nmrpesan = '', $nmrkirim = '')
	{
		$rows = $this->_tagihan_fetch_penjualan_group($uuid_penjualan, '', $uuid_konsumen, $nmrpesan, $nmrkirim);
		$total = 0.0;
		foreach ($rows as $r) {
			$total += (float) $r->total_nominal;
		}
		return array(
			'total' => $total,
			'row_count' => count($rows),
			'rows' => $rows,
		);
	}

	/**
	 * AJAX: detail penjualan untuk modal Edit Penjualan di halaman tagihan.
	 * Ambil semua baris satu transaksi (uuid_penjualan / no pesan+kirim), validasi total.
	 */
	public function ajax_detail_penjualan_tagihan()
	{
		header('Content-Type: application/json; charset=utf-8');

		$uuid_penjualan = trim((string) $this->input->post('uuid_penjualan', TRUE));
		$uuid_penjualan_proses = trim((string) $this->input->post('uuid_penjualan_proses', TRUE));
		$total_nominal_record = $this->_tagihan_parse_angka($this->input->post('total_nominal_record', TRUE));

		if ($uuid_penjualan === '' && $uuid_penjualan_proses === '') {
			echo json_encode(array(
				'success' => false,
				'message' => 'Parameter penjualan tidak lengkap.',
			));
			return;
		}

		$rows = $this->_tagihan_fetch_penjualan_group($uuid_penjualan, $uuid_penjualan_proses);

		if (empty($rows)) {
			echo json_encode(array(
				'success' => false,
				'message' => 'Data penjualan tidak ditemukan.',
			));
			return;
		}

		$detail = array();
		$total_detail = 0;
		$total_hitung = 0;
		$clicked_found = false;
		$meta = array(
			'nmrpesan' => '',
			'nmrkirim' => '',
			'tgl_jual' => '',
			'tgl_jual_raw' => '',
			'konsumen_nama' => '',
			'uuid_konsumen' => '',
			'uuid_unit' => '',
			'unit' => '',
			'barang_jasa' => '',
			'kategori' => '',
			'bulan_label' => '',
			'bulan_key' => '',
			'uuid_penjualan' => $uuid_penjualan,
			'uuid_penjualan_proses' => $uuid_penjualan_proses,
			'id_persediaan_barang' => 0,
		);

		foreach ($rows as $r) {
			$line_total = (float) $r->total_nominal;
			$line_calc = ((float) $r->jumlah) * ((float) $r->harga_satuan);
			$total_detail += $line_total;
			$total_hitung += $line_calc;

			$is_clicked = ($uuid_penjualan_proses !== '' && (string) $r->uuid_penjualan_proses === $uuid_penjualan_proses);
			if ($is_clicked) {
				$clicked_found = true;
			}

			if ($meta['nmrpesan'] === '' && !empty($r->nmrpesan)) {
				$meta['nmrpesan'] = $r->nmrpesan;
			}
			if ($meta['nmrkirim'] === '' && !empty($r->nmrkirim)) {
				$meta['nmrkirim'] = $r->nmrkirim;
			}
			if ($meta['tgl_jual'] === '' && !empty($r->tgl_jual)) {
				$meta['tgl_jual'] = date('d M Y', strtotime($r->tgl_jual));
				$meta['tgl_jual_raw'] = date('Y-m-d', strtotime($r->tgl_jual));
				$meta['bulan_key'] = date('Y-m', strtotime($r->tgl_jual));
				$meta['bulan_label'] = date('m/Y', strtotime($r->tgl_jual));
			}
			if ($meta['konsumen_nama'] === '' && !empty($r->konsumen_nama)) {
				$meta['konsumen_nama'] = $r->konsumen_nama;
			}
			if ($meta['uuid_konsumen'] === '' && !empty($r->uuid_konsumen)) {
				$meta['uuid_konsumen'] = $r->uuid_konsumen;
			}
			if ($meta['uuid_unit'] === '' && !empty($r->uuid_unit)) {
				$meta['uuid_unit'] = $r->uuid_unit;
			}
			if ($meta['unit'] === '' && !empty($r->unit)) {
				$meta['unit'] = $r->unit;
			}
			if ($meta['barang_jasa'] === '' && !empty($r->barang_jasa)) {
				$meta['barang_jasa'] = $r->barang_jasa;
			}
			if (empty($meta['id_persediaan_barang']) && !empty($r->id_persediaan_barang)) {
				$meta['id_persediaan_barang'] = (int) $r->id_persediaan_barang;
			}
			// Prioritas id_persediaan dari baris yang diklik
			if ($is_clicked && !empty($r->id_persediaan_barang)) {
				$meta['id_persediaan_barang'] = (int) $r->id_persediaan_barang;
			}
			if ($meta['uuid_penjualan'] === '' && !empty($r->uuid_penjualan)) {
				$meta['uuid_penjualan'] = $r->uuid_penjualan;
			}

			$detail[] = array(
				'id' => (int) $r->id,
				'uuid_penjualan' => $r->uuid_penjualan,
				'uuid_penjualan_proses' => $r->uuid_penjualan_proses,
				'uuid_konsumen' => $r->uuid_konsumen,
				'tgl_jual' => !empty($r->tgl_jual) ? date('d M Y', strtotime($r->tgl_jual)) : '',
				'tgl_jual_raw' => !empty($r->tgl_jual) ? date('Y-m-d', strtotime($r->tgl_jual)) : '',
				'nmrpesan' => $r->nmrpesan,
				'nmrkirim' => $r->nmrkirim,
				'kode_barang' => $r->kode_barang,
				'nama_barang' => $r->nama_barang,
				'jumlah' => (float) $r->jumlah,
				'jumlah_fmt' => $this->_tagihan_fmt_nominal($r->jumlah),
				'satuan' => $r->satuan,
				'harga_satuan' => (float) $r->harga_satuan,
				'harga_satuan_fmt' => $this->_tagihan_fmt_nominal($r->harga_satuan),
				'total_nominal' => $line_total,
				'total_nominal_fmt' => $this->_tagihan_fmt_nominal($r->total_nominal),
				'line_ok' => abs($line_total - $line_calc) < 0.01,
				'is_clicked' => $is_clicked,
				'proses_bayar' => isset($r->proses_bayar) ? $r->proses_bayar : '',
				'can_edit' => !in_array(strtolower(trim((string) (isset($r->proses_bayar) ? $r->proses_bayar : ''))), array('bayar'), true),
			);
		}

		// Resolve kategori dari persediaan terkait (field kategori) / barang_jasa penjualan
		$this->load->helper('pembelian_persediaan');
		$kategori_resolved = '';
		if (!empty($meta['id_persediaan_barang'])) {
			$row_pers = $this->Persediaan_model->get_by_id((int) $meta['id_persediaan_barang']);
			if (!empty($row_pers) && isset($row_pers->kategori)) {
				$kategori_resolved = trim((string) $row_pers->kategori);
			}
		}
		if ($kategori_resolved === '' && $meta['barang_jasa'] !== '') {
			$kategori_resolved = trim((string) $meta['barang_jasa']);
		}
		if ($kategori_resolved === '' && !empty($detail)) {
			// fallback: cek nama mengandung "jasa"
			$nm = strtolower((string) (isset($detail[0]['nama_barang']) ? $detail[0]['nama_barang'] : ''));
			if (strpos($nm, 'jasa') !== false) {
				$kategori_resolved = 'jasa';
			} else {
				$kategori_resolved = 'barang';
			}
		}
		if ($kategori_resolved === '') {
			$kategori_resolved = 'barang';
		}
		$meta['kategori'] = $kategori_resolved;
		$meta['barang_jasa'] = penjualan_is_kategori_jasa($kategori_resolved) ? 'jasa' : 'barang';

		// Valid: total detail penjualan = nominal record diklik / total grup dokumen.
		$is_single = count($detail) === 1;
		$total_match_record = abs($total_detail - $total_nominal_record) < 0.01;
		$data_konsisten = abs($total_detail - $total_hitung) < 0.01;
		$valid = $data_konsisten && ($total_match_record || ($clicked_found && !$is_single) || count($detail) > 1);

		echo json_encode(array(
			'success' => true,
			'meta' => $meta,
			'rows' => $detail,
			'total_detail' => $total_detail,
			'total_detail_fmt' => $this->_tagihan_fmt_nominal($total_detail),
			'total_hitung' => $total_hitung,
			'total_hitung_fmt' => $this->_tagihan_fmt_nominal($total_hitung),
			'total_nominal_record' => $total_nominal_record,
			'total_nominal_record_fmt' => $this->_tagihan_fmt_nominal($total_nominal_record),
			'total_match_record' => $total_match_record,
			'data_konsisten' => $data_konsisten,
			'valid' => $valid,
			'row_count' => count($detail),
			'url_edit' => site_url('Tbl_penjualan/update_penjualan/' . ($uuid_penjualan_proses !== '' ? $uuid_penjualan_proses : (isset($detail[0]['uuid_penjualan_proses']) ? $detail[0]['uuid_penjualan_proses'] : ''))),
		));
	}

	/**
	 * AJAX: update baris penjualan dari modal tagihan.
	 */
	public function ajax_update_penjualan_tagihan()
	{
		header('Content-Type: application/json; charset=utf-8');

		$id = (int) $this->input->post('id', TRUE);
		if ($id <= 0) {
			echo json_encode(array('success' => false, 'message' => 'ID penjualan tidak valid.'));
			return;
		}

		$row = $this->Tbl_penjualan_model->get_by_id($id);
		if (empty($row)) {
			echo json_encode(array('success' => false, 'message' => 'Data penjualan tidak ditemukan.'));
			return;
		}

		$proses = strtolower(trim((string) (isset($row->proses_bayar) ? $row->proses_bayar : '')));
		if ($proses === 'bayar') {
			echo json_encode(array('success' => false, 'message' => 'Data sudah lunas/bayar, tidak bisa diubah.'));
			return;
		}

		$jumlah = $this->_tagihan_parse_angka($this->input->post('jumlah', TRUE));
		$harga_satuan = $this->_tagihan_parse_angka($this->input->post('harga_satuan', TRUE));
		$total_nominal = round($jumlah * $harga_satuan, 2);

		$tgl_jual_raw = trim((string) $this->input->post('tgl_jual', TRUE));
		$tgl_jual = $row->tgl_jual;
		if ($tgl_jual_raw !== '') {
			$ts = strtotime($tgl_jual_raw);
			if ($ts !== false) {
				$tgl_jual = date('Y-m-d H:i:s', $ts);
			}
		}

		$data = array(
			'tgl_jual' => $tgl_jual,
			'nmrpesan' => $this->input->post('nmrpesan', TRUE),
			'nmrkirim' => $this->input->post('nmrkirim', TRUE),
			'kode_barang' => $this->input->post('kode_barang', TRUE),
			'nama_barang' => $this->input->post('nama_barang', TRUE),
			'satuan' => $this->input->post('satuan', TRUE),
			'jumlah' => $jumlah,
			'harga_satuan' => $harga_satuan,
			'total_nominal' => $total_nominal,
		);

		$this->Tbl_penjualan_model->update($id, $data);

		$uuid_pj = isset($row->uuid_penjualan) ? $row->uuid_penjualan : '';
		$total_detail_all = $total_nominal;
		if ($uuid_pj !== '') {
			$this->db->select_sum('total_nominal');
			$this->db->where('uuid_penjualan', $uuid_pj);
			$sum_row = $this->db->get('tbl_penjualan')->row();
			$total_detail_all = !empty($sum_row) && isset($sum_row->total_nominal) ? (float) $sum_row->total_nominal : $total_nominal;
		}

		echo json_encode(array(
			'success' => true,
			'message' => 'Data penjualan berhasil diupdate.',
			'total_nominal' => $total_nominal,
			'total_nominal_fmt' => $this->_tagihan_fmt_nominal($total_nominal),
			'total_detail' => $total_detail_all,
			'total_detail_fmt' => $this->_tagihan_fmt_nominal($total_detail_all),
			'uuid_penjualan' => $uuid_pj,
		));
	}

	/**
	 * AJAX: tambah baris penjualan baru (CRUD create) di modal tagihan.
	 */
	public function ajax_create_penjualan_tagihan()
	{
		header('Content-Type: application/json; charset=utf-8');

		$uuid_penjualan = trim((string) $this->input->post('uuid_penjualan', TRUE));
		$ref_id = (int) $this->input->post('ref_id', TRUE);

		$ref = null;
		if ($ref_id > 0) {
			$ref = $this->Tbl_penjualan_model->get_by_id($ref_id);
		}
		if (empty($ref) && $uuid_penjualan !== '') {
			$this->db->where('uuid_penjualan', $uuid_penjualan);
			$this->db->order_by('id', 'ASC');
			$this->db->limit(1);
			$ref = $this->db->get('tbl_penjualan')->row();
		}

		if (empty($ref)) {
			echo json_encode(array('success' => false, 'message' => 'Referensi penjualan tidak ditemukan.'));
			return;
		}

		$jumlah = $this->_tagihan_parse_angka($this->input->post('jumlah', TRUE));
		$harga_satuan = $this->_tagihan_parse_angka($this->input->post('harga_satuan', TRUE));
		if ($jumlah <= 0) {
			$jumlah = 1;
		}
		$total_nominal = round($jumlah * $harga_satuan, 2);

		$tgl_jual_raw = trim((string) $this->input->post('tgl_jual', TRUE));
		$tgl_jual = $ref->tgl_jual;
		if ($tgl_jual_raw !== '') {
			$ts = strtotime($tgl_jual_raw);
			if ($ts !== false) {
				$tgl_jual = date('Y-m-d H:i:s', $ts);
			}
		}

		$nmrpesan = $this->input->post('nmrpesan', TRUE);
		$nmrkirim = $this->input->post('nmrkirim', TRUE);
		$kode_barang = $this->input->post('kode_barang', TRUE);
		$nama_barang = $this->input->post('nama_barang', TRUE);
		$satuan = $this->input->post('satuan', TRUE);

		$data = array(
			'uuid_penjualan' => $ref->uuid_penjualan,
			'uuid_persediaan' => isset($ref->uuid_persediaan) ? $ref->uuid_persediaan : null,
			'id_persediaan_barang' => isset($ref->id_persediaan_barang) ? (int) $ref->id_persediaan_barang : 0,
			'uuid_barang' => isset($ref->uuid_barang) ? $ref->uuid_barang : null,
			'tgl_input' => date('Y-m-d H:i:s'),
			'tgl_jual' => $tgl_jual,
			'nmrpesan' => ($nmrpesan !== null && $nmrpesan !== '') ? $nmrpesan : $ref->nmrpesan,
			'nmrkirim' => ($nmrkirim !== null && $nmrkirim !== '') ? $nmrkirim : $ref->nmrkirim,
			'uuid_konsumen' => $ref->uuid_konsumen,
			'konsumen_id' => isset($ref->konsumen_id) ? $ref->konsumen_id : null,
			'konsumen_nama' => isset($ref->konsumen_nama) ? $ref->konsumen_nama : null,
			'kode_barang' => ($kode_barang !== null && $kode_barang !== '') ? $kode_barang : $ref->kode_barang,
			'nama_barang' => ($nama_barang !== null && $nama_barang !== '') ? $nama_barang : $ref->nama_barang,
			'uuid_unit' => isset($ref->uuid_unit) ? $ref->uuid_unit : null,
			'unit' => isset($ref->unit) ? $ref->unit : null,
			'satuan' => ($satuan !== null && $satuan !== '') ? $satuan : $ref->satuan,
			'harga_satuan' => $harga_satuan > 0 ? $harga_satuan : (float) $ref->harga_satuan,
			'jumlah' => $jumlah,
			'total_nominal' => $total_nominal > 0 ? $total_nominal : ((float) $ref->harga_satuan * $jumlah),
			'umpphpsl22' => isset($ref->umpphpsl22) ? $ref->umpphpsl22 : 0,
			'piutang' => isset($ref->piutang) ? $ref->piutang : 0,
			'penjualandpp' => isset($ref->penjualandpp) ? $ref->penjualandpp : 0,
			'utangppn' => isset($ref->utangppn) ? $ref->utangppn : 0,
			'cetak_bukti_penjualan' => 0,
			'id_usr' => $this->session->userdata('id_users') ? $this->session->userdata('id_users') : (isset($ref->id_usr) ? $ref->id_usr : null),
			'proses_bayar' => 'belum_bayar',
			'barang_jasa' => isset($ref->barang_jasa) ? $ref->barang_jasa : null,
		);

		// insert_new biasanya generate uuid_penjualan_proses
		if (method_exists($this->Tbl_penjualan_model, 'insert_add_barang')) {
			$this->Tbl_penjualan_model->insert_add_barang($data);
		} else {
			$this->db->set('uuid_penjualan_proses', "replace(uuid(),'-','')", FALSE);
			$this->db->insert('tbl_penjualan', $data);
		}

		echo json_encode(array(
			'success' => true,
			'message' => 'Baris penjualan berhasil ditambahkan.',
			'uuid_penjualan' => $ref->uuid_penjualan,
		));
	}

	/**
	 * AJAX: hapus baris penjualan dari modal tagihan.
	 */
	public function ajax_delete_penjualan_tagihan()
	{
		header('Content-Type: application/json; charset=utf-8');

		$id = (int) $this->input->post('id', TRUE);
		if ($id <= 0) {
			echo json_encode(array('success' => false, 'message' => 'ID penjualan tidak valid.'));
			return;
		}

		$row = $this->Tbl_penjualan_model->get_by_id($id);
		if (empty($row)) {
			echo json_encode(array('success' => false, 'message' => 'Data penjualan tidak ditemukan.'));
			return;
		}

		$proses = strtolower(trim((string) (isset($row->proses_bayar) ? $row->proses_bayar : '')));
		if ($proses === 'bayar') {
			echo json_encode(array('success' => false, 'message' => 'Data sudah lunas/bayar, tidak bisa dihapus.'));
			return;
		}

		$this->Tbl_penjualan_model->delete($id);

		echo json_encode(array(
			'success' => true,
			'message' => 'Data penjualan berhasil dihapus.',
			'uuid_penjualan' => isset($row->uuid_penjualan) ? $row->uuid_penjualan : '',
		));
	}

	/**
	 * AJAX: daftar persediaan (barang/jasa) untuk Tambah Barang di modal tagihan.
	 * Filter berdasarkan field kategori:
	 * - kategori = jasa  → hanya data persediaan jasa
	 * - kategori = barang (atau non-jasa) → persediaan non-jasa sesuai bulan/tahun tgl jual
	 */
	public function ajax_list_persediaan_tagihan()
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('pembelian_persediaan');

		$uuid_penjualan = trim((string) $this->input->post('uuid_penjualan', TRUE));
		$tgl_jual = trim((string) $this->input->post('tgl_jual', TRUE));
		$uuid_unit = trim((string) $this->input->post('uuid_unit', TRUE));
		$tipe = strtolower(trim((string) $this->input->post('tipe', TRUE)));
		$kategori_post = strtolower(trim((string) $this->input->post('kategori', TRUE)));
		$id_persediaan_ref = (int) $this->input->post('id_persediaan_barang', TRUE);

		$row_header = null;
		if ($uuid_penjualan !== '') {
			$row_header = $this->Tbl_penjualan_model->get_ROW_by_uuid_penjualan_first_row($uuid_penjualan);
			if (empty($row_header)) {
				$row_header = $this->Tbl_penjualan_model->get_all_by_uuid_penjualan_first_row($uuid_penjualan);
			}
		}

		if ($tgl_jual === '' && !empty($row_header) && !empty($row_header->tgl_jual)) {
			$tgl_jual = date('Y-m-d', strtotime($row_header->tgl_jual));
		}
		if ($uuid_unit === '' && !empty($row_header) && !empty($row_header->uuid_unit)) {
			$uuid_unit = trim((string) $row_header->uuid_unit);
		}
		if ($id_persediaan_ref <= 0 && !empty($row_header) && !empty($row_header->id_persediaan_barang)) {
			$id_persediaan_ref = (int) $row_header->id_persediaan_barang;
		}

		// Resolve kategori: POST → persediaan.kategori → penjualan.barang_jasa → default barang
		$kategori = $kategori_post;
		if ($kategori === '' && $id_persediaan_ref > 0) {
			$row_pers = $this->Persediaan_model->get_by_id($id_persediaan_ref);
			if (!empty($row_pers) && isset($row_pers->kategori) && trim((string) $row_pers->kategori) !== '') {
				$kategori = strtolower(trim((string) $row_pers->kategori));
			}
		}
		if ($kategori === '' && $tipe !== '') {
			$kategori = $tipe;
		}
		if ($kategori === '' && !empty($row_header) && !empty($row_header->barang_jasa)) {
			$kategori = strtolower(trim((string) $row_header->barang_jasa));
		}
		if ($kategori === '' && !empty($row_header) && !empty($row_header->nama_barang)
			&& stripos((string) $row_header->nama_barang, 'jasa') !== false) {
			$kategori = 'jasa';
		}
		if ($kategori === '') {
			$kategori = 'barang';
		}

		$is_jasa = penjualan_is_kategori_jasa($kategori);
		$tipe = $is_jasa ? 'jasa' : 'barang';

		if ($tgl_jual === '') {
			echo json_encode(array('success' => false, 'message' => 'Tanggal jual tidak ditemukan.'));
			return;
		}

		try {
			penjualan_sync_filter_bulan_from_tgl_jual($this, $tgl_jual);
			if ($uuid_unit !== '') {
				penjualan_ensure_persediaan_kolom_unit($this, $uuid_unit);
			}

			if ($is_jasa) {
				// Kategori JASA → tampilkan hanya data jasa
				$stock_rows = penjualan_get_stock_persediaan_jasa_rows($this, $tgl_jual, $uuid_unit);
			} else {
				// Kategori BARANG (atau non-jasa) → persediaan bulan/tahun sesuai, exclude jasa
				$stock_rows = penjualan_get_stock_persediaan_rows($this, $tgl_jual, $uuid_unit);
			}
		} catch (Exception $e) {
			echo json_encode(array('success' => false, 'message' => $e->getMessage()));
			return;
		}

		$kolom_unit = penjualan_resolve_kolom_persediaan_unit($this, $uuid_unit);
		$label_unit = $kolom_unit ? penjualan_get_label_kolom_unit($kolom_unit) : '';
		$bulan_label = date('m/Y', strtotime($tgl_jual));
		$bulan_key = date('Y-m', strtotime($tgl_jual));

		$list = array();
		$no = 0;
		foreach ($stock_rows as $s) {
			if (empty($s->id) || trim((string) $s->nama_barang_beli) === '') {
				continue;
			}

			$kat_row = isset($s->kategori_barang) ? strtolower(trim((string) $s->kategori_barang)) : '';
			// Double-check filter kategori di sisi PHP
			if ($is_jasa) {
				if ($kat_row !== '' && !penjualan_is_kategori_jasa($kat_row)) {
					continue;
				}
			} else {
				if (penjualan_is_kategori_jasa($kat_row)) {
					continue;
				}
			}

			$sisa = penjualan_get_sisa_stock_penjualan($s, $kolom_unit);
			$nilai_unit = $kolom_unit ? (int) floor(penjualan_get_nilai_kolom_unit($s, $kolom_unit)) : 0;
			$tgl_po_fmt = '';
			if (!empty($s->tanggal_beli) && $s->tanggal_beli !== '0000-00-00') {
				$tgl_po_fmt = date('d M Y', strtotime($s->tanggal_beli));
			} elseif (!empty($s->tanggal)) {
				$ts = strtotime($s->tanggal);
				if ($ts !== false) {
					$tgl_po_fmt = date('d M Y', $ts);
				}
			}

			$list[] = array(
				'no' => ++$no,
				'id' => (int) $s->id,
				'uuid_persediaan' => isset($s->uuid_persediaan) ? $s->uuid_persediaan : '',
				'uuid_barang' => isset($s->uuid_barang) ? $s->uuid_barang : '',
				'kode_barang' => isset($s->kode_barang) ? $s->kode_barang : '',
				'nama_barang' => $s->nama_barang_beli,
				'satuan' => isset($s->satuan_persediaan) ? $s->satuan_persediaan : '',
				'harga_satuan' => (float) $s->harga_satuan_persediaan,
				'harga_satuan_fmt' => function_exists('nominal') ? nominal($s->harga_satuan_persediaan) : number_format((float) $s->harga_satuan_persediaan, 0, ',', '.'),
				'sisa_stock' => (int) $sisa,
				'sisa_stock_fmt' => function_exists('nominal') ? nominal($sisa) : number_format((int) $sisa, 0, ',', '.'),
				'nilai_unit' => $nilai_unit,
				'label_unit' => $label_unit,
				'spop' => isset($s->spop) ? $s->spop : '',
				'kategori' => isset($s->kategori_barang) ? $s->kategori_barang : '',
				'tgl_po' => $tgl_po_fmt,
				'bisa_pilih' => ($sisa > 0),
			);
		}

		echo json_encode(array(
			'success' => true,
			'tipe' => $tipe,
			'kategori' => $kategori,
			'tgl_jual' => $tgl_jual,
			'bulan_label' => $bulan_label,
			'bulan_key' => $bulan_key,
			'uuid_unit' => $uuid_unit,
			'label_unit' => $label_unit,
			'row_count' => count($list),
			'rows' => $list,
		));
	}

	/**
	 * AJAX: tambah barang/jasa dari persediaan ke penjualan yang sedang diproses (modal tagihan).
	 */
	public function ajax_tambah_barang_dari_persediaan_tagihan()
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('pembelian_persediaan');

		$uuid_penjualan = trim((string) $this->input->post('uuid_penjualan', TRUE));
		$id_persediaan = (int) $this->input->post('id_persediaan_barang', TRUE);
		$uuid_persediaan_post = trim((string) $this->input->post('uuid_persediaan', TRUE));
		$jumlah = $this->_tagihan_parse_angka($this->input->post('jumlah', TRUE));
		// Jumlah stok biasanya bilangan bulat; tetap izinkan pecahan jika diisi
		if ($jumlah <= 0) {
			echo json_encode(array('success' => false, 'message' => 'Jumlah wajib diisi dan lebih dari 0.'));
			return;
		}

		if ($uuid_penjualan === '') {
			echo json_encode(array('success' => false, 'message' => 'UUID penjualan tidak valid.'));
			return;
		}

		$row_header = $this->Tbl_penjualan_model->get_ROW_by_uuid_penjualan_first_row($uuid_penjualan);
		if (empty($row_header)) {
			$row_header = $this->Tbl_penjualan_model->get_all_by_uuid_penjualan_first_row($uuid_penjualan);
		}
		if (empty($row_header)) {
			echo json_encode(array('success' => false, 'message' => 'Data penjualan tidak ditemukan.'));
			return;
		}

		$data_barang = null;
		if ($uuid_persediaan_post !== '') {
			$data_barang = $this->Persediaan_model->get_by_uuid_persediaan($uuid_persediaan_post);
			if (empty($data_barang)) {
				$data_barang = $this->db->where('uuid_persediaan', $uuid_persediaan_post)->get('persediaan')->row();
			}
		}
		if (empty($data_barang) && $id_persediaan > 0) {
			$data_barang = $this->Persediaan_model->get_by_id($id_persediaan);
		}
		if (empty($data_barang)) {
			echo json_encode(array('success' => false, 'message' => 'Barang persediaan tidak ditemukan.'));
			return;
		}

		$id_persediaan = (int) $data_barang->id;
		$uuid_persediaan = trim((string) (isset($data_barang->uuid_persediaan) ? $data_barang->uuid_persediaan : ''));
		if ($uuid_persediaan === '') {
			echo json_encode(array('success' => false, 'message' => 'Persediaan tidak memiliki uuid_persediaan.'));
			return;
		}

		$uuid_barang_simpan = trim((string) (isset($data_barang->uuid_barang) ? $data_barang->uuid_barang : ''));
		if ($uuid_barang_simpan === '') {
			$uuid_barang_simpan = $uuid_persediaan;
		}

		$is_jasa = ($this->db->field_exists('kategori', 'persediaan')
			&& penjualan_is_kategori_jasa(isset($data_barang->kategori) ? $data_barang->kategori : ''));
		$header_jasa = (strtolower(trim((string) (isset($row_header->barang_jasa) ? $row_header->barang_jasa : ''))) === 'jasa');

		$uuid_unit = trim((string) (isset($row_header->uuid_unit) ? $row_header->uuid_unit : ''));
		$nama_unit = trim((string) (isset($row_header->unit) ? $row_header->unit : ''));
		if ($uuid_unit === '') {
			echo json_encode(array('success' => false, 'message' => 'Unit penjualan tidak ditemukan pada data penjualan.'));
			return;
		}

		$hasil_ensure_unit = penjualan_ensure_persediaan_kolom_unit($this, $uuid_unit);
		if (empty($hasil_ensure_unit['ok'])) {
			echo json_encode(array(
				'success' => false,
				'message' => isset($hasil_ensure_unit['message']) ? $hasil_ensure_unit['message'] : 'Gagal menyiapkan kolom unit.',
			));
			return;
		}

		$kolom_unit = penjualan_resolve_kolom_persediaan_unit($this, $uuid_unit);
		$sisa_stock = penjualan_get_sisa_stock_penjualan($data_barang, $kolom_unit);
		if ($jumlah > $sisa_stock) {
			echo json_encode(array(
				'success' => false,
				'message' => 'Jumlah melebihi stok tersedia (' . (int) $sisa_stock . ').',
			));
			return;
		}

		$harga_satuan = $this->_tagihan_parse_angka($this->input->post('harga_satuan', TRUE));
		if ($harga_satuan <= 0) {
			$harga_satuan = isset($data_barang->hpp) ? (float) $data_barang->hpp : 0;
		}
		$total_nominal = round($jumlah * $harga_satuan, 2);

		$tgl_jual_X = !empty($row_header->tgl_jual)
			? date('Y-m-d', strtotime($row_header->tgl_jual))
			: date('Y-m-d');

		$data = array(
			'uuid_penjualan' => $uuid_penjualan,
			'tgl_input' => date('Y-m-d H:i:s'),
			'tgl_jual' => $tgl_jual_X,
			'nmrpesan' => isset($row_header->nmrpesan) ? $row_header->nmrpesan : '',
			'nmrkirim' => isset($row_header->nmrkirim) ? $row_header->nmrkirim : '',
			'uuid_unit' => $uuid_unit,
			'unit' => $nama_unit,
			'uuid_konsumen' => isset($row_header->uuid_konsumen) ? $row_header->uuid_konsumen : '',
			'konsumen_id' => isset($row_header->konsumen_id) ? $row_header->konsumen_id : null,
			'konsumen_nama' => isset($row_header->konsumen_nama) ? $row_header->konsumen_nama : '',
			'uuid_persediaan' => $uuid_persediaan,
			'id_persediaan_barang' => $id_persediaan,
			'uuid_barang' => $uuid_barang_simpan,
			'kode_barang' => isset($data_barang->kode_barang) ? $data_barang->kode_barang : '',
			'nama_barang' => isset($data_barang->namabarang) ? $data_barang->namabarang : '',
			'proses_bayar' => 'belum_bayar',
			'jumlah' => $jumlah,
			'satuan' => isset($data_barang->satuan) ? $data_barang->satuan : '',
			'harga_satuan' => $harga_satuan,
			'total_nominal' => $total_nominal,
			'cetak_bukti_penjualan' => 0,
			'id_usr' => $this->session->userdata('id_users') ? $this->session->userdata('id_users') : 1,
			'barang_jasa' => ($is_jasa || $header_jasa) ? 'jasa' : (isset($row_header->barang_jasa) ? $row_header->barang_jasa : 'barang'),
		);

		$uuid_hasil = $this->Tbl_penjualan_model->insert_add_barang($data);
		if (empty($uuid_hasil)) {
			$db_err = $this->db->error();
			echo json_encode(array(
				'success' => false,
				'message' => !empty($db_err['message']) ? $db_err['message'] : 'Gagal menambah baris penjualan.',
			));
			return;
		}

		$hasil_persediaan = penjualan_update_persediaan_saat_jual(
			$this,
			$id_persediaan,
			$uuid_unit,
			$jumlah,
			'tambah'
		);
		if (empty($hasil_persediaan['ok'])) {
			echo json_encode(array(
				'success' => false,
				'message' => isset($hasil_persediaan['message'])
					? ($hasil_persediaan['message'] . ' (baris penjualan sudah tersimpan)')
					: 'Gagal memperbarui persediaan.',
				'uuid_penjualan' => $uuid_penjualan,
			));
			return;
		}

		// Hitung ulang total seluruh item dokumen (lama + baru) by uuid / no pesan+kirim
		$sum_info = $this->_tagihan_sum_penjualan_group(
			$uuid_penjualan,
			isset($row_header->uuid_konsumen) ? $row_header->uuid_konsumen : '',
			isset($row_header->nmrpesan) ? $row_header->nmrpesan : '',
			isset($row_header->nmrkirim) ? $row_header->nmrkirim : ''
		);
		$total_detail_all = isset($sum_info['total']) ? (float) $sum_info['total'] : $total_nominal;
		$row_count_all = isset($sum_info['row_count']) ? (int) $sum_info['row_count'] : 1;

		echo json_encode(array(
			'success' => true,
			'message' => 'Barang berhasil ditambahkan ke penjualan.',
			'uuid_penjualan' => $uuid_penjualan,
			'nmrpesan' => isset($row_header->nmrpesan) ? $row_header->nmrpesan : '',
			'nmrkirim' => isset($row_header->nmrkirim) ? $row_header->nmrkirim : '',
			'nama_barang' => $data['nama_barang'],
			'jumlah' => $jumlah,
			'harga_satuan' => $harga_satuan,
			'harga_satuan_fmt' => $this->_tagihan_fmt_nominal($harga_satuan),
			'total_nominal' => $total_nominal,
			'total_nominal_fmt' => $this->_tagihan_fmt_nominal($total_nominal),
			'total_detail' => $total_detail_all,
			'total_detail_fmt' => $this->_tagihan_fmt_nominal($total_detail_all),
			'row_count' => $row_count_all,
		));
	}


	public function read($id)
	{
		$row = $this->Tbl_pembelian_model->get_by_id($id);
		if ($row) {
			$data = array(
				'id' => $row->id,
				'tgl_po' => $row->tgl_po,
				'nmrsj' => $row->nmrsj,
				'nmrfakturkwitansi' => $row->nmrfakturkwitansi,
				'nmrbpb' => $row->nmrbpb,
				'spop' => $row->spop,
				'supplier_kode' => $row->supplier_kode,
				'supplier_nama' => $row->supplier_nama,
				'uraian' => $row->uraian,
				'jumlah' => $row->jumlah,
				'satuan' => $row->satuan,
				'konsumen' => $row->konsumen,
				'harga_satuan' => $row->harga_satuan,
				'harga_total' => $row->harga_total,
				'statuslu' => $row->statuslu,
				'kas_bank' => $row->kas_bank,
				'tgl_bayar' => $row->tgl_bayar,
				'id_usr' => $row->id_usr,
			);
			$this->load->view('anekadharma/tbl_pembelian/tbl_pembelian_read', $data);
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('tbl_pembelian'));
		}
	}

	private function _pembelian_user_can_scan()
	{
		$user_id = trim((string) $this->session->userdata('sess_iduser'));
		if ($user_id === '') {
			$user_id = trim((string) $this->session->userdata('id_users'));
		}
		$username = trim((string) $this->session->userdata('sess_username'));
		$email = trim((string) $this->session->userdata('sess_email_user'));
		return $user_id !== '' || $username !== '' || $email !== '';
	}

	private function _update_kode_barang_by_uuid_persediaan($uuid_persediaan, $kode_barang)
	{
		$uuid_persediaan = trim((string) $uuid_persediaan);
		$kode_barang = trim((string) $kode_barang);
		if ($uuid_persediaan === '' || $kode_barang === '' || !$this->_pembelian_user_can_scan()) {
			return false;
		}

		$required_fields = array(
			'persediaan' => array('uuid_persediaan', 'kode'),
			'tbl_pembelian' => array('uuid_persediaan', 'kode_barang'),
			'tbl_penjualan' => array('uuid_persediaan', 'kode_barang'),
		);
		foreach ($required_fields as $table => $fields) {
			foreach ($fields as $field) {
				if (!$this->db->table_exists($table) || !$this->db->field_exists($field, $table)) {
					log_message('error', 'Tidak dapat menyinkronkan kode barang: field ' . $table . '.' . $field . ' tidak tersedia.');
					return false;
				}
			}
		}
		$persediaan = $this->db
			->select('id')
			->where('uuid_persediaan', $uuid_persediaan)
			->limit(1)
			->get('persediaan')
			->row();
		if (!$persediaan) {
			log_message('error', 'Tidak dapat menyinkronkan kode barang: uuid_persediaan ' . $uuid_persediaan . ' tidak ditemukan.');
			return false;
		}

		$this->db->trans_begin();
		$this->db->where('uuid_persediaan', $uuid_persediaan)->update('persediaan', array('kode' => $kode_barang));
		$this->db->where('uuid_persediaan', $uuid_persediaan)->update('tbl_pembelian', array('kode_barang' => $kode_barang));
		$this->db->where('uuid_persediaan', $uuid_persediaan)->update('tbl_penjualan', array('kode_barang' => $kode_barang));

		if (!$this->db->trans_status()) {
			$this->db->trans_rollback();
			log_message('error', 'Gagal menyinkronkan kode barang untuk uuid_persediaan ' . $uuid_persediaan . '.');
			return false;
		}

		$this->db->trans_commit();
		return true;
	}

	private function _pembelian_scan_name_fields($table)
	{
		$candidates = array(
			'persediaan' => array('namabarang'),
			'tbl_pembelian' => array('uraian', 'nama_barang'),
			'tbl_penjualan' => array('nama_barang'),
		);
		if (!isset($candidates[$table]) || !$this->db->table_exists($table)) {
			return array();
		}

		$fields = array();
		foreach ($candidates[$table] as $field) {
			if ($this->db->field_exists($field, $table)) {
				$fields[] = $field;
			}
		}
		return $fields;
	}

	private function _pembelian_scan_name_expression($fields, $alias = '')
	{
		$parts = array();
		foreach ($fields as $field) {
			$column = ($alias !== '' ? '`' . $alias . '`.' : '') . '`' . $field . '`';
			$parts[] = "NULLIF(TRIM(COALESCE(" . $column . ", '')), '')";
		}
		return empty($parts) ? "''" : 'COALESCE(' . implode(', ', $parts) . ", '')";
	}

	private function _pembelian_scan_name_match_sql($fields, $alias = '')
	{
		return empty($fields)
			? '1=0'
			: 'LOWER(TRIM(' . $this->_pembelian_scan_name_expression($fields, $alias) . ')) = ?';
	}

	public function create()
	{
		$this->load->helper('pembelian_persediaan');
		$default_tgl_po = set_value('tgl_po') !== '' ? set_value('tgl_po') : pembelian_get_default_tgl_po_create($this);
		pembelian_sync_filter_bulan_from_tanggal_po($this, $default_tgl_po);

		$data = array(
			'button' => 'Simpan',
			'action' => site_url('tbl_pembelian/create_action_uuid_spop'),
			'id' => set_value('id'),
			'tgl_po' => $default_tgl_po,
			'nmrsj' => set_value('nmrsj'),
			'nmrfakturkwitansi' => set_value('nmrfakturkwitansi'),
			'nmrbpb' => set_value('nmrbpb'),
			'spop' => set_value('spop'),
			'supplier_kode' => set_value('supplier_kode'),
			'supplier_nama' => set_value('supplier_nama'),
			'uraian' => set_value('uraian'),
			'jumlah' => set_value('jumlah'),
			'satuan' => set_value('satuan'),
			'konsumen' => set_value('konsumen'),
			'harga_satuan' => set_value('harga_satuan'),
			'harga_total' => set_value('harga_total'),
			'statuslu' => set_value('statuslu'),
			'kas_bank' => set_value('kas_bank'),
			'tgl_bayar' => set_value('tgl_bayar'),
			'uuid_gudang' => set_value('uuid_gudang'),
			'id_usr' => set_value('id_usr'),
			'can_scan_barcode' => $this->_pembelian_user_can_scan(),
		);
		// $this->load->view('anekadharma/tbl_pembelian/tbl_pembelian_form', $data);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_form', $data);
	}

	public function cari_barang_by_kode_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=utf-8');
		if (!$this->_pembelian_user_can_scan()) {
			$this->output->set_status_header(403);
			echo json_encode(array(
				'success' => false,
				'message' => 'Fitur scan barcode hanya tersedia untuk pengguna yang berwenang.'
			));
			return;
		}

		$kode_barang = trim((string) $this->input->post('kode_barang', TRUE));
		if ($kode_barang === '' || strlen($kode_barang) > 128 || preg_match('/[\x00-\x1F\x7F]/', $kode_barang)) {
			echo json_encode(array(
				'success' => false,
				'message' => 'Kode barang kosong atau tidak valid.'
			));
			return;
		}

		$candidate_map = array();
		$add_candidate = function ($row) use (&$candidate_map, $kode_barang) {
			$uuid_barang = trim((string) (isset($row->uuid_barang) ? $row->uuid_barang : ''));
			$uuid_persediaan = trim((string) (isset($row->uuid_persediaan) ? $row->uuid_persediaan : ''));
			$uuid_select = $uuid_persediaan !== '' ? $uuid_persediaan : $uuid_barang;
			$nama_barang = '';
			if (isset($row->nama_barang)) {
				$nama_barang = $row->nama_barang;
			} elseif (isset($row->namabarang)) {
				$nama_barang = $row->namabarang;
			} elseif (isset($row->uraian)) {
				$nama_barang = $row->uraian;
			}
			$satuan = trim((string) (isset($row->satuan) ? $row->satuan : ''));
			$harga_satuan = isset($row->harga_satuan)
				? $row->harga_satuan
				: (isset($row->hpp) ? $row->hpp : 0);
			$key = strtolower($uuid_select);
			if ($key === '') {
				$key = strtolower(trim((string) $nama_barang) . '|' . $satuan . '|' . (string) $harga_satuan);
			}
			if (isset($candidate_map[$key])) {
				return;
			}
			if ($uuid_select === '') {
				$uuid_select = str_replace('-', '', (string) $this->db->query("SELECT UUID() AS uuid")->row()->uuid);
			}
			$candidate_map[$key] = array(
				'uuid_select' => $uuid_select,
				'uuid_barang' => $uuid_barang !== '' ? $uuid_barang : $uuid_select,
				'uuid_persediaan' => $uuid_persediaan,
				'kode_barang' => $kode_barang,
				'nama_barang' => trim((string) $nama_barang),
				'satuan' => $satuan,
				'harga_satuan' => $harga_satuan,
			);
		};

		$kode_conditions = array();
		$bindings = array();
		if ($this->db->field_exists('kode', 'persediaan')) {
			$kode_conditions[] = "TRIM(COALESCE(`kode`, '')) = ?";
			$bindings[] = $kode_barang;
		}
		if ($this->db->field_exists('kode_barang', 'persediaan')) {
			$kode_conditions[] = "TRIM(COALESCE(`kode_barang`, '')) = ?";
			$bindings[] = $kode_barang;
		}
		if (!empty($kode_conditions)) {
			$persediaan_rows = $this->db->query(
				"SELECT * FROM `persediaan` WHERE (" . implode(' OR ', $kode_conditions) . ") ORDER BY `id` DESC",
				$bindings
			)->result();
			foreach ($persediaan_rows as $persediaan_row) {
				$add_candidate($persediaan_row);
			}
		}

		if ($this->db->field_exists('kode_barang', 'tbl_pembelian')) {
			$reference_fields = array();
			foreach (array('uuid_persediaan', 'uuid_barang') as $field) {
				if ($this->db->field_exists($field, 'tbl_pembelian')) {
					$reference_fields[] = "NULLIF(TRIM(`" . $field . "`), '')";
				}
			}
			$reference_expression = empty($reference_fields)
				? "CONCAT('row-', `id`)"
				: 'COALESCE(' . implode(', ', $reference_fields) . ", CONCAT('row-', `id`))";
			$pembelian_rows = $this->db->query(
				"SELECT p.* FROM `tbl_pembelian` p
					INNER JOIN (
						SELECT MAX(`id`) AS `id`
						FROM `tbl_pembelian`
						WHERE `kode_barang` = ?
						GROUP BY " . $reference_expression . "
					) latest ON latest.`id` = p.`id`
					ORDER BY p.`id` DESC",
				array($kode_barang)
			)->result();
			foreach ($pembelian_rows as $pembelian) {
				$row = null;
				if (!empty($pembelian->id_persediaan_barang)) {
					$row = $this->Persediaan_model->get_by_id((int) $pembelian->id_persediaan_barang);
				}
				if (!$row) {
					$uuid_referensi = !empty($pembelian->uuid_persediaan)
						? $pembelian->uuid_persediaan
						: (isset($pembelian->uuid_barang) ? $pembelian->uuid_barang : '');
					if (trim((string) $uuid_referensi) !== '') {
						$row = $this->_get_barang_dari_persediaan($uuid_referensi);
					}
				}
				if (!$row) {
					$row = $pembelian;
				}
				$add_candidate($row);
			}
		}

		if (
			$this->db->table_exists('tbl_penjualan')
			&& $this->db->field_exists('id', 'tbl_penjualan')
			&& $this->db->field_exists('kode_barang', 'tbl_penjualan')
		) {
			$reference_fields = array();
			foreach (array('uuid_persediaan', 'uuid_barang') as $field) {
				if ($this->db->field_exists($field, 'tbl_penjualan')) {
					$reference_fields[] = "NULLIF(TRIM(`" . $field . "`), '')";
				}
			}
			$reference_expression = empty($reference_fields)
				? "CONCAT('row-', `id`)"
				: 'COALESCE(' . implode(', ', $reference_fields) . ", CONCAT('row-', `id`))";
			$penjualan_rows = $this->db->query(
				"SELECT s.* FROM `tbl_penjualan` s
					INNER JOIN (
						SELECT MAX(`id`) AS `id`
						FROM `tbl_penjualan`
						WHERE `kode_barang` = ?
						GROUP BY " . $reference_expression . "
					) latest ON latest.`id` = s.`id`
					ORDER BY s.`id` DESC",
				array($kode_barang)
			)->result();
			foreach ($penjualan_rows as $penjualan) {
				$row = null;
				$uuid_referensi = !empty($penjualan->uuid_persediaan)
					? $penjualan->uuid_persediaan
					: (isset($penjualan->uuid_barang) ? $penjualan->uuid_barang : '');
				if (trim((string) $uuid_referensi) !== '') {
					$row = $this->_get_barang_dari_persediaan($uuid_referensi);
				}
				if (!$row) {
					$row = $penjualan;
				}
				$add_candidate($row);
			}
		}

		$candidates = array_values($candidate_map);
		if (empty($candidates)) {
			echo json_encode(array(
				'success' => true,
				'found' => false,
				'message' => 'Kode belum ditemukan. Pilih barang atau masukkan data barang baru.'
			));
			return;
		}

		$response = array(
			'success' => true,
			'found' => true,
			'candidates' => $candidates,
		);
		if (count($candidates) === 1) {
			$response['data'] = $candidates[0];
		}
		echo json_encode($response);
	}

	public function hubungkan_kode_barang_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=utf-8');
		if (!$this->_pembelian_user_can_scan()) {
			$this->output->set_status_header(403);
			echo json_encode(array(
				'success' => false,
				'message' => 'Fitur scan barcode hanya tersedia untuk pengguna yang berwenang.'
			));
			return;
		}

		$uuid_persediaan = trim((string) $this->input->post('uuid_persediaan', TRUE));
		$kode_barang = trim((string) $this->input->post('kode_barang', TRUE));
		if (
			$uuid_persediaan === ''
			|| strlen($uuid_persediaan) > 128
			|| $kode_barang === ''
			|| strlen($kode_barang) > 128
			|| preg_match('/[\x00-\x1F\x7F]/', $kode_barang)
		) {
			$this->output->set_status_header(400);
			echo json_encode(array(
				'success' => false,
				'message' => 'Barang atau kode hasil scan tidak valid.'
			));
			return;
		}

		$persediaan = $this->db
			->select('uuid_persediaan, uuid_barang, namabarang AS nama_barang, satuan, hpp AS harga_satuan')
			->where('uuid_persediaan', $uuid_persediaan)
			->limit(1)
			->get('persediaan')
			->row();
		if (!$persediaan) {
			$this->output->set_status_header(404);
			echo json_encode(array(
				'success' => false,
				'message' => 'Data persediaan yang dipilih tidak ditemukan.'
			));
			return;
		}

		$persediaan_conditions = array();
		$persediaan_bindings = array();
		foreach (array('kode', 'kode_barang') as $field) {
			if ($this->db->field_exists($field, 'persediaan')) {
				$persediaan_conditions[] = "TRIM(COALESCE(`" . $field . "`, '')) = ?";
				$persediaan_bindings[] = $kode_barang;
			}
		}
		if (!empty($persediaan_conditions)) {
			$existing_persediaan = $this->db->query(
				"SELECT `uuid_persediaan` FROM `persediaan` WHERE (" . implode(' OR ', $persediaan_conditions) . ")",
				$persediaan_bindings
			)->result();
			foreach ($existing_persediaan as $row) {
				if (trim((string) $row->uuid_persediaan) !== $uuid_persediaan) {
					$this->output->set_status_header(409);
					echo json_encode(array(
						'success' => false,
						'message' => 'Kode tersebut sudah terhubung ke barang lain. Silakan cari ulang kode.'
					));
					return;
				}
			}
		}

		foreach (array('tbl_pembelian', 'tbl_penjualan') as $table) {
			if (!$this->db->table_exists($table) || !$this->db->field_exists('kode_barang', $table)) {
				continue;
			}
			if (!$this->db->field_exists('uuid_persediaan', $table)) {
				$this->output->set_status_header(500);
				echo json_encode(array(
					'success' => false,
					'message' => 'Kolom persediaan pada ' . $table . ' tidak tersedia.'
				));
				return;
			}
			$rows = $this->db->select('uuid_persediaan')
				->where('kode_barang', $kode_barang)
				->get($table)
				->result();
			foreach ($rows as $row) {
				if (trim((string) $row->uuid_persediaan) !== $uuid_persediaan) {
					$this->output->set_status_header(409);
					echo json_encode(array(
						'success' => false,
						'message' => 'Kode tersebut sudah terhubung ke barang lain. Silakan cari ulang kode.'
					));
					return;
				}
			}
		}

		if (!$this->_update_kode_barang_by_uuid_persediaan($uuid_persediaan, $kode_barang)) {
			$this->output->set_status_header(500);
			echo json_encode(array(
				'success' => false,
				'message' => 'Kode gagal dihubungkan ke data barang.'
			));
			return;
		}

		$this->load->helper('pembelian_persediaan');
		$nama_barang = trim((string) $persediaan->nama_barang);
		echo json_encode(array(
			'success' => true,
			'message' => 'Kode barang berhasil dihubungkan.',
			'data' => array(
				'uuid_select' => $uuid_persediaan,
				'uuid_persediaan' => $uuid_persediaan,
				'uuid_barang' => trim((string) $persediaan->uuid_barang),
				'kode_barang' => $kode_barang,
				'nama_barang' => $nama_barang,
				'satuan' => trim((string) $persediaan->satuan),
				'harga_satuan' => $persediaan->harga_satuan,
				'label_barang' => pembelian_format_barang_combobox_label(
					$nama_barang,
					$persediaan->satuan,
					$persediaan->harga_satuan
				),
			),
		));
	}

	public function daftar_barang_kode_kosong_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=utf-8');
		if (!$this->_pembelian_user_can_scan()) {
			$this->output->set_status_header(403);
			echo json_encode(array('success' => false, 'message' => 'Fitur scan barcode hanya tersedia untuk pengguna yang berwenang.'));
			return;
		}

		$inventory_name_fields = $this->_pembelian_scan_name_fields('persediaan');
		if (empty($inventory_name_fields) || !$this->db->field_exists('kode', 'persediaan')) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Kolom nama atau kode pada persediaan tidak tersedia.'));
			return;
		}
		foreach (array('tbl_pembelian', 'tbl_penjualan') as $table) {
			if (
				empty($this->_pembelian_scan_name_fields($table))
				|| !$this->db->field_exists('kode_barang', $table)
			) {
				$this->output->set_status_header(500);
				echo json_encode(array('success' => false, 'message' => 'Kolom nama atau kode pada ' . $table . ' tidak tersedia.'));
				return;
			}
		}

		$inventory_name_expr = $this->_pembelian_scan_name_expression($inventory_name_fields, 'p');
		$all_inventory_query = $this->db->query(
			"SELECT LOWER(TRIM(COALESCE(`namabarang`, ''))) AS `nama_key`
			 FROM `persediaan`
			 WHERE TRIM(COALESCE(`namabarang`, '')) <> ''
			 GROUP BY LOWER(TRIM(COALESCE(`namabarang`, '')))"
		);
		if ($all_inventory_query === false) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Daftar persediaan gagal diperiksa.'));
			return;
		}
		$all_inventory_names = $all_inventory_query->result();
		$inventory_name_map = array();
		foreach ($all_inventory_names as $row) {
			$inventory_name_map[(string) $row->nama_key] = true;
		}

		$inventory_code_empty = "TRIM(COALESCE(p.`kode`, '')) = ''";
		$inventory_unit = $this->db->field_exists('satuan', 'persediaan')
			? "MAX(TRIM(COALESCE(p.`satuan`, '')))"
			: "''";
		$inventory_code = "MAX(TRIM(COALESCE(p.`kode`, '')))";
		$inventory_price = $this->db->field_exists('hpp', 'persediaan')
			? 'MAX(p.`hpp`)'
			: '0';
		$inventory_query = $this->db->query(
			"SELECT LOWER(TRIM(" . $inventory_name_expr . ")) AS `nama_key`,
				MIN(TRIM(" . $inventory_name_expr . ")) AS `nama_barang`,
				COUNT(*) AS `jumlah_persediaan`,
				" . $inventory_unit . " AS `satuan`,
				" . $inventory_code . " AS `kode_barang`,
				" . $inventory_price . " AS `harga_satuan`
			 FROM `persediaan` p
			 WHERE TRIM(" . $inventory_name_expr . ") <> ''
				AND " . $inventory_code_empty . "
			 GROUP BY LOWER(TRIM(" . $inventory_name_expr . "))
			 ORDER BY `nama_barang` ASC"
		);
		if ($inventory_query === false) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Daftar barang tanpa kode pada persediaan gagal dimuat.'));
			return;
		}
		$inventory_rows = $inventory_query->result();

		$groups = array();
		foreach ($inventory_rows as $row) {
			$key = (string) $row->nama_key;
			$groups[$key] = array(
				'nama_barang' => trim((string) $row->nama_barang),
				'satuan' => trim((string) $row->satuan),
				'kode_barang' => trim((string) $row->kode_barang),
				'harga_satuan' => $row->harga_satuan,
				'jumlah_persediaan' => (int) $row->jumlah_persediaan,
				'jumlah_pembelian' => 0,
			);
		}

		$purchase_name_fields = $this->_pembelian_scan_name_fields('tbl_pembelian');
		if (
			!empty($purchase_name_fields)
			&& $this->db->field_exists('kode_barang', 'tbl_pembelian')
		) {
			$purchase_name_expr = $this->_pembelian_scan_name_expression($purchase_name_fields, 'p');
			$purchase_unit = $this->db->field_exists('satuan', 'tbl_pembelian')
				? "MAX(TRIM(COALESCE(p.`satuan`, '')))"
				: "''";
			$purchase_code = "MAX(TRIM(COALESCE(p.`kode_barang`, '')))";
			$purchase_price = $this->db->field_exists('harga_satuan', 'tbl_pembelian')
				? 'MAX(p.`harga_satuan`)'
				: '0';
			$purchase_query = $this->db->query(
				"SELECT LOWER(TRIM(" . $purchase_name_expr . ")) AS `nama_key`,
					MIN(TRIM(" . $purchase_name_expr . ")) AS `nama_barang`,
					COUNT(*) AS `jumlah_pembelian`,
					" . $purchase_unit . " AS `satuan`,
					" . $purchase_code . " AS `kode_barang`,
					" . $purchase_price . " AS `harga_satuan`
				 FROM `tbl_pembelian` p
				 WHERE TRIM(COALESCE(p.`kode_barang`, '')) = ''
					AND TRIM(" . $purchase_name_expr . ") <> ''
				 GROUP BY LOWER(TRIM(" . $purchase_name_expr . "))
				 ORDER BY `nama_barang` ASC"
			);
			if ($purchase_query === false) {
				$this->output->set_status_header(500);
				echo json_encode(array('success' => false, 'message' => 'Daftar barang tanpa kode pada riwayat pembelian gagal dimuat.'));
				return;
			}
			$purchase_rows = $purchase_query->result();

			foreach ($purchase_rows as $row) {
				$key = (string) $row->nama_key;
				if (isset($groups[$key])) {
					$groups[$key]['jumlah_pembelian'] = (int) $row->jumlah_pembelian;
					continue;
				}
				if (isset($inventory_name_map[$key])) {
					continue;
				}
				$groups[$key] = array(
					'nama_barang' => trim((string) $row->nama_barang),
					'satuan' => trim((string) $row->satuan),
					'kode_barang' => trim((string) $row->kode_barang),
					'harga_satuan' => $row->harga_satuan,
					'jumlah_persediaan' => 0,
					'jumlah_pembelian' => (int) $row->jumlah_pembelian,
				);
			}
		}

		$items = array_values($groups);
		usort($items, function ($left, $right) {
			return strcasecmp($left['nama_barang'], $right['nama_barang']);
		});
		echo json_encode(array('success' => true, 'data' => $items));
	}

	private function _ensure_rekap_kode_barang_table()
	{
		$this->db->query(
			"CREATE TABLE IF NOT EXISTS `rekap_kode_barang` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`jumlah_sudah_kode` INT UNSIGNED NOT NULL DEFAULT 0,
				`jumlah_belum_kode` INT UNSIGNED NOT NULL DEFAULT 0,
				`total_record` INT UNSIGNED NOT NULL DEFAULT 0,
				`last_calculated_at` DATETIME NULL,
				PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8"
		);
		if (!$this->db->field_exists('jumlah_sudah_kode', 'rekap_kode_barang')) {
			$this->db->query("ALTER TABLE `rekap_kode_barang` ADD `jumlah_sudah_kode` INT UNSIGNED NOT NULL DEFAULT 0");
		}
		if (!$this->db->field_exists('jumlah_belum_kode', 'rekap_kode_barang')) {
			$this->db->query("ALTER TABLE `rekap_kode_barang` ADD `jumlah_belum_kode` INT UNSIGNED NOT NULL DEFAULT 0");
		}
		if (!$this->db->field_exists('total_record', 'rekap_kode_barang')) {
			$this->db->query("ALTER TABLE `rekap_kode_barang` ADD `total_record` INT UNSIGNED NOT NULL DEFAULT 0");
		}
		if (!$this->db->field_exists('last_calculated_at', 'rekap_kode_barang')) {
			$this->db->query("ALTER TABLE `rekap_kode_barang` ADD `last_calculated_at` DATETIME NULL");
		}
		$row = $this->db->select('id')->where('id', 1)->limit(1)->get('rekap_kode_barang')->row();
		if (!$row) {
			$this->db->insert('rekap_kode_barang', array(
				'id' => 1,
				'jumlah_sudah_kode' => 0,
				'jumlah_belum_kode' => 0,
				'total_record' => 0,
				'last_calculated_at' => date('Y-m-d H:i:s'),
			));
		}
	}

	private function _build_daftar_kode_barang_rows()
	{
		$groups = array();
		$add_group = function ($nama, $unit, $code) use (&$groups) {
			$nama = trim((string) $nama);
			$unit = trim((string) $unit);
			$code = trim((string) $code);
			if ($nama === '' || $unit === '') {
				return;
			}
			$key = (function_exists('mb_strtolower') ? mb_strtolower($nama, 'UTF-8') : strtolower($nama))
				. '|'
				. (function_exists('mb_strtolower') ? mb_strtolower($unit, 'UTF-8') : strtolower($unit));
			if (!isset($groups[$key])) {
				$groups[$key] = array('nama_barang' => $nama, 'satuan' => $unit, 'kode_barang' => $code);
			} elseif ($groups[$key]['kode_barang'] === '' && $code !== '') {
				$groups[$key]['kode_barang'] = $code;
			}
		};

		if ($this->db->table_exists('persediaan')) {
			$select = array();
			foreach (array('namabarang', 'nama_barang') as $field) {
				if ($this->db->field_exists($field, 'persediaan')) { $select[] = '`' . $field . '`'; break; }
			}
			if ($this->db->field_exists('satuan', 'persediaan')) { $select[] = '`satuan`'; }
			foreach (array('kode_barang', 'kode') as $field) {
				if ($this->db->field_exists($field, 'persediaan')) { $select[] = '`' . $field . '`'; break; }
			}
			if (!empty($select)) {
				$rows = $this->db->select(implode(', ', $select), false)->get('persediaan')->result();
				foreach ($rows as $row) {
					$nama = isset($row->namabarang) ? $row->namabarang : (isset($row->nama_barang) ? $row->nama_barang : '');
					$code = isset($row->kode_barang) ? $row->kode_barang : (isset($row->kode) ? $row->kode : '');
					$add_group($nama, isset($row->satuan) ? $row->satuan : '', $code);
				}
			}
		}

		$sources = array(
			'tbl_pembelian' => array('uraian', 'nama_barang'),
			'tbl_penjualan' => array('nama_barang', 'uraian'),
			'sys_unit_produk' => array('nama_barang', 'nama_unit'),
		);
		foreach ($sources as $table => $name_fields) {
			if (!$this->db->table_exists($table) || !$this->db->field_exists('satuan', $table) || !$this->db->field_exists('kode_barang', $table)) {
				continue;
			}
			$name_field = '';
			foreach ($name_fields as $field) {
				if ($this->db->field_exists($field, $table)) { $name_field = $field; break; }
			}
			if ($name_field === '') { continue; }
			$rows = $this->db->select('`' . $name_field . '` AS nama_barang, `satuan`, `kode_barang`', false)->get($table)->result();
			foreach ($rows as $row) { $add_group($row->nama_barang, $row->satuan, $row->kode_barang); }
		}

		if ($this->db->table_exists('tbl_pembelian_pecah_satuan')) {
			$table = 'tbl_pembelian_pecah_satuan';
			$name_field = $this->db->field_exists('uraian', $table) ? 'uraian' : ($this->db->field_exists('nama_barang', $table) ? 'nama_barang' : '');
			if ($name_field !== '' && $this->db->field_exists('satuan', $table) && $this->db->field_exists('kode_barang', $table)) {
				$rows = $this->db->select('`' . $name_field . '` AS nama_barang, `satuan`, `kode_barang`', false)->get($table)->result();
				foreach ($rows as $row) { $add_group($row->nama_barang, $row->satuan, $row->kode_barang); }
			}
			if ($this->db->field_exists('nama_barang_baru', $table) && $this->db->field_exists('satuan_barang_baru', $table) && $this->db->field_exists('kode_barang_baru', $table)) {
				$rows = $this->db->select('`nama_barang_baru` AS nama_barang, `satuan_barang_baru` AS satuan, `kode_barang_baru` AS kode_barang', false)->get($table)->result();
				foreach ($rows as $row) { $add_group($row->nama_barang, $row->satuan, $row->kode_barang); }
			}
		}

		$items = array_values($groups);
		usort($items, function ($a, $b) {
			$name_cmp = strcasecmp($a['nama_barang'], $b['nama_barang']);
			return $name_cmp !== 0 ? $name_cmp : strcasecmp($a['satuan'], $b['satuan']);
		});
		foreach ($items as $index => &$item) { $item['nomor'] = $index + 1; }
		unset($item);
		return $items;
	}

	private function _refresh_rekap_kode_barang()
	{
		$this->_ensure_rekap_kode_barang_table();
		$items = $this->_build_daftar_kode_barang_rows();
		$sudah = 0;
		foreach ($items as $item) {
			if (trim((string) $item['kode_barang']) !== '') { $sudah++; }
		}
		$belum = count($items) - $sudah;
		$now = date('Y-m-d H:i:s');
		$this->db->where('id', 1)->update('rekap_kode_barang', array(
			'jumlah_sudah_kode' => $sudah,
			'jumlah_belum_kode' => $belum,
			'total_record' => count($items),
			'last_calculated_at' => $now,
		));
		return array(
			'sudah' => $sudah,
			'belum' => $belum,
			'total' => count($items),
			'last_calculated_at' => $now,
		);
	}

	public function daftar_kode_barang_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=utf-8');
		if (!$this->_pembelian_user_can_scan()) {
			$this->output->set_status_header(403);
			echo json_encode(array('success' => false, 'message' => 'Silakan login untuk membuka daftar kode barang.'));
			return;
		}

		try {
			$items = $this->_build_daftar_kode_barang_rows();
			$summary = array(
				'sudah' => 0,
				'belum' => count($items),
				'total' => count($items),
				'last_calculated_at' => date('Y-m-d H:i:s'),
			);
			try {
				$summary = $this->_refresh_rekap_kode_barang();
			} catch (Throwable $summary_error) {
				log_message('error', 'Ringkasan rekap kode barang gagal diperbarui: ' . $summary_error->getMessage());
				foreach ($items as $item) {
					if (trim((string) $item['kode_barang']) !== '') {
						$summary['sudah']++;
					}
				}
				$summary['belum'] = $summary['total'] - $summary['sudah'];
			}
			echo json_encode(array(
				'success' => true,
				'data' => $items,
				'summary' => $summary,
			));
		} catch (Throwable $e) {
			log_message('error', 'Daftar kode barang gagal dimuat: ' . $e->getMessage());
			$this->output->set_status_header(500);
			echo json_encode(array(
				'success' => false,
				'message' => 'Data kode barang tidak dapat dihitung. Silakan muat ulang halaman.',
			));
		}
	}

	public function update_kode_barang_list_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}
		header('Content-Type: application/json; charset=utf-8');
		if (!$this->_pembelian_user_can_scan()) {
			$this->output->set_status_header(403);
			echo json_encode(array('success' => false, 'message' => 'Silakan login untuk menggunakan setting kode barang.'));
			return;
		}

		$nama_barang = trim((string) $this->input->post('nama_barang', TRUE));
		$satuan = trim((string) $this->input->post('satuan', TRUE));
		$kode_barang = trim((string) $this->input->post('kode_barang', TRUE));
		if ($nama_barang === '' || $satuan === '' || $kode_barang === '' ||
			strlen($kode_barang) > 128 || preg_match('/[\x00-\x1F\x7F]/', $kode_barang)) {
			$this->output->set_status_header(400);
			echo json_encode(array('success' => false, 'message' => 'Nama barang, satuan, atau kode barang tidak valid.'));
			return;
		}

		$this->db->trans_begin();
		$ok = true;

		if ($this->db->table_exists('persediaan') && $this->db->field_exists('namabarang', 'persediaan') && $this->db->field_exists('satuan', 'persediaan')) {
			$set = array();
			if ($this->db->field_exists('kode_barang', 'persediaan')) { $set['kode_barang'] = $kode_barang; }
			if ($this->db->field_exists('kode', 'persediaan')) { $set['kode'] = $kode_barang; }
			if (!empty($set)) {
				$ok = $ok && ($this->db->where('namabarang', $nama_barang)->where('satuan', $satuan)->update('persediaan', $set) !== false);
			}
		}
		if ($ok && $this->db->table_exists('tbl_pembelian') && $this->db->field_exists('uraian', 'tbl_pembelian') && $this->db->field_exists('satuan', 'tbl_pembelian') && $this->db->field_exists('kode_barang', 'tbl_pembelian')) {
			$ok = $this->db->where('uraian', $nama_barang)->where('satuan', $satuan)->update('tbl_pembelian', array('kode_barang' => $kode_barang)) !== false;
		}
		if ($ok && $this->db->table_exists('tbl_penjualan') && $this->db->field_exists('nama_barang', 'tbl_penjualan') && $this->db->field_exists('satuan', 'tbl_penjualan') && $this->db->field_exists('kode_barang', 'tbl_penjualan')) {
			$ok = $this->db->where('nama_barang', $nama_barang)->where('satuan', $satuan)->update('tbl_penjualan', array('kode_barang' => $kode_barang)) !== false;
		}
		if ($ok && $this->db->table_exists('sys_unit_produk') && $this->db->field_exists('nama_barang', 'sys_unit_produk') && $this->db->field_exists('satuan', 'sys_unit_produk') && $this->db->field_exists('kode_barang', 'sys_unit_produk')) {
			$ok = $this->db->where('nama_barang', $nama_barang)->where('satuan', $satuan)->update('sys_unit_produk', array('kode_barang' => $kode_barang)) !== false;
		}
		if ($ok && $this->db->table_exists('tbl_pembelian_pecah_satuan')) {
			if ($this->db->field_exists('uraian', 'tbl_pembelian_pecah_satuan') && $this->db->field_exists('satuan', 'tbl_pembelian_pecah_satuan') && $this->db->field_exists('kode_barang', 'tbl_pembelian_pecah_satuan')) {
				$ok = $this->db->where('uraian', $nama_barang)->where('satuan', $satuan)->update('tbl_pembelian_pecah_satuan', array('kode_barang' => $kode_barang)) !== false;
			}
			if ($ok && $this->db->field_exists('nama_barang_baru', 'tbl_pembelian_pecah_satuan') && $this->db->field_exists('satuan_barang_baru', 'tbl_pembelian_pecah_satuan') && $this->db->field_exists('kode_barang_baru', 'tbl_pembelian_pecah_satuan')) {
				$ok = $this->db->where('nama_barang_baru', $nama_barang)->where('satuan_barang_baru', $satuan)->update('tbl_pembelian_pecah_satuan', array('kode_barang_baru' => $kode_barang)) !== false;
			}
		}

		if (!$ok || !$this->db->trans_status()) {
			$this->db->trans_rollback();
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Kode barang gagal diperbarui.'));
			return;
		}
		$this->db->trans_commit();
		$summary = $this->_refresh_rekap_kode_barang();
		echo json_encode(array(
			'success' => true,
			'message' => 'Kode barang berhasil diupdate.',
			'data' => array(
				'nama_barang' => $nama_barang,
				'satuan' => $satuan,
				'kode_barang' => $kode_barang,
			),
			'summary' => $summary,
		));
	}

	public function hubungkan_kode_barang_by_nama_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=utf-8');
		if (!$this->_pembelian_user_can_scan()) {
			$this->output->set_status_header(403);
			echo json_encode(array('success' => false, 'message' => 'Fitur scan barcode hanya tersedia untuk pengguna yang berwenang.'));
			return;
		}

		$nama_barang = trim((string) $this->input->post('nama_barang', TRUE));
		$kode_barang = trim((string) $this->input->post('kode_barang', TRUE));
		if (
			$nama_barang === ''
			|| strlen($nama_barang) > 255
			|| preg_match('/[\x00-\x1F\x7F]/', $nama_barang)
			|| $kode_barang === ''
			|| strlen($kode_barang) > 128
			|| preg_match('/[\x00-\x1F\x7F]/', $kode_barang)
		) {
			$this->output->set_status_header(400);
			echo json_encode(array('success' => false, 'message' => 'Nama barang atau kode hasil scan tidak valid.'));
			return;
		}

		$tables = array('persediaan', 'tbl_pembelian', 'tbl_penjualan');
		$name_fields = array();
		foreach ($tables as $table) {
			$name_fields[$table] = $this->_pembelian_scan_name_fields($table);
			if (
				empty($name_fields[$table])
				|| !$this->db->field_exists('kode_barang', $table)
				|| ($table === 'persediaan' && !$this->db->field_exists('kode', $table))
			) {
				$this->output->set_status_header(500);
				echo json_encode(array('success' => false, 'message' => 'Kolom nama atau kode yang dibutuhkan pada ' . $table . ' tidak tersedia.'));
				return;
			}
		}

		$nama_key = function_exists('mb_strtolower')
			? mb_strtolower($nama_barang, 'UTF-8')
			: strtolower($nama_barang);
		if (!$this->db->trans_begin()) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Transaksi update kode barang tidak dapat dimulai.'));
			return;
		}

		$code_fields_by_table = array(
			'persediaan' => array('kode', 'kode_barang'),
			'tbl_pembelian' => array('kode_barang'),
			'tbl_penjualan' => array('kode_barang'),
		);
		foreach ($tables as $table) {
			$code_fields = array();
			foreach ($code_fields_by_table[$table] as $field) {
				if ($this->db->field_exists($field, $table)) {
					$code_fields[] = $field;
				}
			}
			$code_conditions = array();
			foreach ($code_fields as $field) {
				$code_conditions[] = "TRIM(COALESCE(`" . $field . "`, '')) = ?";
			}
			$sql = "SELECT 1 FROM `" . $table . "`
				WHERE (" . implode(' OR ', $code_conditions) . ")
					AND NOT (" . $this->_pembelian_scan_name_match_sql($name_fields[$table]) . ")
				LIMIT 1";
			$bindings = array_merge(
				array_fill(0, count($code_conditions), $kode_barang),
				array($nama_key)
			);
			$conflict_query = $this->db->query($sql, $bindings);
			if ($conflict_query === false) {
				$this->db->trans_rollback();
				log_message('error', 'Gagal memeriksa duplikasi kode barang ' . $kode_barang . ' pada ' . $table . '.');
				$this->output->set_status_header(500);
				echo json_encode(array('success' => false, 'message' => 'Kode barang gagal diperiksa. Tidak ada perubahan yang disimpan.'));
				return;
			}
			if ($conflict_query->row()) {
				$this->db->trans_rollback();
				$this->output->set_status_header(409);
				echo json_encode(array(
					'success' => false,
					'message' => 'Kode hasil scan sudah digunakan oleh nama barang lain pada ' . $table . '. Periksa kode sebelum melanjutkan.'
				));
				return;
			}
		}

		$matched_counts = array();
		foreach ($tables as $table) {
			$where = $this->_pembelian_scan_name_match_sql($name_fields[$table]);
			$count_query = $this->db->query(
				"SELECT COUNT(*) AS `jumlah` FROM `" . $table . "` WHERE " . $where,
				array($nama_key)
			);
			if ($count_query === false) {
				$this->db->trans_rollback();
				log_message('error', 'Gagal menghitung record nama barang ' . $nama_barang . ' pada ' . $table . '.');
				$this->output->set_status_header(500);
				echo json_encode(array('success' => false, 'message' => 'Data nama barang gagal diperiksa. Tidak ada perubahan yang disimpan.'));
				return;
			}
			$count_row = $count_query->row();
			$matched_counts[$table] = (int) $count_row->jumlah;
		}
		if (array_sum($matched_counts) === 0) {
			$this->db->trans_rollback();
			$this->output->set_status_header(404);
			echo json_encode(array('success' => false, 'message' => 'Nama barang tidak lagi tersedia untuk dihubungkan.'));
			return;
		}

		$inventory_sets = array('`kode` = ?');
		$inventory_bindings = array($kode_barang);
		if ($this->db->field_exists('kode_barang', 'persediaan')) {
			$inventory_sets[] = '`kode_barang` = ?';
			$inventory_bindings[] = $kode_barang;
		}
		$inventory_where = $this->_pembelian_scan_name_match_sql($name_fields['persediaan']);
		$inventory_bindings[] = $nama_key;
		$inventory_update = $this->db->query(
			"UPDATE `persediaan` SET " . implode(', ', $inventory_sets) . " WHERE " . $inventory_where,
			$inventory_bindings
		);
		$update_ok = $inventory_update !== false;

		foreach (array('tbl_pembelian', 'tbl_penjualan') as $table) {
			if (!$update_ok) {
				break;
			}
			$where = $this->_pembelian_scan_name_match_sql($name_fields[$table]);
			$bindings = array_merge(
				array($kode_barang),
				array($nama_key)
			);
			$update_ok = $this->db->query(
				"UPDATE `" . $table . "` SET `kode_barang` = ? WHERE " . $where,
				$bindings
			) !== false;
		}

		if (!$update_ok || !$this->db->trans_status()) {
			$this->db->trans_rollback();
			log_message('error', 'Gagal menyinkronkan kode barang ' . $kode_barang . ' untuk nama barang ' . $nama_barang . '.');
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Kode barang gagal dihubungkan ke semua data. Tidak ada perubahan yang disimpan.'));
			return;
		}

		if (!$this->db->trans_commit()) {
			$this->db->trans_rollback();
			log_message('error', 'Gagal commit update kode barang ' . $kode_barang . ' untuk nama barang ' . $nama_barang . '.');
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Kode barang gagal disimpan ke semua data.'));
			return;
		}
		echo json_encode(array(
			'success' => true,
			'message' => 'SUKSES update kode barang ke sistem.',
			'data' => array(
				'nama_barang' => $nama_barang,
				'kode_barang' => $kode_barang,
				'jumlah_persediaan' => $matched_counts['persediaan'],
				'jumlah_pembelian' => $matched_counts['tbl_pembelian'],
				'jumlah_penjualan' => $matched_counts['tbl_penjualan'],
			),
		));
	}

	public function daftar_persediaan_by_kode_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=utf-8');
		if (!$this->_pembelian_user_can_scan()) {
			$this->output->set_status_header(403);
			echo json_encode(array('success' => false, 'message' => 'Fitur scan barcode hanya tersedia untuk pengguna yang berwenang.'));
			return;
		}

		$kode_barang = trim((string) $this->input->post('kode_barang', TRUE));
		if ($kode_barang === '' || strlen($kode_barang) > 128 || preg_match('/[\x00-\x1F\x7F]/', $kode_barang)) {
			$this->output->set_status_header(400);
			echo json_encode(array('success' => false, 'message' => 'Kode hasil scan tidak valid.'));
			return;
		}
		if (
			!$this->db->field_exists('uuid_persediaan', 'persediaan')
			|| !$this->db->field_exists('namabarang', 'persediaan')
		) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Kolom identitas barang pada persediaan tidak tersedia.'));
			return;
		}

		$code_conditions = array();
		$bindings = array();
		foreach (array('kode', 'kode_barang') as $field) {
			if ($this->db->field_exists($field, 'persediaan')) {
				$code_conditions[] = "TRIM(COALESCE(`" . $field . "`, '')) = ?";
				$bindings[] = $kode_barang;
			}
		}
		if (empty($code_conditions)) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Kolom kode pada persediaan tidak tersedia.'));
			return;
		}

		$select_fields = array(
			'`uuid_persediaan`',
			$this->db->field_exists('uuid_barang', 'persediaan') ? '`uuid_barang`' : "'' AS `uuid_barang`",
			'`namabarang` AS `nama_barang`',
			$this->db->field_exists('satuan', 'persediaan') ? '`satuan`' : "'' AS `satuan`",
			$this->db->field_exists('hpp', 'persediaan') ? '`hpp` AS `harga_satuan`' : '0 AS `harga_satuan`',
		);
		$order_fields = array();
		foreach (array('namabarang', 'satuan', 'hpp', 'id') as $field) {
			if ($this->db->field_exists($field, 'persediaan')) {
				$order_fields[] = '`' . $field . '`' . ($field === 'id' ? ' DESC' : ' ASC');
			}
		}
		$sql = "SELECT " . implode(', ', $select_fields) . "
			FROM `persediaan`
			WHERE (" . implode(' OR ', $code_conditions) . ")";
		if (!empty($order_fields)) {
			$sql .= ' ORDER BY ' . implode(', ', $order_fields);
		}
		$query = $this->db->query($sql, $bindings);
		if ($query === false) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Data persediaan dengan kode tersebut gagal dimuat.'));
			return;
		}
		$rows = $query->result();

		$items = array();
		foreach ($rows as $row) {
			$uuid_persediaan = trim((string) $row->uuid_persediaan);
			if ($uuid_persediaan === '') {
				continue;
			}
			$items[] = array(
				'uuid_select' => $uuid_persediaan,
				'uuid_persediaan' => $uuid_persediaan,
				'uuid_barang' => trim((string) $row->uuid_barang),
				'kode_barang' => $kode_barang,
				'nama_barang' => trim((string) $row->nama_barang),
				'satuan' => trim((string) $row->satuan),
				'harga_satuan' => $row->harga_satuan,
			);
		}
		echo json_encode(array('success' => true, 'data' => $items));
	}

	public function barcode_barang_preview_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json; charset=utf-8');
		if (!$this->_pembelian_user_can_scan()) {
			$this->output->set_status_header(403);
			echo json_encode(array(
				'success' => false,
				'message' => 'Silakan login untuk menggunakan preview barcode.'
			));
			return;
		}

		$kode_barang = trim((string) $this->input->post('kode_barang', TRUE));
		$nama_barang = trim((string) $this->input->post('nama_barang', TRUE));
		if ($kode_barang === '' || strlen($kode_barang) > 128 || preg_match('/[\x00-\x1F\x7F]/', $kode_barang)) {
			echo json_encode(array(
				'success' => false,
				'message' => 'Kode barang kosong atau tidak valid.'
			));
			return;
		}
		if ($nama_barang === '' || strlen($nama_barang) > 512 || preg_match('/[\x00-\x1F\x7F]/', $nama_barang)) {
			echo json_encode(array(
				'success' => false,
				'message' => 'Nama barang kosong atau tidak valid.'
			));
			return;
		}

		require_once APPPATH . '../vendor/tecnickcom/tcpdf/tcpdf_barcodes_1d.php';
		require_once APPPATH . '../vendor/tecnickcom/tcpdf/tcpdf_barcodes_2d.php';

		try {
			$barcode = new TCPDFBarcode($kode_barang, 'C128');
			$qrcode = new TCPDF2DBarcode($kode_barang, 'QRCODE,H');
			$barcode_svg = $barcode->getBarcodeSVGcode(3, 80, '#111111');
			$qrcode_svg = $qrcode->getBarcodeSVGcode(8, 8, '#111111');
			if ($barcode_svg === '' || $qrcode_svg === '') {
				throw new Exception('Barcode SVG kosong.');
			}

			if (!preg_match('/<svg\b[^>]*\bwidth="([0-9.]+)"[^>]*\bheight="([0-9.]+)"/i', $barcode_svg, $barcode_dimensions)
				|| !preg_match('/<svg\b[^>]*\bwidth="([0-9.]+)"[^>]*\bheight="([0-9.]+)"/i', $qrcode_svg, $qrcode_dimensions)
			) {
				throw new Exception('Dimensi SVG barcode tidak valid.');
			}

			$barcode_width = (int) $barcode_dimensions[1];
			$barcode_height = (int) $barcode_dimensions[2];
			$barcode_quiet_x = 30;
			$barcode_quiet_y = 8;
			$barcode_svg_width = $barcode_width + ($barcode_quiet_x * 2);
			$barcode_svg_height = $barcode_height + ($barcode_quiet_y * 2) + 56;
			$barcode_svg = preg_replace_callback(
				'/<svg\b([^>]*)>/i',
				function ($matches) use ($barcode_svg_width, $barcode_svg_height, $barcode_quiet_x, $barcode_quiet_y) {
					$attributes = preg_replace('/\swidth="[^"]+"/i', '', $matches[1], 1);
					$attributes = preg_replace('/\sheight="[^"]+"/i', '', $attributes, 1);
					return '<svg' . $attributes . ' width="' . $barcode_svg_width . '" height="' . $barcode_svg_height
						. '" viewBox="-' . $barcode_quiet_x . ' -' . $barcode_quiet_y . ' '
						. $barcode_svg_width . ' ' . $barcode_svg_height . '">';
				},
				$barcode_svg,
				1
			);
			$barcode_code_text = htmlspecialchars($kode_barang, ENT_QUOTES | ENT_XML1, 'UTF-8');
			$barcode_name_text = htmlspecialchars($nama_barang, ENT_QUOTES | ENT_XML1, 'UTF-8');
			$barcode_description = htmlspecialchars($kode_barang . ' - ' . $nama_barang, ENT_QUOTES | ENT_XML1, 'UTF-8');
			$barcode_svg = preg_replace_callback(
				'/<desc>.*?<\/desc>/s',
				function () use ($barcode_description) {
					return '<desc>' . $barcode_description . '</desc>';
				},
				$barcode_svg,
				1
			);
			$barcode_svg = str_replace(
				'</svg>',
				'<text x="' . ($barcode_width / 2) . '" y="' . ($barcode_height + 16)
					. '" font-family="Arial, sans-serif" font-size="18" text-anchor="middle" fill="#111111">'
					. $barcode_code_text . '</text>'
					. '<text x="' . ($barcode_width / 2) . '" y="' . ($barcode_height + 40)
					. '" font-family="Arial, sans-serif" font-size="16" text-anchor="middle" fill="#111111">'
					. $barcode_name_text . '</text></svg>',
				$barcode_svg
			);

			$qrcode_width = (int) $qrcode_dimensions[1];
			$qrcode_height = (int) $qrcode_dimensions[2];
			$qr_quiet_zone = 32;
			$qrcode_svg_width = $qrcode_width + ($qr_quiet_zone * 2);
			$qrcode_svg_height = $qrcode_height + ($qr_quiet_zone * 2) + 72;
			$logo_path = FCPATH . 'assets/anekadharma_macosstyle/anekadharma_logo_qr_center.png';
			$logo_contents = file_get_contents($logo_path);
			if ($logo_contents === false || $logo_contents === '') {
				throw new Exception('Logo QR code tidak dapat dibaca.');
			}
			$logo_box_size = (int) round(min($qrcode_width, $qrcode_height) * 0.20);
			$logo_size = (int) round($logo_box_size * 0.80);
			$logo_box_x = (int) round(($qrcode_width - $logo_box_size) / 2);
			$logo_box_y = (int) round(($qrcode_height - $logo_box_size) / 2);
			$logo_x = $logo_box_x + (int) round(($logo_box_size - $logo_size) / 2);
			$logo_y = $logo_box_y + (int) round(($logo_box_size - $logo_size) / 2);
			$logo_data = 'data:image/png;base64,' . base64_encode($logo_contents);
			$qrcode_svg = preg_replace_callback(
				'/<svg\b([^>]*)>/i',
				function ($matches) use ($qrcode_svg_width, $qrcode_svg_height, $qr_quiet_zone) {
					$attributes = preg_replace('/\swidth="[^"]+"/i', '', $matches[1], 1);
					$attributes = preg_replace('/\sheight="[^"]+"/i', '', $attributes, 1);
					$attributes .= ' xmlns:xlink="http://www.w3.org/1999/xlink"';
					return '<svg' . $attributes . ' width="' . $qrcode_svg_width . '" height="' . $qrcode_svg_height
						. '" viewBox="-' . $qr_quiet_zone . ' -' . $qr_quiet_zone . ' '
						. $qrcode_svg_width . ' ' . $qrcode_svg_height . '">'
						. '<rect x="-' . $qr_quiet_zone . '" y="-' . $qr_quiet_zone . '" width="' . $qrcode_svg_width
						. '" height="' . $qrcode_svg_height . '" fill="#ffffff"/>';
				},
				$qrcode_svg,
				1
			);
			$qr_code_text = htmlspecialchars($kode_barang, ENT_QUOTES | ENT_XML1, 'UTF-8');
			$qr_name_text = htmlspecialchars($nama_barang, ENT_QUOTES | ENT_XML1, 'UTF-8');
			$qr_description = htmlspecialchars($kode_barang . ' - ' . $nama_barang, ENT_QUOTES | ENT_XML1, 'UTF-8');
			$qrcode_svg = preg_replace_callback(
				'/<desc>.*?<\/desc>/s',
				function () use ($qr_description) {
					return '<desc>' . $qr_description . '</desc>';
				},
				$qrcode_svg,
				1
			);
			$qrcode_svg = str_replace(
				'</svg>',
				'<g id="qr-logo"><rect x="' . $logo_box_x . '" y="' . $logo_box_y . '" width="' . $logo_box_size
					. '" height="' . $logo_box_size . '" rx="6" fill="#ffffff"/>'
					. '<image x="' . $logo_x . '" y="' . $logo_y . '" width="' . $logo_size . '" height="' . $logo_size
					. '" href="' . $logo_data . '" xlink:href="' . $logo_data . '" preserveAspectRatio="xMidYMid meet"/></g>'
					. '<g id="qr-labels" font-family="Arial, sans-serif" text-anchor="middle" fill="#111111">'
					. '<text x="' . ($qrcode_width / 2) . '" y="' . ($qrcode_height + 34) . '" font-size="16">'
					. $qr_code_text . '</text>'
					. '<text x="' . ($qrcode_width / 2) . '" y="' . ($qrcode_height + 58) . '" font-size="12">'
					. $qr_name_text . '</text></g></svg>',
				$qrcode_svg
			);

			$barcode_svg = preg_replace('/<\?xml[^?]*\?>\s*/', '', $barcode_svg, 1);
			$barcode_svg = preg_replace('/<!DOCTYPE[\s\S]*?>\s*/', '', $barcode_svg, 1);
			$qrcode_svg = preg_replace('/<\?xml[^?]*\?>\s*/', '', $qrcode_svg, 1);
			$qrcode_svg = preg_replace('/<!DOCTYPE[\s\S]*?>\s*/', '', $qrcode_svg, 1);

			echo json_encode(array(
				'success' => true,
				'barcode_svg' => base64_encode($barcode_svg),
				'qrcode_svg' => base64_encode($qrcode_svg),
			));
		} catch (Exception $e) {
			log_message('error', 'Gagal membuat preview barcode pembelian: ' . $e->getMessage());
			echo json_encode(array(
				'success' => false,
				'message' => 'Barcode atau QR code tidak dapat dibuat untuk kode ini.'
			));
		}
	}

	public function save_tgl_po_create_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		$this->load->helper('pembelian_persediaan');

		$tanggal_po = trim((string) $this->input->get_post('tanggal_po', TRUE));
		if ($tanggal_po === '') {
			header('Content-Type: application/json');
			echo json_encode(array(
				'success' => false,
				'message' => 'Tanggal PO wajib diisi.',
			));
			return;
		}

		if (pembelian_parse_tanggal_po($tanggal_po) === false) {
			header('Content-Type: application/json');
			echo json_encode(array(
				'success' => false,
				'message' => 'Format tanggal PO tidak valid.',
			));
			return;
		}

		$tgl = pembelian_sync_filter_bulan_from_tanggal_po($this, $tanggal_po);

		header('Content-Type: application/json');
		echo json_encode(array(
			'success' => true,
			'tanggal_po' => $tanggal_po,
			'bulan_label' => $tgl['bulan_label'],
		));
	}


	public function create_action()
	{
		$this->_rules();

		if (($this->form_validation->run() == FALSE) or is_null($this->input->post('uuid_supplier', TRUE))  or is_null($this->input->post('uuid_konsumen', TRUE))) {
			$this->create();
		} else {

			// print_r("create_action");
			// die;

			// print_r($_POST["uraian"]);
			// print_r("<br/>");

			// GET SPOP
			$sql = "SELECT MAX(`spop`) as maxSPOP FROM `tbl_pembelian`";
			$get_maxSPOP = $this->db->query($sql)->row()->maxSPOP;

			$get_maxSPOP = $get_maxSPOP + 1;


			// DATE PO

			if (date("Y", strtotime($this->input->post('tgl_po', TRUE))) < 2020) {
				// print_r("Tahun kurang dari 2020");
				$date_po = date("Y-m-d H:i:s");
			} else {
				// print_r("Tahun lebih dari 2020");
				$date_po = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_po', TRUE)));
			}


			// GET SUPPLIER DATA
			$get_uuid_supplier = $this->input->post('uuid_supplier', TRUE);
			$sql_uuid_supplier = "SELECT * FROM `sys_supplier` WHERE `uuid_supplier`='$get_uuid_supplier'";
			$get_kode_supplier = $this->db->query($sql_uuid_supplier)->row()->kode_supplier;
			$get_nama_supplier = $this->db->query($sql_uuid_supplier)->row()->nama_supplier;


			// GET KONSUMEN DATA
			$GET_uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);
			// $sql_uuid_konsumen = "SELECT * FROM `sys_konsumen` WHERE `uuid_konsumen`='$GET_uuid_konsumen'";
			$sql_uuid_konsumen = "SELECT * FROM `sys_unit` WHERE `uuid_unit`='$GET_uuid_konsumen'";
			$get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_unit;
			$get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;


			// GET GUDANG DATA
			$GET_uuid_gudang = $this->input->post('uuid_gudang', TRUE);
			$sql_uuid_gudang = "SELECT * FROM `sys_gudang` WHERE `uuid_gudang`='$GET_uuid_gudang'";
			$get_kode_gudang = $this->db->query($sql_uuid_gudang)->row()->kode_gudang;
			$get_nama_gudang = $this->db->query($sql_uuid_gudang)->row()->nama_gudang;




			// print_r(date("Y-m-d H:i:s", strtotime($this->input->post('tgl_po', TRUE))) );
			// die;

			if (isset($_POST["uraian"])) {
				$hoby = $_POST["uraian"];
				reset($hoby);
				while (list($key, $value) = each($hoby)) {
					$uraian   = $_POST["uraian"][$key];
					$jumlah     = $_POST["jumlah"][$key];
					$satuan     = $_POST["satuan"][$key];
					$hargasatuan     = $_POST["hargasatuan"][$key];

					// $sql_hoby   = "INSERT INTO tbl_hoby(rincian_hoby,jenis_hoby,id_karyawan)
					//   VALUES('$rincian_hoby','$jenis_hoby','$id_karyawan')";
					// $hasil_hoby = mysql_query($sql_hoby);

					$data = array(
						'date_input' => date("Y-m-d H:i:s"),
						'tgl_po' => $date_po,
						'nmrsj' => $this->input->post('nmrsj', TRUE),
						'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),
						'nmrbpb' => $this->input->post('nmrbpb', TRUE),
						'spop' => $get_maxSPOP,
						// 'supplier_kode' => $get_kode_supplier,
						'supplier_nama' => $get_nama_supplier,
						'uraian' => $uraian,
						'jumlah' => $jumlah,
						'satuan' => $satuan,
						'konsumen' => $get_nama_konsumen,
						'harga_satuan' => $hargasatuan,
						// 'harga_total' => $this->input->post('harga_total', TRUE),
						'statuslu' => $this->input->post('statuslu', TRUE),
						'kas_bank' => $this->input->post('kas_bank', TRUE),
						'uuid_gudang' => $this->input->post('uuid_gudang', TRUE),
						'nama_gudang' => $get_nama_gudang,
						'id_usr' => 1,
					);

					$id_new_pembelian = $this->Tbl_pembelian_model->insert($data);
					$this->_sync_persediaan_for_pembelian_id($id_new_pembelian);
				}
			}



			$this->session->set_flashdata('message', 'Create Record Success');
			redirect(site_url('tbl_pembelian'));
		}
	}



	public function create_add_uraian_update($uuid_spop = null)
	{
		$this->_ensure_filter_bulan_pembelian_session();

		// print_r("create_add_uraian_update");
		// print_r("<br/>");
		// print_r($uuid_spop);
		// print_r("<br/>");

		$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		if (!$row_per_uuid_spop) {
			$this->session->set_flashdata('message', 'Data detail pembelian sudah kosong atau tidak ditemukan.');
			redirect(site_url('tbl_pembelian'));
			return;
		}

		// if ($row_per_uuid_spop) {
		// 		print_r("ada data");
		// 		print_r($row_per_uuid_spop->num_row());
		// } else {
		// 	print_r("tidak ada data");

		// }
		// die;

		$RESULT_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop_ALL_result($uuid_spop);

		// print_r($row_per_uuid_spop);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r($RESULT_per_uuid_spop);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");
		// die;

		// print_r($RESULT_per_uuid_spop);

		// $jumlah_x = preg_replace("/[^0-9]/", "", $this->input->post('jumlah', TRUE));
		// $harga_satuan_x = preg_replace("/[^0-9]/", "", $this->input->post('harga_satuan', TRUE));
		$TOTAL_X = $row_per_uuid_spop->jumlah * $row_per_uuid_spop->harga_satuan;
		// print_r($row_per_uuid_spop->statuslu);
		if ($row_per_uuid_spop->statuslu == "u") {
			$get_statuslu = $row_per_uuid_spop->statuslu;
			$get_kas_bank = "";
		} else {
			$get_statuslu = $row_per_uuid_spop->statuslu;
			$get_kas_bank = $row_per_uuid_spop->kas_bank;
		}


		$data = array(
			'data_ALL_per_SPOP' => $RESULT_per_uuid_spop,
			'button' => 'Simpan Perubahan Detail SPOP',
			'action' => site_url('tbl_pembelian/create_action_detail_uuid_spop_update/' . $uuid_spop),
			'action_ubah_detail_spop' => site_url('tbl_pembelian/create_action_detail_uuid_spop_update/' . $uuid_spop),
			'id' => set_value('id'),
			'tgl_po' => $row_per_uuid_spop->tgl_po,
			// 'nmrsj' => $row_per_uuid_spop->nmrsj,
			'nmrfakturkwitansi' => $row_per_uuid_spop->nmrfakturkwitansi,
			// 'nmrbpb' => $row_per_uuid_spop->nmrbpb,
			'uuid_spop' => $row_per_uuid_spop->uuid_spop,
			'spop' => $row_per_uuid_spop->spop,
			'uuid_supplier' => $row_per_uuid_spop->uuid_supplier,
			'supplier_kode' => $row_per_uuid_spop->supplier_kode,
			'supplier_nama' => $row_per_uuid_spop->supplier_nama,
			// 'uraian' => $row_per_uuid_spop->uraian,
			// 'jumlah' => $row_per_uuid_spop->jumlah,
			// 'satuan' => $row_per_uuid_spop->satuan,
			'uuid_konsumen' => $row_per_uuid_spop->uuid_konsumen,
			'konsumen' => $row_per_uuid_spop->konsumen,
			// 'harga_satuan' => $row_per_uuid_spop->harga_satuan,
			'harga_total' => $TOTAL_X,
			'statuslu' => $get_statuslu,
			'kas_bank' => $get_kas_bank,
			// 'tgl_bayar' => $row_per_uuid_spop->tgl_bayar,
			// 'id_usr' => $row_per_uuid_spop->,
			'action_ubah_per_id' => site_url('tbl_pembelian/create_action_uuid_spop_update_per_id/'),
			'action_tambah_barang_per_spop' => site_url('tbl_pembelian/create_action_tambah_barang_per_spop/'),
			'can_scan_barcode' => $this->_pembelian_user_can_scan(),
		);

		// print_r($data);
		// die;

		// $this->load->view('anekadharma/tbl_pembelian/tbl_pembelian_form', $data);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_form_spop_ready', $data);
	}

	/**
	 * Daftar unit (sys_unit) untuk combobox modal tambah/ubah barang pembelian — selalu fresh dari DB.
	 */
	public function list_unit_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}

		header('Content-Type: application/json');

		$sql = 'SELECT uuid_unit, nama_unit FROM sys_unit ORDER BY nama_unit ASC';
		$rows = array();
		foreach ($this->db->query($sql)->result() as $m) {
			$rows[] = array(
				'uuid_unit' => $m->uuid_unit,
				'nama_unit' => $m->nama_unit,
			);
		}

		echo json_encode(array(
			'success' => true,
			'data' => $rows,
		));
	}

	public function create_action_detail_uuid_spop_update($uuid_spop = null)
	{

		// print_r("create_action_detail_uuid_spop_update");
		// print_r("<br/>");
		// print_r($uuid_spop);
		// print_r("<br/>");
		// print_r($this->input->post('spop', TRUE));
		// die;

		// print_r("<br/>");
		// print_r($this->input->post('tgl_po', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('uuid_supplier', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('statuslu', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('kas_bank', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('spop', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('nmrfakturkwitansi', TRUE));


		// --------------------------------------------------------------------------------------------
		if (date("Y", strtotime($this->input->post('tgl_po', TRUE))) < 2020) {
			// print_r("Tahun kurang dari 2020");
			$date_po = date("Y-m-d H:i:s");
		} else {
			// print_r("Tahun lebih dari 2020");
			$date_po = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_po', TRUE)));
		}



		// GET SUPPLIER DATA
		$get_uuid_supplier = $this->input->post('uuid_supplier', TRUE);
		$sql_uuid_supplier = "SELECT * FROM `sys_supplier` WHERE `uuid_supplier`='$get_uuid_supplier'";
		$get_kode_supplier = $this->db->query($sql_uuid_supplier)->row()->kode_supplier;
		$get_nama_supplier = $this->db->query($sql_uuid_supplier)->row()->nama_supplier;




		// --------------------------------------------------------------------------------------------


		// die;

		//  cek apakah SPOP diubah ? , jika di ubah: cek apakah spop yang baru sudah ada dalam sistem ? jika sudah ada , maka harus ada konfirmasi: apakah di gabung atau tidak ?

		$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);

		// print_r($row_per_uuid_spop->uuid_spop);
		// print_r("<br/>");
		// print_r($row_per_uuid_spop->spop);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r($this->input->post('spop', TRUE));
		// print_r("<br/>");

		if ($row_per_uuid_spop->spop <> $this->input->post('spop', TRUE)) {

			// print_r("<br/>");
			// echo "SPOP BEDA DDDDDDDDDDDDDD";

			// CEK APAKAH SPOP BARU SUDAH ADA DI DATABASE , JIKA SUDAH ADA MAKA HARUS KONFIRMASI UNTUK MENGGABUNGKAN ATAU TIDAK ?
			// JIKA MENGGABUNGKAN : MAKA UPDATE UUID_SPOP DAN SPOP SEMUA RECORD KE UUID_SPOP & SPOP YANG BARU , DAN SEMUA DETAIL SPOP UPDATE

			// $message = "SPOP BEDA BBBBBBBBBBBBBBBBBBBB";
			// echo "<script type='text/javascript'>alert('$message');</script>";
			// die;

			$table_pembelian = "tbl_pembelian";
			$this->db->where('uuid_spop', $uuid_spop);
			$this->db->update($table_pembelian, array(
				'tgl_po' => $date_po,
				'uuid_supplier' => $get_uuid_supplier,
				'supplier_nama' => $get_nama_supplier,
				'statuslu' => $this->input->post('statuslu', TRUE),
				'kas_bank' => $this->input->post('kas_bank', TRUE),
				'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),
			));

			// redirect(site_url('Tbl_pembelian/create_add_uraian_update/' . $uuid_spop));

			// die;

			// Update data berdasarkan spop lama

			// update spop lama menjadi spop baru, 

			// Get uuid_spop by  $this->input->post('spop', TRUE)

			$get_spop_proses_new = $this->input->post('spop', TRUE);

			$this->db->where('spop', $get_spop_proses_new);
			$Get_record_spop = $this->db->get('tbl_pembelian');

			// print_r($Get_record_spop->row());
			// print_r("<br/>");
			// print_r("<br/>");

			if ($Get_record_spop->num_rows() > 0) {

				// ada spop , maka diubah uuid_spop

				// echo "ada record dengan spop sama, maka update uuid_spop dengan uuid_spop yang baru (copy spop)";
				// print_r("<br/>");
				// print_r($Get_record_spop->row()->uuid_spop);
				// print_r("<br/>");
				// print_r($Get_record_spop->row()->spop);

				$table_pembelian = "tbl_pembelian";
				$this->db->where('uuid_spop', $uuid_spop);
				$this->db->update($table_pembelian, array(
					'tgl_po' => $date_po,
					'uuid_supplier' => $get_uuid_supplier,
					'supplier_nama' => $get_nama_supplier,
					'statuslu' => $this->input->post('statuslu', TRUE),
					'kas_bank' => $this->input->post('kas_bank', TRUE),
					'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),
					'uuid_spop' => $Get_record_spop->row()->uuid_spop,
					'spop' => $this->input->post('spop', TRUE),
				));

				// print_r("selesai gabung uuid_spop ");
				// print_r("<br/>");
				// print_r($this->input->post('spop', TRUE));
				// print_r("<br/>");
				// print_r($Get_record_spop->row()->uuid_spop);

				$uuid_spop_processing = $Get_record_spop->row()->uuid_spop;
			} else {
				// belum ada spop, maka buat spop baru
				// echo "Belum ada spop yang sama, maka buat uuid_spop baru, maka ubah spop saja & uuid_spop tidak di ubah";

				$table_pembelian = "tbl_pembelian";
				$this->db->where('uuid_spop', $uuid_spop);
				$this->db->update($table_pembelian, array(
					'tgl_po' => $date_po,
					'uuid_supplier' => $get_uuid_supplier,
					'supplier_nama' => $get_nama_supplier,
					'statuslu' => $this->input->post('statuslu', TRUE),
					'kas_bank' => $this->input->post('kas_bank', TRUE),
					'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),
					// 'uuid_spop' => $Get_record_spop->row()->uuid_spop, // uuid_spop tidak perlu diubah, karena tidak ada yang sama
					'spop' => $this->input->post('spop', TRUE),
				));

				// print_r("selesai spop berubah ");
				// print_r("<br/>");
				// print_r($this->input->post('spop', TRUE));
				// print_r("<br/>");
				// print_r($Get_record_spop->row()->uuid_spop);

				$uuid_spop_processing = $uuid_spop;
			}
			// die;
			redirect(site_url('Tbl_pembelian/create_add_uraian_update/' . $uuid_spop_processing));
		} else {

			// echo "SPOP sama";
			// LANJUT PROSES UPDATE DATA

			$data_update_spop = array(
				'date_input' => date("Y-m-d H:i:s"),
				'tgl_po' => $date_po,

				'uuid_supplier' => $get_uuid_supplier,
				'supplier_nama' => $get_nama_supplier,

				'statuslu' => $this->input->post('statuslu', TRUE),
				'kas_bank' => $this->input->post('kas_bank', TRUE),
				'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),
				// 'uuid_spop' => $row_per_uuid_spop->uuid_spop,
				// 'spop' => $row_per_uuid_spop->spop,

			);

			$this->Tbl_pembelian_model->update_proses_per_spop($uuid_spop, $data_update_spop);

			redirect(site_url('Tbl_pembelian/create_add_uraian_update/' . $uuid_spop));
		}

		// die;


		// $this->db->where('uuid_spop', $uuid_spop);
		// $get_data_spop = $this->db->get('tbl_pembelian');
		// if ($get_data_spop->num_rows() > 0) {
		// 	echo "ada spop yang sama";
		// } else {
		// 	echo "Tidak ada spop";
		// }



	}

	public function create_action_tambah_barang_per_spop($uuid_spop = null)
	{
		$kode_barang_opsional = trim((string) $this->input->post('kode_barang_opsional', TRUE));
		$kode_barang_scan = trim((string) $this->input->post('kode_barang_scan', TRUE));
		$kode_barang_post = $kode_barang_opsional !== '' ? $kode_barang_opsional : $kode_barang_scan;
		if ($kode_barang_post !== '' && (
			!$this->_pembelian_user_can_scan()
			|| strlen($kode_barang_post) > 128
			|| preg_match('/[\x00-\x1F\x7F]/', $kode_barang_post)
		)) {
			$this->session->set_flashdata('message', 'Kode barang tidak valid atau Anda tidak memiliki akses untuk mengubah kode barang.');
			redirect(site_url('tbl_pembelian/create_add_uraian/' . $uuid_spop));
			return;
		}

		// print_r("create_action_tambah_barang_per_spop");
		// die;
		// print_r("<br/>");
		// print_r($uuid_spop);
		// print_r("<br/>");
		// print_r($this->input->post('uuid_konsumen', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('uuid_barang', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('jumlah', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('harga_satuan', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('uuid_gudang', TRUE));
		// die;



		$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);

		// GET KONSUMEN DATA
		$GET_uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);
		// $sql_uuid_konsumen = "SELECT * FROM `sys_konsumen` WHERE `uuid_konsumen`='$GET_uuid_konsumen'";

		$sql_uuid_konsumen = "SELECT * FROM `sys_unit` WHERE `uuid_unit`='$GET_uuid_konsumen'";
		$get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_unit;
		// $get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;

		// print_r($sql_uuid_konsumen);
		// die;

		$get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;


		// GET BARANG DATA
		$GET_uuid_barang = $this->input->post('uuid_barang', TRUE);
		$row_barang_persediaan = $this->_get_barang_dari_persediaan($GET_uuid_barang);
		$get_kode_barang = $kode_barang_post !== ''
			? $kode_barang_post
			: ($row_barang_persediaan ? $row_barang_persediaan->kode_barang : '');
		$get_nama_barang = $row_barang_persediaan
			? $row_barang_persediaan->nama_barang
			: trim((string) $this->input->post('nama_barang_scan', TRUE));
		$get_id_persediaan_ref = $row_barang_persediaan ? (int) $row_barang_persediaan->id : 0;
		$get_uuid_persediaan_ref = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_persediaan) : '';
		$get_uuid_barang_simpan = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_barang) : trim((string) $GET_uuid_barang);

		$jumlah_x = preg_replace("/[^0-9]/", "", $this->input->post('jumlah', TRUE));

		$harga_satuan_tanpa_titik = str_replace('.', '', $this->input->post('harga_satuan', TRUE)); // menghilangkan titik
		// print_r("harga_satuan_tanpa_titik: ");
		// print_r($harga_satuan_tanpa_titik);
		// print_r("<br/>");

		$harga_satuan_x = str_replace(',', '.', $harga_satuan_tanpa_titik); // mengganti koma dengan titik
		// Masukkan data ke database

		// print_r("harga_satuan_x: ");
		// print_r($harga_satuan_x);
		// print_r("<br/>");


		$TOTAL_X = $jumlah_x * $harga_satuan_x;


		// print_r("TOTAL_X: ");
		// print_r($TOTAL_X);
		// print_r("<br/>");
		// die;

		// GET GUDANG DATA
		$GET_uuid_gudang = $this->input->post('uuid_gudang', TRUE);
		$sql_uuid_gudang = "SELECT * FROM `sys_gudang` WHERE `uuid_gudang`='$GET_uuid_gudang'";
		$get_kode_gudang = $this->db->query($sql_uuid_gudang)->row()->kode_gudang;
		$get_nama_gudang = $this->db->query($sql_uuid_gudang)->row()->nama_gudang;


		$Get_tanggal_beli = $row_per_uuid_spop->tgl_po;
		$Get_uuid_spop = $row_per_uuid_spop->uuid_spop;
		$Get_spop = $row_per_uuid_spop->spop;
		$Get_Status_LU = $row_per_uuid_spop->statuslu;
		$Get_Kas_BANK = $row_per_uuid_spop->kas_bank;
		$Get_date_po = $row_per_uuid_spop->tgl_po;
		$Get_nominal = $jumlah_x * $harga_satuan_x;


		// SIMPAN DATA KE PEMBELIAN
		$data = array(
			'date_input' => $row_per_uuid_spop->date_input,

			'tgl_po' => $row_per_uuid_spop->tgl_po,

			// 'nmrsj' => $this->input->post('nmrsj', TRUE),

			'nmrfakturkwitansi' => $row_per_uuid_spop->nmrfakturkwitansi,

			// 'nmrbpb' => $this->input->post('nmrbpb', TRUE),

			'id_persediaan_barang' => $get_id_persediaan_ref,
			'uuid_persediaan' => $get_uuid_persediaan_ref,

			'uuid_spop' => $row_per_uuid_spop->uuid_spop,
			'spop' => $row_per_uuid_spop->spop,

			// 'supplier_kode' => $get_kode_supplier,
			'uuid_supplier' => $row_per_uuid_spop->uuid_supplier,
			'supplier_nama' => $row_per_uuid_spop->supplier_nama,


			'statuslu' => $row_per_uuid_spop->statuslu,
			'kas_bank' => $row_per_uuid_spop->kas_bank,


			'uuid_barang' => $get_uuid_barang_simpan,
			'kode_barang' => $get_kode_barang,
			'uraian' => $get_nama_barang,

			'jumlah' => $jumlah_x,
			'satuan' => $this->input->post('satuan', TRUE),
			'harga_satuan' => $harga_satuan_x,

			'uuid_konsumen' => $this->input->post('uuid_konsumen', TRUE),
			'konsumen' => $get_nama_konsumen,

			'harga_total' => $TOTAL_X,
			'uuid_gudang' => $this->input->post('uuid_gudang', TRUE),
			'nama_gudang' => $get_nama_gudang,
			'id_usr' => 1,
		);
		// print_r($data);
		// die;

		$inserted_id = $this->Tbl_pembelian_model->insert($data); // insert untuk data lanjutan uuid_spop sudah ada
		$this->_sync_persediaan_for_pembelian_id((int) $inserted_id);
		if ($kode_barang_post !== '') {
			$inserted_row = $this->Tbl_pembelian_model->get_by_id((int) $inserted_id);
			$uuid_persediaan = $inserted_row && !empty($inserted_row->uuid_persediaan)
				? $inserted_row->uuid_persediaan
				: '';
			if (!$this->_update_kode_barang_by_uuid_persediaan($uuid_persediaan, $kode_barang_post)) {
				$this->session->set_flashdata('message', 'Barang tersimpan, tetapi kode barang belum berhasil disinkronkan ke persediaan, pembelian, dan penjualan.');
			}
		}

		// TABEL KAS KECIL
		// JIKA STATUSLU = L & PILIHAN KAS ==> MAKA OTOMATIS MASUK DATA PENGELUARAN KAS KECIL

		if ($Get_Status_LU == "L" and $Get_Kas_BANK == "kas") {
			// echo "L kas";

			// Cek data spop di kas kecil , apakah sudah ada? , jika belum maka insert data pengeluaran keas kecil dan apabila sudah ada maka update data dan menjumlahkan nominal

			$this->db->where('uuid_spop', $Get_uuid_spop);
			//$this->db->where('password',  $test);
			$Get_data_kas_Kecil = $this->db->get('tbl_kas_kecil');

			// print_r($Get_data_kas_Kecil->num_rows());
			// print_r("<br/>");

			if ($Get_data_kas_Kecil->num_rows() > 0) {
				// Ada data spop di kas kecil ==> dapatkan nominal dan jumlahkan kemudian update berdasarkan spop


				// print_r("UPDATE: ");
				// print_r("<br/>");
				// print_r("Nominal Kredit");
				// print_r("<br/>");

				$RowArray_data_kas_Kecil = $Get_data_kas_Kecil->row_array();
				$get_id = $RowArray_data_kas_Kecil['id'];

				// print_r($RowArray_data_kas_Kecil['kredit']);
				// print_r("<br/>");
				// print_r($RowArray_data_kas_Kecil['id']);

				$data = array(
					// 'uuid_kas_kecil' => $this->input->post('uuid_kas_kecil', TRUE),
					'date_input' => date("Y-m-d H:i:s"),
					// 'tanggal' => $date_kas_kecil,
					// 'uuid_spop' => $get_spop,
					// 'uuid_unit' => $this->input->post('unit', TRUE),
					// 'unit' => $row_unit->nama_unit,
					// 'keterangan' => $this->input->post('keterangan', TRUE),
					// 'status_data' => "pengeluaran",

					// 'debet' => preg_replace("/[^0-9]/", "", $this->input->post('debet', TRUE)),

					// 'kredit' => preg_replace("/[^0-9]/", "", $this->input->post('kredit', TRUE)),
					'kredit' => $RowArray_data_kas_Kecil['kredit'] + str_replace(",", ".", str_replace(".", "", $Get_nominal)),


					// 'saldo' => $this->input->post('saldo', TRUE),
					// 'id_usr' => $this->input->post('id_usr', TRUE),
				);
				$this->Tbl_kas_kecil_model->update($get_id, $data);
			} else {
				// Belum ada data spop ==> lanjutkan dengan insert data pengeluaran baru berdasarkan uuid_spop


				// $row_unit = $this->Sys_unit_model->get_by_uuid_unit($this->input->post('unit', TRUE));


				// if (date("Y", strtotime($this->input->post('tanggal', TRUE))) < 2020) {
				// 	$date_kas_kecil = date("Y-m-d H:i:s");
				// } else {
				// 	$date_kas_kecil = date("Y-m-d H:i:s", strtotime($this->input->post('tanggal', TRUE)));
				// }

				// print_r($date_kas_kecil);
				// die;

				if (date("Y", strtotime($Get_date_po)) < 2020) {
					$date_proses = date("d-m-Y");
				} else {
					$date_proses = date("d-m-Y", strtotime($Get_date_po));
				}


				$data_pengeluaran_kas_kecil = array(
					// 'uuid_kas_kecil' => $this->input->post('uuid_kas_kecil', TRUE),
					'date_input' => date("Y-m-d H:i:s"),
					'tanggal' => $Get_date_po,

					'uuid_spop' => $Get_uuid_spop,
					'uuid_unit' => $GET_uuid_konsumen,
					'unit' => $get_nama_konsumen,

					'keterangan' => "Pembayaran SPOP No " . $Get_spop  . " tgl " . $date_proses,
					'status_data' => "pengeluaran",

					// 'debet' => preg_replace("/[^0-9]/", "", $this->input->post('debet', TRUE)),
					// 'debet' => str_replace(".", "", $this->input->post('debet', TRUE)),
					'kredit' => str_replace(",", ".", str_replace(".", "", $Get_nominal)),


					// 'kredit' => preg_replace("/[^0-9]/", "", $this->input->post('kredit', TRUE)),
					// 'saldo' => $this->input->post('saldo', TRUE),
					// 'id_usr' => $this->input->post('id_usr', TRUE),
				);



				$this->Tbl_kas_kecil_model->insert($data_pengeluaran_kas_kecil);

				// print_r("INSERT: ");
				// print_r("<br/>");
				// print_r($data_pengeluaran_kas_kecil);
			}
		}

		// die;

		// print_r($data);
		// die;


		redirect(site_url('Tbl_pembelian/create_add_uraian_update/' . $uuid_spop));
	}


	public function create_action_uuid_spop_update_per_id($id)
	{

		// print_r("create_action_uuid_spop_update_per_id");
		// print_r("<br/>");
		// print_r($id);
		// print_r("<br/>");
		// print_r($this->input->post('uuid_konsumen', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('uuid_barang', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('satuan', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('jumlah', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('uuid_gudang', TRUE));
		// print_r("<br/>");
		// print_r($this->input->post('harga_satuan', TRUE));
		// print_r("<br/>");
		// // die;

		// Get uuid_spop from id
		$sql_data_pembelian = "SELECT * FROM `tbl_pembelian` WHERE `id`='$id'";
		$get_uuid_spop = $this->db->query($sql_data_pembelian)->row()->uuid_spop;
		$get_uuid_persediaan = $this->db->query($sql_data_pembelian)->row()->uuid_persediaan;
		$get_id_persediaan = $this->db->query($sql_data_pembelian)->row()->id_persediaan_barang;

		// print_r($this->db->query($sql_data_pembelian)->row());
		// print_r("<br/>");

		// print_r($this->db->query($sql_data_pembelian)->row()->uuid_persediaan);
		// print_r("<br/>");

		// // die;
		// print_r("<br/>");
		// print_r($get_uuid_spop);
		// print_r("<br/>");
		// // die;


		// $row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);

		// GET KONSUMEN DATA
		$GET_uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);

		$sql_uuid_konsumen = "SELECT * FROM `sys_unit` WHERE `uuid_unit`='$GET_uuid_konsumen'";
		$get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_unit;
		$get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;

		// GET BARANG DATA
		$GET_uuid_barang = $this->input->post('uuid_barang', TRUE);
		$row_barang_persediaan = $this->_get_barang_dari_persediaan($GET_uuid_barang);
		$get_kode_barang = $row_barang_persediaan ? $row_barang_persediaan->kode_barang : '';
		$get_nama_barang = $row_barang_persediaan ? $row_barang_persediaan->nama_barang : '';
		$get_id_persediaan_ref = $row_barang_persediaan ? (int) $row_barang_persediaan->id : 0;
		$get_uuid_persediaan_ref = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_persediaan) : '';
		$get_uuid_barang_simpan = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_barang) : trim((string) $GET_uuid_barang);

		$jumlah_x = preg_replace("/[^0-9]/", "", $this->input->post('jumlah', TRUE));

		$harga_satuan_tanpa_titik = str_replace('.', '', $this->input->post('harga_satuan', TRUE)); // menghilangkan titik		
		$harga_satuan_x = str_replace(',', '.', $harga_satuan_tanpa_titik); // mengganti koma dengan titik

		// print_r("<br/>");
		// print_r($harga_satuan_tanpa_titik);
		// print_r("<br/>");


		// Masukkan data ke database





		$harga_satuan_x = str_replace(",", ".", str_replace(".", "", $this->input->post('harga_satuan', TRUE))); // menghilangkan titik dan mengubah koma menjadi titik agar bisa masuk ke type data decimal di mysql


		$TOTAL_X = $jumlah_x * $harga_satuan_x;

		// GET GUDANG DATA
		$GET_uuid_gudang = $this->input->post('uuid_gudang', TRUE);
		$sql_uuid_gudang = "SELECT * FROM `sys_gudang` WHERE `uuid_gudang`='$GET_uuid_gudang'";
		$get_kode_gudang = $this->db->query($sql_uuid_gudang)->row()->kode_gudang;
		$get_nama_gudang = $this->db->query($sql_uuid_gudang)->row()->nama_gudang;




		// UPDATE DATA BARANG
		$data = array(
			'date_input' => date("Y-m-d H:i:s"),

			'uuid_barang' => $get_uuid_barang_simpan,
			'kode_barang' => $get_kode_barang,
			'uraian' => $get_nama_barang,

			'jumlah' => $jumlah_x,
			'satuan' => $this->input->post('satuan', TRUE),
			'harga_satuan' => $harga_satuan_x,

			'uuid_konsumen' => $this->input->post('uuid_konsumen', TRUE),
			'konsumen' => $get_nama_konsumen,

			'harga_total' => $TOTAL_X,
			'uuid_gudang' => $this->input->post('uuid_gudang', TRUE),
			'nama_gudang' => $get_nama_gudang,
			// 'id_usr' => 1,
		);

		$this->Tbl_pembelian_model->update($id, $data);


		// print_r("<br/>");
		// print_r("<br/>");
		// print_r($data);
		// print_r("<br/>");
		// print_r("<br/>");

		$this->_sync_persediaan_for_pembelian_id((int) $id);

		// print_r("<br/>");
		// print_r("<br/>");
		// print_r($Insert_data_persediaan);
		// print_r("<br/>");
		// print_r("<br/>");
		// die;

		redirect(site_url('Tbl_pembelian/create_add_uraian_update/' . $get_uuid_spop));
	}

	public function create_action_uuid_spop_update($uuid_spop = null)
	{
		// print_r("create_add_uraian");
		// print_r("<br/>");
		// die;

		// print_r($this->input->post('harga_satuan', TRUE));

		// die;

		if ($uuid_spop) {
			// print_r("ada SPOP");
			// die;

			$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);

			// GET KONSUMEN DATA
			$GET_uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);
			// $sql_uuid_konsumen = "SELECT * FROM `sys_konsumen` WHERE `uuid_konsumen`='$GET_uuid_konsumen'";

			$sql_uuid_konsumen = "SELECT * FROM `sys_unit` WHERE `uuid_unit`='$GET_uuid_konsumen'";
			$get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_unit;
			// $get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;

			// print_r($sql_uuid_konsumen);
			// die;

			$get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;


			// GET BARANG DATA
			$GET_uuid_barang = $this->input->post('uuid_barang', TRUE);
			$row_barang_persediaan = $this->_get_barang_dari_persediaan($GET_uuid_barang);
			$get_kode_barang = $row_barang_persediaan ? $row_barang_persediaan->kode_barang : '';
			$get_nama_barang = $row_barang_persediaan ? $row_barang_persediaan->nama_barang : '';
			$get_id_persediaan_ref = $row_barang_persediaan ? (int) $row_barang_persediaan->id : 0;
			$get_uuid_persediaan_ref = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_persediaan) : '';
			$get_uuid_barang_simpan = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_barang) : trim((string) $GET_uuid_barang);
			$get_id_persediaan_ref = $row_barang_persediaan ? (int) $row_barang_persediaan->id : 0;
			$get_uuid_persediaan_ref = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_persediaan) : '';
			$get_id_persediaan_ref = $row_barang_persediaan ? (int) $row_barang_persediaan->id : 0;
			$get_uuid_persediaan_ref = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_persediaan) : '';

			$jumlah_x = preg_replace("/[^0-9]/", "", $this->input->post('jumlah', TRUE));

			$harga_satuan_tanpa_titik = str_replace('.', '', $this->input->post('harga_satuan', TRUE)); // menghilangkan titik
			// print_r("harga_satuan_tanpa_titik: ");
			// print_r($harga_satuan_tanpa_titik);
			// print_r("<br/>");

			$harga_satuan_x = str_replace(',', '.', $harga_satuan_tanpa_titik); // mengganti koma dengan titik
			// Masukkan data ke database

			// print_r("harga_satuan_x: ");
			// print_r($harga_satuan_x);
			// print_r("<br/>");


			$TOTAL_X = $jumlah_x * $harga_satuan_x;


			// print_r("TOTAL_X: ");
			// print_r($TOTAL_X);
			// print_r("<br/>");
			// die;

			// GET GUDANG DATA
			$GET_uuid_gudang = $this->input->post('uuid_gudang', TRUE);
			$sql_uuid_gudang = "SELECT * FROM `sys_gudang` WHERE `uuid_gudang`='$GET_uuid_gudang'";
			$get_kode_gudang = $this->db->query($sql_uuid_gudang)->row()->kode_gudang;
			$get_nama_gudang = $this->db->query($sql_uuid_gudang)->row()->nama_gudang;



			$data = array(
				'date_input' => $row_per_uuid_spop->date_input,

				'tgl_po' => $row_per_uuid_spop->tgl_po,

				// 'nmrsj' => $this->input->post('nmrsj', TRUE),

				'nmrfakturkwitansi' => $row_per_uuid_spop->nmrfakturkwitansi,

				// 'nmrbpb' => $this->input->post('nmrbpb', TRUE),

				'id_persediaan_barang' => $get_id_persediaan_ref,
				'uuid_persediaan' => $get_uuid_persediaan_ref,

				'uuid_spop' => $row_per_uuid_spop->uuid_spop,
				'spop' => $row_per_uuid_spop->spop,

				// 'supplier_kode' => $get_kode_supplier,
				'uuid_supplier' => $row_per_uuid_spop->uuid_supplier,
				'supplier_nama' => $row_per_uuid_spop->supplier_nama,


				'statuslu' => $row_per_uuid_spop->statuslu,
				'kas_bank' => $row_per_uuid_spop->kas_bank,


				'uuid_barang' => $get_uuid_barang_simpan,
				'kode_barang' => $get_kode_barang,
				'uraian' => $get_nama_barang,

				'jumlah' => $jumlah_x,
				'satuan' => $this->input->post('satuan', TRUE),
				'harga_satuan' => $harga_satuan_x,

				'uuid_konsumen' => $this->input->post('uuid_konsumen', TRUE),
				'konsumen' => $get_nama_konsumen,

				'harga_total' => $TOTAL_X,
				'uuid_gudang' => $this->input->post('uuid_gudang', TRUE),
				'nama_gudang' => $get_nama_gudang,
				'id_usr' => 1,
			);
			// print_r($data);
			// die;

			$inserted_id = $this->Tbl_pembelian_model->insert($data); // insert untuk data lanjutan uuid_spop sudah ada
			$this->_sync_persediaan_for_pembelian_id((int) $inserted_id);
			$get_uuid_spop_generating = $uuid_spop;
		} else {

			// print_r("Tidak ada SPOP");
			// print_r("<br/>");
			// print_r($this->input->post('uuid_barang', TRUE));
			// print_r("<br/>");
			// print_r($this->input->post('uuid_supplier', TRUE));
			// print_r("<br/>");
			// // Generate uuid_spop
			// die;

			// DATE PO

			if (date("Y", strtotime($this->input->post('tgl_po', TRUE))) < 2020) {
				// print_r("Tahun kurang dari 2020");
				$date_po = date("Y-m-d H:i:s");
			} else {
				// print_r("Tahun lebih dari 2020");
				$date_po = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_po', TRUE)));
			}

			// GET SUPPLIER DATA
			$get_uuid_supplier = $this->input->post('uuid_supplier', TRUE);
			$sql_uuid_supplier = "SELECT * FROM `sys_supplier` WHERE `uuid_supplier`='$get_uuid_supplier'";
			$get_kode_supplier = $this->db->query($sql_uuid_supplier)->row()->kode_supplier;
			$get_nama_supplier = $this->db->query($sql_uuid_supplier)->row()->nama_supplier;

			// GET KONSUMEN DATA
			$GET_uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);
			// $sql_uuid_konsumen = "SELECT * FROM `sys_konsumen` WHERE `uuid_konsumen`='$GET_uuid_konsumen'";

			$sql_uuid_konsumen = "SELECT * FROM `sys_unit` WHERE `uuid_unit`='$GET_uuid_konsumen'";
			$get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_unit;
			$get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;

			// $get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_konsumen;
			// $get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_konsumen;


			// GET BARANG DATA
			$GET_uuid_barang = $this->input->post('uuid_barang', TRUE);
			$row_barang_persediaan = $this->_get_barang_dari_persediaan($GET_uuid_barang);
			$get_kode_barang = $row_barang_persediaan ? $row_barang_persediaan->kode_barang : '';
			$get_nama_barang = $row_barang_persediaan ? $row_barang_persediaan->nama_barang : '';
			$get_id_persediaan_ref = $row_barang_persediaan ? (int) $row_barang_persediaan->id : 0;
			$get_uuid_persediaan_ref = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_persediaan) : '';
			$get_uuid_barang_simpan = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_barang) : trim((string) $GET_uuid_barang);

			// print_r($GET_uuid_barang);
			// print_r("<br/>");
			$jumlah_x = preg_replace("/[^0-9]/", "", $this->input->post('jumlah', TRUE));

			// $harga_satuan_x = preg_replace("/[^0-9]/", "", $this->input->post('harga_satuan', TRUE));

			$harga_satuan_tanpa_titik = str_replace('.', '', $this->input->post('harga_satuan', TRUE)); // menghilangkan titik
			// print_r("harga_satuan_tanpa_titik: ");
			// print_r($harga_satuan_tanpa_titik);
			// print_r("<br/>");

			$harga_satuan_x = str_replace(',', '.', $harga_satuan_tanpa_titik); // mengganti koma dengan titik
			// Masukkan data ke database

			// print_r("harga_satuan_x: ");
			// print_r($harga_satuan_x);
			// print_r("<br/>");


			$TOTAL_X = $jumlah_x * $harga_satuan_x;


			// print_r("TOTAL_X: ");
			// print_r($TOTAL_X);
			// print_r("<br/>");
			// die;
			// GET GUDANG DATA
			$GET_uuid_gudang = $this->input->post('uuid_gudang', TRUE);
			$sql_uuid_gudang = "SELECT * FROM `sys_gudang` WHERE `uuid_gudang`='$GET_uuid_gudang'";
			$get_kode_gudang = $this->db->query($sql_uuid_gudang)->row()->kode_gudang;
			$get_nama_gudang = $this->db->query($sql_uuid_gudang)->row()->nama_gudang;



			$data = array(
				'date_input' => date("Y-m-d H:i:s"),

				'tgl_po' => $date_po,

				// 'nmrsj' => $this->input->post('nmrsj', TRUE),

				'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),

				// 'nmrbpb' => $this->input->post('nmrbpb', TRUE),

				'spop' => $this->input->post('spop', TRUE),

				// 'supplier_kode' => $get_kode_supplier,
				'uuid_supplier' => $this->input->post('uuid_supplier', TRUE),
				'supplier_nama' => $get_nama_supplier,

				'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),

				'uuid_barang' => $get_uuid_barang_simpan,
				'kode_barang' => $get_kode_barang,
				'uraian' => $get_nama_barang,

				'jumlah' => $this->input->post('jumlah', TRUE),
				'satuan' => $this->input->post('satuan', TRUE),
				'harga_satuan' => $harga_satuan_x,

				'uuid_konsumen' => $this->input->post('uuid_konsumen', TRUE),
				'konsumen' => $get_nama_konsumen,

				'harga_total' => $TOTAL_X,
				'statuslu' => $this->input->post('statuslu', TRUE),
				'kas_bank' => $this->input->post('kas_bank', TRUE),
				'uuid_gudang' => $this->input->post('uuid_gudang', TRUE),
				'nama_gudang' => $get_nama_gudang,
				'id_usr' => 1,
			);


			$inserted_id = $this->Tbl_pembelian_model->insert_spop($data);
			$this->_sync_persediaan_for_pembelian_id((int) $inserted_id);

			$this->db->where('id', $inserted_id);
			$GET_DATA_PEMBELIAN = $this->db->get('tbl_pembelian');
			$get_uuid_spop_generating = $GET_DATA_PEMBELIAN->row()->uuid_spop;
			// print_r("<br/>");
			// print_r($get_uuid_spop_generating);
			// print_r("<br/>");
			// // print_r("Selesai");
			// print_r("Selesai");
		}


		redirect(site_url('tbl_pembelian/create_add_uraian/' . $get_uuid_spop_generating));
	}

	public function create_add_uraian($uuid_spop = null)
	{
		$this->_ensure_filter_bulan_pembelian_session();

		$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		if (!$row_per_uuid_spop) {
			$this->session->set_flashdata('message', 'Data detail pembelian sudah kosong atau tidak ditemukan.');
			redirect(site_url('tbl_pembelian'));
			return;
		}
		$RESULT_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop_ALL_result($uuid_spop);

		// print_r($RESULT_per_uuid_spop);

		// $jumlah_x = preg_replace("/[^0-9]/", "", $this->input->post('jumlah', TRUE));
		// $harga_satuan_x = preg_replace("/[^0-9]/", "", $this->input->post('harga_satuan', TRUE));
		$TOTAL_X = $row_per_uuid_spop->jumlah * $row_per_uuid_spop->harga_satuan;
		// print_r($row_per_uuid_spop->statuslu);
		if ($row_per_uuid_spop->statuslu == "u") {
			$get_statuslu = $row_per_uuid_spop->statuslu;
			$get_kas_bank = "";
		} else {
			$get_statuslu = $row_per_uuid_spop->statuslu;
			$get_kas_bank = $row_per_uuid_spop->kas_bank;
		}
		$data = array(
			'data_ALL_per_SPOP' => $RESULT_per_uuid_spop,
			'button' => 'Simpan',
			'action' => site_url('tbl_pembelian/create_action_uuid_spop/' . $uuid_spop),
			'id' => set_value('id'),
			'tgl_po' => $row_per_uuid_spop->tgl_po,
			// 'nmrsj' => $row_per_uuid_spop->nmrsj,
			'nmrfakturkwitansi' => $row_per_uuid_spop->nmrfakturkwitansi,
			// 'nmrbpb' => $row_per_uuid_spop->nmrbpb,
			'uuid_spop' => $row_per_uuid_spop->uuid_spop,
			'spop' => $row_per_uuid_spop->spop,

			'uuid_supplier' => $row_per_uuid_spop->uuid_supplier,
			'supplier_kode' => $row_per_uuid_spop->supplier_kode,
			'supplier_nama' => $row_per_uuid_spop->supplier_nama,

			// 'uraian' => $row_per_uuid_spop->uraian,
			// 'jumlah' => $row_per_uuid_spop->jumlah,
			// 'satuan' => $row_per_uuid_spop->satuan,
			'uuid_konsumen' => $row_per_uuid_spop->uuid_konsumen,
			'konsumen' => $row_per_uuid_spop->konsumen,
			// 'harga_satuan' => $row_per_uuid_spop->harga_satuan,
			'harga_total' => $TOTAL_X,
			'statuslu' => $get_statuslu,
			'kas_bank' => $get_kas_bank,
			// 'tgl_bayar' => $row_per_uuid_spop->tgl_bayar,
			// 'id_usr' => $row_per_uuid_spop->,
			'action_ubah_detail_spop' => site_url('tbl_pembelian/create_action_detail_uuid_spop_update/' . $uuid_spop),
			'action_ubah_per_id' => site_url('tbl_pembelian/create_action_uuid_spop_update_per_id/'),
			'action_tambah_barang_per_spop' => site_url('tbl_pembelian/create_action_tambah_barang_per_spop/'),
			'can_scan_barcode' => $this->_pembelian_user_can_scan(),
		);

		// print_r($data);
		// die;

		// $this->load->view('anekadharma/tbl_pembelian/tbl_pembelian_form', $data);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_form_spop_ready', $data);
	}

	public function create_action_uuid_spop($uuid_spop = null)
	{
		$this->load->helper('pembelian_persediaan');
		$kode_barang_opsional = trim((string) $this->input->post('kode_barang_opsional', TRUE));
		if ($kode_barang_opsional !== '' && (
			!$this->_pembelian_user_can_scan()
			|| strlen($kode_barang_opsional) > 128
			|| preg_match('/[\x00-\x1F\x7F]/', $kode_barang_opsional)
		)) {
			$this->session->set_flashdata('message', 'Kode barang tidak valid atau Anda tidak memiliki akses untuk mengubah kode barang.');
			redirect(site_url('tbl_pembelian'));
			return;
		}

		$post_tgl_po = trim((string) $this->input->post('tgl_po', TRUE));
		if ($post_tgl_po !== '' && pembelian_parse_tanggal_po($post_tgl_po) !== false) {
			pembelian_sync_filter_bulan_from_tanggal_po($this, $post_tgl_po);
		}

		// print_r("create_action_uuid_spop");
		// print_r("<br/>");
		// die;

		// print_r($this->input->post('harga_satuan', TRUE));

		// die;




		// TABEL PEMBELIAN

		if ($uuid_spop) {
			// print_r("ada SPOP");
			// die;

			$row_per_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);

			// GET KONSUMEN DATA
			$GET_uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);
			// $sql_uuid_konsumen = "SELECT * FROM `sys_konsumen` WHERE `uuid_konsumen`='$GET_uuid_konsumen'";

			$sql_uuid_konsumen = "SELECT * FROM `sys_unit` WHERE `uuid_unit`='$GET_uuid_konsumen'";
			$get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_unit;
			// $get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;

			// print_r($sql_uuid_konsumen);
			// die;

			$get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;


			// GET BARANG DATA
			$GET_uuid_barang = $this->input->post('uuid_barang', TRUE);
			$row_barang_persediaan = $this->_get_barang_dari_persediaan($GET_uuid_barang);
			$kode_barang_post = $this->_pembelian_user_can_scan()
				? trim((string) $this->input->post('kode_barang_scan', TRUE))
				: '';
			$nama_barang_post = trim((string) $this->input->post('nama_barang_scan', TRUE));
			$get_kode_barang = $kode_barang_opsional !== ''
				? $kode_barang_opsional
				: ($kode_barang_post !== ''
					? $kode_barang_post
					: ($row_barang_persediaan ? $row_barang_persediaan->kode_barang : ''));
			$get_nama_barang = $row_barang_persediaan
				? $row_barang_persediaan->nama_barang
				: $nama_barang_post;
			$get_id_persediaan_ref = $row_barang_persediaan ? (int) $row_barang_persediaan->id : 0;
			$get_uuid_persediaan_ref = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_persediaan) : '';
			$get_uuid_barang_simpan = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_barang) : trim((string) $GET_uuid_barang);

			$jumlah_x = preg_replace("/[^0-9]/", "", $this->input->post('jumlah', TRUE));

			$harga_satuan_tanpa_titik = str_replace('.', '', $this->input->post('harga_satuan', TRUE)); // menghilangkan titik
			// print_r("harga_satuan_tanpa_titik: ");
			// print_r($harga_satuan_tanpa_titik);
			// print_r("<br/>");

			$harga_satuan_x = str_replace(',', '.', $harga_satuan_tanpa_titik); // mengganti koma dengan titik
			// Masukkan data ke database

			// print_r("harga_satuan_x: ");
			// print_r($harga_satuan_x);
			// print_r("<br/>");


			$TOTAL_X = $jumlah_x * $harga_satuan_x;


			// print_r("TOTAL_X: ");
			// print_r($TOTAL_X);
			// print_r("<br/>");
			// die;

			// GET GUDANG DATA
			$GET_uuid_gudang = $this->input->post('uuid_gudang', TRUE);
			$sql_uuid_gudang = "SELECT * FROM `sys_gudang` WHERE `uuid_gudang`='$GET_uuid_gudang'";
			$get_kode_gudang = $this->db->query($sql_uuid_gudang)->row()->kode_gudang;
			$get_nama_gudang = $this->db->query($sql_uuid_gudang)->row()->nama_gudang;



			$Get_tanggal_beli = $row_per_uuid_spop->tgl_po;
			$Get_uuid_spop = $row_per_uuid_spop->uuid_spop;
			$Get_spop = $row_per_uuid_spop->spop;
			$Get_Status_LU = $row_per_uuid_spop->statuslu;
			$Get_Kas_BANK = $row_per_uuid_spop->kas_bank;
			$Get_date_po = $row_per_uuid_spop->tgl_po;
			$Get_nominal = $jumlah_x * $harga_satuan_x;


			$data = array(
				'date_input' => $row_per_uuid_spop->date_input,

				'tgl_po' => $row_per_uuid_spop->tgl_po,

				// 'nmrsj' => $this->input->post('nmrsj', TRUE),

				'nmrfakturkwitansi' => $row_per_uuid_spop->nmrfakturkwitansi,

				// 'nmrbpb' => $this->input->post('nmrbpb', TRUE),

				'id_persediaan_barang' => $get_id_persediaan_ref,
				'uuid_persediaan' => $get_uuid_persediaan_ref,

				'uuid_spop' => $row_per_uuid_spop->uuid_spop,
				'spop' => $row_per_uuid_spop->spop,

				// 'supplier_kode' => $get_kode_supplier,
				'uuid_supplier' => $row_per_uuid_spop->uuid_supplier,
				'supplier_nama' => $row_per_uuid_spop->supplier_nama,

				'statuslu' => $row_per_uuid_spop->statuslu,
				'kas_bank' => $row_per_uuid_spop->kas_bank,

				'uuid_barang' => $get_uuid_barang_simpan,
				'kode_barang' => $get_kode_barang,
				'uraian' => $get_nama_barang,

				'jumlah' => $jumlah_x,
				'satuan' => $this->input->post('satuan', TRUE),
				'harga_satuan' => $harga_satuan_x,

				'uuid_konsumen' => $this->input->post('uuid_konsumen', TRUE),
				'konsumen' => $get_nama_konsumen,

				'harga_total' => $TOTAL_X,
				'uuid_gudang' => $this->input->post('uuid_gudang', TRUE),
				'nama_gudang' => $get_nama_gudang,
				'id_usr' => 1,
			);
			// print_r($data);
			// die;

			$GET_ID_PEMBELIAN_AFTER_INSERT = $this->Tbl_pembelian_model->insert($data); // insert untuk data lanjutan uuid_spop sudah ada
			$this->_sync_persediaan_for_pembelian_id((int) $GET_ID_PEMBELIAN_AFTER_INSERT);
			if ($kode_barang_opsional !== '') {
				$inserted_row = $this->Tbl_pembelian_model->get_by_id((int) $GET_ID_PEMBELIAN_AFTER_INSERT);
				if (!$this->_update_kode_barang_by_uuid_persediaan(
					$inserted_row && !empty($inserted_row->uuid_persediaan) ? $inserted_row->uuid_persediaan : '',
					$kode_barang_opsional
				)) {
					$this->session->set_flashdata('message', 'Barang tersimpan, tetapi kode barang belum berhasil disinkronkan ke persediaan, pembelian, dan penjualan.');
				}
			}
			$get_uuid_spop_generating = $uuid_spop;

			// print_r("Ada SPOP");
			// print_r("<br/>");
			// print_r($GET_ID_PEMBELIAN_AFTER_INSERT);
			// print_r("<br/>");
			// print_r($uuid_spop);
			// print_r("<br/>");
			// print_r($get_uuid_spop_generating);
			// print_r("<br/>");
		} else {

			// print_r("Tidak ada SPOP");
			// print_r("<br/>");
			// print_r($this->input->post('uuid_barang', TRUE));
			// print_r("<br/>");
			// print_r($this->input->post('uuid_supplier', TRUE));
			// print_r("<br/>");
			// // Generate uuid_spop
			// die;

			// DATE PO

			if (date("Y", strtotime($this->input->post('tgl_po', TRUE))) < 2020) {
				// print_r("Tahun kurang dari 2020");
				$date_po = date("Y-m-d H:i:s");
			} else {
				// print_r("Tahun lebih dari 2020");
				$date_po = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_po', TRUE)));
			}

			// GET SUPPLIER DATA
			$get_uuid_supplier = $this->input->post('uuid_supplier', TRUE);
			$sql_uuid_supplier = "SELECT * FROM `sys_supplier` WHERE `uuid_supplier`='$get_uuid_supplier'";
			$get_kode_supplier = $this->db->query($sql_uuid_supplier)->row()->kode_supplier;
			$get_nama_supplier = $this->db->query($sql_uuid_supplier)->row()->nama_supplier;

			// GET KONSUMEN DATA
			$GET_uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);
			// $sql_uuid_konsumen = "SELECT * FROM `sys_konsumen` WHERE `uuid_konsumen`='$GET_uuid_konsumen'";

			$sql_uuid_konsumen = "SELECT * FROM `sys_unit` WHERE `uuid_unit`='$GET_uuid_konsumen'";
			$get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_unit;
			$get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;

			// $get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_konsumen;
			// $get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_konsumen;


			// GET BARANG DATA
			$GET_uuid_barang = $this->input->post('uuid_barang', TRUE);
			$row_barang_persediaan = $this->_get_barang_dari_persediaan($GET_uuid_barang);
			$kode_barang_post = $this->_pembelian_user_can_scan()
				? trim((string) $this->input->post('kode_barang_scan', TRUE))
				: '';
			$nama_barang_post = trim((string) $this->input->post('nama_barang_scan', TRUE));
			$get_kode_barang = $kode_barang_opsional !== ''
				? $kode_barang_opsional
				: ($kode_barang_post !== ''
					? $kode_barang_post
					: ($row_barang_persediaan ? $row_barang_persediaan->kode_barang : ''));
			$get_nama_barang = $row_barang_persediaan
				? $row_barang_persediaan->nama_barang
				: $nama_barang_post;
			$get_id_persediaan_ref = $row_barang_persediaan ? (int) $row_barang_persediaan->id : 0;
			$get_uuid_persediaan_ref = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_persediaan) : '';
			$get_uuid_barang_simpan = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_barang) : trim((string) $GET_uuid_barang);

			// print_r($GET_uuid_barang);
			// print_r("<br/>");
			$jumlah_x = preg_replace("/[^0-9]/", "", $this->input->post('jumlah', TRUE));

			// $harga_satuan_x = preg_replace("/[^0-9]/", "", $this->input->post('harga_satuan', TRUE));

			$harga_satuan_tanpa_titik = str_replace('.', '', $this->input->post('harga_satuan', TRUE)); // menghilangkan titik
			// print_r("harga_satuan_tanpa_titik: ");
			// print_r($harga_satuan_tanpa_titik);
			// print_r("<br/>");

			$harga_satuan_x = str_replace(',', '.', $harga_satuan_tanpa_titik); // mengganti koma dengan titik
			// Masukkan data ke database

			// print_r("harga_satuan_x: ");
			// print_r($harga_satuan_x);
			// print_r("<br/>");


			$TOTAL_X = $jumlah_x * $harga_satuan_x;


			// print_r("TOTAL_X: ");
			// print_r($TOTAL_X);
			// print_r("<br/>");
			// die;
			// GET GUDANG DATA
			$GET_uuid_gudang = $this->input->post('uuid_gudang', TRUE);
			$sql_uuid_gudang = "SELECT * FROM `sys_gudang` WHERE `uuid_gudang`='$GET_uuid_gudang'";
			$get_kode_gudang = $this->db->query($sql_uuid_gudang)->row()->kode_gudang;
			$get_nama_gudang = $this->db->query($sql_uuid_gudang)->row()->nama_gudang;


			$data = array(
				'date_input' => date("Y-m-d H:i:s"),

				'id_persediaan_barang' => $get_id_persediaan_ref,
				'uuid_persediaan' => $get_uuid_persediaan_ref,

				'tgl_po' => $date_po,

				// 'nmrsj' => $this->input->post('nmrsj', TRUE),

				'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),

				// 'nmrbpb' => $this->input->post('nmrbpb', TRUE),

				'spop' => $this->input->post('spop', TRUE),

				// 'supplier_kode' => $get_kode_supplier,
				'uuid_supplier' => $this->input->post('uuid_supplier', TRUE),
				'supplier_nama' => $get_nama_supplier,

				'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),

				'uuid_barang' => $get_uuid_barang_simpan,
				'kode_barang' => $get_kode_barang,
				'uraian' => $get_nama_barang,

				'jumlah' => $this->input->post('jumlah', TRUE),
				'satuan' => $this->input->post('satuan', TRUE),
				'harga_satuan' => $harga_satuan_x,

				'uuid_konsumen' => $this->input->post('uuid_konsumen', TRUE),
				'konsumen' => $get_nama_konsumen,

				'harga_total' => $TOTAL_X,
				'statuslu' => $this->input->post('statuslu', TRUE),
				'kas_bank' => $this->input->post('kas_bank', TRUE),
				'uuid_gudang' => $this->input->post('uuid_gudang', TRUE),
				'nama_gudang' => $get_nama_gudang,
				'id_usr' => 1,
			);


			$GET_ID_PEMBELIAN_AFTER_INSERT = $this->Tbl_pembelian_model->insert_spop($data);
			$this->_sync_persediaan_for_pembelian_id((int) $GET_ID_PEMBELIAN_AFTER_INSERT);
			if ($kode_barang_opsional !== '') {
				$inserted_row = $this->Tbl_pembelian_model->get_by_id((int) $GET_ID_PEMBELIAN_AFTER_INSERT);
				if (!$this->_update_kode_barang_by_uuid_persediaan(
					$inserted_row && !empty($inserted_row->uuid_persediaan) ? $inserted_row->uuid_persediaan : '',
					$kode_barang_opsional
				)) {
					$this->session->set_flashdata('message', 'Barang tersimpan, tetapi kode barang belum berhasil disinkronkan ke persediaan, pembelian, dan penjualan.');
				}
			}
			// $GET_ID_PEMBELIAN_AFTER_INSERT = $this->Tbl_pembelian_model->insert($data);

			// print_r("TIDAK Ada SPOP");
			// print_r("<br/>");
			// print_r($GET_ID_PEMBELIAN_AFTER_INSERT);
			// print_r("<br/>");

			// $this->db->where($this->id, $GET_ID_PEMBELIAN_AFTER_INSERT);
			// $get_uuid_spop_generating = $this->db->get($this->table)->row()->uuid_spop;

			$this->db->where('id', $GET_ID_PEMBELIAN_AFTER_INSERT);
			$GET_DATA_PEMBELIAN = $this->db->get('tbl_pembelian');
			$get_uuid_spop_generating = $GET_DATA_PEMBELIAN->row()->uuid_spop;


			// print_r($get_uuid_spop_generating);
			// print_r("<br/>");
			// die;

			// $this->db->where('id', $GET_ID_PEMBELIAN_AFTER_INSERT);
			// $GET_DATA_PEMBELIAN = $this->db->get('tbl_pembelian');
			// $get_uuid_spop_generating = $GET_DATA_PEMBELIAN->row()->uuid_spop;


			// print_r("<br/>");
			// print_r($get_uuid_spop_generating);
			// print_r("<br/>");
			// // print_r("Selesai");
			// print_r("Selesai");

			$Get_tanggal_beli = $date_po;
			$Get_uuid_spop = $get_uuid_spop_generating;
			$Get_spop = $this->input->post('spop', TRUE);
			$Get_Status_LU = $this->input->post('statuslu', TRUE);
			$Get_Kas_BANK = $this->input->post('kas_bank', TRUE);
			$Get_date_po = $date_po;
			$Get_nominal = $this->input->post('jumlah', TRUE) * $harga_satuan_x;
		}

		// die;

		// TABEL KAS KECIL
		// JIKA STATUSLU = L & PILIHAN KAS ==> MAKA OTOMATIS MASUK DATA PENGELUARAN KAS KECIL

		if ($Get_Status_LU == "L" and $Get_Kas_BANK == "kas") {
			// echo "L kas";

			// Cek data spop di kas kecil , apakah sudah ada? , jika belum maka insert data pengeluaran keas kecil dan apabila sudah ada maka update data dan menjumlahkan nominal

			$this->db->where('uuid_spop', $Get_uuid_spop);
			//$this->db->where('password',  $test);
			$Get_data_kas_Kecil = $this->db->get('tbl_kas_kecil');

			if ($Get_data_kas_Kecil->num_rows() > 0) {
				// Ada data spop di kas kecil ==> dapatkan nominal dan jumlahkan kemudian update berdasarkan spop
				// print_r("Nominal Kredit");
				// print_r("<br/>");

				$RowArray_data_kas_Kecil = $Get_data_kas_Kecil->row_array();
				$get_id = $RowArray_data_kas_Kecil['id'];

				// print_r($RowArray_data_kas_Kecil['kredit']);
				// print_r("<br/>");
				// print_r($RowArray_data_kas_Kecil['id']);

				$data = array(
					// 'uuid_kas_kecil' => $this->input->post('uuid_kas_kecil', TRUE),
					'date_input' => date("Y-m-d H:i:s"),
					// 'tanggal' => $date_kas_kecil,
					// 'uuid_spop' => $get_spop,
					// 'uuid_unit' => $this->input->post('unit', TRUE),
					// 'unit' => $row_unit->nama_unit,
					// 'keterangan' => $this->input->post('keterangan', TRUE),
					// 'status_data' => "pengeluaran",

					// 'debet' => preg_replace("/[^0-9]/", "", $this->input->post('debet', TRUE)),

					// 'kredit' => preg_replace("/[^0-9]/", "", $this->input->post('kredit', TRUE)),
					'kredit' => $RowArray_data_kas_Kecil['kredit'] + str_replace(",", ".", str_replace(".", "", $Get_nominal)),


					// 'saldo' => $this->input->post('saldo', TRUE),
					// 'id_usr' => $this->input->post('id_usr', TRUE),
				);
				$this->Tbl_kas_kecil_model->update($get_id, $data);
			} else {
				// Belum ada data spop ==> lanjutkan dengan insert data pengeluaran baru berdasarkan uuid_spop


				// $row_unit = $this->Sys_unit_model->get_by_uuid_unit($this->input->post('unit', TRUE));


				if (date("Y", strtotime($Get_date_po)) < 2020) {
					$date_proses = date("d-m-Y");
				} else {
					$date_proses = date("d-m-Y", strtotime($Get_date_po));
				}

				// print_r($date_kas_kecil);
				// die;

				$data_pengeluaran_kas_kecil = array(
					// 'uuid_kas_kecil' => $this->input->post('uuid_kas_kecil', TRUE),
					'date_input' => date("Y-m-d H:i:s"),
					'tanggal' => $Get_date_po,

					'uuid_spop' => $Get_uuid_spop,
					'uuid_unit' => $GET_uuid_konsumen,
					'unit' => $get_nama_konsumen,

					'keterangan' => "Pembayaran SPOP No " . $Get_spop  . " tgl " . $date_proses,
					'status_data' => "pengeluaran",

					// 'debet' => preg_replace("/[^0-9]/", "", $this->input->post('debet', TRUE)),
					// 'debet' => str_replace(".", "", $this->input->post('debet', TRUE)),
					'kredit' => str_replace(",", ".", str_replace(".", "", $Get_nominal)),


					// 'kredit' => preg_replace("/[^0-9]/", "", $this->input->post('kredit', TRUE)),
					// 'saldo' => $this->input->post('saldo', TRUE),
					// 'id_usr' => $this->input->post('id_usr', TRUE),
				);



				$this->Tbl_kas_kecil_model->insert($data_pengeluaran_kas_kecil);

				// print_r($data_pengeluaran_kas_kecil);
			}
		}

		// die;


		redirect(site_url('tbl_pembelian/create_add_uraian/' . $get_uuid_spop_generating));
	}

	public function simpan_data_spop($uuid_spop = null)
	{

		// 1. UPDATE DATA
		$data = array(
			'proses_input' => 1,
		);

		$this->Tbl_pembelian_model->update_proses_per_spop($uuid_spop, $data);

		// redirect("https://google.com", ['target' => '_blank']);
		redirect(site_url('tbl_pembelian'));

		// die;

		// 2. proses cetak form , di tab baru

		// echo "
		// <script>
		// 	window.open('https://duckduckgo.com/?t=ffab', '_blank');
		// </script>
		// ";

	}


	public function cetak_belanja_per_spop($uuid_spop = null)
	{

		// 2.a. PERSIAPAN LIBRARY
		$this->load->library('PdfGenerator');

		// 2.b. PERSIAPAN DATA
		$data = array(
			'data_belanja' => $this->Tbl_pembelian_model->get_by_spop($uuid_spop, $data),
		);

		// 2.C. MENAMPILKAN FILE DATA
		// $data = array_merge($data);
		$html = $this->load->view('anekadharma/tbl_pembelian/adminlte310_cetak_pembelian.php', $data, true);

		// 2.d. CONVERT TAMPILAN FILE DATA MENJADI FILE PDF
		$this->pdf->loadHtml($html);
		$this->pdf->render();

		$this->pdf->stream("NOTA_PENJUALAN.pdf", array("Attachment" => 0));
	}

	public function update($id)
	{
		$row = $this->Tbl_pembelian_model->get_by_id($id);

		if ($row) {
			$data = array(
				'button' => 'Update',
				'action' => site_url('tbl_pembelian/update_action'),
				'id' => set_value('id', $row->id),
				'tgl_po' => set_value('tgl_po', $row->tgl_po),
				'nmrsj' => set_value('nmrsj', $row->nmrsj),
				'nmrfakturkwitansi' => set_value('nmrfakturkwitansi', $row->nmrfakturkwitansi),
				'nmrbpb' => set_value('nmrbpb', $row->nmrbpb),
				'spop' => set_value('spop', $row->spop),
				'supplier_kode' => set_value('supplier_kode', $row->supplier_kode),
				'supplier_nama' => set_value('supplier_nama', $row->supplier_nama),
				'uraian' => set_value('uraian', $row->uraian),
				'jumlah' => set_value('jumlah', $row->jumlah),
				'satuan' => set_value('satuan', $row->satuan),
				'konsumen' => set_value('konsumen', $row->konsumen),
				'harga_satuan' => set_value('harga_satuan', $row->harga_satuan),
				'harga_total' => set_value('harga_total', $row->harga_total),
				'statuslu' => set_value('statuslu', $row->statuslu),
				'kas_bank' => set_value('kas_bank', $row->kas_bank),
				'tgl_bayar' => set_value('tgl_bayar', $row->tgl_bayar),
				'id_usr' => set_value('id_usr', $row->id_usr),
			);
			$this->load->view('anekadharma/tbl_pembelian/tbl_pembelian_form', $data);
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('tbl_pembelian'));
		}
	}

	public function update_per_spop($uuid_spop)
	{


		$data_per_uuidspop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		// print_r($data_per_uuidspop->spop);
		// die;

		$Tbl_pembelian = $this->Tbl_pembelian_model->get_by_spop($data_per_uuidspop->spop);
		$start = 0;
		$data = array(

			'Tbl_pembelian_data' => $Tbl_pembelian,
			'start' => $start,
		);

		// print_r($data);
		// 		print_r("<br/>");
		// 		print_r("<br/>");
		// die;

		// $this->template->load('anekadharma/adminlte310_anekadharma', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list_per_spop', $data);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list_per_spop', $data);
	}


	public function update_per_id($uuid_pembelian)
	{


		// $data_per_uuidspop = $this->Tbl_pembelian_model->get_by_id($uuid_spop);
		// print_r($data_per_uuidspop->spop);
		// die;

		// print_r($uuid_pembelian);
		// print_r("<br/>");

		$get_id_pembelian = $this->Tbl_pembelian_model->get_by_uuid_pembelian($uuid_pembelian);
		// print_r($get_id_pembelian->id);
		// print_r("<br/>");

		$Tbl_pembelian = $this->Tbl_pembelian_model->get_by_id($get_id_pembelian->id);
		// print_r($Tbl_pembelian);
		// print_r("<br/>");

		$start = 0;
		$data = array(
			'button' => 'Update',
			'action' => site_url('tbl_pembelian/update_action'),
			'Tbl_pembelian_data' => $Tbl_pembelian,
			'start' => $start,
			'id' => $get_id_pembelian->id,
			'tgl_po' => date($Tbl_pembelian->tgl_po),
			'uuid_supplier' => $Tbl_pembelian->uuid_supplier,
			'supplier_nama' => $Tbl_pembelian->supplier_nama,
			'statuslu' => $Tbl_pembelian->statuslu,
			'kas_bank' => $Tbl_pembelian->kas_bank,
			'spop' => $Tbl_pembelian->spop,
			'nmrfakturkwitansi' => $Tbl_pembelian->nmrfakturkwitansi,
			'uuid_gudang' => $Tbl_pembelian->uuid_gudang,
			'nama_gudang' => $Tbl_pembelian->nama_gudang,

			'uraian' => $Tbl_pembelian->uraian,
			'uuid_barang' => $Tbl_pembelian->uuid_barang,
			'kode_barang' => $Tbl_pembelian->kode_barang,

			'jumlah' => $Tbl_pembelian->jumlah,
			'satuan' => $Tbl_pembelian->satuan,
			'harga_satuan' => $Tbl_pembelian->harga_satuan,

		);
		// print_r($data);



		// $this->template->load('anekadharma/adminlte310_anekadharma', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list_per_spop', $data);

		// $this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list_per_spop', $data);

		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_form_per_id', $data);
	}



	public function update_action()
	{

		// print_r($this->input->post('id', TRUE));
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");

		$this->_rules();

		if ($this->form_validation->run() == FALSE) {
			$this->update($this->input->post('id', TRUE));
		} else {

			if (date("Y", strtotime($this->input->post('tgl_po', TRUE))) < 2020) {
				// print_r("Tahun kurang dari 2020");
				$date_po = date("Y-m-d H:i:s");
			} else {
				// print_r("Tahun lebih dari 2020");
				$date_po = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_po', TRUE)));
			}


			// GET SUPPLIER DATA
			$get_uuid_supplier = $this->input->post('uuid_supplier', TRUE);
			$sql_uuid_supplier = "SELECT * FROM `sys_supplier` WHERE `uuid_supplier`='$get_uuid_supplier'";
			$get_kode_supplier = $this->db->query($sql_uuid_supplier)->row()->kode_supplier;
			$get_nama_supplier = $this->db->query($sql_uuid_supplier)->row()->nama_supplier;

			// // GET KONSUMEN DATA
			// $GET_uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);

			// $sql_uuid_konsumen = "SELECT * FROM `sys_unit` WHERE `uuid_unit`='$GET_uuid_konsumen'";
			// $get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_unit;
			// $get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;


			// $this->db->where('uuid_konsumen', $this->input->post('uuid_konsumen', TRUE));
			// //$this->db->where('password',  $test);
			// $sys_konsumen_data = $this->db->get('sys_konsumen');

			// if ($sys_konsumen_data->num_rows() > 0) {
			// 	// Konsumen dari sys_konsumen
			// 	$get_uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);
			// 	$sql_uuid_konsumen = "SELECT * FROM `sys_konsumen` WHERE `uuid_konsumen`='$get_uuid_konsumen'";
			// 	// $get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_konsumen;
			// 	$get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_konsumen;
			// } else {
			// 	// Konsumen dari unit

			// 	// $uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);
			// 	// $data_konsumen = $this->Sys_unit_model->get_by_uuid_unit($uuid_konsumen);
			// 	// $data_nama_konsumen = $data_konsumen->nama_unit;


			// 	$get_uuid_konsumen = $this->input->post('uuid_konsumen', TRUE);
			// 	$sql_uuid_konsumen = "SELECT * FROM `sys_unit` WHERE `uuid_unit`='$get_uuid_konsumen'";
			// 	// $get_kode_konsumen = $this->db->query($sql_uuid_konsumen)->row()->kode_konsumen;
			// 	$get_nama_konsumen = $this->db->query($sql_uuid_konsumen)->row()->nama_unit;
			// }

			// print_r($get_nama_konsumen);
			// die;










			// GET BARANG DATA
			$GET_uuid_barang = $this->input->post('uuid_barang', TRUE);
			$row_barang_persediaan = $this->_get_barang_dari_persediaan($GET_uuid_barang);
			$get_kode_barang = $row_barang_persediaan ? $row_barang_persediaan->kode_barang : '';
			$get_nama_barang = $row_barang_persediaan ? $row_barang_persediaan->nama_barang : '';
			$get_id_persediaan_ref = $row_barang_persediaan ? (int) $row_barang_persediaan->id : 0;
			$get_uuid_persediaan_ref = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_persediaan) : '';
			$get_uuid_barang_simpan = $row_barang_persediaan ? trim((string) $row_barang_persediaan->uuid_barang) : trim((string) $GET_uuid_barang);

			// print_r($GET_uuid_barang);
			// print_r("<br/>");
			$jumlah_x = preg_replace("/[^0-9]/", "", $this->input->post('jumlah', TRUE));

			// $harga_satuan_x = preg_replace("/[^0-9]/", "", $this->input->post('harga_satuan', TRUE));
			// $TOTAL_X = $jumlah_x * $harga_satuan_x;

			$harga_satuan_tanpa_titik = str_replace('.', '', $this->input->post('harga_satuan', TRUE)); // menghilangkan titik
			// print_r("harga_satuan_tanpa_titik: ");
			// print_r($harga_satuan_tanpa_titik);
			// print_r("<br/>");

			$harga_satuan_x = str_replace(',', '.', $harga_satuan_tanpa_titik); // mengganti koma dengan titik
			// Masukkan data ke database

			// print_r("harga_satuan_x: ");
			// print_r($harga_satuan_x);
			// print_r("<br/>");


			$TOTAL_X = $jumlah_x * $harga_satuan_x;


			// print_r("TOTAL_X: ");
			// print_r($TOTAL_X);
			// print_r("<br/>");



			// GET GUDANG DATA
			$GET_uuid_gudang = $this->input->post('uuid_gudang', TRUE);
			$sql_uuid_gudang = "SELECT * FROM `sys_gudang` WHERE `uuid_gudang`='$GET_uuid_gudang'";
			$get_kode_gudang = $this->db->query($sql_uuid_gudang)->row()->kode_gudang;
			$get_nama_gudang = $this->db->query($sql_uuid_gudang)->row()->nama_gudang;




			// $data = array(
			// 	'tgl_po' => $this->input->post('tgl_po', TRUE),
			// 	'nmrsj' => $this->input->post('nmrsj', TRUE),
			// 	'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),
			// 	'nmrbpb' => $this->input->post('nmrbpb', TRUE),
			// 	'spop' => $this->input->post('spop', TRUE),
			// 	'supplier_kode' => $this->input->post('supplier_kode', TRUE),
			// 	'supplier_nama' => $this->input->post('supplier_nama', TRUE),
			// 	'uraian' => $this->input->post('uraian', TRUE),
			// 	'jumlah' => $this->input->post('jumlah', TRUE),
			// 	'satuan' => $this->input->post('satuan', TRUE),
			// 	'konsumen' => $this->input->post('konsumen', TRUE),
			// 	'harga_satuan' => $this->input->post('harga_satuan', TRUE),
			// 	'harga_total' => $this->input->post('harga_total', TRUE),
			// 	'statuslu' => $this->input->post('statuslu', TRUE),
			// 	'kas_bank' => $this->input->post('kas_bank', TRUE),
			// 	'tgl_bayar' => $this->input->post('tgl_bayar', TRUE),
			// 	'id_usr' => $this->input->post('id_usr', TRUE),
			// );



			$data = array(
				// 'date_input' => date("Y-m-d H:i:s"),

				'tgl_po' => $date_po,

				// 'nmrsj' => $this->input->post('nmrsj', TRUE),

				'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),

				// 'nmrbpb' => $this->input->post('nmrbpb', TRUE),

				'spop' => $this->input->post('spop', TRUE),

				// 'supplier_kode' => $get_kode_supplier,
				'uuid_supplier' => $this->input->post('uuid_supplier', TRUE),
				'supplier_nama' => $get_nama_supplier,

				'nmrfakturkwitansi' => $this->input->post('nmrfakturkwitansi', TRUE),

				'uuid_barang' => $get_uuid_barang_simpan,
				'kode_barang' => $get_kode_barang,
				'uraian' => $get_nama_barang,

				'jumlah' => $this->input->post('jumlah', TRUE),
				'satuan' => $this->input->post('satuan', TRUE),
				'harga_satuan' => $harga_satuan_x,

				'uuid_konsumen' => $this->input->post('uuid_konsumen', TRUE),
				// 'konsumen' => $get_nama_konsumen,

				'harga_total' => $TOTAL_X,
				'statuslu' => $this->input->post('statuslu', TRUE),
				'kas_bank' => $this->input->post('kas_bank', TRUE),
				'uuid_gudang' => $this->input->post('uuid_gudang', TRUE),
				'nama_gudang' => $get_nama_gudang,
				// 'id_usr' => 1,
			);



			// print_r($data);
			// die;
			
			$id_pembelian = (int) $this->input->post('id', TRUE);
			$this->Tbl_pembelian_model->update($id_pembelian, $data);
			$this->_sync_persediaan_for_pembelian_id($id_pembelian);
			
			$this->session->set_flashdata('message', 'Update Record Success');
			redirect(site_url('tbl_pembelian'));
		}
	}


	public function update_status_per_spop($uuid_spop = null)
	{

		$data_per_uuidspop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);

		// $Tbl_pembelian = $this->Tbl_pembelian_model->get_by_spop($spop);
		$Tbl_pembelian = $this->Tbl_pembelian_model->get_by_spop($data_per_uuidspop->spop);

		// SELECT `status_spop` FROM `tbl_pembelian` WHERE `uuid_spop`="53d056417ed111ef95300021ccc9061e";



		$start = 0;
		$data = array(
			'Tbl_pembelian_data' => $Tbl_pembelian,
			'spop' => $data_per_uuidspop->spop,
			'action' => site_url('tbl_pembelian/update_status_per_spop_action/' . $uuid_spop),
			'button' => 'Simpan',
			'start' => $start,
		);
		// print_r($data);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list_per_spop_status', $data);
	}



	public function update_status_per_spop_action($uuid_spop)
	{

		$data_status = $this->Sys_status_transaksi_model->get_by_uuid_status_transaksi($this->input->post('uuid_status_transaksi', TRUE));

		// print_r($data_status->status);

		// print_r("update_status_per_spop_action");
		// print_r("<br/>");
		// print_r($uuid_spop);
		// print_r("<br/>");
		// print_r($this->input->post('uuid_status_transaksi', TRUE));
		// print_r("<br/>");
		// die;

		// $this->_rules();

		// if ($this->form_validation->run() == FALSE) {
		// 	$this->update($this->input->post('id', TRUE));
		// } else {
		$data = array(
			'status_spop' => $data_status->status,
		);

		$this->Tbl_pembelian_model->update_status_per_spop($uuid_spop, $data);
		$this->session->set_flashdata('message', 'Update Record Success');
		redirect(site_url('tbl_pembelian'));
		// }
	}



	public function delete_per_spop($uuid_spop)
	{

		// print_r("delete_per_spop");
		// print_r("<br/>");
		// $row = $this->Tbl_pembelian_model->get_by_id($uuid_spop);
		$data_per_uuidspop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		// print_r($data_per_uuidspop);
		// print_r("<br/>");

		if ($data_per_uuidspop) {
			$rows = $this->Tbl_pembelian_model->get_by_uuid_spop_ALL_result($uuid_spop);
			foreach ($rows as $r) {
				$this->_delete_linked_persediaan_by_pembelian_row($r);
			}
			// print_r("Ada data");
			$this->Tbl_pembelian_model->delete_by_uuid_spop($uuid_spop);
			// die;
			$this->session->set_flashdata('message', 'Delete Record Success');
			redirect(site_url('tbl_pembelian'));
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('tbl_pembelian'));
		}
	}

	public function delete($id)
	{
		$row = $this->Tbl_pembelian_model->get_by_id($id);

		if ($row) {
			$this->_delete_linked_persediaan_by_pembelian_row($row);
			$this->Tbl_pembelian_model->delete($id);
			$this->session->set_flashdata('message', 'Delete Record Success');
			redirect(site_url('tbl_pembelian'));
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('tbl_pembelian'));
		}
	}

	public function delete_by_uuid_pembelian_from_per_spop_update($uuid_pembelian = null, $get_uuid_spop = null)
	{


		$get_id_pembelian = $this->Tbl_pembelian_model->get_by_uuid_pembelian($uuid_pembelian);


		$row = $this->Tbl_pembelian_model->get_by_id($get_id_pembelian->id);

		if ($row) {
			$this->_delete_linked_persediaan_by_pembelian_row($row);

			// Hapus record di tabel pembelian
			$this->Tbl_pembelian_model->delete($get_id_pembelian->id);

			$this->session->set_flashdata('message', 'Delete Record Success');
			redirect(site_url('tbl_pembelian/create_add_uraian_update/' . $get_uuid_spop));
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('tbl_pembelian'));
		}
	}

	public function delete_by_uuid_spop($uuid_spop)
	{


		// $get_data_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);

		$row = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);

		if ($row) {
			$rows = $this->Tbl_pembelian_model->get_by_uuid_spop_ALL_result($uuid_spop);
			foreach ($rows as $r) {
				$this->_delete_linked_persediaan_by_pembelian_row($r);
			}
			$this->Tbl_pembelian_model->delete_by_uuid_spop($uuid_spop);
			$this->session->set_flashdata('message', 'Delete Record Success');
			redirect(site_url('tbl_pembelian'));
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('tbl_pembelian'));
		}
	}
	public function delete_by_uuid_pembelian($uuid_pembelian)
	{


		$get_id_pembelian = $this->Tbl_pembelian_model->get_by_uuid_pembelian($uuid_pembelian);

		$row = $this->Tbl_pembelian_model->get_by_id($get_id_pembelian->id);

		if ($row) {
			$this->_delete_linked_persediaan_by_pembelian_row($row);
			$this->Tbl_pembelian_model->delete($get_id_pembelian->id);
			$this->session->set_flashdata('message', 'Delete Record Success');
			redirect(site_url('tbl_pembelian'));
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('tbl_pembelian'));
		}
	}

	public function _rules()
	{
		// $this->form_validation->set_rules('tgl_po', 'tgl po', 'trim|required');
		// // $this->form_validation->set_rules('nmrsj', 'nmrsj', 'trim|required');
		// $this->form_validation->set_rules('nmrfakturkwitansi', 'nmrfakturkwitansi', 'trim|required');
		// $this->form_validation->set_rules('nmrbpb', 'nmrbpb', 'trim|required');
		$this->form_validation->set_rules('spop', 'spop', 'trim|required');
		$this->form_validation->set_rules('uuid_supplier', 'supplier', 'trim|required');
		// $this->form_validation->set_rules('supplier_nama', 'supplier nama', 'trim|required');
		// $this->form_validation->set_rules('uraian', 'uraian', 'trim|required');
		// $this->form_validation->set_rules('jumlah', 'jumlah', 'trim|required');
		// $this->form_validation->set_rules('satuan', 'satuan', 'trim|required');
		// // $this->form_validation->set_rules('konsumen', 'konsumen', 'trim|required');
		// $this->form_validation->set_rules('harga_satuan', 'harga satuan', 'trim|required|numeric');
		// // $this->form_validation->set_rules('harga_total', 'harga total', 'trim|required|numeric');
		// $this->form_validation->set_rules('statuslu', 'statuslu', 'trim|required');
		// // $this->form_validation->set_rules('kas_bank', 'kas bank', 'trim|required');
		// // $this->form_validation->set_rules('tgl_bayar', 'tgl bayar', 'trim|required');
		// // $this->form_validation->set_rules('id_usr', 'id usr', 'trim|required');

		$this->form_validation->set_rules('id', 'id', 'trim');
		$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
	}

	public function excel()
	{
		$this->load->helper('exportexcel');

		$source = $this->input->get('source', TRUE);
		if ($source !== 'tbl_pembelian') {
			show_error('Export tidak valid untuk modul pembelian.', 403);
			return;
		}

		$from_datatable = ($this->input->get('from_datatable', TRUE) === '1');
		$Tbl_pembelian_rows = array();
		$ids_param = $this->input->get('ids', TRUE);

		if ($ids_param !== null && $ids_param !== '') {
			$ids = array_values(array_filter(array_map('intval', explode(',', $ids_param))));
			if (!empty($ids)) {
				$Tbl_pembelian_rows = $this->_get_pembelian_rows_for_excel_by_ids($ids, $from_datatable);
			}
		}

		if ($from_datatable) {
			if (empty($Tbl_pembelian_rows)) {
				show_error('Tidak ada data pembelian untuk diekspor sesuai tampilan DataTable.', 400);
				return;
			}
		} else {
			if (empty($Tbl_pembelian_rows)) {
				$session_ids = $this->session->userdata('filter_tbl_pembelian_ids');
				if (is_array($session_ids) && count($session_ids) > 0) {
					$Tbl_pembelian_rows = $this->_get_pembelian_rows_for_excel_by_ids($session_ids);
				}
			}

			$Get_date_awal = $this->session->userdata('filter_tbl_pembelian_date_awal');
			$Get_date_akhir = $this->session->userdata('filter_tbl_pembelian_date_akhir');

			if (empty($Tbl_pembelian_rows)) {
				if (empty($Get_date_awal) || empty($Get_date_akhir)) {
					$Get_date_awal = date('Y-m-1 00:00:00');
					$Get_date_akhir = date('Y-m-t 23:59:59');
				}
				$Tbl_pembelian_rows = $this->_get_pembelian_rows_for_excel($Get_date_awal, $Get_date_akhir);
			}
		}

		$namaFile = 'Data_pembelian_' . date('Y-m-d_H-i-s') . '.xlsx';
		$tablehead = 0;
		$tablebody = 1;
		$nourut = 1;

		excel_prepare_download($namaFile);
		xlsBOF();

		$kolomhead = 0;
		xlsWriteLabel($tablehead, $kolomhead++, "No");
		xlsWriteLabel($tablehead, $kolomhead++, "Tgl Po");
		xlsWriteLabel($tablehead, $kolomhead++, "Nmrsj");
		xlsWriteLabel($tablehead, $kolomhead++, "Nmrfakturkwitansi");
		xlsWriteLabel($tablehead, $kolomhead++, "Nmrbpb");
		xlsWriteLabel($tablehead, $kolomhead++, "Spop");
		xlsWriteLabel($tablehead, $kolomhead++, "Supplier Kode");
		xlsWriteLabel($tablehead, $kolomhead++, "Supplier Nama");
		xlsWriteLabel($tablehead, $kolomhead++, "Uraian");
		xlsWriteLabel($tablehead, $kolomhead++, "Jumlah");
		xlsWriteLabel($tablehead, $kolomhead++, "Satuan");
		xlsWriteLabel($tablehead, $kolomhead++, "Konsumen");
		xlsWriteLabel($tablehead, $kolomhead++, "Harga Satuan");
		xlsWriteLabel($tablehead, $kolomhead++, "Harga Total");
		xlsWriteLabel($tablehead, $kolomhead++, "Statuslu");
		xlsWriteLabel($tablehead, $kolomhead++, "Kas Bank");
		xlsWriteLabel($tablehead, $kolomhead++, "Tgl Bayar");

		foreach ($Tbl_pembelian_rows as $data) {
			$kolombody = 0;

			//ubah xlsWriteLabel menjadi xlsWriteNumber untuk kolom numeric
			xlsWriteNumber($tablebody, $kolombody++, $nourut);
			xlsWriteLabel($tablebody, $kolombody++, $data->tgl_po);
			xlsWriteLabel($tablebody, $kolombody++, $data->nmrsj);
			xlsWriteLabel($tablebody, $kolombody++, $data->nmrfakturkwitansi);
			xlsWriteNumber($tablebody, $kolombody++, $data->nmrbpb);
			xlsWriteNumber($tablebody, $kolombody++, $data->spop);
			xlsWriteNumber($tablebody, $kolombody++, $data->supplier_kode);
			xlsWriteLabel($tablebody, $kolombody++, $data->supplier_nama);
			xlsWriteLabel($tablebody, $kolombody++, $data->uraian);
			xlsWriteNumber($tablebody, $kolombody++, $data->jumlah);
			xlsWriteLabel($tablebody, $kolombody++, $data->satuan);
			xlsWriteLabel($tablebody, $kolombody++, $data->konsumen);
			xlsWriteNumber($tablebody, $kolombody++, $data->harga_satuan);
			xlsWriteNumber($tablebody, $kolombody++, $data->harga_total);
			xlsWriteLabel($tablebody, $kolombody++, $data->statuslu);
			xlsWriteLabel($tablebody, $kolombody++, $data->kas_bank);
			xlsWriteLabel($tablebody, $kolombody++, $data->tgl_bayar);

			$tablebody++;
			$nourut++;
		}

		xlsEOF();
		exit();
	}

	public function excel_setting_kode_akun()
	{
		$this->load->helper('exportexcel');

		$rows = array();
		$ids_param = $this->input->get('ids', TRUE);
		if (!empty($ids_param)) {
			$ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $ids_param)))));
			if (!empty($ids)) {
				$rows = $this->Tbl_pembelian_model->get_for_setting_kode_akun_by_ids($ids);
			}
		}

		if (empty($rows)) {
			$session_ids = $this->session->userdata('filter_setting_kode_akun_ids');
			if (is_array($session_ids) && count($session_ids) > 0) {
				$rows = $this->Tbl_pembelian_model->get_for_setting_kode_akun_by_ids($session_ids);
			}
		}

		if (empty($rows)) {
			$Get_date_awal = $this->session->userdata('filter_setting_kode_akun_date_awal');
			$Get_date_akhir = $this->session->userdata('filter_setting_kode_akun_date_akhir');
			if (empty($Get_date_awal) || empty($Get_date_akhir)) {
				$Get_date_awal = date('Y-m-1 00:00:00');
				$Get_date_akhir = date('Y-m-t 23:59:59');
			}
			$rows = $this->Tbl_pembelian_model->get_for_setting_kode_akun_by_tgl_range($Get_date_awal, $Get_date_akhir);
		}

		$export_rows = $this->_build_setting_kode_akun_excel_rows($rows);
		$date_awal_display = trim((string) $this->input->get('date_awal_display', TRUE));
		$date_akhir_display = trim((string) $this->input->get('date_akhir_display', TRUE));
		$filter_text = trim((string) $this->input->get('filter_text', TRUE));
		if ($date_awal_display === '') {
			$date_awal_display = trim((string) $this->session->userdata('filter_setting_kode_akun_date_awal'));
		}
		if ($date_akhir_display === '') {
			$date_akhir_display = trim((string) $this->session->userdata('filter_setting_kode_akun_date_akhir'));
		}
		if ($filter_text === '') {
			$filter_text = '-';
		}

		$namaFile = 'kode_akun_pembelian_' . date('Y-m-d_H-i-s') . '.xlsx';
		$tablehead = 3;
		$tablebody = 4;

		excel_prepare_download($namaFile);
		xlsBOF();
		xlsWriteLabel(0, 0, 'Laporan Setting Kode Akun Pembelian');
		xlsWriteLabel(1, 0, 'Periode Tanggal Awal');
		xlsWriteLabel(1, 1, $date_awal_display);
		xlsWriteLabel(1, 2, 'sampai Tanggal Akhir');
		xlsWriteLabel(1, 3, $date_akhir_display);
		xlsWriteLabel(2, 0, 'Filter Data');
		xlsWriteLabel(2, 1, $filter_text);

		$kolomhead = 0;
		xlsWriteLabel($tablehead, $kolomhead++, 'No');
		xlsWriteLabel($tablehead, $kolomhead++, 'Kode Akun');
		xlsWriteLabel($tablehead, $kolomhead++, 'Spop');
		xlsWriteLabel($tablehead, $kolomhead++, 'Tgl PO');
		xlsWriteLabel($tablehead, $kolomhead++, 'No. faktur/ kwitansi');
		xlsWriteLabel($tablehead, $kolomhead++, 'Supplier');
		xlsWriteLabel($tablehead, $kolomhead++, 'Kode Barang');
		xlsWriteLabel($tablehead, $kolomhead++, 'Nama Barang');
		xlsWriteLabel($tablehead, $kolomhead++, 'Jumlah');
		xlsWriteLabel($tablehead, $kolomhead++, 'Satuan');
		xlsWriteLabel($tablehead, $kolomhead++, 'Konsumen');
		xlsWriteLabel($tablehead, $kolomhead++, 'Harga Satuan');
		xlsWriteLabel($tablehead, $kolomhead++, 'Harga Total');
		xlsWriteLabel($tablehead, $kolomhead++, 'Statuslu');
		xlsWriteLabel($tablehead, $kolomhead++, 'Kas / Bank');
		xlsWriteLabel($tablehead, $kolomhead++, 'Tgl Bayar');

		foreach ($export_rows as $row) {
			$kolombody = 0;
			if ($row['is_number']) {
				xlsWriteNumber($tablebody, $kolombody++, $row['no']);
			} else {
				xlsWriteLabel($tablebody, $kolombody++, $row['no']);
			}
			xlsWriteLabel($tablebody, $kolombody++, $row['kode_akun']);
			xlsWriteLabel($tablebody, $kolombody++, $row['spop'] !== '' && $row['spop'] !== null ? (string) $row['spop'] : '');
			xlsWriteLabel($tablebody, $kolombody++, $row['tgl_po']);
			xlsWriteLabel($tablebody, $kolombody++, $row['nmrfakturkwitansi']);
			xlsWriteLabel($tablebody, $kolombody++, $row['supplier_nama']);
			xlsWriteLabel($tablebody, $kolombody++, $row['kode_barang']);
			xlsWriteLabel($tablebody, $kolombody++, $row['uraian']);
			if ($row['jumlah'] !== '') {
				xlsWriteNumber($tablebody, $kolombody++, $row['jumlah']);
			} else {
				xlsWriteLabel($tablebody, $kolombody++, '');
			}
			xlsWriteLabel($tablebody, $kolombody++, $row['satuan']);
			xlsWriteLabel($tablebody, $kolombody++, $row['konsumen']);
			if ($row['harga_satuan'] !== '') {
				xlsWriteRupiah($tablebody, $kolombody++, $row['harga_satuan']);
			} else {
				xlsWriteLabel($tablebody, $kolombody++, '');
			}
			if ($row['harga_total'] !== '') {
				xlsWriteRupiah($tablebody, $kolombody++, $row['harga_total']);
			} else {
				xlsWriteLabel($tablebody, $kolombody++, '');
			}
			xlsWriteLabel($tablebody, $kolombody++, $row['statuslu']);
			xlsWriteLabel($tablebody, $kolombody++, $row['kas_bank']);
			xlsWriteLabel($tablebody, $kolombody++, $row['tgl_bayar']);
			$tablebody++;
		}

		xlsEOF();
		exit();
	}

	private function _build_setting_kode_akun_excel_rows($Tbl_pembelian_data)
	{
		$export_rows = array();
		$compare_spop = 0;
		$compare_uuid_spop = 0;
		$Total_per_SPOP = 0;
		$TOTAL_LUNAS = 0;
		$TOTAL_HUTANG = 0;
		$start = 0;
		$last_row = null;

		foreach ($Tbl_pembelian_data as $list_data) {
			if (($compare_uuid_spop <> $list_data->uuid_spop) && ($start >= 1)) {
				$export_rows[] = $this->_setting_kode_akun_excel_total_row(++$start, $compare_spop, $Total_per_SPOP);
				$Total_per_SPOP = 0;
			}

			$total_per_uraian = $list_data->jumlah * $list_data->harga_satuan;
			$Total_per_SPOP = $Total_per_SPOP + $total_per_uraian;
			if ($list_data->statuslu == 'U') {
				$TOTAL_HUTANG = $TOTAL_HUTANG + $total_per_uraian;
			} else {
				$TOTAL_LUNAS = $TOTAL_LUNAS + $total_per_uraian;
			}

			$kas_bank = '';
			if ($list_data->statuslu == 'Lunas' || $list_data->statuslu == 'L') {
				$kas_bank = $list_data->kas_bank;
			}

			$kode_akun_label = $list_data->kode_akun ? $list_data->kode_akun : '';

			$export_rows[] = array(
				'is_number' => true,
				'no' => ++$start,
				'kode_akun' => $kode_akun_label,
				'spop' => (string) $list_data->spop,
				'tgl_po' => date('d M Y', strtotime($list_data->tgl_po)),
				'nmrfakturkwitansi' => $list_data->nmrfakturkwitansi,
				'supplier_nama' => $list_data->supplier_nama,
				'kode_barang' => $list_data->kode_barang,
				'uraian' => $list_data->uraian,
				'jumlah' => $list_data->jumlah,
				'satuan' => $list_data->satuan,
				'konsumen' => $list_data->konsumen,
				'harga_satuan' => $list_data->harga_satuan,
				'harga_total' => $total_per_uraian,
				'statuslu' => $list_data->statuslu,
				'kas_bank' => $kas_bank,
				'tgl_bayar' => $list_data->tgl_bayar,
				'is_total_spop' => false,
			);

			$compare_spop = $list_data->spop;
			$compare_uuid_spop = $list_data->uuid_spop;
			$last_row = $list_data;
		}

		if ($last_row) {
			$export_rows[] = $this->_setting_kode_akun_excel_total_row(++$start, $last_row->spop, $Total_per_SPOP);
		}

		if (!empty($export_rows)) {
			$export_rows[] = array(
				'is_number' => false,
				'no' => '',
				'kode_akun' => '',
				'spop' => '',
				'tgl_po' => '',
				'nmrfakturkwitansi' => '',
				'supplier_nama' => '',
				'kode_barang' => '',
				'uraian' => '',
				'jumlah' => '',
				'satuan' => '',
				'konsumen' => '',
				'harga_satuan' => 'TOTAL LUNAS',
				'harga_total' => $TOTAL_LUNAS,
				'statuslu' => '',
				'kas_bank' => '',
				'tgl_bayar' => '',
				'is_total_spop' => false,
			);
			$export_rows[] = array(
				'is_number' => false,
				'no' => '',
				'kode_akun' => '',
				'spop' => '',
				'tgl_po' => '',
				'nmrfakturkwitansi' => '',
				'supplier_nama' => '',
				'kode_barang' => '',
				'uraian' => '',
				'jumlah' => '',
				'satuan' => '',
				'konsumen' => '',
				'harga_satuan' => 'TOTAL HUTANG',
				'harga_total' => $TOTAL_HUTANG,
				'statuslu' => '',
				'kas_bank' => '',
				'tgl_bayar' => '',
				'is_total_spop' => false,
			);
		}

		return $export_rows;
	}

	private function _setting_kode_akun_excel_total_row($no, $spop, $total_per_spop)
	{
		return array(
			'is_number' => true,
			'no' => $no,
			'kode_akun' => '',
			'spop' => (string) $spop,
			'tgl_po' => '',
			'nmrfakturkwitansi' => '',
			'supplier_nama' => '',
			'kode_barang' => '',
			'uraian' => '',
			'jumlah' => '',
			'satuan' => '',
			'konsumen' => '',
			'harga_satuan' => '',
			'harga_total' => $total_per_spop,
			'statuslu' => '',
			'kas_bank' => '',
			'tgl_bayar' => '',
			'is_total_spop' => true,
		);
	}

	public function unit()
	{
		$data = $this->_get_stock_persediaan_view_data();
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/stock/adminlte310_stock_barang', $data);
	}

	public function pecah_satuan_proses($uuid_persediaan = null)
	{

		$sql_stock = "SELECT persediaan.id as id_persediaan, 
						persediaan.uuid_persediaan as uuid_persediaan,
						persediaan.uuid_barang as uuid_barang,
						persediaan.kode_barang as kode_barang_persediaan,
						persediaan.namabarang as nama_barang_persediaan,
						persediaan.total_10 as jumlah_sediaan, 
						persediaan.hpp as harga_satuan_persediaan,
						persediaan.tanggal_beli as tanggal_beli_persediaan, 
						persediaan.satuan as satuan, 
						persediaan.spop as spop, 
						persediaan.penjualan as penjualan, 
						persediaan.pecah_satuan as pecah_satuan, 
						persediaan.bahan_produksi as bahan_produksi, 
						-- persediaan.satuan as satuan, 

								-- 	tbl_pembelian.uuid_pembelian as uuid_pembelian,
								-- 	tbl_pembelian.uraian as barang_beli, 
								-- 	tbl_pembelian.jumlah as jumlah_belanja, 
								-- 	tbl_pembelian.harga_satuan as harga_satuan_beli, 
								-- 	tbl_pembelian.tgl_po as tgl_po, 
								-- 	tbl_pembelian.uuid_gudang as uuid_gudang, 
								-- 	tbl_pembelian.nama_gudang as nama_gudang,
								-- 	tbl_pembelian.satuan as satuan,
								-- tbl_penjualan.nama_barang as barang_jual, 
								-- tbl_penjualan.jumlah as jumlah_terjual

						persediaan.nilai_persediaan as nilai_persediaan
		
						FROM persediaan  
						-- left join tbl_pembelian ON persediaan.uuid_barang = tbl_pembelian.uuid_barang 
						-- left join tbl_penjualan ON persediaan.uuid_barang = tbl_penjualan.uuid_barang  
						-- WHERE (persediaan.uuid_barang, persediaan.tanggal) IN (SELECT persediaan.uuid_barang, Max(persediaan.tanggal) FROM persediaan GROUP BY persediaan.uuid_barang)  
						where persediaan.uuid_persediaan='$uuid_persediaan'
						ORDER BY persediaan.uuid_barang ASC";


		// print_r($this->db->query($sql_stock)->result());
		$Data_Barang = $this->db->query($sql_stock)->row();

		if (!$Data_Barang) {
			$this->session->set_flashdata('pesan_pecah_satuan', 'Data persediaan tidak ditemukan.');
			redirect(site_url('tbl_pembelian/pecah_satuan'));
		}

		$jumlah_sediaan_cek = (float) preg_replace('/[^0-9.-]/', '', (string) $Data_Barang->jumlah_sediaan);
		$keluar_stok = (float) preg_replace('/[^0-9.-]/', '', (string) $Data_Barang->penjualan)
			+ (float) preg_replace('/[^0-9.-]/', '', (string) $Data_Barang->pecah_satuan)
			+ (float) preg_replace('/[^0-9.-]/', '', (string) $Data_Barang->bahan_produksi);
		$sisa_stok_cek = max(0, $jumlah_sediaan_cek - $keluar_stok);
		$nilai_persediaan_cek = (float) preg_replace('/[^0-9.-]/', '', (string) $Data_Barang->nilai_persediaan);

		if ($jumlah_sediaan_cek <= 0 || $sisa_stok_cek <= 0 || $nilai_persediaan_cek <= 0) {
			$this->session->set_flashdata('pesan_pecah_satuan', 'Barang tidak dapat dipilih karena tidak ada persediaan (jumlah/nilai persediaan = 0).');
			redirect(site_url('tbl_pembelian/pecah_satuan'));
		}

		// print_r($Data_Barang);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r($Data_Barang->id_persediaan);
		// print_r("<br/>");
		// print_r("<br/>");
		// die;

		$Get_id_persediaan_barang = $Data_Barang->id_persediaan;

		// jumlah beli berdasarkan $Data_Barang->id_persediaan
		$sql_pembelian_barang = "SELECT `uuid_persediaan`,`id_persediaan_barang`,`uuid_barang`,`uraian`,sum(`jumlah`) as jumlah_beli FROM `tbl_pembelian` WHERE `id_persediaan_barang`='$Get_id_persediaan_barang'";

		$Data_Pembelian_barang = $this->db->query($sql_pembelian_barang)->row();

		// print_r($Data_Pembelian_barang);
		// print_r("<br/>");
		// print_r("<br/>");

		// jumlah jual berdasarkan $Data_Barang->id_persediaan

		$sql_penjualan_barang = "SELECT `uuid_penjualan`,`uuid_persediaan`,`id_persediaan_barang`,`uuid_barang`,`nama_barang`, SUM(`jumlah`) as Sum_jumlah_jual FROM `tbl_penjualan` WHERE `id_persediaan_barang`='$Get_id_persediaan_barang'";

		$Data_Penjualan_barang = $this->db->query($sql_penjualan_barang)->row();




		// MENGURANGI DATA STOCK PER BARANG / BAHAN ====> field pecah_satuan di tabel persediaan di isi jumlah pecah satuan

		// GET JUMLAH NILAI field pecah_satuan , tambahkan dengan jumlah yang di pecah kemudian update field pecah_satuan = field pecah_satuan lama + jumlah pecah satuan = update jumlah pecah satuan yang baru





		// END OF MENGURANGI DATA STOCK PER BARANG / BAHAN ====> field pecah_satuan di tabel persediaan di isi jumlah pecah satuan



		if ($Data_Barang->penjualan) {
			$GET_BARANG_TERJUAL = $Data_Barang->penjualan;
		} else {
			$GET_BARANG_TERJUAL = 0;
		}

		if ($Data_Barang->pecah_satuan) {
			$GET_pecah_satuan = $Data_Barang->pecah_satuan;
		} else {
			$GET_pecah_satuan = 0;
		}

		if ($Data_Barang->bahan_produksi) {
			$GET_bahan_produksi = $Data_Barang->bahan_produksi;
		} else {
			$GET_bahan_produksi = 0;
		}


		$jumlah_jual = 0;
		if ($Data_Penjualan_barang && isset($Data_Penjualan_barang->Sum_jumlah_jual) && $Data_Penjualan_barang->Sum_jumlah_jual !== null) {
			$jumlah_jual = $Data_Penjualan_barang->Sum_jumlah_jual;
		}

		$data = array(
			'Data_Barang' => $Data_Barang,
			'action' => site_url('tbl_pembelian/pecah_satuan_action/' . $uuid_persediaan),
			'button' => 'Simpan',
			// 'uuid_pembelian' => $uuid_pembelian,
			'uuid_barang' => isset($Data_Barang->uuid_barang) ? $Data_Barang->uuid_barang : '',
			// 'tgl_po' => $Data_Barang->tgl_po,
			// 'uuid_spop' => $Data_Barang->uuid_spop,
			'kode_barang' => $Data_Barang->kode_barang_persediaan,
			'nama_barang' => $Data_Barang->nama_barang_persediaan,
			'jumlah_persediaan' => $Data_Barang->jumlah_sediaan,
			'jumlah_terjual' => $GET_BARANG_TERJUAL,
			'jumlah_pecah_satuan' => $GET_pecah_satuan,
			'jumlah_bahan_produksi' => $GET_bahan_produksi,
			'satuan' => $Data_Barang->satuan,
			// 'uuid_gudang' => $Data_Barang->uuid_gudang,
			// 'nama_gudang' => $Data_Barang->nama_gudang,
			'harga_satuan' => $Data_Barang->harga_satuan_persediaan,
			'uuid_persediaan' => $Data_Barang->uuid_persediaan,

			'jumlah_beli' => $Data_Barang->jumlah_sediaan,
			'jumlah_jual' => $jumlah_jual,

		);

		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_form_pecah_satuan_barang', $data);
	}

	public function rollback_satuan_proses($uuid_persediaan = null)
	{

		// print_r("rollback_satuan_proses");
		// die;

		// $Data_Barang = $this->Tbl_pembelian_model->get_by_uuid_pembelian($uuid_pembelian);
		// $Data_Barang = $this->Persediaan_model->get_by_uuid_persediaan($uuid_persediaan);

		// print_r($Data_Barang);

		// get data pembelian awal ==> jika tidak ada di data tbl_pembelian maka termasuk data stock persediaan
		// get_uuid_barang dengan filter uuid_barang di tbl_pembelian

		// get uuid barang dari uuid_persediaan
		$get_data_barang = $this->Persediaan_model->get_by_uuid_persediaan($uuid_persediaan);

		// print_r($get_data_barang);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r($get_data_barang->uuid_barang);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");

		$GET_uuid_barang = $get_data_barang->uuid_barang;

		$sql_stock = "SELECT persediaan.*,
		sum(tbl_pembelian.jumlah) as sum_jumlah_beli,
		sum(tbl_penjualan.jumlah) as sum_jumlah_jual
				FROM persediaan  
				left join tbl_pembelian ON persediaan.uuid_barang = tbl_pembelian.uuid_barang 
				left join tbl_penjualan ON persediaan.uuid_barang = tbl_penjualan.uuid_barang  
				-- WHERE (persediaan.uuid_barang, persediaan.tanggal) IN (SELECT persediaan.uuid_barang, Max(persediaan.tanggal) FROM persediaan persediaan_a GROUP BY persediaan.uuid_barang)  
				where persediaan.uuid_barang='$GET_uuid_barang'
				Group by persediaan.uuid_barang,tbl_pembelian.uuid_barang,tbl_penjualan.uuid_barang
				ORDER BY persediaan.namabarang ASC";

		// print_r($this->db->query($sql_stock)->result());
		$Data_Barang = $this->db->query($sql_stock)->row();

		// print_r($Data_Barang);
		// die;


		// Source Data Barang Pecah
		$sql_barang_pecah_satuan = "SELECT * FROM tbl_pembelian_pecah_satuan where tbl_pembelian_pecah_satuan.uuid_barang_baru='$GET_uuid_barang' ";
		$Data_Barang_pecah_satuan = $this->db->query($sql_barang_pecah_satuan)->row();

		$Get_uuid_pecah_satuan_proses = $Data_Barang_pecah_satuan->uuid_pecah_satuan;
		// print_r("Data_Barang_pecah_satuan");
		// print_r("<br/>");
		// print_r($Data_Barang_pecah_satuan);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");

		$sql_source_data = "SELECT persediaan.*,
		sum(tbl_pembelian.jumlah) as sum_jumlah_beli,
		sum(tbl_penjualan.jumlah) as sum_jumlah_jual
				FROM persediaan  
				left join tbl_pembelian ON persediaan.uuid_barang = tbl_pembelian.uuid_barang 
				left join tbl_penjualan ON persediaan.uuid_barang = tbl_penjualan.uuid_barang  
				-- WHERE (persediaan.uuid_barang, persediaan.tanggal) IN (SELECT persediaan.uuid_barang, Max(persediaan.tanggal) FROM persediaan persediaan_a GROUP BY persediaan.uuid_barang)  
				where persediaan.uuid_barang='$Data_Barang_pecah_satuan->uuid_barang'
				Group by persediaan.uuid_barang,tbl_pembelian.uuid_barang,tbl_penjualan.uuid_barang
				ORDER BY persediaan.namabarang ASC";

		// print_r($this->db->query($sql_stock)->result());
		$SOURCE_Data_Barang = $this->db->query($sql_source_data)->row();

		// print_r($SOURCE_Data_Barang);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");


		$data = array(
			'Data_Barang' => $Data_Barang,
			'action' => site_url('tbl_pembelian/rollback_satuan_action/' . $Get_uuid_pecah_satuan_proses),
			'button' => 'Simpan',

			// Barang Setelah pecah satuan di persediaan
			'uuid_barang' => $Data_Barang->uuid_barang,
			'kode_barang' => $Data_Barang->kode_barang,
			'nama_barang' => $Data_Barang->namabarang,
			'jumlah_persediaan' => $Data_Barang->total_10,
			'jumlah_beli' => $Data_Barang->sum_jumlah_beli,
			'jumlah_jual' => $Data_Barang->sum_jumlah_jual,

			'satuan' => $Data_Barang->satuan,
			'harga_satuan' => $Data_Barang->hpp,
			'uuid_barang' => $Data_Barang->uuid_barang,
			'uuid_persediaan' => $uuid_persediaan,



			// Barang Setelah pecah satuan di persediaan
			'uuid_barang_source' => $SOURCE_Data_Barang->uuid_barang,
			'kode_barang_source' => $SOURCE_Data_Barang->kode_barang,
			'nama_barang_source' => $SOURCE_Data_Barang->namabarang,
			'jumlah_persediaan_source' => $SOURCE_Data_Barang->total_10,

			'jumlah_beli_source' => $SOURCE_Data_Barang->sum_jumlah_beli,
			'jumlah_jual_source' => $SOURCE_Data_Barang->sum_jumlah_jual,

			'satuan_source' => $SOURCE_Data_Barang->satuan,
			'harga_satuan_source' => $SOURCE_Data_Barang->hpp,


			'jumlah_di_pecah_satuan_source' => $Data_Barang_pecah_satuan->jumlah,
			'jumlah_setelah_di_pecah_satuan' => $Data_Barang_pecah_satuan->jumlah_barang_baru,


		);

		// print_r($data);

		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_form_rollback_barang', $data);
	}


	public function rollback_satuan_action($Get_uuid_pecah_satuan_proses = null)
	{

		// print_r($Get_uuid_pecah_satuan_proses);
		// print_r("<br/>");

		// print_r($this->input->post('jumlah_barang_rollback_stock', TRUE));
		// print_r("<br/>");

		// print_r("rollback_satuan_action");
		// print_r("<br/>");
		// die;

		// Update tbl_pembelian_pecah_satuan ==> mengurangi jumlah yang terpecah


		// $get_data_barang = $this->Persediaan_model->get_by_uuid_persediaan($uuid_persediaan);

		// $GET_uuid_barang = $get_data_barang->uuid_barang;

		// Get Jumlah yang terpecah 


		$sql_barang_pecah_satuan = "SELECT * FROM `tbl_pembelian_pecah_satuan` WHERE `uuid_pecah_satuan`='$Get_uuid_pecah_satuan_proses'";
		$Data_Barang_pecah_satuan = $this->db->query($sql_barang_pecah_satuan)->row();
		$Get_uuid_barang_baru = $Data_Barang_pecah_satuan->uuid_barang_baru;

		// print_r($Data_Barang_pecah_satuan);
		// print_r("<br/>");
		// print_r("<br/>");

		$Get_jumlah_sebelum_terpecah_awal = $Data_Barang_pecah_satuan->jumlah;

		// print_r("STOCK Get_jumlah_sebelum_terpecah_awal: ");
		// print_r($Get_jumlah_sebelum_terpecah_awal);
		// print_r("<br/>");


		$Get_jumlah_setelah_terpecah = $Data_Barang_pecah_satuan->jumlah_barang_baru;

		// print_r("BARANG BARU Get_jumlah_setelah_terpecah: ");
		// print_r($Get_jumlah_setelah_terpecah);
		// print_r("<br/>");
		// // print_r("<br/>");


		$Get_jumlah_variabel_perubahan_jumlah_satuan = $Get_jumlah_setelah_terpecah / $Get_jumlah_sebelum_terpecah_awal;

		// print_r("Variabel pecahan ke satuan BARU : Get_jumlah_variabel_perubahan_jumlah_satuan: ");
		// print_r($Get_jumlah_variabel_perubahan_jumlah_satuan);
		// print_r("<br/>");
		// // print_r("<br/>");

		$Get_jumlah_rollback = preg_replace("/[^0-9]/", "", $this->input->post('jumlah_barang_rollback_stock', TRUE));

		// print_r("<br/>");
		// print_r("Yang di ROLL BACK : Get_jumlah_rollback: ");
		// print_r($Get_jumlah_rollback);
		// print_r("<br/>");




		$Get_jumlah_akhir_proses = $Get_jumlah_sebelum_terpecah_awal - preg_replace("/[^0-9]/", "", $this->input->post('jumlah_barang_rollback_stock', TRUE));
		// die;

		// print_r("Get_jumlah_akhir_proses: ");
		// print_r($Get_jumlah_akhir_proses);
		// print_r("<br/>");


		$Get_jumlah_update_jumlah_terpecah = $Get_jumlah_setelah_terpecah - ($Get_jumlah_variabel_perubahan_jumlah_satuan * preg_replace("/[^0-9]/", "", $this->input->post('jumlah_barang_rollback_stock', TRUE)));

		// print_r("<br/>");
		// print_r("UPDATE Jumlah BARANG BARU Get_jumlah_update_jumlah_terpecah: ");
		// print_r($Get_jumlah_update_jumlah_terpecah);
		// print_r("<br/>");


		// // Source Data Barang Pecah
		$sql_barang_pecah_satuan = "UPDATE `tbl_pembelian_pecah_satuan` SET `jumlah` = $Get_jumlah_akhir_proses , `jumlah_barang_baru` = $Get_jumlah_update_jumlah_terpecah WHERE `uuid_pecah_satuan`='$Get_uuid_pecah_satuan_proses'";
		$this->db->query($sql_barang_pecah_satuan);

		// Jumlah baru untuk barang baru setelah ROLL BACK
		$sql_persediaan_jumlah_stock = "SELECT `total_10` FROM `persediaan` WHERE `uuid_barang`='$Get_uuid_barang_baru'";
		$Get_JUMLAH_stock_barang_baru_di_persediaan = $this->db->query($sql_persediaan_jumlah_stock)->row();

		// print_r("JUMLAH DI PERSEDIAAN Get_JUMLAH_stock_barang_baru_di_persediaan->total_10");
		// print_r($Get_JUMLAH_stock_barang_baru_di_persediaan->total_10);
		// print_r("<br/>");

		$Get_sisa_stock_barang_baru = $Get_JUMLAH_stock_barang_baru_di_persediaan->total_10 - ($Get_jumlah_variabel_perubahan_jumlah_satuan * preg_replace("/[^0-9]/", "", $this->input->post('jumlah_barang_rollback_stock', TRUE)));

		// print_r($Get_sisa_stock_barang_baru);
		// print_r("<br/>");


		// update barang pecah satuan di data stock persediaan , dikurang sejumlah yang di rollback
		$sql_persediaan_update_jumlah_barang_baru = "UPDATE `persediaan` SET `sa` = $Get_sisa_stock_barang_baru , `beli` = $Get_sisa_stock_barang_baru , `tuj` =$Get_sisa_stock_barang_baru , `total_10` = $Get_sisa_stock_barang_baru WHERE `uuid_barang`='$Get_uuid_barang_baru'";
		$this->db->query($sql_persediaan_update_jumlah_barang_baru);



		// Display Akhir data =================================================================================================
		$sql_barang_pecah_satuan = "SELECT * FROM `tbl_pembelian_pecah_satuan` WHERE `uuid_pecah_satuan`='$Get_uuid_pecah_satuan_proses'";
		$Data_Barang_pecah_satuan = $this->db->query($sql_barang_pecah_satuan)->row();

		// print_r($Data_Barang_pecah_satuan);
		// print_r("<br/>");
		// print_r($Data_Barang_pecah_satuan->uuid_barang_baru);
		$Get_uuid_barang_baru = $Data_Barang_pecah_satuan->uuid_barang_baru;
		// print_r("<br/>");
		// print_r("<br/>");


		$sql_barang_pecah_satuan_di_persediaan = "SELECT * FROM `persediaan` WHERE `uuid_barang`='$Get_uuid_barang_baru'";
		$Data_Barang_pecah_satuan_di_persediaan = $this->db->query($sql_barang_pecah_satuan_di_persediaan)->row();

		// print_r($Data_Barang_pecah_satuan_di_persediaan);
		// print_r("<br/>");
		// print_r("<br/>");

		// print_r("Selesai");
		// die;
		redirect(site_url('tbl_pembelian/pecah_satuan'));
	}

	private function _resolve_bulan_persediaan_input()
	{
		$bulan = trim((string) $this->input->post('bulan_persediaan', TRUE));
		if ($bulan === '') {
			$bulan = trim((string) $this->input->get('bulan_persediaan', TRUE));
		}
		// Fallback: pilihan terakhir di session (setelah simpan pecah satuan, dll)
		if ($bulan === '' || !preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			$bulan = trim((string) $this->session->userdata('filter_pecah_satuan_bulan_persediaan'));
		}
		if ($bulan === '' || !preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			$bulan = date('Y-m');
		}
		// Simpan sebagai pilihan terakhir
		$this->session->set_userdata('filter_pecah_satuan_bulan_persediaan', $bulan);
		return $bulan;
	}

	private function _pecah_satuan_parse_row_angka($nilai)
	{
		if ($nilai === null || $nilai === '') {
			return 0.0;
		}
		return (float) preg_replace('/[^0-9.-]/', '', (string) $nilai);
	}

	/**
	 * Tampilkan baris jika persediaan > 0 ATAU beli > 0 ATAU terjual > 0.
	 * Sembunyikan baris tanpa aktivitas (persediaan=0, beli=0, terjual=0).
	 */
	private function _pecah_satuan_row_layak_tampil($row)
	{
		$persediaan = $this->_pecah_satuan_parse_row_angka(isset($row->jumlah_sediaan) ? $row->jumlah_sediaan : 0);
		$beli = $this->_pecah_satuan_parse_row_angka(isset($row->beli) ? $row->beli : 0);
		$terjual = $this->_pecah_satuan_parse_row_angka(isset($row->penjualan) ? $row->penjualan : 0);

		return ($persediaan > 0 || $beli > 0 || $terjual > 0);
	}

	private function _filter_pecah_satuan_data_barang_rows($rows)
	{
		if (!is_array($rows)) {
			return array();
		}

		$filtered = array();
		foreach ($rows as $row) {
			if ($this->_pecah_satuan_row_layak_tampil($row)) {
				$filtered[] = $row;
			}
		}

		return $filtered;
	}

	private function _get_pecah_satuan_data_by_bulan($bulan)
	{
		$sql_base = "SELECT persediaan.kode_barang as kode_barang,
			persediaan.uuid_persediaan as uuid_persediaan,
			persediaan.uuid_barang as uuid_barang,
			persediaan.namabarang as nama_barang_persediaan,
			persediaan.total_10 as jumlah_sediaan,
			persediaan.beli as beli,
			persediaan.hpp as harga_satuan_persediaan,
			persediaan.tanggal_beli as tanggal_beli_persediaan,
			persediaan.satuan as satuan,
			persediaan.spop as spop,
			persediaan.penjualan as penjualan,
			persediaan.pecah_satuan as pecah_satuan,
			persediaan.bahan_produksi as bahan_produksi,
			persediaan.nilai_persediaan as nilai_persediaan
			FROM persediaan";

		$ts = strtotime($bulan . '-01');
		if ($ts === false) {
			return $this->_filter_pecah_satuan_data_barang_rows(
				$this->db->query($sql_base . " ORDER BY persediaan.namabarang ASC, persediaan.id ASC")->result()
			);
		}

		$tanggal_beli = date('Y-m-01', $ts);
		$rows = $this->db->query(
			$sql_base . " WHERE persediaan.tanggal_beli = ? ORDER BY persediaan.namabarang ASC, persediaan.id ASC",
			array($tanggal_beli)
		)->result();

		if (count($rows) > 0) {
			return $this->_filter_pecah_satuan_data_barang_rows($rows);
		}

		return $this->_filter_pecah_satuan_data_barang_rows(
			$this->db->query(
				$sql_base . " WHERE DATE_FORMAT(persediaan.tanggal_beli, '%Y-%m') = ? ORDER BY persediaan.namabarang ASC, persediaan.id ASC",
				array($bulan)
			)->result()
		);
	}

	private function _resolve_tab_pecah_satuan_input()
	{
		$tab = trim((string) $this->input->post('tab_aktif', TRUE));
		if ($tab === '') {
			$tab = trim((string) $this->input->get('tab_aktif', TRUE));
		}
		if (!in_array($tab, array('data-barang', 'pecah-satuan', 'verifikasi-persediaan', 'history-pecah-satuan'), true)) {
			$tab = 'data-barang';
		}
		if ($tab === 'history-pecah-satuan') {
			$tab = 'verifikasi-persediaan';
		}
		return $tab;
	}

	private function _get_pecah_satuan_history_by_bulan($bulan)
	{
		$ts = strtotime($bulan . '-01');
		if ($ts === false) {
			return array();
		}

		$awal = date('Y-m-01', $ts);
		$akhir = date('Y-m-t', $ts);

		$sql = "SELECT *
			FROM `tbl_pembelian_pecah_satuan`
			WHERE DATE(COALESCE(NULLIF(TRIM(`proses_input`), ''), `tgl_po`)) >= ?
			AND DATE(COALESCE(NULLIF(TRIM(`proses_input`), ''), `tgl_po`)) <= ?
			ORDER BY `proses_input` DESC, `id` DESC";

		$db_debug = isset($this->db->db_debug) ? $this->db->db_debug : false;
		$this->db->db_debug = false;
		try {
			$query = $this->db->query($sql, array($awal, $akhir));
			if (!$query) {
				return array();
			}
			return $query->result();
		} catch (Throwable $e) {
			log_message('error', 'Pecah satuan history gagal dimuat: ' . $e->getMessage());
			return array();
		} finally {
			$this->db->db_debug = $db_debug;
		}
	}

	public function pecah_satuan($uuid_gudang = null)
	{
		$bulan = $this->_resolve_bulan_persediaan_input();
		$tab_aktif = $this->_resolve_tab_pecah_satuan_input();



		// if (null !== ($this->input->post('uuid_gudang', TRUE))) {
		// 	if ($this->input->post('uuid_gudang', TRUE) == "semua") {

		// 		print_r("IF SEMUA");

		// 		$sql_stock = "SELECT persediaan.kode_barang as kode_barang, persediaan.namabarang as nama_barang_beli,persediaan.total_10 as jumlah_sediaan,  persediaan.hpp as harga_satuan_persediaan,
		// 						tbl_pembelian.uuid_pembelian as uuid_pembelian,tbl_pembelian.uraian as barang_beli, tbl_pembelian.jumlah as jumlah_belanja, tbl_pembelian.harga_satuan as harga_satuan_beli,  tbl_pembelian.tgl_po as tgl_po,tbl_pembelian.uuid_gudang as uuid_gudang, tbl_pembelian.nama_gudang as nama_gudang,  tbl_pembelian.satuan as satuan,
		// 					tbl_penjualan.nama_barang as barang_jual, tbl_penjualan.jumlah as jumlah_terjual
		//                     FROM persediaan  
		//                    	left join tbl_pembelian ON persediaan.uuid_barang = tbl_pembelian.uuid_barang 
		//                     left join tbl_penjualan ON persediaan.uuid_barang = tbl_penjualan.uuid_barang  
		// 					WHERE (persediaan.uuid_barang, persediaan.tanggal) IN (SELECT persediaan.uuid_barang, Max(persediaan.tanggal) FROM persediaan GROUP BY persediaan.uuid_barang)  
		//                     ORDER BY persediaan.uuid_barang ASC";


		// 		$Data_stock = $this->db->query($sql_stock)->result();
		// 	} else {
		// 		print_r("IF GUDANG");
		// 		$uuid_gudang = $this->input->post('uuid_gudang', TRUE);

		// 		$sql_stock = "SELECT persediaan.kode_barang as kode_barang, persediaan.namabarang as nama_barang_beli,persediaan.total_10 as jumlah_sediaan, persediaan.hpp as harga_satuan_persediaan,
		// 						tbl_pembelian.uuid_pembelian as uuid_pembelian,tbl_pembelian.uraian as barang_beli, tbl_pembelian.jumlah as jumlah_belanja, tbl_pembelian.harga_satuan as harga_satuan_beli, tbl_pembelian.tgl_po as tgl_po,tbl_pembelian.uuid_gudang as uuid_gudang, tbl_pembelian.nama_gudang as nama_gudang,tbl_pembelian.satuan as satuan,
		// 					tbl_penjualan.nama_barang as barang_jual, tbl_penjualan.jumlah as jumlah_terjual
		// 					FROM persediaan  
		// 	   				left join tbl_pembelian ON persediaan.uuid_barang = tbl_pembelian.uuid_barang 
		// 					left join tbl_penjualan ON persediaan.uuid_barang = tbl_penjualan.uuid_barang  
		// 					WHERE tbl_pembelian.uuid_gudang='$uuid_gudang' AND (persediaan.uuid_barang, persediaan.tanggal) IN (SELECT persediaan.uuid_barang, Max(persediaan.tanggal) FROM persediaan GROUP BY persediaan.uuid_barang)  
		// 					ORDER BY persediaan.uuid_barang ASC";


		// 		$Data_stock = $this->db->query($sql_stock)->result();
		// 	}
		// } else {

		// 	print_r("ELSE SEMUA");
		// 	$sql_stock = "SELECT persediaan.kode_barang as kode_barang, persediaan.namabarang as nama_barang_beli,persediaan.total_10 as jumlah_sediaan, persediaan.hpp as harga_satuan_persediaan,
		// 				tbl_pembelian.uuid_pembelian as uuid_pembelian,tbl_pembelian.uraian as barang_beli, tbl_pembelian.jumlah as jumlah_belanja, tbl_pembelian.harga_satuan as harga_satuan_beli, tbl_pembelian.tgl_po as tgl_po,tbl_pembelian.uuid_gudang as uuid_gudang, tbl_pembelian.nama_gudang as nama_gudang,tbl_pembelian.satuan as satuan,
		// 			tbl_penjualan.nama_barang as barang_jual, tbl_penjualan.jumlah as jumlah_terjual
		// 			FROM persediaan  
		// 			left join tbl_pembelian ON persediaan.uuid_barang = tbl_pembelian.uuid_barang 
		// 			left join tbl_penjualan ON persediaan.uuid_barang = tbl_penjualan.uuid_barang  
		// 			WHERE (persediaan.uuid_barang, persediaan.tanggal) IN (SELECT persediaan.uuid_barang, Max(persediaan.tanggal) FROM persediaan GROUP BY persediaan.uuid_barang)  
		// 			ORDER BY persediaan.uuid_barang ASC";


		// 	$Data_stock = $this->db->query($sql_stock)->result();
		// }






		if (isset($uuid_gudang)) {
			// $Data_stock = $this->Tbl_pembelian_model->stock_by_gudang($uuid_gudang);
			// print_r("NON  IF GUDANG");

			$uuid_gudang = $this->input->post('uuid_gudang', TRUE);
			// $Data_stock = $this->Tbl_pembelian_model->stock_by_gudang($uuid_gudang);
			try {
				$Data_stock = $this->_get_pecah_satuan_data_by_bulan($bulan);
			} catch (Throwable $e) {
				log_message('error', 'Pecah satuan data gudang gagal dimuat: ' . $e->getMessage());
				$Data_stock = array();
			}
		} else {
			// $Data_stock = $this->Tbl_pembelian_model->stock();
			// print_r("NON  IF SEMUA");

			// $sql_stock = "SELECT persediaan.uuid_persediaan as uuid_persediaan, 
			// persediaan.uuid_barang as uuid_barang, 
			// persediaan.kode_barang as kode_barang, 
			// persediaan.namabarang as nama_barang_persediaan, 
			// persediaan.total_10 as jumlah_sediaan, 
			// persediaan.hpp as harga_satuan_persediaan, 
			// persediaan.tanggal as tanggal, 
			// persediaan.satuan as satuan,
			// sum(tbl_pembelian.jumlah) as sum_jumlah_beli,
			// sum(tbl_penjualan.jumlah) as sum_jumlah_jual,
			// tbl_pembelian_pecah_satuan.jumlah as jumlah_terpecah,
			// tbl_pembelian_pecah_satuan.jumlah_barang_baru as jumlah_setelah_terpecah,
			// tbl_pembelian_pecah_satuan.uuid_barang as uuid_barang_pecah,
			// tbl_pembelian_pecah_satuan.uuid_barang_baru as uuid_barang_baru
			// 		FROM persediaan  
			// 		left join tbl_pembelian ON persediaan.uuid_barang = tbl_pembelian.uuid_barang 
			// 		left join tbl_penjualan ON persediaan.uuid_barang = tbl_penjualan.uuid_barang  
			// 		left join tbl_pembelian_pecah_satuan ON persediaan.uuid_barang = tbl_pembelian_pecah_satuan.uuid_barang  
			// 		-- WHERE (persediaan.uuid_barang, persediaan.tanggal) IN (SELECT persediaan.uuid_barang, Max(persediaan.tanggal) FROM persediaan persediaan_a GROUP BY persediaan.uuid_barang)  
			// 		Group by persediaan.uuid_barang,tbl_pembelian.uuid_barang,tbl_penjualan.uuid_barang
			// 		ORDER BY persediaan.namabarang ASC";

			// // print_r($this->db->query($sql_stock)->result());
			// $Data_stock = $this->db->query($sql_stock)->result();



			try {
				$Data_stock = $this->_get_pecah_satuan_data_by_bulan($bulan);
			} catch (Throwable $e) {
				log_message('error', 'Pecah satuan data barang gagal dimuat: ' . $e->getMessage());
				$Data_stock = array();
			}
		}

		// print_r($Data_stock);

		$verifikasi_pecah = array(
			'ok' => true,
			'rows_belum' => array(),
			'rows_manual' => array(),
			'rows_otomatis' => array(),
			'count_belum' => 0,
			'count_manual' => 0,
			'count_otomatis' => 0,
			'bulan_label' => date('m/Y', strtotime($bulan . '-01')),
			'rekap' => array(),
			'message' => 'Verifikasi akan dihitung saat tab dibuka.',
		);

		$data = array(
			'action_cari_gudang' => site_url('Tbl_pembelian/pecah_satuan'),
			'Data_stock' => $Data_stock,
			'Data_history_pecah_satuan' => $this->_get_pecah_satuan_history_by_bulan($bulan),
			'bulan_persediaan_selected' => $bulan,
			'tab_aktif' => $tab_aktif,
			'url_ajax_pecah_verifikasi_by_bulan' => site_url('Tbl_pembelian/ajax_pecah_verifikasi_by_bulan'),
			'url_pecah_referensi_list' => site_url('Tbl_pembelian/ajax_pecah_referensi_persediaan_list'),
			'url_pecah_referensi_apply' => site_url('Tbl_pembelian/ajax_pecah_referensi_persediaan_apply'),
			'url_pecah_auto_verifikasi' => site_url('Tbl_pembelian/ajax_pecah_auto_verifikasi_bulan'),
			'pecah_verifikasi_persediaan' => !empty($verifikasi_pecah['ok']) ? $verifikasi_pecah : array(
				'rows_belum' => array(),
				'rows_manual' => array(),
				'rows_otomatis' => array(),
				'count_belum' => 0,
				'count_manual' => 0,
				'count_otomatis' => 0,
				'bulan_label' => date('m/Y', strtotime($bulan . '-01')),
				'rekap' => array(),
				'message' => isset($verifikasi_pecah['message']) ? $verifikasi_pecah['message'] : '',
			),
		);


		// print_r($data);

		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/pecah_satuan/adminlte310_list_barang', $data);
	}

	public function ajax_pecah_verifikasi_by_bulan()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}
		header('Content-Type: application/json; charset=utf-8');
		$bulan_ym = trim((string) $this->input->get('bulan', TRUE));
		if (!$bulan_ym || !preg_match('/^\d{4}-\d{2}$/', $bulan_ym)) {
			echo json_encode(array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}
		try {
			$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));
			$view_data = tbl_pembelian_pecah_satuan_verifikasi_persediaan_data($this, $bulan_ym);
		} catch (Throwable $e) {
			log_message('error', 'AJAX verifikasi pecah satuan gagal: ' . $e->getMessage());
			$this->output->set_status_header(500);
			echo json_encode(array(
				'ok' => false,
				'message' => 'Verifikasi pecah satuan sementara tidak dapat dihitung.',
			));
			return;
		}
		if (empty($view_data['ok'])) {
			echo json_encode($view_data);
			return;
		}
		echo json_encode(array(
			'ok' => true,
			'bulan_label' => isset($view_data['bulan_label']) ? $view_data['bulan_label'] : date('m/Y', strtotime($bulan_ym . '-01')),
			'count_belum' => isset($view_data['count_belum']) ? (int) $view_data['count_belum'] : 0,
			'count_manual' => isset($view_data['count_manual']) ? (int) $view_data['count_manual'] : 0,
			'count_otomatis' => isset($view_data['count_otomatis']) ? (int) $view_data['count_otomatis'] : 0,
			'html' => $this->load->view(
				'anekadharma/pecah_satuan/_adminlte310_pecah_satuan_verifikasi_fragment',
				$view_data,
				true
			),
		));
	}

	public function ajax_pecah_referensi_persediaan_list()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		$bulan = trim((string) $this->input->get_post('bulan', TRUE));
		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			echo json_encode(array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		if (!$this->db->table_exists('persediaan')) {
			echo json_encode(array('ok' => false, 'message' => 'Tabel persediaan tidak tersedia.'));
			return;
		}

		// Tampilkan semua baris persediaan bulan ini (sama seperti referensi produksi/penjualan)
		// agar user bisa memilih sumber mana pun — nama/satuan/HPP boleh berbeda dari data pecah.
		$rows = persediaan_referensi_penjualan_load_rows_bulan($this, $bulan, false);
		$out = array();
		foreach ($rows as $r) {
			$out[] = persediaan_referensi_penjualan_row_payload($r);
		}

		$pecah_meta = null;
		$id_pecah = (int) $this->input->get_post('id_pecah_satuan', TRUE);
		if ($id_pecah > 0 && $this->db->table_exists('tbl_pembelian_pecah_satuan')) {
			$row_pecah = $this->db->where('id', $id_pecah)->limit(1)->get('tbl_pembelian_pecah_satuan')->row();
			if ($row_pecah) {
				$pecah_meta = array(
					'id' => (int) $row_pecah->id,
					'uraian' => isset($row_pecah->uraian) ? (string) $row_pecah->uraian : '',
					'satuan' => isset($row_pecah->satuan) ? (string) $row_pecah->satuan : '',
					'jumlah' => isset($row_pecah->jumlah) ? (string) $row_pecah->jumlah : '',
					'nama_barang_baru' => isset($row_pecah->nama_barang_baru) ? (string) $row_pecah->nama_barang_baru : '',
				);
			}
		}

		echo json_encode(array(
			'ok' => true,
			'rows' => $out,
			'count' => count($out),
			'bulan' => $bulan,
			'pecah' => $pecah_meta,
		));
	}

	public function ajax_pecah_referensi_persediaan_apply()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (strtolower($this->input->method()) !== 'post') {
			echo json_encode(array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		$id_pecah = (int) $this->input->post('id_pecah_satuan', TRUE);
		$id_persediaan = (int) $this->input->post('id_persediaan', TRUE);
		$is_update = ((string) $this->input->post('is_update', TRUE) === '1');
		$jumlah = trim((string) $this->input->post('jumlah', TRUE));

		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			echo json_encode(array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$result = pecah_satuan_verifikasi_apply_referensi_sumber($this, $bulan, $id_pecah, $id_persediaan, $is_update, $jumlah);
		echo json_encode($result);
	}

	public function ajax_pecah_auto_verifikasi_bulan()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
			return;
		}
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper(array('pembelian_persediaan', 'persediaan_display'));

		if (strtolower($this->input->method()) !== 'post') {
			echo json_encode(array('ok' => false, 'message' => 'Method tidak valid.'));
			return;
		}

		$bulan_ym = trim((string) $this->input->post('bulan', TRUE));
		if (!$bulan_ym || !preg_match('/^\d{4}-\d{2}$/', $bulan_ym)) {
			echo json_encode(array('ok' => false, 'message' => 'Format bulan tidak valid (YYYY-MM).'));
			return;
		}

		$result = tbl_pembelian_pecah_satuan_auto_verifikasi_apply_bulan($this, $bulan_ym);
		if (empty($result['ok'])) {
			echo json_encode($result);
			return;
		}

		echo json_encode(array(
			'ok' => true,
			'message' => isset($result['message']) ? $result['message'] : 'Proses otomatis selesai.',
			'bulan_label' => isset($result['bulan_label']) ? $result['bulan_label'] : date('m/Y', strtotime($bulan_ym . '-01')),
			'count_belum' => isset($result['count_belum']) ? (int) $result['count_belum'] : 0,
			'count_manual' => isset($result['count_manual']) ? (int) $result['count_manual'] : 0,
			'count_otomatis' => isset($result['count_otomatis']) ? (int) $result['count_otomatis'] : 0,
			'synced' => isset($result['synced']) ? (int) $result['synced'] : 0,
			'reapply' => isset($result['reapply']) ? $result['reapply'] : array(),
			'html' => $this->load->view(
				'anekadharma/pecah_satuan/_adminlte310_pecah_satuan_verifikasi_fragment',
				$result,
				true
			),
		));
	}

	public function pecah_satuan_action($uuid_persediaan)
	{



		$jumlah_proses = preg_replace("/[^0-9]/", "", $this->input->post('jumlah_barang_baru', TRUE));
		$harga_satuan_proses = preg_replace("/[^0-9]/", "", $this->input->post('harga_satuan_barang_baru', TRUE));

		// $Data_Barang = $this->Tbl_pembelian_model->get_by_uuid_pembelian($uuid_pembelian);
		$Data_Barang = $this->Persediaan_model->get_by_uuid_persediaan($uuid_persediaan);

		// print_r("Data_Barang Persediaan: ");
		// print_r("<br/>");
		// print_r($Data_Barang);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");

		$get_jumlah_barang_di_pecah = preg_replace("/[^0-9]/", "", $this->input->post('jumlah_barang_dari_stock', TRUE));


		// print_r("get_jumlah_barang_di_pecah: ");
		// print_r("<br/>");
		// print_r($get_jumlah_barang_di_pecah);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");

		$get_jumlah_barang_baru = preg_replace("/[^0-9]/", "", $this->input->post('jumlah_barang_baru', TRUE));


		// print_r("get_jumlah_barang_baru: ");
		// print_r("<br/>");
		// print_r($get_jumlah_barang_baru);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");

		if ($this->input->post('kode_barang_baru', TRUE)) {
			// print_r("ada kode barang");
			$get_kode_barang = $this->input->post('kode_barang_baru', TRUE);
		} else {
			// print_r("kosong kode barang");
			// Otomatis membuat kode barang

			$get_kode_barang = "";

			$teks = $this->input->post('nama_barang_baru', TRUE);

			$split = explode(' ', $teks);
			foreach ($split as $kata) {
				$get_kode_barang = $get_kode_barang . substr($kata, 0, 2);
			}

			// print_r($get_kode_barang);
			// print_r("<br/>");

			$get_kode_barang = $this->_pecah_satuan_cek_kode_barang_unik($get_kode_barang);

		}
		// print_r("get_kode_barang: ");
		// print_r($get_kode_barang);
		// print_r("<br/>");


		if ($this->input->post('harga_satuan_barang_baru', TRUE)) {
			// print_r("isi harga_satuan_barang_baru");
			$get_harga_satuan_barang_baru = preg_replace("/[^0-9]/", "", $this->input->post('harga_satuan_barang_baru', TRUE));
		} else {
			// print_r("tidak ada harga_satuan_barang_baru");
			// Get harga satuan lama dibagi dengan (jumlah stock / jumlah baru)
			$get_harga_satuan_barang_baru = $Data_Barang->hpp / ($get_jumlah_barang_baru / $get_jumlah_barang_di_pecah);
		}

		// print_r("<br/>");
		// print_r("get_harga_satuan_barang_baru: ");
		// print_r($get_harga_satuan_barang_baru);
		// print_r("<br/>");




		$uuid_barang_baru = $this->_pecah_satuan_resolve_uuid_barang(
			$this->input->post('nama_barang_baru', TRUE),
			$this->input->post('satuan_barang_baru', TRUE),
			$get_kode_barang
		);

		// Simpan ke tabel persediaan

		$get_uuid_unit = $this->input->post('uuid_unit', TRUE);
		$data_unit = $this->Sys_unit_model->get_by_uuid_unit($get_uuid_unit);
		$data_nama_unit = $data_unit->nama_unit;




		// // Proses simpan ke tbl_penjualan dari barang asli sesuai jumlah yang di pecah : ditambah info status
		// $data_Tbl_penjualan = array(
		// 	'tgl_input' => date("Y-m-d H:i:s"),
		// 	'tgl_jual' => date("Y-m-d H:i:s"),


		// 	'uuid_persediaan' => $uuid_persediaan,
		// 	'id_persediaan_barang' => $Data_Barang->id,


		// 	'nmrpesan' => "pecahsatuan",
		// 	'nmrkirim' => "pecahsatuan",

		// 	'uuid_konsumen' => $get_uuid_unit,
		// 	'konsumen_nama' => $data_nama_unit,

		// 	'uuid_barang' => $Data_Barang->uuid_barang,
		// 	'kode_barang' => $Data_Barang->kode_barang,
		// 	'nama_barang' => $Data_Barang->namabarang,

		// 	'uuid_unit' => $get_uuid_unit,
		// 	'unit' => $data_nama_unit,

		// 	'jumlah' => $get_jumlah_barang_di_pecah,
		// 	'satuan' => $Data_Barang->satuan,
		// 	'harga_satuan' => $Data_Barang->harga_satuan,
		// 	'total_nominal' =>  $get_jumlah_barang_di_pecah * $Data_Barang->harga_satuan,
		// 	'id_usr' => 1,
		// );


		// // print_r("data_Tbl_penjualan: ");
		// // print_r("<br/>");
		// // print_r($data_Tbl_penjualan);
		// // print_r("<br/>");
		// // print_r("<br/>");
		// // print_r("<br/>");

		// $this->Tbl_penjualan_model->insert_new($data_Tbl_penjualan);

		// Proses simpan ke tbl_pembelian menjadi barang baru

		$tanggal_beli_bulan = $this->_tanggal_beli_bulan_dari_persediaan($Data_Barang);

		// Input ke data persediaan (bulan stok mengikuti barang sumber)
		$data_Persediaan = array(
			'tanggal' => date("Y-m-d H:i:s"),
			'tanggal_beli' => $tanggal_beli_bulan,
			'uuid_barang' => $uuid_barang_baru,
			'kode_barang' => $get_kode_barang,
			'kode' => $get_kode_barang,
			'namabarang' => $this->input->post('nama_barang_baru', TRUE),
			'satuan' => $this->input->post('satuan_barang_baru', TRUE),
			'hpp' => $get_harga_satuan_barang_baru,
			'sa' => preg_replace("/[^0-9]/", "", $this->input->post('jumlah_barang_baru', TRUE)),
			'spop' => "pecahsatuan",
			'beli' => $get_jumlah_barang_baru,
			'tuj' => $get_jumlah_barang_baru,
			'total_10' => $get_jumlah_barang_baru,
			'nilai_persediaan' => $get_harga_satuan_barang_baru * $get_jumlah_barang_baru,
		);

		// print_r("data_Persediaan: ");
		// print_r("<br/>");
		// print_r($data_Persediaan);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");




		// // Update Field Pecah satuan : ditambahkan sejumlah stock yang di pecah
		// $Get_jumlah_setelah_dipecah = $Data_Barang->sa - $get_jumlah_barang_di_pecah;
		// $Get_nominal_persediaan = $Get_jumlah_setelah_dipecah * $Data_Barang->hpp;

		// Jumlah field pecah_satuan update ==> jumlah pecah_satuan sebelum update + jumlah pecah_satuan baru
		$Get_data_barang_pecah_satuan = $this->Persediaan_model->get_by_id($Data_Barang->id);

		// print_r($Get_data_barang_pecah_satuan);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r($Get_data_barang_pecah_satuan->pecah_satuan);
		// print_r("<br/>");
		// print_r("<br/>");

		if ($Get_data_barang_pecah_satuan->pecah_satuan) {
			$GET_jumlah_pecah_satuan_awal = $Get_data_barang_pecah_satuan->pecah_satuan;
		} else {
			$GET_jumlah_pecah_satuan_awal = 0;
		}

		// Jumlah field total_10 SEBELUM update (record sumber yang sama uuid_persediaan-nya)
		if ($Get_data_barang_pecah_satuan->total_10) {
			$GET_total_10_awal = (float) preg_replace('/[^0-9.\-]/', '', (string) $Get_data_barang_pecah_satuan->total_10);
		} else {
			$GET_total_10_awal = 0;
		}

		// print_r($GET_jumlah_pecah_satuan_awal);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r($get_jumlah_barang_di_pecah);
		// print_r("<br/>");
		// print_r("<br/>");


		// UPDATE FIELD pecah_satuan (bertambah) dan total_10 (berkurang) dengan jumlah yang sama,
		// agar balance: pecah_satuan naik sebesar jumlah_barang_dari_stock, total_10 turun sebesar jumlah yang sama.
		$data_update_persediaan_setelah_di_pecah = array(
			'pecah_satuan' => $GET_jumlah_pecah_satuan_awal + $get_jumlah_barang_di_pecah,
			'total_10' => $GET_total_10_awal - (float) $get_jumlah_barang_di_pecah,
		);

		// print_r($data_update_persediaan_setelah_di_pecah);
		// print_r("<br/>");
		// die;

		$this->Persediaan_model->update($Data_Barang->id, $data_update_persediaan_setelah_di_pecah);

		$row_persediaan_bulan = $this->_pecah_satuan_cari_persediaan_bulan(
			$uuid_barang_baru,
			$this->input->post('nama_barang_baru', TRUE),
			$this->input->post('satuan_barang_baru', TRUE),
			$tanggal_beli_bulan
		);

		if ($row_persediaan_bulan) {
			$sa_lama = (float) preg_replace('/[^0-9.\-]/', '', (string) $row_persediaan_bulan->sa);
			$beli_lama = (float) preg_replace('/[^0-9.\-]/', '', (string) $row_persediaan_bulan->beli);
			$total_lama = (float) preg_replace('/[^0-9.\-]/', '', (string) $row_persediaan_bulan->total_10);
			$hpp_lama = (float) preg_replace('/[^0-9.\-]/', '', (string) $row_persediaan_bulan->hpp);
			$nilai_lama = (float) preg_replace('/[^0-9.\-]/', '', (string) $row_persediaan_bulan->nilai_persediaan);
			if ($nilai_lama <= 0 && $total_lama > 0) {
				$nilai_lama = $hpp_lama * $total_lama;
			}

			$sa_baru = $sa_lama + (float) $get_jumlah_barang_baru;
			$beli_baru = $beli_lama + (float) $get_jumlah_barang_baru;
			$total_baru = $total_lama + (float) $get_jumlah_barang_baru;
			$nilai_baru = $nilai_lama + ((float) $get_harga_satuan_barang_baru * (float) $get_jumlah_barang_baru);
			$hpp_baru = $total_baru > 0 ? ($nilai_baru / $total_baru) : (float) $get_harga_satuan_barang_baru;

			$data_update_persediaan_baru = array(
				'tanggal' => date("Y-m-d H:i:s"),
				'tanggal_beli' => $tanggal_beli_bulan,
				'hpp' => $hpp_baru,
				'sa' => (string) $sa_baru,
				'beli' => (string) $beli_baru,
				'tuj' => (string) $beli_baru,
				'total_10' => (string) $total_baru,
				'nilai_persediaan' => (string) $nilai_baru,
			);
			$this->Persediaan_model->update($row_persediaan_bulan->id, $data_update_persediaan_baru);
			$get_id_persediaan_new_pecah_satuan = $row_persediaan_bulan->id;
		} else {
			$get_id_persediaan_new_pecah_satuan = $this->Persediaan_model->insert_pecah_satuan($data_Persediaan);
		}

		// print_r($get_id_persediaan_new_pecah_satuan);
		// print_r("<br/>");
		// print_r("<br/>");

		$Get_data_persediaan_row_id = $this->Persediaan_model->get_by_id($get_id_persediaan_new_pecah_satuan);


		// print_r($Get_data_persediaan_row_id);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r($Get_data_persediaan_row_id->uuid_persediaan);
		// print_r("<br/>");
		// print_r("<br/>");


		// Simpan ke tabel pecah satuan

		$this->load->helper('pembelian_persediaan');
		tbl_pembelian_pecah_satuan_ensure_refered_manual_audit_columns($this);

		$data_Tbl_pembelian_pecah_satuan = array(

			'proses_input' => date("Y-m-d H:i:s"),
			// 'uuid_pembelian' => $Data_Barang->uuid_pembelian,
			'uuid_barang' => $Data_Barang->uuid_barang,
			'uuid_persediaan' => $uuid_persediaan,
			// id_persediaan_barang tidak ada di tbl_pembelian_pecah_satuan
			'tgl_po' => date("Y-m-d H:i:s"),
			// 'nmrsj' => $Data_Barang->nmrsj,
			// 'nmrfakturkwitansi' => $Data_Barang->nmrfakturkwitansi,
			// 'nmrbpb' => $Data_Barang->nmrbpb,
			// 'uuid_spop' => $Data_Barang->uuid_spop,
			// 'spop' => $Data_Barang->spop,
			// 'status_spop' => $Data_Barang->status_spop,
			// 'uuid_supplier' => $Data_Barang->uuid_supplier,
			// 'supplier_kode' => $Data_Barang->supplier_kode,
			// 'supplier_nama' => $Data_Barang->supplier_nama,
			'kode_barang' => $Data_Barang->kode_barang,
			'uraian' => $Data_Barang->namabarang,
			'jumlah' => $get_jumlah_barang_di_pecah,
			'satuan' => $Data_Barang->satuan,
			// 'uuid_konsumen' => $Data_Barang->uuid_konsumen,
			// 'konsumen' => $Data_Barang->konsumen,
			// 'uuid_gudang' => $Data_Barang->uuid_gudang,
			// 'nama_gudang' => $Data_Barang->nama_gudang,
			'harga_satuan' => $Data_Barang->hpp,
			// 'uuid_gudang_baru' => $this->input->post('uuid_gudang', TRUE),

			'id_persediaan_baru' => $get_id_persediaan_new_pecah_satuan,
			'uuid_persediaan_baru' => $Get_data_persediaan_row_id->uuid_persediaan,
			'uuid_barang_baru' => $uuid_barang_baru,
			'kode_barang_baru' => $get_kode_barang,
			'nama_barang_baru' => $this->input->post('nama_barang_baru', TRUE),
			'jumlah_barang_baru' => $get_jumlah_barang_baru,
			'satuan_barang_baru' => $this->input->post('satuan_barang_baru', TRUE),
			'harga_satuan_barang_baru' => $get_harga_satuan_barang_baru,

		);

		// print_r("Tbl_pembelian_pecah_satuan: ");
		// print_r("<br/>");
		// print_r($data_Tbl_pembelian_pecah_satuan);
		// print_r("<br/>");
		// print_r("<br/>");
		// print_r("<br/>");
		// die;

		unset($data_Tbl_pembelian_pecah_satuan['id_persediaan_barang']);
		$this->Tbl_pembelian_pecah_satuan_model->insert($data_Tbl_pembelian_pecah_satuan);

		// die;

		// // GET GUDANG DATA
		// $GET_uuid_gudang = $this->input->post('uuid_gudang', TRUE);
		// $sql_uuid_gudang = "SELECT * FROM `sys_gudang` WHERE `uuid_gudang`='$GET_uuid_gudang'";
		// $get_kode_gudang = $this->db->query($sql_uuid_gudang)->row()->kode_gudang;
		// $get_nama_gudang = $this->db->query($sql_uuid_gudang)->row()->nama_gudang;

		// print_r($data_Tbl_pembelian_pecah_satuan);
		// die;


				$bulan_redirect = date('Y-m', strtotime($tanggal_beli_bulan));
		$this->session->set_userdata('filter_pecah_satuan_bulan_persediaan', $bulan_redirect);
		$this->session->set_flashdata(
			'pesan_pecah_satuan',
			'Pecah satuan berhasil. Stok barang baru tersedia di bulan ' . date('m/Y', strtotime($tanggal_beli_bulan)) . '.'
		);
		redirect(site_url('tbl_pembelian/pecah_satuan?bulan_persediaan=' . rawurlencode($bulan_redirect) . '&tab_aktif=data-barang'));
	}




	public function jurnal_pembelian()
	{
		$Tbl_pembelian = $this->Tbl_pembelian_model->get_all();
		$start = 0;
		$data = array(
			'Tbl_pembelian_data' => $Tbl_pembelian,
			'start' => $start,
			'action_by_bulan' => site_url('tbl_pembelian/jurnal_pembelian_per_bulan'),
		);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_jurnal_pembelian', $data);
	}

	public function setting_kode_akun_pembelian2()
	{
		// Buka dari menu: selalu bulan berjalan (bulan lalu tidak di-load).
		if ($this->input->get('keep_filter') && $this->session->userdata('filter_setting_kode_akun_date_awal') && $this->session->userdata('filter_setting_kode_akun_date_akhir')) {
			$Get_date_awal = $this->session->userdata('filter_setting_kode_akun_date_awal');
			$Get_date_akhir = $this->session->userdata('filter_setting_kode_akun_date_akhir');
		} else {
			$Get_date_awal = date('Y-m-1 00:00:00');
			$Get_date_akhir = date('Y-m-t 23:59:59');
		}
		$this->_render_setting_kode_akun_pembelian2($Get_date_awal, $Get_date_akhir);
	}

	public function cari_between_date_setting_kode_akun()
	{
		$tgl_awal_post = $this->input->post('tgl_awal', TRUE);
		$tgl_akhir_post = $this->input->post('tgl_akhir', TRUE);
		if ($tgl_awal_post || $tgl_akhir_post) {
			list($Get_date_awal, $Get_date_akhir) = $this->_parse_cari_between_dates($tgl_awal_post, $tgl_akhir_post);
			$this->session->set_userdata('filter_setting_kode_akun_date_awal', $Get_date_awal);
			$this->session->set_userdata('filter_setting_kode_akun_date_akhir', $Get_date_akhir);
			$redirect_url = 'tbl_pembelian/setting_kode_akun_pembelian2?keep_filter=1';
			$search_filter = trim((string) $this->session->userdata('filter_setting_kode_akun_search'));
			if ($search_filter !== '') {
				$redirect_url .= '&search_filter=' . rawurlencode($search_filter);
			}
			redirect(site_url($redirect_url));
			return;
		}
		$Get_date_awal = $this->session->userdata('filter_setting_kode_akun_date_awal');
		$Get_date_akhir = $this->session->userdata('filter_setting_kode_akun_date_akhir');
		if (empty($Get_date_awal) || empty($Get_date_akhir)) {
			$Get_date_awal = date('Y-m-1 00:00:00');
			$Get_date_akhir = date('Y-m-t 23:59:59');
		}
		$this->_render_setting_kode_akun_pembelian2($Get_date_awal, $Get_date_akhir);
	}

	private function _render_setting_kode_akun_pembelian2($Get_date_awal, $Get_date_akhir)
	{
		$this->session->set_userdata('filter_setting_kode_akun_date_awal', $Get_date_awal);
		$this->session->set_userdata('filter_setting_kode_akun_date_akhir', $Get_date_akhir);

		$Tbl_pembelian = $this->Tbl_pembelian_model->get_for_setting_kode_akun_by_tgl_range($Get_date_awal, $Get_date_akhir);

		$this->session->set_userdata('filter_setting_kode_akun_ids', $this->_collect_row_ids($Tbl_pembelian));

		$uuid_spop_list = array();
		foreach ($Tbl_pembelian as $row) {
			if (!empty($row->uuid_spop)) {
				$uuid_spop_list[$row->uuid_spop] = $row->uuid_spop;
			}
		}
		$uuid_spop_list = array_values($uuid_spop_list);

		$compare_bulan_num = (int) date('m');
		$compare_tahun_num = (int) date('Y');
		$nama_bulan_id = array(
			1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
			5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
			9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
		);
		$active_tab = trim((string) $this->input->get('tab', TRUE));
		if ($active_tab !== 'compare') {
			$active_tab = 'setting';
		}

		$search_filter_param = $this->input->get('search_filter', TRUE);
		if ($search_filter_param !== false && $search_filter_param !== null) {
			$search_filter = trim((string) $search_filter_param);
			$this->session->set_userdata('filter_setting_kode_akun_search', $search_filter);
		} else {
			$search_filter = trim((string) $this->session->userdata('filter_setting_kode_akun_search'));
		}

		$data = array(
			'Tbl_pembelian_data' => $Tbl_pembelian,
			'pengajuan_by_uuid_spop' => $this->Tbl_pembelian_pengajuan_bayar_model->get_grouped_by_uuid_spop_in($uuid_spop_list),
			'pengajuan_sum_by_uuid_spop' => $this->Tbl_pembelian_pengajuan_bayar_model->get_sum_nominal_grouped_by_uuid_spop_in($uuid_spop_list),
			'date_awal' => $Get_date_awal,
			'date_akhir' => $Get_date_akhir,
			'search_filter' => $search_filter,
			'start' => 0,
			'compare_bulan_num' => $compare_bulan_num,
			'compare_tahun_num' => $compare_tahun_num,
			'nama_bulan_id' => $nama_bulan_id,
			'gen_tahun_min' => 2019,
			'gen_tahun_max' => (int) date('Y') + 1,
			'active_tab' => $active_tab,
			'url_compare_jurnal_pembelian_run' => site_url('tbl_pembelian/ajax_compare_jurnal_pembelian_manual_online'),
			'url_compare_jurnal_pembelian_excel' => site_url('tbl_pembelian/excel_compare_jurnal_pembelian_manual_online'),
			'url_compare_jurnal_pembelian_excel_all' => site_url('tbl_pembelian/excel_compare_jurnal_pembelian_all'),
			'url_compare_jurnal_pembelian_import_csv' => site_url('tbl_pembelian/ajax_compare_import_csv_jurnal_pembelian'),
			'url_compare_jurnal_pembelian_check_csv' => site_url('tbl_pembelian/ajax_compare_check_csv_jurnal_pembelian'),
			'url_compare_jurnal_pembelian_validate_csv' => site_url('tbl_pembelian/ajax_compare_validate_csv_jurnal_pembelian'),
			'url_compare_jurnal_pembelian_tabel_list' => site_url('tbl_pembelian/ajax_compare_tabel_list_jurnal_pembelian'),
			'url_compare_jurnal_pembelian_tabel_preview' => site_url('tbl_pembelian/ajax_compare_tabel_preview_jurnal_pembelian'),
		);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_setting_kode_akun', $data);
	}

	public function ajax_compare_jurnal_pembelian_manual_online()
	{
		$this->load->helper('pembelian_persediaan');

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = $this->_compare_jurnal_pembelian_bulan_from_post();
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
				'message' => 'Pilih tabel manual yang akan dibandingkan.',
			));
			return;
		}

		persediaan_ajax_json_output($this, pembelian_jurnal_compare_run($this, $bulan, $table));
	}

	public function ajax_compare_tabel_list_jurnal_pembelian()
	{
		$this->load->helper('pembelian_persediaan');

		persediaan_ajax_json_output($this, array(
			'ok' => true,
			'tables' => persediaan_compare_list_db_tables($this),
		));
	}

	public function ajax_compare_check_csv_jurnal_pembelian()
	{
		$this->load->helper('pembelian_persediaan');

		$original_name = trim((string) $this->input->post('filename', TRUE));
		if ($original_name === '') {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Nama file CSV tidak valid.',
			));
			return;
		}

		$bulan = $this->_compare_jurnal_pembelian_bulan_from_post();
		persediaan_ajax_json_output($this, pembelian_jurnal_compare_check_csv_table_name($this, $original_name, $bulan));
	}

	public function ajax_compare_validate_csv_jurnal_pembelian()
	{
		$this->load->helper('pembelian_persediaan');

		if (empty($_FILES['csv_file']) || !is_uploaded_file($_FILES['csv_file']['tmp_name'])) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih file CSV terlebih dahulu.',
			));
			return;
		}

		$original_name = trim((string) $_FILES['csv_file']['name']);
		$ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
		if ($ext !== 'csv') {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'File harus berformat .csv',
			));
			return;
		}

		$result = pembelian_jurnal_compare_validate_csv_file($_FILES['csv_file']['tmp_name']);
		$result['file'] = $original_name;
		persediaan_ajax_json_output($this, $result);
	}

	public function ajax_compare_import_csv_jurnal_pembelian()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '512M');
		$this->load->helper('pembelian_persediaan');

		if (empty($_FILES['csv_file']) || !is_uploaded_file($_FILES['csv_file']['tmp_name'])) {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'Pilih file CSV terlebih dahulu.',
			));
			return;
		}

		$original_name = trim((string) $_FILES['csv_file']['name']);
		$ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
		if ($ext !== 'csv') {
			persediaan_ajax_json_output($this, array(
				'ok' => false,
				'message' => 'File harus berformat .csv',
			));
			return;
		}

		$bulan = $this->_compare_jurnal_pembelian_bulan_from_post();
		$tgl_awal_ref = trim((string) $this->input->post('tgl_awal', TRUE));
		$result = pembelian_jurnal_compare_import_csv_to_db(
			$this,
			$_FILES['csv_file']['tmp_name'],
			$original_name,
			$bulan,
			$tgl_awal_ref
		);

		persediaan_ajax_json_output($this, $result);
	}

	public function ajax_compare_tabel_preview_jurnal_pembelian()
	{
		@set_time_limit(0);
		@ini_set('memory_limit', '512M');
		$this->load->helper('pembelian_persediaan');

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

	public function excel_compare_jurnal_pembelian_manual_online()
	{
		$this->load->helper(array('exportexcel', 'pembelian_persediaan', 'persediaan_display'));

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = $this->_compare_jurnal_pembelian_bulan_from_post();
		}
		$table = trim((string) $this->input->post('tabel', TRUE));

		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			show_error('Format bulan tidak valid (YYYY-MM).', 400);
			return;
		}
		if ($table === '') {
			show_error('Pilih tabel manual yang akan dibandingkan.', 400);
			return;
		}

		$jenis = trim((string) $this->input->post('jenis', TRUE));
		$allowed = array_keys(pembelian_jurnal_compare_jenis_definitions());
		if ($jenis === '' || !in_array($jenis, $allowed, true)) {
			show_error('Jenis export compare tidak valid.', 400);
			return;
		}

		$defs = pembelian_jurnal_compare_jenis_definitions();
		$suffix = isset($defs[$jenis]['file_suffix']) ? $defs[$jenis]['file_suffix'] : $jenis;
		$namaFile = 'Compare_Jurnal_Pembelian_' . $suffix . '_' . $bulan . '_' . date('Y-m-d_H-i-s') . '.xlsx';
		excel_prepare_download($namaFile);
		pembelian_jurnal_compare_export_excel_output($this, $bulan, $jenis, $table);
		exit();
	}

	public function excel_compare_jurnal_pembelian_all()
	{
		$this->load->helper(array('exportexcel', 'pembelian_persediaan', 'persediaan_display'));

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if ($bulan === '') {
			$bulan = $this->_compare_jurnal_pembelian_bulan_from_post();
		}
		$table = trim((string) $this->input->post('tabel', TRUE));

		if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
			show_error('Format bulan tidak valid (YYYY-MM).', 400);
			return;
		}
		if ($table === '') {
			show_error('Pilih tabel manual yang akan dibandingkan.', 400);
			return;
		}

		$namaFile = 'Compare_Jurnal_Pembelian_ALL_' . $bulan . '_' . date('Y-m-d_H-i-s') . '.xlsx';
		excel_prepare_download($namaFile);
		pembelian_jurnal_compare_export_excel_all_output($this, $bulan, $table);
		exit();
	}

	private function _compare_jurnal_pembelian_bulan_from_post()
	{
		$bulan_num = (int) $this->input->post('bulan_num', TRUE);
		$tahun = (int) $this->input->post('tahun', TRUE);
		if ($bulan_num >= 1 && $bulan_num <= 12 && $tahun >= 2000) {
			return $tahun . '-' . str_pad((string) $bulan_num, 2, '0', STR_PAD_LEFT);
		}

		return '';
	}
	public function jurnal_pembelian2()
	{
		$Get_bulan_ns = $this->input->post('bulan_ns', TRUE);
		if ($Get_bulan_ns) {
			$this->session->set_userdata('jurnal_pembelian2_bulan_ns', $Get_bulan_ns);
		} else {
			$Get_bulan_ns = $this->session->userdata('jurnal_pembelian2_bulan_ns');
		}

		if (!$Get_bulan_ns) {
			$Get_bulan_ns = date("Y-m");
		}

		$Get_month_selected = date("m", strtotime($Get_bulan_ns . "-01"));
		$Get_YEAR_selected = date("Y", strtotime($Get_bulan_ns . "-01"));

		$jurnal_rows = $this->_build_jurnal_pembelian2_view_rows($Get_month_selected, $Get_YEAR_selected);
		$sys_kode_akun_list = $this->db->query('SELECT kode_akun, nama_akun FROM sys_kode_akun ORDER BY kode_akun ASC')->result();
		$spop_kode_akun_stats = $this->_jurnal_pembelian2_spop_kode_akun_stats($jurnal_rows['rows']);

		$active_tab = trim((string) $this->input->get('tab', TRUE));
		if ($active_tab !== 'compare') {
			$active_tab = 'jurnal';
		}

		$data = array(
			'jurnal_pembelian2_rows' => $jurnal_rows['rows'],
			'jurnal_pembelian2_totals' => $jurnal_rows['totals'],
			'jurnal_pembelian2_spop_stats' => $spop_kode_akun_stats,
			'Buku_besar_DATA_data' => array(),
			'month_selected' => $Get_month_selected,
			'year_selected' => $Get_YEAR_selected,
			'bulan_ns_selected' => $Get_bulan_ns,
			'sys_kode_akun_list' => $sys_kode_akun_list,
			'active_tab' => $active_tab,
			'compare_bulan_num' => (int) $Get_month_selected,
			'compare_tahun_num' => (int) $Get_YEAR_selected,
			'nama_bulan_id' => array(
				1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
				5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
				9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
			),
			'gen_tahun_min' => 2019,
			'gen_tahun_max' => (int) date('Y') + 1,
			'url_jurnal_pembelian2_update_kode_akun' => site_url('Tbl_pembelian/ajax_jurnal_pembelian2_update_kode_akun'),
			'url_jurnal_pembelian2_detail_kode_akun' => site_url('Tbl_pembelian/ajax_jurnal_pembelian2_detail_kode_akun'),
			'url_excel_jurnal_pembelian2' => site_url('Tbl_pembelian/excel_jurnal_pembelian2'),
			'url_compare_jurnal_pembelian_run' => site_url('tbl_pembelian/ajax_compare_jurnal_pembelian_manual_online'),
			'url_compare_jurnal_pembelian_excel' => site_url('tbl_pembelian/excel_compare_jurnal_pembelian_manual_online'),
			'url_compare_jurnal_pembelian_excel_all' => site_url('tbl_pembelian/excel_compare_jurnal_pembelian_all'),
			'url_compare_jurnal_pembelian_import_csv' => site_url('tbl_pembelian/ajax_compare_import_csv_jurnal_pembelian'),
			'url_compare_jurnal_pembelian_check_csv' => site_url('tbl_pembelian/ajax_compare_check_csv_jurnal_pembelian'),
			'url_compare_jurnal_pembelian_validate_csv' => site_url('tbl_pembelian/ajax_compare_validate_csv_jurnal_pembelian'),
			'url_compare_jurnal_pembelian_tabel_list' => site_url('tbl_pembelian/ajax_compare_tabel_list_jurnal_pembelian'),
			'url_compare_jurnal_pembelian_tabel_preview' => site_url('tbl_pembelian/ajax_compare_tabel_preview_jurnal_pembelian'),
		);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list__jurnal_pembelian', $data);
	}

	public function ajax_bb_modal_jurnal_pembelian()
	{
		$this->load->helper('buku_besar_list');
		$parsed = buku_besar_parse_bulan_ns($this->input->post('bulan_ns', TRUE));
		$jurnal = $this->_build_jurnal_pembelian2_view_rows($parsed['month'], $parsed['year']);
		$sys_kode_akun_list = $this->db->query('SELECT kode_akun, nama_akun FROM sys_kode_akun ORDER BY kode_akun ASC')->result();
		$spop_kode_akun_stats = $this->_jurnal_pembelian2_spop_kode_akun_stats($jurnal['rows']);
		$data = array(
			'jurnal_pembelian2_rows' => $jurnal['rows'],
			'jurnal_pembelian2_totals' => $jurnal['totals'],
			'jurnal_pembelian2_spop_stats' => $spop_kode_akun_stats,
			'bulan_ns_selected' => sprintf('%04d-%02d', (int) $parsed['year'], (int) $parsed['month']),
			'bulan_label' => buku_besar_bulan_teks($parsed['month']) . ' ' . $parsed['year'],
			'sys_kode_akun_list' => $sys_kode_akun_list,
			'url_jurnal_pembelian2_update_kode_akun' => site_url('Tbl_pembelian/ajax_jurnal_pembelian2_update_kode_akun'),
			'url_jurnal_pembelian2_detail_kode_akun' => site_url('Tbl_pembelian/ajax_jurnal_pembelian2_detail_kode_akun'),
			'url_excel_jurnal_pembelian2' => site_url('Tbl_pembelian/excel_jurnal_pembelian2'),
		);
		$this->load->view('anekadharma/buku_besar/partials/modal_jurnal_pembelian', $data);
	}

	public function ajax_jurnal_pembelian2_update_kode_akun()
	{
		$this->output->set_content_type('application/json');

		$spop = trim((string) $this->input->post('spop', TRUE));
		$uuid_supplier = trim((string) $this->input->post('uuid_supplier', TRUE));
		$bulan_ns = trim((string) $this->input->post('bulan_ns', TRUE));
		$kode_akun = trim((string) $this->input->post('kode_akun', TRUE));

		if ($spop === '' || $uuid_supplier === '' || $bulan_ns === '' || $kode_akun === '') {
			echo json_encode(array('ok' => false, 'message' => 'SPOP, supplier, bulan, dan kode akun wajib diisi.'));
			return;
		}

		$ts = strtotime($bulan_ns . '-01');
		if ($ts === false) {
			echo json_encode(array('ok' => false, 'message' => 'Format bulan tidak valid.'));
			return;
		}

		$month_start = date('Y-m-01 00:00:00', $ts);
		$month_end = date('Y-m-t 23:59:59', $ts);

		$row_akun = $this->db->where('kode_akun', $kode_akun)->get('sys_kode_akun')->row();
		if (!$row_akun) {
			echo json_encode(array('ok' => false, 'message' => 'Kode akun tidak ditemukan di sys_kode_akun.'));
			return;
		}

		$groups = $this->Tbl_pembelian_model->get_distinct_uuid_spop_by_spop_uuid_supplier_month(
			$spop,
			$uuid_supplier,
			$month_start,
			$month_end
		);
		if (empty($groups)) {
			echo json_encode(array('ok' => false, 'message' => 'Data pembelian tidak ditemukan untuk SPOP dan supplier terpilih.'));
			return;
		}

		$this->load->model('Buku_besar_model');
		$updated_spop = 0;

		foreach ($groups as $group) {
			$uuid_spop = isset($group->uuid_spop) ? $group->uuid_spop : '';
			if ($uuid_spop === '') {
				continue;
			}

			$GET_TOTAL_PEMBELIAN = isset($group->total_pembelian) ? (float) $group->total_pembelian : 0;
			$GET_tanggal_pembelian = isset($group->tgl_po) ? date('Y-m-d', strtotime($group->tgl_po)) : date('Y-m-d', $ts);
			$GET_SPOP_pembelian = $spop;
			$GET_Supplier = isset($group->supplier_nama) ? $group->supplier_nama : '';
			$kode_pl = isset($group->kode_pl) ? $group->kode_pl : '';
			$kode_bb = isset($group->kode_bb) ? $group->kode_bb : '';
			$GET_ID_buku_besar = isset($group->id_buku_besar) ? (int) $group->id_buku_besar : 0;

			$data_debet = array(
				'tanggal' => $GET_tanggal_pembelian,
				'kode_akun' => $kode_akun,
				'nama_akun' => $row_akun->nama_akun,
				'source' => 'pembelian',
				'uuid_spop' => $uuid_spop,
				'spop' => $GET_SPOP_pembelian,
				'supplier' => $GET_Supplier,
				'keterangan' => 'Pembelian UUID SPOP' . $uuid_spop . ' SPOP: ' . $GET_SPOP_pembelian . ' ' . $kode_bb,
				'pl' => $kode_pl,
				'kode' => $kode_bb,
				'debet' => $GET_TOTAL_PEMBELIAN,
			);

			if ($GET_ID_buku_besar > 0) {
				$this->Buku_besar_model->update($GET_ID_buku_besar, $data_debet);
			} else {
				$GET_ID_buku_besar = $this->Buku_besar_model->insert($data_debet);
			}

			$this->db->where('kode_akun', 21101);
			$this->db->where('uuid_spop', $uuid_spop);
			$row_kredit = $this->db->get('buku_besar')->row();

			$row_akun_21101 = $this->db->where('kode_akun', 21101)->get('sys_kode_akun')->row();
			$nama_akun_21101 = $row_akun_21101 ? $row_akun_21101->nama_akun : '21101-UU';

			$data_kredit = array(
				'tanggal' => $GET_tanggal_pembelian,
				'kode_akun' => 21101,
				'nama_akun' => $nama_akun_21101,
				'source' => 'pembelian',
				'uuid_spop' => $uuid_spop,
				'spop' => $GET_SPOP_pembelian,
				'supplier' => $GET_Supplier,
				'keterangan' => 'Pembelian UUID SPOP' . $uuid_spop . ' SPOP: ' . $GET_SPOP_pembelian . ' ' . $kode_bb,
				'pl' => $kode_pl,
				'kode' => $kode_bb,
				'kredit' => $GET_TOTAL_PEMBELIAN,
			);

			if ($row_kredit) {
				$this->Buku_besar_model->update($row_kredit->id, $data_kredit);
			} else {
				$this->Buku_besar_model->insert($data_kredit);
			}

			$this->Tbl_pembelian_model->update_statuslu_per_spop_tgl_po($uuid_spop, $GET_tanggal_pembelian, array(
				'kode_akun' => $kode_akun,
				'kode_pl' => $kode_pl,
				'kode_bb' => $kode_bb,
				'id_buku_besar' => $GET_ID_buku_besar,
			));
			$updated_spop++;
		}

		$this->Tbl_pembelian_model->update_kode_akun_by_spop_uuid_supplier_month(
			$spop,
			$uuid_supplier,
			$month_start,
			$month_end,
			array(
				'kode_akun' => $kode_akun,
			)
		);

		echo json_encode(array(
			'ok' => true,
			'message' => 'Kode akun ' . $kode_akun . ' berhasil disimpan untuk SPOP ' . $spop . '.',
			'kode_akun' => $kode_akun,
			'nama_akun' => $row_akun->nama_akun,
			'updated_groups' => $updated_spop,
		));
	}

	public function ajax_jurnal_pembelian2_detail_kode_akun()
	{
		$this->output->set_content_type('application/json');

		$spop = trim((string) $this->input->post('spop', TRUE));
		$uuid_supplier = trim((string) $this->input->post('uuid_supplier', TRUE));
		$bulan_ns = trim((string) $this->input->post('bulan_ns', TRUE));

		if ($spop === '' || $uuid_supplier === '' || $bulan_ns === '') {
			echo json_encode(array('ok' => false, 'message' => 'SPOP, supplier, dan bulan wajib diisi.'));
			return;
		}

		$ts = strtotime($bulan_ns . '-01');
		if ($ts === false) {
			echo json_encode(array('ok' => false, 'message' => 'Format bulan tidak valid.'));
			return;
		}

		$month_start = date('Y-m-01 00:00:00', $ts);
		$month_end = date('Y-m-t 23:59:59', $ts);

		$detail_rows = $this->Tbl_pembelian_model->get_jurnal_pembelian2_detail_by_spop_supplier_month(
			$spop,
			$uuid_supplier,
			$month_start,
			$month_end
		);

		if (empty($detail_rows)) {
			echo json_encode(array('ok' => false, 'message' => 'Detail pembelian tidak ditemukan.'));
			return;
		}

		$rows = array();
		$grand_total = 0;
		foreach ($detail_rows as $row) {
			$jumlah = isset($row->jumlah) ? (float) $row->jumlah : 0;
			$harga_satuan = isset($row->harga_satuan) ? (float) $row->harga_satuan : 0;
			$harga_total = isset($row->harga_total) && $row->harga_total !== null && $row->harga_total !== ''
				? (float) $row->harga_total
				: ($jumlah * $harga_satuan);
			$grand_total += $harga_total;

			$konsumen = isset($row->konsumen) ? trim((string) $row->konsumen) : '';
			$kode_pl = isset($row->kode_pl) ? trim((string) $row->kode_pl) : '';
			$unit_konsumen = $konsumen;
			if ($kode_pl !== '' && $konsumen !== '') {
				$unit_konsumen = $kode_pl . ' / ' . $konsumen;
			} elseif ($kode_pl !== '') {
				$unit_konsumen = $kode_pl;
			}

			$rows[] = array(
				'tgl_po' => isset($row->tgl_po) ? date('d-m-Y', strtotime($row->tgl_po)) : '',
				'supplier_nama' => isset($row->supplier_nama) ? $row->supplier_nama : '',
				'unit_konsumen' => $unit_konsumen,
				'kode_barang' => isset($row->kode_barang) ? $row->kode_barang : '',
				'nama_barang' => isset($row->uraian) ? $row->uraian : '',
				'jumlah' => $jumlah,
				'jumlah_fmt' => number_format($jumlah, 0, ',', '.'),
				'harga_satuan' => $harga_satuan,
				'harga_satuan_fmt' => number_format($harga_satuan, 2, ',', '.'),
				'harga_total' => $harga_total,
				'harga_total_fmt' => number_format($harga_total, 2, ',', '.'),
				'status_lunas' => $this->_jurnal_pembelian2_format_status_lunas(isset($row->statuslu) ? $row->statuslu : ''),
			);
		}

		echo json_encode(array(
			'ok' => true,
			'rows' => $rows,
			'grand_total_fmt' => number_format($grand_total, 2, ',', '.'),
		));
	}

	private function _jurnal_pembelian2_format_status_lunas($statuslu)
	{
		$status = strtoupper(trim((string) $statuslu));
		if ($status === 'L' || $status === 'LUNAS') {
			return 'Lunas';
		}
		if ($status === 'U' || $status === 'HUTANG') {
			return 'Hutang';
		}

		return trim((string) $statuslu) !== '' ? trim((string) $statuslu) : '-';
	}

	private function _build_jurnal_pembelian2_view_rows($month_selected, $year_selected)
	{
		$month_selected = (int) $month_selected;
		$year_selected = (int) $year_selected;
		$month_start = sprintf('%04d-%02d-01 00:00:00', $year_selected, $month_selected);

		$groups = $this->Tbl_pembelian_model->get_jurnal_pembelian2_group_rows_by_month($month_selected, $year_selected);
		$rows = array();
		$no = 0;
		$current_pl = null;
		$pl_debet = 0;
		$pl_kredit = 0;
		$total_debet = 0;
		$total_kredit = 0;
		$pl_names = $this->_excel_jurnal_pembelian2_pl_name_map();
		$kode_akun_cache = array();
		$nama_akun_cache = array();

		foreach ($groups as $group) {
			$kode_pl = isset($group->kode_pl) ? trim((string) $group->kode_pl) : '';

			if ($current_pl !== null && $kode_pl !== $current_pl) {
				$rows[] = $this->_jurnal_pembelian2_make_pl_total_row(++$no, $current_pl, $pl_names, $pl_debet, $pl_kredit);
				$total_debet += $pl_debet;
				$total_kredit += $pl_kredit;
				$pl_debet = 0;
				$pl_kredit = 0;
			}
			$current_pl = $kode_pl;

			$kode_akun = isset($group->kode_akun) ? trim((string) $group->kode_akun) : '';
			$kode_akun_inherited = false;
			if ($kode_akun === '') {
				$fallback = $this->Tbl_pembelian_model->get_kode_akun_fallback_by_uuid_supplier(
					isset($group->uuid_supplier) ? $group->uuid_supplier : '',
					$month_start
				);
				if ($fallback && trim((string) $fallback->kode_akun) !== '') {
					$kode_akun = trim((string) $fallback->kode_akun);
					$kode_akun_inherited = true;
				}
			}

			$nama_akun = '';
			if ($kode_akun !== '') {
				if (!isset($nama_akun_cache[$kode_akun])) {
					$row_akun = $this->db->where('kode_akun', $kode_akun)->get('sys_kode_akun')->row();
					$nama_akun_cache[$kode_akun] = $row_akun ? $row_akun->nama_akun : '';
				}
				$nama_akun = $nama_akun_cache[$kode_akun];
			}

			$debet = isset($group->total_pembelian) ? (float) $group->total_pembelian : 0;
			$kredit = $debet;
			$uuid_spop = isset($group->uuid_spop) ? $group->uuid_spop : '';
			if ($uuid_spop !== '') {
				$this->db->select('kredit');
				$this->db->where('kode_akun', 21101);
				$this->db->where('uuid_spop', $uuid_spop);
				$row_kredit = $this->db->get('buku_besar')->row();
				if ($row_kredit && (float) $row_kredit->kredit > 0) {
					$kredit = (float) $row_kredit->kredit;
				}
			}

			$pl_debet += $debet;
			$pl_kredit += $kredit;

			$unit_konsumen = isset($group->unit_konsumen) ? trim((string) $group->unit_konsumen) : '';
			$nama_barang_list = isset($group->nama_barang_list) ? trim((string) $group->nama_barang_list) : '';
			$nama_pl = isset($pl_names[$kode_pl]) ? trim((string) $pl_names[$kode_pl]) : '';
			$unit_parts = array();
			if ($kode_pl !== '') {
				$unit_parts[] = $kode_pl;
			}
			if ($nama_pl !== '' && strcasecmp($nama_pl, $kode_pl) !== 0) {
				$unit_parts[] = $nama_pl;
			}
			if ($unit_konsumen !== '') {
				$unit_parts[] = $unit_konsumen;
			}
			$unit_label = implode(' | ', array_unique($unit_parts));

			$rows[] = array(
				'type' => 'data',
				'no' => ++$no,
				'tanggal' => isset($group->tanggal) ? date('d-m-Y', strtotime($group->tanggal)) : '',
				'spop' => isset($group->spop) ? $group->spop : '',
				'kode_pl' => $kode_pl,
				'unit' => $unit_label,
				'nama_barang' => $nama_barang_list,
				'supplier' => isset($group->supplier_nama) ? $group->supplier_nama : '',
				'uuid_supplier' => isset($group->uuid_supplier) ? $group->uuid_supplier : '',
				'uuid_spop' => $uuid_spop,
				'kode_akun' => $kode_akun,
				'kode_akun_inherited' => $kode_akun_inherited,
				'nama_akun' => $nama_akun,
				'debet' => $debet,
				'kredit' => $kredit,
				'is_total' => false,
			);
		}

		if ($current_pl !== null) {
			$rows[] = $this->_jurnal_pembelian2_make_pl_total_row(++$no, $current_pl, $pl_names, $pl_debet, $pl_kredit);
			$total_debet += $pl_debet;
			$total_kredit += $pl_kredit;
		}

		return array(
			'rows' => $rows,
			'totals' => array(
				'debet' => $total_debet,
				'kredit' => $total_kredit,
			),
		);
	}

	private function _jurnal_pembelian2_make_pl_total_row($no, $kode_pl, $pl_names, $debet, $kredit)
	{
		$nama_pl = isset($pl_names[$kode_pl]) ? $pl_names[$kode_pl] : $kode_pl;

		return array(
			'type' => 'pl_total',
			'no' => $no,
			'tanggal' => '',
			'spop' => '',
			'kode_pl' => $kode_pl,
			'supplier' => 'Total Pembelian Unit ' . $this->_jurnal_pembelian2_normalize_pl_nama($nama_pl),
			'uuid_supplier' => '',
			'uuid_spop' => '',
			'kode_akun' => '',
			'kode_akun_inherited' => false,
			'nama_akun' => '',
			'debet' => $debet,
			'kredit' => $kredit,
			'is_total' => true,
		);
	}

	private function _get_jurnal_pembelian2_rows($month_selected, $year_selected)
	{
		$GET_Source = "pembelian";
		$sql = "SELECT * FROM `buku_besar` WHERE MONTH(`tanggal`)=$month_selected AND YEAR(`tanggal`)=$year_selected AND `source`='$GET_Source'  ORDER BY `pl`,`tanggal`,`id`";
		return $this->db->query($sql)->result();
	}

	private function _bulan_indonesia($angka_bulan)
	{
		$daftar = array(
			1 => 'Januari',
			2 => 'Februari',
			3 => 'Maret',
			4 => 'April',
			5 => 'Mei',
			6 => 'Juni',
			7 => 'Juli',
			8 => 'Agustus',
			9 => 'September',
			10 => 'Oktober',
			11 => 'November',
			12 => 'Desember',
		);
		return isset($daftar[(int) $angka_bulan]) ? $daftar[(int) $angka_bulan] : '';
	}

	public function excel_jurnal_pembelian2()
	{
		$this->load->helper('exportexcel');

		$Get_bulan_ns = trim((string) $this->input->get('bulan_ns', TRUE));
		if ($Get_bulan_ns === '') {
			$Get_bulan_ns = trim((string) $this->input->post('bulan_ns', TRUE));
		}
		if ($Get_bulan_ns === '') {
			$Get_bulan_ns = trim((string) $this->session->userdata('jurnal_pembelian2_bulan_ns'));
		}
		if ($Get_bulan_ns === '') {
			$Get_bulan_ns = date('Y-m');
		}

		$search_filter = trim((string) $this->input->get('search_spop', TRUE));
		if ($search_filter === '') {
			$search_filter = trim((string) $this->input->post('search_spop', TRUE));
		}
		if ($search_filter === '') {
			$search_filter = trim((string) $this->input->get('search_text', TRUE));
		}
		if ($search_filter === '') {
			$search_filter = trim((string) $this->input->post('search_text', TRUE));
		}
		if ($search_filter === '') {
			$search_filter = trim((string) $this->input->get('search', TRUE));
		}
		if ($search_filter === '') {
			$search_filter = trim((string) $this->input->post('search', TRUE));
		}

		$search_field = trim((string) $this->input->get('search_field', TRUE));
		if ($search_field === '') {
			$search_field = trim((string) $this->input->post('search_field', TRUE));
		}
		if ($search_field === '') {
			$search_field = 'semua';
		}

		$Get_month_selected = date("m", strtotime($Get_bulan_ns . "-01"));
		$Get_YEAR_selected = date("Y", strtotime($Get_bulan_ns . "-01"));
		$jurnal_data = $this->_build_jurnal_pembelian2_view_rows($Get_month_selected, $Get_YEAR_selected);
		$export_rows = $this->_jurnal_pembelian2_filter_rows_for_export($jurnal_data['rows'], $search_filter, $search_field);

		$namaFile = "jurnal_pembelian_" . $Get_bulan_ns;
		if ($search_filter !== '') {
			$namaFile .= '_filter';
		}
		$namaFile .= '.xlsx';

		$tablehead_row1 = 2;
		$tablehead_row2 = 3;
		$tablebody = 4;

		$style_header = 6;
		$style_border = 3;
		$style_total_label = 7;
		$style_total_amount = 8;

		excel_prepare_download($namaFile);
		xlsBOF();

		$bulan_tahun_label = $this->_bulan_indonesia((int) $Get_month_selected) . ' ' . $Get_YEAR_selected;
		$this->_excel_jurnal_pembelian2_write_merged_title_row(0, 'JURNAL PEMBELIAN', 2);
		$title_row2 = 'Jurnal Pembelian Bulan ' . $bulan_tahun_label;
		if ($search_filter !== '') {
			$field_label = 'SPOP';
			if ($search_field === 'semua' || $search_field === 'all') {
				$field_label = 'Semua';
			} elseif ($search_field === 'supplier') {
				$field_label = 'SUPPLIER';
			} elseif ($search_field === 'unit') {
				$field_label = 'Unit';
			} elseif ($search_field === 'kode_akun') {
				$field_label = 'Kode Akun';
			} elseif ($search_field === 'rekening') {
				$field_label = 'Rekening';
			}
			$title_row2 .= ' (Filter ' . $field_label . ': ' . $search_filter . ')';
		}
		$this->_excel_jurnal_pembelian2_write_merged_title_row(1, $title_row2, 0);

		$this->_excel_jurnal_pembelian2_write_table_header($tablehead_row1, $tablehead_row2, $style_header);

		$pl_names = $this->_excel_jurnal_pembelian2_pl_name_map();
		$grand_debet = 0;
		$grand_kredit = 0;

		foreach ($export_rows as $row) {
			if (!empty($row['is_grand_total'])) {
				$this->_excel_jurnal_pembelian2_write_grand_total_row(
					$tablebody,
					$row['debet'],
					$row['kredit'],
					$style_total_label,
					$style_total_amount
				);
				$tablebody++;
				continue;
			}

			if (!empty($row['is_total'])) {
				$this->_excel_jurnal_pembelian2_write_pl_total_row(
					$tablebody,
					$pl_names,
					$row['kode_pl'],
					$row['debet'],
					$row['kredit'],
					$style_total_label,
					$style_total_amount
				);
				$tablebody++;
				continue;
			}

			$this->_excel_jurnal_pembelian2_write_view_data_row(
				$tablebody,
				$row['no'],
				$row,
				$style_border,
				$style_total_amount
			);
			$tablebody++;
			$grand_debet += (float) $row['debet'];
			$grand_kredit += (float) $row['kredit'];
		}

		if ($search_filter !== '' && !empty($export_rows)) {
			$has_grand = false;
			foreach ($export_rows as $row) {
				if (!empty($row['is_grand_total'])) {
					$has_grand = true;
					break;
				}
			}
			if (!$has_grand) {
				$this->_excel_jurnal_pembelian2_write_grand_total_row(
					$tablebody,
					$grand_debet,
					$grand_kredit,
					$style_total_label,
					$style_total_amount
				);
			}
		}

		xlsEOF();
		exit();
	}

	private function _jurnal_pembelian2_spop_kode_akun_stats($rows)
	{
		$sudah = 0;
		$belum = 0;

		foreach ($rows as $row) {
			if (!empty($row['is_total'])) {
				continue;
			}

			$kode_akun = isset($row['kode_akun']) ? trim((string) $row['kode_akun']) : '';
			if ($kode_akun !== '') {
				$sudah++;
			} else {
				$belum++;
			}
		}

		return array(
			'sudah' => $sudah,
			'belum' => $belum,
			'total' => $sudah + $belum,
		);
	}

	private function _jurnal_pembelian2_row_search_text($row)
	{
		$parts = array(
			isset($row['no']) ? (string) $row['no'] : '',
			isset($row['tanggal']) ? (string) $row['tanggal'] : '',
			isset($row['spop']) ? (string) $row['spop'] : '',
			isset($row['kode_pl']) ? (string) $row['kode_pl'] : '',
			isset($row['unit']) ? (string) $row['unit'] : '',
			isset($row['supplier']) ? (string) $row['supplier'] : '',
			isset($row['kode_akun']) ? (string) $row['kode_akun'] : '',
			isset($row['nama_akun']) ? (string) $row['nama_akun'] : '',
			number_format((float) (isset($row['debet']) ? $row['debet'] : 0), 2, ',', '.'),
			number_format((float) (isset($row['kredit']) ? $row['kredit'] : 0), 2, ',', '.'),
		);

		return strtolower(implode(' ', $parts));
	}

	private function _jurnal_pembelian2_row_matches_search($row, $search)
	{
		$search = trim((string) $search);
		if ($search === '') {
			return true;
		}

		return strpos($this->_jurnal_pembelian2_row_search_text($row), strtolower($search)) !== false;
	}

	private function _jurnal_pembelian2_row_matches_field_search($row, $field, $search_text)
	{
		$search_text = trim((string) $search_text);
		if ($search_text === '') {
			return true;
		}

		if (!empty($row['is_total'])) {
			return false;
		}

		$field = trim((string) $field);
		if ($field === 'semua' || $field === 'all') {
			return $this->_jurnal_pembelian2_row_matches_search($row, $search_text);
		}

		$haystack = '';
		if ($field === 'supplier') {
			$haystack = isset($row['supplier']) ? (string) $row['supplier'] : '';
		} elseif ($field === 'unit') {
			$haystack = isset($row['unit']) ? (string) $row['unit'] : '';
			if ($haystack === '' && isset($row['kode_pl'])) {
				$haystack = (string) $row['kode_pl'];
			}
		} elseif ($field === 'kode_akun') {
			$haystack = isset($row['kode_akun']) ? (string) $row['kode_akun'] : '';
		} elseif ($field === 'rekening') {
			$haystack = isset($row['nama_akun']) ? (string) $row['nama_akun'] : '';
		} else {
			$haystack = isset($row['spop']) ? (string) $row['spop'] : '';
		}

		return stripos($haystack, $search_text) !== false;
	}

	private function _jurnal_pembelian2_row_matches_spop_search($row, $search_spop)
	{
		return $this->_jurnal_pembelian2_row_matches_field_search($row, 'spop', $search_spop);
	}

	private function _jurnal_pembelian2_filter_rows_for_export($rows, $search, $search_field = 'semua')
	{
		$search = trim((string) $search);
		$search_field = trim((string) $search_field);
		if ($search_field === '') {
			$search_field = 'semua';
		}
		if ($search === '') {
			$grand_debet = 0;
			$grand_kredit = 0;
			foreach ($rows as $row) {
				if (!empty($row['is_total'])) {
					continue;
				}
				$grand_debet += (float) $row['debet'];
				$grand_kredit += (float) $row['kredit'];
			}

			$export_rows = $rows;
			$export_rows[] = array(
				'is_total' => true,
				'is_grand_total' => true,
				'debet' => $grand_debet,
				'kredit' => $grand_kredit,
			);
			return $export_rows;
		}

		$filtered = array();
		$grand_debet = 0;
		$grand_kredit = 0;

		foreach ($rows as $row) {
			if (!empty($row['is_total'])) {
				continue;
			}
			if (!$this->_jurnal_pembelian2_row_matches_field_search($row, $search_field, $search)) {
				continue;
			}

			$filtered[] = $row;
			$grand_debet += (float) $row['debet'];
			$grand_kredit += (float) $row['kredit'];
		}

		if (!empty($filtered)) {
			$filtered[] = array(
				'is_total' => true,
				'is_grand_total' => true,
				'debet' => $grand_debet,
				'kredit' => $grand_kredit,
			);
		}

		return $filtered;
	}

	private function _jurnal_pembelian2_normalize_pl_nama($nama_pl)
	{
		$nama = trim((string) $nama_pl);
		if ($nama !== '' && preg_match('/^perdagangan\s+umum\s*\(/iu', $nama)) {
			return 'perdagangan umum';
		}
		return $nama;
	}

	private function _excel_jurnal_pembelian2_write_merged_title_row($row, $text, $styleIndex, $colStart = 0, $colEnd = 8)
	{
		xlsWriteCellStyle($row, $colStart, $text, $styleIndex);
		xlsAddMerge($row, $colStart, $row, $colEnd);
		for ($col = $colStart + 1; $col <= $colEnd; $col++) {
			xlsWriteCellStyle($row, $col, '', $styleIndex);
		}
	}

	private function _excel_jurnal_pembelian2_pl_name_map()
	{
		$pl_names = array();
		foreach ($this->db->get('sys_kode_pl')->result() as $pl_row) {
			$nama = '';
			if (!empty($pl_row->nama_akun)) {
				$nama = $pl_row->nama_akun;
			} elseif (!empty($pl_row->keterangan)) {
				$nama = $pl_row->keterangan;
			}
			$pl_names[$pl_row->kode_pl] = $this->_jurnal_pembelian2_normalize_pl_nama($nama);
		}
		return $pl_names;
	}

	private function _excel_jurnal_pembelian2_format_amount($value)
	{
		return number_format((float) $value, 2, ',', '.');
	}

	private function _excel_jurnal_pembelian2_write_table_header($rowStart, $rowEnd, $style)
	{
		$single_headers = array('No', 'TANGGAL', 'No. SPOP', 'PL', 'SUPPLIER');
		foreach ($single_headers as $col => $label) {
			xlsWriteCellStyle($rowStart, $col, $label, $style);
			xlsAddMerge($rowStart, $col, $rowEnd, $col);
			xlsWriteCellStyle($rowEnd, $col, '', $style);
		}

		xlsWriteCellStyle($rowStart, 5, 'Debit', $style);
		xlsAddMerge($rowStart, 5, $rowStart, 7);
		xlsWriteCellStyle($rowStart, 6, '', $style);
		xlsWriteCellStyle($rowStart, 7, '', $style);

		xlsWriteCellStyle($rowEnd, 5, 'No. Rek', $style);
		xlsWriteCellStyle($rowEnd, 6, 'Rekening', $style);
		xlsWriteCellStyle($rowEnd, 7, 'Jumlah', $style);

		xlsWriteCellStyle($rowStart, 8, 'Kredit', $style);
		xlsWriteCellStyle($rowEnd, 8, '21101- UU', $style);
	}

	private function _excel_jurnal_pembelian2_write_data_row($row, $nomor, $list_data, $nilai_kredit_21101, $style_border, $style_amount)
	{
		xlsWriteCellStyle($row, 0, (string) $nomor, $style_border);
		xlsWriteCellStyle($row, 1, date("d-m-Y", strtotime($list_data->tanggal)), $style_border);
		xlsWriteCellStyle($row, 2, (string) $list_data->spop, $style_border);
		xlsWriteCellStyle($row, 3, (string) $list_data->pl, $style_border);
		xlsWriteCellStyle($row, 4, (string) $list_data->supplier, $style_border);
		xlsWriteCellStyle($row, 5, (string) $list_data->kode_akun, $style_border);
		xlsWriteCellStyle($row, 6, (string) $list_data->nama_akun, $style_border);
		xlsWriteCellStyle($row, 7, $this->_excel_jurnal_pembelian2_format_amount($list_data->debet), $style_amount);
		xlsWriteCellStyle($row, 8, $this->_excel_jurnal_pembelian2_format_amount($nilai_kredit_21101), $style_amount);
	}

	private function _excel_jurnal_pembelian2_write_view_data_row($row_index, $row, $style_border, $style_amount)
	{
		xlsWriteCellStyle($row_index, 0, (string) (isset($row['no']) ? $row['no'] : ''), $style_border);
		xlsWriteCellStyle($row_index, 1, (string) (isset($row['tanggal']) ? $row['tanggal'] : ''), $style_border);
		xlsWriteCellStyle($row_index, 2, (string) (isset($row['spop']) ? $row['spop'] : ''), $style_border);
		xlsWriteCellStyle($row_index, 3, (string) (isset($row['kode_pl']) ? $row['kode_pl'] : ''), $style_border);
		xlsWriteCellStyle($row_index, 4, (string) (isset($row['supplier']) ? $row['supplier'] : ''), $style_border);
		xlsWriteCellStyle($row_index, 5, (string) (isset($row['kode_akun']) ? $row['kode_akun'] : ''), $style_border);
		xlsWriteCellStyle($row_index, 6, (string) (isset($row['nama_akun']) ? $row['nama_akun'] : ''), $style_border);
		xlsWriteCellStyle($row_index, 7, $this->_excel_jurnal_pembelian2_format_amount(isset($row['debet']) ? $row['debet'] : 0), $style_amount);
		xlsWriteCellStyle($row_index, 8, $this->_excel_jurnal_pembelian2_format_amount(isset($row['kredit']) ? $row['kredit'] : 0), $style_amount);
	}

	private function _excel_jurnal_pembelian2_write_pl_total_row($row, $pl_names, $kode_pl, $total_debet, $total_kredit, $style_label, $style_amount)
	{
		$nama_pl = isset($pl_names[$kode_pl]) ? $pl_names[$kode_pl] : $kode_pl;
		$label = 'Total Pembelian Unit ' . $nama_pl;

		xlsWriteCellStyle($row, 0, $label, $style_label);
		xlsAddMerge($row, 0, $row, 6);
		for ($col = 1; $col <= 6; $col++) {
			xlsWriteCellStyle($row, $col, '', $style_label);
		}
		xlsWriteCellStyle($row, 7, $this->_excel_jurnal_pembelian2_format_amount($total_debet), $style_amount);
		xlsWriteCellStyle($row, 8, $this->_excel_jurnal_pembelian2_format_amount($total_kredit), $style_amount);
	}

	private function _excel_jurnal_pembelian2_write_grand_total_row($row, $total_debet, $total_kredit, $style_label, $style_amount)
	{
		xlsWriteCellStyle($row, 0, 'TOTAL', $style_label);
		xlsAddMerge($row, 0, $row, 6);
		for ($col = 1; $col <= 6; $col++) {
			xlsWriteCellStyle($row, $col, '', $style_label);
		}
		xlsWriteCellStyle($row, 7, $this->_excel_jurnal_pembelian2_format_amount($total_debet), $style_amount);
		xlsWriteCellStyle($row, 8, $this->_excel_jurnal_pembelian2_format_amount($total_kredit), $style_amount);
	}

	public function jurnal_pembelian2_cekBelumAdaKodeAkun()
	{
		$Tbl_pembelian = $this->Tbl_pembelian_model->get_all();
		$start = 0;
		$data = array(
			'Tbl_pembelian_data' => $Tbl_pembelian,
			'start' => $start,
		);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list_jurnal', $data);
	}

	public function input_kode_akun($uuid_spop = null, $Tgl_PO = null)
	{
		// print_r("input_kode_akun");
		// print_r("<br/>");
		// print_r($uuid_spop);
		// die;

		// Update field kode_akun by spop ==> open form input kode akun

		$data_per_uuidspop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		if (!$data_per_uuidspop) {
			show_404();
		}

		$Get_tgl_po = $this->_resolve_tgl_po_kode_akun_pembelian($Tgl_PO, $data_per_uuidspop);
		$Tbl_pembelian = $this->Tbl_pembelian_model->get_by_spop_and_tgl_po($data_per_uuidspop->spop, $Get_tgl_po);

		// SELECT `status_spop` FROM `tbl_pembelian` WHERE `uuid_spop`="53d056417ed111ef95300021ccc9061e";



		$search_filter = trim((string) $this->input->get('search_filter', TRUE));
		$action_url = $this->_build_kode_akun_pembelian_action_url('update_kode_akun', $uuid_spop, $Get_tgl_po, $search_filter);

		// $start = 0;
		$data = array(
			'Tbl_pembelian_data' => $Tbl_pembelian,
			'spop' => $data_per_uuidspop->spop,
			'tgl_po' => $Get_tgl_po,
			'action' => $action_url,
			'button' => 'Simpan Kode AKun',
			// 'start' => $start,
		);
		// print_r($data);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list_per_spop_kode_akun', $data);
	}

	public function update_kode_akun($uuid_spop = null, $Tgl_PO = null)
	{
		// print_r("update_kode_akun");
		// die;


		// ================NOTE INPUT KE BUKU BESAR ==================

		// Berarti di form input kode akun pembelian ini:

		// 	pilihan kode akun tetap 1 saja , tinggal nanti pilih :
		// 	11501 - persediaan 
		// 	atau 
		// 	51101 - BPP

		// 	dan ketika di simpan,
		// 	maka debitnya : 11501 atau 51101 DAN kreditnya otomatis 21101

		// ================END OF NOTE INPUT KE BUKU BESAR ==================

		// Cek data di buku_besar
		$data_per_uuidspop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		if (!$data_per_uuidspop) {
			show_404();
		}
		$Get_tgl_po = $this->_resolve_tgl_po_kode_akun_pembelian($Tgl_PO, $data_per_uuidspop);
		$data_Pembelian_by_uuid_spop = $this->Tbl_pembelian_model->get_by_uuid_spop_and_tgl_po_ALL_result($uuid_spop, $Get_tgl_po);

		// print_r($uuid_spop);
		// print_r("<br/>");
		// print_r($data_Pembelian_by_uuid_spop);
		// print_r("<br/>");
		// print_r("<br/>");
		// // print_r("<br/>");

		// GET id_buku_besar , jika belum ada maka insert , jika sudah ada maka update di 

		$GET_TOTAL_PEMBELIAN = 0;

		foreach ($data_Pembelian_by_uuid_spop as $list_data) {

			// Tanggal
			if ($GET_tanggal_pembelian) {
			} else {
				$GET_tanggal_pembelian = $list_data->tgl_po;
			}

			// SPOP
			if ($GET_SPOP_pembelian) {
			} else {
				$GET_SPOP_pembelian = $list_data->spop;
			}

			$GET_Supplier = $list_data->supplier_nama;

			// TOTAL PEMBELIAN
			$GET_TOTAL_PEMBELIAN = $GET_TOTAL_PEMBELIAN + $list_data->harga_total;

			// ID BUKU BESAR
			if ($GET_ID_buku_besar) {
			} else {

				$GET_ID_buku_besar = $list_data->id_buku_besar;
			}
		}


		// print_r($list_data->id_buku_besar);
		// print_r("<br/>");
		// die;

		if ($list_data->id_buku_besar or $list_data->id_buku_besar > 0) {
			// print_r("ada ID");
			// proses update di tabel buku besar

			// KODE AKUN PILIHAN DARI FORM INPUT -----------------------------------------------------------------------

			$Get_kode_akun = $this->input->post('kode_akun', TRUE);
			$this->db->where('kode_akun', $Get_kode_akun);
			$GET_DATA_sys_kode_akun = $this->db->get('sys_kode_akun')->row()->nama_akun;
			// print_r("Update data");
			// print_r("<br/>");

			$data = array(
				// 'uuid_buku_besar' => $this->input->post('uuid_buku_besar', TRUE),
				'tanggal' => $GET_tanggal_pembelian,
				'kode_akun' => $this->input->post('kode_akun', TRUE),
				'nama_akun' => $GET_DATA_sys_kode_akun,
				'source' => "pembelian",
				'uuid_spop' => $uuid_spop,
				'spop' => $GET_SPOP_pembelian,
				'supplier' => $GET_Supplier,
				'keterangan' => "Pembelian UUID SPOP" . $uuid_spop . " SPOP: " . $GET_SPOP_pembelian . " " . $this->input->post('kode_bb', TRUE),
				'pl' => $this->input->post('kode_pl', TRUE),
				'kode' => $this->input->post('kode_bb', TRUE),
				'debet' => $GET_TOTAL_PEMBELIAN,
				// 'kredit' => $GET_TOTAL_PEMBELIAN,
				// 'saldo' => $this->input->post('saldo', TRUE),
			);

			// print_r($data);
			// print_r("<br/>");
			// print_r("<br/>");
			// print_r("<br/>");
			// die;

			$this->Buku_besar_model->update($GET_ID_buku_besar, $data);


			// KODE AKUN 21101-UU -----------------------------------------------------------------------


			$Get_kode_akun = 21101;
			$this->db->where('kode_akun', $Get_kode_akun);
			$GET_DATA_sys_kode_akun = $this->db->get('sys_kode_akun')->row()->nama_akun;



			// GET ID BUKU BESAR BY UUID_SPOP DAN KODE AKUN : 21101

			$Get_kode_akun = 21101;
			$this->db->where('kode_akun', $Get_kode_akun);
			$this->db->where('uuid_spop', $uuid_spop);
			$GET_id_buku_besar_by_21101_by_uuid_spop = $this->db->get('buku_besar')->row()->id;




			$data = array(
				// 'uuid_buku_besar' => $this->input->post('uuid_buku_besar', TRUE),
				'tanggal' => $GET_tanggal_pembelian,
				'kode_akun' => 21101,
				'nama_akun' => $GET_DATA_sys_kode_akun,
				'source' => "pembelian",
				'uuid_spop' => $uuid_spop,
				'spop' => $GET_SPOP_pembelian,
				'supplier' => $GET_Supplier,
				'keterangan' => "Pembelian UUID SPOP" . $uuid_spop . " SPOP: " . $GET_SPOP_pembelian . " " . $this->input->post('kode_bb', TRUE),
				'pl' => $this->input->post('kode_pl', TRUE),
				'kode' => $this->input->post('kode_bb', TRUE),
				// 'debet' => $GET_TOTAL_PEMBELIAN,
				'kredit' => $GET_TOTAL_PEMBELIAN,
				// 'saldo' => $this->input->post('saldo', TRUE),
			);
			$this->Buku_besar_model->update($GET_id_buku_besar_by_21101_by_uuid_spop, $data);




			// UPDATE DI TABEL PEMBELIAN
			$data = array(
				'kode_akun' => $this->input->post('kode_akun', TRUE),
				'kode_pl' => $this->input->post('kode_pl', TRUE),
				'kode_bb' => $this->input->post('kode_bb', TRUE),
				// 'id_buku_besar' => $GET_id_buku_besar,
			);

			$this->Tbl_pembelian_model->update_statuslu_per_spop_tgl_po($uuid_spop, $Get_tgl_po, $data);

			// print_r($GET_ID_buku_besar);
			// print_r("<br/>");
			// print_r($data);
			// print_r("<br/>");
			// print_r("<br/>");
			// // print_r("<br/>");
			// // die;

		} else {
			// print_r("TIDAK ADA ada ID");
			// Insert data baru di tabel buku besar

			// KODE AKUN PILIHAN DI FORM-------------------------------------------------------------


			$Get_kode_akun = $this->input->post('kode_akun', TRUE);
			$this->db->where('kode_akun', $Get_kode_akun);
			$GET_DATA_sys_kode_akun = $this->db->get('sys_kode_akun')->row()->nama_akun;

			// print_r($GET_DATA_sys_kode_akun);
			// die;

			$data = array(
				// 'uuid_buku_besar' => $this->input->post('uuid_buku_besar', TRUE),
				'tanggal' => $GET_tanggal_pembelian,
				'kode_akun' => $this->input->post('kode_akun', TRUE),
				'nama_akun' => $GET_DATA_sys_kode_akun,
				'source' => "pembelian",
				'uuid_spop' => $uuid_spop,
				'spop' => $GET_SPOP_pembelian,
				'supplier' => $GET_Supplier,
				'keterangan' => "Pembelian UUID SPOP" . $uuid_spop . " SPOP: " . $GET_SPOP_pembelian . " " . $this->input->post('kode_bb', TRUE),
				'pl' => $this->input->post('kode_pl', TRUE),
				'kode' => $this->input->post('kode_bb', TRUE),
				'debet' => $GET_TOTAL_PEMBELIAN,
				// 'kredit' => $GET_TOTAL_PEMBELIAN,
				// 'saldo' => $this->input->post('saldo', TRUE),
			);

			$GET_id_buku_besar = $this->Buku_besar_model->insert($data);


			// KODE AKUN 21101-UU-----------------------------------------------------------------------

			$Get_kode_akun = 21101;
			$this->db->where('kode_akun', $Get_kode_akun);
			$GET_DATA_sys_kode_akun = $this->db->get('sys_kode_akun')->row()->nama_akun;

			// print_r($GET_DATA_sys_kode_akun);
			// die;



			$data = array(
				// 'uuid_buku_besar' => $this->input->post('uuid_buku_besar', TRUE),
				'tanggal' => $GET_tanggal_pembelian,
				'kode_akun' => 21101,
				'nama_akun' => $GET_DATA_sys_kode_akun,
				'source' => "pembelian",
				'uuid_spop' => $uuid_spop,
				'spop' => $GET_SPOP_pembelian,
				'supplier' => $GET_Supplier,
				'keterangan' => "Pembelian UUID SPOP" . $uuid_spop . " SPOP: " . $GET_SPOP_pembelian . " " . $this->input->post('kode_bb', TRUE),
				'pl' => $this->input->post('kode_pl', TRUE),
				'kode' => $this->input->post('kode_bb', TRUE),
				// 'debet' => $GET_TOTAL_PEMBELIAN,
				'kredit' => $GET_TOTAL_PEMBELIAN,
				// 'saldo' => $this->input->post('saldo', TRUE),
			);

			$this->Buku_besar_model->insert($data);


			// UPDATE DI TABEL PEMBELIAN
			$data = array(
				'kode_akun' => $this->input->post('kode_akun', TRUE),
				'kode_pl' => $this->input->post('kode_pl', TRUE),
				'kode_bb' => $this->input->post('kode_bb', TRUE),
				'id_buku_besar' => $GET_id_buku_besar,
			);

			$this->Tbl_pembelian_model->update_statuslu_per_spop_tgl_po($uuid_spop, $Get_tgl_po, $data);
		}

		// print_r("ID buku besar: ");
		// print_r($GET_id_buku_besar);
		// die;




		// Cek di tabel buku besar , jika belum ada data maka insert , jika sudah ada maka update


		$search_filter = trim((string) $this->input->get('search_filter', TRUE));
		$redirect_url = 'Tbl_pembelian/setting_kode_akun_pembelian2/?keep_filter=1';
		if ($search_filter !== '') {
			$redirect_url .= '&search_filter=' . rawurlencode($search_filter);
		}
		redirect(site_url($redirect_url));
	}

	public function ubah_kode_akun($uuid_spop = null, $Tgl_PO = null)
	{
		$search_filter = trim((string) $this->input->get('search_filter', TRUE));

		$data_per_uuidspop = $this->Tbl_pembelian_model->get_by_uuid_spop($uuid_spop);
		if (!$data_per_uuidspop) {
			show_404();
		}

		$Get_tgl_po = $this->_resolve_tgl_po_kode_akun_pembelian($Tgl_PO, $data_per_uuidspop);
		$Tbl_pembelian = $this->Tbl_pembelian_model->get_by_spop_and_tgl_po($data_per_uuidspop->spop, $Get_tgl_po);

		// SELECT `status_spop` FROM `tbl_pembelian` WHERE `uuid_spop`="53d056417ed111ef95300021ccc9061e";

		// print_r($Tbl_pembelian);
		// print_r("<br/>");
		// print_r("<br/>");

		// print_r($Tbl_pembelian->kode_akun);
		// print_r("<br/>");
		// print_r("<br/>");

		$tgl_po_awal = $Get_tgl_po . ' 00:00:00';
		$tgl_po_akhir = $Get_tgl_po . ' 23:59:59';
		$sql = "SELECT `spop`,`kode_akun`,`kode_pl`,`kode_bb` FROM `tbl_pembelian` WHERE `uuid_spop`='" . $this->db->escape_str($uuid_spop) . "' AND `tgl_po` >= '" . $this->db->escape_str($tgl_po_awal) . "' AND `tgl_po` <= '" . $this->db->escape_str($tgl_po_akhir) . "' GROUP by `uuid_spop`,`kode_akun`";

		// $this->db->query($sql)->result();
		// print_r($this->db->query($sql)->row()->kode_akun);

		$row_kode_akun = $this->db->query($sql)->row();
		$get_kode_akun = $row_kode_akun ? $row_kode_akun->kode_akun : '';
		$get_kode_pl = $row_kode_akun ? $row_kode_akun->kode_pl : '';
		$get_kode_bb = $row_kode_akun ? $row_kode_akun->kode_bb : '';
		// die;

		$start = 0;
		$action_url = $this->_build_kode_akun_pembelian_action_url('update_kode_akun', $uuid_spop, $Get_tgl_po, $search_filter);
		$data = array(
			'Tbl_pembelian_data' => $Tbl_pembelian,
			'spop' => $data_per_uuidspop->spop,
			'tgl_po' => $Get_tgl_po,
			'action' => $action_url,
			'button' => 'Update Kode AKun',
			'start' => $start,
			'get_kode_akun' => $get_kode_akun,
			'get_kode_pl' => $get_kode_pl,
			'get_kode_bb' => $get_kode_bb,
		);
		// print_r($data);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_tbl_pembelian_list_per_spop_kode_akun', $data);
	}

	private function _resolve_tgl_po_kode_akun_pembelian($Tgl_PO, $row_pembelian = null)
	{
		if ($Tgl_PO) {
			return date('Y-m-d', strtotime($Tgl_PO));
		}
		if ($row_pembelian && !empty($row_pembelian->tgl_po)) {
			return date('Y-m-d', strtotime($row_pembelian->tgl_po));
		}
		return date('Y-m-d');
	}

	private function _build_kode_akun_pembelian_action_url($method, $uuid_spop, $tgl_po, $search_filter = '')
	{
		$action_url = site_url('tbl_pembelian/' . $method . '/' . $uuid_spop . '/' . date('Y-m-d', strtotime($tgl_po)));
		if ($search_filter !== '') {
			$action_url .= '?search_filter=' . rawurlencode($search_filter);
		}
		return $action_url;
	}

	public function jurnal_pembelian_per_bulan()
	{
		// print_r("jurnal_pembelian_per_bulan");
		// print_r("<br/>");
		// print_r($this->input->post('bulan_pembelian', TRUE));
		// print_r("<br/>");
		// print_r(date("Y-m-1", strtotime($this->input->post('bulan_pembelian', TRUE))));
		// print_r("<br/>");
		// print_r(date("Y-m-t", strtotime($this->input->post('bulan_pembelian', TRUE))));


		// print_r("<br/>");

		$from_date = date("Y-m-1", strtotime($this->input->post('bulan_pembelian', TRUE)));
		$to_date = date("Y-m-t", strtotime($this->input->post('bulan_pembelian', TRUE)));

		$sql = "SELECT * FROM tbl_pembelian WHERE tgl_po >= '" . $from_date . "' AND tgl_po <= '" . $to_date . "' ORDER by id DESC";

		// $this->db->query($sql)->result();
		// print_r($this->db->query($sql)->result());

		// die;

		// $this->input->post('bulan_pembelian', TRUE)

		$Tbl_pembelian = $this->db->query($sql)->result();
		$start = 0;
		$data = array(
			'Tbl_pembelian_data' => $Tbl_pembelian,
			'start' => $start,
			'action_by_bulan' => site_url('tbl_pembelian/jurnal_pembelian_per_bulan'),
		);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_jurnal_pembelian', $data);
	}


	public function kas_kecil()
	{


		$sql = "SELECT * FROM tbl_pembelian where kas_bank='kas' union ALL SELECT * FROM tbl_pembelian_kas_kecil ";

		// 		print_r($this->db->query($sql)->result());
		// die;



		$Tbl_pembelian = $this->db->query($sql)->result();
		$start = 0;
		$data = array(
			'bulan_data' => date("Y-m-d"),
			'Tbl_pembelian_data' => $Tbl_pembelian,
			'start' => $start,
			'action_by_bulan' => site_url('tbl_pembelian/kas_kecil_per_bulan'),
		);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_kas_kecil', $data);
	}


	public function kas_kecil_per_bulan()
	{
		// print_r("jurnal_pembelian_per_bulan");
		// print_r("<br/>");
		// print_r($this->input->post('bulan_pembelian', TRUE));
		// print_r("<br/>");
		// print_r(date("Y-m-1", strtotime($this->input->post('bulan_pembelian', TRUE))));
		// print_r("<br/>");
		// print_r(date("Y-m-t", strtotime($this->input->post('bulan_pembelian', TRUE))));


		// print_r("<br/>");

		$from_date = date("Y-m-1", strtotime($this->input->post('bulan_pembelian', TRUE)));
		$to_date = date("Y-m-t", strtotime($this->input->post('bulan_pembelian', TRUE)));

		// $sql = "SELECT * FROM tbl_pembelian WHERE tgl_po >= '" . $from_date . "' AND tgl_po <= '" . $to_date . "' ORDER by id DESC";

		$sql = "SELECT * FROM tbl_pembelian where kas_bank='kas' and tgl_po >= '" . $from_date . "' AND tgl_po <= '" . $to_date . "' UNION ALL SELECT * FROM tbl_pembelian_kas_kecil where  tgl_po >= '" . $from_date . "' AND tgl_po <= '" . $to_date . "'";

		$Tbl_pembelian = $this->db->query($sql)->result();
		$start = 0;
		$data = array(
			'bulan_data' => $this->input->post('bulan_pembelian', TRUE),
			'Tbl_pembelian_data' => $Tbl_pembelian,
			'start' => $start,
			'action_by_bulan' => site_url('tbl_pembelian/kas_kecil_per_bulan'),
		);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_pembelian/adminlte310_kas_kecil', $data);
	}

	public function buku_kas()
	{

		$from_date = date("Y-m-1", strtotime(date("Y-m-d")));
		$to_date = date("Y-m-t", strtotime(date("Y-m-d")));


		$sql = "SELECT tgl_po as tgl_transaksi, uraian as nama_barang,proses_transaksi,kode_akun,jumlah,harga_satuan FROM tbl_pembelian where tgl_po >= '" . $from_date . "' AND tgl_po <= '" . $to_date . "' UNION ALL SELECT tgl_jual as tgl_transaksi, nama_barang as nama_barang,proses_transaksi,kode_akun,jumlah,harga_satuan FROM tbl_penjualan  where  tgl_jual >= '" . $from_date . "' AND tgl_jual <= '" . $to_date . "'  order by tgl_transaksi";

		$buku_kas_data = $this->db->query($sql)->result();

		// print_r($buku_kas_data);
		// die;

		$data = array(
			'buku_kas_data' => $buku_kas_data,
			'action_by_bulan' => site_url('tbl_pembelian/buku_kas_per_bulan'),
		);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/bukukas/adminlte310_buku_kas_list', $data);
	}
	public function buku_kas_per_bulan()
	{

		$from_date = date("Y-m-1", strtotime($this->input->post('bulan_pembelian', TRUE)));
		$to_date = date("Y-m-t", strtotime($this->input->post('bulan_pembelian', TRUE)));



		$sql = "SELECT tgl_po as tgl_transaksi, uraian as nama_barang,proses_transaksi FROM tbl_pembelian where tgl_po >= '" . $from_date . "' AND tgl_po <= '" . $to_date . "' UNION ALL SELECT tgl_jual as tgl_transaksi, nama_barang as nama_barang,proses_transaksi FROM tbl_penjualan  where  tgl_jual >= '" . $from_date . "' AND tgl_jual <= '" . $to_date . "'  order by tgl_transaksi";

		$buku_kas_data = $this->db->query($sql)->result();

		// print_r($buku_kas_data);
		// die;

		$data = array(
			'buku_kas_data' => $buku_kas_data,
			'action_by_bulan' => site_url('tbl_pembelian/buku_kas_per_bulan'),
		);
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/bukukas/adminlte310_buku_kas_list', $data);
	}

	private function _tanggal_beli_bulan_dari_persediaan($row)
	{
		$this->load->helper('pembelian_persediaan');

		if (!$row) {
			return date('Y-m-01');
		}

		$raw = '';
		if (isset($row->tanggal_beli) && trim((string) $row->tanggal_beli) !== '' && $row->tanggal_beli !== '0000-00-00') {
			$raw = trim((string) $row->tanggal_beli);
		} elseif (isset($row->tanggal) && trim((string) $row->tanggal) !== '') {
			$raw = trim((string) $row->tanggal);
		}

		$ts = false;
		if ($raw !== '') {
			$ts = strtotime(str_replace('/', '-', $raw));
			if ($ts === false) {
				$ts = pembelian_parse_tanggal_po($raw);
			}
		}

		if ($ts === false || date('Y', $ts) < 2020) {
			return date('Y-m-01');
		}

		return date('Y-m-01', $ts);
	}

	private function _pecah_satuan_cari_persediaan_bulan($uuid_barang, $nama_barang, $satuan, $tanggal_beli_bulan)
	{
		$uuid_barang = trim((string) $uuid_barang);
		$nama_barang = trim((string) $nama_barang);
		$satuan = trim((string) $satuan);
		$tanggal_beli_bulan = trim((string) $tanggal_beli_bulan);

		if ($tanggal_beli_bulan === '') {
			return null;
		}

		if ($uuid_barang !== '') {
			$row = $this->db->query(
				"SELECT * FROM `persediaan`
				WHERE `uuid_barang` = ?
				AND (
					`tanggal_beli` = ?
					OR DATE_FORMAT(`tanggal_beli`, '%Y-%m') = DATE_FORMAT(?, '%Y-%m')
				)
				ORDER BY `id` DESC
				LIMIT 1",
				array($uuid_barang, $tanggal_beli_bulan, $tanggal_beli_bulan)
			)->row();
			if ($row) {
				return $row;
			}
		}

		if ($nama_barang !== '') {
			$params = array($nama_barang, $tanggal_beli_bulan, $tanggal_beli_bulan);
			$sql = "SELECT * FROM `persediaan`
				WHERE `namabarang` = ?
				AND (
					`tanggal_beli` = ?
					OR DATE_FORMAT(`tanggal_beli`, '%Y-%m') = DATE_FORMAT(?, '%Y-%m')
				)";
			if ($satuan !== '') {
				$sql .= " AND `satuan` = ?";
				$params[] = $satuan;
			}
			$sql .= " ORDER BY `id` DESC LIMIT 1";
			$row = $this->db->query($sql, $params)->row();
			if ($row) {
				return $row;
			}
		}

		return null;
	}

	private function _pecah_satuan_cek_kode_barang_unik($kode_barang)
	{
		$kode_barang = trim((string) $kode_barang);
		if ($kode_barang === '') {
			return '';
		}

		$this->db->group_start();
		$this->db->where('kode_barang', $kode_barang);
		$this->db->or_where('kode', $kode_barang);
		$this->db->group_end();
		$jumlah = (int) $this->db->count_all_results('persediaan');
		if ($jumlah > 0) {
			return $kode_barang . '_' . ($jumlah + 1);
		}

		return $kode_barang;
	}

	private function _pecah_satuan_uuid_barang_dari_row($row)
	{
		if (!$row) {
			return '';
		}
		if (isset($row->uuid_barang) && trim((string) $row->uuid_barang) !== '') {
			return trim((string) $row->uuid_barang);
		}
		if (isset($row->uuid_persediaan) && trim((string) $row->uuid_persediaan) !== '') {
			return trim((string) $row->uuid_persediaan);
		}

		return '';
	}

	private function _pecah_satuan_resolve_uuid_barang($nama_barang, $satuan, $kode_barang = '')
	{
		$nama_barang = trim((string) $nama_barang);
		$satuan = trim((string) $satuan);
		$kode_barang = trim((string) $kode_barang);

		if ($nama_barang !== '') {
			$this->db->where('namabarang', $nama_barang);
			if ($satuan !== '') {
				$this->db->where('satuan', $satuan);
			}
			$this->db->order_by('id', 'DESC');
			$this->db->limit(1);
			$row = $this->db->get('persediaan')->row();
			$uuid = $this->_pecah_satuan_uuid_barang_dari_row($row);
			if ($uuid !== '') {
				return $uuid;
			}
		}

		if ($kode_barang !== '') {
			$this->db->group_start();
			$this->db->where('kode_barang', $kode_barang);
			$this->db->or_where('kode', $kode_barang);
			$this->db->group_end();
			$this->db->order_by('id', 'DESC');
			$this->db->limit(1);
			$row = $this->db->get('persediaan')->row();
			$uuid = $this->_pecah_satuan_uuid_barang_dari_row($row);
			if ($uuid !== '') {
				return $uuid;
			}
		}

		$row = $this->db->query("SELECT REPLACE(UUID(),'-','') AS u")->row();

		return ($row && trim((string) $row->u) !== '') ? trim((string) $row->u) : '';
	}
}

/* End of file Tbl_pembelian.php */
/* Location: ./application/controllers/Tbl_pembelian.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2024-09-03 14:57:23 */
/* http://harviacode.com */