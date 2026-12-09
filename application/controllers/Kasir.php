<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kasir extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kasir_model');
    }

    private function authorize()
    {
        $user_id = $this->session->userdata('sess_iduser');
        $user_level = (int) $this->session->userdata('sess_id_user_level');
        if (!$user_id) {
            redirect('Anekadharmamasuk');
            return false;
        }
        if (!in_array($user_level, array(1, 2, 7, 99), true)) {
            show_error('Anda tidak memiliki akses ke fitur kasir.', 403);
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

        $data = array(
            'lookup_url' => site_url('Kasir/lookup'),
            'checkout_url' => site_url('Kasir/checkout'),
            'csrf_name' => $this->security->get_csrf_token_name(),
            'csrf_hash' => $this->security->get_csrf_hash(),
            'cashier_name' => $this->session->userdata('sess_username'),
            'logout_url' => site_url('Anekadharmamasuk/logout'),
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
        if (!$product) {
            return $this->json_response(array('ok' => false, 'message' => 'Barang tidak ditemukan. Periksa kode atau stok.'), 404);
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

        $result = $this->Kasir_model->checkout(
            $items,
            $this->input->post('paid', true),
            $this->session->userdata('sess_iduser'),
            $this->session->userdata('sess_username')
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
        $this->load->view('kasir/struk', array_merge($receipt, array(
            'back_url' => site_url('Kasir'),
        )));
    }
}
