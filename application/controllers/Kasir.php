<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kasir extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kasir_model');
        $this->load->helper('login_security');
        is_login();
    }

    private function authorize()
    {
        $user_id = $this->session->userdata('sess_iduser');
        if (!$user_id) {
            redirect('Anekadharmamasuk');
            return false;
        }
        return true;
    }

    private function json_response($data, $status = 200)
    {
        return $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }

    private function schema_ready()
    {
        return $this->db->table_exists('kasir_penjualan')
            && $this->db->table_exists('kasir_penjualan_detail')
            && $this->db->table_exists('kasir_produk_harga');
    }

    public function index()
    {
        if (!$this->authorize()) {
            return;
        }
        if (!$this->schema_ready()) {
            show_error('Tabel kasir belum tersedia. Jalankan database/sql/kasir_pos.sql terlebih dahulu.', 503);
            return;
        }

        $user_level = $this->session->userdata('sess_id_user_level');
        if ($user_level === null || $user_level === '') {
            $user_level = $this->session->userdata('id_user_level');
        }

        $this->load->model('Sys_unit_model');
        $this->load->model('Sys_konsumen_model');
        $units = $this->Sys_unit_model->get_active_ordered_by_name();
        $consumers = $this->Sys_konsumen_model->get_all();
        if ($this->db->table_exists('sys_konsumen')) {
            $this->db->order_by('nama_konsumen', 'ASC');
            $consumers = $this->db->get('sys_konsumen')->result();
        }

        $data = array(
            'lookup_url' => site_url('Kasir/lookup'),
            'inventory_item_url' => site_url('Kasir/lookup_inventory_item'),
            'checkout_url' => site_url('Kasir/checkout'),
            'csrf_name' => $this->security->get_csrf_token_name(),
            'csrf_hash' => $this->security->get_csrf_hash(),
            'cashier_name' => $this->session->userdata('sess_username'),
            'logout_url' => site_url('Anekadharmamasuk/logout'),
            'home_url' => site_url('Dashboard'),
            'show_home_button' => login_cashier_role_allows_module($user_level, 'Dashboard'),
            'units' => $units,
            'consumers' => $consumers,
        );
        $this->load->view('kasir/index', $data);
    }

    public function lookup()
    {
        if (!$this->authorize()) {
            return;
        }

        $code = trim((string) $this->input->get('code', false));
        $product = $this->Kasir_model->find_product($code);
        $matches = $this->Kasir_model->find_inventory_matches($code, false, true);
        if (!$product && count($matches) === 0) {
            $matches = $this->Kasir_model->find_inventory_matches($code, true, true);
        }
        if (!$product) {
            if (count($matches) > 0) {
                return $this->json_response(array(
                    'ok' => false,
                    'message' => 'Barang tidak ditemukan sebagai produk kasir aktif, meskipun ditemukan di persediaan.',
                    'matches' => $matches,
                ), 404);
            }
            return $this->json_response(array('ok' => false, 'message' => 'Barang tidak ditemukan. Periksa kode atau stok.'), 404);
        }
        return $this->json_response(array(
            'ok' => true,
            'product' => $product,
            'matches' => $matches,
        ));
    }

    public function lookup_inventory_item()
    {
        if (!$this->authorize()) {
            return;
        }

        $id = trim((string) $this->input->get('id', true));
        $code = trim((string) $this->input->get('code', false));
        if (!ctype_digit($id) || (int) $id < 1 || $code === '' || strlen($code) > 255) {
            return $this->json_response(array('ok' => false, 'message' => 'Referensi barang tidak valid.'), 400);
        }

        $product = $this->Kasir_model->find_product_by_inventory_id((int) $id, $code);
        if (!$product) {
            return $this->json_response(array('ok' => false, 'message' => 'Barang persediaan tidak ditemukan untuk kode tersebut.'), 404);
        }
        return $this->json_response(array('ok' => true, 'product' => $product));
    }

    public function checkout()
    {
        if (!$this->authorize()) {
            return;
        }
        if (!$this->schema_ready()) {
            return $this->json_response(array('ok' => false, 'message' => 'Tabel kasir belum tersedia. Jalankan database/sql/kasir_pos.sql terlebih dahulu.'), 503);
        }
        if (strtolower($this->input->method()) !== 'post') {
            return $this->json_response(array('ok' => false, 'message' => 'Metode permintaan tidak diizinkan.'), 405);
        }

        $items_json = (string) $this->input->post('items', false);
        $items = json_decode($items_json, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->json_response(array('ok' => false, 'message' => 'Format keranjang tidak valid.'), 400);
        }

        $uuid_unit = trim((string) $this->input->post('uuid_unit', true));
        $uuid_konsumen = trim((string) $this->input->post('uuid_konsumen', true));
        $unit_name = '';
        $consumer_name = '';
        if ($uuid_unit !== '') {
            $unit = $this->db->get_where('sys_unit', array('uuid_unit' => $uuid_unit))->row();
            if ($unit) $unit_name = (string) $unit->nama_unit;
        }
        if ($uuid_konsumen !== '') {
            $consumer = $this->db->get_where('sys_konsumen', array('uuid_konsumen' => $uuid_konsumen))->row();
            if ($consumer) $consumer_name = (string) $consumer->nama_konsumen;
            if (!$consumer) {
                $unit = $this->db->get_where('sys_unit', array('uuid_unit' => $uuid_konsumen))->row();
                if ($unit) $consumer_name = (string) $unit->nama_unit;
            }
        }

        $delivery = array(
            'spop' => trim((string) $this->input->post('spop', true)),
            'nmrpesan' => trim((string) $this->input->post('nmrpesan', true)),
            'uuid_unit' => $uuid_unit,
            'unit_nama' => $unit_name,
            'uuid_konsumen' => $uuid_konsumen,
            'konsumen_nama' => $consumer_name,
            'tgl_kirim' => trim((string) $this->input->post('tgl_kirim', true)),
        );

        $result = $this->Kasir_model->checkout(
            $items,
            $this->input->post('paid', true),
            $this->session->userdata('sess_iduser'),
            $this->session->userdata('sess_username'),
            $delivery
        );
        if (!$result['ok']) {
            return $this->json_response($result, 422);
        }
        $result['receipt_url'] = site_url('Kasir/struk/' . rawurlencode($result['invoice']));
        return $this->json_response($result);
    }

    public function struk($invoice = '')
    {
        if (!$this->authorize()) {
            return;
        }
        if (!$this->schema_ready()) {
            show_error('Tabel kasir belum tersedia. Jalankan database/sql/kasir_pos.sql terlebih dahulu.', 503);
            return;
        }

        $receipt = $this->Kasir_model->get_sale((string) $invoice);
        if (!$receipt) {
            show_404();
            return;
        }

        $qr_value = trim((string) $receipt['sale']->spop);
        $qr_label = 'Nomor SPOP';
        if ($qr_value === '') {
            $qr_value = !empty($receipt['sale']->tgl_kirim)
                ? (string) $receipt['sale']->tgl_kirim
                : substr((string) $receipt['sale']->created_at, 0, 10);
            $qr_label = 'Tanggal input';
        }
        $qr_barcode = new TCPDF2DBarcode($qr_value, 'QRCODE,M');

        $this->load->view('kasir/struk', array_merge($receipt, array(
            'back_url' => site_url('Kasir'),
            'qr_value' => $qr_value,
            'qr_label' => $qr_label,
            'qr_svg' => base64_encode($qr_barcode->getBarcodeSVGcode(3, 3, 'black')),
        )));
    }
}
