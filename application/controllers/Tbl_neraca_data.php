<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Tbl_neraca_data extends CI_Controller
{
	private $neracaManualGroupIdCache = array();

	function __construct()
	{
		parent::__construct();
		is_login();
		$this->load->model(array('Tbl_neraca_data_model', 'Tbl_accounting_detail_model', 'Sys_setting_neraca_kode_akun_model'));
		$this->load->library('form_validation');
		$this->load->library('datatables');
		$this->load->library('Pdf');
		$this->load->helper(array('nominal'));
	}

	public function index_BU()
	{
		$q = urldecode($this->input->get('q', TRUE));
		$start = intval($this->input->get('start'));

		if ($q <> '') {
			$config['base_url'] = base_url() . 'tbl_neraca_data/index.html?q=' . urlencode($q);
			$config['first_url'] = base_url() . 'tbl_neraca_data/index.html?q=' . urlencode($q);
		} else {
			$config['base_url'] = base_url() . 'tbl_neraca_data/index.html';
			$config['first_url'] = base_url() . 'tbl_neraca_data/index.html';
		}

		$config['per_page'] = 10;
		$config['page_query_string'] = TRUE;
		$config['total_rows'] = $this->Tbl_neraca_data_model->total_rows($q);
		$tbl_neraca_data = $this->Tbl_neraca_data_model->get_limit_data($config['per_page'], $start, $q);

		$this->load->library('pagination');
		$this->pagination->initialize($config);

		$data = array(
			'tbl_neraca_data_data' => $tbl_neraca_data,
			'q' => $q,
			'pagination' => $this->pagination->create_links(),
			'total_rows' => $config['total_rows'],
			'start' => $start,
		);
		$this->load->view('tbl_neraca_data/tbl_neraca_data_list', $data);
	}

	public function index($laporan_status = null)
	{

		// print_r($this->session->userdata('id_user_level'));
		// print_r("<br/>");
		// print_r($this->session->userdata('email'));
		// print_r("<br/>");
		// print_r($this->session->userdata('id_users'));
		// print_r("<br/>");
		// print_r($this->session->userdata('full_name'));
		// print_r("<br/>");
		// print_r($this->session->userdata('no_hp'));
		// print_r("<br/>");
		// print_r("<br/>");


		// die;

		if ($laporan_status) {
			$status_laporan = $laporan_status;
		} else {
			$status_laporan = "laporan";
		}

		// print_r($status_laporan);
		// die;


		// $Tbl_neraca_data = $this->Tbl_neraca_data_model->get_all();

		$this->load->helper('dashboard');

		$current_year = (int) date('Y');
		$tahun_neraca_data = array();
		for ($y = $current_year; $y >= 2026; $y--) {
			$tahun_neraca_data[] = (object) array('tahun_neraca' => $y);
		}

		$bulan_neraca_neraca_data = array();
		foreach (dashboard_bulan_list_range() as $row) {
			$bulan_neraca_neraca_data[] = (object) array(
				'tahun_neraca' => $row->year_process,
				'bulan_neraca' => $row->month_process,
			);
		}

		// print_r($Tbl_neraca_data);
		// print_r("<br/>");
		// print_r("<br/>");

		$start = 0;
		$data = array(
			'Tbl_TAHUN_neraca_data' => $tahun_neraca_data,
			'Tbl_BULAN_neraca_data' => $bulan_neraca_neraca_data,
			'start' => $start,
			'status_laporan' => $status_laporan,
			'action_input_neraca_baru' => site_url('Tbl_neraca_data/neraca_form_input/'),
			'action_input_neraca_baru_bulanan' => site_url('Tbl_neraca_data/neraca_form_input_bulanan/'),
		);
		// print_r($data);
		// die;


		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_neraca_data/adminlte310_tbl_neraca_data_list', $data);
	}



	public function read($id)
	{
		$row = $this->Tbl_neraca_data_model->get_by_id($id);
		if ($row) {
			$data = array(
				'id' => $row->id,
				'date_input' => $row->date_input,
				'date_transaksi' => $row->date_transaksi,
				'tahun_transaksi' => $row->tahun_transaksi,
				'bulan_transaksi' => $row->bulan_transaksi,
				'uuid_data_neraca' => $row->uuid_data_neraca,
				'kas' => $row->kas,
				'bank' => $row->bank,
				'piutang_usaha' => $row->piutang_usaha,
				'piutang_non_usaha' => $row->piutang_non_usaha,
				'persediaan' => $row->persediaan,
				'uang_muka_pajak' => $row->uang_muka_pajak,
				'aktiva_tetap' => $row->aktiva_tetap,
				'aktiva_tetap_berwujud' => $row->aktiva_tetap_berwujud,
				'akumulasi_depresiasi_atb' => $row->akumulasi_depresiasi_atb,
				'piutang_non_usaha_pihak_ketiga' => $row->piutang_non_usaha_pihak_ketiga,
				'piutang_non_usaha_radio' => $row->piutang_non_usaha_radio,
				'ljpj_taman_gedung_kesenian_gabusan' => $row->ljpj - taman_gedung_kesenian_gabusan,
				'ljpj_kompleks_gedung_kesenian' => $row->ljpj_kompleks_gedung_kesenian,
				'ljpj_radio' => $row->ljpj_radio,
				'ljpj_kerjasama_operasi_apotek_dharma_usaha' => $row->ljpj_kerjasama_operasi_apotek_dharma_usaha,
				'ljpj_peternakan' => $row->ljpj_peternakan,
				'ljpj_kerjasama_adwm' => $row->ljpj_kerjasama_adwm,
				'ljpj_kerjasama_pdu_cabean_panggungharjo' => $row->ljpj_kerjasama_pdu_cabean_panggungharjo,
				'aset_lain_lain' => $row->aset_lain_lain,
				'utang_usaha' => $row->utang_usaha,
				'utang_pajak' => $row->utang_pajak,
				'utang_lain_lain' => $row->utang_lain_lain,
				'utang_afiliasi' => $row->utang_afiliasi,
				'modal_dasar_dan_penyertaan' => $row->modal_dasar_dan_penyertaan,
				'cadangan_umum' => $row->cadangan_umum,
				'laba_bumd_pad' => $row->laba_bumd_pad,
				'laba_rugi_tahun_lalu' => $row->laba_rugi_tahun_lalu,
				'laba_rugi_tahun_berjalan' => $row->laba_rugi_tahun_berjalan,
			);
			$this->load->view('tbl_neraca_data/tbl_neraca_data_read', $data);
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('tbl_neraca_data'));
		}
	}

	public function create()
	{
		$data = array(
			'button' => 'Create',
			'action' => site_url('tbl_neraca_data/create_action'),
			'id' => set_value('id'),
			'date_input' => set_value('date_input'),
			'date_transaksi' => set_value('date_transaksi'),
			'tahun_transaksi' => set_value('tahun_transaksi'),
			'bulan_transaksi' => set_value('bulan_transaksi'),
			'uuid_data_neraca' => set_value('uuid_data_neraca'),
			'kas' => set_value('kas'),
			'bank' => set_value('bank'),
			'piutang_usaha' => set_value('piutang_usaha'),
			'piutang_non_usaha' => set_value('piutang_non_usaha'),
			'persediaan' => set_value('persediaan'),
			'uang_muka_pajak' => set_value('uang_muka_pajak'),
			'aktiva_tetap' => set_value('aktiva_tetap'),
			'aktiva_tetap_berwujud' => set_value('aktiva_tetap_berwujud'),
			'akumulasi_depresiasi_atb' => set_value('akumulasi_depresiasi_atb'),
			'piutang_non_usaha_pihak_ketiga' => set_value('piutang_non_usaha_pihak_ketiga'),
			'piutang_non_usaha_radio' => set_value('piutang_non_usaha_radio'),
			'ljpj_taman_gedung_kesenian_gabusan' => set_value('ljpj_taman_gedung_kesenian_gabusan'),
			'ljpj_kompleks_gedung_kesenian' => set_value('ljpj_kompleks_gedung_kesenian'),
			'ljpj_radio' => set_value('ljpj_radio'),
			'ljpj_kerjasama_operasi_apotek_dharma_usaha' => set_value('ljpj_kerjasama_operasi_apotek_dharma_usaha'),
			'ljpj_peternakan' => set_value('ljpj_peternakan'),
			'ljpj_kerjasama_adwm' => set_value('ljpj_kerjasama_adwm'),
			'ljpj_kerjasama_pdu_cabean_panggungharjo' => set_value('ljpj_kerjasama_pdu_cabean_panggungharjo'),
			'aset_lain_lain' => set_value('aset_lain_lain'),
			'utang_usaha' => set_value('utang_usaha'),
			'utang_pajak' => set_value('utang_pajak'),
			'utang_lain_lain' => set_value('utang_lain_lain'),
			'utang_afiliasi' => set_value('utang_afiliasi'),
			'modal_dasar_dan_penyertaan' => set_value('modal_dasar_dan_penyertaan'),
			'cadangan_umum' => set_value('cadangan_umum'),
			'laba_bumd_pad' => set_value('laba_bumd_pad'),
			'laba_rugi_tahun_lalu' => set_value('laba_rugi_tahun_lalu'),
			'laba_rugi_tahun_berjalan' => set_value('laba_rugi_tahun_berjalan'),
		);
		$this->load->view('tbl_neraca_data/tbl_neraca_data_form', $data);
	}

	public function create_action()
	{
		$this->_rules();

		if ($this->form_validation->run() == FALSE) {
			$this->create();
		} else {
			$data = array(
				'date_input' => $this->input->post('date_input', TRUE),
				'date_transaksi' => $this->input->post('date_transaksi', TRUE),
				'tahun_transaksi' => $this->input->post('tahun_transaksi', TRUE),
				'bulan_transaksi' => $this->input->post('bulan_transaksi', TRUE),
				// 'uuid_data_neraca' => $this->input->post('uuid_data_neraca', TRUE),
				'kas' => $this->input->post('kas', TRUE),
				'bank' => $this->input->post('bank', TRUE),
				'piutang_usaha' => $this->input->post('piutang_usaha', TRUE),
				'piutang_non_usaha' => $this->input->post('piutang_non_usaha', TRUE),
				'persediaan' => $this->input->post('persediaan', TRUE),
				'uang_muka_pajak' => $this->input->post('uang_muka_pajak', TRUE),
				'aktiva_tetap' => $this->input->post('aktiva_tetap', TRUE),
				'aktiva_tetap_berwujud' => $this->input->post('aktiva_tetap_berwujud', TRUE),
				'akumulasi_depresiasi_atb' => $this->input->post('akumulasi_depresiasi_atb', TRUE),
				'piutang_non_usaha_pihak_ketiga' => $this->input->post('piutang_non_usaha_pihak_ketiga', TRUE),
				'piutang_non_usaha_radio' => $this->input->post('piutang_non_usaha_radio', TRUE),
				'ljpj_taman_gedung_kesenian_gabusan' => $this->input->post('ljpj_taman_gedung_kesenian_gabusan', TRUE),
				'ljpj_kompleks_gedung_kesenian' => $this->input->post('ljpj_kompleks_gedung_kesenian', TRUE),
				'ljpj_radio' => $this->input->post('ljpj_radio', TRUE),
				'ljpj_kerjasama_operasi_apotek_dharma_usaha' => $this->input->post('ljpj_kerjasama_operasi_apotek_dharma_usaha', TRUE),
				'ljpj_peternakan' => $this->input->post('ljpj_peternakan', TRUE),
				'ljpj_kerjasama_adwm' => $this->input->post('ljpj_kerjasama_adwm', TRUE),
				'ljpj_kerjasama_pdu_cabean_panggungharjo' => $this->input->post('ljpj_kerjasama_pdu_cabean_panggungharjo', TRUE),
				'aset_lain_lain' => $this->input->post('aset_lain_lain', TRUE),
				'utang_usaha' => $this->input->post('utang_usaha', TRUE),
				'utang_pajak' => $this->input->post('utang_pajak', TRUE),
				'utang_lain_lain' => $this->input->post('utang_lain_lain', TRUE),
				'utang_afiliasi' => $this->input->post('utang_afiliasi', TRUE),
				'modal_dasar_dan_penyertaan' => $this->input->post('modal_dasar_dan_penyertaan', TRUE),
				'cadangan_umum' => $this->input->post('cadangan_umum', TRUE),
				'laba_bumd_pad' => $this->input->post('laba_bumd_pad', TRUE),
				'laba_rugi_tahun_lalu' => $this->input->post('laba_rugi_tahun_lalu', TRUE),
				'laba_rugi_tahun_berjalan' => $this->input->post('laba_rugi_tahun_berjalan', TRUE),
			);

			$this->Tbl_neraca_data_model->insert($data);
			$this->session->set_flashdata('message', 'Create Record Success');
			redirect(site_url('tbl_neraca_data'));
		}
	}

	public function update($id)
	{
		$row = $this->Tbl_neraca_data_model->get_by_id($id);

		if ($row) {
			$data = array(
				'button' => 'Update',
				'action' => site_url('tbl_neraca_data/update_action'),
				'id' => set_value('id', $row->id),
				'date_input' => set_value('date_input', $row->date_input),
				'date_transaksi' => set_value('date_transaksi', $row->date_transaksi),
				'tahun_transaksi' => set_value('tahun_transaksi', $row->tahun_transaksi),
				'bulan_transaksi' => set_value('bulan_transaksi', $row->bulan_transaksi),
				'uuid_data_neraca' => set_value('uuid_data_neraca', $row->uuid_data_neraca),
				'kas' => set_value('kas', $row->kas),
				'bank' => set_value('bank', $row->bank),
				'piutang_usaha' => set_value('piutang_usaha', $row->piutang_usaha),
				'piutang_non_usaha' => set_value('piutang_non_usaha', $row->piutang_non_usaha),
				'persediaan' => set_value('persediaan', $row->persediaan),
				'uang_muka_pajak' => set_value('uang_muka_pajak', $row->uang_muka_pajak),
				'aktiva_tetap' => set_value('aktiva_tetap', $row->aktiva_tetap),
				'aktiva_tetap_berwujud' => set_value('aktiva_tetap_berwujud', $row->aktiva_tetap_berwujud),
				'akumulasi_depresiasi_atb' => set_value('akumulasi_depresiasi_atb', $row->akumulasi_depresiasi_atb),
				'piutang_non_usaha_pihak_ketiga' => set_value('piutang_non_usaha_pihak_ketiga', $row->piutang_non_usaha_pihak_ketiga),
				'piutang_non_usaha_radio' => set_value('piutang_non_usaha_radio', $row->piutang_non_usaha_radio),
				'ljpj_taman_gedung_kesenian_gabusan' => set_value('ljpj_taman_gedung_kesenian_gabusan', $row->ljpj - taman_gedung_kesenian_gabusan),
				'ljpj_kompleks_gedung_kesenian' => set_value('ljpj_kompleks_gedung_kesenian', $row->ljpj_kompleks_gedung_kesenian),
				'ljpj_radio' => set_value('ljpj_radio', $row->ljpj_radio),
				'ljpj_kerjasama_operasi_apotek_dharma_usaha' => set_value('ljpj_kerjasama_operasi_apotek_dharma_usaha', $row->ljpj_kerjasama_operasi_apotek_dharma_usaha),
				'ljpj_peternakan' => set_value('ljpj_peternakan', $row->ljpj_peternakan),
				'ljpj_kerjasama_adwm' => set_value('ljpj_kerjasama_adwm', $row->ljpj_kerjasama_adwm),
				'ljpj_kerjasama_pdu_cabean_panggungharjo' => set_value('ljpj_kerjasama_pdu_cabean_panggungharjo', $row->ljpj_kerjasama_pdu_cabean_panggungharjo),
				'aset_lain_lain' => set_value('aset_lain_lain', $row->aset_lain_lain),
				'utang_usaha' => set_value('utang_usaha', $row->utang_usaha),
				'utang_pajak' => set_value('utang_pajak', $row->utang_pajak),
				'utang_lain_lain' => set_value('utang_lain_lain', $row->utang_lain_lain),
				'utang_afiliasi' => set_value('utang_afiliasi', $row->utang_afiliasi),
				'modal_dasar_dan_penyertaan' => set_value('modal_dasar_dan_penyertaan', $row->modal_dasar_dan_penyertaan),
				'cadangan_umum' => set_value('cadangan_umum', $row->cadangan_umum),
				'laba_bumd_pad' => set_value('laba_bumd_pad', $row->laba_bumd_pad),
				'laba_rugi_tahun_lalu' => set_value('laba_rugi_tahun_lalu', $row->laba_rugi_tahun_lalu),
				'laba_rugi_tahun_berjalan' => set_value('laba_rugi_tahun_berjalan', $row->laba_rugi_tahun_berjalan),
			);
			$this->load->view('tbl_neraca_data/tbl_neraca_data_form', $data);
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('tbl_neraca_data'));
		}
	}

	public function update_action()
	{
		$this->_rules();

		if ($this->form_validation->run() == FALSE) {
			$this->update($this->input->post('id', TRUE));
		} else {
			$data = array(
				'date_input' => $this->input->post('date_input', TRUE),
				'date_transaksi' => $this->input->post('date_transaksi', TRUE),
				'tahun_transaksi' => $this->input->post('tahun_transaksi', TRUE),
				'bulan_transaksi' => $this->input->post('bulan_transaksi', TRUE),
				// 'uuid_data_neraca' => $this->input->post('uuid_data_neraca', TRUE),
				'kas' => $this->input->post('kas', TRUE),
				'bank' => $this->input->post('bank', TRUE),
				'piutang_usaha' => $this->input->post('piutang_usaha', TRUE),
				'piutang_non_usaha' => $this->input->post('piutang_non_usaha', TRUE),
				'persediaan' => $this->input->post('persediaan', TRUE),
				'uang_muka_pajak' => $this->input->post('uang_muka_pajak', TRUE),
				'aktiva_tetap' => $this->input->post('aktiva_tetap', TRUE),
				'aktiva_tetap_berwujud' => $this->input->post('aktiva_tetap_berwujud', TRUE),
				'akumulasi_depresiasi_atb' => $this->input->post('akumulasi_depresiasi_atb', TRUE),
				'piutang_non_usaha_pihak_ketiga' => $this->input->post('piutang_non_usaha_pihak_ketiga', TRUE),
				'piutang_non_usaha_radio' => $this->input->post('piutang_non_usaha_radio', TRUE),
				'ljpj_taman_gedung_kesenian_gabusan' => $this->input->post('ljpj_taman_gedung_kesenian_gabusan', TRUE),
				'ljpj_kompleks_gedung_kesenian' => $this->input->post('ljpj_kompleks_gedung_kesenian', TRUE),
				'ljpj_radio' => $this->input->post('ljpj_radio', TRUE),
				'ljpj_kerjasama_operasi_apotek_dharma_usaha' => $this->input->post('ljpj_kerjasama_operasi_apotek_dharma_usaha', TRUE),
				'ljpj_peternakan' => $this->input->post('ljpj_peternakan', TRUE),
				'ljpj_kerjasama_adwm' => $this->input->post('ljpj_kerjasama_adwm', TRUE),
				'ljpj_kerjasama_pdu_cabean_panggungharjo' => $this->input->post('ljpj_kerjasama_pdu_cabean_panggungharjo', TRUE),
				'aset_lain_lain' => $this->input->post('aset_lain_lain', TRUE),
				'utang_usaha' => $this->input->post('utang_usaha', TRUE),
				'utang_pajak' => $this->input->post('utang_pajak', TRUE),
				'utang_lain_lain' => $this->input->post('utang_lain_lain', TRUE),
				'utang_afiliasi' => $this->input->post('utang_afiliasi', TRUE),
				'modal_dasar_dan_penyertaan' => $this->input->post('modal_dasar_dan_penyertaan', TRUE),
				'cadangan_umum' => $this->input->post('cadangan_umum', TRUE),
				'laba_bumd_pad' => $this->input->post('laba_bumd_pad', TRUE),
				'laba_rugi_tahun_lalu' => $this->input->post('laba_rugi_tahun_lalu', TRUE),
				'laba_rugi_tahun_berjalan' => $this->input->post('laba_rugi_tahun_berjalan', TRUE),
			);

			$this->Tbl_neraca_data_model->update($this->input->post('id', TRUE), $data);
			$this->session->set_flashdata('message', 'Update Record Success');
			redirect(site_url('tbl_neraca_data'));
		}
	}

	public function delete($id)
	{
		$row = $this->Tbl_neraca_data_model->get_by_id($id);

		if ($row) {
			$this->Tbl_neraca_data_model->delete($id);
			$this->session->set_flashdata('message', 'Delete Record Success');
			redirect(site_url('tbl_neraca_data'));
		} else {
			$this->session->set_flashdata('message', 'Record Not Found');
			redirect(site_url('tbl_neraca_data'));
		}
	}

	public function _rules()
	{
		// $this->form_validation->set_rules('date_input', 'date input', 'trim|required');
		$this->form_validation->set_rules('date_transaksi', 'date transaksi', 'trim|required');
		// $this->form_validation->set_rules('tahun_transaksi', 'tahun transaksi', 'trim|required');
		// $this->form_validation->set_rules('bulan_transaksi', 'bulan transaksi', 'trim|required');
		// $this->form_validation->set_rules('uuid_data_neraca', 'uuid data neraca', 'trim|required');
		// $this->form_validation->set_rules('kas', 'kas', 'trim|required|numeric');
		// $this->form_validation->set_rules('bank', 'bank', 'trim|required|numeric');
		// $this->form_validation->set_rules('piutang_usaha', 'piutang usaha', 'trim|required|numeric');
		// $this->form_validation->set_rules('piutang_non_usaha', 'piutang non usaha', 'trim|required|numeric');
		// $this->form_validation->set_rules('persediaan', 'persediaan', 'trim|required|numeric');
		// $this->form_validation->set_rules('uang_muka_pajak', 'uang muka pajak', 'trim|required|numeric');
		// $this->form_validation->set_rules('aktiva_tetap', 'aktiva tetap', 'trim|required|numeric');
		// $this->form_validation->set_rules('aktiva_tetap_berwujud', 'aktiva tetap berwujud', 'trim|required|numeric');
		// $this->form_validation->set_rules('akumulasi_depresiasi_atb', 'akumulasi depresiasi atb', 'trim|required|numeric');
		// $this->form_validation->set_rules('piutang_non_usaha_pihak_ketiga', 'piutang non usaha pihak ketiga', 'trim|required|numeric');
		// $this->form_validation->set_rules('piutang_non_usaha_radio', 'piutang non usaha radio', 'trim|required|numeric');
		// $this->form_validation->set_rules('ljpj_taman_gedung_kesenian_gabusan', 'ljpj-taman gedung kesenian gabusan', 'trim|required|numeric');
		// $this->form_validation->set_rules('ljpj_kompleks_gedung_kesenian', 'ljpj kompleks gedung kesenian', 'trim|required|numeric');
		// $this->form_validation->set_rules('ljpj_radio', 'ljpj radio', 'trim|required|numeric');
		// $this->form_validation->set_rules('ljpj_kerjasama_operasi_apotek_dharma_usaha', 'ljpj kerjasama operasi apotek dharma usaha', 'trim|required|numeric');
		// $this->form_validation->set_rules('ljpj_peternakan', 'ljpj peternakan', 'trim|required|numeric');
		// $this->form_validation->set_rules('ljpj_kerjasama_adwm', 'ljpj kerjasama adwm', 'trim|required|numeric');
		// $this->form_validation->set_rules('ljpj_kerjasama_pdu_cabean_panggungharjo', 'ljpj kerjasama pdu cabean panggungharjo', 'trim|required|numeric');
		// $this->form_validation->set_rules('utang_usaha', 'utang usaha', 'trim|required|numeric');
		// $this->form_validation->set_rules('utang_pajak', 'utang pajak', 'trim|required|numeric');
		// $this->form_validation->set_rules('utang_lain_lain', 'utang lain lain', 'trim|required|numeric');
		// $this->form_validation->set_rules('utang_afiliasi', 'utang afiliasi', 'trim|required|numeric');
		// $this->form_validation->set_rules('modal_dasar_dan_penyertaan', 'modal dasar dan penyertaan', 'trim|required|numeric');
		// $this->form_validation->set_rules('cadangan_umum', 'cadangan umum', 'trim|required|numeric');
		// $this->form_validation->set_rules('laba_bumd_pad', 'laba bumd pad', 'trim|required|numeric');
		// $this->form_validation->set_rules('laba_rugi_tahun_lalu', 'laba rugi tahun lalu', 'trim|required|numeric');
		// $this->form_validation->set_rules('laba_rugi_tahun_berjalan', 'laba rugi tahun berjalan', 'trim|required|numeric');

		$this->form_validation->set_rules('id', 'id', 'trim');
		$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
	}

	public function excel()
	{
		$this->load->helper('exportexcel');
		$namaFile = "tbl_neraca_data.xls";
		$judul = "tbl_neraca_data";
		$tablehead = 0;
		$tablebody = 1;
		$nourut = 1;
		//penulisan header
		header("Pragma: public");
		header("Expires: 0");
		header("Cache-Control: must-revalidate, post-check=0,pre-check=0");
		header("Content-Type: application/force-download");
		header("Content-Type: application/octet-stream");
		header("Content-Type: application/download");
		header("Content-Disposition: attachment;filename=" . $namaFile . "");
		header("Content-Transfer-Encoding: binary ");

		xlsBOF();

		$kolomhead = 0;
		xlsWriteLabel($tablehead, $kolomhead++, "No");
		xlsWriteLabel($tablehead, $kolomhead++, "Date Input");
		xlsWriteLabel($tablehead, $kolomhead++, "Date Transaksi");
		xlsWriteLabel($tablehead, $kolomhead++, "Tahun Transaksi");
		xlsWriteLabel($tablehead, $kolomhead++, "Bulan Transaksi");
		xlsWriteLabel($tablehead, $kolomhead++, "Uuid Data Neraca");
		xlsWriteLabel($tablehead, $kolomhead++, "Kas");
		xlsWriteLabel($tablehead, $kolomhead++, "Bank");
		xlsWriteLabel($tablehead, $kolomhead++, "Piutang Usaha");
		xlsWriteLabel($tablehead, $kolomhead++, "Piutang Non Usaha");
		xlsWriteLabel($tablehead, $kolomhead++, "Persediaan");
		xlsWriteLabel($tablehead, $kolomhead++, "Uang Muka Pajak");
		xlsWriteLabel($tablehead, $kolomhead++, "Aktiva Tetap");
		xlsWriteLabel($tablehead, $kolomhead++, "Aktiva Tetap Berwujud");
		xlsWriteLabel($tablehead, $kolomhead++, "Akumulasi Depresiasi Atb");
		xlsWriteLabel($tablehead, $kolomhead++, "Piutang Non Usaha Pihak Ketiga");
		xlsWriteLabel($tablehead, $kolomhead++, "Piutang Non Usaha Radio");
		xlsWriteLabel($tablehead, $kolomhead++, "Ljpj-taman Gedung Kesenian Gabusan");
		xlsWriteLabel($tablehead, $kolomhead++, "Ljpj Kompleks Gedung Kesenian");
		xlsWriteLabel($tablehead, $kolomhead++, "Ljpj Radio");
		xlsWriteLabel($tablehead, $kolomhead++, "Ljpj Kerjasama Operasi Apotek Dharma Usaha");
		xlsWriteLabel($tablehead, $kolomhead++, "Ljpj Peternakan");
		xlsWriteLabel($tablehead, $kolomhead++, "Ljpj Kerjasama Adwm");
		xlsWriteLabel($tablehead, $kolomhead++, "Ljpj Kerjasama Pdu Cabean Panggungharjo");
		xlsWriteLabel($tablehead, $kolomhead++, "Aset Lain-lain");
		xlsWriteLabel($tablehead, $kolomhead++, "Utang Usaha");
		xlsWriteLabel($tablehead, $kolomhead++, "Utang Pajak");
		xlsWriteLabel($tablehead, $kolomhead++, "Utang Lain Lain");
		xlsWriteLabel($tablehead, $kolomhead++, "Utang Afiliasi");
		xlsWriteLabel($tablehead, $kolomhead++, "Modal Dasar Dan Penyertaan");
		xlsWriteLabel($tablehead, $kolomhead++, "Cadangan Umum");
		xlsWriteLabel($tablehead, $kolomhead++, "Laba Bumd Pad");
		xlsWriteLabel($tablehead, $kolomhead++, "Laba Rugi Tahun Lalu");
		xlsWriteLabel($tablehead, $kolomhead++, "Laba Rugi Tahun Berjalan");

		foreach ($this->Tbl_neraca_data_model->get_all() as $data) {
			$kolombody = 0;

			//ubah xlsWriteLabel menjadi xlsWriteNumber untuk kolom numeric
			xlsWriteNumber($tablebody, $kolombody++, $nourut);
			xlsWriteLabel($tablebody, $kolombody++, $data->date_input);
			xlsWriteLabel($tablebody, $kolombody++, $data->date_transaksi);
			xlsWriteNumber($tablebody, $kolombody++, $data->tahun_transaksi);
			xlsWriteNumber($tablebody, $kolombody++, $data->bulan_transaksi);
			xlsWriteLabel($tablebody, $kolombody++, $data->uuid_data_neraca);
			xlsWriteNumber($tablebody, $kolombody++, $data->kas);
			xlsWriteNumber($tablebody, $kolombody++, $data->bank);
			xlsWriteNumber($tablebody, $kolombody++, $data->piutang_usaha);
			xlsWriteNumber($tablebody, $kolombody++, $data->piutang_non_usaha);
			xlsWriteNumber($tablebody, $kolombody++, $data->persediaan);
			xlsWriteNumber($tablebody, $kolombody++, $data->uang_muka_pajak);
			xlsWriteNumber($tablebody, $kolombody++, $data->aktiva_tetap);
			xlsWriteNumber($tablebody, $kolombody++, $data->aktiva_tetap_berwujud);
			xlsWriteNumber($tablebody, $kolombody++, $data->akumulasi_depresiasi_atb);
			xlsWriteNumber($tablebody, $kolombody++, $data->piutang_non_usaha_pihak_ketiga);
			xlsWriteNumber($tablebody, $kolombody++, $data->piutang_non_usaha_radio);
			xlsWriteNumber($tablebody, $kolombody++, $data->ljpj - taman_gedung_kesenian_gabusan);
			xlsWriteNumber($tablebody, $kolombody++, $data->ljpj_kompleks_gedung_kesenian);
			xlsWriteNumber($tablebody, $kolombody++, $data->ljpj_radio);
			xlsWriteNumber($tablebody, $kolombody++, $data->ljpj_kerjasama_operasi_apotek_dharma_usaha);
			xlsWriteNumber($tablebody, $kolombody++, $data->ljpj_peternakan);
			xlsWriteNumber($tablebody, $kolombody++, $data->ljpj_kerjasama_adwm);
			xlsWriteNumber($tablebody, $kolombody++, $data->ljpj_kerjasama_pdu_cabean_panggungharjo);
			xlsWriteNumber($tablebody, $kolombody++, $data->aset_lain_lain);
			xlsWriteNumber($tablebody, $kolombody++, $data->utang_usaha);
			xlsWriteNumber($tablebody, $kolombody++, $data->utang_pajak);
			xlsWriteNumber($tablebody, $kolombody++, $data->utang_lain_lain);
			xlsWriteNumber($tablebody, $kolombody++, $data->utang_afiliasi);
			xlsWriteNumber($tablebody, $kolombody++, $data->modal_dasar_dan_penyertaan);
			xlsWriteNumber($tablebody, $kolombody++, $data->cadangan_umum);
			xlsWriteNumber($tablebody, $kolombody++, $data->laba_bumd_pad);
			xlsWriteNumber($tablebody, $kolombody++, $data->laba_rugi_tahun_lalu);
			xlsWriteNumber($tablebody, $kolombody++, $data->laba_rugi_tahun_berjalan);

			$tablebody++;
			$nourut++;
		}

		xlsEOF();
		exit();
	}


	public function neraca_form_input($tahun_selected = null, $bulan_selected = null)
	{

		// print_r("neraca_form_input");
		// print_r("<br/>");
		// print_r($this->input->post('tahun_neraca', TRUE));
		// print_r("<br/>");


		$data_detail = $this->Tbl_neraca_data_model->get_all_by_year($this->input->post('tahun_neraca', TRUE));

		// print_r($data_detail);
		// print_r("<br/>");
		// print_r("<br/>");

		// if(isset($data_detail)){
		// 	print_r("Ada data");
		// }else{
		// 	print_r("Tidak ada data");
		// }

		// die;


		if (isset($data_detail)) {
			$uuid_data_neraca = $data_detail->tahun_transaksi;
			$data = array(
				'button' => 'Update',
				'action' => site_url('Tbl_neraca_data/create_action_neraca/' . $uuid_data_neraca),
				'id' => set_value('id'),
				'data_detail' => $data_detail,
				'uuid_data_neraca' => $uuid_data_neraca,
				'tahun_neraca' => $data_detail->tahun_transaksi,
				'bulan_transaksi' => $data_detail->bulan_transaksi,
			);
		} else {
			$data = array(
				'button' => 'Simpan',
				'action' => site_url('Tbl_neraca_data/create_action_neraca'),
				'id' => set_value('id'),
				'data_detail' => $data_detail,
				'uuid_data_neraca' => "0",
				'tahun_neraca' => $this->input->post('tahun_neraca', TRUE),
				'bulan_transaksi' => 0,
			);
		}
		$this->_load_neraca_form_view($data);
	}



	public function neraca_form_input_bulanan()
	{

		// print_r("neraca_form_input");
		// print_r("<br/>");
		// print_r($this->input->post('tahun_neraca', TRUE));
		// print_r("<br/>");


		// print_r($this->input->post('bulan_neraca', TRUE));
		// print_r("<br/>");
		// print_r(date("Y", strtotime($this->input->post('bulan_neraca', TRUE))));
		// print_r("<br/>");
		// print_r(date("m", strtotime($this->input->post('bulan_neraca', TRUE))));
		// print_r("<br/>");
		// die;
		$bulan_transaksi = date("m", strtotime($this->input->post('bulan_neraca', TRUE)));
		$tahun_transaksi = date("Y", strtotime($this->input->post('bulan_neraca', TRUE)));

		$data_detail = $this->Tbl_neraca_data_model->get_all_by_MONTH_year($bulan_transaksi, $tahun_transaksi);

		// print_r($data_detail);
		// print_r("<br/>");
		// print_r("<br/>");
		// die;
		// if(isset($data_detail)){
		// 	print_r("Ada data");
		// }else{
		// 	print_r("Tidak ada data");
		// }

		// die;


		if (isset($data_detail)) {
			$uuid_data_neraca = $data_detail->tahun_transaksi;
			$data = array(
				'button' => 'Update',
				'action' => site_url('Tbl_neraca_data/create_action_neraca/' . $uuid_data_neraca),
				'id' => set_value('id'),
				'data_detail' => $data_detail,
				'uuid_data_neraca' => $uuid_data_neraca,
				'tahun_neraca' => $tahun_transaksi,
				'bulan_transaksi' => $bulan_transaksi,
			);
		} else {
			$data = array(
				'button' => 'Simpan',
				'action' => site_url('Tbl_neraca_data/create_action_neraca'),
				'id' => set_value('id'),
				'data_detail' => $data_detail,
				'uuid_data_neraca' => "0",
				'tahun_neraca' => $tahun_transaksi,
				'bulan_transaksi' => $bulan_transaksi,
			);
		}
		$this->_load_neraca_form_view($data);
	}




	// public function neraca_form($uuid_data_neraca = null)
	public function neraca_form($Get_tahun = null, $Get_bulan = null)
	{
		if (!$this->_is_valid_report_period($Get_tahun, $Get_bulan)) {
			show_error('Periode neraca tidak valid.', 400);
			return;
		}
		$Get_tahun = (int) $Get_tahun;

		// // print_r($uuid_data_neraca);
		// // die;

		// if ($uuid_data_neraca) {
		// 	$data_detail = $this->Tbl_neraca_data_model->get_all_by_uuid_data_neraca($uuid_data_neraca);
		// } else {
		// 	$year_sekarang = date("Y", strtotime(date("Y-m-d H:i:s")));
		// 	$data_detail = $this->Tbl_neraca_data_model->get_all_by_year($year_sekarang);
		// 	// if ($data_detail) {
		// 	// 	print_r($data_detail->uuid_data_neraca);
		// 	// 	redirect(site_url('tbl_neraca_data/neraca_form/' . $data_detail->uuid_data_neraca));
		// 	// }
		// }

		if ($Get_bulan) {
			// Neraca bulanan
			// print_r("Bulanan");
			// print_r("<br/>");
			$GET_tbl_neraca_data_RECORD = $this->db
				->where('tahun_transaksi', $Get_tahun)
				->where('bulan_transaksi', (int) $Get_bulan)
				->get('tbl_neraca_data');


			if ($GET_tbl_neraca_data_RECORD->num_rows() > 0) {
				$data = array(
					'button' => 'Update',
					'action' => site_url('Tbl_neraca_data/update_neraca_data/'  . $GET_tbl_neraca_data_RECORD->row()->id),
					'id' => set_value('id'),
					// 'data_detail' => $data_detail,
					'data_tbl_neraca_data' => $GET_tbl_neraca_data_RECORD->row(),
					'uuid_data_neraca' => $GET_tbl_neraca_data_RECORD->row()->uuid_data_neraca,
					'tahun_neraca' => $Get_tahun,
					'bulan_transaksi' => $Get_bulan,
				);
			} else {
				$data = array(
					'button' => 'Simpan',
					'action' => site_url('Tbl_neraca_data/create_action_neraca_NEW/' . $Get_tahun . '/' . $Get_bulan),
					'id' => set_value('id'),
					// 'data_detail' => $data_detail,
					// 'uuid_data_neraca' => "",
					'tahun_neraca' => $Get_tahun,
					'bulan_transaksi' => $Get_bulan,
				);
			}
		} else {
			// Neraca tahunan
			// print_r("Tahunan");
			// print_r("<br/>");

			$GET_tbl_neraca_data_RECORD = $this->db
				->where('tahun_transaksi', $Get_tahun)
				->where('bulan_transaksi', '')
				->get('tbl_neraca_data');



			if ($GET_tbl_neraca_data_RECORD->num_rows() > 0) {
				$data = array(
					'button' => 'Update',
					'action' => site_url('Tbl_neraca_data/update_neraca_data/'  . $GET_tbl_neraca_data_RECORD->row()->id),
					'id' => set_value('id'),
					// 'data_detail' => $data_detail,
					'data_tbl_neraca_data' => $GET_tbl_neraca_data_RECORD->row(),
					'uuid_data_neraca' => $GET_tbl_neraca_data_RECORD->row()->uuid_data_neraca,
					'tahun_neraca' => $Get_tahun,
					'bulan_transaksi' => 0,
				);
			} else {
				$data = array(
					'button' => 'Simpan',
					'action' => site_url('Tbl_neraca_data/create_action_neraca_NEW/' . $Get_tahun . '/' . $Get_bulan),
					'id' => set_value('id'),
					// 'data_detail' => $data_detail,
					// 'uuid_data_neraca' => "",
					'tahun_neraca' => $Get_tahun,
					'bulan_transaksi' => 0,
				);
			}
		}
	


		// print_r($GET_tbl_neraca_data_RECORD->row());
		// die;

		$this->load->helper(array('dashboard', 'dashboard_laporan_publish'));
		$data['neraca_can_publish'] = dashboard_user_can_update_laporan_bulanan($this);
		
		


		$data['neraca_has_record'] = isset($data['data_tbl_neraca_data']);
		if ($Get_bulan && (int) $Get_bulan > 0) {
			$data['neraca_is_published'] = dashboard_laporan_is_published($this, 'neraca', $Get_tahun, $Get_bulan);
			if (!$data['neraca_has_record']) {
				$data['neraca_has_record'] = dashboard_laporan_has_saved_data($this, 'tbl_neraca_data', $Get_tahun, $Get_bulan);
			}
		}




		$this->_load_neraca_form_view($data);
	}

	public function publish_neraca($Get_tahun = null, $Get_bulan = null)
	{
		if ($this->input->method(true) !== 'POST') {
			show_error('Method tidak diizinkan.', 405);
			return;
		}
		if (!$this->_is_valid_report_period($Get_tahun, $Get_bulan)) {
			show_error('Periode neraca tidak valid.', 400);
			return;
		}
		$Get_tahun = (int) $Get_tahun;
		$Get_bulan = (int) $Get_bulan;

		$this->load->helper(array('dashboard', 'dashboard_laporan_publish'));

		if (!dashboard_user_can_update_laporan_bulanan($this)) {
			racode_show_auth_forbidden('Akses ditolak.');
		}

		if (!(int) $Get_bulan) {
			redirect(site_url('Tbl_neraca_data/neraca_form/' . $Get_tahun));
			return;
		}

		if (!dashboard_laporan_has_saved_data($this, 'tbl_neraca_data', $Get_tahun, $Get_bulan)) {
			$this->session->set_flashdata('message', 'Data laporan belum tersimpan. Simpan data terlebih dahulu.');
			redirect(site_url('Tbl_neraca_data/neraca_form/' . $Get_tahun . '/' . $Get_bulan));
			return;
		}

		$action = trim((string) $this->input->post('action'));
		$publish = ($action !== 'cancel');
		$result = dashboard_laporan_set_published($this, 'neraca', $Get_tahun, $Get_bulan, $publish);

		$this->session->set_flashdata('message', $result['message']);
		redirect(site_url('Tbl_neraca_data/neraca_form/' . $Get_tahun . '/' . $Get_bulan));
	}

	public function update_neraca_data($Get_id_RECORD = null, $data_name = null)
	{
		if ($this->input->method(true) !== 'POST') {
			show_error('Method tidak diizinkan.', 405);
			return;
		}
		if (!$this->_is_valid_neraca_record_id($Get_id_RECORD)) {
			show_error('ID data neraca tidak valid.', 400);
			return;
		}
		if (!$this->_is_valid_neraca_field($data_name)) {
			show_error('Field neraca tidak valid.', 400);
			return;
		}
		$this->load->helper('dashboard');
		if (!dashboard_user_can_update_laporan_bulanan($this)) {
			racode_show_auth_forbidden('Akses ditolak.');
		}

		// $data_name = str_replace('.', '', $this->input->post('input_box', TRUE));
		// print_r($data_name);
		// print_r("<br/>");
		// $data_name = str_replace(',', '.', $this->input->post('input_box', TRUE));
		// print_r($data_name);
		// print_r("<br/>");
		// $data_name = $data_name + $data_name;
		// print_r($data_name);
		// print_r("<br/>");

		// print_r("<br/>");
		// print_r("<br/>");

		// print_r("update_neraca_data");
		// print_r("<br/>");
		// print_r($Get_id_RECORD);
		// print_r("<br/>");
		// print_r($data_name);
		// print_r("<br/>");
		// die;

		$GET_tbl_neraca_data_RECORD = $this->db
			->get_where('tbl_neraca_data', array('id' => (int) $Get_id_RECORD));
		$record = $GET_tbl_neraca_data_RECORD->row();

		// print_r($GET_tbl_neraca_data_RECORD->row());
		// die;

		if ($record) {


			$data_input_box = str_replace('.', '', $this->input->post('input_box', TRUE));
			// print_r($data_name);
			// print_r("<br/>");
			$data_input_box = str_replace(',', '.', $data_input_box);
			// 			print_r($data_input_box);
			// 			print_r("<br/>");
			// die;

	


			$data = array(
				$data_name => $data_input_box,
			);

			// print_r($data);
			// die;

			$this->Tbl_neraca_data_model->update((int) $Get_id_RECORD, $data);
		}

		if (!$record) {
			show_404();
			return;
		}

		redirect(site_url('Tbl_neraca_data/neraca_form/' . $record->tahun_transaksi . '/' . $record->bulan_transaksi));
	}

	public function create_action_neraca_NEW($Get_tahun = null, $Get_bulan = null, $data_name = null)
	{
		if ($this->input->method(true) !== 'POST') {
			show_error('Method tidak diizinkan.', 405);
			return;
		}
		if (!$this->_is_valid_report_period($Get_tahun, $Get_bulan)) {
			show_error('Periode neraca tidak valid.', 400);
			return;
		}
		if (!$this->_is_valid_neraca_field($data_name)) {
			show_error('Field neraca tidak valid.', 400);
			return;
		}
		$Get_tahun = (int) $Get_tahun;

		// print_r("create_action_neraca_NEW");
		// print_r("<br/>");
		// print_r($Get_tahun);
		// print_r("<br/>");
		// print_r($Get_bulan);
		// print_r("<br/>");
		// print_r($data_name);
		// print_r("<br/>");
		// // die;

		// CEK JIKA BELUM ADA RECORD PADA TAHUN DAN BULAN YANG TERPILIH , MAKA BUAT 1 RECORD BARU


		if ($Get_bulan) {
			$GET_tbl_neraca_data_RECORD = $this->db
				->where('tahun_transaksi', $Get_tahun)
				->where('bulan_transaksi', (int) $Get_bulan)
				->get('tbl_neraca_data');
		} else {
			$Get_bulan = 0;
			$GET_tbl_neraca_data_RECORD = $this->db
				->where('tahun_transaksi', $Get_tahun)
				->where('bulan_transaksi', $Get_bulan)
				->get('tbl_neraca_data');
		}


		if ($GET_tbl_neraca_data_RECORD->num_rows() > 0) {
			// Proses update dan isi data

			$data = array(
				$data_name => str_replace('.', '', $this->input->post('input_box', TRUE)),
			);

			// print_r($data);
			// die;

			$this->Tbl_neraca_data_model->update($GET_tbl_neraca_data_RECORD->row()->id, $data);
		} else {
			// proses buat record baru dan isi data

			$data = array(
				'date_input' => date("Y-m-d H:i:s"),
				'date_transaksi' => date("Y-m-d H:i:s"),
				'tahun_transaksi' => $Get_tahun,
				'bulan_transaksi' => $Get_bulan,

			);

			// print_r($data);
			// print_r("<br/>");

			$Get_id_RECORD_NEW = $this->Tbl_neraca_data_model->insert($data);
			// print_r($Get_tahun);
			// print_r("<br/>");
			// print_r("BUlan: ");
			// print_r($Get_bulan);
			// print_r("<br/>");
			// print_r("id: ");
			// print_r($Get_id_RECORD_NEW);
			// print_r("<br/>");
			// die;
			$data = array(
				$data_name => str_replace('.', '', $this->input->post('input_box', TRUE)),
			);

			// print_r($data);
			// die;

			$this->Tbl_neraca_data_model->update($Get_id_RECORD_NEW, $data);
		}

		redirect(site_url('Tbl_neraca_data/neraca_form/' . $Get_tahun . '/' . $Get_bulan));
	}
	public function create_action_neraca_NEW_TAHUN($Get_tahun = null, $data_name = null)
	{
		if ($this->input->method(true) !== 'POST') {
			show_error('Method tidak diizinkan.', 405);
			return;
		}
		if (!$this->_is_valid_report_period($Get_tahun, null)) {
			show_error('Tahun neraca tidak valid.', 400);
			return;
		}
		if (!$this->_is_valid_neraca_field($data_name)) {
			show_error('Field neraca tidak valid.', 400);
			return;
		}
		$Get_tahun = (int) $Get_tahun;
		$Get_bulan = 0;

		// print_r("create_action_neraca_NEW");
		// print_r("<br/>");
		// print_r($Get_tahun);
		// print_r("<br/>");
		// print_r($Get_bulan);
		// print_r("<br/>");
		// print_r($data_name);
		// print_r("<br/>");
		// // die;

		// CEK JIKA BELUM ADA RECORD PADA TAHUN DAN BULAN YANG TERPILIH , MAKA BUAT 1 RECORD BARU


		$GET_tbl_neraca_data_RECORD = $this->db
			->where('tahun_transaksi', $Get_tahun)
			->where('bulan_transaksi', $Get_bulan)
			->get('tbl_neraca_data');


		if ($GET_tbl_neraca_data_RECORD->num_rows() > 0) {
			// Proses update dan isi data

			$data = array(
				$data_name => str_replace('.', '', $this->input->post('input_box', TRUE)),
			);

			// print_r($data);
			// die;

			$this->Tbl_neraca_data_model->update($GET_tbl_neraca_data_RECORD->row()->id, $data);
		} else {
			// proses buat record baru dan isi data

			$data = array(
				'date_input' => date("Y-m-d H:i:s"),
				'date_transaksi' => date("Y-m-d H:i:s"),
				'tahun_transaksi' => $Get_tahun,
				'bulan_transaksi' => $Get_bulan,

			);

			// print_r($data);
			// print_r("<br/>");

			$Get_id_RECORD_NEW = $this->Tbl_neraca_data_model->insert($data);
			// print_r($Get_tahun);
			// print_r("<br/>");
			// print_r("BUlan: ");
			// print_r($Get_bulan);
			// print_r("<br/>");
			// print_r("id: ");
			// print_r($Get_id_RECORD_NEW);
			// print_r("<br/>");
			// die;
			$data = array(
				$data_name => str_replace('.', '', $this->input->post('input_box', TRUE)),
			);

			// print_r($data);
			// die;

			$this->Tbl_neraca_data_model->update($Get_id_RECORD_NEW, $data);
		}

		redirect(site_url('Tbl_neraca_data/neraca_form/' . $Get_tahun . '/' . $Get_bulan));
	}

	public function neraca_form_Tahunan($tahun_neraca = null)
	{

		// print_r($uuid_data_neraca);
		// die;

		if ($tahun_neraca) {
			$data_detail = $this->Tbl_neraca_data_model->get_all_by_uuid_data_neraca($tahun_neraca);
		} else {
			$year_sekarang = date("Y", strtotime(date("Y-m-d H:i:s")));
			$data_detail = $this->Tbl_neraca_data_model->get_all_by_year($year_sekarang);
			// if ($data_detail) {
			// 	print_r($data_detail->uuid_data_neraca);
			// 	redirect(site_url('tbl_neraca_data/neraca_form/' . $data_detail->uuid_data_neraca));
			// }
		}

		if ($data_detail) {
			$data = array(
				'button' => 'Update',
				'action' => site_url('Tbl_neraca_data/update_action_neraca/' . $tahun_neraca),
				'id' => set_value('id'),
				'data_detail' => $data_detail,
				'uuid_data_neraca' => $uuid_data_neraca,
				'tahun_neraca' => $tahun_neraca,
				'bulan_transaksi' => $data_detail->bulan_transaksi,
			);
		} else {
			$data = array(
				'button' => 'Simpan',
				'action' => site_url('Tbl_neraca_data/create_action_neraca'),
				'id' => set_value('id'),
				'data_detail' => $data_detail,
				'uuid_data_neraca' => $uuid_data_neraca,
				'tahun_neraca' => $tahun_neraca,
				'bulan_transaksi' => 0,
			);
		}

		// print_r($data);
		// die;

		$this->_load_neraca_form_view($data);
	}

	public function create_action_neraca($uuid_data_neraca = null)
	{
		// print_r($uuid_data_neraca);
		// print_r("<br/>");
		// print_r("create_action_neraca");
		// print_r("<br/>");
		// // die;

		if (isset($uuid_data_neraca)) {
			$get_id = $this->Tbl_neraca_data_model->get_all_by_uuid_data_neraca($uuid_data_neraca)->id;
		} else {
			$uuid_data_neraca = null;
		}



		$data = array(
			'date_input' => date("Y-m-d"),
			'date_transaksi' => date("Y-m-d"),
			'tahun_transaksi' => $this->input->post('tahun_transaksi', TRUE),
			'bulan_transaksi' => $this->input->post('bulan_transaksi', TRUE),
			// 'uuid_data_neraca' => $this->input->post('uuid_data_neraca', TRUE),

			// 'kas' => preg_replace("/[^0-9]/", "", $this->input->post('kas', TRUE)),
			'kas' => $this->input->post('kas', TRUE),

			// preg_replace('/[^\d-]+/', '', $myvariable); 

			// 'bank' => preg_replace("/[^0-9]/", "", $this->input->post('bank', TRUE)),
			'bank' => $this->input->post('bank', TRUE),

			'piutang_usaha' => preg_replace("/[^0-9]/", "", $this->input->post('piutang_usaha', TRUE)),
			'piutang_non_usaha' => preg_replace("/[^0-9]/", "", $this->input->post('piutang_non_usaha', TRUE)),
			'persediaan' => preg_replace("/[^0-9]/", "", $this->input->post('persediaan', TRUE)),
			'uang_muka_pajak' => preg_replace("/[^0-9]/", "", $this->input->post('uang_muka_pajak', TRUE)),
			'aktiva_tetap' => preg_replace("/[^0-9]/", "", $this->input->post('aktiva_tetap', TRUE)),
			'aktiva_tetap_berwujud' => preg_replace("/[^0-9]/", "", $this->input->post('aktiva_tetap_berwujud', TRUE)),
			'akumulasi_depresiasi_atb' =>  preg_replace("/[^0-9]/", "", $this->input->post('akumulasi_depresiasi_atb', TRUE)),
			'piutang_non_usaha_pihak_ketiga' => preg_replace("/[^0-9]/", "", $this->input->post('piutang_non_usaha_pihak_ketiga', TRUE)),
			'piutang_non_usaha_radio' => preg_replace("/[^0-9]/", "", $this->input->post('piutang_non_usaha_radio', TRUE)),
			'ljpj_taman_gedung_kesenian_gabusan' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_taman_gedung_kesenian_gabusan', TRUE)),
			'ljpj_kompleks_gedung_kesenian' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_kompleks_gedung_kesenian', TRUE)),
			'ljpj_radio' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_radio', TRUE)),
			'ljpj_kerjasama_operasi_apotek_dharma_usaha' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_kerjasama_operasi_apotek_dharma_usaha', TRUE)),
			'ljpj_peternakan' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_peternakan', TRUE)),
			'ljpj_kerjasama_adwm' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_kerjasama_adwm', TRUE)),
			'ljpj_kerjasama_pdu_cabean_panggungharjo' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_kerjasama_pdu_cabean_panggungharjo', TRUE)),
			'aset_lain_lain' => preg_replace("/[^0-9]/", "", $this->input->post('aset_lain_lain', TRUE)),
			'utang_usaha' => preg_replace("/[^0-9]/", "", $this->input->post('utang_usaha', TRUE)),
			'utang_pajak' => preg_replace("/[^0-9]/", "", $this->input->post('utang_pajak', TRUE)),
			'utang_lain_lain' => preg_replace("/[^0-9]/", "", $this->input->post('utang_lain_lain', TRUE)),
			'utang_afiliasi' => preg_replace("/[^0-9]/", "", $this->input->post('utang_afiliasi', TRUE)),
			'modal_dasar_dan_penyertaan' => preg_replace("/[^0-9]/", "", $this->input->post('modal_dasar_dan_penyertaan', TRUE)),
			'cadangan_umum' => preg_replace("/[^0-9]/", "", $this->input->post('cadangan_umum', TRUE)),
			'laba_bumd_pad' => preg_replace("/[^0-9]/", "", $this->input->post('laba_bumd_pad', TRUE)),
			'laba_rugi_tahun_lalu' => preg_replace("/[^0-9]/", "", $this->input->post('laba_rugi_tahun_lalu', TRUE)),
			'laba_rugi_tahun_berjalan' => preg_replace("/[^0-9]/", "", $this->input->post('laba_rugi_tahun_berjalan', TRUE)),
		);

		// print_r($data);
		// print_r("<br/>");
		// die;

		if (isset($uuid_data_neraca)) {
			// update data neraca
			// print_r("UPDATE DATA");
			// die;
			$this->Tbl_neraca_data_model->update($get_id, $data);
		} else {
			// data baru, create tahun
			// print_r("DATA BARU");
			// die;
			$this->Tbl_neraca_data_model->insert($data);
		}


		$this->session->set_flashdata('message', 'Create Record Success');
		redirect(site_url('tbl_neraca_data'));
	}



	public function update_action_neraca($uuid_data_neraca = null)
	{
		// print_r($uuid_data_neraca);
		// print_r("<br/>");
		// print_r("update_action_neraca");
		// print_r("<br/>");
		// print_r($this->input->post('kas', TRUE));
		// print_r("<br/>");
		// die;

		$data_detail = $this->Tbl_neraca_data_model->get_all_by_uuid_data_neraca($uuid_data_neraca);
		// $year_sekarang = date("Y", strtotime(date("Y-m-d H:i:s")));

		print_r($this->input->post('kas', TRUE));
		print_r("<br/>");
		print_r($this->input->post('bank', TRUE));
		print_r("<br/>");

		// die;


		$data = array(
			// 'date_input' => $this->input->post('date_input', TRUE),
			'date_transaksi' => date("Y-m-d H:i:s"),
			'tahun_transaksi' => $data_detail->tahun_transaksi,
			'bulan_transaksi' => $data_detail->bulan_transaksi,
			// 'uuid_data_neraca' => $this->input->post('uuid_data_neraca', TRUE),

			// 'kas' => preg_replace("/[^0-9]/", "", $this->input->post('kas', TRUE)),
			'kas' => $this->input->post('kas', TRUE),

			// 'bank' => preg_replace("/[^0-9]/", "", $this->input->post('bank', TRUE)),
			'bank' => $this->input->post('bank', TRUE),

			'piutang_usaha' => preg_replace("/[^0-9]/", "", $this->input->post('piutang_usaha', TRUE)),
			'piutang_non_usaha' => preg_replace("/[^0-9]/", "", $this->input->post('piutang_non_usaha', TRUE)),
			'persediaan' => preg_replace("/[^0-9]/", "", $this->input->post('persediaan', TRUE)),
			'uang_muka_pajak' => preg_replace("/[^0-9]/", "", $this->input->post('uang_muka_pajak', TRUE)),
			'aktiva_tetap' => preg_replace("/[^0-9]/", "", $this->input->post('aktiva_tetap', TRUE)),
			'aktiva_tetap_berwujud' => preg_replace("/[^0-9]/", "", $this->input->post('aktiva_tetap_berwujud', TRUE)),
			'akumulasi_depresiasi_atb' =>  preg_replace("/[^0-9]/", "", $this->input->post('akumulasi_depresiasi_atb', TRUE)),
			'piutang_non_usaha_pihak_ketiga' => preg_replace("/[^0-9]/", "", $this->input->post('piutang_non_usaha_pihak_ketiga', TRUE)),
			'piutang_non_usaha_radio' => preg_replace("/[^0-9]/", "", $this->input->post('piutang_non_usaha_radio', TRUE)),
			'ljpj_taman_gedung_kesenian_gabusan' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_taman_gedung_kesenian_gabusan', TRUE)),
			'ljpj_kompleks_gedung_kesenian' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_kompleks_gedung_kesenian', TRUE)),
			'ljpj_radio' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_radio', TRUE)),
			'ljpj_kerjasama_operasi_apotek_dharma_usaha' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_kerjasama_operasi_apotek_dharma_usaha', TRUE)),
			'ljpj_peternakan' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_peternakan', TRUE)),
			'ljpj_kerjasama_adwm' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_kerjasama_adwm', TRUE)),
			'ljpj_kerjasama_pdu_cabean_panggungharjo' => preg_replace("/[^0-9]/", "", $this->input->post('ljpj_kerjasama_pdu_cabean_panggungharjo', TRUE)),
			'aset_lain_lain' => preg_replace("/[^0-9]/", "", $this->input->post('aset_lain_lain', TRUE)),
			'utang_usaha' => preg_replace("/[^0-9]/", "", $this->input->post('utang_usaha', TRUE)),
			'utang_pajak' => preg_replace("/[^0-9]/", "", $this->input->post('utang_pajak', TRUE)),
			'utang_lain_lain' => preg_replace("/[^0-9]/", "", $this->input->post('utang_lain_lain', TRUE)),
			'utang_afiliasi' => preg_replace("/[^0-9]/", "", $this->input->post('utang_afiliasi', TRUE)),
			'modal_dasar_dan_penyertaan' => preg_replace("/[^0-9]/", "", $this->input->post('modal_dasar_dan_penyertaan', TRUE)),
			'cadangan_umum' => preg_replace("/[^0-9]/", "", $this->input->post('cadangan_umum', TRUE)),
			'laba_bumd_pad' => preg_replace("/[^0-9]/", "", $this->input->post('laba_bumd_pad', TRUE)),
			'laba_rugi_tahun_lalu' => preg_replace("/[^0-9]/", "", $this->input->post('laba_rugi_tahun_lalu', TRUE)),
			'laba_rugi_tahun_berjalan' => preg_replace("/[^0-9]/", "", $this->input->post('laba_rugi_tahun_berjalan', TRUE)),
		);


		$this->Tbl_neraca_data_model->update_by_uuid_data_neraca($uuid_data_neraca, $data);

		print_r($data);
		die;

		$this->session->set_flashdata('message', 'Create Record Success');
		redirect(site_url('tbl_neraca_data'));
	}




	public function neraca_view()
	{
		$data_detail = $this->Tbl_accounting_detail_model->get_all();

		$data = array(
			'data_detail' => $data_detail,
			// 'start' => $start,
		);

		// $this->load->view('tbl_accounting_detail/tbl_accounting_detail_list');
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_neraca_data/adminlte310_neraca_view', $data);
	}





	public function neraca_cetak($Get_tahun = null, $Get_bulan = null)
	{
		if (!$this->_is_valid_report_period($Get_tahun, $Get_bulan)) {
			show_error('Periode neraca tidak valid.', 400);
			return;
		}
		$Get_tahun = (int) $Get_tahun;

		if ($Get_bulan && (int) $Get_bulan > 0) {
			$this->load->helper('dashboard_laporan_publish');
			dashboard_laporan_require_published_or_deny($this, 'neraca', $Get_tahun, $Get_bulan);
		}

		$this->_ensure_neraca_kelompok_table();
		$this->_ensure_neraca_transaksi_table();

		if ($Get_bulan) {
			$data_detail = $this->db
				->where('tahun_transaksi', $Get_tahun)
				->where('bulan_transaksi', (int) $Get_bulan)
				->get('tbl_neraca_data')
				->row();
		} else {
			$Get_bulan = 0;
			$data_detail = $this->db
				->where('tahun_transaksi', $Get_tahun)
				->where('bulan_transaksi', $Get_bulan)
				->get('tbl_neraca_data')
				->row();
		}

		if (!$data_detail) {
			show_error('Data neraca tidak ditemukan.', 404);
			return;
		}
		$this->_populate_neraca_transaction_nominals($data_detail);

		$neraca_kelompok_transaksi = $this->db
			->where('aktif', 1)
			->order_by('sisi', 'ASC')
			->order_by('posisi', 'ASC')
			->get('sys_neraca_kelompok_transaksi')
			->result();
		$neraca_transaksi_by_kelompok = array();
		foreach ($neraca_kelompok_transaksi as $group) {
			$neraca_transaksi_by_kelompok[$group->kode] = array();
		}
		$neraca_transaksi = $this->db
			->where('aktif', 1)
			->order_by('kelompok_kode', 'ASC')
			->order_by('posisi', 'ASC')
			->get('sys_neraca_transaksi')
			->result();
		foreach ($neraca_transaksi as $transaction) {
			if (isset($neraca_transaksi_by_kelompok[$transaction->kelompok_kode])) {
				$neraca_transaksi_by_kelompok[$transaction->kelompok_kode][] = $transaction;
			}
		}

		$format = strtolower(trim((string) $this->input->get('format')));
		if ($format === 'excel') {
			$this->load->helper('tbl_neraca_data_cetak');
			if (!function_exists('tbl_neraca_data_export_excel_cetak_output')) {
				show_error('Helper cetak Excel neraca tidak ditemukan.', 500);
				return;
			}
			tbl_neraca_data_export_excel_cetak_output(
				$this,
				$Get_tahun,
				$Get_bulan,
				$data_detail,
				$neraca_kelompok_transaksi,
				$neraca_transaksi_by_kelompok
			);
			return;
		}

		$data = array(
			'data_tbl_neraca_data' => $data_detail,
			'tahun_neraca' => $data_detail->tahun_transaksi,
			'bulan_neraca' => $data_detail->bulan_transaksi,
			'neraca_kelompok_transaksi' => $neraca_kelompok_transaksi,
			'neraca_transaksi_by_kelompok' => $neraca_transaksi_by_kelompok,
		);

		$this->load->helper('tbl_neraca_data_cetak');

		if ($format === 'pdf') {
			$this->load->library('PdfGenerator');
			$html = $this->load->view('anekadharma/tbl_neraca_data/adminlte310_neraca_cetak.php', $data, true);
			$this->pdf->loadHtml($html);
			$this->pdf->setPaper('A4', 'landscape');
			$this->pdf->render();
			$this->pdf->stream('CETAK_NERACA.pdf', array('Attachment' => 0));
			return;
		}

		$this->load->view('anekadharma/tbl_neraca_data/adminlte310_neraca_cetak.php', $data);
		return;
	}

	public function neraca_cetak_excel($Get_tahun = null, $Get_bulan = null)
	{
		if (!$this->_is_valid_report_period($Get_tahun, $Get_bulan)) {
			show_error('Periode neraca tidak valid.', 400);
			return;
		}

		$url = 'Tbl_neraca_data/neraca_cetak/' . $Get_tahun;
		if ($Get_bulan !== null && $Get_bulan !== '') {
			$url .= '/' . $Get_bulan;
		}
		redirect(site_url($url . '?format=excel'));
	}

	private function _is_valid_report_period($year, $month)
	{
		if (!preg_match('/^\d{4}$/D', (string) $year)) {
			return false;
		}

		if ($month === null || $month === '') {
			return true;
		}

		return preg_match('/^(?:0|0?[1-9]|1[0-2])$/D', (string) $month) === 1;
	}

	private function _is_valid_neraca_record_id($id)
	{
		return ctype_digit((string) $id) && (int) $id > 0;
	}

	private function _is_valid_neraca_field($field)
	{
		$this->load->helper('neraca_kode_akun');
		return is_string($field)
			&& array_key_exists($field, neraca_field_labels());
	}

	private function _load_neraca_form_view($data)
	{
		$this->_ensure_neraca_kelompok_table();
		$this->_ensure_neraca_transaksi_table();
		$data['neraca_kelompok_transaksi'] = $this->db
			->where('aktif', 1)
			->order_by('sisi', 'ASC')
			->order_by('posisi', 'ASC')
			->get('sys_neraca_kelompok_transaksi')
			->result();
		$this->load->helper('neraca_kode_akun');
		if (!isset($data['neraca_field_labels'])) {
			$data['neraca_field_labels'] = neraca_field_labels();
		}
		$tahun_neraca = isset($data['tahun_neraca']) ? (int) $data['tahun_neraca'] : (int) date('Y');
		$bulan_transaksi = isset($data['bulan_transaksi']) ? (int) $data['bulan_transaksi'] : 0;

		if (!isset($data['data_tbl_neraca_data']) || !is_object($data['data_tbl_neraca_data'])) {
			$data['data_tbl_neraca_data'] = neraca_prepare_form_row_defaults();
		}

		$neraca_saldo_map = neraca_get_neraca_saldo_map($this, $tahun_neraca, $bulan_transaksi);
		$neraca_settings_by_field = neraca_preload_field_kode_lists($this);
		$data['neraca_system_totals'] = neraca_compute_all_system_totals(
			$this,
			$tahun_neraca,
			$bulan_transaksi,
			$neraca_saldo_map,
			$neraca_settings_by_field
		);
		if (!$this->_ensure_neraca_page_reference_table()) {
			show_error('Tabel referensi halaman transaksi neraca tidak dapat disiapkan.', 500);
			return;
		}
		if (!$this->_ensure_neraca_transaksi_source_table()) {
			show_error('Tabel pilihan sumber transaksi neraca tidak dapat disiapkan.', 500);
			return;
		}
		$reference_record_id = isset($data['data_tbl_neraca_data']->id)
			? (int) $data['data_tbl_neraca_data']->id
			: 0;
		$page_references = $reference_record_id > 0
			? $this->db
				->select('page_ref.total, page_ref.transaction_id, transaksi.kode')
				->from('sys_neraca_transaksi_page_reference AS page_ref')
				->join('sys_neraca_transaksi AS transaksi', 'transaksi.id = page_ref.transaction_id')
				->where('page_ref.record_id', $reference_record_id)
				->where('page_ref.is_active', 1)
				->get()
				->result()
			: array();
		$page_reference_totals = array();
		foreach ($page_references as $page_reference) {
			$page_reference_totals[(int) $page_reference->transaction_id] = (float) $page_reference->total;
		}
		$manual_totals = $reference_record_id > 0
			? $this->_neraca_transaksi_manual_totals($reference_record_id)
			: array();
		if ($manual_totals === false) {
			show_error('Tabel data manual transaksi neraca tidak dapat dibaca.', 500);
			return;
		}
		$stored_sources = array();
		if ($reference_record_id > 0) {
			$source_rows = $this->db
				->where('record_id', $reference_record_id)
				->get('sys_neraca_transaksi_source')
				->result();
			foreach ($source_rows as $source_row) {
				$stored_sources[(int) $source_row->transaction_id] = (string) $source_row->sumber;
			}
		}
		$data['neraca_transaction_sources'] = array();
		$data['neraca_page_reference_active_fields'] = array();
		$data['neraca_manual_active_fields'] = array();
		$transactions = $this->db->get('sys_neraca_transaksi')->result();
		$valid_sources = array('kode_akun', 'referensi_tabel', 'halaman_aplikasi', 'data_manual');
		foreach ($transactions as $transaction) {
			$transaction_id = (int) $transaction->id;
			$field = (string) $transaction->kode;
			$source = isset($stored_sources[$transaction_id]) && in_array($stored_sources[$transaction_id], $valid_sources, true)
				? $stored_sources[$transaction_id]
				: (isset($manual_totals[$transaction_id])
					? 'data_manual'
					: (isset($page_reference_totals[$transaction_id]) ? 'halaman_aplikasi' : 'kode_akun'));
			$data['neraca_transaction_sources'][$transaction_id] = $source;
			if ($source === 'halaman_aplikasi') {
				$data['neraca_page_reference_active_fields'][$field] = true;
				$data['neraca_system_totals'][$field] = isset($page_reference_totals[$transaction_id])
					? (float) $page_reference_totals[$transaction_id]
					: 0;
			} elseif ($source === 'data_manual') {
				$data['neraca_manual_active_fields'][$field] = true;
				$data['neraca_system_totals'][$field] = isset($manual_totals[$transaction_id])
					? (float) $manual_totals[$transaction_id]['saldo']
					: 0;
			}
		}
		$data['neraca_kode_akun_settings'] = $neraca_settings_by_field;
		$data['neraca_kode_akun_saldo_by_kode'] = array();
		foreach ($neraca_saldo_map['rows_by_kode'] as $kode_akun => $saldo_row) {
			$data['neraca_kode_akun_saldo_by_kode'][(string) $kode_akun] = array(
				'ns_debet_raw' => isset($saldo_row['ns_debet_raw']) ? (float) $saldo_row['ns_debet_raw'] : 0,
				'ns_kredit_raw' => isset($saldo_row['ns_kredit_raw']) ? (float) $saldo_row['ns_kredit_raw'] : 0,
			);
		}

		$this->load->model('Sys_kode_akun_model');
		$all_kode_akun = $this->Sys_kode_akun_model->get_all_order_by_kode_akun_ASC();
		$data['neraca_kode_akun_accounts'] = array();
		$akun_codes_by_group = array();
		foreach ($all_kode_akun as $akun) {
			$kode_akun = (string) $akun->kode_akun;
			$data['neraca_kode_akun_accounts'][] = array(
				'kode_akun' => $kode_akun,
				'nama_akun' => (string) $akun->nama_akun,
			);
			$group = isset($akun->group) ? (string) $akun->group : '';
			if ($group !== '') {
				if (!isset($akun_codes_by_group[$group])) {
					$akun_codes_by_group[$group] = array();
				}
				$akun_codes_by_group[$group][] = $kode_akun;
			}
		}

		$data['neraca_kode_akun_fallback_codes'] = array();
		$field_fallback_groups = neraca_field_fallback_groups();
		foreach (array_keys(neraca_field_labels()) as $field_neraca) {
			if ($field_neraca === 'kas') {
				$data['neraca_kode_akun_fallback_codes'][$field_neraca] = array('11101');
			} else {
				$fallback_group = isset($field_fallback_groups[$field_neraca])
					? $field_fallback_groups[$field_neraca]
					: null;
				$data['neraca_kode_akun_fallback_codes'][$field_neraca] = ($fallback_group !== null && isset($akun_codes_by_group[$fallback_group]))
					? $akun_codes_by_group[$fallback_group]
					: array();
			}
		}

		$data['neraca_field_is_pasiva'] = array();
		foreach (array_keys(neraca_field_labels()) as $field_neraca) {
			$data['neraca_field_is_pasiva'][$field_neraca] = neraca_is_pasiva_field($field_neraca);
		}
		$data['neraca_tahun_neraca'] = $tahun_neraca;
		$data['neraca_bulan_transaksi'] = $bulan_transaksi;
		$this->template->set('page_footer_scripts', $this->load->view(
			'anekadharma/tbl_neraca_data/partials/modal_neraca_kode_akun_script',
			$data,
			TRUE
		));
		$this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/tbl_neraca_data/adminlte310_neraca_form', $data);
	}

	private function _ensure_neraca_kelompok_table()
	{
		if (!$this->db->table_exists('sys_neraca_kelompok_transaksi')) {
			$this->db->query("
				CREATE TABLE sys_neraca_kelompok_transaksi (
					id INT UNSIGNED NOT NULL AUTO_INCREMENT,
					sisi VARCHAR(10) NOT NULL,
					kode VARCHAR(64) NOT NULL,
					nama VARCHAR(100) NOT NULL,
					total_caption VARCHAR(150) NOT NULL DEFAULT '',
					posisi INT NOT NULL DEFAULT 1,
					aktif TINYINT(1) NOT NULL DEFAULT 1,
					PRIMARY KEY (id),
					UNIQUE KEY uniq_neraca_kelompok_sisi_kode (sisi, kode)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8
			");
		}
		if (!$this->db->field_exists('total_caption', 'sys_neraca_kelompok_transaksi')) {
			$this->db->query("ALTER TABLE sys_neraca_kelompok_transaksi ADD COLUMN total_caption VARCHAR(150) NOT NULL DEFAULT '' AFTER nama");
		}

		$defaults = array(
			'aktiva' => array(
				array('aktiva_lancar', 'Aktiva Lancar'),
				array('aktiva_tetap', 'Aktiva Tetap'),
				array('aktiva_tetap_tidak_berwujud', 'Aktiva Tetap Tidak Berwujud'),
				array('aktiva_lain_lain', 'Aktiva Lain-Lain'),
			),
			'pasiva' => array(
				array('utang_lancar', 'Utang Lancar'),
				array('utang_jangka_panjang', 'Utang Jangka Panjang'),
				array('modal_dan_laba_ditahan', 'Modal dan Laba ditahan'),
			),
		);

		foreach ($defaults as $sisi => $rows) {
			foreach ($rows as $index => $row) {
				$exists = $this->db
					->where('sisi', $sisi)
					->where('kode', $row[0])
					->count_all_results('sys_neraca_kelompok_transaksi');
				if ($exists === 0) {
					$this->db->insert('sys_neraca_kelompok_transaksi', array(
						'sisi' => $sisi,
						'kode' => $row[0],
						'nama' => $row[1],
						'total_caption' => $row[0] === 'utang_lancar' ? 'Utang Lancar XX' : '',
						'posisi' => $index + 1,
						'aktif' => 1,
					));
				} elseif ($row[0] === 'utang_lancar') {
					$current = $this->db
						->select('id,total_caption')
						->where('sisi', $sisi)
						->where('kode', $row[0])
						->get('sys_neraca_kelompok_transaksi')
						->row();
					if ($current && trim((string) $current->total_caption) === '') {
						$this->db->where('id', (int) $current->id)->update('sys_neraca_kelompok_transaksi', array('total_caption' => 'Utang Lancar XX'));
					}
				}
			}
		}
	}

	private function _ensure_neraca_transaksi_table($json_response = false)
	{
		if (!$this->db->table_exists('sys_neraca_transaksi')) {
			$db_debug = $this->db->db_debug;
			$this->db->db_debug = false;
			$created = $this->db->query("
				CREATE TABLE sys_neraca_transaksi (
					id INT UNSIGNED NOT NULL AUTO_INCREMENT,
					sisi VARCHAR(10) NOT NULL,
					kelompok_kode VARCHAR(64) NOT NULL,
					kode VARCHAR(64) NOT NULL,
					nama VARCHAR(100) NOT NULL,
					posisi INT NOT NULL DEFAULT 1,
					aktif TINYINT(1) NOT NULL DEFAULT 1,
					PRIMARY KEY (id),
					UNIQUE KEY uniq_neraca_transaksi (kelompok_kode, kode)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8
			");
			$this->db->db_debug = $db_debug;
			if ($created === false && !$this->db->table_exists('sys_neraca_transaksi')) {
				$this->_neraca_transaction_setup_failure('Tabel konfigurasi transaksi neraca tidak dapat disiapkan.', $json_response);
				return false;
			}
		}
		if (!$this->_ensure_neraca_transaction_nominal_table($json_response)) {
			return false;
		}

		$defaults = array(
			'aktiva_lancar' => array('kas', 'bank', 'piutang_usaha', 'persediaan', 'uang_muka_pajak'),
			'aktiva_tetap' => array('aktiva_tetap_berwujud', 'akumulasi_depresiasi_atb'),
			'aktiva_tetap_tidak_berwujud' => array('aktiva_tetap_tidak_berwujud', 'akumulasi_depresiasi_attb'),
			'aktiva_lain_lain' => array('piutang_non_usaha', 'piutang_non_usaha_pihak_ketiga', 'piutang_non_usaha_radio', 'ljpj_taman_gedung_kesenian_gabusan', 'ljpj_kompleks_gedung_kesenian', 'ljpj_radio', 'ljpj_kerjasama_operasi_apotek_dharma_usaha', 'ljpj_peternakan', 'ijpj_kerjasama_itf_bawuran', 'ljpj_kerjasama_pdu_cabean_panggungharjo', 'aset_lain_lain'),
			'utang_lancar' => array('utang_usaha', 'utang_pajak'),
			'utang_jangka_panjang' => array('utang_afiliasi', 'utang_bank'),
			'modal_dan_laba_ditahan' => array('modal_dasar_dan_penyertaan', 'cadangan_umum', 'laba_bumd_pad', 'laba_rugi_tahun_lalu', 'laba_rugi_tahun_berjalan'),
		);
		$this->load->helper('neraca_kode_akun');
		$labels = neraca_field_labels();
		foreach ($defaults as $kelompok => $codes) {
			$sisi = strpos($kelompok, 'utang') === 0 || $kelompok === 'modal_dan_laba_ditahan' ? 'pasiva' : 'aktiva';
			foreach ($codes as $index => $kode) {
				$exists = $this->db->where('kelompok_kode', $kelompok)->where('kode', $kode)->count_all_results('sys_neraca_transaksi');
				if ($exists === 0) {
					$this->db->insert('sys_neraca_transaksi', array(
						'sisi' => $sisi,
						'kelompok_kode' => $kelompok,
						'kode' => $kode,
						'nama' => isset($labels[$kode]) ? $labels[$kode] : ucwords(str_replace('_', ' ', $kode)),
						'posisi' => $index + 1,
						'aktif' => 1,
					));
				}
			}
		}

		if ($this->db->table_exists('tbl_neraca_data')) {
			$transactions = $this->db->get('sys_neraca_transaksi')->result();
			foreach ($transactions as $transaction) {
				$field = trim((string) $transaction->kode);
				if (!$this->_is_valid_neraca_transaction_field($field)) {
					$field = 'neraca_transaksi_' . (int) $transaction->id;
					$conflict = $this->db
						->where('kode', $field)
						->where('id !=', (int) $transaction->id)
						->count_all_results('sys_neraca_transaksi');
					if ($conflict > 0 || !$this->_ensure_neraca_transaction_value_field($field)) {
						$this->_neraca_transaction_setup_failure('Kode field untuk transaksi neraca tidak dapat disiapkan.', $json_response);
						return false;
					}
					if (!$this->db->where('id', (int) $transaction->id)->update('sys_neraca_transaksi', array('kode' => $field))) {
						$this->_neraca_transaction_setup_failure('Kode transaksi neraca gagal diperbarui.', $json_response);
						return false;
					}
				}
			}
		}
		return true;
	}

	private function _neraca_transaksi_manual_table_name($transaction)
	{
		if (!is_object($transaction) || !isset($transaction->id, $transaction->kelompok_kode, $transaction->sisi)) {
			return false;
		}
		$group_key = (string) $transaction->sisi . '|' . (string) $transaction->kelompok_kode;
		if (!array_key_exists($group_key, $this->neracaManualGroupIdCache)) {
			$group = $this->db
				->select('id')
				->where('sisi', (string) $transaction->sisi)
				->where('kode', (string) $transaction->kelompok_kode)
				->get('sys_neraca_kelompok_transaksi')
				->row();
			$this->neracaManualGroupIdCache[$group_key] = $group ? (int) $group->id : 0;
		}
		$group_id = (int) $this->neracaManualGroupIdCache[$group_key];
		$transaction_id = (int) $transaction->id;
		if ($group_id <= 0 || $transaction_id <= 0) {
			return false;
		}
		$table = 'sys_neraca_manual_g' . $group_id . '_t' . $transaction_id;
		return preg_match('/^[A-Za-z0-9_]{1,64}$/D', $table) ? $table : false;
	}

	private function _ensure_neraca_transaksi_source_table()
	{
		if ($this->db->table_exists('sys_neraca_transaksi_source')) {
			return true;
		}
		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		$created = $this->db->query("
			CREATE TABLE sys_neraca_transaksi_source (
				record_id INT UNSIGNED NOT NULL,
				group_id INT UNSIGNED NOT NULL,
				transaction_id INT UNSIGNED NOT NULL,
				sumber VARCHAR(32) NOT NULL DEFAULT 'kode_akun',
				date_update DATETIME NOT NULL,
				PRIMARY KEY (record_id, transaction_id),
				KEY idx_neraca_transaction_source (group_id, transaction_id)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8
		");
		$this->db->db_debug = $db_debug;
		return $created !== false || $this->db->table_exists('sys_neraca_transaksi_source');
	}

	private function _save_neraca_transaksi_source($record_id, $transaction, $source)
	{
		$table_name = $this->_neraca_transaksi_manual_table_name($transaction);
		if ($table_name === false || !$this->_ensure_neraca_transaksi_source_table()) {
			return false;
		}
		$group_key = (string) $transaction->sisi . '|' . (string) $transaction->kelompok_kode;
		return $this->db->query(
			'INSERT INTO sys_neraca_transaksi_source (record_id, group_id, transaction_id, sumber, date_update) '
				. 'VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE '
				. 'group_id = VALUES(group_id), sumber = VALUES(sumber), date_update = VALUES(date_update)',
			array(
				(int) $record_id,
				(int) $this->neracaManualGroupIdCache[$group_key],
				(int) $transaction->id,
				(string) $source,
				date('Y-m-d H:i:s'),
			)
		) !== false;
	}

	private function _ensure_neraca_transaksi_manual_table($transaction, $create_if_missing = true)
	{
		$table = $this->_neraca_transaksi_manual_table_name($transaction);
		if ($table === false) {
			return false;
		}
		if (!$this->db->table_exists($table)) {
			if (!$create_if_missing) {
				return null;
			}
			$group_key = (string) $transaction->sisi . '|' . (string) $transaction->kelompok_kode;
			$group_id = (int) $this->neracaManualGroupIdCache[$group_key];
			$db_debug = $this->db->db_debug;
			$this->db->db_debug = false;
			$created = $this->db->query("
				CREATE TABLE `" . $table . "` (
					record_id INT UNSIGNED NOT NULL,
					group_id INT UNSIGNED NOT NULL,
					transaction_id INT UNSIGNED NOT NULL,
					row_no INT UNSIGNED NOT NULL,
					tanggal DATE NOT NULL,
					kode_transaksi VARCHAR(100) NOT NULL DEFAULT '',
					nama_transaksi VARCHAR(255) NOT NULL,
					debet DECIMAL(20,2) NOT NULL DEFAULT 0,
					kredit DECIMAL(20,2) NOT NULL DEFAULT 0,
					is_active TINYINT(1) NOT NULL DEFAULT 1,
					PRIMARY KEY (record_id, row_no),
					KEY idx_manual_transaction (record_id, group_id, transaction_id)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8
			");
			$this->db->db_debug = $db_debug;
			if ($created === false && !$this->db->table_exists($table)) {
				return false;
			}
		}
		foreach (array('record_id', 'group_id', 'transaction_id', 'row_no', 'tanggal', 'kode_transaksi', 'nama_transaksi', 'debet', 'kredit', 'is_active') as $field) {
			if (!$this->db->field_exists($field, $table)) {
				return false;
			}
		}
		$group_key = (string) $transaction->sisi . '|' . (string) $transaction->kelompok_kode;
		$group_id = (int) $this->neracaManualGroupIdCache[$group_key];
		$foreign_rows = $this->db->query(
			'SELECT COUNT(*) AS total FROM `' . $table . '` WHERE group_id <> ? OR transaction_id <> ?',
			array($group_id, (int) $transaction->id)
		)->row();
		if ($foreign_rows && (int) $foreign_rows->total > 0) {
			return false;
		}

		if ($this->db->table_exists('sys_neraca_transaksi_manual')) {
			$legacy_rows = $this->db
				->select('record_id, row_no, tanggal, kode_transaksi, nama_transaksi, debet, kredit, is_active')
				->where('transaction_id', (int) $transaction->id)
				->order_by('record_id', 'ASC')
				->order_by('row_no', 'ASC')
				->get('sys_neraca_transaksi_manual')
				->result_array();
			$legacy_by_record = array();
			foreach ($legacy_rows as $legacy_row) {
				$legacy_by_record[(int) $legacy_row['record_id']][] = $legacy_row;
			}
			foreach ($legacy_by_record as $record_id => $record_rows) {
				$existing_count = $this->db
					->where('record_id', (int) $record_id)
					->where('group_id', $group_id)
					->where('transaction_id', (int) $transaction->id)
					->count_all_results($table);
				if ($existing_count > 0) {
					continue;
				}
				$migration_rows = array();
				foreach ($record_rows as $legacy_row) {
					$migration_rows[] = array(
						'record_id' => (int) $record_id,
						'group_id' => $group_id,
						'transaction_id' => (int) $transaction->id,
						'row_no' => (int) $legacy_row['row_no'],
						'tanggal' => $legacy_row['tanggal'],
						'kode_transaksi' => $legacy_row['kode_transaksi'],
						'nama_transaksi' => $legacy_row['nama_transaksi'],
						'debet' => $legacy_row['debet'],
						'kredit' => $legacy_row['kredit'],
						'is_active' => (int) $legacy_row['is_active'],
					);
				}
				if ($this->db->insert_batch($table, $migration_rows) === false) {
					return false;
				}
			}
		}
		return $table;
	}

	private function _neraca_transaksi_manual_totals($record_id)
	{
		if ($this->db->table_exists('sys_neraca_transaksi_manual')) {
			$legacy_transactions = $this->db
				->distinct()
				->select('transaction_id')
				->where('record_id', (int) $record_id)
				->get('sys_neraca_transaksi_manual')
				->result();
			foreach ($legacy_transactions as $legacy_transaction) {
				$transaction = $this->db
					->where('id', (int) $legacy_transaction->transaction_id)
					->get('sys_neraca_transaksi')
					->row();
				if ($transaction && $this->_ensure_neraca_transaksi_manual_table($transaction, true) === false) {
					return false;
				}
			}
		}
		$transactions = $this->db->get('sys_neraca_transaksi')->result();
		$totals = array();
		foreach ($transactions as $transaction) {
			$table = $this->_ensure_neraca_transaksi_manual_table($transaction, false);
			if ($table === false) {
				return false;
			}
			if ($table === null) {
				continue;
			}
			$row = $this->db
				->select('SUM(debet) AS total_debet, SUM(kredit) AS total_kredit')
				->where('record_id', (int) $record_id)
				->where('group_id', (int) $this->neracaManualGroupIdCache[(string) $transaction->sisi . '|' . (string) $transaction->kelompok_kode])
				->where('transaction_id', (int) $transaction->id)
				->where('is_active', 1)
				->get($table)
				->row();
			if ($row && $row->total_debet !== null) {
				$debet = (float) $row->total_debet;
				$kredit = (float) $row->total_kredit;
				$totals[(int) $transaction->id] = array(
					'debet' => $debet,
					'kredit' => $kredit,
					'saldo' => $debet - $kredit,
				);
			}
		}
		return $totals;
	}

	private function _ensure_neraca_transaction_nominal_table($json_response = false)
	{
		if ($this->db->table_exists('sys_neraca_transaksi_nominal')) {
			return true;
		}

		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		$created = $this->db->query("
			CREATE TABLE sys_neraca_transaksi_nominal (
				record_id INT UNSIGNED NOT NULL,
				transaction_id INT UNSIGNED NOT NULL,
				nominal DECIMAL(20,2) NOT NULL DEFAULT 0,
				PRIMARY KEY (record_id, transaction_id),
				KEY idx_neraca_transaksi_nominal_transaction (transaction_id)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8
		");
		$this->db->db_debug = $db_debug;
		if ($created === false && !$this->db->table_exists('sys_neraca_transaksi_nominal')) {
			$this->_neraca_transaction_setup_failure('Tabel nominal transaksi neraca tidak dapat disiapkan.', $json_response);
			return false;
		}
		return true;
	}

	private function _neraca_transaction_setup_failure($message, $json_response)
	{
		if ($json_response) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => $message));
			return;
		}
		show_error($message, 500);
	}

	private function _save_neraca_transaction_nominal($record_id, $transaction, $nominal)
	{
		if ($this->db->field_exists($transaction->kode, 'tbl_neraca_data')) {
			return $this->db
				->where('id', (int) $record_id)
				->update('tbl_neraca_data', array($transaction->kode => $nominal));
		}

		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		$saved = $this->db->query(
			'INSERT INTO sys_neraca_transaksi_nominal (record_id, transaction_id, nominal) VALUES (?, ?, ?) '
				. 'ON DUPLICATE KEY UPDATE nominal = VALUES(nominal)',
			array((int) $record_id, (int) $transaction->id, $nominal)
		);
		$this->db->db_debug = $db_debug;
		return $saved !== false;
	}

	private function _populate_neraca_transaction_nominals($record)
	{
		if (!$record || !isset($record->id) || !$this->db->table_exists('sys_neraca_transaksi_nominal')) {
			return;
		}
		$nominals = $this->db
			->select('transaksi.kode, nominal.nominal')
			->from('sys_neraca_transaksi_nominal AS nominal')
			->join('sys_neraca_transaksi AS transaksi', 'transaksi.id = nominal.transaction_id')
			->where('nominal.record_id', (int) $record->id)
			->get()
			->result();
		foreach ($nominals as $value) {
			if (!isset($record->{$value->kode})) {
				$record->{$value->kode} = (float) $value->nominal;
			}
		}
	}

	private function _is_valid_neraca_transaction_field($field)
	{
		return preg_match('/^[A-Za-z][A-Za-z0-9_]{0,63}$/', $field) === 1
			&& !in_array(strtolower($field), array('id', 'uuid_data_neraca', 'tahun_transaksi', 'bulan_transaksi'), true);
	}

	private function _ensure_neraca_transaction_value_field($field)
	{
		if (!$this->_is_valid_neraca_transaction_field($field) || !$this->db->table_exists('tbl_neraca_data')) {
			return false;
		}
		if ($this->db->field_exists($field, 'tbl_neraca_data')) {
			return true;
		}

		$table = $this->db->protect_identifiers('tbl_neraca_data');
		$db_debug = $this->db->db_debug;
		$this->db->db_debug = false;
		$result = $this->db->query(
			'ALTER TABLE ' . $table . ' ADD `' . $field . '` DECIMAL(20,2) NOT NULL DEFAULT 0'
		);
		$this->db->db_debug = $db_debug;
		return $result !== false && $this->db->field_exists($field, 'tbl_neraca_data');
	}

	public function ajax_neraca_kelompok_caption_update()
	{
		header('Content-Type: application/json; charset=utf-8');
		$kode = strtolower(trim((string) $this->input->post('kode')));
		$caption = trim((string) $this->input->post('caption'));
		if ($kode === '') {
			echo json_encode(array('success' => false, 'message' => 'Kelompok tidak valid.'));
			return;
		}
		$this->_ensure_neraca_kelompok_table();
		$this->db->where('kode', $kode)->update('sys_neraca_kelompok_transaksi', array('total_caption' => $caption));
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_kelompok($sisi = null)
	{
		header('Content-Type: application/json; charset=utf-8');
		$sisi = strtolower(trim((string) $sisi));
		if (!in_array($sisi, array('aktiva', 'pasiva'), true)) {
			echo json_encode(array('success' => false, 'message' => 'Kelompok tidak valid.'));
			return;
		}

		$this->_ensure_neraca_kelompok_table();
		$this->db->where('sisi', $sisi);
		if ((int) $this->input->get('include_inactive') !== 1) {
			$this->db->where('aktif', 1);
		}
		$rows = $this->db
			->order_by('posisi', 'ASC')
			->get('sys_neraca_kelompok_transaksi')
			->result_array();
		echo json_encode(array('success' => true, 'rows' => $rows));
	}

	public function ajax_neraca_kelompok_status_update()
	{
		header('Content-Type: application/json; charset=utf-8');
		$id = (int) $this->input->post('id');
		$aktif = $this->input->post('aktif');
		if ($id <= 0 || !in_array((string) $aktif, array('0', '1'), true)) {
			echo json_encode(array('success' => false, 'message' => 'Status kelompok tidak valid.'));
			return;
		}

		$this->_ensure_neraca_kelompok_table();
		$group = $this->db->where('id', $id)->get('sys_neraca_kelompok_transaksi')->row();
		if (!$group) {
			echo json_encode(array('success' => false, 'message' => 'Kelompok transaksi tidak ditemukan.'));
			return;
		}
		$updated = $this->db->where('id', $id)->update('sys_neraca_kelompok_transaksi', array('aktif' => (int) $aktif));
		if (!$updated) {
			echo json_encode(array('success' => false, 'message' => 'Status kelompok gagal disimpan.'));
			return;
		}
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_kelompok_update()
	{
		header('Content-Type: application/json; charset=utf-8');
		$sisi = strtolower(trim((string) $this->input->post('sisi')));
		$order = $this->input->post('order');
		if (!in_array($sisi, array('aktiva', 'pasiva'), true) || !is_array($order)) {
			echo json_encode(array('success' => false, 'message' => 'Data posisi tidak valid.'));
			return;
		}

		$this->_ensure_neraca_kelompok_table();
		foreach ($order as $posisi => $kode) {
			$this->db
				->where('sisi', $sisi)
				->where('kode', (string) $kode)
				->update('sys_neraca_kelompok_transaksi', array('posisi' => (int) $posisi + 1));
		}
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_kelompok_add()
	{
		header('Content-Type: application/json; charset=utf-8');
		$sisi = strtolower(trim((string) $this->input->post('sisi')));
		$nama = trim((string) $this->input->post('nama'));
		if (!in_array($sisi, array('aktiva', 'pasiva'), true) || $nama === '') {
			echo json_encode(array('success' => false, 'message' => 'Sisi atau nama kelompok tidak valid.'));
			return;
		}

		$this->_ensure_neraca_kelompok_table();
		$kode = $this->_neraca_kelompok_kode($nama, $sisi);
		$counter = 2;
		$base_kode = $kode;
		while ($this->db->where('sisi', $sisi)->where('kode', $kode)->count_all_results('sys_neraca_kelompok_transaksi') > 0) {
			$kode = $base_kode . '_' . $counter++;
		}
		$row = $this->db->select_max('posisi')->where('sisi', $sisi)->get('sys_neraca_kelompok_transaksi')->row();
		$posisi = (int) (($row ? $row->posisi : 0) + 1);
		$this->db->insert('sys_neraca_kelompok_transaksi', array(
			'sisi' => $sisi,
			'kode' => $kode,
			'nama' => $nama,
			'posisi' => $posisi,
			'aktif' => 1,
		));
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_kelompok_edit()
	{
		header('Content-Type: application/json; charset=utf-8');
		$id = (int) $this->input->post('id');
		$nama = trim((string) $this->input->post('nama'));
		if ($id <= 0 || $nama === '') {
			echo json_encode(array('success' => false, 'message' => 'Data kelompok tidak valid.'));
			return;
		}
		$this->_ensure_neraca_kelompok_table();
		$this->db->where('id', $id)->update('sys_neraca_kelompok_transaksi', array('nama' => $nama));
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_kelompok_delete()
	{
		header('Content-Type: application/json; charset=utf-8');
		$id = (int) $this->input->post('id');
		if ($id <= 0) {
			echo json_encode(array('success' => false, 'message' => 'Kelompok tidak valid.'));
			return;
		}
		$this->_ensure_neraca_kelompok_table();
		$this->db->where('id', $id)->update('sys_neraca_kelompok_transaksi', array('aktif' => 0));
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_transaksi($kelompok = null)
	{
		header('Content-Type: application/json; charset=utf-8');
		$kelompok = strtolower(trim((string) $kelompok));
		if ($kelompok === '') {
			echo json_encode(array('success' => false, 'message' => 'Kelompok tidak valid.'));
			return;
		}
		if (!$this->_ensure_neraca_transaksi_table(true)) {
			return;
		}
		$this->db->where('kelompok_kode', $kelompok);
		if ((int) $this->input->get('include_inactive') !== 1) {
			$this->db->where('aktif', 1);
		}
		$rows = $this->db->order_by('posisi', 'ASC')->get('sys_neraca_transaksi')->result_array();
		$record_id = (int) $this->input->get('record_id');
		$record = $record_id > 0
			? $this->db->where('id', $record_id)->get('tbl_neraca_data')->row()
			: null;
		$stored_nominals = array();
		if ($record && $this->db->table_exists('sys_neraca_transaksi_nominal')) {
			$values = $this->db
				->where('record_id', $record_id)
				->get('sys_neraca_transaksi_nominal')
				->result();
			foreach ($values as $value) {
				$stored_nominals[(int) $value->transaction_id] = (float) $value->nominal;
			}
		}
		foreach ($rows as &$transaction) {
			$field = $transaction['kode'];
			$value = $record && isset($record->$field)
				? (float) $record->$field
				: (isset($stored_nominals[(int) $transaction['id']]) ? $stored_nominals[(int) $transaction['id']] : 0);
			$transaction['nominal'] = number_format($value, 2, ',', '.');
		}
		unset($transaction);
		echo json_encode(array('success' => true, 'rows' => $rows));
	}

	public function ajax_neraca_transaksi_status_update()
	{
		header('Content-Type: application/json; charset=utf-8');
		$id = (int) $this->input->post('id');
		$aktif = $this->input->post('aktif');
		if ($id <= 0 || !in_array((string) $aktif, array('0', '1'), true)) {
			echo json_encode(array('success' => false, 'message' => 'Status transaksi tidak valid.'));
			return;
		}

		if (!$this->_ensure_neraca_transaksi_table(true)) {
			return;
		}
		$transaction = $this->db->where('id', $id)->get('sys_neraca_transaksi')->row();
		if (!$transaction) {
			echo json_encode(array('success' => false, 'message' => 'Transaksi tidak ditemukan.'));
			return;
		}
		$updated = $this->db->where('id', $id)->update('sys_neraca_transaksi', array('aktif' => (int) $aktif));
		if (!$updated) {
			echo json_encode(array('success' => false, 'message' => 'Status transaksi gagal disimpan.'));
			return;
		}
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_transaksi_update()
	{
		header('Content-Type: application/json; charset=utf-8');
		$kelompok = strtolower(trim((string) $this->input->post('kelompok')));
		$order = $this->input->post('order');
		if ($kelompok === '' || !is_array($order)) {
			echo json_encode(array('success' => false, 'message' => 'Data posisi tidak valid.'));
			return;
		}
		if (!$this->_ensure_neraca_transaksi_table(true)) {
			return;
		}
		foreach ($order as $posisi => $kode) {
			$this->db->where('kelompok_kode', $kelompok)->where('kode', (string) $kode)->update('sys_neraca_transaksi', array('posisi' => (int) $posisi + 1));
		}
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_transaksi_edit()
	{
		header('Content-Type: application/json; charset=utf-8');
		$id = (int) $this->input->post('id');
		$nama = trim((string) $this->input->post('nama'));
		if ($id <= 0 || $nama === '') {
			echo json_encode(array('success' => false, 'message' => 'Data transaksi tidak valid.'));
			return;
		}
		if (!$this->_ensure_neraca_transaksi_table(true)) {
			return;
		}
		$transaction = $this->db->where('id', $id)->get('sys_neraca_transaksi')->row();
		if (!$transaction) {
			echo json_encode(array('success' => false, 'message' => 'Transaksi tidak ditemukan.'));
			return;
		}
		$duplicate = $this->db
			->where('kelompok_kode', $transaction->kelompok_kode)
			->where('nama', $nama)
			->where('id !=', $id)
			->count_all_results('sys_neraca_transaksi');
		if ($duplicate > 0) {
			echo json_encode(array('success' => false, 'message' => 'Nama transaksi sudah digunakan dalam kelompok ini.'));
			return;
		}
		if (!$this->db->where('id', $id)->update('sys_neraca_transaksi', array('nama' => $nama))) {
			echo json_encode(array('success' => false, 'message' => 'Nama transaksi gagal disimpan.'));
			return;
		}
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_transaksi_manual_update()
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('dashboard');
		if (!dashboard_user_can_update_laporan_bulanan($this)) {
			$this->output->set_status_header(403);
			echo json_encode(array('success' => false, 'message' => 'Akses ditolak.'));
			return;
		}

		$transaction_id = (int) $this->input->post('transaction_id');
		$record_id = (int) $this->input->post('record_id');
		$nominal = trim((string) $this->input->post('nominal'));
		if ($transaction_id <= 0 || $record_id <= 0) {
			echo json_encode(array('success' => false, 'message' => 'Transaksi atau data periode tidak valid.'));
			return;
		}

		if (!$this->_ensure_neraca_transaksi_table(true)) {
			return;
		}
		$transaction = $this->db->where('id', $transaction_id)->get('sys_neraca_transaksi')->row();
		if (!$transaction) {
			echo json_encode(array('success' => false, 'message' => 'Transaksi tidak ditemukan.'));
			return;
		}
		$record = $this->db->where('id', $record_id)->get('tbl_neraca_data')->row();
		if (!$record) {
			echo json_encode(array('success' => false, 'message' => 'Data neraca periode ini belum tersimpan.'));
			return;
		}

		$normalized_nominal = str_replace('.', '', str_replace(' ', '', $nominal));
		$normalized_nominal = str_replace(',', '.', $normalized_nominal);
		if ($normalized_nominal === '') {
			$normalized_nominal = '0';
		}
		if (!preg_match('/^-?\d+(?:\.\d+)?$/', $normalized_nominal)) {
			echo json_encode(array('success' => false, 'message' => 'Nominal transaksi tidak valid.'));
			return;
		}

		$updated = $this->_save_neraca_transaction_nominal($record_id, $transaction, $normalized_nominal);
		if (!$updated) {
			echo json_encode(array('success' => false, 'message' => 'Nominal transaksi gagal disimpan.'));
			return;
		}

		echo json_encode(array(
			'success' => true,
			'field' => $transaction->kode,
			'nominal' => (float) $normalized_nominal,
			'nominal_formatted' => number_format((float) $normalized_nominal, 2, ',', '.'),
		));
	}

	public function ajax_neraca_nominal_update()
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('dashboard');
		if (!dashboard_user_can_update_laporan_bulanan($this)) {
			$this->output->set_status_header(403);
			echo json_encode(array('success' => false, 'message' => 'Akses ditolak.'));
			return;
		}

		$record_id = (int) $this->input->post('record_id');
		$fields = $this->input->post('fields');
		if ($record_id <= 0 || !is_array($fields)) {
			echo json_encode(array('success' => false, 'message' => 'Data nominal neraca tidak valid.'));
			return;
		}

		$legacy_field_map = array();
		if ($this->db->table_exists('sys_neraca_transaksi')) {
			foreach ($fields as $field => $nominal) {
				$field = (string) $field;
				if ($this->_is_valid_neraca_transaction_field($field)) {
					continue;
				}
				$legacy_transaction = $this->db->where('kode', $field)->get('sys_neraca_transaksi')->row();
				if ($legacy_transaction) {
					$legacy_field_map[$field] = 'neraca_transaksi_' . (int) $legacy_transaction->id;
				}
			}
		}

		if (!$this->_ensure_neraca_transaksi_table(true)) {
			return;
		}
		$record = $this->db->where('id', $record_id)->get('tbl_neraca_data')->row();
		if (!$record) {
			echo json_encode(array('success' => false, 'message' => 'Data neraca periode ini tidak ditemukan.'));
			return;
		}

		$known_transactions = $this->db->select('id, kode')->get('sys_neraca_transaksi')->result();
		$allowed_fields = array();
		$transactions_by_id = array();
		foreach ($known_transactions as $transaction) {
			$allowed_fields[$transaction->kode] = (int) $transaction->id;
			$transactions_by_id[(int) $transaction->id] = $transaction;
		}

		$updates = array();
		$nominal_updates = array();
		foreach ($fields as $field => $nominal) {
			$field = (string) $field;
			if (isset($legacy_field_map[$field])) {
				$field = $legacy_field_map[$field];
			}
			if (!isset($allowed_fields[$field])) {
				echo json_encode(array('success' => false, 'message' => 'Transaksi tidak tersedia: ' . $field));
				return;
			}

			$normalized_nominal = str_replace('.', '', str_replace(' ', '', trim((string) $nominal)));
			$normalized_nominal = str_replace(',', '.', $normalized_nominal);
			if ($normalized_nominal === '') {
				$normalized_nominal = '0';
			}
			if (!preg_match('/^-?\d+(?:\.\d+)?$/', $normalized_nominal)) {
				echo json_encode(array('success' => false, 'message' => 'Nominal transaksi tidak valid: ' . $field));
				return;
			}
			if ($this->db->field_exists($field, 'tbl_neraca_data')) {
				$updates[$field] = $normalized_nominal;
			} else {
				$nominal_updates[$allowed_fields[$field]] = $normalized_nominal;
			}
		}

		if (count($updates) > 0 || count($nominal_updates) > 0) {
			$this->db->trans_begin();
			$updated = count($updates) === 0
				|| $this->db->where('id', $record_id)->update('tbl_neraca_data', $updates);
			foreach ($nominal_updates as $transaction_id => $normalized_nominal) {
				$transaction = isset($transactions_by_id[(int) $transaction_id])
					? $transactions_by_id[(int) $transaction_id]
					: null;
				if (!$transaction || !$this->_save_neraca_transaction_nominal($record_id, $transaction, $normalized_nominal)) {
					$updated = false;
					break;
				}
			}
			if (!$updated || !$this->db->trans_status()) {
				$this->db->trans_rollback();
				echo json_encode(array('success' => false, 'message' => 'Nominal neraca gagal disimpan.'));
				return;
			}
			$this->db->trans_commit();
		}

		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_nominal_update_before_print()
	{
		return $this->ajax_neraca_nominal_update();
	}

	public function ajax_neraca_transaksi_add()
	{
		header('Content-Type: application/json; charset=utf-8');
		$kelompok = strtolower(trim((string) $this->input->post('kelompok')));
		$nama = trim((string) $this->input->post('nama'));
		if ($kelompok === '' || $nama === '') {
			echo json_encode(array('success' => false, 'message' => 'Kelompok dan nama transaksi wajib diisi.'));
			return;
		}
		if (!$this->_ensure_neraca_transaksi_table(true)) {
			return;
		}
		$group = $this->db->where('kode', $kelompok)->get('sys_neraca_kelompok_transaksi')->row();
		if (!$group) {
			echo json_encode(array('success' => false, 'message' => 'Kelompok transaksi tidak ditemukan.'));
			return;
		}
		$duplicate = $this->db
			->where('kelompok_kode', $kelompok)
			->where('nama', $nama)
			->count_all_results('sys_neraca_transaksi');
		if ($duplicate > 0) {
			echo json_encode(array('success' => false, 'message' => 'Nama transaksi sudah digunakan dalam kelompok ini.'));
			return;
		}

		$kode = '';
		for ($attempt = 0; $attempt < 5; $attempt++) {
			$candidate = 'neraca_transaksi_' . str_replace('.', '', uniqid('', true));
			$code_exists = $this->db->where('kode', $candidate)->count_all_results('sys_neraca_transaksi');
			if ($code_exists === 0 && !$this->db->field_exists($candidate, 'tbl_neraca_data')) {
				$kode = $candidate;
				break;
			}
		}
		if ($kode === '') {
			echo json_encode(array('success' => false, 'message' => 'Kode transaksi gagal dibuat.'));
			return;
		}
		$row = $this->db->select_max('posisi')->where('kelompok_kode', $kelompok)->get('sys_neraca_transaksi')->row();
		$this->db->insert('sys_neraca_transaksi', array(
			'sisi' => $group->sisi,
			'kelompok_kode' => $kelompok,
			'kode' => $kode,
			'nama' => $nama,
			'posisi' => (int) (($row ? $row->posisi : 0) + 1),
			'aktif' => 1,
		));
		if (!$this->db->affected_rows()) {
			echo json_encode(array('success' => false, 'message' => 'Transaksi gagal disimpan.'));
			return;
		}
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_transaksi_detail($field = null)
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('neraca_kode_akun');
		$this->load->helper('buku_besar_setting_kode_akun');
		$field = trim((string) $field);
		$tahun = (int) $this->input->get('tahun');
		$bulan = (int) $this->input->get('bulan');
		if ($field === '') {
			echo json_encode(array('success' => false, 'message' => 'Field Neraca tidak valid.'));
			return;
		}
		if ($tahun < 2000) $tahun = (int) date('Y');

		$saldo_map = neraca_get_neraca_saldo_map($this, $tahun, $bulan);
		$this->load->model('Sys_setting_neraca_kode_akun_model');
		$selected = $this->Sys_setting_neraca_kode_akun_model->get_by_field($field);
		$selected_codes = array();
		foreach ($selected as $row) {
			$selected_codes[] = (string) $row->kode_akun;
		}

		$details = array();
		$total = 0.0;
		foreach ($selected_codes as $kode) {
			$akun = $this->db->where('kode_akun', $kode)->get('sys_kode_akun')->row();
			$nominal = neraca_kode_akun_nominal_saldo($this, $kode, $field, $tahun, $bulan, $saldo_map['rows_by_kode']);
			$total += $nominal;
			$details[] = array(
				'kode_akun' => $kode,
				'nama_akun' => $akun ? (string) $akun->nama_akun : '',
				'nominal' => $nominal,
				'nominal_formatted' => number_format($nominal, 2, ',', '.'),
			);
		}

		echo json_encode(array(
			'success' => true,
			'field' => $field,
			'label' => neraca_get_field_label($field),
			'tahun' => (int) $saldo_map['year'],
			'bulan' => (int) $saldo_map['month'],
			'details' => $details,
			'total' => $total,
			'total_formatted' => number_format($total, 2, ',', '.'),
			'source_script' => 'application/helpers/neraca_saldo_list_helper.php',
			'source_tables' => array_map(function ($table) {
				return is_array($table) ? (isset($table['nama_tabel']) ? $table['nama_tabel'] : '') : (string) $table;
			}, bb_ska_tables_for_ui($this)),
		));
	}

	public function ajax_neraca_detail_referensi_tables()
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('buku_besar_setting_kode_akun');
		$all = bb_ska_list_all_db_tables($this);
		$selected = bb_ska_get_selected_table_names($this);
		$selected_flip = array_flip($selected);
		$rows = array();
		foreach ($all as $table) {
			$rows[] = array(
				'nama_tabel' => $table,
				'selected' => isset($selected_flip[$table]) ? 1 : 0,
			);
		}
		echo json_encode(array('success' => true, 'rows' => $rows));
	}

	public function ajax_neraca_detail_referensi_tables_save()
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('buku_besar_setting_kode_akun');
		$tables = $this->input->post('tables');
		if (!is_array($tables)) $tables = array();
		$result = bb_ska_save_selected_tables($this, $tables);
		echo json_encode(array(
			'success' => !empty($result['ok']),
			'tables' => isset($result['tables']) ? $result['tables'] : array(),
			'message' => isset($result['message']) ? $result['message'] : '',
		));
	}

	private function _ensure_neraca_page_reference_table()
	{
		if (!$this->db->table_exists('sys_neraca_transaksi_page_reference')) {
			$db_debug = $this->db->db_debug;
			$this->db->db_debug = false;
			$created = $this->db->query("
				CREATE TABLE sys_neraca_transaksi_page_reference (
					record_id INT UNSIGNED NOT NULL,
					transaction_id INT UNSIGNED NOT NULL,
					page_url VARCHAR(2048) NOT NULL,
					table_title VARCHAR(255) NOT NULL DEFAULT '',
					table_data LONGTEXT NOT NULL,
					selected_column SMALLINT UNSIGNED NOT NULL DEFAULT 0,
					total DECIMAL(20,2) NOT NULL DEFAULT 0,
					is_active TINYINT(1) NOT NULL DEFAULT 0,
					date_update DATETIME NOT NULL,
					PRIMARY KEY (record_id, transaction_id),
					KEY idx_neraca_page_reference_transaction (transaction_id)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8
			");
			$this->db->db_debug = $db_debug;
			if ($created === false && !$this->db->table_exists('sys_neraca_transaksi_page_reference')) {
				return false;
			}
		}
		if (!$this->db->field_exists('is_active', 'sys_neraca_transaksi_page_reference')) {
			$db_debug = $this->db->db_debug;
			$this->db->db_debug = false;
			$added = $this->db->query("ALTER TABLE sys_neraca_transaksi_page_reference ADD is_active TINYINT(1) NOT NULL DEFAULT 0");
			$this->db->db_debug = $db_debug;
			return $added !== false || $this->db->field_exists('is_active', 'sys_neraca_transaksi_page_reference');
		}
		return true;
	}

	private function _neraca_page_reference_context($json_response = true)
	{
		$transaction_id = (int) $this->input->post('transaction_id');
		if ($transaction_id <= 0) {
			$transaction_id = (int) $this->input->get('transaction_id');
		}
		$record_id = (int) $this->input->post('record_id');
		if ($record_id <= 0) {
			$record_id = (int) $this->input->get('record_id');
		}
		if (!$this->_ensure_neraca_transaksi_table($json_response)) {
			return false;
		}
		if (!$this->_ensure_neraca_page_reference_table()) {
			if ($json_response) {
				$this->output->set_status_header(500);
				echo json_encode(array('success' => false, 'message' => 'Tabel referensi halaman transaksi tidak dapat disiapkan.'));
			}
			return false;
		}
		$transaction = $this->db->where('id', $transaction_id)->get('sys_neraca_transaksi')->row();
		$record = $record_id > 0
			? $this->db->where('id', $record_id)->get('tbl_neraca_data')->row()
			: null;
		if (!$transaction || !$record) {
			echo json_encode(array('success' => false, 'message' => 'Transaksi tidak ditemukan atau data neraca periode ini belum tersimpan.'));
			return false;
		}
		if ($this->_neraca_transaksi_manual_table_name($transaction) === false) {
			if ($json_response) {
				$this->output->set_status_header(500);
				echo json_encode(array('success' => false, 'message' => 'Kelompok transaksi tidak memiliki identitas tabel data manual yang valid.'));
			}
			return false;
		}
		$group_key = (string) $transaction->sisi . '|' . (string) $transaction->kelompok_kode;
		return array(
			'transaction' => $transaction,
			'record' => $record,
			'group_id' => (int) $this->neracaManualGroupIdCache[$group_key],
		);
	}

	public function ajax_neraca_page_reference_get()
	{
		header('Content-Type: application/json; charset=utf-8');
		$context = $this->_neraca_page_reference_context();
		if (!$context) return;
		$row = $this->db
			->where('record_id', (int) $context['record']->id)
			->where('transaction_id', (int) $context['transaction']->id)
			->get('sys_neraca_transaksi_page_reference')
			->row();
		$data = $row ? json_decode($row->table_data, true) : null;
		echo json_encode(array(
			'success' => true,
			'reference' => $row ? array(
				'page_url' => $row->page_url,
				'table_title' => $row->table_title,
				'columns' => is_array($data) && isset($data['columns']) ? $data['columns'] : array(),
				'rows' => is_array($data) && isset($data['rows']) ? $data['rows'] : array(),
				'selected_column' => (int) $row->selected_column,
				'total' => (float) $row->total,
				'total_formatted' => number_format((float) $row->total, 2, ',', '.'),
				'is_active' => (int) $row->is_active === 1,
			) : null,
		));
	}

	public function ajax_neraca_page_reference_deactivate()
	{
		header('Content-Type: application/json; charset=utf-8');
		$context = $this->_neraca_page_reference_context();
		if (!$context) return;
		$updated = $this->db
			->where('record_id', (int) $context['record']->id)
			->where('transaction_id', (int) $context['transaction']->id)
			->update('sys_neraca_transaksi_page_reference', array('is_active' => 0));
		if ($updated === false) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Sumber referensi halaman gagal dinonaktifkan.'));
			return;
		}
		echo json_encode(array('success' => true));
	}

	private function _neraca_page_reference_parse_nominal($value)
	{
		$value = trim((string) $value);
		if ($value === '') return null;
		$negative = strpos($value, '(') !== false && strpos($value, ')') !== false;
		$value = preg_replace('/[^0-9,\\.\\-]/', '', $value);
		if ($value === '' || !preg_match('/^-?[0-9.,]+$/', $value)) return null;
		$comma = strrpos($value, ',');
		$dot = strrpos($value, '.');
		if ($comma !== false && $dot !== false) {
			if ($comma > $dot) {
				$value = str_replace('.', '', $value);
				$value = str_replace(',', '.', $value);
			} else {
				$value = str_replace(',', '', $value);
			}
		} elseif ($comma !== false) {
			$decimals = strlen($value) - $comma - 1;
			$value = $decimals > 0 && $decimals <= 2
				? str_replace(',', '.', str_replace('.', '', $value))
				: str_replace(',', '', $value);
		} elseif ($dot !== false) {
			$decimals = strlen($value) - $dot - 1;
			if ($decimals === 0 || $decimals > 2) {
				$value = str_replace('.', '', $value);
			}
		}
		if (!is_numeric($value)) return null;
		$number = (float) $value;
		return $negative ? -abs($number) : $number;
	}

	public function ajax_neraca_page_reference_save()
	{
		header('Content-Type: application/json; charset=utf-8');
		$context = $this->_neraca_page_reference_context();
		if (!$context) return;

		$page_url = trim((string) $this->input->post('page_url'));
		if (strlen($page_url) > 2048 || substr($page_url, 0, 1) !== '/'
			|| substr($page_url, 0, 2) === '//' || strpos($page_url, '\\') !== false
			|| preg_match('/[\\x00-\\x1F\\x7F]/', $page_url)
			|| preg_match('#(?:^|/)\\.\\.(?:/|$)#', parse_url($page_url, PHP_URL_PATH))) {
			echo json_encode(array('success' => false, 'message' => 'Alamat harus berupa halaman satu-origin di dalam aplikasi.'));
			return;
		}
		$columns = json_decode((string) $this->input->post('columns'), true);
		$rows = json_decode((string) $this->input->post('rows'), true);
		$column = (int) $this->input->post('selected_column');
		$title = trim((string) $this->input->post('table_title'));
		if (!is_array($columns) || count($columns) < 1 || count($columns) > 100
			|| !is_array($rows) || count($rows) > 5000
			|| $column < 0 || $column >= count($columns)) {
			echo json_encode(array('success' => false, 'message' => 'Struktur tabel atau kolom nominal tidak valid.'));
			return;
		}

		$clean_columns = array();
		foreach ($columns as $cell) {
			if (!is_scalar($cell) || strlen((string) $cell) > 512) {
				echo json_encode(array('success' => false, 'message' => 'Header tabel tidak valid.'));
				return;
			}
			$clean_columns[] = trim((string) $cell);
		}
		$clean_rows = array();
		$total = 0.0;
		foreach ($rows as $row) {
			if (!is_array($row) || count($row) !== count($clean_columns)) {
				echo json_encode(array('success' => false, 'message' => 'Baris tabel tidak sesuai dengan jumlah kolom.'));
				return;
			}
			$clean_row = array();
			foreach ($row as $cell) {
				if (!is_scalar($cell) || strlen((string) $cell) > 2048) {
					echo json_encode(array('success' => false, 'message' => 'Isi tabel terlalu panjang atau tidak valid.'));
					return;
				}
				$clean_row[] = trim((string) $cell);
			}
			$label = strtolower(implode(' ', array_slice($clean_row, 0, max(1, $column))));
			if (preg_match('/\\b(subtotal|total)\\b/', $label)) {
				$clean_rows[] = $clean_row;
				continue;
			}
			$nominal = $this->_neraca_page_reference_parse_nominal($clean_row[$column]);
			if ($nominal !== null) $total += $nominal;
			$clean_rows[] = $clean_row;
		}
		$encoded_data = json_encode(array('columns' => $clean_columns, 'rows' => $clean_rows));
		if ($encoded_data === false || strlen($encoded_data) > 1048576) {
			echo json_encode(array('success' => false, 'message' => 'Data tabel melebihi batas penyimpanan 1 MB.'));
			return;
		}
		$values = array(
			'record_id' => (int) $context['record']->id,
			'transaction_id' => (int) $context['transaction']->id,
			'page_url' => $page_url,
			'table_title' => substr($title, 0, 255),
			'table_data' => $encoded_data,
			'selected_column' => $column,
			'date_update' => date('Y-m-d H:i:s'),
		);
		$activate = (int) $this->input->post('activate') === 1;
		$manual_table = null;
		if ($activate) {
			$manual_table = $this->_ensure_neraca_transaksi_manual_table($context['transaction'], false);
			if ($manual_table === false || !$this->_ensure_neraca_transaksi_source_table()) {
				$this->output->set_status_header(500);
				echo json_encode(array('success' => false, 'message' => 'Tabel sumber transaksi neraca tidak dapat disiapkan.'));
				return;
			}
		}
		$existing = $this->db
			->where('record_id', (int) $context['record']->id)
			->where('transaction_id', (int) $context['transaction']->id)
			->get('sys_neraca_transaksi_page_reference')
			->row();
		$this->db->trans_begin();
		if ($existing) {
			if ($activate) {
				$values['total'] = number_format($total, 2, '.', '');
				$values['is_active'] = 1;
			}
			$saved = $this->db
				->where('record_id', (int) $context['record']->id)
				->where('transaction_id', (int) $context['transaction']->id)
				->update('sys_neraca_transaksi_page_reference', $values);
		} else {
			$values['total'] = number_format($total, 2, '.', '');
			$values['is_active'] = $activate ? 1 : 0;
			$saved = $this->db->insert('sys_neraca_transaksi_page_reference', $values);
		}
		$manual_deactivated = !$activate || $manual_table === null || $this->db
			->where('record_id', (int) $context['record']->id)
			->where('group_id', (int) $context['group_id'])
			->where('transaction_id', (int) $context['transaction']->id)
			->update($manual_table, array('is_active' => 0));
		$source_saved = !$activate || $this->_save_neraca_transaksi_source(
			(int) $context['record']->id,
			$context['transaction'],
			'halaman_aplikasi'
		);
		if (!$saved || !$manual_deactivated || !$source_saved || !$this->db->trans_status()) {
			$this->db->trans_rollback();
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Data referensi halaman gagal disimpan.'));
			return;
		}
		$this->db->trans_commit();
		echo json_encode(array(
			'success' => true,
			'total' => round($total, 2),
			'total_formatted' => number_format($total, 2, ',', '.'),
		));
	}

	private function _neraca_transaksi_manual_context()
	{
		$transaction_id = (int) $this->input->post('transaction_id');
		$record_id = (int) $this->input->post('record_id');
		if ($transaction_id <= 0 || $record_id <= 0) {
			echo json_encode(array('success' => false, 'message' => 'Transaksi atau data periode tidak valid.'));
			return false;
		}
		if (!$this->_ensure_neraca_transaksi_table(true)) {
			return false;
		}
		$transaction = $this->db->where('id', $transaction_id)->get('sys_neraca_transaksi')->row();
		$record = $this->db->where('id', $record_id)->get('tbl_neraca_data')->row();
		if (!$transaction || !$record) {
			echo json_encode(array('success' => false, 'message' => 'Transaksi tidak ditemukan atau data neraca periode ini belum tersimpan.'));
			return false;
		}
		$manual_table = $this->_ensure_neraca_transaksi_manual_table($transaction, true);
		if ($manual_table === false || $manual_table === null) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Tabel data manual untuk transaksi ini tidak dapat disiapkan.'));
			return false;
		}
		$group_key = (string) $transaction->sisi . '|' . (string) $transaction->kelompok_kode;
		return array(
			'transaction' => $transaction,
			'record' => $record,
			'group_id' => (int) $this->neracaManualGroupIdCache[$group_key],
			'table_name' => $manual_table,
		);
	}

	public function ajax_neraca_transaksi_source_update()
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('dashboard');
		if (!dashboard_user_can_update_laporan_bulanan($this)) {
			$this->output->set_status_header(403);
			echo json_encode(array('success' => false, 'message' => 'Akses ditolak.'));
			return;
		}
		$transaction_id = (int) $this->input->post('transaction_id');
		$record_id = (int) $this->input->post('record_id');
		$source = trim((string) $this->input->post('source'));
		if ($transaction_id <= 0 || $record_id <= 0
			|| !in_array($source, array('kode_akun', 'referensi_tabel', 'halaman_aplikasi', 'data_manual'), true)) {
			echo json_encode(array('success' => false, 'message' => 'Pilihan sumber atau transaksi tidak valid.'));
			return;
		}
		if (!$this->_ensure_neraca_transaksi_table(true) || !$this->_ensure_neraca_page_reference_table()) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Tabel sumber transaksi neraca tidak dapat disiapkan.'));
			return;
		}
		$transaction = $this->db->where('id', $transaction_id)->get('sys_neraca_transaksi')->row();
		$record = $this->db->where('id', $record_id)->get('tbl_neraca_data')->row();
		if (!$transaction || !$record) {
			echo json_encode(array('success' => false, 'message' => 'Transaksi atau data periode tidak ditemukan.'));
			return;
		}
		$table_name = $this->_neraca_transaksi_manual_table_name($transaction);
		if ($table_name === false) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Identitas kelompok transaksi tidak valid.'));
			return;
		}
		$manual_table = $this->_ensure_neraca_transaksi_manual_table(
			$transaction,
			$source === 'data_manual'
		);
		if ($manual_table === false) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Tabel data manual transaksi tidak valid.'));
			return;
		}
		$page_reference = $this->db
			->where('record_id', $record_id)
			->where('transaction_id', $transaction_id)
			->get('sys_neraca_transaksi_page_reference')
			->row();
		if ($source === 'halaman_aplikasi' && !$page_reference) {
			echo json_encode(array('success' => false, 'message' => 'Atur dan proses data halaman aplikasi terlebih dahulu.'));
			return;
		}
		$group_key = (string) $transaction->sisi . '|' . (string) $transaction->kelompok_kode;
		$group_id = (int) $this->neracaManualGroupIdCache[$group_key];
		$nominal = null;
		$total_debet = 0.0;
		$total_kredit = 0.0;
		if ($source === 'halaman_aplikasi') {
			$nominal = (float) $page_reference->total;
		} elseif ($source === 'data_manual') {
			$totals = $this->db
				->select('SUM(debet) AS total_debet, SUM(kredit) AS total_kredit')
				->where('record_id', $record_id)
				->where('group_id', $group_id)
				->where('transaction_id', $transaction_id)
				->get($manual_table)
				->row();
			$total_debet = $totals && $totals->total_debet !== null ? (float) $totals->total_debet : 0.0;
			$total_kredit = $totals && $totals->total_kredit !== null ? (float) $totals->total_kredit : 0.0;
			$nominal = $total_debet - $total_kredit;
		}
		if (!$this->_ensure_neraca_transaksi_source_table()) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Tabel pilihan sumber transaksi neraca tidak dapat disiapkan.'));
			return;
		}

		$this->db->trans_begin();
		$page_updated = $this->db
			->where('record_id', $record_id)
			->where('transaction_id', $transaction_id)
			->update('sys_neraca_transaksi_page_reference', array(
				'is_active' => $source === 'halaman_aplikasi' ? 1 : 0,
			));
		$manual_updated = $manual_table === null || $this->db
			->where('record_id', $record_id)
			->where('group_id', $group_id)
			->where('transaction_id', $transaction_id)
			->update($manual_table, array('is_active' => $source === 'data_manual' ? 1 : 0));
		$source_saved = $page_updated && $manual_updated
			&& $this->_save_neraca_transaksi_source($record_id, $transaction, $source);
		$nominal_saved = $source_saved && ($nominal === null
			|| $this->_save_neraca_transaction_nominal(
				$record_id,
				$transaction,
				number_format($nominal, 2, '.', '')
			));
		if (!$nominal_saved || !$this->db->trans_status()) {
			$this->db->trans_rollback();
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Pilihan sumber transaksi gagal disimpan.'));
			return;
		}
		$this->db->trans_commit();
		$response = array('success' => true, 'source' => $source);
		if ($nominal !== null) {
			$response['nominal'] = $nominal;
			$response['nominal_formatted'] = number_format($nominal, 2, ',', '.');
		}
		if ($source === 'data_manual') {
			$response['table_name'] = $manual_table;
			$response['total_debet_formatted'] = number_format($total_debet, 2, ',', '.');
			$response['total_kredit_formatted'] = number_format($total_kredit, 2, ',', '.');
		}
		echo json_encode($response);
	}

	public function ajax_neraca_transaksi_manual_get()
	{
		header('Content-Type: application/json; charset=utf-8');
		$context = $this->_neraca_transaksi_manual_context();
		if (!$context) return;
		$rows = $this->db
			->where('record_id', (int) $context['record']->id)
			->where('group_id', (int) $context['group_id'])
			->where('transaction_id', (int) $context['transaction']->id)
			->order_by('row_no', 'ASC')
			->get($context['table_name'])
			->result();
		$details = array();
		$is_active = false;
		foreach ($rows as $row) {
			$is_active = $is_active || (int) $row->is_active === 1;
			$details[] = array(
				'tanggal' => (string) $row->tanggal,
				'kode_transaksi' => (string) $row->kode_transaksi,
				'nama_transaksi' => (string) $row->nama_transaksi,
				'debet' => (float) $row->debet,
				'kredit' => (float) $row->kredit,
			);
		}
		echo json_encode(array(
			'success' => true,
			'rows' => $details,
			'is_active' => $is_active,
			'table_name' => $context['table_name'],
		));
	}

	public function ajax_neraca_transaksi_manual_deactivate()
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('dashboard');
		if (!dashboard_user_can_update_laporan_bulanan($this)) {
			$this->output->set_status_header(403);
			echo json_encode(array('success' => false, 'message' => 'Akses ditolak.'));
			return;
		}
		$context = $this->_neraca_transaksi_manual_context();
		if (!$context) return;
		$updated = $this->db
			->where('record_id', (int) $context['record']->id)
			->where('group_id', (int) $context['group_id'])
			->where('transaction_id', (int) $context['transaction']->id)
			->update($context['table_name'], array('is_active' => 0));
		if ($updated === false) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Sumber data manual gagal dinonaktifkan.'));
			return;
		}
		echo json_encode(array('success' => true));
	}

	public function ajax_neraca_transaksi_manual_save()
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('dashboard');
		if (!dashboard_user_can_update_laporan_bulanan($this)) {
			$this->output->set_status_header(403);
			echo json_encode(array('success' => false, 'message' => 'Akses ditolak.'));
			return;
		}
		$context = $this->_neraca_transaksi_manual_context();
		if (!$context) return;

		$input_rows = json_decode((string) $this->input->post('rows'), true);
		if (!is_array($input_rows) || count($input_rows) < 1 || count($input_rows) > 1000) {
			echo json_encode(array('success' => false, 'message' => 'Data manual harus berisi 1 sampai 1.000 baris.'));
			return;
		}
		$rows = array();
		$total_debet = 0.0;
		$total_kredit = 0.0;
		foreach ($input_rows as $row) {
			if (!is_array($row)) {
				echo json_encode(array('success' => false, 'message' => 'Format baris data manual tidak valid.'));
				return;
			}
			foreach (array('tanggal', 'kode_transaksi', 'nama_transaksi', 'debet', 'kredit') as $required_key) {
				if (isset($row[$required_key]) && !is_scalar($row[$required_key])) {
					echo json_encode(array('success' => false, 'message' => 'Format nilai data manual tidak valid.'));
					return;
				}
			}
			$tanggal = isset($row['tanggal']) ? trim((string) $row['tanggal']) : '';
			$kode = isset($row['kode_transaksi']) ? trim((string) $row['kode_transaksi']) : '';
			$nama = isset($row['nama_transaksi']) ? trim((string) $row['nama_transaksi']) : '';
			if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $tanggal)
				|| !checkdate((int) substr($tanggal, 5, 2), (int) substr($tanggal, 8, 2), (int) substr($tanggal, 0, 4))
				|| $nama === '' || strlen($nama) > 255 || strlen($kode) > 100) {
				echo json_encode(array('success' => false, 'message' => 'Tanggal dan nama transaksi wajib valid; kode transaksi maksimal 100 karakter.'));
				return;
			}
			$debet_value = isset($row['debet']) ? trim((string) $row['debet']) : '';
			$kredit_value = isset($row['kredit']) ? trim((string) $row['kredit']) : '';
			$debet = $debet_value === '' ? 0.0 : $this->_neraca_page_reference_parse_nominal($debet_value);
			$kredit = $kredit_value === '' ? 0.0 : $this->_neraca_page_reference_parse_nominal($kredit_value);
			if ($debet === null || $kredit === null || $debet < 0 || $kredit < 0
				|| $debet >= 1000000000000000000 || $kredit >= 1000000000000000000
				|| (($debet > 0) === ($kredit > 0))) {
				echo json_encode(array('success' => false, 'message' => 'Isi debet atau kredit saja pada setiap baris; nilai harus positif dan tidak boleh keduanya terisi.'));
				return;
			}
			$debet = round($debet, 2);
			$kredit = round($kredit, 2);
			$total_debet += $debet;
			$total_kredit += $kredit;
			$rows[] = array(
				'record_id' => (int) $context['record']->id,
				'group_id' => (int) $context['group_id'],
				'transaction_id' => (int) $context['transaction']->id,
				'row_no' => count($rows) + 1,
				'tanggal' => $tanggal,
				'kode_transaksi' => $kode,
				'nama_transaksi' => $nama,
				'debet' => number_format($debet, 2, '.', ''),
				'kredit' => number_format($kredit, 2, '.', ''),
				'is_active' => 1,
			);
		}
		$saldo = round($total_debet - $total_kredit, 2);

		if (!$this->_ensure_neraca_page_reference_table()) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Tabel referensi halaman transaksi tidak dapat disiapkan.'));
			return;
		}
		if (!$this->_ensure_neraca_transaksi_source_table()) {
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Tabel pilihan sumber transaksi neraca tidak dapat disiapkan.'));
			return;
		}
		$this->db->trans_begin();
		$deleted = $this->db
			->where('record_id', (int) $context['record']->id)
			->where('group_id', (int) $context['group_id'])
			->where('transaction_id', (int) $context['transaction']->id)
			->delete($context['table_name']);
		$saved_rows = $deleted && $this->db->insert_batch($context['table_name'], $rows) !== false;
		$deactivated_reference = $saved_rows && $this->db
			->where('record_id', (int) $context['record']->id)
			->where('transaction_id', (int) $context['transaction']->id)
			->update('sys_neraca_transaksi_page_reference', array('is_active' => 0));
		$saved_nominal = $deactivated_reference && $this->_save_neraca_transaction_nominal(
			(int) $context['record']->id,
			$context['transaction'],
			number_format($saldo, 2, '.', '')
		);
		$source_saved = $saved_nominal && $this->_save_neraca_transaksi_source(
			(int) $context['record']->id,
			$context['transaction'],
			'data_manual'
		);
		if (!$source_saved || !$this->db->trans_status()) {
			$this->db->trans_rollback();
			$this->output->set_status_header(500);
			echo json_encode(array('success' => false, 'message' => 'Data manual gagal disimpan.'));
			return;
		}
		$this->db->trans_commit();
		echo json_encode(array(
			'success' => true,
			'field' => $context['transaction']->kode,
			'table_name' => $context['table_name'],
			'total_debet' => $total_debet,
			'total_debet_formatted' => number_format($total_debet, 2, ',', '.'),
			'total_kredit' => $total_kredit,
			'total_kredit_formatted' => number_format($total_kredit, 2, ',', '.'),
			'saldo' => $saldo,
			'saldo_formatted' => number_format($saldo, 2, ',', '.'),
		));
	}

	public function ajax_neraca_transaksi_delete()
	{
		header('Content-Type: application/json; charset=utf-8');
		$id = (int) $this->input->post('id');
		if ($id <= 0) {
			echo json_encode(array('success' => false, 'message' => 'Transaksi tidak valid.'));
			return;
		}
		if (!$this->_ensure_neraca_transaksi_table(true)) {
			return;
		}
		$this->db->where('id', $id)->update('sys_neraca_transaksi', array('aktif' => 0));
		echo json_encode(array('success' => true));
	}

	private function _neraca_kelompok_kode($nama, $sisi)
	{
		$kode = strtolower(trim((string) $nama));
		$kode = str_replace(
			array('ä', 'ö', 'ü', 'ß'),
			array('a', 'o', 'u', 'ss'),
			$kode
		);
		$kode = preg_replace('/[^a-z0-9]+/', '_', $kode);
		$kode = trim($kode, '_');
		return ($kode !== '' ? $kode : $sisi . '_kelompok');
	}

	public function ajax_neraca_setting_kode_akun($field_neraca = null)
	{
		$this->load->helper('neraca_kode_akun');
		header('Content-Type: application/json; charset=utf-8');

		$field_neraca = trim((string) $field_neraca);
		$tahun = (int) $this->input->get('tahun');
		$bulan = (int) $this->input->get('bulan');

		if ($field_neraca === '') {
			echo json_encode(array('ok' => false, 'message' => 'Field neraca tidak valid.'));
			return;
		}
		if ($tahun < 2000) {
			$tahun = (int) date('Y');
		}

		$saldo_map = neraca_get_neraca_saldo_map($this, $tahun, $bulan);
		$rows_by_kode = $saldo_map['rows_by_kode'];
		$tahun = (int) $saldo_map['year'];
		$bulan = (int) $saldo_map['month'];

		$selected_rows = $this->Sys_setting_neraca_kode_akun_model->get_by_field($field_neraca);
		$selected_kodes = array();
		foreach ($selected_rows as $row) {
			$selected_kodes[] = (string) $row->kode_akun;
		}

		$all = $this->db->order_by('kode_akun', 'ASC')->get('sys_kode_akun')->result();
		$available = array();
		$terpilih = array();
		$total_terpilih = 0.0;

		foreach ($all as $akun) {
			$item = array(
				'kode_akun' => $akun->kode_akun,
				'nama_akun' => $akun->nama_akun,
			);
			if (in_array((string) $akun->kode_akun, $selected_kodes, true)) {
				$nominal = neraca_kode_akun_nominal_saldo($this, $akun->kode_akun, $field_neraca, $tahun, $bulan, $rows_by_kode);
				$item['nominal'] = $nominal;
				$item['nominal_formatted'] = number_format($nominal, 2, ',', '.');
				$total_terpilih += $nominal;
				$terpilih[] = $item;
			} else {
				$available[] = $item;
			}
		}

		$bulan_nama = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
		$label_bulan = isset($bulan_nama[$bulan]) ? $bulan_nama[$bulan] : (string) $bulan;

		echo json_encode(array(
			'ok' => true,
			'field_neraca' => $field_neraca,
			'label_neraca' => neraca_get_field_label($field_neraca),
			'tahun' => $tahun,
			'bulan' => $bulan,
			'periode_label' => 'Neraca saldo periode ' . $label_bulan . ' ' . $tahun,
			'available' => $available,
			'terpilih' => $terpilih,
			'total_terpilih' => $total_terpilih,
			'total_terpilih_formatted' => number_format($total_terpilih, 2, ',', '.'),
		));
	}

	public function ajax_neraca_setting_kode_akun_pilih()
	{
		$this->load->helper('neraca_kode_akun');
		header('Content-Type: application/json; charset=utf-8');

		$field_neraca = trim((string) $this->input->post('field_neraca'));
		$kode_akun = trim((string) $this->input->post('kode_akun'));

		if ($field_neraca === '' || $kode_akun === '') {
			echo json_encode(array('ok' => false, 'message' => 'Field neraca dan kode akun wajib diisi.'));
			return;
		}

		$row_akun = $this->db->where('kode_akun', $kode_akun)->get('sys_kode_akun')->row();
		if (!$row_akun) {
			echo json_encode(array('ok' => false, 'message' => 'Kode akun tidak ditemukan di sys_kode_akun.'));
			return;
		}

		if ($this->Sys_setting_neraca_kode_akun_model->exists($field_neraca, $kode_akun)) {
			echo json_encode(array('ok' => false, 'message' => 'Kode akun sudah dipilih untuk pos ini.'));
			return;
		}

		$inserted = $this->Sys_setting_neraca_kode_akun_model->insert(array(
			'field_neraca' => $field_neraca,
			'label_neraca' => neraca_get_field_label($field_neraca),
			'kode_akun' => $kode_akun,
		));

		if (!$inserted) {
			echo json_encode(array('ok' => false, 'message' => 'Gagal menyimpan setting kode akun.'));
			return;
		}

		echo json_encode(array('ok' => true, 'message' => 'Kode akun berhasil dipilih.'));
	}

	public function ajax_neraca_setting_kode_akun_hapus()
	{
		header('Content-Type: application/json; charset=utf-8');

		$field_neraca = trim((string) $this->input->post('field_neraca'));
		$kode_akun = trim((string) $this->input->post('kode_akun'));

		if ($field_neraca === '' || $kode_akun === '') {
			echo json_encode(array('ok' => false, 'message' => 'Field neraca dan kode akun wajib diisi.'));
			return;
		}

		if (!$this->Sys_setting_neraca_kode_akun_model->exists($field_neraca, $kode_akun)) {
			echo json_encode(array('ok' => false, 'message' => 'Kode akun tidak ditemukan pada setting pos ini.'));
			return;
		}

		$deleted = $this->Sys_setting_neraca_kode_akun_model->delete_by_field_and_kode($field_neraca, $kode_akun);
		if (!$deleted) {
			echo json_encode(array('ok' => false, 'message' => 'Gagal menghapus setting kode akun.'));
			return;
		}

		echo json_encode(array('ok' => true, 'message' => 'Kode akun berhasil dihapus.'));
	}

	public function ajax_neraca_calc_nominal($field_neraca = null)
	{
		$this->load->helper('neraca_kode_akun');
		header('Content-Type: application/json; charset=utf-8');

		$field_neraca = trim((string) $field_neraca);
		$tahun = (int) $this->input->get('tahun');
		$bulan = (int) $this->input->get('bulan');

		if ($field_neraca === '') {
			echo json_encode(array('ok' => false, 'message' => 'Field neraca tidak valid.'));
			return;
		}
		if ($tahun < 2000) {
			$tahun = (int) date('Y');
		}

		$system_total = neraca_calc_system_nominal($this, $field_neraca, $tahun, $bulan);

		echo json_encode(array(
			'ok' => true,
			'field_neraca' => $field_neraca,
			'label_neraca' => neraca_get_field_label($field_neraca),
			'system_total' => $system_total,
			'system_total_formatted' => number_format($system_total, 2, ',', '.'),
		));
	}
}

/* End of file Tbl_neraca_data.php */
/* Location: ./application/controllers/Tbl_neraca_data.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2024-09-28 09:33:24 */
/* http://harviacode.com */