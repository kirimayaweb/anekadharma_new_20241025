<?php
defined('BASEPATH') or exit('No direct script access allowed');

function menu_tab_access_definitions()
{
    return array(
        'generate_persediaan' => array(
            'label' => 'Generate Persediaan',
            'description' => 'Generate dan proses persediaan bulanan.',
        ),
        'compare_manual_online' => array(
            'label' => 'Compare Data Manual - Online',
            'description' => 'Bandingkan data manual dengan data online.',
        ),
        'cek_data' => array(
            'label' => 'Cek Data',
            'description' => 'Lihat hasil Generate dan Compare yang tersimpan.',
        ),
    );
}

function menu_tab_access_query($CI, $sql, $bindings = array())
{
    $previous_debug = $CI->db->db_debug;
    $CI->db->db_debug = false;
    $query = $CI->db->query($sql, $bindings);
    $error = $query ? null : $CI->db->error();
    $CI->db->db_debug = $previous_debug;

    if (!$query) {
        $message = is_array($error) && isset($error['message']) ? $error['message'] : 'Database query failed.';
        log_message('error', 'Menu tab access database error: ' . $message);
    }

    return $query;
}

function menu_tab_access_ensure_table($CI)
{
    static $results = array();
    $cache_key = spl_object_hash($CI);
    if (array_key_exists($cache_key, $results)) {
        return $results[$cache_key];
    }

    $query = menu_tab_access_query(
        $CI,
        "CREATE TABLE IF NOT EXISTS `tbl_hak_akses_tab` (
            `id_user_level` INT NOT NULL,
            `tab_key` VARCHAR(64) NOT NULL,
            `is_enabled` TINYINT(1) NOT NULL DEFAULT 0,
            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id_user_level`, `tab_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8"
    );

    if (!$query) {
        $results[$cache_key] = false;
        return $results[$cache_key];
    }

    $legacy_emails = array('iwanesia.id@gmail.com');
    $placeholders = implode(',', array_fill(0, count($legacy_emails), '?'));
    $legacy_users = menu_tab_access_query(
        $CI,
        "SELECT DISTINCT `id_user_level` FROM `tbl_user` WHERE LOWER(TRIM(`email`)) IN (" . $placeholders . ")",
        $legacy_emails
    );
    if (!$legacy_users) {
        $results[$cache_key] = false;
        return $results[$cache_key];
    }

    $tab_keys = array_keys(menu_tab_access_definitions());
    foreach ($legacy_users->result() as $user) {
        foreach ($tab_keys as $tab_key) {
            $seed = menu_tab_access_query(
                $CI,
                "INSERT IGNORE INTO `tbl_hak_akses_tab` (`id_user_level`, `tab_key`, `is_enabled`) VALUES (?, ?, 1)",
                array((int) $user->id_user_level, $tab_key)
            );
            if (!$seed) {
                $results[$cache_key] = false;
                return $results[$cache_key];
            }
        }
    }

    if (!function_exists('login_admin_bypass_level_ids')) {
        $CI->load->helper('login_security');
    }
    if (function_exists('login_admin_bypass_level_ids')) {
        foreach (login_admin_bypass_level_ids() as $admin_level_id) {
            $seed = menu_tab_access_query(
                $CI,
                "INSERT IGNORE INTO `tbl_hak_akses_tab` (`id_user_level`, `tab_key`, `is_enabled`) VALUES (?, 'cek_data', 1)",
                array((int) $admin_level_id)
            );
            if (!$seed) {
                $results[$cache_key] = false;
                return $results[$cache_key];
            }
        }
    }

    $results[$cache_key] = true;
    return $results[$cache_key];
}

function menu_tab_access_get_statuses($CI, $id_user_level)
{
    $statuses = array();
    foreach (menu_tab_access_definitions() as $key => $definition) {
        $statuses[$key] = false;
    }

    if (!menu_tab_access_ensure_table($CI)) {
        return false;
    }

    $query = menu_tab_access_query(
        $CI,
        "SELECT `tab_key`, `is_enabled` FROM `tbl_hak_akses_tab` WHERE `id_user_level` = ?",
        array((int) $id_user_level)
    );
    if (!$query) {
        return false;
    }

    foreach ($query->result() as $row) {
        if (array_key_exists($row->tab_key, $statuses)) {
            $statuses[$row->tab_key] = ((int) $row->is_enabled === 1);
        }
    }

    return $statuses;
}

function menu_tab_access_is_enabled($CI, $id_user_level, $tab_key, $fallback = false)
{
    if (!array_key_exists($tab_key, menu_tab_access_definitions())) {
        return false;
    }

    if (!menu_tab_access_ensure_table($CI)) {
        return (bool) $fallback;
    }

    $query = menu_tab_access_query(
        $CI,
        "SELECT `is_enabled` FROM `tbl_hak_akses_tab` WHERE `id_user_level` = ? AND `tab_key` = ? LIMIT 1",
        array((int) $id_user_level, $tab_key)
    );
    if (!$query) {
        return (bool) $fallback;
    }

    if ($query->num_rows() === 0) {
        return (bool) $fallback;
    }

    return ((int) $query->row()->is_enabled === 1);
}

function menu_tab_access_set_enabled($CI, $id_user_level, $tab_key, $enabled)
{
    if (!array_key_exists($tab_key, menu_tab_access_definitions()) || !menu_tab_access_ensure_table($CI)) {
        return false;
    }

    $query = menu_tab_access_query(
        $CI,
        "INSERT INTO `tbl_hak_akses_tab` (`id_user_level`, `tab_key`, `is_enabled`)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE `is_enabled` = VALUES(`is_enabled`), `updated_at` = CURRENT_TIMESTAMP",
        array((int) $id_user_level, $tab_key, $enabled ? 1 : 0)
    );

    return (bool) $query;
}
