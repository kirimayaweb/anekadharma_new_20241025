<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cek_user_login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_login();
        $this->load->helper('login_security');
        login_security_boot_config();

        if (strtolower((string) $this->session->userdata('sess_email_user')) !== 'iwanesia.id@gmail.com') {
            show_error('Halaman Cek User Login hanya dapat diakses oleh iwanesia.id@gmail.com.', 403, 'Akses Ditolak');
        }

        login_access_table_ensure();
        $this->load->helper('monitoring');
        $this->load->model('Monitoring_system_model');
    }

    public function index()
    {
        $rows = $this->db
            ->select('id, accessed_at, ip_address, remote_addr, user_agent, device_token, device_name, device_type, browser, browser_version, os, platform, username_entered, action, attempt_status, reset_status')
            ->where('action', 'login_attempt')
            ->where_in('attempt_status', array(
                'login_success',
                'login_failed',
                'device_blocked_24h',
                'device_too_fast',
                'dangerous_long_input',
            ))
            ->order_by('accessed_at', 'ASC')
            ->order_by('id', 'ASC')
            ->get('check_history_akses_login')
            ->result();

        $success_by_device = array();
        foreach ($rows as $row) {
            $device_key = $this->_device_key($row);
            if (!isset($success_by_device[$device_key])) {
                $success_by_device[$device_key] = 0;
            }
            if ($row->attempt_status === 'login_success') {
                $success_by_device[$device_key]++;
            }
        }

        $groups = array();
        $current = null;
        foreach ($rows as $row) {
            $device_key = $this->_device_key($row);
            $outcome = $row->attempt_status === 'login_success' ? 'success' : 'failed';

            if ($current === null
                || $current['device_key'] !== $device_key
                || $current['outcome'] !== $outcome
            ) {
                if ($current !== null) {
                    $groups[] = $current;
                }

                $current = array(
                    'device_key' => $device_key,
                    'device_token' => (string) $row->device_token,
                    'device_name' => trim((string) $row->device_name),
                    'device_type' => (string) $row->device_type,
                    'browser' => (string) $row->browser,
                    'browser_version' => (string) $row->browser_version,
                    'os' => (string) $row->os,
                    'platform' => (string) $row->platform,
                    'ip_address' => (string) $row->ip_address,
                    'outcome' => $outcome,
                    'count' => 0,
                    'success_total' => $success_by_device[$device_key],
                    'reset_status' => (string) $row->reset_status,
                    'first_at' => (string) $row->accessed_at,
                    'last_at' => (string) $row->accessed_at,
                    'usernames' => array(),
                );
            }

            $current['count']++;
            $current['last_at'] = (string) $row->accessed_at;
            if (login_reset_status_is_reset($row->reset_status)) {
                $current['reset_status'] = $row->reset_status;
            }
            $username = trim((string) $row->username_entered);
            if ($username !== '' && !in_array($username, $current['usernames'], true)) {
                $current['usernames'][] = $username;
            }
        }
        if ($current !== null) {
            $groups[] = $current;
        }

        $this->template->load(
            'anekadharma/adminlte310_anekadharma_topnav_aside',
            'anekadharma/cek_user_login/adminlte310_cek_user_login',
            array(
                'login_groups' => array_reverse($groups),
                'presence_rows' => $this->_decorate_presence_rows(
                    $this->Monitoring_system_model->get_recent_presence_rows(90, 300)
                ),
                'presence_data_url' => site_url('Cek_user_login/presence_data'),
                'server_time' => date('d-m-Y H:i:s'),
            )
        );
    }

    public function presence_data()
    {
        $this->output->set_content_type('application/json');
        echo json_encode(array(
            'ok' => true,
            'rows' => $this->_decorate_presence_rows(
                $this->Monitoring_system_model->get_recent_presence_rows(90, 300)
            ),
            'server_time' => date('d-m-Y H:i:s'),
        ));
    }

    public function reset_device()
    {
        $this->output->set_content_type('application/json');

        if (strtolower($this->input->method()) !== 'post') {
            echo json_encode(array('ok' => false, 'message' => 'Metode permintaan tidak valid.'));
            return;
        }

        if (!login_csrf_verify()) {
            echo json_encode(array('ok' => false, 'message' => 'Sesi form tidak valid. Muat ulang halaman.'));
            return;
        }

        $device_token = trim((string) $this->input->post('device_token', TRUE));
        if (!preg_match('/^[a-f0-9]{32,64}$/i', $device_token)) {
            echo json_encode(array('ok' => false, 'message' => 'Device tidak valid.'));
            return;
        }

        if (!login_access_reset_device($device_token)) {
            echo json_encode(array('ok' => false, 'message' => 'Reset gagal.'));
            return;
        }

        echo json_encode(array(
            'ok' => true,
            'message' => 'Device berhasil direset dan dapat mencoba login kembali.',
        ));
    }

    private function _device_key($row)
    {
        $token = trim((string) $row->device_token);
        if ($token !== '') {
            return 'token:' . strtolower($token);
        }

        $ua = trim((string) $row->user_agent);
        $ip = trim((string) $row->ip_address);
        return 'fallback:' . hash('sha256', $ip . '|' . $ua);
    }

    private function _decorate_presence_rows($rows)
    {
        $decorated = array();
        foreach ($rows as $row) {
            $decorated[] = array(
                'full_name' => trim((string) $row->full_name) !== ''
                    ? (string) $row->full_name
                    : 'Pengunjung halaman login (belum login)',
                'email' => trim((string) $row->email) !== '' ? (string) $row->email : '-',
                'ip_address' => (string) $row->ip_address,
                'device_label' => (string) $row->device_label,
                'browser_label' => (string) $row->browser_label,
                'last_uri' => (string) $row->last_uri,
                'last_seen_at' => $row->last_seen_at
                    ? date('d-m-Y H:i:s', strtotime($row->last_seen_at))
                    : '',
                'heartbeat_count' => isset($row->heartbeat_count) ? (int) $row->heartbeat_count : 0,
                'anonymous' => empty($row->email),
            );
        }
        return $decorated;
    }
}
