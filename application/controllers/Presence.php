<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Presence extends CI_Controller
{
    public function heartbeat()
    {
        $this->output->set_content_type('application/json');

        if (strtolower($this->input->method()) !== 'post') {
            return $this->_respond(405, false, 'Metode permintaan tidak valid.');
        }

        $origin = isset($_SERVER['HTTP_ORIGIN']) ? parse_url($_SERVER['HTTP_ORIGIN']) : false;
        $request_host = isset($_SERVER['HTTP_HOST']) ? parse_url('http://' . $_SERVER['HTTP_HOST']) : false;
        if (!$origin || !$request_host || empty($origin['host'])
            || strtolower($origin['host']) !== strtolower($request_host['host'])
            || (isset($origin['port']) ? (int) $origin['port'] : null)
                !== (isset($request_host['port']) ? (int) $request_host['port'] : null)
        ) {
            return $this->_respond(403, false, 'Asal permintaan tidak valid.');
        }

        $payload = json_decode($this->input->raw_input_stream, true);
        if (!is_array($payload) || !isset($payload['value']) || (int) $payload['value'] !== 1) {
            return $this->_respond(400, false, 'Nilai heartbeat tidak valid.');
        }

        $page = isset($payload['page']) ? (string) $payload['page'] : '';
        $page = parse_url($page, PHP_URL_PATH);
        if (!is_string($page) || $page === '' || strlen($page) > 500
            || !preg_match('#^[a-zA-Z0-9_./%\-]+$#', $page)
        ) {
            return $this->_respond(400, false, 'Nama halaman tidak valid.');
        }

        $this->load->helper(array('racode', 'monitoring'));
        if (is_logged_in()) {
            monitoring_heartbeat($page, true);
        } elseif ($this->session->userdata('monitoring_login_page_active')) {
            monitoring_anonymous_heartbeat($page);
        } else {
            return $this->_respond(403, false, 'Sesi halaman tidak terdaftar.');
        }

        return $this->_respond(200, true, 'Heartbeat diterima.');
    }

    private function _respond($status, $ok, $message)
    {
        $this->output->set_status_header($status);
        $this->output->set_output(json_encode(array(
            'ok' => $ok,
            'value' => $ok ? 1 : 0,
            'message' => $message,
        )));
    }
}
