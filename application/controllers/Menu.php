<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Menu extends CI_Controller
{


    function __construct()
    {
        parent::__construct();
        is_login();
        $this->load->model('Menu_model');
        $this->load->library('form_validation');
        $this->load->helper(array('menu_tab_access', 'login_security'));
    }

    public function index()
    {
        $menu = $this->Menu_model->get_all();
        $levels = $this->db->order_by('nama_level', 'ASC')->get('tbl_user_level')->result();
        $selected_level = $levels ? (int) $levels[0]->id_user_level : 0;
        $access_available = menu_tab_access_ensure_table($this);
        $tab_access = $access_available && $selected_level > 0
            ? menu_tab_access_get_statuses($this, $selected_level)
            : false;

        $data = array(
            'menu_data' => $menu,
            'menu_tab_levels' => $levels,
            'menu_tab_selected_level' => $selected_level,
            'menu_tab_definitions' => menu_tab_access_definitions(),
            'menu_tab_access_statuses' => $tab_access,
            'menu_tab_access_available' => $access_available,
            'menu_tab_access_admin' => login_is_admin_level($this->session->userdata('sess_id_user_level') ?: $this->session->userdata('id_user_level')),
            'menu_tab_access_csrf' => login_csrf_get_hash(),
            'menu_tab_access_status_url' => site_url('Menu/tab_access_status'),
            'menu_tab_access_toggle_url' => site_url('Menu/tab_access_toggle'),
        );

        // $this->template->load('template','menu_list', $data);
        $this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/Menu/adminlte310_menu_list', $data);
    }

    public function tab_access_status()
    {
        if (!$this->menu_tab_access_require_admin()) {
            return;
        }

        $level_id = (int) $this->input->post('id_user_level');
        if (!$this->db->get_where('tbl_user_level', array('id_user_level' => $level_id))->row()) {
            $this->menu_tab_access_json_error('Level pengguna tidak ditemukan.', 400);
            return;
        }

        $statuses = menu_tab_access_get_statuses($this, $level_id);
        if ($statuses === false) {
            $this->menu_tab_access_json_error('Status akses tab tidak dapat dimuat dari database.', 500);
            return;
        }

        $this->output->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(array('ok' => true, 'statuses' => $statuses)));
    }

    public function tab_access_toggle()
    {
        if (!$this->menu_tab_access_require_admin()) {
            return;
        }

        $level_id = (int) $this->input->post('id_user_level');
        $tab_key = trim((string) $this->input->post('tab_key', TRUE));
        $enabled_value = (string) $this->input->post('is_enabled', TRUE);

        if (!$this->db->get_where('tbl_user_level', array('id_user_level' => $level_id))->row()) {
            $this->menu_tab_access_json_error('Level pengguna tidak ditemukan.', 400);
            return;
        }
        if (!array_key_exists($tab_key, menu_tab_access_definitions())) {
            $this->menu_tab_access_json_error('Tab yang dipilih tidak valid.', 400);
            return;
        }
        if ($enabled_value !== '0' && $enabled_value !== '1') {
            $this->menu_tab_access_json_error('Status tab tidak valid.', 400);
            return;
        }
        $enabled = ($enabled_value === '1');
        if (!menu_tab_access_set_enabled($this, $level_id, $tab_key, $enabled)) {
            $this->menu_tab_access_json_error('Perubahan hak akses gagal disimpan ke database.', 500);
            return;
        }

        $this->output->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(array('ok' => true, 'is_enabled' => $enabled)));
    }

    private function menu_tab_access_require_admin()
    {
        $level = $this->session->userdata('sess_id_user_level');
        if (!$level) {
            $level = $this->session->userdata('id_user_level');
        }
        if (!login_is_admin_level($level)) {
            $this->menu_tab_access_json_error('Hanya admin yang dapat mengatur hak akses tab.', 403);
            return false;
        }
        if (!login_csrf_verify()) {
            $this->menu_tab_access_json_error('Token keamanan tidak valid. Muat ulang halaman lalu coba kembali.', 403);
            return false;
        }

        return true;
    }

    private function menu_tab_access_json_error($message, $status)
    {
        $this->output->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(array('ok' => false, 'message' => $message)));
    }

    public function read($id)
    {
        $row = $this->Menu_model->get_by_id($id);
        if ($row) {
            $data = array(
                'id' => $row->id,
                'name' => $row->name,
                'link' => $row->link,
                'icon' => $row->icon,
                'is_active' => $row->is_active,
                'is_parent' => $row->is_parent,
            );
            $this->template->load('template', 'menu_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('menu'));
        }
    }

    public function create()
    {



        
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('menu/create_action'),
            'id' => set_value('id'),
            'name' => set_value('name'),
            'link' => set_value('link'),
            'icon' => set_value('icon'),
            'is_active' => set_value('is_active'),
            'is_parent' => set_value('is_parent'),
        );

        // $this->template->load('template','menu_form', $data);
        $this->template->load('anekadharma/adminlte310_anekadharma_topnav_aside', 'anekadharma/Menu/adminlte310_menu_form', $data);
    }

    public function create_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
                'name' => $this->input->post('name', TRUE),
                'link' => $this->input->post('link', TRUE),
                'icon' => $this->input->post('icon', TRUE),
                'is_active' => $this->input->post('is_active', TRUE),
                'is_parent' => $this->input->post('is_parent', TRUE),
            );

            $this->Menu_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success');
            redirect(site_url('menu'));
        }
    }

    public function update($id)
    {
        $row = $this->Menu_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('menu/update_action'),
                'id' => set_value('id', $row->id),
                'name' => set_value('name', $row->name),
                'link' => set_value('link', $row->link),
                'icon' => set_value('icon', $row->icon),
                'is_active' => set_value('is_active', $row->is_active),
                'is_parent' => set_value('is_parent', $row->is_parent),
            );
            $this->template->load('template', 'menu_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('menu'));
        }
    }

    public function update_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id', TRUE));
        } else {
            $data = array(
                'name' => $this->input->post('name', TRUE),
                'link' => $this->input->post('link', TRUE),
                'icon' => $this->input->post('icon', TRUE),
                'is_active' => $this->input->post('is_active', TRUE),
                'is_parent' => $this->input->post('is_parent', TRUE),
            );

            $this->Menu_model->update($this->input->post('id', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('menu'));
        }
    }

    public function delete($id)
    {
        $row = $this->Menu_model->get_by_id($id);

        if ($row) {
            $this->Menu_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('menu'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('menu'));
        }
    }

    public function _rules()
    {
        $this->form_validation->set_rules('name', 'name', 'trim|required');
        $this->form_validation->set_rules('link', 'link', 'trim|required');
        $this->form_validation->set_rules('icon', 'icon', 'trim|required');
        $this->form_validation->set_rules('is_active', 'is active', 'trim|required');
        $this->form_validation->set_rules('is_parent', 'is parent', 'trim|required');

        $this->form_validation->set_rules('id', 'id', 'trim');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    public function excel()
    {
        $this->load->helper('exportexcel');
        $namaFile = "menu.xls";
        $judul = "menu";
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
        xlsWriteLabel($tablehead, $kolomhead++, "Name");
        xlsWriteLabel($tablehead, $kolomhead++, "Link");
        xlsWriteLabel($tablehead, $kolomhead++, "Icon");
        xlsWriteLabel($tablehead, $kolomhead++, "Is Active");
        xlsWriteLabel($tablehead, $kolomhead++, "Is Parent");

        foreach ($this->Menu_model->get_all() as $data) {
            $kolombody = 0;

            //ubah xlsWriteLabel menjadi xlsWriteNumber untuk kolom numeric
            xlsWriteNumber($tablebody, $kolombody++, $nourut);
            xlsWriteLabel($tablebody, $kolombody++, $data->name);
            xlsWriteLabel($tablebody, $kolombody++, $data->link);
            xlsWriteLabel($tablebody, $kolombody++, $data->icon);
            xlsWriteNumber($tablebody, $kolombody++, $data->is_active);
            xlsWriteNumber($tablebody, $kolombody++, $data->is_parent);

            $tablebody++;
            $nourut++;
        }

        xlsEOF();
        exit();
    }

    public function word()
    {
        header("Content-type: application/vnd.ms-word");
        header("Content-Disposition: attachment;Filename=menu.doc");

        $data = array(
            'menu_data' => $this->Menu_model->get_all(),
            'start' => 0
        );

        $this->load->view('menu_doc', $data);
    }

    function pdf()
    {
        $data = array(
            'menu_data' => $this->Menu_model->get_all(),
            'start' => 0
        );

        ini_set('memory_limit', '32M');
        $html = $this->load->view('menu_pdf', $data, true);
        $this->load->library('pdf');
        $pdf = $this->pdf->load();
        $pdf->WriteHTML($html);
        $pdf->Output('menu.pdf', 'D');
    }
}

/* End of file Menu.php */
/* Location: ./application/controllers/Menu.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2016-01-01 09:22:19 */
/* http://harviacode.com */