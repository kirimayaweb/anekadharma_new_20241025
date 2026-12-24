<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Catat halaman aktif user serta pengunjung yang membuka halaman login.
 */
function monitoring_presence_heartbeat()
{
    $CI = &get_instance();
    $class = strtolower((string) $CI->router->fetch_class());
    $method = strtolower((string) $CI->router->fetch_method());

    if ($class === 'presence' && $method === 'heartbeat') {
        return;
    }

    if (!$CI->input->is_ajax_request()) {
        $CI->load->helper('login_security');
        login_access_log('page_access', '', '', 'page_view');
    }

    if (!function_exists('is_logged_in')) {
        $CI->load->helper('racode');
    }

    $CI->config->load('auth_public', true);
    $public = $CI->config->item('auth_public_controllers', 'auth_public');
    if (!is_array($public)) {
        $public = array();
    }

    if (in_array($class, $public, true)) {
        if ($class === 'anekadharmamasuk' && $method === 'index'
            && strtolower($CI->input->method()) === 'get'
            && !$CI->input->is_ajax_request()
        ) {
            $CI->load->helper('monitoring');
            if (is_logged_in()) {
                monitoring_heartbeat();
            } else {
                monitoring_record_login_page();
            }
        }
        return;
    }

    if (!is_logged_in()) {
        return;
    }

    if ($CI->input->is_ajax_request()) {
        return;
    }

    $CI->load->helper('monitoring');
    monitoring_heartbeat();
}
