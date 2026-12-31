<?php
defined('BASEPATH') or exit('No direct script access allowed');

function login_security_cfg($key, $default = null)
{
    $CI = &get_instance();
    if (!isset($CI->config)) {
        return $default;
    }
    $value = $CI->config->item($key, 'login_security');
    return ($value === null) ? $default : $value;
}

function login_security_boot_config()
{
    $CI = &get_instance();
    $CI->config->load('login_security', true);
}

function login_csrf_token_name()
{
    return 'login_csrf_token';
}

function login_csrf_get_hash()
{
    $CI = &get_instance();
    $hash = (string) $CI->session->userdata('login_csrf_hash');

    if ($hash === '') {
        $hash = bin2hex(random_bytes(32));
        $CI->session->set_userdata('login_csrf_hash', $hash);
    }

    return $hash;
}

function login_csrf_field()
{
    $name = login_csrf_token_name();
    $hash = login_csrf_get_hash();

    return '<input type="hidden" name="' . html_escape($name) . '" value="' . html_escape($hash) . '">';
}

function login_csrf_verify()
{
    $CI = &get_instance();
    $name = login_csrf_token_name();
    $session_hash = (string) $CI->session->userdata('login_csrf_hash');
    $posted_hash = (string) $CI->input->post($name);

    if ($session_hash === '' || $posted_hash === '') {
        return false;
    }

    return hash_equals($session_hash, $posted_hash);
}

function login_access_table_ensure()
{
    static $ensured = false;
    if ($ensured) {
        return true;
    }

    $CI = &get_instance();
    $table = 'check_history_akses_login';
    if ($CI->db->table_exists($table)) {
        $field_data = $CI->db->field_data($table);
        $column = array();
        foreach ($field_data as $field) {
            $column[] = $field->name;
        }
        if (in_array('username_entered', $column, true)) {
            foreach ($field_data as $field) {
                if ($field->name === 'username_entered'
                    && (strtolower($field->type) !== 'varchar' || (int) $field->max_length < 50)
                ) {
                    if (!$CI->db->query("ALTER TABLE `{$table}` MODIFY `username_entered` VARCHAR(50) NOT NULL DEFAULT ''")) {
                        log_message('error', 'Gagal memperbarui kolom username_entered pada ' . $table . '.');
                        return false;
                    }
                    break;
                }
            }
        }
        if (!in_array('reset_status', $column, true)) {
            if (!$CI->db->query("ALTER TABLE `{$table}` ADD COLUMN `reset_status` VARCHAR(20) NOT NULL DEFAULT '' AFTER `attempt_status`")) {
                log_message('error', 'Gagal menambahkan kolom reset_status pada ' . $table . '.');
                return false;
            }
        }
        if (!in_array('access_user', $column, true)) {
            if (!$CI->db->query("ALTER TABLE `{$table}` ADD COLUMN `access_user` VARCHAR(190) NOT NULL DEFAULT '' AFTER `username_entered`")) {
                log_message('error', 'Gagal menambahkan kolom access_user pada ' . $table . '.');
                return false;
            }
        }
        if (!in_array('access_user_name', $column, true)) {
            if (!$CI->db->query("ALTER TABLE `{$table}` ADD COLUMN `access_user_name` VARCHAR(190) NOT NULL DEFAULT '' AFTER `access_user`")) {
                log_message('error', 'Gagal menambahkan kolom access_user_name pada ' . $table . '.');
                return false;
            }
        }
        if (!in_array('accessed_at_local', $column, true)) {
            if (!$CI->db->query("ALTER TABLE `{$table}` ADD COLUMN `accessed_at_local` VARCHAR(40) NOT NULL DEFAULT '' AFTER `accessed_at`")) {
                log_message('error', 'Gagal menambahkan kolom accessed_at_local pada ' . $table . '.');
                return false;
            }
        }
        if (!in_array('created_at', $column, true)) {
            if (!$CI->db->query("ALTER TABLE `{$table}` ADD COLUMN `created_at` DATETIME NULL DEFAULT NULL")) {
                log_message('error', 'Gagal menambahkan kolom created_at pada ' . $table . '.');
                return false;
            }
        }
        $ensured = true;
        return true;
    }

    $sql = "CREATE TABLE IF NOT EXISTS `{$table}` (
        `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        `accessed_at` DATETIME NOT NULL,
        `accessed_at_local` VARCHAR(40) NOT NULL DEFAULT '',
        `ip_address` VARCHAR(45) NOT NULL DEFAULT '',
        `forwarded_for` VARCHAR(255) NOT NULL DEFAULT '',
        `remote_addr` VARCHAR(45) NOT NULL DEFAULT '',
        `host` VARCHAR(255) NOT NULL DEFAULT '',
        `request_method` VARCHAR(10) NOT NULL DEFAULT '',
        `request_uri` VARCHAR(500) NOT NULL DEFAULT '',
        `referrer` VARCHAR(1000) NOT NULL DEFAULT '',
        `origin` VARCHAR(500) NOT NULL DEFAULT '',
        `user_agent` TEXT NULL,
        `browser` VARCHAR(100) NOT NULL DEFAULT '',
        `browser_version` VARCHAR(50) NOT NULL DEFAULT '',
        `os` VARCHAR(100) NOT NULL DEFAULT '',
        `platform` VARCHAR(100) NOT NULL DEFAULT '',
        `device_type` VARCHAR(30) NOT NULL DEFAULT '',
        `device_name` VARCHAR(150) NOT NULL DEFAULT '',
        `device_token` VARCHAR(64) NOT NULL DEFAULT '',
        `screen_width` INT UNSIGNED NULL,
        `screen_height` INT UNSIGNED NULL,
        `available_width` INT UNSIGNED NULL,
        `available_height` INT UNSIGNED NULL,
        `color_depth` SMALLINT UNSIGNED NULL,
        `pixel_ratio` DECIMAL(5,2) NULL,
        `cpu_cores` SMALLINT UNSIGNED NULL,
        `cpu_architecture` VARCHAR(30) NOT NULL DEFAULT '',
        `touch_support` TINYINT(1) NOT NULL DEFAULT 0,
        `max_touch_points` SMALLINT UNSIGNED NULL,
        `languages` VARCHAR(500) NOT NULL DEFAULT '',
        `timezone` VARCHAR(100) NOT NULL DEFAULT '',
        `timezone_offset` INT NULL,
        `network_info` VARCHAR(500) NOT NULL DEFAULT '',
        `user_agent_brands` TEXT NULL,
        `mobile_device_hint` TINYINT(1) NOT NULL DEFAULT 0,
        `browser_account_available` TINYINT(1) NOT NULL DEFAULT 0,
        `browser_account_name` VARCHAR(255) NOT NULL DEFAULT '',
        `username_entered` VARCHAR(50) NOT NULL DEFAULT '',
        `access_user` VARCHAR(190) NOT NULL DEFAULT '',
        `access_user_name` VARCHAR(190) NOT NULL DEFAULT '',
        `password_fingerprint` VARCHAR(64) NOT NULL DEFAULT '',
        `password_length` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
        `action` VARCHAR(30) NOT NULL DEFAULT 'page_access',
        `attempt_status` VARCHAR(30) NOT NULL DEFAULT '',
        `reset_status` VARCHAR(20) NOT NULL DEFAULT '',
        `elapsed_page_seconds` DECIMAL(8,3) NULL,
        `suspicious_reason` VARCHAR(255) NOT NULL DEFAULT '',
        `all_device_properties` LONGTEXT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `idx_accessed_at` (`accessed_at`),
        KEY `idx_ip_address` (`ip_address`),
        KEY `idx_device_token` (`device_token`),
        KEY `idx_action_status` (`action`, `attempt_status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $created = (bool) $CI->db->query($sql);
    if (!$created) {
        log_message('error', 'Gagal membuat tabel ' . $table . ' untuk riwayat akses.');
    }
    $ensured = $created;
    return $created;
}

function login_access_browser_parse($user_agent)
{
    $ua = (string) $user_agent;
    $browser = 'Unknown';
    $browser_version = '';
    $os = 'Unknown';

    $browsers = array(
        'Edg/' => 'Microsoft Edge',
        'OPR/' => 'Opera',
        'Firefox/' => 'Firefox',
        'Chrome/' => 'Chrome',
        'CriOS/' => 'Chrome iOS',
        'Safari/' => 'Safari',
        'MSIE ' => 'Internet Explorer',
        'Trident/' => 'Internet Explorer',
    );
    foreach ($browsers as $marker => $name) {
        if (strpos($ua, $marker) !== false) {
            $browser = $name;
            $pos = strpos($ua, $marker);
            $browser_version = preg_replace('/[^0-9.].*$/', '', substr($ua, $pos + strlen($marker), 20));
            break;
        }
    }

    if (stripos($ua, 'Android') !== false) {
        $os = 'Android';
    } elseif (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) {
        $os = 'iOS';
    } elseif (stripos($ua, 'Windows') !== false) {
        $os = 'Windows';
    } elseif (stripos($ua, 'Mac OS X') !== false) {
        $os = 'macOS';
    } elseif (stripos($ua, 'Linux') !== false) {
        $os = 'Linux';
    }

    return array($browser, $browser_version, $os);
}

function login_access_device_key()
{
    $CI = &get_instance();
    $token = trim((string) $CI->input->post('device_token', TRUE));
    if (!preg_match('/^[a-f0-9]{32,64}$/i', $token)) {
        $token = '';
    }
    if ($token === '') {
        $token = (string) $CI->session->userdata('login_device_token');
    }
    if ($token === '') {
        $token = bin2hex(random_bytes(16));
        $CI->session->set_userdata('login_device_token', $token);
    }
    return strtolower($token);
}

function login_access_log($action, $username = '', $password = '', $status = '', $suspicious = '', $elapsed = null)
{
    $CI = &get_instance();
    if (!login_access_table_ensure()) {
        log_message('error', 'Pencatatan akses dibatalkan karena tabel riwayat akses belum siap.');
        return false;
    }

    $raw_properties = (string) $CI->input->post('device_properties', FALSE);
    $properties = array();
    if ($raw_properties !== '') {
        $decoded = json_decode($raw_properties, true);
        if (is_array($decoded)) {
            $properties = $decoded;
        }
    }

    $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
    list($browser, $browser_version, $os) = login_access_browser_parse($user_agent);
    $device_token = login_access_device_key();
    $device_type = isset($properties['deviceType']) ? (string) $properties['deviceType'] : '';
    if ($device_type === '') {
        $device_type = preg_match('/Mobile|Android|iPhone|iPad/i', $user_agent) ? 'mobile' : 'desktop';
    }

    $password_fingerprint = '';
    if ($password !== '') {
        $password_fingerprint = hash('sha256', (string) $password);
    }

    $brands = isset($properties['userAgentBrands']) ? json_encode($properties['userAgentBrands'], JSON_UNESCAPED_SLASHES) : '';
    $network = isset($properties['connection']) ? json_encode($properties['connection'], JSON_UNESCAPED_SLASHES) : '';
    $request_uri = isset($_SERVER['REQUEST_URI']) ? parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
    if (!is_string($request_uri)) {
        $request_uri = '';
    }

    $data = array(
        'accessed_at' => date('Y-m-d H:i:s'),
        'accessed_at_local' => date('c'),
        'ip_address' => login_client_ip(),
        'forwarded_for' => isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? substr((string) $_SERVER['HTTP_X_FORWARDED_FOR'], 0, 255) : '',
        'remote_addr' => isset($_SERVER['REMOTE_ADDR']) ? substr((string) $_SERVER['REMOTE_ADDR'], 0, 45) : '',
        'host' => isset($_SERVER['HTTP_HOST']) ? substr((string) $_SERVER['HTTP_HOST'], 0, 255) : '',
        'request_method' => isset($_SERVER['REQUEST_METHOD']) ? substr((string) $_SERVER['REQUEST_METHOD'], 0, 10) : '',
        'request_uri' => substr($request_uri, 0, 500),
        'referrer' => isset($_SERVER['HTTP_REFERER']) ? substr((string) $_SERVER['HTTP_REFERER'], 0, 1000) : '',
        'origin' => isset($_SERVER['HTTP_ORIGIN']) ? substr((string) $_SERVER['HTTP_ORIGIN'], 0, 500) : '',
        'user_agent' => substr($user_agent, 0, 65535),
        'browser' => $browser,
        'browser_version' => $browser_version,
        'os' => isset($properties['os']) ? substr((string) $properties['os'], 0, 100) : $os,
        'platform' => isset($properties['platform']) ? substr((string) $properties['platform'], 0, 100) : '',
        'device_type' => substr($device_type, 0, 30),
        'device_name' => isset($properties['deviceName']) ? substr((string) $properties['deviceName'], 0, 150) : '',
        'device_token' => $device_token,
        'screen_width' => isset($properties['screenWidth']) ? (int) $properties['screenWidth'] : null,
        'screen_height' => isset($properties['screenHeight']) ? (int) $properties['screenHeight'] : null,
        'available_width' => isset($properties['availableWidth']) ? (int) $properties['availableWidth'] : null,
        'available_height' => isset($properties['availableHeight']) ? (int) $properties['availableHeight'] : null,
        'color_depth' => isset($properties['colorDepth']) ? (int) $properties['colorDepth'] : null,
        'pixel_ratio' => isset($properties['pixelRatio']) ? (float) $properties['pixelRatio'] : null,
        'cpu_cores' => isset($properties['hardwareConcurrency']) ? (int) $properties['hardwareConcurrency'] : null,
        'cpu_architecture' => isset($properties['architecture']) ? substr((string) $properties['architecture'], 0, 30) : '',
        'touch_support' => !empty($properties['touchSupport']) ? 1 : 0,
        'max_touch_points' => isset($properties['maxTouchPoints']) ? (int) $properties['maxTouchPoints'] : null,
        'languages' => isset($properties['languages']) ? substr((string) $properties['languages'], 0, 500) : '',
        'timezone' => isset($properties['timezone']) ? substr((string) $properties['timezone'], 0, 100) : '',
        'timezone_offset' => isset($properties['timezoneOffset']) ? (int) $properties['timezoneOffset'] : null,
        'network_info' => substr($network, 0, 500),
        'user_agent_brands' => substr($brands, 0, 65535),
        'mobile_device_hint' => !empty($properties['mobile']) ? 1 : 0,
        'browser_account_available' => isset($properties['credentialStoreAvailable']) ? (int) $properties['credentialStoreAvailable'] : 0,
        'browser_account_name' => isset($properties['credentialAccountName']) ? substr((string) $properties['credentialAccountName'], 0, 255) : '',
        'username_entered' => substr(trim((string) $username), 0, 50),
        'access_user' => substr(strtolower(trim((string) $CI->session->userdata('sess_email_user'))), 0, 190),
        'access_user_name' => substr(trim((string) $CI->session->userdata('sess_username')), 0, 190),
        'password_fingerprint' => $password_fingerprint,
        'password_length' => strlen((string) $password),
        'action' => substr((string) $action, 0, 30),
        'attempt_status' => substr((string) $status, 0, 30),
        'reset_status' => '',
        'elapsed_page_seconds' => $elapsed,
        'suspicious_reason' => substr((string) $suspicious, 0, 255),
        'all_device_properties' => $raw_properties !== '' ? substr($raw_properties, 0, 65535) : '',
    );

    if (!$CI->db->insert('check_history_akses_login', $data)) {
        log_message('error', 'Gagal menyimpan riwayat akses ke check_history_akses_login.');
        return false;
    }
    return true;
}

function login_access_get_block($device_token = '')
{
    $CI = &get_instance();
    login_access_table_ensure();
    $device_token = trim((string) $device_token);
    if ($device_token === '') {
        $device_token = (string) $CI->session->userdata('login_device_token');
    }

    if ($device_token !== '') {
        $row = $CI->db->select('accessed_at, suspicious_reason, reset_status')
            ->where('device_token', $device_token)
            ->where_in('attempt_status', array('device_blocked_24h', 'device_too_fast'))
            ->order_by('accessed_at', 'DESC')
            ->limit(1)
            ->get('check_history_akses_login')
            ->row();
        if ($row && !login_reset_status_is_reset($row->reset_status) && strtotime($row->accessed_at) + 86400 > time()) {
            $remaining = strtotime($row->accessed_at) + 86400 - time();
            return array(
                'blocked' => true,
                'remaining_seconds' => $remaining,
                'reason' => (string) $row->suspicious_reason,
            );
        }
    }

    $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
    $fallback = $CI->db->select('accessed_at, suspicious_reason, reset_status')
        ->where('ip_address', login_client_ip())
        ->where('user_agent', $user_agent)
        ->where_in('attempt_status', array('device_blocked_24h', 'device_too_fast'))
        ->order_by('accessed_at', 'DESC')
        ->limit(1)
        ->get('check_history_akses_login')
        ->row();
    if ($fallback && !login_reset_status_is_reset($fallback->reset_status) && strtotime($fallback->accessed_at) + 86400 > time()) {
        $remaining = strtotime($fallback->accessed_at) + 86400 - time();
        return array(
            'blocked' => true,
            'remaining_seconds' => $remaining,
            'reason' => (string) $fallback->suspicious_reason,
        );
    }

    return array('blocked' => false, 'remaining_seconds' => 0, 'reason' => '');
}

function login_access_apply_block($device_token, $reason)
{
    login_access_log('login_attempt', '', '', 'device_blocked_24h', $reason);
}

function login_reset_status_is_reset($reset_status)
{
    $reset_status = strtolower(trim((string) $reset_status));
    return $reset_status === 'reset' || $reset_status === '0';
}

function login_access_reset_device($device_token)
{
    $CI = &get_instance();
    login_access_table_ensure();
    $device_token = trim((string) $device_token);
    if ($device_token === '') {
        return false;
    }

    $CI->db->where('device_token', $device_token)
        ->where('action', 'login_attempt')
        ->update('check_history_akses_login', array('reset_status' => 'reset'));

    return true;
}

function login_access_wrong_attempt_count($device_token)
{
    $CI = &get_instance();
    $device_token = trim((string) $device_token);
    $this_token = $device_token !== ''
        ? $device_token
        : (string) $CI->session->userdata('login_device_token');

    $query = $CI->db->select('attempt_status, reset_status')
        ->where('action', 'login_attempt')
        ->where('accessed_at >=', date('Y-m-d H:i:s', time() - 86400));
    if ($this_token !== '') {
        $query->group_start()
            ->where('device_token', $this_token)
            ->or_group_start()
                ->where('ip_address', login_client_ip())
                ->where('user_agent', isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '')
            ->group_end()
        ->group_end();
    } else {
        $query->where('ip_address', login_client_ip())
            ->where('user_agent', isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '');
    }
    $rows = $query
        ->order_by('accessed_at', 'DESC')
        ->limit(100)
        ->get('check_history_akses_login')
        ->result();

    $count = 0;
    foreach ($rows as $row) {
        if (login_reset_status_is_reset($row->reset_status)) {
            break;
        }
        if ($row->attempt_status === 'login_failed') {
            $count++;
        } else {
            break;
        }
    }
    return $count;
}

function login_origin_is_valid()
{
    if (login_is_local_host()) {
        return true;
    }

    $origin = isset($_SERVER['HTTP_ORIGIN']) ? trim((string) $_SERVER['HTTP_ORIGIN']) : '';
    $referer = isset($_SERVER['HTTP_REFERER']) ? trim((string) $_SERVER['HTTP_REFERER']) : '';
    $source = $origin !== '' ? $origin : $referer;

    if ($source === '') {
        return true;
    }

    $source_parts = parse_url($source);
    $host = isset($_SERVER['HTTP_HOST']) ? strtolower((string) $_SERVER['HTTP_HOST']) : '';
    $host = preg_replace('/:\d+$/', '', $host);
    $source_host = isset($source_parts['host']) ? strtolower((string) $source_parts['host']) : '';
    $source_scheme = isset($source_parts['scheme']) ? strtolower((string) $source_parts['scheme']) : '';

    if ($source_host === '' || $source_host !== $host) {
        return false;
    }

    if (login_is_https_request() && $source_scheme !== 'https') {
        return false;
    }

    return true;
}

function login_csrf_rotate()
{
    $CI = &get_instance();
    $CI->session->set_userdata('login_csrf_hash', bin2hex(random_bytes(32)));
}

function login_security_headers()
{
    if (headers_sent()) {
        return;
    }

    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer');
    header('X-XSS-Protection: 1; mode=block');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=(self)');
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://cdn.datatables.net https://cdn.jsdelivr.net https://code.jquery.com https://ajax.googleapis.com https://maxcdn.bootstrapcdn.com https://oss.maxcdn.com https://cdn.lr-ingest.io https://www.tiktok.com https://platform.twitter.com; style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://cdn.datatables.net https://cdn.jsdelivr.net https://fonts.googleapis.com https://maxcdn.bootstrapcdn.com https://code.jquery.com; img-src 'self' data: https://*.googleusercontent.com https://platform.twitter.com https://pbs.twimg.com; font-src 'self' data: https://fonts.gstatic.com");
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    if (login_is_https_request()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

function login_flash_message($default = '')
{
    $CI = &get_instance();
    $message = $CI->session->flashdata('status_login');

    if ($message === null || $message === '') {
        return $default;
    }

    return (string) $message;
}

function login_generic_error_message()
{
    return (string) login_security_cfg(
        'login_generic_error',
        'Kredensial tidak valid. Silahkan coba lagi.'
    );
}

function login_forgot_generic_success_message()
{
    return (string) login_security_cfg(
        'login_forgot_generic_success',
        'Jika nomor terdaftar, instruksi reset akan dikirim ke WhatsApp Anda.'
    );
}

function login_sanitize_whatsapp($raw)
{
    $number = preg_replace('/\D+/', '', trim((string) $raw));

    if ($number === '' || !preg_match('/^0\d{9,14}$/', $number)) {
        return '';
    }

    return $number;
}

function login_validate_email($email)
{
    $email = trim((string) $email);
    $max = (int) login_security_cfg('login_email_max_length', 50);

    if ($email === '' || strlen($email) > $max) {
        return false;
    }

    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function login_validate_password_input($password)
{
    $password = (string) $password;
    $max = (int) login_security_cfg('login_password_max_length', 50);

    if ($password === '' || strlen($password) > $max) {
        return false;
    }

    return strpos($password, "\0") === false;
}

function login_client_ip()
{
    $CI = &get_instance();
    return (string) $CI->input->ip_address();
}

function login_is_https_request()
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }

    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return true;
    }

    if (!empty($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443') {
        return true;
    }

    return false;
}

function login_is_local_host()
{
    $host = isset($_SERVER['HTTP_HOST']) ? strtolower((string) $_SERVER['HTTP_HOST']) : '';
    $host = preg_replace('/:\d+$/', '', $host);
    $skip = login_security_cfg('login_https_skip_hosts', array('localhost', '127.0.0.1'));

    return in_array($host, (array) $skip, true);
}

function login_is_local_request()
{
    $remote_address = isset($_SERVER['REMOTE_ADDR']) ? strtolower(trim((string) $_SERVER['REMOTE_ADDR'])) : '';
    $host = isset($_SERVER['HTTP_HOST']) ? strtolower(trim((string) $_SERVER['HTTP_HOST'])) : '';
    $server_name = isset($_SERVER['SERVER_NAME']) ? strtolower(trim((string) $_SERVER['SERVER_NAME'])) : '';
    $host_name = preg_replace('/:\d+$/', '', $host);
    $server_name = preg_replace('/:\d+$/', '', $server_name);

    $local_addresses = array('127.0.0.1', '::1', '0:0:0:0:0:0:0:1');
    $local_hosts = array('localhost', '127.0.0.1', '::1');

    return in_array($remote_address, $local_addresses, true)
        && (in_array($host_name, $local_hosts, true) || in_array($server_name, $local_hosts, true));
}

function login_force_https_if_required()
{
    if (!login_security_cfg('login_force_https', false)) {
        return;
    }

    if (login_is_local_host() || login_is_https_request()) {
        return;
    }

    if (headers_sent()) {
        return;
    }

    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
    $target = 'https://' . $host . $uri;

    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . $target);
    exit;
}

function login_rate_limit_bucket($scope, $identity = '')
{
    $ip = login_client_ip();
    $identity = strtolower(trim((string) $identity));
    $key = $ip;
    if ($identity !== '') {
        $key .= '|' . $identity;
    }
    return APPPATH . 'cache/login_rl_' . $scope . '_' . hash('sha256', $key) . '.json';
}

function login_rate_limit_read($scope, $identity = '')
{
    $file = login_rate_limit_bucket($scope, $identity);
    if (!is_file($file)) {
        return array('attempts' => 0, 'locked_until' => 0);
    }

    $raw = @file_get_contents($file);
    if ($raw === false) {
        return array('attempts' => 0, 'locked_until' => 0);
    }

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return array('attempts' => 0, 'locked_until' => 0);
    }

    return array(
        'attempts' => isset($data['attempts']) ? (int) $data['attempts'] : 0,
        'locked_until' => isset($data['locked_until']) ? (int) $data['locked_until'] : 0,
    );
}

function login_rate_limit_write($scope, array $data, $identity = '')
{
    $file = login_rate_limit_bucket($scope, $identity);
    $dir = dirname($file);
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    @file_put_contents($file, json_encode($data), LOCK_EX);
}

function login_rate_limit_is_locked($scope, $identity = '')
{
    if (login_is_local_host()) {
        return false;
    }
    $data = login_rate_limit_read($scope, $identity);
    return ($data['locked_until'] > time());
}

function login_rate_limit_lockout_message($scope, $identity = '')
{
    $data = login_rate_limit_read($scope, $identity);
    $remaining = max(0, $data['locked_until'] - time());
    $minutes = (int) ceil($remaining / 60);

    if ($scope === 'forgot') {
        return 'Terlalu banyak permintaan reset. Coba lagi sekitar ' . $minutes . ' menit.';
    }

    return 'Terlalu banyak percobaan login. Coba lagi sekitar ' . $minutes . ' menit.';
}

function login_rate_limit_check($scope = 'login', $identity = '')
{
    if (login_rate_limit_is_locked($scope, $identity)) {
        return false;
    }

    return true;
}

function login_rate_limit_record_failure($scope = 'login', $identity = '')
{
    $max = ($scope === 'forgot')
        ? (int) login_security_cfg('login_forgot_max_attempts', 5)
        : (int) login_security_cfg('login_max_attempts', 10);

    $lockout = ($scope === 'forgot')
        ? (int) login_security_cfg('login_forgot_lockout_minutes', 30)
        : (int) login_security_cfg('login_lockout_minutes', 15);

    $data = login_rate_limit_read($scope, $identity);

    if ($data['locked_until'] > time()) {
        return;
    }

    $data['attempts'] = (int) $data['attempts'] + 1;

    if ($data['attempts'] >= $max) {
        $data['locked_until'] = time() + ($lockout * 60);
        $data['attempts'] = 0;
    }

    login_rate_limit_write($scope, $data, $identity);
}

function login_rate_limit_clear($scope = 'login', $identity = '')
{
    $file = login_rate_limit_bucket($scope, $identity);
    if (is_file($file)) {
        @unlink($file);
    }
}

function login_mfa_is_required($user_level)
{
    $levels = login_security_cfg('login_mfa_levels', array('1', '99'));
    return in_array((string) $user_level, (array) $levels, true);
}

function login_mfa_start(array $user, $otp_plain)
{
    $CI = &get_instance();
    $expire = (int) login_security_cfg('login_mfa_otp_expire', 300);

    $CI->session->set_userdata(array(
        'login_mfa_pending' => array(
            'id_users' => $user['id_users'],
            'id_user_level' => $user['id_user_level'],
            'email' => $user['email'],
            'no_hp' => isset($user['no_hp']) ? $user['no_hp'] : '',
            'full_name' => isset($user['full_name']) ? $user['full_name'] : '',
            'cover_display' => isset($user['cover_display']) ? $user['cover_display'] : null,
            'darurat' => !empty($user['_login_darurat']),
        ),
        'login_mfa_otp_hash' => password_hash((string) $otp_plain, PASSWORD_DEFAULT),
        'login_mfa_expires' => time() + $expire,
        'login_mfa_attempts' => 0,
    ));
}

function login_mfa_verify_otp($otp_plain)
{
    $CI = &get_instance();
    $hash = (string) $CI->session->userdata('login_mfa_otp_hash');
    $expires = (int) $CI->session->userdata('login_mfa_expires');
    $attempts = (int) $CI->session->userdata('login_mfa_attempts');

    if ($hash === '' || $expires < time()) {
        return 'expired';
    }

    if ($attempts >= 5) {
        return 'locked';
    }

    if (!password_verify((string) $otp_plain, $hash)) {
        $CI->session->set_userdata('login_mfa_attempts', $attempts + 1);
        return 'invalid';
    }

    return 'ok';
}

function login_mfa_get_pending_user()
{
    $CI = &get_instance();
    $pending = $CI->session->userdata('login_mfa_pending');
    return is_array($pending) ? $pending : null;
}

function login_mfa_clear()
{
    $CI = &get_instance();
    $CI->session->unset_userdata(array(
        'login_mfa_pending',
        'login_mfa_otp_hash',
        'login_mfa_expires',
        'login_mfa_attempts',
    ));
}

function login_mfa_has_pending()
{
    return login_mfa_get_pending_user() !== null;
}

function login_mfa_generate_otp()
{
    $length = (int) login_security_cfg('login_mfa_otp_length', 6);
    $max = (int) str_repeat('9', max(1, $length));
    $min = (int) str_pad('1', $length, '0');

    return (string) random_int($min, $max);
}

/**
 * Level user yang diizinkan redirect ke Dashboard setelah login sukses.
 */
function login_dashboard_allowed_level_ids()
{
    $levels = array('1', '2', '3', '4', '6', '7', '9', '99', '444', '555', '777', '999');

    if (function_exists('hak_akses_keuangan_level_ids')) {
        foreach (hak_akses_keuangan_level_ids() as $level_id) {
            $levels[] = (string) $level_id;
        }
    } else {
        $levels[] = '666';
        $levels[] = '888';
    }

    return array_values(array_unique($levels));
}

function login_can_redirect_dashboard($user_level)
{
    return in_array((string) $user_level, login_dashboard_allowed_level_ids(), true);
}

/**
 * Level admin yang boleh melewati cek tbl_hak_akses di is_login().
 */
function login_admin_bypass_level_ids()
{
    $levels = login_security_cfg('login_admin_bypass_levels', array('1', '2', '99'));
    if (!is_array($levels)) {
        $levels = array('1', '2', '99');
    }

    return array_map('strval', $levels);
}

function login_is_cashier_penjualan_level($user_level)
{
    $user_level = (int) $user_level;
    if ($user_level < 1) {
        return false;
    }

    $CI = &get_instance();
    $level = $CI->db->get_where('tbl_user_level', array(
        'id_user_level' => $user_level,
    ), 1)->row();

    return $level && strtolower(trim((string) $level->nama_level)) === 'kasir_penjualan';
}

function login_is_restricted_cashier_level($user_level)
{
    return (int) $user_level === 666;
}

function login_cashier_role_allows_module($user_level, $module)
{
    $module = strtolower(trim((string) $module));
    if (login_is_restricted_cashier_level($user_level)) {
        return in_array($module, array('kasir', 'anekadharmamasuk'), true);
    }

    return true;
}

function login_is_admin_level($user_level)
{
    return in_array((string) $user_level, login_admin_bypass_level_ids(), true);
}
