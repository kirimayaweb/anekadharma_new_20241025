<?php
function cmb_dinamis($name, $table, $field, $pk, $selected = null, $order = null)
{
    $ci = get_instance();
    $cmb = "<select name='$name' class='form-control'>";
    if ($order) {
        $ci->db->order_by($field, $order);
    }
    $data = $ci->db->get($table)->result();
    foreach ($data as $d) {
        $cmb .= "<option value='" . $d->$pk . "'";
        $cmb .= $selected == $d->$pk ? " selected='selected'" : '';
        $cmb .= ">" .  strtoupper($d->$field) . "</option>";
    }
    $cmb .= "</select>";
    return $cmb;
}

function select2_dinamis($name, $table, $field, $placeholder)
{
    $ci = get_instance();
    $select2 = '<select name="' . $name . '" class="form-control select2 select2-hidden-accessible" multiple="" 
               data-placeholder="' . $placeholder . '" style="width: 100%;" tabindex="-1" aria-hidden="true">';
    $data = $ci->db->get($table)->result();
    foreach ($data as $row) {
        $select2 .= ' <option>' . $row->$field . '</option>';
    }
    $select2 .= '</select>';
    return $select2;
}

function datalist_dinamis($name, $table, $field, $value = null)
{
    $ci = get_instance();
    $string = '<input value="' . $value . '" name="' . $name . '" list="' . $name . '" class="form-control">
    <datalist id="' . $name . '">';
    $data = $ci->db->get($table)->result();
    foreach ($data as $row) {
        $string .= '<option value="' . $row->$field . '">';
    }
    $string .= '</datalist>';
    return $string;
}

function rename_string_is_aktif($string)
{
    return $string == 'y' ? 'Aktif' : 'Tidak Aktif';
}


function is_logged_in()
{
    $ci = get_instance();
    $user_id = $ci->session->userdata('sess_iduser');

    if ($user_id === null || $user_id === '') {
        $user_id = $ci->session->userdata('id_users');
    }

    return !($user_id === null || $user_id === '' || $user_id === false);
}

function racode_log_denied_access($reason)
{
    $ci = get_instance();
    $ci->load->helper('login_security');
    login_access_log('page_access', '', '', 'access_denied', $reason);
}

function is_login()
{
    $ci = get_instance();

    if ($ci->session->userdata('app_session_identity') !== 'anekadharma') {
        racode_log_denied_access('Sesi aplikasi tidak valid');
        $ci->session->sess_destroy();
        redirect('Anekadharmamasuk');
        exit;
    }

    if (!is_logged_in()) {
        racode_log_denied_access('Pengguna belum login');
        $ci->session->set_flashdata('status_login', 'Silahkan login untuk masuk ke aplikasi.');
        redirect('Anekadharmamasuk');
        exit;
    }

    if (function_exists('login_mfa_has_pending') === false) {
        $ci->load->helper('login_security');
    }

    if (function_exists('login_mfa_has_pending') && login_mfa_has_pending()) {
        racode_log_denied_access('Menunggu verifikasi MFA');
        redirect('Anekadharmamasuk/verifymfa');
        exit;
    }

    $id_user_level = $ci->session->userdata('sess_id_user_level');
    if ($id_user_level === null || $id_user_level === '') {
        $id_user_level = $ci->session->userdata('id_user_level');
    }

    if ($id_user_level === null || $id_user_level === '' || $id_user_level === false) {
        racode_log_denied_access('Level akun tidak tersedia');
        $ci->session->sess_destroy();
        redirect('Anekadharmamasuk');
        exit;
    }

    $modul = strtolower((string) $ci->router->fetch_class());
    if (!login_cashier_role_allows_module($id_user_level, $modul)) {
        racode_log_denied_access('Akses modul ditolak untuk level akun');
        $ci->session->set_flashdata(
            'status_login',
            'Level kasir_only hanya dapat mengakses halaman Kasir.'
        );
        redirect('Kasir');
        exit;
    }

    $cashier_role_access = login_is_restricted_cashier_level($id_user_level)
        && $modul === 'kasir';
    $always_allowed_moduls = array(
        'dashboard',
        'kasir',
        'anekadharmamasuk',
        'logout',
        'menu',
        'backupdatabasepertabel',
        'persediaan',
        'tbl_penjualan_accounting',
        'lap_jurnal_kas',
        'bukubank',
    );
    if (!$cashier_role_access
        && !in_array($modul, $always_allowed_moduls, true)
        && function_exists('login_admin_bypass_level_ids')
        && !in_array((int) $id_user_level, login_admin_bypass_level_ids(), true)) {
        $menu_rows = $ci->db->query(
            "SELECT id FROM menu
             WHERE is_active='1'
               AND LOWER(link) LIKE ?
             ORDER BY id ASC",
            array('/' . $ci->db->escape_like_str($modul) . '%')
        )->result();
        if ($menu_rows || $modul === 'kasir') {
            $id_user = (int) ($ci->session->userdata('sess_iduser')
                ?: $ci->session->userdata('id_users'));
            $has_grant = false;
            foreach ($menu_rows as $menu_row) {
                $grant = $ci->db->group_start()
                    ->where('id_user', $id_user)
                    ->or_group_start()
                        ->where('id_user', 0)
                        ->where('id_user_level', (int) $id_user_level)
                    ->group_end()
                    ->group_end()
                    ->where('id_menu', (int) $menu_row->id)
                    ->get('tbl_hak_akses', 1)
                    ->row();
                if ($grant) {
                    $has_grant = true;
                    break;
                }
            }
            if (!$has_grant) {
                racode_log_denied_access('Akun tidak memiliki hak akses ke halaman');
                $ci->session->set_flashdata(
                    'status_login',
                    'Halaman tidak tersedia untuk akun Anda.'
                );
                redirect('Dashboard');
                exit;
            }
        }
    }

    return;
}

function alert($class, $title, $description)
{
    return '<div class="alert ' . $class . ' alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-ban"></i> ' . $title . '</h4>
                ' . $description . '
              </div>';
}

// untuk chek akses level pada modul peberian akses
function checked_akses($id_user_level, $id_menu)
{
    $ci = get_instance();
    $ci->db->where('id_user_level', $id_user_level);
    $ci->db->where('id_menu', $id_menu);
    $data = $ci->db->get('tbl_hak_akses');
    if ($data->num_rows() > 0) {
        return "checked='checked'";
    }
}


function autocomplate_json($table, $field)
{
    $ci = get_instance();
    $ci->db->like($field, $_GET['term']);
    $ci->db->select($field);
    $collections = $ci->db->get($table)->result();
    foreach ($collections as $collection) {
        $return_arr[] = $collection->$field;
    }
    echo json_encode($return_arr);
}
