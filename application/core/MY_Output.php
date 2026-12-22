<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MY_Output extends CI_Output
{
    public function _display($output = '')
    {
        $CI = &get_instance();
        $class = strtolower((string) $CI->router->fetch_class());
        $method = strtolower((string) $CI->router->fetch_method());

        if ($class !== 'presence' || $method !== 'heartbeat') {
            if (!function_exists('is_logged_in')) {
                $CI->load->helper('racode');
            }

            $is_login_page = $class === 'anekadharmamasuk'
                && $method === 'index'
                && $CI->session->userdata('monitoring_login_page_active');
            $should_track = is_logged_in() || $is_login_page;
            if ($should_track && !$CI->input->is_ajax_request()
                && $this->get_content_type() === 'text/html'
            ) {
                $html = $output === '' ? $this->final_output : $output;
                if (stripos($html, '</body>') !== false) {
                    $heartbeat = $CI->load->view('template/presence_heartbeat', array(), true);
                    $output = preg_replace('/<\/body>/i', $heartbeat . '</body>', $html, 1);
                }
            }
        }

        parent::_display($output);
    }
}
