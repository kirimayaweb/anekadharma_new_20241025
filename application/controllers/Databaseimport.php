<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Databaseimport extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('login_security');
        $user_level = $this->session->userdata('sess_id_user_level');
        if ($user_level === null || $user_level === '') {
            $user_level = $this->session->userdata('id_user_level');
        }
        if (login_is_restricted_cashier_level($user_level)) {
            racode_show_auth_forbidden('Level kasir tidak memiliki akses ke fitur import database.');
        }

        if (!login_is_local_request()) {
            $this->_json(array(
                'success' => false,
                'message' => 'Fitur import database hanya tersedia di localhost/XAMPP lokal.',
            ), 403);
            $this->output->_display();
            exit;
        }
        $this->config->load('database_sync', true);
        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');
    }

    public function index()
    {
        $data = array(
            'title' => 'Import Database',
            'database_name' => $this->db->database,
            'databases' => $this->_get_databases(),
            'live_sync_configured' => strlen((string) $this->config->item(
                'database_sync_token',
                'database_sync'
            )) >= 32,
        );
        $this->load->view('anekadharma/databaseimport/adminlte310_databaseimport', $data);
    }

    public function source_tables()
    {
        if ($this->input->method(true) !== 'GET') {
            $this->_json(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }

        $response = $this->_request_live('sync_tables', array(), $error_message, $error_status);
        if ($response === false) {
            $this->_json(array('success' => false, 'message' => $error_message), $error_status);
            return;
        }
        $this->_json($response);
    }

    public function sync_table()
    {
        if ($this->input->method(true) !== 'POST') {
            $this->_json(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }
        if (!$this->_is_same_origin_request()) {
            $this->_json(array('success' => false, 'message' => 'Permintaan lintas origin ditolak.'), 403);
            return;
        }

        $table = trim((string) $this->input->post('table', true));
        if ($table === '') {
            $this->_json(array('success' => false, 'message' => 'Pilih tabel yang akan disinkronkan.'), 400);
            return;
        }
        $range = trim((string) $this->input->post('sync_range', true));
        $range_bounds = $this->_get_sync_range_bounds($range);
        if ($range_bounds === false) {
            $this->_json(array('success' => false, 'message' => 'Pilihan rentang sinkronisasi tidak valid.'), 400);
            return;
        }
        $date_column = trim((string) $this->input->post('date_column', true));

        $source = $this->_request_live('sync_tables', array(), $error_message, $error_status);
        if ($source === false) {
            $this->_json(array('success' => false, 'message' => $error_message), $error_status);
            return;
        }

        $source_table = null;
        foreach (isset($source['tables']) && is_array($source['tables']) ? $source['tables'] : array() as $item) {
            if (isset($item['name']) && $item['name'] === $table) {
                $source_table = $item;
                break;
            }
        }
        if ($source_table === null) {
            $this->_json(array('success' => false, 'message' => 'Tabel tidak ditemukan pada database live.'), 404);
            return;
        }
        if ($range !== 'all') {
            $date_columns = isset($source_table['date_columns']) && is_array($source_table['date_columns'])
                ? $source_table['date_columns']
                : array();
            if (empty($date_columns)) {
                $this->_json(array(
                    'success' => false,
                    'skipped' => true,
                    'message' => 'Tabel ini tidak memiliki kolom DATE/DATETIME/TIMESTAMP, sehingga dilewati untuk rentang terbatas.',
                ), 400);
                return;
            }
            if (!in_array($date_column, $date_columns, true)) {
                $this->_json(array('success' => false, 'message' => 'Pilih kolom tanggal untuk tabel ini.'), 400);
                return;
            }
        } else {
            $date_column = '';
        }

        if ($range !== 'all') {
            $range_bounds = $this->_get_sync_range_bounds(
                $range,
                $this->_get_source_date_type($source_table, $date_column)
            );
        }
        $result = $this->_sync_table_from_live($table, $source_table, $range, $date_column, $range_bounds);
        $http_code = isset($result['http_code']) ? $result['http_code'] : 200;
        unset($result['http_code']);
        $this->_json($result, $http_code);
    }

    public function sync_all()
    {
        if ($this->input->method(true) !== 'POST') {
            $this->_json(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }
        if (!$this->_is_same_origin_request()) {
            $this->_json(array('success' => false, 'message' => 'Permintaan lintas origin ditolak.'), 403);
            return;
        }

        $range = trim((string) $this->input->post('sync_range', true));
        $range_bounds = $this->_get_sync_range_bounds($range);
        if ($range_bounds === false) {
            $this->_json(array('success' => false, 'message' => 'Pilihan rentang sinkronisasi tidak valid.'), 400);
            return;
        }
        $date_columns_json = (string) $this->input->post('date_columns', false);
        $date_columns = json_decode($date_columns_json, true);
        if (!is_array($date_columns)) {
            $date_columns = array();
        }

        $source = $this->_request_live('sync_tables', array(), $error_message, $error_status);
        if ($source === false) {
            $this->_json(array('success' => false, 'message' => $error_message), $error_status);
            return;
        }
        if (!isset($source['tables']) || !is_array($source['tables'])) {
            $this->_json(array('success' => false, 'message' => 'Daftar tabel dari server live tidak valid.'), 502);
            return;
        }
        if (empty($source['tables'])) {
            $this->_json(array('success' => false, 'message' => 'Server live tidak mengirim daftar tabel untuk diperbarui.'), 502);
            return;
        }

        $updated = array();
        $failed = array();
        $skipped = array();
        foreach ($source['tables'] as $source_table) {
            if (!is_array($source_table) || empty($source_table['name'])) {
                $failed[] = array(
                    'table' => '(tidak diketahui)',
                    'message' => 'Informasi tabel dari server live tidak valid.',
                );
                continue;
            }

            $table = (string) $source_table['name'];
            $table_date_column = '';
            if ($range !== 'all') {
                $available_date_columns = isset($source_table['date_columns']) && is_array($source_table['date_columns'])
                    ? $source_table['date_columns']
                    : array();
                if (empty($available_date_columns)) {
                    $skipped[] = array(
                        'table' => $table,
                        'message' => 'Tidak memiliki kolom tanggal yang didukung.',
                    );
                    continue;
                }
                $table_date_column = isset($date_columns[$table]) ? (string) $date_columns[$table] : '';
                if (!in_array($table_date_column, $available_date_columns, true)) {
                    $skipped[] = array(
                        'table' => $table,
                        'message' => 'Kolom tanggal belum dipilih atau tidak valid.',
                    );
                    continue;
                }
            }

            $table_range_bounds = $range === 'all'
                ? $range_bounds
                : $this->_get_sync_range_bounds(
                    $range,
                    $this->_get_source_date_type($source_table, $table_date_column)
                );
            $result = $this->_sync_table_from_live(
                $table,
                $source_table,
                $range,
                $table_date_column,
                $table_range_bounds
            );
            if (empty($result['success'])) {
                $failed[] = array(
                    'table' => $table,
                    'message' => isset($result['message']) ? $result['message'] : 'Sinkronisasi tabel gagal.',
                );
                if (!empty($result['stop'])
                    || (isset($result['http_code']) && in_array((int) $result['http_code'], array(502, 503), true))
                ) {
                    break;
                }
            } else {
                $updated[] = array(
                    'table' => $table,
                    'row_count' => (int) $result['row_count'],
                    'inserted' => (int) $result['inserted'],
                    'updated' => (int) $result['updated'],
                    'deleted' => (int) $result['deleted'],
                    'unchanged' => (int) $result['unchanged'],
                );
            }
        }

        $this->_json(array(
            'success' => empty($failed),
            'message' => empty($failed)
                ? 'Update database lokal selesai.'
                : 'Update database lokal selesai dengan ' . count($failed) . ' tabel gagal. Periksa detail sebelum mengulang.',
            'database' => (string) $this->db->database,
            'range' => $range,
            'updated' => $updated,
            'failed' => $failed,
            'skipped' => $skipped,
            'local_only_tables_preserved' => true,
        ));
    }

    private function _sync_table_from_live($table, array $source_table, $range, $date_column, array $range_bounds)
    {
        $chunk_size = isset($source_table['chunk_size']) ? (int) $source_table['chunk_size'] : 0;
        $source_columns = isset($source_table['columns']) && is_array($source_table['columns'])
            ? $source_table['columns']
            : array();
        if ($chunk_size < 1 || $chunk_size > 1000 || empty($source_columns)) {
            return array(
                'success' => false,
                'message' => 'Informasi struktur tabel dari server live tidak valid.',
                'http_code' => 502,
            );
        }

        $target_database = (string) $this->db->database;
        if ($target_database === '' || in_array(
            strtolower($target_database),
            array('information_schema', 'mysql', 'performance_schema', 'sys'),
            true
        )) {
            return array('success' => false, 'message' => 'Database lokal target tidak valid.', 'http_code' => 400);
        }

        $filter_params = array('table' => $table);
        $is_date_scoped = $range !== 'all';
        if ($is_date_scoped) {
            if (!in_array($date_column, isset($source_table['date_columns']) ? $source_table['date_columns'] : array(), true)) {
                return array('success' => false, 'message' => 'Kolom tanggal tidak valid untuk tabel ini.', 'http_code' => 400);
            }
            $filter_params['date_column'] = $date_column;
            $filter_params['start_at'] = $range_bounds['start_at'];
            $filter_params['end_at'] = $range_bounds['end_at'];
        }

        $source_count = $this->_request_live('sync_count', $filter_params, $live_error, $live_error_status);
        if ($source_count === false) {
            return array(
                'success' => false,
                'message' => $live_error,
                'http_code' => $live_error_status,
                'stop' => true,
            );
        }
        $row_count = isset($source_count['row_count']) ? (int) $source_count['row_count'] : -1;
        if ($row_count < 0) {
            return array('success' => false, 'message' => 'Jumlah record dari server live tidak valid.', 'http_code' => 502);
        }

        $mysqli = $this->_connect_server();
        if ($mysqli === false) {
            return array(
                'success' => false,
                'message' => 'Koneksi ke database lokal gagal.',
                'http_code' => 500,
                'stop' => true,
            );
        }
        if (!mysqli_set_charset($mysqli, 'utf8mb4') || !$mysqli->select_db($target_database)) {
            $error = $mysqli->error ?: 'Gagal memilih database lokal target.';
            $mysqli->close();
            return array('success' => false, 'message' => $error, 'http_code' => 500);
        }

        $session_settings = array(
            'SET SESSION sql_mode = "NO_AUTO_VALUE_ON_ZERO"',
            'SET SESSION wait_timeout = 28800',
            'SET SESSION net_read_timeout = 600',
            'SET SESSION net_write_timeout = 600',
        );
        foreach ($session_settings as $session_setting) {
            if (!$mysqli->query($session_setting)) {
                $error = substr($mysqli->error, 0, 500);
                $mysqli->close();
                return array(
                    'success' => false,
                    'message' => 'Gagal menyiapkan koneksi database lokal: ' . $error,
                    'http_code' => 500,
                );
            }
        }

        $quoted_table = $this->_quote_mysql_identifier($table);
        $table_exists_query = $mysqli->query(
            'SELECT COUNT(*) AS cnt FROM information_schema.tables'
            . ' WHERE table_schema = DATABASE() AND table_name = \''
            . $mysqli->real_escape_string($table) . '\''
        );
        if (!$table_exists_query) {
            $error = substr($mysqli->error, 0, 500);
            $mysqli->close();
            return array('success' => false, 'message' => 'Gagal memeriksa tabel lokal: ' . $error, 'http_code' => 500);
        }
        $table_exists_row = $table_exists_query->fetch_assoc();
        $local_exists = $table_exists_row && (int) $table_exists_row['cnt'] > 0;
        $schema_matches = false;
        if ($local_exists) {
            $local_columns = $this->_get_local_column_metadata($mysqli, $table);
            if ($local_columns === false) {
                $error = substr($mysqli->error, 0, 500);
                $mysqli->close();
                return array('success' => false, 'message' => 'Gagal membaca struktur tabel lokal: ' . $error, 'http_code' => 500);
            }
            $schema_matches = $this->_column_metadata_matches($source_columns, $local_columns);
            if (!$schema_matches && $range !== 'all') {
                $mysqli->close();
                return array(
                    'success' => false,
                    'message' => 'Struktur tabel lokal berbeda dari live. Jalankan pilihan "Semua" terlebih dahulu sebelum update rentang tanggal.',
                    'http_code' => 409,
                );
            }
        }

        $use_stage = $local_exists && $schema_matches;
        $stage_table = $use_stage ? '__ad_sync_' . bin2hex(random_bytes(6)) : $table;
        if ($use_stage) {
            if (!$mysqli->query('CREATE TEMPORARY TABLE ' . $this->_quote_mysql_identifier($stage_table) . ' LIKE ' . $quoted_table)) {
                $error = substr($mysqli->error, 0, 500);
                $mysqli->close();
                return array('success' => false, 'message' => 'Gagal menyiapkan tabel pembanding lokal: ' . $error, 'http_code' => 500);
            }
        }

        $chunks = max(1, (int) ceil($row_count / $chunk_size));
        $executed_queries = 0;
        for ($chunk = 0; $chunk < $chunks; $chunk++) {
            $offset = $chunk * $chunk_size;
            $export_params = array_merge($filter_params, array(
                'offset' => $offset,
                'output_table' => $stage_table,
                'include_structure' => $use_stage ? '0' : '1',
            ));
            $export = $this->_request_live('sync_export_sql', $export_params, $live_error, $live_error_status);
            if ($export === false) {
                if ($use_stage) {
                    $mysqli->query('DROP TABLE IF EXISTS ' . $this->_quote_mysql_identifier($stage_table));
                }
                $mysqli->query('SET FOREIGN_KEY_CHECKS = 1');
                $mysqli->close();
                return array(
                    'success' => false,
                    'message' => $chunk > 0
                        ? 'Ekspor terputus setelah sebagian record diterapkan. Tabel asli belum diganti; coba ulang. ' . $live_error
                        : $live_error,
                    'http_code' => $live_error_status,
                    'stop' => true,
                );
            }
            if (!isset($export['success'], $export['sql_base64'], $export['chunk_size'])
                || !$export['success']
                || !is_string($export['sql_base64'])
                || (int) $export['chunk_size'] !== $chunk_size
            ) {
                if ($use_stage) {
                    $mysqli->query('DROP TABLE IF EXISTS ' . $this->_quote_mysql_identifier($stage_table));
                }
                $mysqli->query('SET FOREIGN_KEY_CHECKS = 1');
                $mysqli->close();
                return array(
                    'success' => false,
                    'message' => 'Respons ekspor tabel live tidak valid. Tabel lokal belum direkonsiliasi.',
                    'http_code' => 502,
                );
            }

            $sql = base64_decode($export['sql_base64'], true);
            if ($sql === false) {
                if ($use_stage) {
                    $mysqli->query('DROP TABLE IF EXISTS ' . $this->_quote_mysql_identifier($stage_table));
                }
                $mysqli->query('SET FOREIGN_KEY_CHECKS = 1');
                $mysqli->close();
                return array(
                    'success' => false,
                    'message' => 'Data ekspor tabel live rusak. Tabel lokal belum direkonsiliasi.',
                    'http_code' => 502,
                );
            }

            foreach ($this->_split_sql_statements($sql) as $statement) {
                $statement = trim($statement);
                if ($statement === '') {
                    continue;
                }
                if (!$mysqli->query($statement)) {
                    $error = substr($mysqli->error, 0, 500);
                    if ($use_stage) {
                        $mysqli->query('DROP TABLE IF EXISTS ' . $this->_quote_mysql_identifier($stage_table));
                    }
                    $mysqli->query('SET FOREIGN_KEY_CHECKS = 1');
                    $mysqli->close();
                    return array(
                        'success' => false,
                        'message' => 'Gagal mengisi staging tabel "' . $table . '": ' . $error
                            . '. Tabel lokal asli belum direkonsiliasi.',
                        'http_code' => 500,
                    );
                }
                $executed_queries++;
            }
        }

        $merge_result = array(
            'success' => true,
            'inserted' => $row_count,
            'updated' => 0,
            'deleted' => 0,
            'unchanged' => 0,
        );
        if ($use_stage) {
            $merge_result = $this->_merge_sync_stage(
                $mysqli,
                $table,
                $stage_table,
                $source_columns,
                isset($source_table['sync_key']) && is_array($source_table['sync_key'])
                    ? $source_table['sync_key']
                    : array(),
                $range,
                $date_column,
                $range_bounds,
                $row_count
            );
            $mysqli->query('DROP TABLE IF EXISTS ' . $this->_quote_mysql_identifier($stage_table));
            $mysqli->query('SET FOREIGN_KEY_CHECKS = 1');
            if (empty($merge_result['success'])) {
                $mysqli->close();
                return $merge_result;
            }
        }

        $where_local = '';
        if ($is_date_scoped) {
            $where_local = ' WHERE ' . $this->_local_date_predicate($date_column, $range_bounds);
        }
        $local_count_result = $mysqli->query(
            'SELECT COUNT(*) AS cnt FROM ' . $quoted_table . $where_local
        );
        if (!$local_count_result) {
            $error = substr($mysqli->error, 0, 500);
            $mysqli->close();
            return array(
                'success' => false,
                'message' => 'Gagal memverifikasi record lokal: ' . $error,
                'http_code' => 500,
            );
        }
        $local_count_row = $local_count_result->fetch_assoc();
        if (!$local_count_row || (int) $local_count_row['cnt'] !== $row_count) {
            $actual_count = $local_count_row ? (int) $local_count_row['cnt'] : -1;
            $mysqli->close();
            return array(
                'success' => false,
                'message' => 'Jumlah record dalam cakupan lokal (' . $actual_count
                    . ') tidak sama dengan live (' . $row_count . '). Coba ulangi sinkronisasi.',
                'http_code' => 409,
            );
        }

        $current_source_count = $this->_request_live('sync_count', $filter_params, $live_error, $live_error_status);
        $mysqli->close();
        if ($current_source_count === false) {
            return array(
                'success' => false,
                'message' => 'Data lokal telah diproses, tetapi jumlah record live tidak dapat diverifikasi. '
                    . $live_error,
                'http_code' => $live_error_status,
            );
        }
        if (!isset($current_source_count['row_count']) || (int) $current_source_count['row_count'] !== $row_count) {
            return array(
                'success' => false,
                'message' => 'Jumlah record live berubah selama sinkronisasi. Jalankan ulang agar lokal mengikuti live.',
                'http_code' => 409,
            );
        }

        return array(
            'success' => true,
            'message' => 'Rekonsiliasi tabel selesai.',
            'table' => $table,
            'range' => $range,
            'row_count' => $row_count,
            'inserted' => (int) $merge_result['inserted'],
            'updated' => (int) $merge_result['updated'],
            'deleted' => (int) $merge_result['deleted'],
            'unchanged' => (int) $merge_result['unchanged'],
            'chunks' => $chunks,
            'executed_queries' => $executed_queries,
            'database' => $target_database,
        );
    }

    private function _merge_sync_stage(
        $mysqli,
        $table,
        $stage_table,
        array $source_columns,
        array $sync_key,
        $range,
        $date_column,
        array $range_bounds,
        $row_count
    ) {
        $target = $this->_quote_mysql_identifier($table);
        $stage = $this->_quote_mysql_identifier($stage_table);
        $column_names = array();
        $writable_column_names = array();
        foreach ($source_columns as $column) {
            if (!isset($column['name'], $column['extra'])) {
                return array('success' => false, 'message' => 'Metadata kolom live tidak valid.', 'http_code' => 502);
            }
            $column_names[] = $column['name'];
            if (!preg_match('/\b(VIRTUAL|STORED)\s+GENERATED\b/i', $column['extra'])) {
                $writable_column_names[] = $column['name'];
            }
        }
        if (empty($column_names) || empty($writable_column_names)) {
            return array('success' => false, 'message' => 'Tabel live tidak memiliki kolom.', 'http_code' => 502);
        }

        if (!$mysqli->query('SET FOREIGN_KEY_CHECKS = 0') || !$mysqli->begin_transaction()) {
            return array('success' => false, 'message' => 'Gagal memulai rekonsiliasi lokal: ' . $mysqli->error, 'http_code' => 500);
        }

        $inserted = 0;
        $updated = 0;
        $deleted = 0;
        $unchanged = 0;
        if (empty($sync_key)) {
            $target_scope = '';
            if ($range !== 'all') {
                $target_scope = ' WHERE ' . $this->_local_date_predicate($date_column, $range_bounds);
            }
            $same_rows = $this->_sync_tables_have_same_rows($mysqli, $target, $stage, $column_names, $target_scope);
            if ($same_rows === null) {
                $error = substr($mysqli->error, 0, 500);
                $mysqli->rollback();
                return array('success' => false, 'message' => 'Gagal membandingkan record lokal tanpa key unik: ' . $error, 'http_code' => 500);
            }
            if ($same_rows) {
                $unchanged = (int) $row_count;
            } else {
                $delete_sql = 'DELETE FROM ' . $target . $target_scope;
                if (!$mysqli->query($delete_sql)) {
                    $error = substr($mysqli->error, 0, 500);
                    $mysqli->rollback();
                    return array('success' => false, 'message' => 'Gagal menghapus record lokal yang tidak cocok: ' . $error, 'http_code' => 500);
                }
                $deleted = (int) $mysqli->affected_rows;
                $quoted_columns = array_map(array($this, '_quote_mysql_identifier'), $writable_column_names);
                $select_columns = array();
                foreach ($writable_column_names as $column) {
                    $select_columns[] = 's.' . $this->_quote_mysql_identifier($column);
                }
                $insert_sql = 'INSERT INTO ' . $target . ' (' . implode(', ', $quoted_columns) . ')'
                    . ' SELECT ' . implode(', ', $select_columns) . ' FROM ' . $stage . ' AS s';
                if (!$mysqli->query($insert_sql)) {
                    $error = substr($mysqli->error, 0, 500);
                    $mysqli->rollback();
                    return array('success' => false, 'message' => 'Gagal menyalin record tanpa key unik: ' . $error, 'http_code' => 500);
                }
                $inserted = (int) $mysqli->affected_rows;
            }
        } else {
            $key_parts = array();
            foreach ($sync_key as $key_column) {
                if (!in_array($key_column, $column_names, true)) {
                    $mysqli->rollback();
                    return array('success' => false, 'message' => 'Key unik dari live tidak cocok dengan struktur tabel.', 'http_code' => 502);
                }
                $quoted_key = $this->_quote_mysql_identifier($key_column);
                $key_parts[] = 't.' . $quoted_key . ' <=> s.' . $quoted_key;
            }
            $join = implode(' AND ', $key_parts);
            $missing_filter = 's.' . $this->_quote_mysql_identifier($sync_key[0]) . ' IS NULL';
            if ($range !== 'all') {
                $missing_filter .= ' AND ' . $this->_local_date_predicate($date_column, $range_bounds, 't');
            }
            if (!$mysqli->query(
                'DELETE t FROM ' . $target . ' AS t LEFT JOIN ' . $stage . ' AS s ON ' . $join
                . ' WHERE ' . $missing_filter
            )) {
                $error = substr($mysqli->error, 0, 500);
                $mysqli->rollback();
                return array('success' => false, 'message' => 'Gagal menghapus record lokal yang tidak ada di live: ' . $error, 'http_code' => 500);
            }
            $deleted = (int) $mysqli->affected_rows;

            $differences = array();
            foreach ($column_names as $column) {
                $quoted_column = $this->_quote_mysql_identifier($column);
                $value_type = '';
                foreach ($source_columns as $source_column) {
                    if ($source_column['name'] === $column) {
                        $value_type = strtolower($source_column['type']);
                        break;
                    }
                }
                $left_value = 't.' . $quoted_column;
                $right_value = 's.' . $quoted_column;
                if (preg_match('/^(char|varchar|tinytext|text|mediumtext|longtext|binary|varbinary|tinyblob|blob|mediumblob|longblob|enum|set|json)(\b|\(|$)/', $value_type)) {
                    $left_value = 'BINARY ' . $left_value;
                    $right_value = 'BINARY ' . $right_value;
                }
                $differences[] = 'NOT (' . $left_value . ' <=> ' . $right_value . ')';
            }
            $changed_sql = 'DELETE t FROM ' . $target . ' AS t INNER JOIN ' . $stage . ' AS s ON ' . $join
                . ' WHERE (' . implode(' OR ', $differences) . ')';
            if (!$mysqli->query($changed_sql)) {
                $error = substr($mysqli->error, 0, 500);
                $mysqli->rollback();
                return array('success' => false, 'message' => 'Gagal menyiapkan pembaruan record lokal: ' . $error, 'http_code' => 500);
            }
            $updated = (int) $mysqli->affected_rows;

            $quoted_columns = array_map(array($this, '_quote_mysql_identifier'), $writable_column_names);
            $select_columns = array();
            foreach ($writable_column_names as $column) {
                $select_columns[] = 's.' . $this->_quote_mysql_identifier($column);
            }
            $insert_sql = 'INSERT INTO ' . $target . ' (' . implode(', ', $quoted_columns) . ')'
                . ' SELECT ' . implode(', ', $select_columns) . ' FROM ' . $stage . ' AS s'
                . ' LEFT JOIN ' . $target . ' AS t ON ' . $join
                . ' WHERE t.' . $this->_quote_mysql_identifier($sync_key[0]) . ' IS NULL';
            if (!$mysqli->query($insert_sql)) {
                $error = substr($mysqli->error, 0, 500);
                $mysqli->rollback();
                return array('success' => false, 'message' => 'Gagal menambahkan record baru ke lokal: ' . $error, 'http_code' => 500);
            }
            $inserted = max(0, (int) $mysqli->affected_rows - $updated);
        }

        if (!$mysqli->commit()) {
            $error = substr($mysqli->error, 0, 500);
            $mysqli->rollback();
            return array('success' => false, 'message' => 'Gagal menyimpan rekonsiliasi lokal: ' . $error, 'http_code' => 500);
        }

        return array(
            'success' => true,
            'inserted' => $inserted,
            'updated' => $updated,
            'deleted' => $deleted,
            'unchanged' => empty($sync_key) ? $unchanged : max(0, (int) $row_count - $inserted - $updated),
        );
    }

    private function _sync_tables_have_same_rows($mysqli, $target, $stage, array $column_names, $target_scope)
    {
        $target_values = array();
        $stage_values = array();
        foreach ($column_names as $column) {
            $quoted_column = $this->_quote_mysql_identifier($column);
            $target_values[] = "IF(t.{$quoted_column} IS NULL, 'N', CONCAT('V', SHA2(CAST(t.{$quoted_column} AS BINARY), 256)))";
            $stage_values[] = "IF(s.{$quoted_column} IS NULL, 'N', CONCAT('V', SHA2(CAST(s.{$quoted_column} AS BINARY), 256)))";
        }
        $target_hash = 'SHA2(CONCAT_WS(\'|\', ' . implode(', ', $target_values) . '), 256)';
        $stage_hash = 'SHA2(CONCAT_WS(\'|\', ' . implode(', ', $stage_values) . '), 256)';
        $target_groups = 'SELECT ' . $target_hash . ' AS row_hash, COUNT(*) AS copies FROM '
            . $target . ' AS t' . $target_scope . ' GROUP BY row_hash';
        $stage_groups = 'SELECT ' . $stage_hash . ' AS row_hash, COUNT(*) AS copies FROM '
            . $stage . ' AS s GROUP BY row_hash';
        $sql = 'SELECT COUNT(*) AS cnt FROM ('
            . 'SELECT row_hash FROM ('
            . 'SELECT row_hash, copies AS delta FROM (' . $target_groups . ') AS target_rows '
            . 'UNION ALL '
            . 'SELECT row_hash, -copies AS delta FROM (' . $stage_groups . ') AS stage_rows'
            . ') AS grouped_rows GROUP BY row_hash HAVING SUM(delta) <> 0'
            . ') AS row_differences';
        $result = $mysqli->query($sql);
        if (!$result) {
            return null;
        }
        $row = $result->fetch_assoc();
        return $row && (int) $row['cnt'] === 0;
    }

    private function _get_sync_range_bounds($range, $date_type = '')
    {
        if ($range === 'all') {
            return array();
        }
        if (!in_array($range, array('last_day', 'last_7_days', 'this_month'), true)) {
            return false;
        }

        $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
        $end = $now;
        if (strtolower($date_type) === 'date') {
            $today = $now->setTime(0, 0, 0);
            $end = $today->modify('+1 day');
            if ($range === 'last_day') {
                $start = $today;
            } elseif ($range === 'last_7_days') {
                $start = $today->modify('-6 days');
            } else {
                $start = $now->modify('first day of this month')->setTime(0, 0, 0);
            }
        } elseif ($range === 'last_day') {
            $start = $now->modify('-1 day');
        } elseif ($range === 'last_7_days') {
            $start = $now->modify('-7 days');
        } else {
            $start = $now->modify('first day of this month')->setTime(0, 0, 0);
        }

        return array(
            'start_at' => $start->format('Y-m-d H:i:s'),
            'end_at' => $end->format('Y-m-d H:i:s'),
        );
    }

    private function _get_source_date_type(array $source_table, $date_column)
    {
        foreach (isset($source_table['columns']) && is_array($source_table['columns'])
            ? $source_table['columns']
            : array() as $column
        ) {
            if (isset($column['name'], $column['type']) && $column['name'] === $date_column) {
                return strtolower((string) $column['type']);
            }
        }
        return '';
    }

    private function _get_local_column_metadata($mysqli, $table)
    {
        $result = $mysqli->query('SHOW COLUMNS FROM ' . $this->_quote_mysql_identifier($table));
        if (!$result) {
            return false;
        }
        $columns = array();
        while ($column = $result->fetch_assoc()) {
            $columns[] = array(
                'name' => $column['Field'],
                'type' => $column['Type'],
                'collation' => $column['Collation'],
                'null' => $column['Null'],
                'key' => $column['Key'],
                'default' => $column['Default'],
                'extra' => $column['Extra'],
            );
        }
        return $columns;
    }

    private function _column_metadata_matches(array $source_columns, array $local_columns)
    {
        $keys = array('name', 'type', 'collation', 'null', 'key', 'default', 'extra');
        if (count($source_columns) !== count($local_columns)) {
            return false;
        }
        foreach ($source_columns as $index => $source_column) {
            foreach ($keys as $key) {
                $local_key = $key === 'name' ? 'name' : $key;
                if (!array_key_exists($key, $source_column)
                    || !array_key_exists($key, $local_columns[$index])
                    || $source_column[$key] !== $local_columns[$index][$local_key]
                ) {
                    return false;
                }
            }
        }
        return true;
    }

    private function _local_date_predicate($date_column, array $range_bounds, $alias = '')
    {
        $column = $this->_quote_mysql_identifier($date_column);
        if ($alias !== '') {
            $column = $alias . '.' . $column;
        }
        return $column . ' >= \'' . $this->db->escape_str($range_bounds['start_at']) . '\''
            . ' AND ' . $column . ' < \'' . $this->db->escape_str($range_bounds['end_at']) . '\'';
    }

    private function _quote_mysql_identifier($identifier)
    {
        return '`' . str_replace('`', '``', (string) $identifier) . '`';
    }

    private function _request_live($action, array $params = array(), &$error_message = null, &$error_status = null)
    {
        $error_message = '';
        $error_status = 502;
        $base_url = rtrim((string) $this->config->item('database_sync_url', 'database_sync'), '/');
        $token = trim((string) $this->config->item('database_sync_token', 'database_sync'));
        $url_parts = parse_url($base_url);
        if (!function_exists('curl_init')) {
            $error_message = 'Ekstensi PHP cURL harus diaktifkan untuk koneksi ke server live.';
            $error_status = 500;
            return false;
        }
        if (strlen($token) < 32 || !$url_parts || !isset($url_parts['scheme'], $url_parts['host'])
            || strtolower($url_parts['scheme']) !== 'https'
        ) {
            $error_message = 'Konfigurasi sinkronisasi live belum valid. Atur URL HTTPS dan token bersama minimal 32 karakter.';
            $error_status = 503;
            return false;
        }

        $url = $base_url . '/' . rawurlencode($action);
        if (!empty($params)) {
            $url .= '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        }
        $curl = curl_init($url);
        curl_setopt_array($curl, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 180,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER => array('X-Database-Sync-Token: ' . $token),
        ));
        $body = curl_exec($curl);
        $curl_error = curl_error($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($body === false) {
            $error_message = 'Koneksi ke server live gagal: ' . $curl_error;
            return false;
        }

        $response = json_decode($body, true);
        if (!is_array($response)) {
            $error_message = 'Server live mengirim respons yang tidak valid (HTTP ' . $status . ').';
            return false;
        }
        if ($status !== 200 || empty($response['success'])) {
            $error_message = isset($response['message']) ? (string) $response['message'] : 'Permintaan ekspor ditolak.';
            $error_status = $status >= 400 && $status < 600 ? $status : 502;
            return false;
        }

        return $response;
    }

    private function _is_same_origin_request()
    {
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? trim((string) $_SERVER['HTTP_ORIGIN']) : '';
        if ($origin === '' && isset($_SERVER['HTTP_REFERER'])) {
            $origin = (string) $_SERVER['HTTP_REFERER'];
        }
        if ($origin === '' || empty($_SERVER['HTTP_HOST'])) {
            return false;
        }

        $origin_parts = parse_url($origin);
        $host_parts = parse_url('http://' . $_SERVER['HTTP_HOST']);
        if (!$origin_parts || !$host_parts || empty($origin_parts['host']) || empty($host_parts['host'])) {
            return false;
        }

        $origin_scheme = isset($origin_parts['scheme']) ? strtolower($origin_parts['scheme']) : 'http';
        $request_scheme = !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off'
            ? 'https'
            : 'http';
        $origin_port = isset($origin_parts['port']) ? (int) $origin_parts['port'] : ($origin_scheme === 'https' ? 443 : 80);
        $request_port = isset($host_parts['port']) ? (int) $host_parts['port'] : ($request_scheme === 'https' ? 443 : 80);

        return $origin_scheme === $request_scheme
            && $origin_port === $request_port
            && strtolower($origin_parts['host']) === strtolower($host_parts['host']);
    }

    public function process()
    {
        if ($this->input->method(true) !== 'POST') {
            $this->_json(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }

        $target_database = trim((string) $this->input->post('target_database', true));
        if (!preg_match('/^[A-Za-z0-9_$-]+$/', $target_database)) {
            $this->_json(array(
                'success' => false,
                'message' => 'Nama database hanya boleh memakai huruf, angka, garis bawah, strip, atau tanda $.',
            ), 400);
            return;
        }

        $system_databases = array('information_schema', 'mysql', 'performance_schema', 'sys');
        if (in_array(strtolower($target_database), $system_databases, true)) {
            $this->_json(array('success' => false, 'message' => 'Database sistem tidak boleh dijadikan target import.'), 400);
            return;
        }

        if (empty($_FILES['backup_files']) || empty($_FILES['backup_files']['name'])) {
            $this->_json(array('success' => false, 'message' => 'Pilih minimal satu file .sql atau .zip.'), 400);
            return;
        }

        $create_database = (string) $this->input->post('create_database') === '1';
        $mysqli = $this->_connect_server();
        if ($mysqli === false) {
            return;
        }

        if (!mysqli_set_charset($mysqli, 'utf8')) {
            $mysqli->close();
            $this->_json(array('success' => false, 'message' => 'Gagal mengatur karakter UTF-8 untuk MySQL.'), 500);
            return;
        }

        $exists = $mysqli->query('SHOW DATABASES');
        $database_exists = false;
        if ($exists) {
            while ($row = $exists->fetch_row()) {
                if ($row[0] === $target_database) {
                    $database_exists = true;
                    break;
                }
            }
        }

        if (!$database_exists && !$create_database) {
            $mysqli->close();
            $this->_json(array(
                'success' => false,
                'message' => 'Database "' . $target_database . '" belum ada. Aktifkan pilihan membuat database baru.',
            ), 400);
            return;
        }

        if (!$database_exists) {
            $escaped_database = '`' . str_replace('`', '``', $target_database) . '`';
            if (!$mysqli->query('CREATE DATABASE IF NOT EXISTS ' . $escaped_database
                . ' CHARACTER SET utf8 COLLATE utf8_general_ci')) {
                $error = $mysqli->error;
                $mysqli->close();
                $this->_json(array('success' => false, 'message' => 'Gagal membuat database: ' . $error), 500);
                return;
            }
        }

        if (!$mysqli->select_db($target_database)) {
            $error = $mysqli->error;
            $mysqli->close();
            $this->_json(array('success' => false, 'message' => 'Gagal membuka database: ' . $error), 500);
            return;
        }

        $mysqli->query('SET GLOBAL max_allowed_packet = 268435456');
        $mysqli->query('SET SESSION max_allowed_packet = 268435456');

        $sql_files = array();
        $temp_dir = null;
        $extract_dir = null;
        $error_message = null;
        $file_count = count((array) $_FILES['backup_files']['name']);

        for ($i = 0; $i < $file_count; $i++) {
            if (!isset($_FILES['backup_files']['name'][$i])) {
                continue;
            }

            $name = (string) $_FILES['backup_files']['name'][$i];
            $tmp_name = (string) $_FILES['backup_files']['tmp_name'][$i];
            $error = (int) $_FILES['backup_files']['error'][$i];

            if ($error !== UPLOAD_ERR_OK) {
                $error_message = 'Upload gagal untuk "' . $name . '".';
                break;
            }
            if (!is_uploaded_file($tmp_name)) {
                $error_message = 'File "' . $name . '" bukan file upload yang valid.';
                break;
            }

            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if ($extension === 'sql') {
                $copied = tempnam(sys_get_temp_dir(), 'ad_sql_');
                if ($copied === false || !copy($tmp_name, $copied)) {
                    $error_message = 'Gagal menyiapkan file SQL "' . $name . '".';
                    break;
                }
                $sql_files[] = array('path' => $copied, 'name' => basename($name), 'temporary' => true);
            } elseif ($extension === 'zip') {
                if (!class_exists('ZipArchive')) {
                    $error_message = 'Ekstensi PHP ZipArchive belum aktif di server.';
                    break;
                }

                $zip = new ZipArchive();
                if ($zip->open($tmp_name) !== true) {
                    $error_message = 'File ZIP "' . $name . '" tidak dapat dibuka.';
                    break;
                }

                if ($extract_dir === null) {
                    $extract_dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ad_import_' . uniqid('', true);
                    mkdir($extract_dir, 0700, true);
                }

                $entry_count = 0;
                $total_size = 0;
                for ($z = 0; $z < $zip->numFiles; $z++) {
                    $entry_name = $zip->getNameIndex($z);
                    if (substr($entry_name, -1) === '/' || substr($entry_name, -1) === '\\') {
                        continue;
                    }

                    $entry_extension = strtolower(pathinfo($entry_name, PATHINFO_EXTENSION));
                    if ($entry_extension !== 'sql') {
                        continue;
                    }

                    $stat = $zip->statIndex($z);
                    $entry_count++;
                    $total_size += isset($stat['size']) ? (int) $stat['size'] : 0;
                    if ($entry_count > 10000 || $total_size > 500 * 1024 * 1024) {
                        $error_message = 'ZIP "' . $name . '" terlalu besar atau mengandung terlalu banyak file SQL.';
                        break 2;
                    }

                    $safe_name = preg_replace('/[^A-Za-z0-9_.-]/', '_', basename(str_replace('\\', '/', $entry_name)));
                    if ($safe_name === '' || $safe_name === '.' || $safe_name === '..') {
                        $safe_name = 'backup_' . $z . '.sql';
                    }
                    $destination = $extract_dir . DIRECTORY_SEPARATOR . $safe_name;
                    $destination_dir = dirname($destination);
                    if (!is_dir($destination_dir)) {
                        mkdir($destination_dir, 0700, true);
                    }

                    $content = $zip->getFromIndex($z);
                    if ($content === false || file_put_contents($destination, $content) === false) {
                        $error_message = 'Gagal mengekstrak "' . $entry_name . '" dari ZIP.';
                        break 2;
                    }

                    $sql_files[] = array(
                        'path' => $destination,
                        'name' => basename($entry_name),
                        'temporary' => false,
                    );
                }
                $zip->close();
            } else {
                $error_message = 'File "' . $name . '" harus berformat .sql atau .zip.';
                break;
            }
        }

        if ($error_message !== null) {
            $this->_cleanup_sql_files($sql_files);
            if ($extract_dir !== null) {
                $this->_remove_directory($extract_dir);
            }
            $mysqli->close();
            $this->_json(array('success' => false, 'message' => $error_message), 400);
            return;
        }

        if (empty($sql_files)) {
            $this->_cleanup_sql_files($sql_files);
            if ($extract_dir !== null) {
                $this->_remove_directory($extract_dir);
            }
            $mysqli->close();
            $this->_json(array('success' => false, 'message' => 'Tidak ditemukan file .sql di dalam upload.'), 400);
            return;
        }

        usort($sql_files, function ($a, $b) {
            $a_chunk = preg_match('/_(\d+)\.sql$/i', $a['name']);
            $b_chunk = preg_match('/_(\d+)\.sql$/i', $b['name']);
            if ($a_chunk !== $b_chunk) {
                return $a_chunk ? 1 : -1;
            }
            return strnatcasecmp($a['name'], $b['name']);
        });

        $imported_files = 0;
        $executed_queries = 0;
        $errors = array();

        foreach ($sql_files as $sql_file) {
            $sql = file_get_contents($sql_file['path']);
            if ($sql === false || trim($sql) === '') {
                $errors[] = array(
                    'file' => $sql_file['name'],
                    'message' => 'File SQL kosong atau tidak dapat dibaca.',
                );
                continue;
            }

            $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);

            $mysqli->query('SET SESSION wait_timeout = 28800');
            $mysqli->query('SET SESSION net_read_timeout = 600');
            $mysqli->query('SET SESSION net_write_timeout = 600');
            $mysqli->query('SET SESSION sql_mode = "NO_AUTO_VALUE_ON_ZERO"');

            $statements = $this->_split_sql_statements($sql);
            $file_failed = false;

            foreach ($statements as $statement) {
                $statement = trim($statement);
                if ($statement === '') {
                    continue;
                }

                $attempt = 0;
                $statement_success = false;

                while ($attempt < 2 && !$statement_success) {
                    $attempt++;
                    if (!$mysqli->ping()) {
                        $mysqli->close();
                        $mysqli = $this->_connect_server();
                        if ($mysqli === false) {
                            $file_failed = true;
                            break;
                        }
                        mysqli_set_charset($mysqli, 'utf8');
                        if (!$mysqli->select_db($target_database)) {
                            $file_failed = true;
                            break;
                        }
                        $mysqli->query('SET SESSION wait_timeout = 28800');
                        $mysqli->query('SET SESSION net_read_timeout = 600');
                        $mysqli->query('SET SESSION net_write_timeout = 600');
                    }

                    if ($mysqli->query($statement)) {
                        $statement_success = true;
                        $executed_queries++;
                        continue;
                    }

                    $errno = (int) $mysqli->errno;
                    $error = $mysqli->error;
                    if (in_array($errno, array(2006, 2013, 1927), true) && $attempt < 2) {
                        continue;
                    }

                    $errors[] = array(
                        'file' => $sql_file['name'],
                        'message' => 'Statement gagal di offset/limit export: ' . substr($error, 0, 500),
                    );
                    $file_failed = true;
                    break;
                }

                if ($file_failed) {
                    break;
                }
            }

            if (!$file_failed) {
                $imported_files++;
            }
        }

        $this->_cleanup_sql_files($sql_files);
        if ($extract_dir !== null) {
            $this->_remove_directory($extract_dir);
        }

        $mysqli->close();

        if (!empty($errors)) {
            $this->_json(array(
                'success' => false,
                'message' => 'Sebagian file gagal diimport. ' . count($errors) . ' file memiliki error.',
                'database' => $target_database,
                'imported_files' => $imported_files,
                'executed_queries' => $executed_queries,
                'errors' => $errors,
            ), 500);
            return;
        }

        $this->_json(array(
            'success' => true,
            'message' => 'Import database selesai.',
            'database' => $target_database,
            'imported_files' => $imported_files,
            'executed_queries' => $executed_queries,
        ));
    }

    private function _split_sql_statements($sql)
    {
        $statements = array();
        $buffer = '';
        $quote = null;
        $escaped = false;
        $line_comment = false;
        $block_comment = false;
        $length = strlen($sql);

        for ($i = 0; $i < $length; $i++) {
            $char = $sql[$i];
            $next = ($i + 1 < $length) ? $sql[$i + 1] : '';

            if ($line_comment) {
                $buffer .= $char;
                if ($char === "\n" || $char === "\r") {
                    $line_comment = false;
                }
                continue;
            }

            if ($block_comment) {
                $buffer .= $char;
                if ($char === '*' && $next === '/') {
                    $buffer .= $next;
                    $i++;
                    $block_comment = false;
                }
                continue;
            }

            if ($quote !== null) {
                $buffer .= $char;
                if ($escaped) {
                    $escaped = false;
                } elseif ($char === '\\') {
                    $escaped = true;
                } elseif ($char === $quote) {
                    if ($next === $quote) {
                        $buffer .= $next;
                        $i++;
                    } else {
                        $quote = null;
                    }
                }
                continue;
            }

            if ($char === '-' && $next === '-') {
                $buffer .= $char;
                $line_comment = true;
                continue;
            }
            if ($char === '/' && $next === '*') {
                $buffer .= $char;
                $block_comment = true;
                continue;
            }
            if ($char === "'" || $char === '"' || $char === '`') {
                $quote = $char;
                $buffer .= $char;
                continue;
            }

            if ($char === ';') {
                $statement = trim($buffer);
                if ($statement !== '') {
                    $statements[] = $statement;
                }
                $buffer = '';
                continue;
            }

            $buffer .= $char;
        }

        $statement = trim($buffer);
        if ($statement !== '') {
            $statements[] = $statement;
        }

        return $statements;
    }

    private function _get_databases()
    {
        $mysqli = $this->_connect_server();
        if ($mysqli === false) {
            return array();
        }

        $rows = $mysqli->query('SHOW DATABASES');
        if (!$rows) {
            $mysqli->close();
            return array();
        }

        $excluded = array('information_schema', 'mysql', 'performance_schema', 'sys');
        $databases = array();

        while ($row = $rows->fetch_row()) {
            $name = $row[0];
            if (!in_array(strtolower($name), $excluded, true)) {
                $databases[] = $name;
            }
        }
        $rows->free();
        $mysqli->close();
        sort($databases, SORT_NATURAL);
        return $databases;
    }

    private function _connect_server()
    {
        $hostname = isset($this->db->hostname) ? $this->db->hostname : 'localhost';
        $username = isset($this->db->username) ? $this->db->username : 'root';
        $password = isset($this->db->password) ? $this->db->password : '';
        $port = isset($this->db->port) ? (int) $this->db->port : 3306;

        $host_parts = explode(':', $hostname);
        if (count($host_parts) === 2 && is_numeric($host_parts[1])) {
            $hostname = $host_parts[0];
            $port = (int) $host_parts[1];
        }

        $mysqli = mysqli_init();
        if (!$mysqli) {
            $this->_json(array('success' => false, 'message' => 'Gagal menginisialisasi koneksi MySQL.'), 500);
            return false;
        }

        if (!@$mysqli->real_connect($hostname, $username, $password, null, $port)) {
            $error = $mysqli->connect_error ?: 'Koneksi MySQL gagal.';
            $mysqli->close();
            $this->_json(array('success' => false, 'message' => $error), 500);
            return false;
        }

        return $mysqli;
    }

    private function _cleanup_sql_files(array $sql_files)
    {
        foreach ($sql_files as $sql_file) {
            if (!empty($sql_file['temporary']) && is_file($sql_file['path'])) {
                unlink($sql_file['path']);
            }
        }
    }

    private function _remove_directory($directory)
    {
        if (!is_dir($directory)) {
            return;
        }

        $items = scandir($directory);
        if ($items === false) {
            return;
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $directory . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path)) {
                $this->_remove_directory($path);
            } elseif (is_file($path)) {
                unlink($path);
            }
        }
        rmdir($directory);
    }

    private function _json(array $data, $http_code = 200)
    {
        $this->output
            ->set_status_header($http_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE));
    }
}
