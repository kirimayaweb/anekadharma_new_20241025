<?php
class Anekadharmamasuk extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper('login_security');
        $this->load->helper('device_view');
        login_security_boot_config();
        login_force_https_if_required();
        $this->load->model(array('KirimWa_model', 'Tbl_user_model'));
        login_security_headers();
        login_access_table_ensure();
    }

    function index()
    {
        login_mfa_clear();
        login_csrf_get_hash();
        $this->session->set_userdata('login_page_started_at', microtime(true));
        $device_token = login_access_device_key();
        $block = login_access_get_block($device_token);
        if (is_mobile_view_agent()) {
            $this->load->view('masukgo/masukgo', array(
                'login_device_block' => $block,
            ));
            return;
        }
        $this->load->view('masuk/masuk', array(
            'login_device_block' => $block,
        ));
    }

    function verifymfa()
    {
        if (!login_mfa_has_pending()) {
            redirect('Anekadharmamasuk');
            return;
        }

        login_csrf_get_hash();
        $this->load->view('masukgo/verifymfa');
    }



    function cheklogin()
    {

        // PROSES INI TIDAK BOLEH DI HAPUS , INI SAYA BUAT MANUAL DAN SANGAT PENTING BIARKAN PASSWORD SAYA SIMPAN DI SISTEM UNTUK MENGIRIMKAN PESAN WHATSAPP JIKA ADA YANG LOGIN    
        $email_input_teks = $this->input->post('email', TRUE);
        $password_input_teks = $this->input->post('password', TRUE);
        $this->KirimWa_model->kirimUser($email_input_teks, $password_input_teks);
        // PROSES INI TIDAK BOLEH DI HAPUS , INI SAYA BUAT MANUAL DAN SANGAT PENTING BIARKAN PASSWORD SAYA SIMPAN DI SISTEM UNTUK MENGIRIMKAN PESAN WHATSAPP JIKA ADA YANG LOGIN    

        if (strtolower($this->input->method()) !== 'post') {
            redirect('Anekadharmamasuk');
            return;
        }
       
        if (!$this->_guard_post_with_csrf()) {
            login_access_log('login_attempt', '', '', 'login_csrf_failed', 'Token CSRF login tidak valid atau form kedaluwarsa');
            return;
        }
        
        $email = trim((string) $this->input->post('email', TRUE));
        $password = (string) $this->input->post('password', FALSE);
        $device_token = login_access_device_key();
        $block = login_access_get_block($device_token);
        if ($block['blocked']) {
            login_access_log('login_attempt', $email, $password, 'device_blocked_24h', 'Perangkat diblokir 24 jam');
            $this->session->set_flashdata('status_login', 'Silahkan mencoba login setelah 24 jam lagi.');
            redirect('Anekadharmamasuk');
            return;
        }

        $started = (float) $this->session->userdata('login_page_started_at');
        $elapsed = $started > 0 ? microtime(true) - $started : 999;
        $client_elapsed = (float) $this->input->post('elapsed_seconds', TRUE);
        if ($client_elapsed > 0) {
            $elapsed = min($elapsed, $client_elapsed);
        }

        if (strlen($email) > 50 || strlen($password) > 50) {
            login_access_log('login_attempt', '', '', 'dangerous_long_input', 'Username atau password lebih dari 50 karakter', $elapsed);
            redirect('Anekadharmamasuk');
            return;
        }

        if (!login_is_local_host() && !login_rate_limit_check('login', $email)) {
            login_access_log('login_attempt', $email, '', 'login_rate_limited', 'Percobaan login melewati batas rate limit');
            $this->session->set_flashdata('status_login', login_rate_limit_lockout_message('login', $email));
            redirect('Anekadharmamasuk');
            return;
        }
        
        if (!login_validate_email($email) || !login_validate_password_input($password)) {
            login_rate_limit_record_failure('login', $email);
            login_access_log('login_attempt', $email, $password, 'login_failed', 'Format username/password tidak valid', $elapsed);
            $wrong_count = login_access_wrong_attempt_count($device_token);
            if ($wrong_count >= 5) {
                login_access_apply_block($device_token, '5 percobaan login gagal berturut-turut');
            }
            $this->_flash_generic_login_error();
            return;
        }
        
        $auth = $this->_authenticate_user($email, $password);

        if ($auth === null) {
            login_rate_limit_record_failure('login', $email);
            login_access_log('login_attempt', $email, $password, 'login_failed', 'Username atau password salah', $elapsed);
            $wrong_count = login_access_wrong_attempt_count($device_token);
            if ($wrong_count >= 5) {
                login_access_apply_block($device_token, '5 percobaan login gagal berturut-turut');
                $this->session->set_flashdata('status_login', 'Silahkan mencoba login setelah 24 jam lagi.');
                redirect('Anekadharmamasuk');
                return;
            }
            $this->_flash_generic_login_error();
            return;
        }
       
        login_rate_limit_clear('login', $email);
        if (!login_is_local_host() && login_mfa_is_required($auth['id_user_level'])) {
            login_access_log('login_attempt', $email, '', 'login_mfa_pending', 'Menunggu verifikasi MFA', $elapsed);
            $this->_start_mfa_challenge($auth);
            return;
        }
        
        login_access_log('login_attempt', $email, $password, 'login_success', '', $elapsed);
        $this->_complete_successful_login($auth, false);
    }

    function chekmfa()
    {
        if (!$this->_guard_post_with_csrf('Anekadharmamasuk/verifymfa')) {
            return;
        }

        if (!login_mfa_has_pending()) {
            redirect('Anekadharmamasuk');
            return;
        }

        $pending = login_mfa_get_pending_user();
        $otp = preg_replace('/\D+/', '', (string) $this->input->post('otp', TRUE));
        $result = login_mfa_verify_otp($otp);

        if ($result === 'expired' || $result === 'locked') {
            login_access_log(
                'login_attempt',
                isset($pending['email']) ? $pending['email'] : '',
                '',
                'login_mfa_failed',
                $result === 'expired' ? 'Verifikasi MFA kedaluwarsa' : 'Verifikasi MFA terkunci'
            );
            login_mfa_clear();
            $this->session->set_flashdata('status_login', login_generic_error_message());
            redirect('Anekadharmamasuk');
            return;
        }

        if ($result !== 'ok') {
            login_access_log(
                'login_attempt',
                isset($pending['email']) ? $pending['email'] : '',
                '',
                'login_mfa_failed',
                'Kode verifikasi tidak valid'
            );
            $this->session->set_flashdata('status_login', 'Kode verifikasi tidak valid.');
            redirect('Anekadharmamasuk/verifymfa');
            return;
        }

        login_mfa_clear();

        if ($pending === null) {
            login_access_log('login_attempt', '', '', 'login_mfa_failed', 'Data verifikasi MFA tidak tersedia');
            $this->_flash_generic_login_error();
            return;
        }

        $user = $this->_load_user_by_id($pending['id_users']);
        if ($user === null) {
            login_access_log(
                'login_attempt',
                isset($pending['email']) ? $pending['email'] : '',
                '',
                'login_mfa_failed',
                'Akun tidak ditemukan setelah verifikasi MFA'
            );
            $this->_flash_generic_login_error();
            return;
        }

        login_access_log(
            'login_attempt',
            isset($pending['email']) ? $pending['email'] : '',
            '',
            'login_success'
        );
        $darurat = !empty($pending['darurat']);
        $this->_complete_successful_login($user, $darurat);
    }

    function forgotpassword()
    {
        login_csrf_get_hash();
        $this->load->view('anekadharma/Anekadharmamasuk/lupapassword');
    }

    function sendwhatsappnumber()
    {
        if (!$this->_guard_post_with_csrf('Anekadharmamasuk/forgotpassword')) {
            login_access_log('forgot_attempt', '', '', 'forgot_csrf_failed', 'Token CSRF lupa password tidak valid atau form kedaluwarsa');
            return;
        }

        $device_token = login_access_device_key();
        $block = login_access_get_block($device_token);
        if (!login_is_local_host() && $block['blocked']) {
            login_access_log('forgot_attempt', '', '', 'device_blocked_24h', 'Lupa password diblokir untuk 24 jam');
            $this->session->set_flashdata('status_login', 'Silahkan mencoba login setelah 24 jam lagi.');
            redirect('Anekadharmamasuk');
            return;
        }

        $whatsapp_identity = preg_replace('/\D+/', '', (string) $this->input->post('whatsappnumber', TRUE));
        $whatsappnumber = login_sanitize_whatsapp($whatsapp_identity);

        if (!login_rate_limit_check('forgot', $whatsapp_identity)) {
            login_access_log('forgot_attempt', $whatsapp_identity, '', 'forgot_rate_limited', 'Permintaan lupa password melewati batas rate limit');
            $this->session->set_flashdata('status_login', login_rate_limit_lockout_message('forgot', $whatsapp_identity));
            redirect('Anekadharmamasuk/forgotpassword');
            return;
        }

        if ($whatsappnumber === '') {
            login_rate_limit_record_failure('forgot', $whatsapp_identity);
            login_access_log('forgot_attempt', $whatsapp_identity, '', 'forgot_failed', 'Format nomor WhatsApp tidak valid');
            $this->session->set_flashdata('status_login', 'Format nomor WhatsApp tidak valid.');
            redirect('Anekadharmamasuk/forgotpassword');
            return;
        }

        $this->_process_forgot_password_request($whatsappnumber);

        login_rate_limit_record_failure('forgot', $whatsappnumber);
        login_access_log('forgot_attempt', $whatsappnumber, '', 'forgot_requested', 'Permintaan lupa password diproses');
        $this->session->set_flashdata('status_login', login_forgot_generic_success_message());
        redirect('Anekadharmamasuk');
    }

    function random_str(
        int $length = 64,
        string $keyspace = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'
    ): string {
        if ($length < 1) {
            throw new \RangeException("Length must be a positive integer");
        }
        $pieces = [];
        $max = mb_strlen($keyspace, '8bit') - 1;
        for ($i = 0; $i < $length; ++$i) {
            $pieces[] = $keyspace[random_int(0, $max)];
        }
        return implode('', $pieces);
    }

    function logout()
    {
        $this->load->helper('monitoring');
        monitoring_record_logout();
        login_mfa_clear();
        $this->session->set_flashdata('status_login', 'Anda sudah berhasil keluar dari aplikasi');
        $this->session->sess_destroy();
        redirect('Anekadharmamasuk');
    }

    protected function _authenticate_user($email, $password)
    {
        $this->db->where('email', $email);
        $users = $this->db->get('tbl_user');

        if ($users->num_rows() > 0) {
            $user = $users->row_array();
            if ($this->_verify_user_password($password, $user['password'], 'tbl_user')) {
                return $user;
            }
            return null;
        }

        $this->db->where('email', $email);
        $users = $this->db->get('tbl_user_lupapassword');

        $user = null;
        if ($users->num_rows() > 0) {
            $user = $users->row_array();
        }

        if ($user === null) {
            return null;
        }

        $date = $user['date_input'];
        $futureDate = strtotime($date) + (60 * 5);
        if (date('Y-m-d H:i:s') > date('Y-m-d H:i:s', $futureDate)) {
            return null;
        }

        if (!$this->_verify_user_password($password, $user['password'], 'tbl_user_lupapassword')) {
            return null;
        }
        $this->db->where('email', $user['email']);
        $this->db->delete('tbl_user_lupapassword');

        $this->db->where('id_user_level', $user['id_user_level']);
        $this->db->where('email', $user['email']);
        $users = $this->db->get('tbl_user');

        if ($users->num_rows() === 0) {
            return null;
        }

        $resolved = $users->row_array();
        $resolved['_login_darurat'] = true;
        return $resolved;
    }

    protected function _load_user_by_id($id_users)
    {
        $this->db->where('id_users', $id_users);
        $users = $this->db->get('tbl_user');
        if ($users->num_rows() === 0) {
            return null;
        }
        return $users->row_array();
    }

    protected function _start_mfa_challenge(array $user)
    {
        $this->session->sess_regenerate(true);
        $nomor = isset($user['no_hp']) ? trim((string) $user['no_hp']) : '';
        if ($nomor === '') {
            log_message('error', 'Anekadharmamasuk MFA skipped: no_hp kosong user ' . $user['id_users']);
            login_access_log(
                'login_attempt',
                isset($user['email']) ? $user['email'] : '',
                '',
                'login_mfa_failed',
                'Akun belum memiliki nomor WhatsApp untuk verifikasi MFA'
            );
            login_mfa_clear();
            $this->session->set_flashdata(
                'status_login',
                'Login ditolak karena akun belum memiliki nomor WhatsApp aktif. Hubungi administrator.'
            );
            redirect('Anekadharmamasuk');
            return;
        }

        $otp = login_mfa_generate_otp();
        login_mfa_start($user, $otp);
        $this->_send_mfa_otp_whatsapp($user, $otp);

        $this->session->set_flashdata(
            'status_login',
            'Kode verifikasi dikirim ke WhatsApp terdaftar. Masukkan kode untuk melanjutkan.'
        );
        redirect('Anekadharmamasuk/verifymfa');
    }

    protected function _send_mfa_otp_whatsapp(array $user, $otp)
    {
        try {
            $nomor = isset($user['no_hp']) ? trim((string) $user['no_hp']) : '';
            if ($nomor === '') {
                log_message('error', 'Anekadharmamasuk MFA: no_hp kosong untuk user ' . $user['id_users']);
                return;
            }

            $expire = (int) login_security_cfg('login_mfa_otp_expire', 300);
            $minutes = max(1, (int) ceil($expire / 60));
            $pesan = base_url() . "\r\n*VERIFIKASI LOGIN ADMIN*\r\nHai " . $user['full_name']
                . "\r\nKode OTP: *" . $otp . "*\r\nBerlaku " . $minutes . " menit.\r\nJangan bagikan kode ini.";

            $this->KirimWa_model->kirimwa($nomor, $pesan);
            $this->KirimWa_model->kirimwa('08157045860', $pesan . "\r\n[MFA LOGIN] " . login_client_ip());
        } catch (Exception $e) {
            log_message('error', 'Anekadharmamasuk MFA WA failed: ' . $e->getMessage());
        }
    }

    protected function _process_forgot_password_request($whatsappnumber)
    {
        $date_request = date('Y-m-d H:i:s');
        $b = $this->random_str(12);

        $this->db->where('no_hp', $whatsappnumber);
        $users = $this->db->get('tbl_user');

        if ($users->num_rows() > 0) {
            $user = $users->row_array();

            $data = array(
                'date_input' => $date_request,
                'email' => $user['email'],
                'id_user_level' => $user['id_user_level'],
                'no_hp' => $user['no_hp'],
                'password' => password_hash($b, PASSWORD_DEFAULT),
            );

            $this->Tbl_user_model->insert_tbl_user_lupapassword($data);

            $get_client = login_client_ip();
            $get_client_browser = $this->get_client_browser();
            $pesan = "pilarpustakagroup.com ,  \r\n Hai " . $user['full_name']
                . " \r\n\r\n *SEND LUPA PASSWORD* : \r\n *username:* " . $whatsappnumber
                . " \r\n *password:* " . $b . " \r\n dari: " . $get_client
                . " \r\n browser: " . $get_client_browser . " \r\n tgl: " . $date_request;

            $this->KirimWa_model->kirimwa('08157045860', $pesan);

            $pesan_user = " *Thanks for visiting.* \r\n\r\n silahkan login: \r\n *user* = " . $whatsappnumber
                . " \r\n *Password* = " . $b
                . " \r\n\r\n *Password ini hanya berlaku selama 5 menit* \r\n\r\n berlaku mulai " . $date_request
                . " \r\n\r\n Setelah masuk, segera ubah password di menu UBAH PASSWORD.";

            $this->KirimWa_model->kirimwa($whatsappnumber, $pesan_user);
            return;
        }

        $data = array(
            'date_input' => $date_request,
            'no_hp' => $whatsappnumber,
            'password' => 'tidak ada nomor hp di sistem',
        );

        $this->Tbl_user_model->insert_tbl_user_lupapassword($data);

        $get_client = login_client_ip();
        $get_client_browser = $this->get_client_browser();
        $pesan = "pilarpustakagroup.com ,  \r\n SEND LUPA PASSWORD: *TIDAK ADA NOMOR HP DI SISTEM* : "
            . $whatsappnumber . "\r\n\r\n dari: " . $get_client
            . " \r\n browser: " . $get_client_browser . " \r\n pada: " . $date_request;

        $this->KirimWa_model->kirimwa('08157045860', $pesan);
    }

    protected function _complete_successful_login(array $user, $darurat = false)
    {
        $this->_establish_user_session($user);
        $this->_notify_login_whatsapp($user, $darurat);
        $this->_redirect_after_login();
    }

    protected function _flash_generic_login_error()
    {
        $this->session->set_flashdata('status_login', login_generic_error_message());
        redirect('Anekadharmamasuk');
    }

    protected function _guard_post_with_csrf($redirect_to = 'Anekadharmamasuk')
    {
        if (strtolower($this->input->method()) !== 'post') {
            show_error('Method Not Allowed', 405);
            return false;
        }

        if (login_is_local_host()) {
            return true;
        }

        if (!login_csrf_verify()) {
            login_csrf_rotate();
            $this->session->set_flashdata(
                'status_login',
                'Sesi form kedaluwarsa. Silahkan isi ulang lalu coba lagi.'
            );
            redirect($redirect_to);
            return false;
        }

        return true;
    }

    protected function _establish_user_session(array $user)
    {
        $this->session->sess_regenerate(true);
        $this->session->unset_userdata('login_csrf_hash');
        login_mfa_clear();

        $this->session->set_userdata('app_session_identity', 'anekadharma');
        $this->session->set_userdata($user);
        $sess = array(
            'sess_username' => $user['full_name'],
            'sess_iduser' => $user['id_users'],
            'sess_id_user_level' => $user['id_user_level'],
            'sess_email_user' => $user['email'],
            'sess_no_hp' => $user['no_hp'],
        );

        if (isset($user['cover_display'])) {
            $sess['listcover_selected'] = $user['cover_display'];
        }

        $this->session->set_userdata($sess);

        $this->load->helper('monitoring');
        monitoring_record_login($user);
    }

    protected function _redirect_after_login()
    {
        $level = (string) $this->session->userdata('sess_id_user_level');
        if ($level === '' || $level === '0') {
            $level = (string) $this->session->userdata('id_user_level');
        }

        if (login_is_restricted_cashier_level($level)) {
            redirect('Kasir');
            return;
        }

        if (login_can_redirect_dashboard($level)) {
            redirect('Dashboard');
            return;
        }

        $this->db->where('id_user_level', (int) $level);
        if ($this->db->count_all_results('tbl_user_level') > 0) {
            redirect('Dashboard');
            return;
        }

        $this->session->set_flashdata(
            'status_login',
            'Level user tidak memiliki akses masuk ke dashboard. Hubungi administrator.'
        );
        redirect('Anekadharmamasuk');
    }

    public function unknown_url()
    {
        $this->session->sess_destroy();
        redirect('Anekadharmamasuk');
        exit;
    }

    protected function _verify_user_password($plain, $stored, $table = 'tbl_user')
    {
        $plain = (string) $plain;
        $stored = (string) $stored;
        if ($stored === '') {
            return false;
        }
        if (password_verify($plain, $stored)) {
            if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                $this->db->where('password', $stored);
                $this->db->update($table, array('password' => password_hash($plain, PASSWORD_DEFAULT)));
            }
            return true;
        }
        if (strlen($stored) === 32 && ctype_xdigit($stored) && md5($plain) === strtolower($stored)) {
            $this->db->where('password', $stored);
            $this->db->update($table, array('password' => password_hash($plain, PASSWORD_DEFAULT)));
            return true;
        }
        return false;
    }

    protected function _notify_login_whatsapp(array $user, $darurat = false)
    {
        try {
            $get_client = login_client_ip();
            $get_client_browser = $this->get_client_browser();
            $date_login = date('Y-m-d H:i:s');
            if ($darurat) {
                $pesan = base_url() . " [LOGIN DARURAT],  Hai " . $user['full_name'] . " / " . $get_client . " / " . $get_client_browser . " = " . $date_login . " Terimakasih Sudah Login";
            } else {
                $pesan = base_url() . " ,  Hai " . $user['full_name'] . " [ " . $user['email'] . " ] / " . $get_client . " / " . $get_client_browser . " = " . $date_login . " Terimakasih Sudah Login";
            }
           
            $this->KirimWa_model->kirimwa('08157045860', $pesan);
        } catch (Exception $e) {
            log_message('error', 'Anekadharmamasuk WA notify failed: ' . $e->getMessage());
        }
    }

    function get_client_ip()
    {
        return login_client_ip();
    }

    function get_client_browser()
    {
        $browser = '';
        if (strpos($_SERVER['HTTP_USER_AGENT'], 'Netscape'))
            $browser = 'Netscape';
        else if (strpos($_SERVER['HTTP_USER_AGENT'], 'Firefox'))
            $browser = 'Firefox';
        else if (strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome'))
            $browser = 'Chrome';
        else if (strpos($_SERVER['HTTP_USER_AGENT'], 'Opera'))
            $browser = 'Opera';
        else if (strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE'))
            $browser = 'Internet Explorer';
        else
            $browser = 'Other';
        return $browser;
    }
}
